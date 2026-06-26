<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Slider;
use App\Models\SliderImage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::with('images')->orderBy('created_at', 'asc')->get();
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:255',
            'is_active' => 'nullable|boolean',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $slider = Slider::create([
            'title' => $request->title,
            'link' => $request->link,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('sliders', 'public');

                SliderImage::create([
                    'slider_id' => $slider->id,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.sliders.index')->with('success', 'Sliderul a fost creat cu succes.');
    }

    public function edit($id)
    {
        $slider = Slider::with('images')->findOrFail($id);
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'link' => 'nullable|url|max:255',
            'is_active' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $slider->update([
            'title' => $request->title,
            'link' => $request->link,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('sliders', 'public');

                SliderImage::create([
                    'slider_id' => $slider->id,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.sliders.index')->with('success', 'Sliderul a fost actualizat.');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);

        foreach ($slider->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'Sliderul a fost șters.');
    }

    public function deleteImage($imageId)
    {
        $image = SliderImage::findOrFail($imageId);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Imaginea a fost ștearsă.');
    }
}