@extends('layout.app')

@section('title', 'Kolekta & Natsar - GMIT Pelita Ne\'e')
@section('page-title', 'Data Kolekta & Natsar')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/administrasi') }}">Administrasi Keuangan</a></li>
    <li class="breadcrumb-item active">Kolekta & Natsar</li>
@endsection

@section('content')
<!-- Header Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <i class="ti ti-info-circle me-3 fs-4"></i>
                <div>
                    <h6 class="mb-1 fw-bold">Informasi Kolekta & Natsar</h6>
                    <p class="mb-0 small">Data kolekta mingguan dan persembahan natsar (natal & paskah) GMIT Pelita Ne'e. Data ditampilkan secara transparan untuk akuntabilitas kepada jemaat.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Kolekta</h6>
                        <h4 class="mb-0">Rp {{ number_format($data->where('jenis_administrasi', 'kolekta')->sum('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                    <i class="ti ti-hand-heart fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Natsar</h6>
                        <h4 class="mb-0">Rp {{ number_format($data->where('jenis_administrasi', 'natsar')->sum('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                    <i class="ti ti-gift fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="ti ti-coins me-2"></i>Riwayat Kolekta dan Natsar</h5>
            <span class="badge bg-info">{{ $data->count() }} Records</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle" id="kolektaNatsarTable" style="width:100%;">
                <thead class="table-primary">
                    <tr>
                        <th><i class="ti ti-category me-1"></i>JENIS ADMINISTRASI</th>
                        <th><i class="ti ti-calendar me-1"></i>TANGGAL</th>
                        <th><i class="ti ti-currency-rupiah me-1"></i>JUMLAH</th>
                        <th><i class="ti ti-note me-1"></i>KETERANGAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>
                                @if($item->jenis_administrasi == 'kolekta')
                                    <span class="badge bg-primary text-uppercase">
                                        <i class="ti ti-hand-heart me-1"></i>{{ $item->jenis_administrasi }}
                                    </span>
                                @else
                                    <span class="badge bg-success text-uppercase">
                                        <i class="ti ti-gift me-1"></i>{{ $item->jenis_administrasi }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-medium">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                                <br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal)->format('l') }}</small>
                            </td>
                            <td>
                                <span class="fw-bold text-success">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <span class="text-muted">{{ $item->keterangan ?: '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <i class="ti ti-inbox fs-1 text-muted"></i>
                                <div class="mt-2">
                                    <h6 class="text-muted">Belum Ada Data</h6>
                                    <p class="text-muted small">Data kolekta dan natsar akan ditampilkan di sini</p>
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
        $('#kolektaNatsarTable').DataTable({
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
