<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\DiscountCode;

class CartController extends Controller
{

    private function calculateTotals($cart): array
    {
        $subtotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);

        $discount = session('discount');
        $discountAmount = 0;

        if ($discount) {
            if (($discount['type'] ?? null) === 'percentage') {
                $discountAmount = $subtotal * (((float)($discount['value'] ?? 0)) / 100);
            } else { 
                $discountAmount = (float)($discount['value'] ?? 0);
            }
        }

        $discountedSubtotal = max(0, $subtotal - $discountAmount);

        $shipping = $discountedSubtotal >= 300 ? 0 : 15;
        $total = $discountedSubtotal + $shipping;

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'discountAmount' => $discountAmount,
            'discountedSubtotal' => $discountedSubtotal,
            'shipping' => $shipping,
            'total' => $total,
        ];
    }

    public function index()
    {
        $user = auth()->user();

        $cart = $user->cart()
            ->with('items.product.mainImage', 'items.product.brand', 'items.variant')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            session()->forget('discount');

            return view('user.cart.index', [
                'cart' => null,
                'subtotal' => 0,
                'shipping' => 0,
                'total' => 0,
                'discount' => null,
                'discountAmount' => 0,
                'discountedSubtotal' => 0,
            ]);
        }

        $totals = $this->calculateTotals($cart);

        return view('user.cart.index', array_merge([
            'cart' => $cart,
        ], $totals));
    }

    public function add(Request $request)
    {
        if (!auth()->check()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'redirect' => route('login')
                ]);
            }
            return redirect()->route('login');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'product_variant_id' => 'nullable|integer',
        ]);

        $product = Product::with('variants')->findOrFail($request->product_id);

        $hasActiveVariants = $product->variants->where('is_active', true)->count() > 0;

        $variantId = $request->input('product_variant_id');
        $variant = null;

        if ($hasActiveVariants) {
            if (!$variantId) {
                $msg = 'Te rog alege o variantă înainte să adaugi în coș.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'error' => $msg], 422);
                }
                return redirect()->back()->with('error', $msg);
            }

            $variant = $product->variants
                ->where('id', (int)$variantId)
                ->where('is_active', true)
                ->first();

            if (!$variant) {
                $msg = 'Varianta aleasă nu este validă.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'error' => $msg], 422);
                }
                return redirect()->back()->with('error', $msg);
            }

            if ((int)$request->quantity > (int)$variant->stock) {
                $msg = 'Stoc insuficient pentru varianta aleasă.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'error' => $msg], 422);
                }
                return redirect()->back()->with('error', $msg);
            }

            $priceToUse = $variant->price ?? $product->price;
        } else {
            if ((int)$request->quantity > (int)$product->stock) {
                $msg = 'Stoc insuficient.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'error' => $msg], 422);
                }
                return redirect()->back()->with('error', $msg);
            }

            $variantId = null;
            $priceToUse = $product->price;
        }

        $user = auth()->user();
        $cart = $user->cart()->firstOrCreate([]);

        $cartItem = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variantId)
            ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + (int)$request->quantity;

            if ($hasActiveVariants && $variant) {
                if ($newQty > (int)$variant->stock) {
                    $msg = 'Stoc insuficient pentru cantitatea totală (coș + adăugare).';
                    if ($request->ajax()) {
                        return response()->json(['success' => false, 'error' => $msg], 422);
                    }
                    return redirect()->back()->with('error', $msg);
                }
            } else {
                if ($newQty > (int)$product->stock) {
                    $msg = 'Stoc insuficient pentru cantitatea totală (coș + adăugare).';
                    if ($request->ajax()) {
                        return response()->json(['success' => false, 'error' => $msg], 422);
                    }
                    return redirect()->back()->with('error', $msg);
                }
            }

            $cartItem->update([
                'quantity' => $newQty,
                'price' => $priceToUse,
            ]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $variantId,
                'quantity' => (int)$request->quantity,
                'price' => $priceToUse,
            ]);
        }

        $cart->load('items');

        $totalGeneral = $cart->items->sum(fn($item) => $item->price * $item->quantity);
        $cartCount = $cart->items()->sum('quantity');

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_total' => number_format($totalGeneral, 2),
                'cart_count' => $cartCount,
                'message' => 'Produsul a fost adăugat în coș!'
            ]);
        }

        return redirect()->back()->with('success', 'Produsul a fost adăugat în coș!');
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::with([
            'cart.items',
            'product.variants', 
            'variant'           
        ])->findOrFail($itemId);

        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $requestedQty = (int) $request->quantity;

        $product = $cartItem->product;
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produsul nu mai există.'
            ], 422);
        }

        
        $hasActiveVariants = $product->variants
            ? $product->variants->where('is_active', true)->count() > 0
            : false;

        
        if ($hasActiveVariants) {
            if (!$cartItem->variant) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nu există variantă selectată pentru acest produs.'
                ], 422);
            }

            $variantStock = (int) ($cartItem->variant->stock ?? 0);

            if ($variantStock <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stoc indisponibil pentru varianta aleasă.'
                ], 422);
            }

            if ($requestedQty > $variantStock) {
                return response()->json([
                    'success' => false,
                    'message' => "Stoc insuficient. Stoc disponibil: {$variantStock}."
                ], 422);
            }
        } else {
            $productStock = (int) ($product->stock ?? 0);

            if ($productStock <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stoc indisponibil.'
                ], 422);
            }

            if ($requestedQty > $productStock) {
                return response()->json([
                    'success' => false,
                    'message' => "Stoc insuficient. Stoc disponibil: {$productStock}."
                ], 422);
            }
        }

        $cartItem->update([
            'quantity' => $requestedQty
        ]);

        $itemTotal = $cartItem->price * $cartItem->quantity;

        $cart = $cartItem->cart;
        $cart->load('items');

        $totals = $this->calculateTotals($cart);

        return response()->json([
            'success' => true,
            'item_total' => number_format($itemTotal, 2),
            'subtotal' => number_format($totals['subtotal'], 2),
            'discount_amount' => number_format($totals['discountAmount'], 2),
            'discounted_subtotal' => number_format($totals['discountedSubtotal'], 2),
            'shipping' => number_format($totals['shipping'], 2),
            'cart_total' => number_format($totals['total'], 2),
            'has_discount' => $totals['discount'] ? true : false,
            'discount_code' => $totals['discount']['code'] ?? null,
            'discount_type' => $totals['discount']['type'] ?? null,
            'discount_value' => $totals['discount']['value'] ?? null,
            'message' => 'Cantitatea a fost actualizată cu succes!'
        ]);
    }

    public function applyDiscount(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $cart = auth()->user()->cart()->with('items')->first();
        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Coșul este gol.']);
        }

        $discount = DiscountCode::where('code', $request->code)
            ->where('is_active', true)
            ->whereDate('expires_at', '>=', today())
            ->first();

        if (!$discount) {
            return response()->json(['success' => false, 'message' => 'Codul este invalid sau expirat.']);
        }

        session([
            'discount' => [
                'code'  => $discount->code,
                'type'  => $discount->type === 'percent' ? 'percentage' : 'fixed',
                'value' => (float) $discount->value,
            ]
        ]);


        $cart->load('items');
        $totals = $this->calculateTotals($cart);

        return response()->json([
            'success' => true,
            'message' => $discount->type === 'percent'
                ? "Reducere de {$discount->value}% aplicată."
                : "Reducere de {$discount->value} lei aplicată.",

            'subtotal' => number_format($totals['subtotal'], 2),
            'discount_amount' => number_format($totals['discountAmount'], 2),
            'discounted_subtotal' => number_format($totals['discountedSubtotal'], 2),
            'shipping' => number_format($totals['shipping'], 2),
            'discounted_total' => number_format($totals['total'], 2),

            'discount_code' => $totals['discount']['code'] ?? null,
        ]);
    }

    public function remove($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);

        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        $cart = auth()->user()->cart;
        if (!$cart || $cart->items()->count() === 0) {
            session()->forget('discount');
        }

        return redirect()->route('cart.index')->with('success', 'Produsul a fost șters din coș.');
    }
}
