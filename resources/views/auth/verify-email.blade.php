@extends('layout.auth')
@section('title', 'Verifikasi Email')
@section('content')
<div class="auth-bg d-flex min-vh-100 justify-content-center align-items-center">
    <div class="row g-0 justify-content-center w-100 m-xxl-5 px-xxl-4 m-3">
        <div class="col-xl-4 col-lg-5 col-md-6">
            <div class="card overflow-hidden text-center h-100 p-xxl-4 p-3 mb-0">
                <a href="{{ url('/') }}" class="auth-brand mb-3">
                    <img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo.png') }}" alt="dark logo" height="24" class="logo-dark">
                    <img src="{{ $webSetting?->logo_path ? asset('storage/' . $webSetting->logo_path) : asset('assets/images/logo.png') }}" alt="logo light" height="24" class="logo-light">
                </a>

                <div class="mb-4">
                    <div class="text-primary mb-3">
                        <i class="ti ti-shield-check" style="font-size: 48px;"></i>
                    </div>
                    <h4 class="fw-semibold mb-2">Verifikasi Email dengan OTP</h4>

                    @if(session('from_login'))
                        <div class="alert alert-warning mb-3" role="alert">
                            <i class="ti ti-alert-triangle me-2"></i>
                            <strong>Akses Ditolak!</strong> Anda harus memverifikasi email terlebih dahulu untuk dapat login dan mengakses layanan kami.
                        </div>
                    @endif

                    @if(session('verification_required'))
                        <div class="alert alert-info mb-3" role="alert">
                            <i class="ti ti-info-circle me-2"></i>
                            <strong>Verifikasi Diperlukan!</strong> Untuk mengakses halaman tersebut, Anda harus memverifikasi email terlebih dahulu.
                        </div>
                    @endif

                    <p class="text-muted mb-4">
                        Kami telah mengirimkan kode verifikasi 6 digit ke email <strong>{{ auth()->user()->email }}</strong>.
                        Silakan masukkan kode tersebut di bawah ini.
                    </p>
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success" role="alert">
                        <i class="ti ti-check-circle me-2"></i>
                        Kode OTP baru telah dikirim ke email Anda!
                    </div>
                @endif

                @error('otp')
                    <div class="alert alert-danger" role="alert">
                        <i class="ti ti-alert-circle me-2"></i>
                        {{ $message }}
                    </div>
                @enderror

                <!-- Form Input OTP -->
                <form method="POST" action="{{ route('verification.verify.otp') }}" class="mb-3">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="otp">Kode Verifikasi (6 Digit)</label>
                        <input type="text" id="otp" name="otp" class="form-control text-center @error('otp') is-invalid @enderror"
                               placeholder="123456" maxlength="6" pattern="[0-9]{6}"
                               style="font-size: 24px; letter-spacing: 4px; font-family: monospace;" required>
                        <small class="text-muted">Masukkan 6 digit kode dari email Anda</small>
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-shield-check me-2"></i>Verifikasi Kode OTP
                        </button>
                    </div>
                </form>

                <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
                    @csrf
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-outline-secondary">
                            <i class="ti ti-mail me-2"></i>Kirim Ulang Kode OTP
                        </button>
                    </div>
                </form>

                <div class="d-flex justify-content-between">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link text-muted">
                            <i class="ti ti-logout me-2"></i>Logout
                        </button>
                    </form>

                    <a href="{{ url('/') }}" class="btn btn-link text-muted">
                        <i class="ti ti-home me-2"></i>Kembali ke Beranda
                    </a>
                </div>


            </div>
        </div>
    </div>
</div>

<script>
// Auto focus dan format input OTP
document.getElementById('otp').addEventListener('input', function(e) {
    // Hanya izinkan angka
    this.value = this.value.replace(/[^0-9]/g, '');

    // Auto submit jika sudah 6 digit
    if (this.value.length === 6) {
        this.form.submit();
    }
});

// Auto focus pada input OTP
document.getElementById('otp').focus();
</script>
@endsection
