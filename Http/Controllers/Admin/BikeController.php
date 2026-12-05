<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BikeController extends Controller
{
    public function index() { $bikes = Bike::latest()->paginate(10); return view('admin.bikes.index', compact('bikes')); }
    public function create() { $bike = new Bike(); return view('admin.bikes.form', compact('bike')); }
    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('bikes', 'public');
        Bike::create($data); return redirect()->route('admin.bikes.index')->with('success', 'Produk sepeda berhasil ditambahkan.');
    }
    public function edit(Bike $bike) { return view('admin.bikes.form', compact('bike')); }
    public function update(Request $request, Bike $bike)
    {
        $data = $this->validated($request, false);
        if ($request->hasFile('image')) {
            if ($bike->image && !str_contains($bike->image, '/')) Storage::disk('public')->delete($bike->image);
            $data['image'] = $request->file('image')->store('bikes', 'public');
        }
        $bike->update($data); return redirect()->route('admin.bikes.index')->with('success', 'Produk sepeda berhasil diperbarui.');
    }
    public function destroy(Bike $bike)
    {
        if ($bike->image && !str_contains($bike->image, '/')) Storage::disk('public')->delete($bike->image);
        $bike->delete(); return back()->with('success', 'Produk sepeda berhasil dihapus.');
    }
    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'brand' => ['required','string','max:100'], 'type' => ['required','string','max:100'],
            'rent_price' => ['required','numeric','min:0'], 'gear_count' => ['required','integer','min:1','max:100'],
            'description' => ['nullable','string'], 'available' => ['required','boolean'],
            'image' => [$imageRequired ? 'required' : 'nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
        ]);
    }
}
