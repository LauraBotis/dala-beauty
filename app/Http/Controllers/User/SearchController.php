<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;


class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->input('query', ''));

        $products = collect();

        if ($query !== '') {
            $products = Product::with(['category', 'brand', 'mainImage'])
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhereHas('brand', function ($b) use ($query) {
                        $b->where('name', 'LIKE', "%{$query}%");
                    })
                    ->orWhereHas('category', function ($c) use ($query) {
                        $c->where('name', 'LIKE', "%{$query}%");
                    });
                })
                ->get();
        }

        return view('user.search.results', compact('products', 'query'));
    }
}
