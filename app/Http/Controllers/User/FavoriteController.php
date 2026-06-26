<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = Auth::user();
        $productId = $request->input('product_id');

        $exists = $user->favorites()->where('products.id', $productId)->exists();

        if ($exists) {
            $user->favorites()->detach($productId);
            $isFavorite = false;
        } else {
            $user->favorites()->attach($productId);
            $isFavorite = true;
        }

        return response()->json([
            'favorited' => $isFavorite,
            'count' => $user->favorites()->count(),
            'message' => $isFavorite ? 'Adăugat la favorite!' : 'Eliminat din favorite!'
        ]);
    }
}