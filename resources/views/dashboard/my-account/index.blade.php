@extends('layout.app')

@section('title', 'Akun Saya')
@section('page-title', 'Akun Saya')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Akun Saya</li>
@endsection

@section('content')
<div class="row">
    <!-- Profile Card -->
    <div class="col-xxl-4 col-lg-5">
        <div class="card">
            <div class="card-body text-center">
                <div class="profile-user position-relative d-inline-block mx-auto mb-4">
                    <img src="{{ $user->photo_url }}"
                         id="profile-preview"
                         class="rounded-circle avatar-xl img-thumbnail user-profile-image"
                         alt="{{ $user->name }}"
                         style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">

                    <!-- Camera Edit Button -->
                    <div class="avatar-xs p-0 rounded-circle profile-photo-edit position-absolute"
                         style="bottom: 8px; right: 8px; z-index: 10;">
                        <input id="profile-img-file-input"
                               type="file"
                               class="d-none"
                               form="profileForm"
                               name="photo"
                               accept="image/jpeg,image/png,image/jpg,image/gif">
                        <label for="profile-img-file-input"
                               class="btn btn-primary btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                               style="width: 36px; height: 36px; border: 3px solid #fff; box-shadow: 0 3px 10px rgba(0,0,0,0.2); cursor: pointer;"
                               title="Ganti Foto Profil">
                            <i class="bi bi-camera-fill text-white" style="font-size: 14px;"></i>
                        </label>
                    </div>

                    <!-- Loading Overlay -->
                    <div id="upload-loading" class="position-absolute top-0 start-0 w-100 h-100 rounded-circle bg-dark bg-opacity-50 d-none align-items-center justify-content-center">
                        <div class="spinner-border text-light" role="status" style="width: 24px; height: 24px;">
                            <span class="visually-hidden">Uploading...</span>
                        </div>
                    </div>
                </div>
                <h5 class="fs-18 mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-2">{{ $user->email }}</p>

                @if($user->roles->isNotEmpty())
                    @php
                        $roleClass = match($user->roles->first()->name) {
                            'admin' => 'bg-danger',
                            'jemaat' => 'bg-success',
                            'tamu' => 'bg-secondary',
                            default => 'bg-secondary'
                        };
                    @endphp
                    <span class="badge {{ $roleClass }} fs-12 mb-3">{{ ucfirst($user->roles->first()->name) }}</span>
                @else
                    <span class="badge bg-light text-dark fs-12 mb-3">Tidak ada role</span>
                @endif

                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h5 class="mb-1">{{ \Carbon\Carbon::parse($user->created_at)->diffInDays() }}</h5>
                            <p class="text-muted mb-0">Hari Bergabung</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div>
                            <h5 class="mb-1">
                                @if($user->last_login_at)
                                    {{ \Carbon\Carbon::parse($user->last_login_at)->diffInDays() }}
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

        <!-- Account Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-information-line me-2"></i>Informasi Akun
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td class="fw-semibold text-muted" style="width: 40%;">Email</td>
                                <td>
                                    {{ $user->email }}
                                    @if($user->email_verified_at)
                                        <i class="ri-verified-badge-line text-success ms-1" title="Email Terverifikasi"></i>
                                    @else
                                        <i class="ri-error-warning-line text-warning ms-1" title="Email Belum Terverifikasi"></i>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted">No. Handphone</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted">Tanggal Lahir</td>
                                <td>
                                    @if($user->birth_date)
                                        {{ $user->birth_date->format('d M Y') }}
                                        @if($user->age)
                                            <span class="text-muted">({{ $user->age }} tahun)</span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted">Tempat Lahir</td>
                                <td>{{ $user->birth_place ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted">Jenis Kelamin</td>
                                <td>
                                    @if($user->gender)
                                        {{ $user->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                        <i class="ri-{{ $user->gender == 'L' ? 'men' : 'women' }}-line ms-1"></i>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold text-muted">Bergabung</td>
                                <td>
                                    {{ $user->created_at->format('d M Y') }}
                                    <br>
                                    <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                </td>
                            </tr>
                            @if($user->last_login_at)
                            <tr>
                                <td class="fw-semibold text-muted">Login Terakhir</td>
                                <td>
                                    {{ $user->last_login_at->format('d M Y, H:i') }}
                                    <br>
                                    <small class="text-muted">{{ $user->last_login_at->diffForHumans() }}</small>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Forms -->
    <div class="col-xxl-8 col-lg-7">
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

        <!-- Profile Update Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-edit-line me-2"></i>Edit Profil
                </h5>
            </div>
            <div class="card-body">
                <form id="profileForm" action="{{ route('my-account.update-profile') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">No. Handphone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                       id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="birth_date" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                       id="birth_date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}">
                                @error('birth_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="birth_place" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control @error('birth_place') is-invalid @enderror"
                                       id="birth_place" name="birth_place" value="{{ old('birth_place', $user->birth_place) }}" placeholder="Contoh: Jakarta">
                                @error('birth_place')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">Jenis Kelamin</label>
                                <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('gender', $user->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('gender', $user->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <!-- Reserved for future field or spacing -->
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control @error('address') is-invalid @enderror"
                                  id="address" name="address" rows="3">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">
                            <i class="ri-save-line me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-lock-line me-2"></i>Ubah Password
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('my-account.update-password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                                       id="current_password" name="current_password" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control"
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-key-line me-1"></i>Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Email Form -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-mail-line me-2"></i>Ubah Email
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('my-account.request-email-change') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label for="new_email" class="form-label">Email Baru <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('new_email') is-invalid @enderror"
                                       id="new_email" name="new_email" value="{{ old('new_email') }}" required>
                                @error('new_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Kode OTP akan dikirim ke email baru untuk verifikasi</div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label">&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="ri-mail-send-line me-1"></i>Kirim Kode OTP
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($user->address)
        <!-- Address Display -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-map-pin-line me-2"></i>Alamat Lengkap
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-0 p-3 bg-light rounded">{{ $user->address }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
@section('scripts')
<script>
document.getElementById('profile-img-file-input').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Hanya file gambar (JPEG, PNG, GIF) yang diizinkan!');
            this.value = '';
            return;
        }

        // Validate file size (max 2MB)
        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            alert('Ukuran file tidak boleh lebih dari 2MB!');
            this.value = '';
            return;
        }

        // Show loading
        const loadingOverlay = document.getElementById('upload-loading');
        loadingOverlay.classList.remove('d-none');
        loadingOverlay.classList.add('d-flex');

        // Preview image
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile-preview').src = e.target.result;
        };
        reader.readAsDataURL(file);

        // Auto submit form
        setTimeout(() => {
            document.getElementById('profileForm').submit();
        }, 500);
    }
});

// Add hover effect to camera button
const cameraBtn = document.querySelector('label[for="profile-img-file-input"]');
if (cameraBtn) {
    cameraBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
        this.style.transition = 'transform 0.2s ease';
    });

    cameraBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
}

// Add success feedback for form submissions
@if(session('success'))
    // Show success toast or animation
    setTimeout(() => {
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            successAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }, 100);
@endif
</script>
@endsection
