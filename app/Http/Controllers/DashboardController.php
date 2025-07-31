<?php

namespace App\Http\Controllers;

use App\Models\PembaptisanKudus;
use App\Models\PeneguhanSidi;
use App\Models\Pernikahan;
use App\Models\AdministrasiKeuangan;
use App\Models\JadwalIbadah;
use App\Models\KategoriIbadah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics for cards
        $stats = [
            'baptisan' => [
                'total' => PembaptisanKudus::count(),
                'menunggu' => PembaptisanKudus::where('status', 'menunggu')->count(),
                'disetujui' => PembaptisanKudus::where('status', 'disetujui')->count(),
                'selesai' => PembaptisanKudus::where('status', 'selesai')->count(),
            ],
            'sidi' => [
                'total' => PeneguhanSidi::count(),
                'menunggu' => PeneguhanSidi::where('status_approval', 'menunggu')->count(),
                'disetujui' => PeneguhanSidi::where('status_approval', 'disetujui')->count(),
                'selesai' => PeneguhanSidi::where('status_approval', 'selesai')->count(),
            ],
            'pernikahan' => [
                'total' => Pernikahan::count(),
                'menunggu' => Pernikahan::where('status', 'menunggu')->count(),
                'disetujui' => Pernikahan::where('status', 'disetujui')->count(),
                'selesai' => Pernikahan::where('status', 'selesai')->count(),
            ],
            'ibadah' => [
                'total' => JadwalIbadah::count(),
                'aktif' => JadwalIbadah::where('is_aktif', true)->count(),
                'bulan_ini' => JadwalIbadah::whereMonth('tanggal', Carbon::now()->month)
                    ->whereYear('tanggal', Carbon::now()->year)->count(),
                'minggu_ini' => JadwalIbadah::whereBetween('tanggal', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->count(),
            ],
            'pengguna' => [
                'total' => User::count(),
                'admin' => User::whereHas('roles', function($q) {
                    $q->where('name', 'admin');
                })->count(),
                'user' => User::whereHas('roles', function($q) {
                    $q->where('name', 'user');
                })->count(),
                'bulan_ini' => User::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)->count(),
            ],
            'notifications' => [
                'total' => Auth::user()->notifications()->count(),
                'unread' => Auth::user()->unreadNotifications()->count(),
                'read' => Auth::user()->readNotifications()->count(),
            ]
        ];

        // Financial summary
        $financial = [
            'kolekta' => 'Rp ' . number_format(
                AdministrasiKeuangan::where('jenis_administrasi', 'kolekta')->sum('jumlah'),
                0, ',', '.'
            ),
            'natsar' => 'Rp ' . number_format(
                AdministrasiKeuangan::where('jenis_administrasi', 'natsar')->sum('jumlah'),
                0, ',', '.'
            ),
            'rayon' => 'Rp ' . number_format(
                AdministrasiKeuangan::where('jenis_administrasi', 'rayon')->sum('jumlah'),
                0, ',', '.'
            ),
            'syukuran' => 'Rp ' . number_format(
                AdministrasiKeuangan::where('jenis_administrasi', 'syukuran')->sum('jumlah'),
                0, ',', '.'
            ),
            'lelang' => 'Rp ' . number_format(
                AdministrasiKeuangan::where('jenis_administrasi', 'lelang')->sum('jumlah'),
                0, ',', '.'
            ),
            'total_pemasukan' => 'Rp ' . number_format(
                AdministrasiKeuangan::sum('jumlah'),
                0, ',', '.'
            ),
            'bulan_ini' => 'Rp ' . number_format(
                AdministrasiKeuangan::whereMonth('tanggal', Carbon::now()->month)
                    ->whereYear('tanggal', Carbon::now()->year)
                    ->sum('jumlah'),
                0, ',', '.'
            ),
        ];

        // Recent activities (gabungan dari semua modul)
        $recentActivities = collect();

        // Baptisan Kudus terbaru
        $baptisan = PembaptisanKudus::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Peneguhan Sidi terbaru
        $sidi = PeneguhanSidi::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Pernikahan terbaru
        $pernikahan = Pernikahan::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Jadwal Ibadah terbaru
        $ibadah = JadwalIbadah::with('kategoriIbadah')
            ->latest()
            ->take(5)
            ->get();

        // Gabungkan semua dan urutkan berdasarkan created_at
        $recentActivities = $baptisan->concat($sidi)
            ->concat($pernikahan)
            ->concat($ibadah)
            ->sortByDesc('created_at');

        // Recent notifications
        $recentNotifications = Auth::user()->notifications()
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'stats',
            'financial',
            'recentActivities',
            'recentNotifications'
        ));
    }

    /**
     * Get monthly statistics for charts
     */
    public function getMonthlyStats()
    {
        $currentYear = Carbon::now()->year;

        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData[] = [
                'month' => Carbon::createFromDate($currentYear, $month, 1)->format('M'),
                'baptisan' => PembaptisanKudus::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->count(),
                'sidi' => PeneguhanSidi::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->count(),
                'pernikahan' => Pernikahan::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->count(),
                'ibadah' => JadwalIbadah::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->count(),
                'pengguna' => User::whereYear('created_at', $currentYear)
                    ->whereMonth('created_at', $month)
                    ->count(),
                'keuangan' => AdministrasiKeuangan::whereYear('tanggal', $currentYear)
                    ->whereMonth('tanggal', $month)
                    ->sum('jumlah'),
            ];
        }

        return response()->json($monthlyData);
    }

    /**
     * Get financial breakdown by type
     */
    public function getFinancialBreakdown()
    {
        $breakdown = AdministrasiKeuangan::select('jenis_administrasi')
            ->selectRaw('SUM(jumlah) as total')
            ->groupBy('jenis_administrasi')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => ucfirst(str_replace('_', ' ', $item->jenis_administrasi)),
                    'value' => $item->total,
                    'formatted' => 'Rp ' . number_format($item->total, 0, ',', '.')
                ];
            });

        return response()->json($breakdown);
    }
}
