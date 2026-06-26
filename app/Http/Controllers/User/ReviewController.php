<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ]);

        Review::updateOrCreate(
            [
                'user_id'    => auth()->id(),
                'product_id' => $request->product_id,
            ],
            [
                'rating'  => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return redirect()->back()->with('success', 'Recenzia a fost adăugată cu succes!');
    }

    public function edit($id)
    {
        $review = Review::with('product')
                    ->where('user_id', auth()->id())
                    ->where('id', $id)
                    ->firstOrFail();

        return view('user.profile.reviews_edit', compact('review'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review = Review::where('user_id', auth()->id())->findOrFail($id);
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();

        return redirect()->route('profil.reviews')->with('success', 'Recenzia a fost actualizată cu succes!');
    }

    public function destroy($id)
    {
        $review = Review::where('user_id', auth()->id())->where('id', $id)->firstOrFail();
        $review->delete();

        return redirect()->route('profil.reviews')->with('success', 'Recenzia a fost ștearsă cu succes!');
    }
}
