@extends('layout.app')

@section('title', 'Data Pendaftaran Baptisan Kudus')
@section('page-title', 'Baptisan Kudus')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Baptisan Kudus</li>
@endsection
@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center border-bottom border-dashed">
        <h5 class="mb-0">
            <i class="bi bi-water"></i>
            Daftar Pendaftaran Baptisan Kudus
        </h5>
        <a href="{{ route('dashboard.baptisan-kudus.create') }}" class="btn btn-primary ms-auto">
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
            <table class="table table-bordered table-striped table-hover align-middle text-nowrap" id="baptisanTable">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Jenis Pendaftaran</th>
                        <th>Tempat, Tanggal Lahir</th>
                        <th>Status</th>
                        <th>Tanggal Baptisan</th>
                        <th>Pendaftar</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                @if($item->jenis_pendaftaran === 'orang_lain' && $item->nama_pendaftar)
                                    {{ $item->nama_pendaftar }}
                                    <br><small class="text-muted">mendaftarkan: {{ $item->nama_lengkap }}</small>
                                @else
                                    {{ $item->nama_lengkap }}
                                @endif
                            </td>
                            <td class="text-center">{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="text-center">
                                @if($item->jenis_pendaftaran === 'orang_lain')
                                    <span class="badge bg-info">Untuk Orang Lain</span>
                                    @if($item->hubungan_dengan_calon)
                                        <br><small class="text-muted">{{ $item->hubungan_dengan_calon }}</small>
                                    @endif
                                @else
                                    <span class="badge bg-primary">Untuk Diri Sendiri</span>
                                @endif
                            </td>
                            <td>{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d M Y') }}</td>
                            <td class="text-center">
                                <x-status-badge :status="$item->status" :status-badge="$item->status_badge" :status-text="$item->status_text" />
                            </td>
                            <td class="text-center">
                                @if($item->tanggal_baptisan)
                                    {{ $item->tanggal_baptisan->format('d M Y') }}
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
                                    module="baptisan"
                                    :routes="[
                                        'show' => 'dashboard.baptisan-kudus.show',
                                        'edit' => 'dashboard.baptisan-kudus.edit',
                                        'destroy' => 'dashboard.baptisan-kudus.destroy'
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


@section('scripts')

<script>
    $(document).ready(function() {
        // Initialize DataTable only if not already initialized
            $('#baptisanTable').DataTable({
                pageLength: 10,
                responsive: true,
                autoWidth: false,
                columnDefs: [
                    { targets: [0, 2, 3, 5, 6, 7, 8, 9], className: 'text-center' }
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
            });        // Status filter functionality
        $('#statusFilter').on('change', function() {
            const status = $(this).val();
            const table = $('#baptisanTable').DataTable();

            if (status === 'all') {
                table.column(5).search('').draw();
            } else {
                table.column(5).search(status).draw();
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
