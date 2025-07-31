@extends('layout.app')

@section('title', 'Verifikasi Perubahan Email')
@section('page-title', 'Verifikasi Perubahan Email')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('my-account.index') }}">Akun Saya</a></li>
    <li class="breadcrumb-item active">Verifikasi Email</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="avatar-md mx-auto">
                        <div class="avatar-title rounded-circle bg-light">
                            <i class="ri-mail-check-line display-5 text-success"></i>
                        </div>
                    </div>
                    <div class="mt-2">
                        <h5>Verifikasi Email Baru</h5>
                        <p class="text-muted">Masukkan kode OTP yang telah dikirim ke email baru Anda</p>
                    </div>
                </div>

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

                <div class="alert alert-info">
                    <strong>Email Baru:</strong> {{ session('new_email') }}
                </div>

                <form action="{{ route('my-account.verify-email-change') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="otp" class="form-label">Kode OTP <span class="text-danger">*</span></label>
                        <input type="text" class="form-control text-center @error('otp') is-invalid @enderror"
                               id="otp" name="otp" maxlength="6" placeholder="000000"
                               style="font-size: 1.5rem; letter-spacing: 0.5rem;" required>
                        @error('otp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Masukkan 6 digit kode OTP yang dikirim ke email baru Anda</div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="ri-check-line me-1"></i>Verifikasi
                        </button>
                    </div>
                </form>

                <div class="text-center">
                    <p class="mb-2">Tidak menerima kode?</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <form action="{{ route('my-account.resend-email-change-otp') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link p-0">Kirim Ulang</button>
                        </form>
                        <span>|</span>
                        <form action="{{ route('my-account.cancel-email-change') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 text-danger">Batalkan</button>
                        </form>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ route('my-account.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto focus on OTP input
document.getElementById('otp').focus();

// Only allow numbers in OTP input
document.getElementById('otp').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// Auto submit when 6 digits entered
document.getElementById('otp').addEventListener('input', function(e) {
    if (this.value.length === 6) {
        this.form.submit();
    }
});
</script>
@endsection
