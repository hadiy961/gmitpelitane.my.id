@extends('layout.app')

@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kelola Pengguna</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center border-bottom border-dashed">
        <h5 class="mb-0">Daftar Pengguna</h5>
        <a href="{{ route('dashboard.pengguna.create') }}" class="btn btn-primary ms-auto">
            <i class="fas fa-plus me-1"></i>Tambah Pengguna
        </a>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table id="penggunaTable" class="table table-bordered table-striped table-hover align-middle text-nowrap" style="width: 100%">
                <thead class="table-light text-center">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status Email</th>
                        <th>Login Terakhir</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-2">
                                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $item->name }}</h6>
                                        @if($item->id === auth()->id())
                                            <small class="text-muted">(Anda)</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->email }}</td>
                            <td class="text-center">
                                @if($item->roles->isNotEmpty())
                                    @php
                                        $roleClass = match($item->roles->first()->name) {
                                            'admin' => 'bg-danger',
                                            'jemaat' => 'bg-success',
                                            'tamu' => 'bg-secondary',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $roleClass }}">{{ ucfirst($item->roles->first()->name) }}</span>
                                @else
                                    <span class="badge bg-light text-dark">Tidak ada role</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->email_verified_at)
                                    <span class="badge bg-success">
                                        <i class="ri-shield-check-line me-1"></i>Terverifikasi
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="ri-error-warning-line me-1"></i>Belum Verifikasi
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->last_login_at)
                                    {{ \Carbon\Carbon::parse($item->last_login_at)->diffForHumans() }}
                                    <br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($item->last_login_at)->format('d M Y, H:i') }}</small>
                                @else
                                    <span class="text-muted">Belum pernah login</span>
                                @endif
                            </td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                                <br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</small>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-soft-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ri-more-fill align-middle"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a href="{{ route('dashboard.pengguna.show', $item->id) }}" class="dropdown-item">
                                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i>Lihat Detail
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('dashboard.pengguna.edit', $item->id) }}" class="dropdown-item">
                                                <i class="ri-pencil-fill align-bottom me-2 text-muted"></i>Edit
                                            </a>
                                        </li>
                                        @if($item->id !== auth()->id())
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('dashboard.pengguna.destroy', $item->id) }}"
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $item->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="ri-delete-bin-fill align-bottom me-2"></i>Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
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
        $('#penggunaTable').DataTable({
            responsive: true,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            },
            columnDefs: [
                { orderable: false, targets: [7] }, // Disable ordering on action column
                { responsivePriority: 1, targets: [1, 7] }, // Priority for name and action columns
                { responsivePriority: 2, targets: [2, 3] }, // Priority for email and role columns
                { className: "text-center", targets: [0, 3, 4, 5, 6, 7] } // Center align specific columns
            ],
            order: [[6, 'desc']], // Order by registration date descending
            pageLength: 25,
            scrollX: true
        });
    });
</script>
@endsection
