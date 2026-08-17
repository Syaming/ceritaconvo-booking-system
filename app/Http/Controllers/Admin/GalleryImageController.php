<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class GalleryImageController extends Controller
{
    public function index(): View
    {
        $images = GalleryImage::orderByDesc('created_at')->get()->groupBy('category');

        return view('admin.gallery.index', ['images' => $images]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(GalleryImage::CATEGORIES)],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        GalleryImage::create(['category' => $data['category'], 'path' => $path]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gambar berjaya dimuat naik.');
    }

    public function destroy(GalleryImage $gallery): RedirectResponse
    {
        Storage::disk('public')->delete($gallery->path);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gambar dibuang.');
    }
}
