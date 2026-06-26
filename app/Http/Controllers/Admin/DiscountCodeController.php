<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\DiscountCode;

class DiscountCodeController extends Controller
{
    public function index()
    {
        $discountCodes = DiscountCode::orderBy('created_at', 'asc')->get();
        return view('admin.discount_codes.index', compact('discountCodes'));
    }

    public function create()
    {
        return view('admin.discount_codes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255|unique:discount_codes,code',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0.01',
            'expires_at' => 'required|date|after:today',
            'is_active' => 'nullable|boolean',
        ]);

        DiscountCode::create([
            'code' => $request->code,
            'type' => $request->type,
            'value' => $request->value,
            'expires_at' => $request->expires_at,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.discount_codes.index')->with('success', 'Codul de reducere a fost adăugat cu succes.');
    }

    public function edit($id)
    {
        $discountCode = DiscountCode::findOrFail($id);

        $discountCode->expires_at = Carbon::parse($discountCode->expires_at);

        return view('admin.discount_codes.edit', compact('discountCode'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:discount_codes,code,' . $id,
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'expires_at' => 'required|date',
            'is_active' => 'required|boolean',
        ]);

        $discountCode = DiscountCode::findOrFail($id);

        $discountCode->update([
            'code' => $request->code,
            'type' => $request->type,
            'value' => $request->value,
            'expires_at' => $request->expires_at,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.discount_codes.index')->with('success', 'Codul de reducere a fost actualizat cu succes.');
    }

    public function destroy($id)
    {
        $discountCode = DiscountCode::findOrFail($id);
        $discountCode->delete();

        return redirect()->route('admin.discount_codes.index')->with('success', 'Codul de reducere a fost șters cu succes.');
    }


}
