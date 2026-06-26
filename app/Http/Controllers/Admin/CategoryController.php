<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;

class CategoryController extends Controller
{
    
    public function index()
    {
        $categories = Category::with('parent')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $categories = Category::whereNull('parent_id')->get(); 
        return view('admin.categories.create', compact('categories'));
    }

    public function getChildren($id)
    {
        $children = Category::where('parent_id', $id)->get();
        return response()->json($children);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'subparent_id' => 'nullable|exists:categories,id',
        ], [
            'name.required' => 'Numele categoriei este obligatoriu.',
            'name.string' => 'Numele categoriei trebuie să fie un text.',
            'parent_id.exists' => 'Categoria părinte selectată nu este validă.',
            'subparent_id.exists' => 'Subcategoria selectată nu este validă.',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->subparent_id ?: $request->parent_id,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria a fost adăugată cu succes.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([ 
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'subparent_id' => 'nullable|exists:categories,id',
        ], [
            'name.required' => 'Numele categoriei este obligatoriu.',
            'name.string' => 'Numele categoriei trebuie să fie un text.',
            'parent_id.exists' => 'Categoria părinte selectată nu este validă.',
            'subparent_id.exists' => 'Subcategoria selectată nu este validă.',
        ]);

        if (($request->parent_id && (int)$request->parent_id === (int)$id) ||
            ($request->subparent_id && (int)$request->subparent_id === (int)$id)) {
            return back()->withErrors(['parent_id' => 'Categoria nu poate fi propriul părinte.'])->withInput();
        }


        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'parent_id' => $request->subparent_id ?: $request->parent_id,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Categoria a fost actualizată cu succes.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::whereNull('parent_id')->where('id', '!=', $id)->get();
        $subcategories = Category::where('parent_id', $category->parent?->parent_id)->get();

        return view('admin.categories.edit', compact('category', 'categories', 'subcategories'));
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Categoria a fost ștearsă cu succes.');
    }




}