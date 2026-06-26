<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Slider;
use App\Models\Product;
use App\Models\Brand;

class WelcomeController extends Controller
{
    public function index()
    {
        $parentCategories = Category::with('subcategories')
            ->whereNull('parent_id')
            ->get();

        $slider = Slider::with('images')
            ->where('is_active', true)
            ->has('images')
            ->first();

        $products = Product::with('mainImage')
            ->inRandomOrder()
            ->take(8)
            ->get();

        $brands = Brand::has('products')
            ->orderBy('name')
            ->take(6)
            ->get();

        $favoritesIds = auth()->check()
            ? auth()->user()->favorites()->pluck('products.id')->toArray()
            : [];

        return view('welcome', compact(
            'parentCategories',
            'slider',
            'products',
            'brands',
            'favoritesIds'
        ));
    }
}
