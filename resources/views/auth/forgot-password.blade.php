@extends('layout.auth')
@section('title', 'Forgot Password')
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
                        <i class="ti ti-lock-question" style="font-size: 48px;"></i>
                    </div>
                    <h4 class="fw-semibold mb-2">Reset Password dengan OTP</h4>
                    <p class="text-muted mb-4">
                        Masukkan alamat email Anda dan kami akan mengirimkan kode OTP 6 digit untuk reset password.
                    </p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        <i class="ti ti-check-circle me-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                @error('email')
                    <div class="alert alert-danger" role="alert">
                        <i class="ti ti-alert-circle me-2"></i>
                        {{ $message }}
                    </div>
                @enderror

                <form action="{{ route('password.send.otp') }}" method="POST" class="text-start mb-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
                        <small class="text-muted">Kami akan mengirim kode OTP ke email ini</small>
                    </div>

                    <div class="d-grid mb-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-mail me-2"></i>Kirim Kode OTP
                        </button>
                    </div>
                </form>

                <p class="text-muted fs-14 mb-4">Sudah ingat password? <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-underline">Kembali ke Login</a></p>

            </div>
        </div>
    </div>
</div>
@endsection
