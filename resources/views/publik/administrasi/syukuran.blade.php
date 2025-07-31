@extends('layout.app')

@section('title', 'Administrasi Syukuran - GMIT Pelita Ne\'e')
@section('page-title', 'Data Administrasi Syukuran')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/administrasi') }}">Administrasi Keuangan</a></li>
    <li class="breadcrumb-item active">Syukuran</li>
@endsection

@section('content')
<!-- Header Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-success border-0 shadow-sm">
            <div class="d-flex align-items-center">
                <i class="ti ti-heart-handshake me-3 fs-4"></i>
                <div>
                    <h6 class="mb-1 fw-bold">Administrasi Syukuran</h6>
                    <p class="mb-0 small">Data administrasi dari berbagai acara syukuran yang diselenggarakan oleh jemaat GMIT Pelita Ne'e. Setiap syukuran adalah wujud rasa syukur kepada Tuhan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Total Syukuran</h6>
                        <h4 class="mb-0">Rp {{ number_format($data->sum('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                    <i class="ti ti-heart-handshake fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Jumlah Acara</h6>
                        <h4 class="mb-0">{{ $data->count() }}</h4>
                    </div>
                    <i class="ti ti-calendar-event fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-1">Rata-rata</h6>
                        <h4 class="mb-0">Rp {{ number_format($data->avg('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                    <i class="ti ti-chart-line fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-light">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="ti ti-heart-handshake me-2"></i>Riwayat Syukuran</h5>
            <span class="badge bg-success">{{ $data->count() }} Acara</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle" id="syukuranTable" style="width:100%;">
                <thead class="table-success">
                    <tr>
                        <th><i class="ti ti-map-pin me-1"></i>RAYON</th>
                        <th><i class="ti ti-home me-1"></i>TEMPAT</th>
                        <th><i class="ti ti-calendar me-1"></i>TANGGAL</th>
                        <th><i class="ti ti-currency-rupiah me-1"></i>JUMLAH</th>
                        <th><i class="ti ti-note me-1"></i>KETERANGAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td>
                                <span class="badge bg-primary">
                                    <i class="ti ti-map-pin me-1"></i>{{ $item->rayon ?: 'Umum' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $item->tempat ?: '-' }}</span>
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
                            <td colspan="5" class="text-center py-4">
                                <i class="ti ti-inbox fs-1 text-muted"></i>
                                <div class="mt-2">
                                    <h6 class="text-muted">Belum Ada Data</h6>
                                    <p class="text-muted small">Data syukuran akan ditampilkan di sini</p>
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
        $('#syukuranTable').DataTable({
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
