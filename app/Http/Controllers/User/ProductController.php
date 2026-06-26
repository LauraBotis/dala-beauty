<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function categoryProducts($slug)
    {
        $category = Category::where('slug', $slug)->with('subcategories.subcategories')->firstOrFail();

        $categoryIds = $this->getAllCategoryIds($category);

        $products = Product::whereIn('category_id', $categoryIds)
            ->with(['mainImage', 'brand', 'variants'])
            ->paginate(12);

        return view('user.products.index', compact('products', 'category'));
    }

    private function getAllCategoryIds($category)
    {
        $ids = [$category->id];

        foreach ($category->subcategories as $sub) {
            $ids[] = $sub->id;

            foreach ($sub->subcategories as $subsub) {
                $ids[] = $subsub->id;
            }
        }

        return $ids;
    }

    public function show($slug)
    {
        $product = Product::with(['brand', 'mainImage', 'images', 'variants', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $myReview = null;

        if (auth()->check()) {
            $myReview = $product->reviews()
                ->where('user_id', auth()->id())
                ->first();
        }

        $isFavorite = auth()->check()
            ? auth()->user()->favorites()->where('products.id', $product->id)->exists()
            : false;

        return view('user.products.show', compact('product', 'myReview', 'isFavorite'));
    }
}
