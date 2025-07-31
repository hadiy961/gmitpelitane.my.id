@extends('layout.app')

@section('title', 'Data Peneguhan Sidi')
@section('page-title', 'Peneguhan Sidi')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Peneguhan Sidi</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center border-bottom border-dashed">
        <h5 class="mb-0">
            <i class="bi bi-person-check"></i>
            Daftar Pendaftaran Peneguhan Sidi
        </h5>
        <a href="{{ route('dashboard.sidi.create') }}" class="btn btn-primary ms-auto">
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
            <table id="sidiTable" class="table table-bordered table-striped table-hover align-middle text-nowrap" style="width: 100%">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">#</th>
                        <th width="20%">Nama Lengkap</th>
                        <th width="15%">Tempat, Tanggal Lahir</th>
                        <th width="10%">Status</th>
                        <th width="10%">Tanggal Sidi</th>
                        <th width="15%">Pendaftar</th>
                        <th width="10%">Tanggal Daftar</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sidi as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_lengkap }}</td>
                            <td>{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d M Y') }}</td>
                            <td class="text-center">
                                <x-status-badge :status="$item->status" :status-badge="$item->status_badge" :status-text="$item->status_text" />
                            </td>
                            <td class="text-center">
                                @if($item->tanggal_sidi)
                                    {{ $item->tanggal_sidi->format('d M Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->user)
                                    {{ $item->user->name }}
                                    <br><small class="text-muted">{{ $item->user->email }}</small>
                                @else
                                    <small class="text-muted">Admin Input</small>
                                @endif
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                            <td class="text-center">
                                <x-action-buttons
                                    :item="$item"
                                    module="sidi"
                                    :routes="[
                                        'show' => 'dashboard.sidi.show',
                                        'edit' => 'dashboard.sidi.edit',
                                        'destroy' => 'dashboard.sidi.destroy'
                                    ]"
                                />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $sidi->links() }}
        </div>
    </div>
</div>
@endsection

<x-approval-modals module="sidi" />

@section('scripts')
<x-approval-scripts module="sidi" :routes="[
    'approve' => 'dashboard.sidi.approve',
    'reject' => 'dashboard.sidi.reject'
]" />
<script>
    $(document).ready(function() {
        // Initialize DataTable only if not already initialized
        if (!$.fn.DataTable.isDataTable('#sidiTable')) {
            $('#sidiTable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json'
                },
                pageLength: 25,
                order: [[6, 'desc']] // Sort by created_at column (index 6, 0-based)
            });
        }

        // Status filter functionality
        $('#statusFilter').on('change', function() {
            const status = $(this).val();
            const table = $('#sidiTable').DataTable();

            if (status === 'all') {
                table.column(3).search('').draw();
            } else {
                table.column(3).search(status).draw();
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
