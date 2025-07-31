<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdministrasiKeuangan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KeuanganController extends Controller
{
    private $allowedJenis = ['kolekta', 'natsar', 'rayon', 'syukuran', 'lelang'];

    private function validateJenis($jenis)
    {
        abort_unless(in_array($jenis, $this->allowedJenis), 404);
    }

    public function index(Request $request)
    {
        $query = AdministrasiKeuangan::query();
        $currentFilter = null;

        // Handle filter parameter
        if ($request->has('filter') && !empty($request->filter)) {
            $filter = $request->filter;

            // Validate filter value
            if (in_array($filter, $this->allowedJenis)) {
                $query->where('jenis_administrasi', $filter);
                $currentFilter = $filter;
            }
        }

        $data = $query->orderByDesc('tanggal')->paginate(20);

        // Keep filter parameter in pagination links
        if ($request->has('filter')) {
            $data->appends(['filter' => $request->filter]);
        }

        return view('dashboard.keuangan.index', compact('data', 'currentFilter'));
    }

    public function laporan(Request $request)
    {
        // Get filter parameters
        $tahun = $request->get('tahun', date('Y'));
        $bulan = $request->get('bulan');
        $jenis = $request->get('jenis');
        $dateRange = $request->get('date_range');

        // Base query
        $query = AdministrasiKeuangan::query();

        // Apply filters
        if ($tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        if ($bulan) {
            $query->whereMonth('tanggal', $bulan);
        }

        if ($jenis && in_array($jenis, $this->allowedJenis)) {
            $query->where('jenis_administrasi', $jenis);
        }

        if ($dateRange) {
            $dates = explode(' - ', $dateRange);
            if (count($dates) === 2) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
                $endDate = Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();
                $query->whereBetween('tanggal', [$startDate, $endDate]);
            }
        }

        // Get filtered data
        $data = $query->orderBy('tanggal', 'desc')->get();

        // Calculate statistics
        $statistics = [
            'total_keseluruhan' => $data->sum('jumlah'),
            'total_transaksi' => $data->count(),
            'rata_rata' => $data->count() > 0 ? $data->avg('jumlah') : 0,
            'by_jenis' => []
        ];

        // Group by jenis
        foreach ($this->allowedJenis as $jenisType) {
            $jenisData = $data->where('jenis_administrasi', $jenisType);
            $statistics['by_jenis'][$jenisType] = [
                'total' => $jenisData->sum('jumlah'),
                'count' => $jenisData->count(),
                'percentage' => $statistics['total_keseluruhan'] > 0
                    ? ($jenisData->sum('jumlah') / $statistics['total_keseluruhan']) * 100
                    : 0
            ];
        }

        // Monthly summary for chart
        $monthlyData = [];
        if ($tahun) {
            for ($i = 1; $i <= 12; $i++) {
                $monthData = AdministrasiKeuangan::whereYear('tanggal', $tahun)
                    ->whereMonth('tanggal', $i);

                if ($jenis && in_array($jenis, $this->allowedJenis)) {
                    $monthData->where('jenis_administrasi', $jenis);
                }

                $monthlyData[$i] = [
                    'month' => $i,
                    'month_name' => Carbon::create()->month($i)->locale('id')->translatedFormat('F'),
                    'total' => $monthData->sum('jumlah'),
                    'count' => $monthData->count()
                ];
            }
        }

        // Available years for filter
        $availableYears = AdministrasiKeuangan::selectRaw('YEAR(tanggal) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        if (empty($availableYears)) {
            $availableYears = [date('Y')];
        }

        return view('dashboard.keuangan.laporan', compact(
            'data',
            'statistics',
            'monthlyData',
            'availableYears',
            'tahun',
            'bulan',
            'jenis',
            'dateRange'
        ));
    }

    public function kolektaNatsar()
    {
        $data = AdministrasiKeuangan::whereIn('jenis_administrasi', ['kolekta', 'natsar'])
            ->orderByDesc('tanggal')->get();
        return view('publik.administrasi.kolektaNatsar', compact('data'));
    }

    public function rayon()
    {
        $data = AdministrasiKeuangan::where('jenis_administrasi', 'rayon')
            ->orderByDesc('tanggal')->get();
        return view('publik.administrasi.rayon', compact('data'));
    }

    public function syukuran()
    {
        $data = AdministrasiKeuangan::where('jenis_administrasi', 'syukuran')
            ->orderByDesc('tanggal')->get();
        return view('publik.administrasi.syukuran', compact('data'));
    }

    public function lelang()
    {
        $data = AdministrasiKeuangan::where('jenis_administrasi', 'lelang')
            ->orderByDesc('tanggal')->get();
        return view('publik.administrasi.lelang', compact('data'));
    }

    public function create($jenis)
    {
        $this->validateJenis($jenis);
        return view('dashboard.keuangan.create', compact('jenis'));
    }

    public function store(Request $request, $jenis)
    {
        $this->validateJenis($jenis);

        $rules = [
            'tanggal' => 'required|date|before_or_equal:today',
            'jumlah' => 'required|numeric|min:0',
            'rayon' => 'nullable|string|max:100',
            'tempat' => 'nullable|string|max:255',
            'nama_barang' => 'nullable|string|max:255',
            'nama_penjawab' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:1000',
        ];

        $validated = $request->validate($rules, [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'jumlah.required' => 'Jumlah harus diisi.',
            'jumlah.numeric' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah tidak boleh negatif.',
        ]);

        $validated['jenis_administrasi'] = $jenis;

        try {
            AdministrasiKeuangan::create($validated);
            return redirect()->route('dashboard.keuangan.index')
                ->with('success', 'Data ' . ucfirst($jenis) . ' berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
        }
    }

    public function show($jenis, $id)
    {
        $this->validateJenis($jenis);
        $data = AdministrasiKeuangan::where('jenis_administrasi', $jenis)->findOrFail($id);
        return view('dashboard.keuangan.show', compact('data', 'jenis'));
    }

    public function edit($jenis, $id)
    {
        $this->validateJenis($jenis);
        $data = AdministrasiKeuangan::where('jenis_administrasi', $jenis)->findOrFail($id);
        return view('dashboard.keuangan.edit', compact('data', 'jenis'));
    }

    public function update(Request $request, $jenis, $id)
    {
        $this->validateJenis($jenis);

        $rules = [
            'tanggal' => 'required|date|before_or_equal:today',
            'jumlah' => 'required|numeric|min:0',
            'rayon' => 'nullable|string|max:100',
            'tempat' => 'nullable|string|max:255',
            'nama_barang' => 'nullable|string|max:255',
            'nama_penjawab' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:1000',
        ];

        $validated = $request->validate($rules, [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'jumlah.required' => 'Jumlah harus diisi.',
            'jumlah.numeric' => 'Jumlah harus berupa angka.',
            'jumlah.min' => 'Jumlah tidak boleh negatif.',
        ]);

        try {
            $data = AdministrasiKeuangan::where('jenis_administrasi', $jenis)->findOrFail($id);
            $data->update($validated);

            return redirect()->route('dashboard.keuangan.index')
                ->with('success', 'Data ' . ucfirst($jenis) . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
        }
    }

    public function destroy($id)
    {
        try {
            $data = AdministrasiKeuangan::findOrFail($id);
            $jenis = $data->jenis_administrasi;
            $data->delete();

            return redirect()->route('dashboard.keuangan.index')
                ->with('success', 'Data ' . ucfirst($jenis) . ' berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }
}
