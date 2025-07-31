<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilGereja;
use Illuminate\Support\Facades\Storage;

class ProfilGerejaController extends Controller
{
    public function publik()
    {
        $profil = ProfilGereja::first();
        return view('publik.profil', compact('profil'));
    }

    public function dashboard()
    {
        $profil = ProfilGereja::first();
        return view('dashboard.profil', compact('profil'));
    }

    public function update(Request $request)
    {
        $profil = ProfilGereja::firstOrFail();

        $validated = $request->validate([
            'nama_gereja' => 'required|string|max:255',
            'tahun_berdiri' => 'required|digits:4|integer',
            'alamat' => 'required|string',
            'sejarah' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'foto_gereja' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'struktur_organisasi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_gereja')) {
            if ($profil->foto_gereja_path && Storage::exists('public/' . $profil->foto_gereja_path)) {
                Storage::delete('public/' . $profil->foto_gereja_path);
            }
            $validated['foto_gereja_path'] = $request->file('foto_gereja')->store('profil', 'public');
        }

        if ($request->hasFile('struktur_organisasi')) {
            if ($profil->struktur_organisasi_path && Storage::exists('public/' . $profil->struktur_organisasi_path)) {
                Storage::delete('public/' . $profil->struktur_organisasi_path);
            }
            $validated['struktur_organisasi_path'] = $request->file('struktur_organisasi')->store('profil', 'public');
        }

        $profil->update($validated);

        return redirect()->route('dashboard.profil-gereja.index')->with('success', 'Profil gereja berhasil diperbarui.');
    }
}
