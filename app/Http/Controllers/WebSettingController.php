<?php

namespace App\Http\Controllers;

use App\Models\WebSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebSettingController extends Controller
{

    public function edit()
    {
        $setting = WebSetting::first(); // Akan return null jika tidak ada data
        return view('dashboard.web-settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = WebSetting::firstOrNew(['id' => 1]);

        $data = $request->validate([
            'app_name' => 'required|string|max:100',
            'tagline' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'logo_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'favicon_path' => 'nullable|image|mimes:ico,png,jpg,jpeg|max:2048',
        ], [
            'app_name.required' => 'Nama aplikasi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'logo_path.image' => 'Logo harus berupa gambar.',
            'favicon_path.image' => 'Favicon harus berupa gambar.',
        ]);

        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('logo_path')) {
            if ($setting->logo_path && Storage::disk('public')->exists($setting->logo_path)) {
                Storage::disk('public')->delete($setting->logo_path);
            }
            $data['logo_path'] = $request->file('logo_path')->store('web_settings', 'public');
        }

        if ($request->hasFile('favicon_path')) {
            if ($setting->favicon_path && Storage::disk('public')->exists($setting->favicon_path)) {
                Storage::disk('public')->delete($setting->favicon_path);
            }
            $data['favicon_path'] = $request->file('favicon_path')->store('web_settings', 'public');
        }

        $setting->fill($data);
        $setting->save();

        return redirect()->route('dashboard.web-settings.index')->with('success', 'Pengaturan berhasil disimpan.');
    }

}
