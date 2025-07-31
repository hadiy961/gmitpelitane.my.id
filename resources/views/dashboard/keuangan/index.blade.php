@extends('layout.app')

@section('title', 'Data Keuangan')
@section('page-title', 'Data Keuangan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Keuangan</li>
@endsection

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    @if($currentFilter)
        <!-- Show only filtered statistics -->
        @php
            $filteredTotal = collect($data->items())->sum('jumlah');
            $iconConfig = match($currentFilter) {
                'kolekta' => ['icon' => 'ri-coins-line', 'color' => 'primary'],
                'natsar' => ['icon' => 'ri-hand-heart-line', 'color' => 'success'],
                'rayon' => ['icon' => 'ri-community-line', 'color' => 'info'],
                'syukuran' => ['icon' => 'ri-gift-line', 'color' => 'warning'],
                'lelang' => ['icon' => 'ri-auction-line', 'color' => 'danger'],
                default => ['icon' => 'ri-file-list-line', 'color' => 'secondary']
            };
        @endphp
        <div class="col-xl-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-{{ $iconConfig['color'] }}-subtle text-{{ $iconConfig['color'] }} rounded-circle fs-3">
                                <i class="{{ $iconConfig['icon'] }}"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total {{ ucfirst($currentFilter) }}</p>
                            <h4 class="mb-0">Rp {{ number_format($filteredTotal, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <div class="col-xl-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-info-subtle text-info rounded-circle fs-3">
                                <i class="ri-file-list-3-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Jumlah Data</p>
                            <h4 class="mb-0">{{ $data->total() }} entri</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Show all statistics -->
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-primary-subtle text-primary rounded-circle fs-3">
                                <i class="ri-coins-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total Kolekta</p>
                            <h4 class="mb-0">Rp {{ number_format(\App\Models\AdministrasiKeuangan::where('jenis_administrasi', 'kolekta')->sum('jumlah'), 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-success-subtle text-success rounded-circle fs-3">
                                <i class="ri-hand-heart-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total Natsar</p>
                            <h4 class="mb-0">Rp {{ number_format(\App\Models\AdministrasiKeuangan::where('jenis_administrasi', 'natsar')->sum('jumlah'), 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-info-subtle text-info rounded-circle fs-3">
                                <i class="ri-community-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total Rayon</p>
                            <h4 class="mb-0">Rp {{ number_format(\App\Models\AdministrasiKeuangan::where('jenis_administrasi', 'rayon')->sum('jumlah'), 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-3">
                                <i class="ri-calculator-line"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Total Keseluruhan</p>
                            <h4 class="mb-0 text-primary">Rp {{ number_format(\App\Models\AdministrasiKeuangan::sum('jumlah'), 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header border-bottom border-dashed">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title mb-0">
                            <i class="ri-file-list-3-line me-2"></i>Daftar Keuangan
                            @if(request('filter'))
                                <span class="badge bg-primary ms-2">
                                    Filter: {{ ucfirst(request('filter')) }}
                                </span>
                            @endif
                        </h4>
                    </div>
                    <div class="col-auto">
                        <div class="d-flex gap-2">
                            <!-- Laporan Button -->
                            <a href="{{ route('dashboard.keuangan.laporan') }}" class="btn btn-info">
                                <i class="ri-file-chart-line me-1"></i>Laporan
                            </a>

                            <!-- Clear Filter Button (only show when filter is active) -->
                            @if(request('filter'))
                                <a href="{{ route('dashboard.keuangan.index') }}"
                                   class="btn btn-outline-danger btn-sm">
                                    <i class="ri-close-line me-1"></i>Reset Filter
                                </a>
                            @endif

                            <!-- Filter Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle {{ request('filter') ? 'active' : '' }}"
                                        type="button"
                                        data-bs-toggle="dropdown">
                                    <i class="ri-filter-3-line me-1"></i>
                                    @if(request('filter'))
                                        Filter: {{ ucfirst(request('filter')) }}
                                    @else
                                        Filter Jenis
                                    @endif
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item {{ !request('filter') ? 'active' : '' }}"
                                           href="{{ route('dashboard.keuangan.index') }}">
                                            <i class="ri-list-check me-2 text-success"></i>Semua Jenis
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    @foreach([
                                        'kolekta' => ['icon' => 'ri-coins-line', 'color' => 'primary'],
                                        'natsar' => ['icon' => 'ri-hand-heart-line', 'color' => 'success'],
                                        'rayon' => ['icon' => 'ri-community-line', 'color' => 'info'],
                                        'syukuran' => ['icon' => 'ri-gift-line', 'color' => 'warning'],
                                        'lelang' => ['icon' => 'ri-auction-line', 'color' => 'danger']
                                    ] as $jenis => $config)
                                        <li>
                                            <a class="dropdown-item {{ request('filter') == $jenis ? 'active' : '' }}"
                                               href="{{ route('dashboard.keuangan.index') }}?filter={{ $jenis }}">
                                                <i class="{{ $config['icon'] }} me-2 text-{{ $config['color'] }}"></i>{{ ucfirst($jenis) }}
                                                @if(request('filter') == $jenis)
                                                    <i class="ri-check-line ms-auto text-success"></i>
                                                @endif
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Add Data Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle"
                                        type="button"
                                        data-bs-toggle="dropdown">
                                    <i class="ri-add-line me-1"></i>Tambah Data
                                </button>
                                <ul class="dropdown-menu">
                                    @foreach([
                                        'kolekta' => ['icon' => 'ri-coins-line', 'desc' => 'Kolekta mingguan'],
                                        'natsar' => ['icon' => 'ri-hand-heart-line', 'desc' => 'Persembahan khusus'],
                                        'rayon' => ['icon' => 'ri-community-line', 'desc' => 'Keuangan rayon'],
                                        'syukuran' => ['icon' => 'ri-gift-line', 'desc' => 'Syukuran'],
                                        'lelang' => ['icon' => 'ri-auction-line', 'desc' => 'Lelang barang']
                                    ] as $val => $config)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('dashboard.keuangan.create', $val) }}">
                                                <div class="d-flex align-items-center">
                                                    <i class="{{ $config['icon'] }} me-2"></i>
                                                    <div>
                                                        <div class="fw-medium">{{ ucfirst($val) }}</div>
                                                        <small class="text-muted">{{ $config['desc'] }}</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ri-check-circle-line me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ri-error-warning-line me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($data->count() > 0)
                    <!-- Table Info -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="text-muted">
                                Menampilkan <strong>{{ $data->count() }}</strong> dari <strong>{{ $data->total() ?? $data->count() }}</strong> entri
                                @if(request('filter'))
                                    <span class="badge bg-light text-dark ms-2">
                                        <i class="ri-filter-line me-1"></i>{{ ucfirst(request('filter')) }}
                                    </span>
                                @endif
                            </span>
                        </div>
                        <div>
                            <small class="text-muted">
                                <i class="ri-information-line me-1"></i>Klik pada baris untuk melihat detail
                            </small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="keuanganTable" style="width: 100%">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 4%">#</th>
                                    <th style="width: 12%">Jenis</th>
                                    <th style="width: 15%">Tanggal</th>
                                    <th style="width: 18%">Jumlah</th>
                                    <th>Detail</th>
                                    <th class="text-center" style="width: 8%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $index => $item)
                                <tr class="table-row-hover" style="cursor: pointer;"
                                    onclick="window.location='{{ route('dashboard.keuangan.show', [$item->jenis_administrasi, $item->id]) }}'">
                                    <td class="text-center fw-semibold text-muted">
                                        {{ $data->hasPages() ? $data->firstItem() + $loop->index : $loop->iteration }}
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($item->jenis_administrasi) {
                                                'kolekta' => 'bg-primary',
                                                'natsar' => 'bg-success',
                                                'rayon' => 'bg-info',
                                                'syukuran' => 'bg-warning',
                                                'lelang' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                            $iconClass = match($item->jenis_administrasi) {
                                                'kolekta' => 'ri-coins-line',
                                                'natsar' => 'ri-hand-heart-line',
                                                'rayon' => 'ri-community-line',
                                                'syukuran' => 'ri-gift-line',
                                                'lelang' => 'ri-auction-line',
                                                default => 'ri-file-list-line'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} fs-11">
                                            <i class="{{ $iconClass }} me-1"></i>{{ ucfirst($item->jenis_administrasi) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold">
                                                <i class="ri-calendar-line me-1 text-muted"></i>{{ $item->tanggal->format('d M Y') }}
                                            </span>
                                            <small class="text-muted">
                                                <i class="ri-time-line me-1"></i>{{ $item->tanggal->diffForHumans() }}
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success fs-14">
                                            <i class="ri-money-dollar-circle-line me-1"></i>{{ $item->formatted_jumlah }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="detail-info">
                                            @php
                                                $details = [];
                                                if($item->rayon) $details[] = ['icon' => 'ri-community-line', 'label' => 'Rayon', 'value' => $item->rayon];
                                                if($item->tempat) $details[] = ['icon' => 'ri-map-pin-line', 'label' => 'Tempat', 'value' => $item->tempat];
                                                if($item->nama_barang) $details[] = ['icon' => 'ri-shopping-bag-line', 'label' => 'Barang', 'value' => $item->nama_barang];
                                                if($item->nama_penjawab) $details[] = ['icon' => 'ri-user-line', 'label' => 'PJ', 'value' => $item->nama_penjawab];
                                                if($item->keterangan) $details[] = ['icon' => 'ri-information-line', 'label' => 'Ket', 'value' => Str::limit($item->keterangan, 30)];
                                            @endphp

                                            @if(count($details) > 0)
                                                @foreach(array_slice($details, 0, 2) as $detail)
                                                    <div class="small text-muted mb-1">
                                                        <i class="{{ $detail['icon'] }} fs-12 me-1 text-primary"></i>
                                                        <span class="fw-medium">{{ $detail['label'] }}:</span> {{ $detail['value'] }}
                                                    </div>
                                                @endforeach
                                                @if(count($details) > 2)
                                                    <small class="text-primary">
                                                        <i class="ri-more-line"></i>+{{ count($details) - 2 }} detail lainnya
                                                    </small>
                                                @endif
                                            @else
                                                <small class="text-muted fst-italic">
                                                    <i class="ri-information-line me-1"></i>Tidak ada detail tambahan
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center" onclick="event.stopPropagation();">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                    type="button"
                                                    data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                <i class="ri-more-2-line"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('dashboard.keuangan.show', [$item->jenis_administrasi, $item->id]) }}">
                                                        <i class="ri-eye-line me-2 text-info"></i>Lihat Detail
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('dashboard.keuangan.edit', [$item->jenis_administrasi, $item->id]) }}">
                                                        <i class="ri-edit-line me-2 text-warning"></i>Edit Data
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('dashboard.keuangan.destroy', $item->id) }}"
                                                          method="POST"
                                                          class="d-inline w-100"
                                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $item->formatted_jenis }} ini?\n\nJumlah: {{ $item->formatted_jumlah }}\nTanggal: {{ $item->tanggal->format('d M Y') }}\n\nData yang dihapus tidak dapat dikembalikan.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="ri-delete-bin-line me-2"></i>Hapus Data
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($data->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <div>
                                <p class="text-muted mb-0 fs-13">
                                    Menampilkan {{ $data->firstItem() }} sampai {{ $data->lastItem() }}
                                    dari {{ $data->total() }} entri
                                </p>
                            </div>
                            <div>
                                {{ $data->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <div class="avatar-lg mx-auto mb-4">
                            <div class="avatar-title bg-soft-primary text-primary rounded-circle fs-2">
                                <i class="ri-file-list-3-line"></i>
                            </div>
                        </div>
                        <h5 class="text-muted mb-3">Belum Ada Data Keuangan</h5>
                        <p class="text-muted mb-4 fs-14">
                            Silakan tambah data keuangan pertama untuk mulai mengelola administrasi gereja Anda
                        </p>

                        <!-- Quick Add Cards -->
                        <div class="row justify-content-center">
                            @foreach([
                                'kolekta' => ['icon' => 'ri-coins-line', 'color' => 'primary', 'desc' => 'Kolekta mingguan'],
                                'natsar' => ['icon' => 'ri-hand-heart-line', 'color' => 'success', 'desc' => 'Persembahan khusus'],
                                'rayon' => ['icon' => 'ri-community-line', 'color' => 'info', 'desc' => 'Keuangan rayon']
                            ] as $jenis => $config)
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div class="card card-hover shadow-sm">
                                        <div class="card-body text-center p-3">
                                            <div class="avatar-sm mx-auto mb-3">
                                                <div class="avatar-title bg-{{ $config['color'] }}-subtle text-{{ $config['color'] }} rounded-circle">
                                                    <i class="{{ $config['icon'] }}"></i>
                                                </div>
                                            </div>
                                            <h6 class="mb-1">{{ ucfirst($jenis) }}</h6>
                                            <p class="text-muted mb-3 fs-13">{{ $config['desc'] }}</p>
                                            <a href="{{ route('dashboard.keuangan.create', $jenis) }}"
                                               class="btn btn-{{ $config['color'] }} btn-sm">
                                                <i class="ri-add-line me-1"></i>Tambah {{ ucfirst($jenis) }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            <div class="dropdown">
                                <button class="btn btn-primary dropdown-toggle"
                                        type="button"
                                        data-bs-toggle="dropdown">
                                    <i class="ri-add-line me-1"></i>Tambah Data Lainnya
                                </button>
                                <ul class="dropdown-menu">
                                    @foreach([
                                        'syukuran' => ['icon' => 'ri-gift-line', 'desc' => 'Syukuran'],
                                        'lelang' => ['icon' => 'ri-auction-line', 'desc' => 'Lelang barang']
                                    ] as $val => $config)
                                        <li>
                                            <a class="dropdown-item" href="{{ route('dashboard.keuangan.create', $val) }}">
                                                <div class="d-flex align-items-center">
                                                    <i class="{{ $config['icon'] }} me-2"></i>
                                                    <div>
                                                        <div class="fw-medium">{{ ucfirst($val) }}</div>
                                                        <small class="text-muted">{{ $config['desc'] }}</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.table-row-hover:hover {
    background-color: rgba(var(--bs-primary-rgb), 0.05) !important;
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

.card-hover:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.detail-info {
    max-width: 280px;
}

.avatar-sm {
    width: 2.25rem;
    height: 2.25rem;
}

.avatar-lg {
    width: 4rem;
    height: 4rem;
}

.fs-11 {
    font-size: 0.75rem;
}

.fs-13 {
    font-size: 0.8125rem;
}

.fs-14 {
    font-size: 0.875rem;
}

.bg-soft-primary {
    background-color: rgba(var(--bs-primary-rgb), 0.1);
}

/* Dropdown menu enhancements */
.dropdown-menu {
    border: 1px solid rgba(0,0,0,.08);
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
    border-radius: 0.5rem;
}

.dropdown-item {
    padding: 0.5rem 1rem;
    transition: all 0.15s ease-in-out;
}

.dropdown-item:hover {
    background-color: rgba(var(--bs-primary-rgb), 0.1);
    color: var(--bs-primary);
}

.dropdown-item.active {
    background-color: rgba(var(--bs-primary-rgb), 0.15);
    color: var(--bs-primary);
    font-weight: 500;
}

.btn.active {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    color: white;
}

.btn-outline-secondary.active {
    background-color: var(--bs-primary);
    border-color: var(--bs-primary);
    color: white;
}

/* Badge improvements */
.badge {
    display: inline-flex;
    align-items: center;
    font-weight: 500;
    padding: 0.35em 0.65em;
}

/* Icon improvements */
[class*="ri-"] {
    font-family: 'remixicon' !important;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    line-height: 1;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.badge i {
    font-size: 0.75rem;
    vertical-align: middle;
}

.avatar-title i {
    line-height: 1;
    vertical-align: middle;
}

</style>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable only if table exists
        if ($('#keuanganTable').length) {
            $('#keuanganTable').DataTable({
                pageLength: 15,
                responsive: true,
                autoWidth: false,
                paging: false, // Disable DataTable pagination since we use Laravel pagination
                info: false,   // Disable DataTable info since we show our own
                order: [[2, 'desc']], // Sort by date descending
                columnDefs: [
                    { targets: [0, 5], className: 'text-center', orderable: false },
                    { targets: [3], className: 'text-start' },
                    { targets: [4], orderable: false, className: 'text-start' }
                ],
                language: {
                    search: '',
                    searchPlaceholder: "🔍 Cari data keuangan...",
                    lengthMenu: "Tampilkan _MENU_ entri per halaman",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                    infoFiltered: "(difilter dari _MAX_ total entri)",
                    emptyTable: "Tidak ada data yang tersedia dalam tabel",
                    paginate: {
                        first: '<i class="ri-skip-back-line"></i>',
                        previous: '<i class="ri-arrow-left-line"></i>',
                        next: '<i class="ri-arrow-right-line"></i>',
                        last: '<i class="ri-skip-forward-line"></i>'
                    },
                    zeroRecords: "Tidak ditemukan data yang sesuai dengan pencarian Anda",
                    processing: '<div class="d-flex align-items-center"><div class="spinner-border spinner-border-sm me-2" role="status"></div>Memproses data...</div>'
                },

            });
        }

        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Add loading state to form submissions
        $('form').on('submit', function() {
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="ri-loader-2-line ri-spin me-1"></i>Memproses...');
            submitBtn.prop('disabled', true);

            // Re-enable button after 10 seconds (fallback)
            setTimeout(function() {
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
            }, 10000);
        });

        // Enhanced hover effects for table rows
        $('#keuanganTable tbody tr').hover(
            function() {
                $(this).addClass('table-row-hover');
            },
            function() {
                $(this).removeClass('table-row-hover');
            }
        );

        // Add click feedback for dropdown buttons
        $('.dropdown-toggle').on('click', function() {
            $(this).addClass('btn-loading');
            setTimeout(() => {
                $(this).removeClass('btn-loading');
            }, 300);
        });

        // Test if Remix Icons are loaded and fallback if needed
        setTimeout(function() {
            const testIcon = $('.ri-coins-line').first();
            if (testIcon.length > 0) {
                const computed = window.getComputedStyle(testIcon[0], ':before');
                const fontFamily = computed.getPropertyValue('font-family');

                if (!fontFamily.includes('remixicon')) {
                    console.warn('Remix Icons not loaded properly, applying fallback');

                    // Fallback mapping for key icons
                    const iconMapping = {
                        'ri-coins-line': 'bi bi-coin',
                        'ri-hand-heart-line': 'bi bi-heart-fill',
                        'ri-community-line': 'bi bi-people-fill',
                        'ri-gift-line': 'bi bi-gift-fill',
                        'ri-auction-line': 'bi bi-hammer',
                        'ri-calendar-line': 'bi bi-calendar3',
                        'ri-time-line': 'bi bi-clock',
                        'ri-money-dollar-circle-line': 'bi bi-currency-dollar',
                        'ri-map-pin-line': 'bi bi-geo-alt',
                        'ri-shopping-bag-line': 'bi bi-bag',
                        'ri-user-line': 'bi bi-person',
                        'ri-information-line': 'bi bi-info-circle',
                        'ri-more-line': 'bi bi-three-dots',
                        'ri-eye-line': 'bi bi-eye',
                        'ri-edit-line': 'bi bi-pencil',
                        'ri-delete-bin-line': 'bi bi-trash'
                    };

                    // Apply fallback icons
                    $.each(iconMapping, function(riClass, biClass) {
                        $('.' + riClass.replace('-', '\\-')).removeClass(riClass).addClass(biClass);
                    });
                }
            }
        }, 1000);
    });

    // Function to show more details in a modal (optional enhancement)
    function showDetailModal(id, jenis) {
        // This can be implemented later for quick preview
        console.log('Show detail for:', id, jenis);
    }

    // Function to export data (optional enhancement)
    function exportData(format) {
        console.log('Export data in format:', format);
        // Implementation for CSV/Excel export can be added here
    }
</script>
@endsection
