<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;


class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        return view('user.profile.user_dashboard', [
            'user' => $user,
            'ordersCount' => $user->orders()->count(),
            'favoritesCount' => $user->favorites()->count(),
            'reviewsCount' => $user->reviews()->count(),
        ]);
    }

    public function showPersonalData()
    {
        return view('user.profile.personal_data', [
            'user' => auth()->user()
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone'      => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Profilul a fost actualizat cu succes!');
    }

    public function showPasswordForm()
    {
        return view('user.profile.change_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Parola actuală este greșită.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('profil.show')->with('success', 'Parola a fost actualizată cu succes.');
    }

    public function showFavorites()
    {
        $favorites = auth()->user()->favorites()->with('mainImage', 'brand')->get();
        return view('user.profile.favorites', compact('favorites'));
    }

    public function showReviews()
    {
        $reviews = auth()->user()->reviews()->with('product')->latest()->get();
        return view('user.profile.reviews', compact('reviews'));
    }
}
