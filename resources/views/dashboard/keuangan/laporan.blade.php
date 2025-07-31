@extends('layout.app')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.keuangan.index') }}">Keuangan</a></li>
    <li class="breadcrumb-item active">Laporan</li>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="ri-filter-line me-2"></i>Filter Laporan</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('dashboard.keuangan.laporan') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Tahun</label>
                        <select name="tahun" class="form-select">
                            @foreach($availableYears as $year)
                                <option value="{{ $year }}" {{ $tahun == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select">
                            <option value="">Semua Bulan</option>
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jenis</label>
                        <select name="jenis" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="kolekta" {{ $jenis == 'kolekta' ? 'selected' : '' }}>Kolekta</option>
                            <option value="natsar" {{ $jenis == 'natsar' ? 'selected' : '' }}>Natsar</option>
                            <option value="rayon" {{ $jenis == 'rayon' ? 'selected' : '' }}>Rayon</option>
                            <option value="syukuran" {{ $jenis == 'syukuran' ? 'selected' : '' }}>Syukuran</option>
                            <option value="lelang" {{ $jenis == 'lelang' ? 'selected' : '' }}>Lelang</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-search-line me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-primary border-3">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle text-primary rounded-circle fs-3">
                            <i class="ri-money-dollar-circle-line"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total Keseluruhan</p>
                        <h4 class="mb-0 text-primary">Rp {{ number_format($statistics['total_keseluruhan'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-success border-3">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle text-success rounded-circle fs-3">
                            <i class="ri-file-list-3-line"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total Transaksi</p>
                        <h4 class="mb-0 text-success">{{ number_format($statistics['total_transaksi']) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-info border-3">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle text-info rounded-circle fs-3">
                            <i class="ri-bar-chart-line"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Rata-rata</p>
                        <h4 class="mb-0 text-info">Rp {{ number_format($statistics['rata_rata'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-start border-warning border-3">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-3">
                            <i class="ri-calendar-line"></i>
                        </span>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Periode</p>
                        <h6 class="mb-0 text-warning">
                            @if($bulan)
                                {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}
                            @else
                                {{ $tahun }}
                            @endif
                        </h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart and Summary by Jenis -->
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="ri-pie-chart-line me-2"></i>Distribusi Berdasarkan Jenis</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($statistics['by_jenis'] as $jenisType => $stat)
                        @php
                            $badgeColors = [
                                'kolekta' => 'primary',
                                'natsar' => 'success',
                                'rayon' => 'info',
                                'syukuran' => 'warning',
                                'lelang' => 'danger'
                            ];
                            $color = $badgeColors[$jenisType] ?? 'secondary';
                        @endphp
                        <div class="col-md-6 mb-3">
                            <div class="d-flex justify-content-between align-items-center p-2 border rounded">
                                <div>
                                    <span class="badge bg-{{ $color }}-subtle text-{{ $color }} fs-11">{{ ucfirst($jenisType) }}</span>
                                    <div class="mt-1">
                                        <h6 class="mb-0">Rp {{ number_format($stat['total'], 0, ',', '.') }}</h6>
                                        <small class="text-muted">{{ $stat['count'] }} transaksi</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="fs-13 text-{{ $color }}">{{ number_format($stat['percentage'], 1) }}%</span>
                                    <div class="progress mt-1" style="height: 4px; width: 60px;">
                                        <div class="progress-bar bg-{{ $color }}" style="width: {{ $stat['percentage'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="ri-table-line me-2"></i>Data Detail</h5>
                <div>
                    <button type="button" class="btn btn-success btn-sm" onclick="exportToExcel()">
                        <i class="ri-file-excel-line me-1"></i>Export Excel
                    </button>
                    <button type="button" class="btn btn-info btn-sm" onclick="window.print()">
                        <i class="ri-printer-line me-1"></i>Print
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($data->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="laporanTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="12%">Tanggal</th>
                                    <th width="15%">Jenis</th>
                                    <th width="18%">Jumlah</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $index => $item)
                                <tr>
                                    <td class="text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('l') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeColors = [
                                                'kolekta' => 'primary',
                                                'natsar' => 'success',
                                                'rayon' => 'info',
                                                'syukuran' => 'warning',
                                                'lelang' => 'danger'
                                            ];
                                            $color = $badgeColors[$item->jenis_administrasi] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }}-subtle text-{{ $color }} fs-11">
                                            {{ ucfirst($item->jenis_administrasi) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success fs-14">
                                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="detail-info">
                                            @if($item->rayon)
                                                <small class="text-muted d-block"><i class="ri-map-pin-line me-1"></i>{{ $item->rayon }}</small>
                                            @endif
                                            @if($item->tempat)
                                                <small class="text-muted d-block"><i class="ri-building-line me-1"></i>{{ $item->tempat }}</small>
                                            @endif
                                            @if($item->keterangan)
                                                <small class="text-muted d-block"><i class="ri-information-line me-1"></i>{{ Str::limit($item->keterangan, 50) }}</small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="avatar-lg mx-auto mb-4">
                            <div class="avatar-title bg-soft-primary text-primary rounded-circle fs-2">
                                <i class="ri-file-list-3-line"></i>
                            </div>
                        </div>
                        <h5 class="text-muted mb-3">Tidak Ada Data</h5>
                        <p class="text-muted mb-4">Tidak ada data yang sesuai dengan filter yang dipilih</p>
                        <a href="{{ route('dashboard.keuangan.laporan') }}" class="btn btn-primary">
                            <i class="ri-refresh-line me-1"></i>Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.fs-11 { font-size: 0.75rem; }
.fs-12 { font-size: 0.8rem; }
.fs-13 { font-size: 0.8125rem; }
.fs-14 { font-size: 0.875rem; }

.bg-soft-primary {
    background-color: rgba(var(--bs-primary-rgb), 0.1);
}

.avatar-sm {
    width: 2.25rem;
    height: 2.25rem;
}

.avatar-lg {
    width: 4rem;
    height: 4rem;
}

@media print {
    .card-header .btn,
    .breadcrumb,
    .btn {
        display: none !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTable
    if ($('#laporanTable').length) {
        $('#laporanTable').DataTable({
            pageLength: 25,
            responsive: true,
            autoWidth: false,
            order: [[1, 'desc']], // Sort by date descending
            columnDefs: [
                { targets: [0], className: 'text-center', orderable: false },
                { targets: [3], className: 'text-end' }
            ],
            language: {
                search: '',
                searchPlaceholder: "🔍 Cari data...",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                infoFiltered: "(difilter dari _MAX_ total entri)",
                emptyTable: "Tidak ada data yang tersedia",
                paginate: {
                    first: '<i class="ri-skip-back-line"></i>',
                    previous: '<i class="ri-arrow-left-line"></i>',
                    next: '<i class="ri-arrow-right-line"></i>',
                    last: '<i class="ri-skip-forward-line"></i>'
                },
                zeroRecords: "Tidak ditemukan data yang sesuai"
            }
        });
    }

    // Monthly Chart
    @if(!empty($monthlyData))
    const monthlyData = @json(array_values($monthlyData));
    const categories = monthlyData.map(item => item.month_name);
    const values = monthlyData.map(item => item.total);

    const options = {
        series: [{
            name: 'Total',
            data: values
        }],
        chart: {
            type: 'line',
            height: 280,
            toolbar: { show: false }
        },
        colors: ['#3B82F6'],
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        xaxis: {
            categories: categories,
            labels: {
                style: { fontSize: '12px' }
            }
        },
        yaxis: {
            labels: {
                formatter: function (val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                },
                style: { fontSize: '12px' }
            }
        },
        grid: {
            borderColor: '#e7e7e7',
            strokeDashArray: 3
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                }
            }
        }
    };

    const chart = new ApexCharts(document.querySelector("#monthlyChart"), options);
    chart.render();
    @else
    document.getElementById('monthlyChart').innerHTML = '<div class="text-center py-5 text-muted">Tidak ada data untuk ditampilkan</div>';
    @endif
});

function exportToExcel() {
    const table = document.getElementById('laporanTable');
    const ws = XLSX.utils.table_to_sheet(table);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Laporan Keuangan");

    const filename = 'Laporan_Keuangan_' + new Date().toISOString().slice(0,10) + '.xlsx';
    XLSX.writeFile(wb, filename);
}
</script>

<!-- ApexCharts and XLSX -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
@endsection
