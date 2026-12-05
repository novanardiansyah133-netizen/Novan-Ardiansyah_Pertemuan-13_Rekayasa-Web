<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index() { $galleries = Gallery::latest()->paginate(12); return view('admin.galleries.index', compact('galleries')); }
    public function create() { $gallery = new Gallery(); return view('admin.galleries.form', compact('gallery')); }
    public function store(Request $request)
    {
        $data = $request->validate(['title' => ['required','string','max:255'], 'description' => ['nullable','string'], 'image' => ['required','image','mimes:jpg,jpeg,png,webp','max:3072']]);
        $data['image'] = $request->file('image')->store('galleries', 'public'); Gallery::create($data);
        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }
    public function edit(Gallery $gallery) { return view('admin.galleries.form', compact('gallery')); }
    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate(['title' => ['required','string','max:255'], 'description' => ['nullable','string'], 'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:3072']]);
        if ($request->hasFile('image')) { Storage::disk('public')->delete($gallery->image); $data['image'] = $request->file('image')->store('galleries', 'public'); }
        $gallery->update($data); return redirect()->route('admin.galleries.index')->with('success', 'Galeri berhasil diperbarui.');
    }
    public function destroy(Gallery $gallery) { Storage::disk('public')->delete($gallery->image); $gallery->delete(); return back()->with('success', 'Foto galeri berhasil dihapus.'); }
}
