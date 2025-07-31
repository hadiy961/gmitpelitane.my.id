@extends('layout.auth')
@section('title', 'Recover Password')
@section('content')
<div class="auth-bg d-flex min-vh-100 justify-content-center align-items-center">
    <div class="row g-0 justify-content-center w-100 m-xxl-5 px-xxl-4 m-3">
        <div class="col-xl-4 col-lg-5 col-md-6">
            <div class="card overflow-hidden text-center h-100 p-xxl-4 p-3 mb-0">
                <a href="{{ url('/') }}" class="auth-brand mb-3">
                    <img src="{{ asset('assets/images/logo-dark.png') }}" alt="dark logo" height="24" class="logo-dark">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="logo light" height="24" class="logo-light">
                </a>

                <h4 class="fw-semibold mb-2">Reset Password Anda</h4>

                <p class="text-muted mb-4">Masukkan alamat email Anda untuk menerima link reset password.</p>

                @if (session('status'))
                    <div class="alert alert-success mb-3" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="text-start mb-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               placeholder="Masukkan email Anda" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary" type="submit">Kirim Link Reset Password</button>
                    </div>
                </form>

                <p class="text-muted fs-14 mb-4">Kembali ke <a href="{{ route('login') }}" class="fw-semibold text-primary ms-1">Login</a></p>

                <p class="mt-auto mb-0">
                    <script>document.write(new Date().getFullYear())</script> © GMIT Pelita Kasih
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
