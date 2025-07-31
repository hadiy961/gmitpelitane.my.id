@extends('layout.app')

@section('title', 'Profil Gereja')
@section('page-title', 'Profil Gereja')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Profil Gereja</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ALERT --}}
        @if (session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif
        @if ($errors->any())
            <x-alert type="warning" />
        @endif

        <form action="{{ route('dashboard.profil-gereja.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card">
                <div class="card-header border-bottom border-dashed d-flex align-items-center">
                    <h4 class="header-title">Informasi Umum Gereja</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label for="nama_gereja" class="form-label">Nama Gereja</label>
                            <input type="text" name="nama_gereja" class="form-control @error('nama_gereja') is-invalid @enderror" value="{{ old('nama_gereja', $profil->nama_gereja) }}">
                            @error('nama_gereja') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3 col-md-6">
                            <label for="tahun_berdiri" class="form-label">Tahun Berdiri</label>
                            <input type="number" name="tahun_berdiri" class="form-control @error('tahun_berdiri') is-invalid @enderror" value="{{ old('tahun_berdiri', $profil->tahun_berdiri) }}">
                            @error('tahun_berdiri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat Gereja</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="2">{{ old('alamat', $profil->alamat) }}</textarea>
                        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="sejarah" class="form-label">Sejarah Singkat Gereja</label>
                        <textarea name="sejarah" class="form-control @error('sejarah') is-invalid @enderror" rows="2">{{ old('sejarah', $profil->sejarah) }}</textarea>
                        @error('sejarah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header border-bottom border-dashed d-flex align-items-center">
                    <h4 class="header-title">Visi & Misi</h4>
                </div>
                <div class="card-body row">
                    <div class="mb-3 col-md-6">
                        <label for="visi" class="form-label">Visi</label>
                        <textarea name="visi" class="form-control @error('visi') is-invalid @enderror" rows="2">{{ old('visi', $profil->visi) }}</textarea>
                        @error('visi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="misi" class="form-label">Misi</label>
                        <textarea name="misi" class="form-control @error('misi') is-invalid @enderror" rows="2">{{ old('misi', $profil->misi) }}</textarea>
                        @error('misi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header border-bottom border-dashed d-flex align-items-center">
                    <h4 class="header-title">Kontak</h4>
                </div>
                <div class="card-body row">
                    <div class="mb-3 col-md-6">
                        <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control @error('nomor_telepon') is-invalid @enderror" value="{{ old('nomor_telepon', $profil->nomor_telepon) }}">
                        @error('nomor_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $profil->email) }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header border-bottom border-dashed d-flex align-items-center">
                    <h4 class="header-title">Gambar</h4>
                </div>
                <div class="card-body row">
                    <div class="col-md-6 mb-3">
                        <label for="foto_gereja" class="form-label">Foto Gereja</label>
                        <input type="file" name="foto_gereja" accept="image/*"
                            class="form-control @error('foto_gereja') is-invalid @enderror"
                            onchange="previewImage(this, '#fotoPreview')">
                        @error('foto_gereja') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <img id="fotoPreview" src="{{ $profil->foto_gereja_path ? asset('storage/' . $profil->foto_gereja_path) : '' }}" class="mt-2" width="100">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="struktur_organisasi" class="form-label">Struktur Organisasi</label>
                        <input type="file" name="struktur_organisasi" accept="image/*"
                            class="form-control @error('struktur_organisasi') is-invalid @enderror"
                            onchange="previewImage(this, '#strukturPreview')">
                        @error('struktur_organisasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <img id="strukturPreview" src="{{ $profil->struktur_organisasi_path ? asset('storage/' . $profil->struktur_organisasi_path) : '' }}" class="mt-2" width="100">
                    </div>


                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Simpan Profil</button>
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
</script>
@endsection
