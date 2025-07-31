@extends('layout.app')

@section('title', 'Administrasi Lelang - GMIT Pelita Ne\'e')
@section('page-title', 'Data Administrasi Lelang')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/administrasi') }}">Administrasi Keuangan</a></li>
    <li class="breadcrumb-item active">Lelang</li>
@endsection

@section('content')
<!-- Header Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-warning border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <i class="ti ti-hammer me-3 fs-4"></i>
                <div>
                    <h6 class="mb-1 fw-bold">Administrasi Lelang Amal</h6>
                    <p class="mb-0 small">Data lelang amal yang dilaksanakan dalam berbagai acara gereja. Hasil lelang digunakan untuk mendukung program-program pelayanan GMIT Pelita Ne'e.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Lelang</h6>
                        <h4 class="mb-0">Rp {{ number_format($data->sum('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                    <i class="ti ti-hammer fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Jumlah Item</h6>
                        <h4 class="mb-0">{{ $data->count() }}</h4>
                    </div>
                    <i class="ti ti-package fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Rata-rata</h6>
                        <h4 class="mb-0">Rp {{ number_format($data->avg('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                    <i class="ti ti-chart-pie fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Tertinggi</h6>
                        <h4 class="mb-0">Rp {{ number_format($data->max('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                    <i class="ti ti-trophy fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="ti ti-hammer me-2"></i>Riwayat Lelang Amal</h5>
            <span class="badge bg-warning">{{ $data->count() }} Items</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle" id="lelangTable" style="width:100%;">
                <thead class="table-warning">
                    <tr>
                        <th><i class="ti ti-package me-1"></i>NAMA BARANG</th>
                        <th><i class="ti ti-user me-1"></i>PENJAWAB</th>
                        <th><i class="ti ti-calendar me-1"></i>TANGGAL</th>
                        <th><i class="ti ti-currency-rupiah me-1"></i>JUMLAH</th>
                        <th><i class="ti ti-map-pin me-1"></i>RAYON</th>
                        <th><i class="ti ti-note me-1"></i>KETERANGAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>
                                <span class="fw-bold text-primary text-uppercase">{{ $item->nama_barang }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column align-items-center">
                                    <span class="fw-medium">{{ $item->nama_penjawab }}</span>
                                    @if($item->rayon)
                                        <span class="badge bg-primary badge-sm">{{ $item->rayon }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                                <br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('l') }}</small>
                            </td>
                            <td>
                                <span class="fw-bold text-success">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                                @if($item->jumlah == $data->max('jumlah'))
                                    <br><span class="badge bg-warning badge-sm"><i class="ti ti-trophy me-1"></i>Tertinggi</span>
                                @endif
                            </td>
                            <td>
                                @if($item->rayon)
                                    <span class="badge bg-info">{{ $item->rayon }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted">{{ $item->keterangan ?: '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="ti ti-inbox fs-1 text-muted"></i>
                                <div class="mt-2">
                                    <h6 class="text-muted">Belum Ada Data</h6>
                                    <p class="text-muted small">Data lelang amal akan ditampilkan di sini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $('#lelangTable').DataTable({
            pageLength: 10,
            ordering: false,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ entri",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                paginate: {
                    previous: "<",
                    next: ">"
                },
                emptyTable: "Tidak ada data tersedia"
            },
            columnDefs: [
                { targets: [0, 1, 2], className: 'text-center' }
            ]
        });
    });
</script>
@endsection
