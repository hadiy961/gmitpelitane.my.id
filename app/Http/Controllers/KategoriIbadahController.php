<?php

namespace App\Http\Controllers;

use App\Models\KategoriIbadah;
use App\Models\ProfilGereja;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriIbadahController extends Controller
{
    public function ibadah()
    {
        $kategori = KategoriIbadah::where('is_aktif', 1)->get();
        return view('publik.ibadah.index', compact('kategori'));
    }

    public function showPublic($slug)
    {
        $kategori = KategoriIbadah::with('jadwal_aktif')
            ->where('slug', $slug)
            ->where('is_aktif', 1)
            ->first();

        if (!$kategori) {
            return view('publik.ibadah.not-found', ['slug' => $slug]);
        }

        $kategori_lain = KategoriIbadah::where('is_aktif', 1)
            ->where('id', '!=', $kategori->id)
            ->get();

        $profil = ProfilGereja::first(); // ambil profil gereja (asumsi 1 row)

        return view('publik.ibadah.detail', compact('kategori', 'kategori_lain', 'profil'));
    }


    public function index()
    {
        $data = KategoriIbadah::all();
        return view('dashboard.kategori_ibadah.index', compact('data'));
    }

    public function create()
    {
        return view('dashboard.kategori_ibadah.create');
    }

    public function show(KategoriIbadah $kategori_ibadah)
    {
        $kategori_ibadah->load('jadwal_aktif');

        return view('dashboard.kategori_ibadah.show', [
            'kategori' => $kategori_ibadah
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'usia_target' => 'required|string|max:50',
            'durasi' => 'required|integer|min:1',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'usia_target', 'durasi']);
        $data['slug'] = Str::slug($request->nama);
        $data['is_aktif'] = $request->has('is_aktif');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kategori_ibadah', 'public');
        }

        KategoriIbadah::create($data);

        return redirect()->route('dashboard.kategori-ibadah.index')->with('success', 'Kategori Ibadah berhasil ditambahkan.');
    }

    public function edit(KategoriIbadah $kategori_ibadah)
    {
        return view('dashboard.kategori_ibadah.edit', compact('kategori_ibadah'));
    }

    public function update(Request $request, KategoriIbadah $kategori_ibadah)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'usia_target' => 'required|string|max:50',
            'durasi' => 'required|integer|min:1',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama', 'deskripsi', 'usia_target', 'durasi']);
        $data['slug'] = Str::slug($request->nama);
        $data['is_aktif'] = $request->has('is_aktif');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kategori_ibadah', 'public');
        }

        $kategori_ibadah->update($data);

        return redirect()->route('dashboard.kategori-ibadah.index')->with('success', 'Kategori Ibadah berhasil diperbarui.');
    }

    public function destroy(KategoriIbadah $kategori_ibadah)
    {
        $kategori_ibadah->delete();
        return redirect()->route('dashboard.kategori-ibadah.index')->with('success', 'Kategori Ibadah berhasil dihapus.');
    }
}
