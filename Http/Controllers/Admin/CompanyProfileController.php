<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function index() { $profiles = CompanyProfile::latest()->paginate(10); return view('admin.profiles.index', compact('profiles')); }
    public function create() { $profile = new CompanyProfile(); return view('admin.profiles.form', compact('profile')); }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('logo')) $data['logo'] = $request->file('logo')->store('profiles', 'public');
        CompanyProfile::create($data);
        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }
    public function edit(CompanyProfile $profile) { return view('admin.profiles.form', compact('profile')); }
    public function update(Request $request, CompanyProfile $profile)
    {
        $data = $this->validated($request);
        if ($request->hasFile('logo')) {
            if ($profile->logo) Storage::disk('public')->delete($profile->logo);
            $data['logo'] = $request->file('logo')->store('profiles', 'public');
        }
        $profile->update($data);
        return redirect()->route('admin.profiles.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
    public function destroy(CompanyProfile $profile)
    {
        if ($profile->logo) Storage::disk('public')->delete($profile->logo);
        $profile->delete();
        return back()->with('success', 'Profil perusahaan berhasil dihapus.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'], 'tagline' => ['nullable', 'string', 'max:255'],
            'about' => ['nullable', 'string'], 'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:40'], 'email' => ['nullable', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
