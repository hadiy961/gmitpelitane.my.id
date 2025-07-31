@extends('layout.app')

@section('title', 'Web Settings')
@section('page-title', 'Web Settings')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Web Settings</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ALERT SYSTEM --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif

        @if ($errors->any())
            <x-alert type="warning" />
        @endif
        {{-- END ALERT SYSTEM --}}

        <form action="{{ route('dashboard.web-settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <div class="card">
                <div class="card-header border-bottom border-dashed d-flex align-items-center">
                    <h4 class="header-title">Informasi Umum</h4>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label for="app_name" class="form-label">Nama Aplikasi</label>
                        <input type="text" class="form-control @error('app_name') is-invalid @enderror" id="app_name" name="app_name" value="{{ old('app_name', $setting->app_name ?? '') }}">
                        @error('app_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tagline" class="form-label">Tagline</label>
                        <input type="text" class="form-control @error('tagline') is-invalid @enderror" id="tagline" name="tagline" value="{{ old('tagline', $setting->tagline ?? '') }}">
                        @error('tagline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $setting->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-lg-6 mb-3">
                            <label for="logo_path" class="form-label">Logo</label>
                            <input type="file" class="form-control @error('logo_path') is-invalid @enderror"
       name="logo_path" id="logo_path"
       accept=".jpg,.jpeg,.png"
       onchange="previewImage(this, '#logoPreview')">
                            @error('logo_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <img id="logoPreview" src="{{ ($setting && $setting->logo_path) ? asset('storage/' . $setting->logo_path) : '' }}" class="mt-2" width="100">
                        </div>

                        <div class="col-lg-6 mb-3">
                            <label for="favicon_path" class="form-label">Favicon</label>
                            <input type="file" class="form-control @error('favicon_path') is-invalid @enderror"
       name="favicon_path" id="favicon_path"
       accept=".ico,.png,.jpg,.jpeg"
       onchange="previewImage(this, '#faviconPreview')">
                            @error('favicon_path')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <img id="faviconPreview" src="{{ ($setting && $setting->favicon_path) ? asset('storage/' . $setting->favicon_path) : '' }}" class="mt-2" width="32">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Kontak</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $setting->email ?? '') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $setting->phone ?? '') }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $setting->address ?? '') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="facebook_url" class="form-label">Facebook URL</label>
                        <input type="url" class="form-control @error('facebook_url') is-invalid @enderror" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url ?? '') }}">
                        @error('facebook_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="instagram_url" class="form-label">Instagram URL</label>
                        <input type="url" class="form-control @error('instagram_url') is-invalid @enderror" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url ?? '') }}">
                        @error('instagram_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="youtube_url" class="form-label">YouTube URL</label>
                        <input type="url" class="form-control @error('youtube_url') is-invalid @enderror" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $setting->youtube_url ?? '') }}">
                        @error('youtube_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" {{ ($setting && $setting->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktifkan Website</label>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewImage(input, selector) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const img = document.querySelector(selector);
            if (img) img.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}


document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach((alert) => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // VALIDASI LOGO & FAVICON
    const logoInput = document.getElementById('logo_path');
    const faviconInput = document.getElementById('favicon_path');
    const maxLogoSize = 2 * 1024 * 1024; // 2MB
    const maxFaviconSize = 2 * 1024 * 1024;   // 512KB
    const validLogoTypes = ['image/jpeg', 'image/png'];
    const validFaviconTypes = ['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/jpeg'];

    logoInput?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file && (!validLogoTypes.includes(file.type) || file.size > maxLogoSize)) {
            alert('Logo harus berupa gambar JPG/PNG dan maksimal 2MB.');
            e.target.value = ''; // reset input
        }
    });

    faviconInput?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file && (!validFaviconTypes.includes(file.type) || file.size > maxFaviconSize)) {
            alert('Favicon harus berupa PNG, ICO, JPG dan maksimal 512KB.');
            e.target.value = ''; // reset input
        }
    });
});
</script>
@endsection
