@extends('layout.auth')
@section('title', 'Buat Password Baru')
@section('content')
<div class="auth-bg d-flex min-vh-100 justify-content-center align-items-center">
    <div class="row g-0 justify-content-center w-100 m-xxl-5 px-xxl-4 m-3">
        <div class="col-xl-4 col-lg-5 col-md-6">
            <div class="card overflow-hidden text-center h-100 p-xxl-4 p-3 mb-0">
                <a href="{{ url('/') }}" class="auth-brand mb-3">
                    <img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo.png') }}" alt="dark logo" height="30" class="logo-dark">
                    <img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo.png') }}" alt="logo light" height="30" class="logo-light">
                </a>

                <div class="mb-4">
                    <div class="text-primary mb-3">
                        <i class="ti ti-lock-plus" style="font-size: 48px;"></i>
                    </div>
                    <h4 class="fw-semibold mb-2">Buat Password Baru</h4>
                    <p class="text-muted mb-2">Silakan buat password baru untuk akun Anda.</p>
                    <p class="text-muted mb-4">
                        Password untuk: <strong>{{ $email }}</strong>
                    </p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        <i class="ti ti-check-circle me-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                @error('password')
                    <div class="alert alert-danger" role="alert">
                        <i class="ti ti-alert-circle me-2"></i>
                        {{ $message }}
                    </div>
                @enderror

                @error('email')
                    <div class="alert alert-danger" role="alert">
                        <i class="ti ti-alert-circle me-2"></i>
                        {{ $message }}
                    </div>
                @enderror

                <form action="{{ route('password.reset.update') }}" method="POST" class="text-start mb-3">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div class="mb-3">
                        <label class="form-label" for="password">Password Baru
                            <small class="text-primary ms-1">Minimal 8 karakter</small>
                        </label>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="Password baru" required>
                        <small class="text-muted">Gunakan kombinasi huruf, angka, dan simbol</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
                               placeholder="Konfirmasi password baru" required>
                        <small class="text-muted">Masukkan kembali password baru</small>
                    </div>

                    <div class="mb-2 d-grid">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-device-floppy me-2"></i>Simpan Password Baru
                        </button>
                    </div>
                </form>

                <p class="text-muted fs-14 mb-4">
                    <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-underline">
                        <i class="ti ti-arrow-left me-1"></i>Kembali ke Login
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>

<script>
// Validasi password real-time
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const minLength = password.length >= 8;

    if (minLength) {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
    } else {
        this.classList.remove('is-valid');
        if (password.length > 0) {
            this.classList.add('is-invalid');
        }
    }
});

// Validasi konfirmasi password
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmation = this.value;

    if (confirmation === password && confirmation.length > 0) {
        this.classList.remove('is-invalid');
        this.classList.add('is-valid');
    } else {
        this.classList.remove('is-valid');
        if (confirmation.length > 0) {
            this.classList.add('is-invalid');
        }
    }
});
</script>
@endsection
