@extends('layout.app')
@section('title', 'Profil Gereja')
@section('page-title', 'Profil Gereja')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
    <li class="breadcrumb-item active">Profil Gereja</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            {{-- Foto Gereja --}}
            <img src="{{ $profil?->foto_gereja_path ? asset('storage/' . $profil->foto_gereja_path) : asset('assets/images/default-gereja.jpg') }}"
     class="card-img-top"
     alt="Foto Gereja"
     style="width: 100%; height: 550px;">
            <div class="card-body">
                <div class="row">
                    {{-- Kolom kiri --}}
                    <div class="col-lg-8">
                        {{-- Sejarah Singkat --}}
                        <div class="card mb-3">
                            <h5 class="card-header bg-light">Sejarah Singkat</h5>
                            <div class="card-body">
                                <p class="card-text">{{ $profil->sejarah ?? 'Belum ada data sejarah' }}</p>
                            </div>
                        </div>

                        {{-- Informasi Dasar --}}
                        <div class="card mb-3">
                            <h5 class="card-header bg-light">Informasi Dasar</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3 mb-3">
                                            <label class="text-secondary small fw-semibold">Nama Gereja</label>
                                            <p class="mb-0 lh-lg text-dark fs-6">{{ $profil->nama_gereja ?? 'Belum ada data' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border-start border-success border-3 ps-3 mb-3">
                                            <label class="text-secondary small fw-semibold">Tahun Berdiri</label>
                                            <p class="mb-0 lh-lg text-dark fs-6">{{ $profil->tahun_berdiri ?? 'Belum ada data' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Alamat Gereja</label>
                                            <p class="mb-0 lh-lg text-dark fs-6">{{ $profil->alamat ?? 'Belum ada data' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Struktur Organisasi --}}
                        <div class="card">
                            <h5 class="card-header bg-light">Struktur Organisasi</h5>
                            <div class="card-body text-center">
                                @if($profil && $profil->struktur_organisasi_path)
                                    <img src="{{ asset('storage/' . $profil->struktur_organisasi_path) }}"
                                         class="img-fluid" alt="Struktur Organisasi" style="max-height: 500px;">
                                @else
                                    <p class="text-muted">Belum ada gambar struktur organisasi.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Kolom kanan --}}
                    <div class="col-lg-4">
                        {{-- Visi & Misi --}}
                        <div class="card mb-3">
                            <h5 class="card-header bg-light">Visi & Misi</h5>
                            <div class="card-body">
                                <div class="border-start border-primary border-3 ps-3 mb-3">
                                    <label class="text-secondary small fw-semibold">Visi</label>
                                    <p class="lh-lg text-dark fs-6">{{ $profil->visi ?? 'Belum ada data visi' }}</p>
                                </div>
                                <div class="border-start border-primary border-3 ps-3">
                                    <label class="text-secondary small fw-semibold">Misi</label>
                                    <p class="lh-lg text-dark fs-6">{{ $profil->misi ?? 'Belum ada data misi' }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Informasi Kontak --}}
                        <div class="card">
                            <h5 class="card-header bg-light">Informasi Kontak</h5>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Nomor Telepon</label>
                                            <p class="lh-lg text-dark fs-6">{{ $profil->nomor_telepon ?? 'Belum ada data' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="border-start border-success border-3 ps-3">
                                            <label class="text-secondary small fw-semibold">Email</label>
                                            <p class="lh-lg text-dark fs-6">{{ $profil->email ?? 'Belum ada data' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> {{-- End col-lg-4 --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
