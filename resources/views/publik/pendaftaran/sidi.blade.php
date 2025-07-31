@extends('layout.app')

@section('title', 'Pendaftaran Peneguhan Sidi')
@section('page-title', 'Pendaftaran Peneguhan Sidi')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('publik.pendaftaran.sidi') }}">Pendaftaran</a></li>
    <li class="breadcrumb-item active">Peneguhan Sidi</li>
@endsection

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <i class="ti ti-info-circle me-2"></i>
                <strong>Info:</strong> Anda dapat melihat riwayat pendaftaran peneguhan sidi Anda di halaman <strong>Peneguhan Sidi Saya</strong>
            </div>
            <a href="{{ route('publik.my-sidi') }}" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-history me-1"></i>Lihat Riwayat
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Formulir Peneguhan Sidi</h5>
        <!-- Tombol Modal Persyaratan -->
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSyaratPeneguhan_sidi">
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

        <form action="{{ route('publik.pendaftaran.sidi.store') }}" method="POST" enctype="multipart/form-data">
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
                                            <div class="text-muted small">Saya mendaftarkan diri sendiri untuk peneguhan sidi</div>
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
                                    <label for="hubungan_dengan_calon" class="form-label">Hubungan dengan Calon Sidi</label>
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

                <!-- Data Calon Sidi -->
                <div class="col-12 mb-3">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0">
                                <i class="ti ti-user-heart me-2"></i><span id="label_calon">Data Calon Peneguhan Sidi</span>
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
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        value="{{ old('tempat_lahir') }}">
                                    @error('tempat_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                        value="{{ old('tanggal_lahir') }}">
                                    @error('tanggal_lahir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" id="nama_ayah" class="form-control @error('nama_ayah') is-invalid @enderror"
                                        value="{{ old('nama_ayah') }}">
                                    @error('nama_ayah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="nama_ibu" class="form-label">Nama Ibu</label>
                                    <input type="text" name="nama_ibu" id="nama_ibu" class="form-control @error('nama_ibu') is-invalid @enderror"
                                        value="{{ old('nama_ibu') }}">
                                    @error('nama_ibu') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tempat_baptis" class="form-label">Tempat Baptis <span class="text-danger">*</span></label>
                                    <input type="text" name="tempat_baptis" id="tempat_baptis" class="form-control @error('tempat_baptis') is-invalid @enderror"
                                        value="{{ old('tempat_baptis') }}" required>
                                    @error('tempat_baptis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_baptis" class="form-label">Tanggal Baptis <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_baptis" id="tanggal_baptis" class="form-control @error('tanggal_baptis') is-invalid @enderror"
                                        value="{{ old('tanggal_baptis') }}" required>
                                    @error('tanggal_baptis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="no_hp" class="form-label">No. HP (Opsional)</label>
                                    <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                        value="{{ old('no_hp') }}" placeholder="contoh: 0812345678">
                                    @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="dokumen_pdf" class="form-label">Unggah Dokumen PDF (jika ada)</label>
                                    <input type="file" name="dokumen_pdf" accept=".pdf" class="form-control @error('dokumen_pdf') is-invalid @enderror">
                                    @error('dokumen_pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <div class="form-text">Dokumen pendukung seperti surat baptis, dll. Format: PDF, maksimal 2MB</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="ti ti-info-circle me-2"></i>
                <strong>Catatan:</strong> Setelah mengirim formulir ini, tim kami akan menghubungi Anda untuk proses selanjutnya. Pastikan nomor HP yang dicantumkan aktif.
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-send me-1"></i>Kirim Pendaftaran
                </button>
                <a href="{{ route('publik.informasi.peneguhan-sidi') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Komponen Modal Syarat -->
<x-syarat tipe="peneguhan_sidi" />
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Data user untuk auto-fill
        const userData = {
            name: '{{ $user->name ?? "" }}',
            gender: '{{ $user->gender ?? "" }}',
            birthplace: '{{ $user->birth_place ?? "" }}',
            birthdate: '@if($user && $user->birth_date){{ $user->birth_date instanceof \Carbon\Carbon ? $user->birth_date->format("Y-m-d") : $user->birth_date }}@endif',
            phone: '{{ $user->phone ?? "" }}'
        };

        // Handle jenis pendaftaran change
        $('input[name="jenis_pendaftaran"]').change(function() {
            const jenisPendaftaran = $(this).val();
            const infoPendaftar = $('#info_pendaftar');
            const labelCalon = $('#label_calon');

            if (jenisPendaftaran === 'orang_lain') {
                infoPendaftar.slideDown();
                labelCalon.text('Data Calon Peneguhan Sidi');

                // Make pendaftar fields required
                $('#nama_pendaftar').attr('required', true);
                $('#hubungan_dengan_calon').attr('required', true);

                // Clear auto-filled data for "orang lain"
                clearFormData();
            } else {
                infoPendaftar.slideUp();
                labelCalon.text('Data Diri Anda');

                // Remove required from pendaftar fields
                $('#nama_pendaftar').removeAttr('required');
                $('#hubungan_dengan_calon').removeAttr('required');

                // Clear pendaftar fields
                $('#nama_pendaftar').val('');
                $('#hubungan_dengan_calon').val('');

                // Auto-fill data for "diri sendiri"
                fillUserData();
            }
        });

        // Function to format date to Y-m-d format
        function formatDateForInput(dateString) {
            if (!dateString) return '';

            // If already in Y-m-d format, return as is
            if (/^\d{4}-\d{2}-\d{2}$/.test(dateString)) {
                return dateString;
            }

            // Try to parse and format the date
            try {
                const date = new Date(dateString);
                if (!isNaN(date.getTime())) {
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                }
            } catch (e) {
                console.error('Error formatting date:', e);
            }

            return '';
        }

        // Function to fill user data
        function fillUserData() {
            // Debug: log user data
            console.log('User data:', userData);

            // Only auto-fill if there's no old input (not from validation error)
            if (!$('#nama_lengkap').val() && userData.name) $('#nama_lengkap').val(userData.name);
            if (!$('#jenis_kelamin').val() && userData.gender) $('#jenis_kelamin').val(userData.gender);
            if (!$('#tempat_lahir').val() && userData.birthplace) $('#tempat_lahir').val(userData.birthplace);
            if (!$('#tanggal_lahir').val() && userData.birthdate) {
                const formattedDate = formatDateForInput(userData.birthdate);
                console.log('Setting birth date:', userData.birthdate, '-> formatted:', formattedDate);
                $('#tanggal_lahir').val(formattedDate);
            }
            if (!$('#no_hp').val() && userData.phone) $('#no_hp').val(userData.phone);
        }

        // Function to clear form data
        function clearFormData() {
            // Only clear if not from validation error
            @if(!session()->hasOldInput())
                $('#nama_lengkap').val('');
                $('#jenis_kelamin').val('');
                $('#tempat_lahir').val('');
                $('#tanggal_lahir').val('');
                $('#no_hp').val('');
            @endif
        }

        // Trigger change on page load to set initial state
        $('input[name="jenis_pendaftaran"]:checked').trigger('change');

        // Auto dismiss alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
</script>
@endsection
