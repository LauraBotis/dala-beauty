<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('q', ''));

        $brands = Brand::query()
            ->withCount('products')
            ->when($query !== '', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->orderBy('name')
            ->get();

        return view('user.brands.index', compact('brands', 'query'));
    }

    public function show(string $slug)
    {
        $brand = Brand::where('slug', $slug)->firstOrFail();

        $products = Product::with(['category', 'brand', 'mainImage'])
            ->where('brand_id', $brand->id)
            ->orderBy('name')
            ->get();

        return view('user.brands.show', compact('brand', 'products'));
    }
}
