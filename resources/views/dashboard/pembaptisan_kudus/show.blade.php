@extends('layout.app')

@section('title', 'Detail Pendaftaran Pembaptisan')
@section('page-title', 'Detail Pendaftaran Pembaptisan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.baptisan-kudus.index') }}">Pembaptisan Kudus</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Pendaftar</h5>
                <a href="{{ route('dashboard.baptisan-kudus.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <dl class="row">
                    <dt class="col-sm-4">Nama Lengkap</dt>
                    <dd class="col-sm-8">{{ $data->nama_lengkap }}</dd>

                    <dt class="col-sm-4">Pendaftar</dt>
                    <dd class="col-sm-8">
                        @if($data->user)
                            {{ $data->user->name }}
                            <br><small class="text-muted">{{ $data->user->email }}</small>
                        @else
                            <small class="text-muted">Input Admin</small>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Jenis Pendaftaran</dt>
                    <dd class="col-sm-8">
                        @if($data->jenis_pendaftaran === 'orang_lain')
                            <span class="badge bg-info">Untuk Orang Lain</span>
                            @if($data->nama_pendaftar)
                                <br><small class="text-muted"><strong>Nama Pendaftar:</strong> {{ $data->nama_pendaftar }}</small>
                            @endif
                            @if($data->hubungan_dengan_calon)
                                <br><small class="text-muted"><strong>Hubungan:</strong> {{ $data->hubungan_dengan_calon }}</small>
                            @endif
                        @else
                            <span class="badge bg-primary">Untuk Diri Sendiri</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Tempat, Tanggal Lahir</dt>
                    <dd class="col-sm-8">{{ $data->tempat_lahir }}, {{ \Carbon\Carbon::parse($data->tanggal_lahir)->format('d M Y') }}</dd>

                    <dt class="col-sm-4">Jenis Kelamin</dt>
                    <dd class="col-sm-8">
                        {{ $data->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </dd>

                    <dt class="col-sm-4">Nama Orang Tua</dt>
                    <dd class="col-sm-8">{{ $data->nama_orang_tua }}</dd>

                    <dt class="col-sm-4">Nama Saksi Baptisan</dt>
                    <dd class="col-sm-8">{{ $data->nama_saksi }}</dd>

                    @if($data->no_hp)
                        <dt class="col-sm-4">No. HP</dt>
                        <dd class="col-sm-8">{{ $data->no_hp }}</dd>
                    @endif

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ $data->status_badge }}">{{ $data->status_text }}</span>
                    </dd>

                    @if($data->tanggal_baptisan)
                        <dt class="col-sm-4">Tanggal Baptisan</dt>
                        <dd class="col-sm-8">{{ $data->tanggal_baptisan->format('d M Y') }}</dd>
                    @endif

                    @if($data->catatan_admin)
                        <dt class="col-sm-4">Catatan Admin</dt>
                        <dd class="col-sm-8">{{ $data->catatan_admin }}</dd>
                    @endif

                    @if($data->approvedBy)
                        <dt class="col-sm-4">Disetujui oleh</dt>
                        <dd class="col-sm-8">
                            {{ $data->approvedBy->name }}
                            <br><small class="text-muted">{{ $data->approved_at->format('d M Y H:i') }}</small>
                        </dd>
                    @endif

                    <dt class="col-sm-4">Dokumen PDF</dt>
                    <dd class="col-sm-8">
                        @if ($data->dokumen_pdf_path)
                            <a href="{{ asset('storage/' . $data->dokumen_pdf_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-pdf"></i> Lihat Dokumen
                            </a>
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Tanggal Pendaftaran</dt>
                    <dd class="col-sm-8">{{ $data->created_at->format('d M Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if($data->status === 'selesai')
            <!-- Status Selesai - Read Only -->
            <div class="card" style="min-height: 400px;">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-check-circle-fill"></i> Status Baptisan</h6>
                </div>
                <div class="card-body text-center">
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill fs-1 text-success mb-3 d-block"></i>
                        <h5 class="alert-heading">Baptisan Selesai!</h5>
                        <p class="mb-0">Baptisan kudus telah selesai dilaksanakan. Status ini tidak dapat diubah lagi.</p>

                        @if($data->tanggal_baptisan)
                            <hr>
                            <p class="mb-0">
                                <strong>Tanggal Baptisan:</strong><br>
                                <span class="fs-5">{{ $data->tanggal_baptisan->format('d F Y') }}</span>
                            </p>
                        @endif

                        @if($data->catatan_admin)
                            <hr>
                            <p class="mb-0">
                                <strong>Catatan:</strong><br>
                                <em>{{ $data->catatan_admin }}</em>
                            </p>
                        @endif
                    </div>

                    @if($data->approvedBy)
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bi bi-person"></i> Diproses oleh: {{ $data->approvedBy->name }}<br>
                                <i class="bi bi-clock"></i> {{ $data->approved_at->format('d M Y H:i') }}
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
                    <form action="{{ route('dashboard.baptisan-kudus.update-status', $data->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Status Saat Ini</label>
                            <div class="mb-2">
                                <span class="badge {{ $data->status_badge }} fs-6">{{ $data->status_text }}</span>
                                <small class="text-muted d-block">Current Status Value: "{{ $data->status }}"</small>
                            </div>
                            <label for="status" class="form-label">Ubah Status</label>
                            <input type="hidden" name="current_status" id="current_status" value="{{ $data->status }}">
                            <select name="status" id="status_pendaftaran" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="menunggu" {{ $data->status === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                                <option value="disetujui" {{ $data->status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ $data->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="selesai" {{ $data->status === 'selesai' ? 'selected' : '' }}>Selesai Dibaptis</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Pilih status baru untuk pendaftaran ini</div>
                        </div>

                        <div class="mb-3" id="tanggal-baptisan-group" style="{{ in_array($data->status, ['disetujui', 'selesai']) ? '' : 'display: none;' }}">
                            <label for="tanggal_baptisan" class="form-label fw-bold">Tanggal Baptisan</label>
                            <input type="date"
                                   name="tanggal_baptisan"
                                   id="tanggal_baptisan"
                                   class="form-control @error('tanggal_baptisan') is-invalid @enderror"
                                   value="{{ old('tanggal_baptisan', $data->tanggal_baptisan?->format('Y-m-d')) }}"
                                   min="{{ date('Y-m-d') }}">
                            @error('tanggal_baptisan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Pilih tanggal pelaksanaan baptisan</div>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label fw-bold">Catatan Admin</label>
                            <textarea name="catatan_admin"
                                      id="catatan_admin"
                                      class="form-control @error('catatan_admin') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Tambahkan catatan untuk pendaftar jika diperlukan...">{{ old('catatan_admin', $data->catatan_admin) }}</textarea>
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
@if($data->status !== 'selesai')
<script>
$(document).ready(function() {
    const $statusSelect = $('#status_pendaftaran');
    const $tanggalGroup = $('#tanggal-baptisan-group');
    const $tanggalInput = $('#tanggal_baptisan');

    function toggleTanggalBaptisan() {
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
        toggleTanggalBaptisan();
    });

    // Delay initial call to ensure DOM is fully loaded
    setTimeout(function() {
        toggleTanggalBaptisan();
    }, 100);
});
</script>
@endif
@endsection
