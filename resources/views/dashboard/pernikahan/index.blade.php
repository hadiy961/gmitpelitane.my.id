@extends('layout.app')

@section('title', 'Data Pernikahan')
@section('page-title', 'Pernikahan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pernikahan</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center border-bottom border-dashed">
        <h5 class="mb-0">
            <i class="bi bi-heart"></i>
            Daftar Pendaftaran Pernikahan
        </h5>
        <a href="{{ route('dashboard.pernikahan.create') }}" class="btn btn-primary ms-auto">
            <i class="bi bi-plus-circle"></i> Tambah Pendaftaran
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Status -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label for="statusFilter" class="form-label">Filter Status:</label>
                <select id="statusFilter" class="form-select">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table id="pernikahanTable" class="table table-bordered table-striped table-hover align-middle text-nowrap" style="width: 100%">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">#</th>
                        <th width="15%">Nama Laki-laki</th>
                        <th width="15%">Nama Perempuan</th>
                        <th width="10%">No HP</th>
                        <th width="10%">Status</th>
                        <th width="10%">Tanggal Pernikahan</th>
                        <th width="10%">Pendaftar</th>
                        <th width="10%">Tanggal Daftar</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_laki_laki }}</td>
                            <td>{{ $item->nama_perempuan }}</td>
                            <td>{{ $item->no_hp }}</td>
                            <td class="text-center">
                                <x-status-badge :status="$item->status" :status-badge="$item->status_badge" :status-text="$item->status_text" />
                            </td>
                            <td class="text-center">
                                @if($item->tanggal_pernikahan)
                                    {{ $item->tanggal_pernikahan->format('d M Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->user)
                                    {{ $item->user->name }}
                                @else
                                    <small class="text-muted">Admin</small>
                                @endif
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                            <td class="text-center">
                                <x-action-buttons
                                    :item="$item"
                                    module="pernikahan"
                                    :routes="[
                                        'show' => 'dashboard.pernikahan.show',
                                        'edit' => 'dashboard.pernikahan.edit',
                                        'destroy' => 'dashboard.pernikahan.destroy'
                                    ]"
                                />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

<x-approval-modals module="pernikahan" />

@section('scripts')
<x-approval-scripts module="pernikahan" :routes="[
    'approve' => 'dashboard.pernikahan.approve',
    'reject' => 'dashboard.pernikahan.reject'
]" />
<script>
    $(document).ready(function() {
        // Initialize DataTable only if not already initialized
        if (!$.fn.DataTable.isDataTable('#pernikahanTable')) {
            $('#pernikahanTable').DataTable({
                pageLength: 10,
                responsive: true,
                autoWidth: false,
                columnDefs: [
                    { targets: [0, 2, 3, 4, 5, 6, 7, 8], className: 'text-center' }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
        }

        // Status filter functionality
        $('#statusFilter').on('change', function() {
            const status = $(this).val();
            const table = $('#pernikahanTable').DataTable();

            if (status === 'all') {
                table.column(4).search('').draw();
            } else {
                table.column(4).search(status).draw();
            }
        });

        // Enhanced delete confirmation
        $(document).on('submit', 'form[action*="destroy"]', function(e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Hapus Pendaftaran?',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Session notifications
        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonColor: '#28a745'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonColor: '#dc3545'
            });
        @endif
    });
</script>
@endsection
