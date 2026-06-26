<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand', 'mainImage'])->withCount('variants')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'is_featured' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'is_featured' => $request->has('is_featured'),
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => $index === 0,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produsul a fost adăugat cu succes.');
    }

    public function edit($id)
    {
        $product = Product::with(['category', 'brand', 'images', 'variants'])->findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();

        $baseQtyValue = null;
        $baseQtyUnit  = null;

        if (!empty($product->description)) {
            if (preg_match('/^Cantitate:\s*([\d\.,]+)\s*([A-Za-zăâîșț]+)\s*$/m', $product->description, $m)) {
                $baseQtyValue = str_replace(',', '.', $m[1]);
                $baseQtyUnit  = strtolower($m[2]);
            }
        }

        return view('admin.products.edit', compact(
            'product', 'categories', 'brands', 'baseQtyValue', 'baseQtyUnit'
        ));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'is_featured' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',
            'base_quantity_value' => 'nullable|numeric|min:0',
            'base_quantity_unit'  => 'nullable|string|max:10',
        ]);

        $product = Product::with('variants')->findOrFail($id);
        $descText = trim($request->description ?? '');
        $descText = preg_replace('/^Cantitate:\s.*\R?/m', '', $descText);
        $descText = trim($descText);    

        $hasVariants = $product->variants->count() > 0;

        if (!$hasVariants && $request->filled('base_quantity_value') && $request->filled('base_quantity_unit')) {
            $value = trim((string)$request->base_quantity_value);
            $unit  = strtolower(trim($request->base_quantity_unit));

            $descText = "Cantitate: {$value} {$unit}\n" . $descText;
            $descText = trim($descText);
        }

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $descText,
            'price' => $request->price,
            'stock' => $request->stock,
            'is_featured' => $request->has('is_featured'),
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => false,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produsul a fost actualizat cu succes.');
    }


    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);

        foreach ($product->images as $image) {

            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
            $image->delete();
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produsul a fost șters cu succes.');
    }

    public function storeVariant(Request $request, Product $product)
    {
        $data = $request->validate([
            'shade' => 'nullable|string|max:255',
            'quantity_label' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $product->variants()->create([
            'shade' => $data['shade'] ?? null,
            'quantity_label' => $data['quantity_label'] ?? null,
            'price' => $data['price'] ?? null,
            'stock' => $data['stock'],
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return back()->with('success', 'Varianta a fost adăugată.');
    }

    public function updateVariant(Request $request, ProductVariant $variant)
    {
        $data = $request->validate([
            'shade' => 'nullable|string|max:255',
            'quantity_label' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $variant->update([
            'shade' => $data['shade'] ?? null,
            'quantity_label' => $data['quantity_label'] ?? null,
            'price' => $data['price'] ?? null,
            'stock' => $data['stock'],
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return back()->with('success', 'Varianta a fost actualizată.');
    }

    public function destroyVariant(ProductVariant $variant)
    {
        $variant->delete();
        return back()->with('success', 'Varianta a fost ștearsă.');
    }
}
