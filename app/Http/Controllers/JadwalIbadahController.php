<?php
namespace App\Http\Controllers;

use App\Models\JadwalIbadah;
use App\Models\KategoriIbadah;
use Illuminate\Http\Request;

class JadwalIbadahController extends Controller
{
    public function index()
    {
        $jadwals = JadwalIbadah::with('kategoriIbadah')->get();
        return view('dashboard.jadwal_ibadah.index', compact('jadwals'));
    }


    public function create()
    {
        $jenis_ibadah = KategoriIbadah::pluck('nama', 'id');
        return view('dashboard.jadwal_ibadah.create', compact('jenis_ibadah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_ibadah_id' => 'required',
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'tempat' => 'required|string|max:100',
            'bahasa' => 'required|string|max:50',
            'pendeta' => 'nullable|string|max:100',
            'tema' => 'nullable|string|max:200',
            'liturgis' => 'nullable|string',
            'keterangan' => 'nullable|string|max:255',
            'is_aktif' => 'required|boolean',
        ]);

        JadwalIbadah::create($request->all());

        return redirect()->route('dashboard.jadwal-ibadah.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jadwal = JadwalIbadah::with('kategoriIbadah')->findOrFail($id);

        $jadwal_lain = JadwalIbadah::where('jenis_ibadah_id', $jadwal->jenis_ibadah_id)
            ->where('id', '!=', $jadwal->id)
            ->orderBy('tanggal', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard.jadwal_ibadah.show', compact('jadwal', 'jadwal_lain'));
    }


    public function edit($id)
    {
        $jadwal = JadwalIbadah::findOrFail($id);
        $jenis_ibadah = KategoriIbadah::pluck('nama', 'id');
        return view('dashboard.jadwal_ibadah.edit', compact('jadwal', 'jenis_ibadah'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalIbadah::findOrFail($id);

        $request->validate([
            'jenis_ibadah_id' => 'required',
            'tanggal' => 'required|string',
            'jam' => 'required|string',
            'tempat' => 'required|string|max:100',
            'bahasa' => 'required|string|max:50',
            'pendeta' => 'nullable|string|max:100',
            'tema' => 'nullable|string|max:200',
            'liturgis' => 'nullable|string',
            'keterangan' => 'nullable|string|max:255',
            'is_aktif' => 'required|boolean',
        ]);

        $jadwal->update($request->all());

        return redirect()->route('dashboard.jadwal-ibadah.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        JadwalIbadah::destroy($id);
        return redirect()->route('dashboard.jadwal-ibadah.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
