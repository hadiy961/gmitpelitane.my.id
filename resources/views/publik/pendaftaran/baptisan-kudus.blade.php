@extends('layout.app')

@section('title', 'Pendaftaran Baptisan Kudus')
@section('page-title', 'Pendaftaran Baptisan Kudus')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('publik.pendaftaran.baptisan-kudus') }}">Pendaftaran</a></li>
    <li class="breadcrumb-item active">Baptisan Kudus</li>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <i class="ti ti-info-circle me-2"></i>
                <strong>Info:</strong> Anda dapat melihat riwayat pendaftaran baptisan kudus Anda di halaman <strong>Baptisan Kudus Saya</strong>
            </div>
            <a href="{{ route('publik.my-baptisan') }}" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-history me-1"></i>Lihat Riwayat
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Formulir Baptisan Kudus</h5>
        <!-- Tombol Modal Persyaratan -->
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSyaratPembaptisan_kudus">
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

        <form action="{{ route('publik.pendaftaran.baptisan-kudus.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <!-- Pilihan Jenis Pendaftaran -->
                <div class="col-12 mb-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="ti ti-user-check me-2"></i>Jenis Pendaftaran
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="untuk_diri_sendiri"
                                               value="diri_sendiri" {{ old('jenis_pendaftaran', 'diri_sendiri') == 'diri_sendiri' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="untuk_diri_sendiri">
                                            <strong>Untuk Diri Sendiri</strong>
                                            <div class="text-muted small">Saya mendaftarkan diri sendiri untuk baptisan kudus</div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_pendaftaran" id="untuk_orang_lain"
                                               value="orang_lain" {{ old('jenis_pendaftaran') == 'orang_lain' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="untuk_orang_lain">
                                            <strong>Untuk Orang Lain</strong>
                                            <div class="text-muted small">Saya mendaftarkan orang lain (keluarga/teman)</div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Pendaftar (hanya muncul jika untuk orang lain) -->
                <div id="info_pendaftar" class="col-12 mb-4" style="display: none;">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0">
                                <i class="ti ti-user me-2"></i>Informasi Pendaftar
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_pendaftar" class="form-label">Nama Lengkap Pendaftar</label>
                                    <input type="text" name="nama_pendaftar" id="nama_pendaftar" class="form-control @error('nama_pendaftar') is-invalid @enderror"
                                           value="{{ old('nama_pendaftar') }}" placeholder="Nama Anda sebagai pendaftar">
                                    @error('nama_pendaftar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="hubungan_dengan_calon" class="form-label">Hubungan dengan Calon Baptisan</label>
                                    <select name="hubungan_dengan_calon" id="hubungan_dengan_calon" class="form-select @error('hubungan_dengan_calon') is-invalid @enderror">
                                        <option value="">-- Pilih Hubungan --</option>
                                        <option value="Orang Tua" {{ old('hubungan_dengan_calon') == 'Orang Tua' ? 'selected' : '' }}>Orang Tua</option>
                                        <option value="Saudara" {{ old('hubungan_dengan_calon') == 'Saudara' ? 'selected' : '' }}>Saudara</option>
                                        <option value="Keluarga" {{ old('hubungan_dengan_calon') == 'Keluarga' ? 'selected' : '' }}>Keluarga</option>
                                        <option value="Teman" {{ old('hubungan_dengan_calon') == 'Teman' ? 'selected' : '' }}>Teman</option>
                                        <option value="Lainnya" {{ old('hubungan_dengan_calon') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    @error('hubungan_dengan_calon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Calon Baptisan -->
                <div class="col-12 mb-3">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">
                                <i class="ti ti-user-heart me-2"></i><span id="label_calon">Data Calon Baptisan Kudus</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                        value="{{ old('nama_lengkap') }}" required>
                                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        value="{{ old('tempat_lahir') }}" required>
                                    @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                        value="{{ old('tanggal_lahir') }}" required>
                                    @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nama_orang_tua" class="form-label">Nama Orang Tua <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_orang_tua" id="nama_orang_tua" class="form-control @error('nama_orang_tua') is-invalid @enderror"
                                        value="{{ old('nama_orang_tua') }}" required>
                                    @error('nama_orang_tua') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nama_saksi" class="form-label">Nama Saksi <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_saksi" id="nama_saksi" class="form-control @error('nama_saksi') is-invalid @enderror"
                                        value="{{ old('nama_saksi') }}" required>
                                    @error('nama_saksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="no_hp" class="form-label">No. HP/WhatsApp</label>
                                    <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                        value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                                    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="dokumen_pdf" class="form-label">Upload Dokumen (PDF)</label>
                                    <input type="file" name="dokumen_pdf" id="dokumen_pdf" class="form-control @error('dokumen_pdf') is-invalid @enderror"
                                        accept=".pdf">
                                    <div class="form-text">Format: PDF, Maksimal 2MB</div>
                                    @error('dokumen_pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="{{ route('publik.informasi.baptisan-kudus') }}" class="btn btn-secondary me-md-2">
                    <i class="ti ti-arrow-left me-1"></i>Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-send me-1"></i>Kirim Pendaftaran
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Persyaratan -->
<div class="modal fade" id="modalSyaratPembaptisan_kudus" tabindex="-1" aria-labelledby="modalSyaratPembaptisan_kudusLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSyaratPembaptisan_kudusLabel">Persyaratan Baptisan Kudus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="ti ti-info-circle me-2"></i>
                    Berikut adalah persyaratan untuk mengikuti baptisan kudus:
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <i class="ti ti-check text-success me-2"></i>
                        Sudah menjadi anggota jemaat
                    </li>
                    <li class="list-group-item">
                        <i class="ti ti-check text-success me-2"></i>
                        Memiliki komitmen untuk mengikuti Kristus
                    </li>
                    <li class="list-group-item">
                        <i class="ti ti-check text-success me-2"></i>
                        Mengikuti katekisasi sesuai jadwal
                    </li>
                    <li class="list-group-item">
                        <i class="ti ti-check text-success me-2"></i>
                        Mendapat persetujuan dari orang tua (untuk yang di bawah umur)
                    </li>
                    <li class="list-group-item">
                        <i class="ti ti-check text-success me-2"></i>
                        Dokumen pendukung (Surat keterangan, KTP/KK)
                    </li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    const userData = @json($userData ?? null);

    // Toggle informasi pendaftar dan auto-fill data
    $('input[name="jenis_pendaftaran"]').on('change', function() {
        const value = $(this).val();
        const infoPendaftar = $('#info_pendaftar');
        const labelCalon = $('#label_calon');

        if (value === 'orang_lain') {
            infoPendaftar.show();
            labelCalon.text('Data Calon Baptisan Kudus');

            // Clear auto-filled data
            clearForm();

            // Make pendaftar fields required
            $('#nama_pendaftar, #hubungan_dengan_calon').prop('required', true);

            // Auto-fill nama pendaftar dengan nama user yang login
            if (userData) {
                $('#nama_pendaftar').val(userData.nama_lengkap || '');
            }
        } else {
            infoPendaftar.hide();
            labelCalon.text('Data Diri Anda');

            // Remove required from pendaftar fields
            $('#nama_pendaftar, #hubungan_dengan_calon').prop('required', false);

            // Auto-fill data untuk diri sendiri
            if (userData) {
                fillUserData();
            }
        }
    });

    // Auto-fill saat halaman dimuat (jika sudah pilih diri sendiri)
    if ($('#untuk_diri_sendiri').is(':checked') && userData) {
        fillUserData();
    }

    function fillUserData() {
        if (!userData) return;

        $('#nama_lengkap').val(userData.nama_lengkap || '');
        $('#tempat_lahir').val(userData.tempat_lahir || '');
        $('#jenis_kelamin').val(userData.jenis_kelamin || '');
        $('#no_hp').val(userData.no_hp || '');

        // Format tanggal lahir
        if (userData.tanggal_lahir) {
            $('#tanggal_lahir').val(userData.tanggal_lahir);
        }
    }

    function clearForm() {
        $('#nama_lengkap, #tempat_lahir, #tanggal_lahir, #no_hp').val('');
        $('#jenis_kelamin').val('');
    }

    // Trigger event saat halaman dimuat untuk set tampilan awal
    $('input[name="jenis_pendaftaran"]:checked').trigger('change');
});
</script>
@endsection
