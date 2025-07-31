@extends('layout.app')

@section('title', 'Detail Pengguna')
@section('page-title', 'Detail Pengguna')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.pengguna.index') }}">Kelola Pengguna</a></li>
    <li class="breadcrumb-item active">Detail Pengguna</li>
@endsection

@section('content')
<div class="row">
    <!-- Profile Card -->
    <div class="col-xxl-4 col-lg-5">
        <div class="card">
            <div class="card-body text-center">
                <div class="profile-user position-relative d-inline-block mx-auto mb-4">
                    <img src="{{ $item->photo_url }}"
                         class="rounded-circle avatar-xl img-thumbnail"
                         alt="{{ $item->name }}" style="width: 120px; height: 120px; object-fit: cover;">
                    @if($item->id === auth()->id())
                        <div class="position-absolute bottom-0 end-0">
                            <span class="badge bg-success rounded-pill">Anda</span>
                        </div>
                    @endif
                </div>
                <h5 class="fs-18 mb-1">{{ $item->name }}</h5>
                <p class="text-muted mb-2">{{ $item->email }}</p>

                @if($item->roles->isNotEmpty())
                    @php
                        $roleClass = match($item->roles->first()->name) {
                            'admin' => 'bg-danger',
                            'jemaat' => 'bg-success',
                            'tamu' => 'bg-secondary',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $roleClass }} fs-12 mb-3">{{ ucfirst($item->roles->first()->name) }}</span>
                @else
                    <span class="badge bg-light text-dark fs-12 mb-3">Tidak ada role</span>
                @endif

                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="mb-1">{{ \Carbon\Carbon::parse($item->created_at)->diffInDays() }}</h5>
                            <p class="text-muted mb-0">Hari Bergabung</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div>
                            <h5 class="mb-1">
                                @if($item->last_login_at)
                                    {{ \Carbon\Carbon::parse($item->last_login_at)->diffInDays() }}
                                @else
                                    -
                                @endif
                            </h5>
                            <p class="text-muted mb-0">Hari Terakhir Login</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('dashboard.pengguna.edit', $item->id) }}" class="btn btn-warning">
                        <i class="ri-edit-line me-1"></i>Edit Pengguna
                    </a>

                    @if($item->id !== auth()->id())
                        <form action="{{ route('dashboard.pengguna.destroy', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $item->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="ri-delete-bin-line me-1"></i>Hapus Pengguna
                            </button>
                        </form>
                    @else
                        <button class="btn btn-outline-secondary" disabled>
                            <i class="ri-delete-bin-line me-1"></i>Tidak dapat hapus akun sendiri
                        </button>
                    @endif

                    <a href="{{ route('dashboard.pengguna.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Information -->
    <div class="col-xxl-8 col-lg-7">
        <!-- Personal Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-user-line me-2"></i>Informasi Personal
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td class="fw-semibold text-muted" style="width: 40%;">Nama Lengkap</td>
                                        <td>{{ $item->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">Email</td>
                                        <td>
                                            {{ $item->email }}
                                            @if($item->email_verified_at)
                                                <i class="ri-verified-badge-line text-success ms-1" title="Email Terverifikasi"></i>
                                            @else
                                                <i class="ri-error-warning-line text-warning ms-1" title="Email Belum Terverifikasi"></i>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">No. Handphone</td>
                                        <td>{{ $item->phone ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">Jenis Kelamin</td>
                                        <td>
                                            @if($item->gender)
                                                {{ $item->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                <i class="ri-{{ $item->gender == 'L' ? 'men' : 'women' }}-line ms-1"></i>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">Tanggal Lahir</td>
                                        <td>
                                            @if($item->birth_date)
                                                {{ $item->birth_date->format('d M Y') }}
                                                @if($item->age)
                                                    <span class="text-muted">({{ $item->age }} tahun)</span>
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td class="fw-semibold text-muted" style="width: 40%;">Role</td>
                                        <td>
                                            @if($item->roles->isNotEmpty())
                                                <span class="badge {{ $roleClass ?? 'bg-secondary' }}">
                                                    {{ ucfirst($item->roles->first()->name) }}
                                                </span>
                                            @else
                                                <span class="badge bg-light text-dark">Tidak ada role</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">Status Email</td>
                                        <td>
                                            @if($item->email_verified_at)
                                                <span class="badge bg-success">
                                                    <i class="ri-check-line me-1"></i>Terverifikasi
                                                </span>
                                                <br>
                                                <small class="text-muted">{{ $item->email_verified_at->format('d M Y, H:i') }}</small>
                                            @else
                                                <span class="badge bg-warning">
                                                    <i class="ri-time-line me-1"></i>Belum Verifikasi
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">Tanggal Daftar</td>
                                        <td>
                                            {{ $item->created_at->format('d M Y, H:i') }}
                                            <br>
                                            <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">Login Terakhir</td>
                                        <td>
                                            @if($item->last_login_at)
                                                {{ $item->last_login_at->format('d M Y, H:i') }}
                                                <br>
                                                <small class="text-muted">{{ $item->last_login_at->diffForHumans() }}</small>
                                            @else
                                                <span class="text-muted">Belum pernah login</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold text-muted">Terakhir Update</td>
                                        <td>
                                            {{ $item->updated_at->format('d M Y, H:i') }}
                                            <br>
                                            <small class="text-muted">{{ $item->updated_at->diffForHumans() }}</small>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if($item->address)
                <div class="mt-4">
                    <h6 class="fw-semibold text-muted mb-2">
                        <i class="ri-map-pin-line me-1"></i>Alamat
                    </h6>
                    <p class="mb-0 p-3 bg-light rounded">{{ $item->address }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Account Security -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-shield-line me-2"></i>Keamanan Akun
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    @if($item->email_otp_expires_at)
                                    <tr>
                                        <td class="fw-semibold text-muted" style="width: 50%;">OTP Email</td>
                                        <td>
                                            @if($item->email_otp_expires_at->isFuture())
                                                <span class="badge bg-success">Aktif</span>
                                                <br>
                                                <small class="text-muted">Expires: {{ $item->email_otp_expires_at->format('d M Y, H:i') }}</small>
                                            @else
                                                <span class="badge bg-danger">Expired</span>
                                                <br>
                                                <small class="text-muted">Expired: {{ $item->email_otp_expires_at->format('d M Y, H:i') }}</small>
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                    @if($item->password_reset_otp_expires_at)
                                    <tr>
                                        <td class="fw-semibold text-muted">Password Reset OTP</td>
                                        <td>
                                            @if($item->password_reset_otp_expires_at->isFuture())
                                                <span class="badge bg-success">Aktif</span>
                                                <br>
                                                <small class="text-muted">Expires: {{ $item->password_reset_otp_expires_at->format('d M Y, H:i') }}</small>
                                            @else
                                                <span class="badge bg-danger">Expired</span>
                                                <br>
                                                <small class="text-muted">Expired: {{ $item->password_reset_otp_expires_at->format('d M Y, H:i') }}</small>
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if(!$item->email_otp_expires_at && !$item->password_reset_otp_expires_at)
                <div class="text-center text-muted">
                    <i class="ri-shield-check-line fs-48 mb-2"></i>
                    <p>Tidak ada aktivitas keamanan yang berlangsung</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Role & Permissions -->
        @if($item->roles->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-shield-user-line me-2"></i>Role & Permissions
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="fw-semibold">Role:
                        <span class="badge {{ $roleClass ?? 'bg-secondary' }} fs-12">
                            {{ ucfirst($item->roles->first()->name) }}
                        </span>
                    </h6>
                </div>

                <h6 class="fw-semibold mb-2">Permissions:</h6>
                @if($item->roles->first()->permissions->isNotEmpty())
                    <div class="row">
                        @foreach($item->roles->first()->permissions as $permission)
                            <div class="col-md-4 mb-2">
                                <span class="badge bg-info-subtle text-info">
                                    <i class="ri-check-line me-1"></i>{{ $permission->name }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="ri-information-line fs-48 mb-2"></i>
                        <p>Tidak ada permission khusus untuk role ini</p>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
