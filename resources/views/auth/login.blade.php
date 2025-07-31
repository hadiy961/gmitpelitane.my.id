@extends('layout.auth')
@section('title', 'Login')
@section('content')
<div class="auth-bg d-flex min-vh-100 justify-content-center align-items-center">
    <div class="row g-0 justify-content-center w-100 m-xxl-5 px-xxl-4 m-3">
        <div class="col-xl-4 col-lg-5 col-md-6">
            <div class="card overflow-hidden text-center h-100 p-xxl-4 p-3 mb-0">
                <a href="index.html" class="auth-brand mb-3">
                    <img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo.png') }}" alt="dark logo" height="30" class="logo-dark">
                    <img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo.png') }}" alt="logo light" height="30" class="logo-light">
                </a>

                <h4 class="fw-semibold mb-2">Login your account</h4>

                <p class="text-muted mb-4">Enter your email address and password to access admin panel.</p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="text-start mb-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>

                        <a href="{{ route('password.request') }}" class="text-muted border-bottom border-dashed">Forget Password</a>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit">Login</button>
                    </div>
                </form>

                <!-- Email Verification Notice -->
                @if(session('verification_required'))
                    <div class="alert alert-warning mt-3" role="alert">
                        <i class="ti ti-alert-triangle me-2"></i>
                        <strong>Verifikasi Email Diperlukan!</strong><br>
                        Silakan cek inbox email Anda dan klik link verifikasi untuk mengaktifkan akun.
                        <a href="{{ route('verification.notice') }}" class="alert-link">Kirim ulang email verifikasi</a>
                    </div>
                @endif

                <p class="text-danger fs-14 mb-4">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-dark ms-1">Daftar Sekarang!</a></p>

            </div>
        </div>
    </div>
</div>
@endsection
