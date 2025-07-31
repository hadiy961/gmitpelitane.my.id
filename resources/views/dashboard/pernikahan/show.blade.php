@extends('layout.app')

@section('title', 'Detail Pendaftaran Pernikahan')
@section('page-title', 'Detail Pendaftaran Pernikahan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.pernikahan.index') }}">Pernikahan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Pendaftar</h5>
                <a href="{{ route('dashboard.pernikahan.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary fw-bold mb-3"><i class="bi bi-person-fill"></i> Data Calon Suami</h6>
                        <dl class="row">
                            <dt class="col-sm-5">Nama Lengkap</dt>
                            <dd class="col-sm-7">{{ $item->nama_laki_laki }}</dd>

                            <dt class="col-sm-5">Tempat Lahir</dt>
                            <dd class="col-sm-7">{{ $item->tempat_lahir_laki_laki }}</dd>

                            <dt class="col-sm-5">Tanggal Lahir</dt>
                            <dd class="col-sm-7">{{ $item->tanggal_lahir_laki_laki->format('d M Y') }}</dd>

                            <dt class="col-sm-5">Tempat Sidi</dt>
                            <dd class="col-sm-7">{{ $item->tempat_sidi_laki_laki }}</dd>

                            <dt class="col-sm-5">Tanggal Sidi</dt>
                            <dd class="col-sm-7">{{ $item->tanggal_sidi_laki_laki->format('d M Y') }}</dd>

                            @if($item->email_laki_laki)
                                <dt class="col-sm-5">Email</dt>
                                <dd class="col-sm-7">{{ $item->email_laki_laki }}</dd>
                            @endif

                            @if($item->no_hp_laki_laki)
                                <dt class="col-sm-5">No. HP</dt>
                                <dd class="col-sm-7">{{ $item->no_hp_laki_laki }}</dd>
                            @endif
                        </dl>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-danger fw-bold mb-3"><i class="bi bi-person-fill"></i> Data Calon Istri</h6>
                        <dl class="row">
                            <dt class="col-sm-5">Nama Lengkap</dt>
                            <dd class="col-sm-7">{{ $item->nama_perempuan }}</dd>

                            <dt class="col-sm-5">Tempat Lahir</dt>
                            <dd class="col-sm-7">{{ $item->tempat_lahir_perempuan }}</dd>

                            <dt class="col-sm-5">Tanggal Lahir</dt>
                            <dd class="col-sm-7">{{ $item->tanggal_lahir_perempuan->format('d M Y') }}</dd>

                            <dt class="col-sm-5">Tempat Sidi</dt>
                            <dd class="col-sm-7">{{ $item->tempat_sidi_perempuan }}</dd>

                            <dt class="col-sm-5">Tanggal Sidi</dt>
                            <dd class="col-sm-7">{{ $item->tanggal_sidi_perempuan->format('d M Y') }}</dd>

                            @if($item->email_perempuan)
                                <dt class="col-sm-5">Email</dt>
                                <dd class="col-sm-7">{{ $item->email_perempuan }}</dd>
                            @endif

                            @if($item->no_hp_perempuan)
                                <dt class="col-sm-5">No. HP</dt>
                                <dd class="col-sm-7">{{ $item->no_hp_perempuan }}</dd>
                            @endif
                        </dl>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="text-success fw-bold mb-3"><i class="bi bi-people-fill"></i> Data Umum</h6>
                <dl class="row">
                    <dt class="col-sm-3">Pendaftar</dt>
                    <dd class="col-sm-9">
                        @if($item->user)
                            {{ $item->user->name }}
                            <br><small class="text-muted">{{ $item->user->email }}</small>
                        @else
                            <small class="text-muted">Input Admin</small>
                        @endif
                    </dd>

                    <dt class="col-sm-3">Nama Saksi</dt>
                    <dd class="col-sm-9">{{ $item->nama_saksi }}</dd>

                    @if($item->no_hp)
                        <dt class="col-sm-3">No. HP Kontak</dt>
                        <dd class="col-sm-9">{{ $item->no_hp }}</dd>
                    @endif

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">
                        <span class="badge {{ $item->status_badge }}">{{ $item->status_text }}</span>
                    </dd>

                    @if($item->tanggal_pernikahan)
                        <dt class="col-sm-3">Tanggal Pernikahan</dt>
                        <dd class="col-sm-9">{{ $item->tanggal_pernikahan->format('d M Y') }}</dd>
                    @endif

                    @if($item->tempat_pernikahan)
                        <dt class="col-sm-3">Tempat Pernikahan</dt>
                        <dd class="col-sm-9">{{ $item->tempat_pernikahan }}</dd>
                    @endif

                    @if($item->alamat)
                        <dt class="col-sm-3">Alamat</dt>
                        <dd class="col-sm-9">{{ $item->alamat }}</dd>
                    @endif

                    @if($item->catatan_admin)
                        <dt class="col-sm-3">Catatan Admin</dt>
                        <dd class="col-sm-9">{{ $item->catatan_admin }}</dd>
                    @endif

                    @if($item->approvedBy)
                        <dt class="col-sm-3">Disetujui oleh</dt>
                        <dd class="col-sm-9">
                            {{ $item->approvedBy->name }}
                            <br><small class="text-muted">{{ $item->approved_at->format('d M Y H:i') }}</small>
                        </dd>
                    @endif

                    <dt class="col-sm-3">Dokumen PDF</dt>
                    <dd class="col-sm-9">
                        @if ($item->dokumen_pdf_path)
                            <a href="{{ asset('storage/' . $item->dokumen_pdf_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-pdf"></i> Lihat Dokumen
                            </a>
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </dd>

                    <dt class="col-sm-3">Tanggal Pendaftaran</dt>
                    <dd class="col-sm-9">{{ $item->created_at->format('d M Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if($item->status === 'selesai')
            <!-- Status Selesai - Read Only -->
            <div class="card" style="min-height: 400px;">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-check-circle-fill"></i> Status Pernikahan</h6>
                </div>
                <div class="card-body text-center">
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-heart-fill fs-1 text-success mb-3 d-block"></i>
                        <h5 class="alert-heading">Pernikahan Selesai!</h5>
                        <p class="mb-0">Pernikahan telah selesai dilaksanakan. Status ini tidak dapat diubah lagi.</p>

                        @if($item->tanggal_pernikahan)
                            <hr>
                            <p class="mb-0">
                                <strong>Tanggal Pernikahan:</strong><br>
                                <span class="fs-5">{{ $item->tanggal_pernikahan->format('d F Y') }}</span>
                            </p>
                        @endif

                        @if($item->catatan_admin)
                            <hr>
                            <p class="mb-0">
                                <strong>Catatan:</strong><br>
                                <em>{{ $item->catatan_admin }}</em>
                            </p>
                        @endif
                    </div>

                    @if($item->approvedBy)
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bi bi-person"></i> Diproses oleh: {{ $item->approvedBy->name }}<br>
                                <i class="bi bi-clock"></i> {{ $item->approved_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- Form Update Status - Hanya jika status bukan selesai -->
            <div class="card" style="min-height: 400px;">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-gear"></i> Ubah Status Pendaftaran</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.pernikahan.update-status', $item->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Status Saat Ini</label>
                            <div class="mb-2">
                                <span class="badge {{ $item->status_badge }} fs-6">{{ $item->status_text }}</span>
                                <small class="text-muted d-block">Current Status Value: "{{ $item->status }}"</small>
                            </div>
                            <label for="status" class="form-label">Ubah Status</label>
                            <input type="hidden" name="current_status" id="current_status" value="{{ $item->status }}">
                            <select name="status" id="status_pendaftaran" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="menunggu" {{ $item->status === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                                <option value="disetujui" {{ $item->status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ $item->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="selesai" {{ $item->status === 'selesai' ? 'selected' : '' }}>Selesai Menikah</option>
                                <option value="dibatalkan" {{ $item->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Pilih status baru untuk pendaftaran ini</div>
                        </div>

                        <div class="mb-3" id="tanggal-pernikahan-group" style="{{ in_array($item->status, ['disetujui', 'selesai']) ? '' : 'display: none;' }}">
                            <label for="tanggal_pernikahan" class="form-label fw-bold">Tanggal Pernikahan</label>
                            <input type="date"
                                   name="tanggal_pernikahan"
                                   id="tanggal_pernikahan"
                                   class="form-control @error('tanggal_pernikahan') is-invalid @enderror"
                                   value="{{ old('tanggal_pernikahan', $item->tanggal_pernikahan?->format('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}">
                            @error('tanggal_pernikahan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Pilih tanggal pelaksanaan pernikahan</div>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label fw-bold">Catatan Admin</label>
                            <textarea name="catatan_admin"
                                      id="catatan_admin"
                                      class="form-control @error('catatan_admin') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Tambahkan catatan untuk pendaftar jika diperlukan...">{{ old('catatan_admin', $item->catatan_admin) }}</textarea>
                            @error('catatan_admin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Catatan ini akan dikirim ke email pendaftar</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Status & Kirim Notifikasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
@if($item->status !== 'selesai')
<script>
$(document).ready(function() {
    const $statusSelect = $('#status_pendaftaran');
    const $tanggalGroup = $('#tanggal-pernikahan-group');
    const $tanggalInput = $('#tanggal_pernikahan');

    function toggleTanggalPernikahan() {
        const selectedStatus = $statusSelect.val();

        console.log('Status selected:', selectedStatus); // Debug log

        if (selectedStatus === 'disetujui' || selectedStatus === 'selesai') {
            $tanggalGroup.show();
            if (selectedStatus === 'disetujui') {
                $tanggalInput.prop('required', true);
            } else {
                $tanggalInput.prop('required', false);
            }
        } else {
            $tanggalGroup.hide();
            $tanggalInput.prop('required', false);
        }
    }

    // Event listener untuk perubahan status
    $statusSelect.on('change', function() {
        toggleTanggalPernikahan();
    });

    // Delay initial call to ensure DOM is fully loaded
    setTimeout(function() {
        toggleTanggalPernikahan();
    }, 100);
});
</script>
@endif
@endsection
