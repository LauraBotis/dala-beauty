<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\DiscountCode;
use App\Models\Product;
use App\Models\ProductVariant;
use Stripe\Stripe;
use Stripe\Charge;
use Stripe\Customer;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->with('items.product', 'items.variant')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Coșul tău este gol.');
        }

        foreach ($cart->items as $item) {
            $product = $item->product;

            if ($item->product_variant_id) {
                $variant = $item->variant;

                if (!$variant || !$variant->is_active) {
                    return redirect()->route('cart.index')
                        ->with('error', 'O variantă din coș nu mai este disponibilă. Te rog actualizează coșul.');
                }

                if ($item->quantity > $variant->stock) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Stoc insuficient pentru o variantă din coș. Te rog actualizează cantitatea.');
                }
            } else {
                if (!$product) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Un produs din coș nu mai există. Te rog actualizează coșul.');
                }

                if ($item->quantity > $product->stock) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Stoc insuficient pentru un produs din coș. Te rog actualizează cantitatea.');
                }
            }
        }

        $total = $cart->items->sum(fn($item) => $item->quantity * $item->price);

        
        $discount = session('discount');
        $discountValue = 0;
        $discountCode = null;

        if ($discount) {
            if (($discount['type'] ?? null) === 'percentage') {
                $discountValue = (($discount['value'] ?? 0) / 100) * $total;
            } elseif (($discount['type'] ?? null) === 'fixed') {
                $discountValue = (float) ($discount['value'] ?? 0);
            }
            $discountCode = $discount['code'] ?? null;
        }

        $totalCuReducere = max($total - $discountValue, 0);
        $shipping = $totalCuReducere >= 300 ? 0 : 15;
        $grandTotal = $totalCuReducere + $shipping;

        return view('user.checkout.index', [
            'cart' => $cart,
            'total' => $total,
            'discountValue' => $discountValue,
            'discountCode' => $discountCode,
            'totalCuReducere' => $totalCuReducere,
            'shipping' => $shipping,
            'grandTotal' => $grandTotal
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'judet' => 'required|string|max:255',
            'localitate' => 'required|string|max:255',
            'strada' => 'required|string|max:255',
            'payment_method' => 'required|in:cash,card',
            'shipping_method' => 'required|string|max:255',
        ]);

        $user = auth()->user();
        $cart = $user->cart()->with('items.product.mainImage', 'items.product.brand', 'items.variant')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Coșul tău este gol.');
        }

        $address = $request->judet . ', ' . $request->localitate . ', ' . $request->strada;

        $total = $cart->items->sum(fn($item) => $item->quantity * $item->price);

        $discount = session('discount');
        $discountValue = 0;
        $discountCodeId = null;

        if ($discount && !empty($discount['code'])) {
            $dc = DiscountCode::where('code', $discount['code'])
                ->where('is_active', true)
                ->whereDate('expires_at', '>=', now())
                ->first();

            if ($dc) {
                $discountCodeId = $dc->id;

                if (($discount['type'] ?? null) === 'percentage') {
                    $discountValue = (($discount['value'] ?? 0) / 100) * $total;
                } elseif (($discount['type'] ?? null) === 'fixed') {
                    $discountValue = (float) ($discount['value'] ?? 0);
                }
            }
        }

        $totalCuReducere = max($total - $discountValue, 0);
        $shippingCost = $totalCuReducere >= 300 ? 0 : 15;
        $grandTotal = $totalCuReducere + $shippingCost;

        
        foreach ($cart->items as $item) {
            $product = $item->product;

            if ($item->product_variant_id) {
                $variant = $item->variant;

                if (!$variant || !$variant->is_active) {
                    return redirect()->route('cart.index')
                        ->with('error', 'O variantă din coș nu mai este disponibilă. Te rog actualizează coșul.');
                }

                if ($item->quantity > $variant->stock) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Stoc insuficient pentru o variantă din coș. Te rog actualizează cantitatea.');
                }
            } else {
                if (!$product) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Un produs din coș nu mai există. Te rog actualizează coșul.');
                }

                if ($item->quantity > $product->stock) {
                    return redirect()->route('cart.index')
                        ->with('error', 'Stoc insuficient pentru un produs din coș. Te rog actualizează cantitatea.');
                }
            }
        }

        if ($request->payment_method === 'card') {

            session([
                'order_total' => $grandTotal,
                'shipping_cost' => $shippingCost,
                'full_address' => $address,
                'discount_code_id' => $discountCodeId,
                'shipping_method' => $request->shipping_method,

                'cart_items' => $cart->items->map(function ($item) {
                    return [
                        'product_id' => $item->product_id,
                        'product_variant_id' => $item->product_variant_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                    ];
                })->toArray(),
            ]);

            return redirect()->route('checkout.card');
        }

        
        DB::transaction(function () use ($user, $cart, $grandTotal, $discountCodeId, $address, $request, $shippingCost) {

            $order = Order::create([
                'user_id' => $user->id,
                'discount_code_id' => $discountCodeId,
                'total' => $grandTotal,
                'status' => 'pending',
                'address' => $address,
                'payment_method' => 'cash',
                'shipping_method' => $request->shipping_method,
                'shipping_cost' => $shippingCost,
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                $variant = $item->product_variant_id ? $item->variant : null;

                $productName = $product->name ?? null;
                $brandName = $product->brand->name ?? null;
                $productImage = $product->mainImage ? $product->mainImage->image_path : null;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,

                    'product_name' => $productName,
                    'product_image' => $productImage,
                    'brand_name' => $brandName,
                    'variant_shade' => $variant ? $variant->shade : null,
                    'variant_quantity_label' => $variant ? $variant->quantity_label : null,
                ]);

                if ($variant) {
                    $variant->decrement('stock', $item->quantity);
                } else {
                    $product->decrement('stock', $item->quantity);
                }
            }

            $cart->items()->delete();
        });

        session()->forget('discount');

        return redirect()->route('checkout.thankYou');
    }

    public function payWithCard()
    {
        if (!session('order_total')) {
            return redirect()->route('checkout.index')->with('error', 'Sesiunea de plată a expirat. Te rog reia checkout-ul.');
        }

        return view('user.checkout.card_payment');
    }

    public function processCardPayment(Request $request)
    {
        $request->validate([
            'stripeToken' => 'required',
        ]);

        $total = session('order_total');
        if (!$total || $total <= 0) {
            return redirect()->route('checkout.index')
                ->with('error', 'Totalul comenzii este invalid sau sesiunea a expirat. Te rog reia checkout-ul.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $user = auth()->user();

            
            $cart = $user->cart()->with('items.product.mainImage', 'items.product.brand', 'items.variant')->first();
            if (!$cart || $cart->items->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Coșul tău este gol.');
            }

            
            foreach ($cart->items as $item) {
                $product = $item->product;

                if ($item->product_variant_id) {
                    $variant = $item->variant;

                    if (!$variant || !$variant->is_active) {
                        return redirect()->route('cart.index')
                            ->with('error', 'O variantă din coș nu mai este disponibilă. Te rog actualizează coșul.');
                    }

                    if ($item->quantity > $variant->stock) {
                        return redirect()->route('cart.index')
                            ->with('error', 'Stoc insuficient pentru o variantă din coș. Te rog actualizează cantitatea.');
                    }
                } else {
                    if (!$product) {
                        return redirect()->route('cart.index')
                            ->with('error', 'Un produs din coș nu mai există. Te rog actualizează coșul.');
                    }

                    if ($item->quantity > $product->stock) {
                        return redirect()->route('cart.index')
                            ->with('error', 'Stoc insuficient pentru un produs din coș. Te rog actualizează cantitatea.');
                    }
                }
            }

            
            $customer = Customer::create([
                'email' => $user->email,
                'source' => $request->stripeToken,
            ]);

            $amount = (int) round($total * 100);

            $charge = Charge::create([
                'customer' => $customer->id,
                'amount' => $amount,
                'currency' => 'ron',
                'description' => 'Plată comandă DALA',
            ]);

            $shipping = session('shipping_cost', 0);
            $fullAddress = session('full_address');
            $discountCodeId = session('discount_code_id');
            $shippingMethod = session('shipping_method');

            
            DB::transaction(function () use ($user, $cart, $total, $fullAddress, $charge, $shipping, $shippingMethod, $discountCodeId) {

                $order = Order::create([
                    'user_id' => $user->id,
                    'total' => $total,
                    'status' => 'paid',
                    'address' => $fullAddress,
                    'payment_id' => $charge->id,
                    'payment_status' => $charge->status ?? null,
                    'shipping_cost' => $shipping,
                    'shipping_method' => $shippingMethod,
                    'payment_method' => 'card',
                    'discount_code_id' => $discountCodeId,
                ]);

                foreach ($cart->items as $item) {
                    $product = $item->product;
                    $variant = $item->product_variant_id ? $item->variant : null;

                    $productName = $product->name ?? null;
                    $brandName = $product->brand->name ?? null;
                    $productImage = $product->mainImage ? $product->mainImage->image_path : null;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_variant_id' => $item->product_variant_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,

                        'product_name' => $productName,
                        'product_image' => $productImage,
                        'brand_name' => $brandName,
                        'variant_shade' => $variant ? $variant->shade : null,
                        'variant_quantity_label' => $variant ? $variant->quantity_label : null,
                    ]);

                    if ($variant) {
                        $variant->decrement('stock', $item->quantity);
                    } else {
                        $product->decrement('stock', $item->quantity);
                    }
                }

                $cart->items()->delete();
            });

            session()->forget([
                'order_total',
                'shipping_cost',
                'full_address',
                'discount_code_id',
                'shipping_method',
                'cart_items',
                'discount',
            ]);

            return redirect()->route('checkout.thankYou')->with('success', 'Plata a fost efectuată cu succes!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'A apărut o eroare la procesarea plății: ' . $e->getMessage()]);
        }
    }

    public function thankYou()
    {
        return view('user.checkout.thank_you');
    }
}
