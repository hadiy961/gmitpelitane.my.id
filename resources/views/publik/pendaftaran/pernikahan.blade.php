@extends('layout.app')

@section('title', 'Pendaftaran Pernikahan')
@section('page-title', 'Pendaftaran Pernikahan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('publik.pendaftaran.pernikahan') }}">Pendaftaran</a></li>
    <li class="breadcrumb-item active">Pernikahan</li>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <i class="ti ti-info-circle me-2"></i>
                <strong>Info:</strong> Anda dapat melihat riwayat pendaftaran pernikahan Anda di halaman <strong>Informasi Pernikahan</strong>
            </div>
            <a href="{{ route('publik.informasi.pernikahan') }}" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-history me-1"></i>Lihat Informasi
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Formulir Pernikahan</h5>
        <!-- Tombol Modal Persyaratan -->
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSyaratPernikahan">
            Persyaratan
        </button>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="ti ti-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="ti ti-alert-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

                    <form action="{{ route('publik.pendaftaran.pernikahan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Informasi Mempelai Pria -->
                        <div class="card mb-4 border-primary">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="ti ti-user me-2"></i> Informasi Mempelai Pria</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nama_laki_laki" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_laki_laki" class="form-control @error('nama_laki_laki') is-invalid @enderror"
                                                value="{{ old('nama_laki_laki') }}" required>
                                            @error('nama_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="tempat_lahir_laki_laki" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_lahir_laki_laki" class="form-control @error('tempat_lahir_laki_laki') is-invalid @enderror"
                                                value="{{ old('tempat_lahir_laki_laki') }}" required>
                                            @error('tempat_lahir_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_lahir_laki_laki" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_lahir_laki_laki" class="form-control @error('tanggal_lahir_laki_laki') is-invalid @enderror"
                                                value="{{ old('tanggal_lahir_laki_laki') }}" required>
                                            @error('tanggal_lahir_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tempat_sidi_laki_laki" class="form-label">Tempat Sidi <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_sidi_laki_laki" class="form-control @error('tempat_sidi_laki_laki') is-invalid @enderror"
                                                value="{{ old('tempat_sidi_laki_laki') }}" required>
                                            @error('tempat_sidi_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_sidi_laki_laki" class="form-label">Tanggal Sidi <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_sidi_laki_laki" class="form-control @error('tanggal_sidi_laki_laki') is-invalid @enderror"
                                                value="{{ old('tanggal_sidi_laki_laki') }}" required>
                                            @error('tanggal_sidi_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                                <!-- Kontak Mempelai Pria -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email_laki_laki" class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" name="email_laki_laki" class="form-control @error('email_laki_laki') is-invalid @enderror"
                                                value="{{ old('email_laki_laki') }}" placeholder="contoh@email.com" required>
                                            @error('email_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="no_hp_laki_laki" class="form-label">No HP <span class="text-danger">*</span></label>
                                            <input type="text" name="no_hp_laki_laki" class="form-control @error('no_hp_laki_laki') is-invalid @enderror"
                                                value="{{ old('no_hp_laki_laki') }}" placeholder="081234567890" required>
                                            @error('no_hp_laki_laki') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Mempelai Wanita -->
                        <div class="card mb-4 border-info">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="ti ti-user-heart me-2"></i> Informasi Mempelai Wanita</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nama_perempuan" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_perempuan" class="form-control @error('nama_perempuan') is-invalid @enderror"
                                                value="{{ old('nama_perempuan') }}" required>
                                            @error('nama_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="tempat_lahir_perempuan" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_lahir_perempuan" class="form-control @error('tempat_lahir_perempuan') is-invalid @enderror"
                                                value="{{ old('tempat_lahir_perempuan') }}" required>
                                            @error('tempat_lahir_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_lahir_perempuan" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_lahir_perempuan" class="form-control @error('tanggal_lahir_perempuan') is-invalid @enderror"
                                                value="{{ old('tanggal_lahir_perempuan') }}" required>
                                            @error('tanggal_lahir_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tempat_sidi_perempuan" class="form-label">Tempat Sidi <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_sidi_perempuan" class="form-control @error('tempat_sidi_perempuan') is-invalid @enderror"
                                                value="{{ old('tempat_sidi_perempuan') }}" required>
                                            @error('tempat_sidi_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="tanggal_sidi_perempuan" class="form-label">Tanggal Sidi <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_sidi_perempuan" class="form-control @error('tanggal_sidi_perempuan') is-invalid @enderror"
                                                value="{{ old('tanggal_sidi_perempuan') }}" required>
                                            @error('tanggal_sidi_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                                <!-- Kontak Mempelai Wanita -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email_perempuan" class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="email" name="email_perempuan" class="form-control @error('email_perempuan') is-invalid @enderror"
                                                value="{{ old('email_perempuan') }}" placeholder="contoh@email.com" required>
                                            @error('email_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="no_hp_perempuan" class="form-label">No HP <span class="text-danger">*</span></label>
                                            <input type="text" name="no_hp_perempuan" class="form-control @error('no_hp_perempuan') is-invalid @enderror"
                                                value="{{ old('no_hp_perempuan') }}" placeholder="081234567890" required>
                                            @error('no_hp_perempuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Lainnya -->
                        <div class="card mb-4 border-success">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="ti ti-info-circle me-2"></i> Informasi Lainnya</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tanggal_pernikahan" class="form-label">Tanggal Pernikahan <span class="text-danger">*</span></label>
                                            <input type="date" name="tanggal_pernikahan" class="form-control @error('tanggal_pernikahan') is-invalid @enderror"
                                                value="{{ old('tanggal_pernikahan') }}" required>
                                            @error('tanggal_pernikahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="tempat_pernikahan" class="form-label">Tempat Pernikahan <span class="text-danger">*</span></label>
                                            <input type="text" name="tempat_pernikahan" class="form-control @error('tempat_pernikahan') is-invalid @enderror"
                                                value="{{ old('tempat_pernikahan') }}" required>
                                            @error('tempat_pernikahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required>{{ old('alamat') }}</textarea>
                                            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Upload Dokumen -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="bukti_surat_keterangan" class="form-label">Bukti Surat Keterangan</label>
                                            <input type="file" name="bukti_surat_keterangan" class="form-control @error('bukti_surat_keterangan') is-invalid @enderror" accept="image/*,.pdf,.doc,.docx">
                                            @error('bukti_surat_keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            <small class="text-muted">Format yang diterima: JPG, PNG, PDF, DOC, DOCX. Maksimal 2MB.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Penanggung Jawab -->
                        <div class="card mb-4 border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0"><i class="ti ti-user-shield me-2"></i> Informasi Penanggung Jawab</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nama_penanggung_jawab" class="form-label">Nama Penanggung Jawab <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_penanggung_jawab" class="form-control @error('nama_penanggung_jawab') is-invalid @enderror"
                                                value="{{ old('nama_penanggung_jawab') }}" required>
                                            @error('nama_penanggung_jawab') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="no_hp" class="form-label">HP Penanggung Jawab <span class="text-danger">*</span></label>
                                            <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                                value="{{ old('no_hp') }}" placeholder="081234567890" required>
                                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            <small class="text-muted">Nomor handphone yang dapat dihubungi untuk koordinasi pernikahan</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-check me-2"></i>Daftarkan Pernikahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Komponen Modal Syarat -->
<x-syarat tipe="pernikahan" />
@endsection

@section('scripts')
<script>
    // Auto dismiss alert after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByTagName('form');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
</script>
@endsection
