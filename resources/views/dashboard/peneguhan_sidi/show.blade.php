@extends('layout.app')

@section('title', 'Detail Pendaftaran Peneguhan Sidi')
@section('page-title', 'Detail Pendaftaran Peneguhan Sidi')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.peneguhan-sidi.index') }}">Peneguhan Sidi</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Pendaftar</h5>
                <a href="{{ route('dashboard.peneguhan-sidi.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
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
                    <dd class="col-sm-8">{{ $item->nama_lengkap }}</dd>

                    <dt class="col-sm-4">Pendaftar</dt>
                    <dd class="col-sm-8">
                        @if($item->user)
                            {{ $item->user->name }}
                            <br><small class="text-muted">{{ $item->user->email }}</small>
                        @else
                            <small class="text-muted">Input Admin</small>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Jenis Pendaftaran</dt>
                    <dd class="col-sm-8">
                        @if($item->jenis_pendaftaran === 'orang_lain')
                            <span class="badge bg-info">Untuk Orang Lain</span>
                            @if($item->nama_pendaftar)
                                <br><small class="text-muted"><strong>Nama Pendaftar:</strong> {{ $item->nama_pendaftar }}</small>
                            @endif
                            @if($item->hubungan_dengan_calon)
                                <br><small class="text-muted"><strong>Hubungan:</strong> {{ $item->hubungan_dengan_calon }}</small>
                            @endif
                        @else
                            <span class="badge bg-primary">Untuk Diri Sendiri</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Tempat, Tanggal Lahir</dt>
                    <dd class="col-sm-8">{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir ? $item->tanggal_lahir->format('d M Y') : '-' }}</dd>

                    <dt class="col-sm-4">Jenis Kelamin</dt>
                    <dd class="col-sm-8">
                        {{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </dd>

                    <dt class="col-sm-4">Nama Ayah</dt>
                    <dd class="col-sm-8">{{ $item->nama_ayah ?? '-' }}</dd>

                    <dt class="col-sm-4">Nama Ibu</dt>
                    <dd class="col-sm-8">{{ $item->nama_ibu ?? '-' }}</dd>

                    <dt class="col-sm-4">Tempat Baptis</dt>
                    <dd class="col-sm-8">{{ $item->tempat_baptis ?? '-' }}</dd>

                    <dt class="col-sm-4">Tanggal Baptis</dt>
                    <dd class="col-sm-8">{{ $item->tanggal_baptis ? $item->tanggal_baptis->format('d M Y') : '-' }}</dd>

                    @if($item->no_hp)
                        <dt class="col-sm-4">No. HP</dt>
                        <dd class="col-sm-8">{{ $item->no_hp }}</dd>
                    @endif

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        @php
                            $statusConfig = [
                                'menunggu' => ['class' => 'bg-warning text-dark', 'text' => 'Menunggu Persetujuan'],
                                'disetujui' => ['class' => 'bg-success', 'text' => 'Disetujui'],
                                'ditolak' => ['class' => 'bg-danger', 'text' => 'Ditolak'],
                                'selesai' => ['class' => 'bg-success', 'text' => 'Selesai'],
                            ];
                            $config = $statusConfig[$item->status_approval] ?? ['class' => 'bg-secondary', 'text' => ucfirst($item->status_approval)];
                        @endphp
                        <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
                    </dd>

                    @if($item->tanggal_sidi)
                        <dt class="col-sm-4">Tanggal Peneguhan Sidi</dt>
                        <dd class="col-sm-8">{{ $item->tanggal_sidi->format('d M Y H:i') }}</dd>
                    @endif

                    @if($item->catatan_admin)
                        <dt class="col-sm-4">Catatan Admin</dt>
                        <dd class="col-sm-8">{{ $item->catatan_admin }}</dd>
                    @endif

                    @if($item->approvedBy)
                        <dt class="col-sm-4">Disetujui oleh</dt>
                        <dd class="col-sm-8">
                            {{ $item->approvedBy->name }}
                            <br><small class="text-muted">{{ $item->approved_at ? $item->approved_at->format('d M Y H:i') : $item->updated_at->format('d M Y H:i') }}</small>
                        </dd>
                    @endif

                    <dt class="col-sm-4">Dokumen PDF</dt>
                    <dd class="col-sm-8">
                        @if ($item->dokumen_pdf_path)
                            <a href="{{ asset('storage/' . $item->dokumen_pdf_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-pdf"></i> Lihat Dokumen
                            </a>
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4">Tanggal Pendaftaran</dt>
                    <dd class="col-sm-8">{{ $item->created_at->format('d M Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if($item->status_approval === 'selesai')
            <!-- Status Selesai - Read Only -->
            <div class="card" style="min-height: 400px;">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-check-circle-fill"></i> Status Peneguhan Sidi</h6>
                </div>
                <div class="card-body text-center">
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill fs-1 text-success mb-3 d-block"></i>
                        <h5 class="alert-heading">Peneguhan Sidi Selesai!</h5>
                        <p class="mb-0">Peneguhan sidi telah selesai dilaksanakan. Status ini tidak dapat diubah lagi.</p>

                        @if($item->tanggal_sidi)
                            <hr>
                            <p class="mb-0">
                                <strong>Tanggal Peneguhan Sidi:</strong><br>
                                <span class="fs-5">{{ $item->tanggal_sidi->format('d F Y') }}</span>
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
                                <i class="bi bi-clock"></i> {{ $item->approved_at ? $item->approved_at->format('d M Y H:i') : $item->updated_at->format('d M Y H:i') }}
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
                    <form action="{{ route('dashboard.peneguhan-sidi.update-status', $item->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold">Status Saat Ini</label>
                            <div class="mb-2">
                                <span class="badge {{ $config['class'] }} fs-6">{{ $config['text'] }}</span>
                                <small class="text-muted d-block">Current Status Value: "{{ $item->status_approval }}"</small>
                            </div>
                            <label for="status" class="form-label">Ubah Status</label>
                            <input type="hidden" name="current_status" id="current_status" value="{{ $item->status_approval }}">
                            <select name="status" id="status_pendaftaran" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="menunggu" {{ $item->status_approval === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                                <option value="disetujui" {{ $item->status_approval === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ $item->status_approval === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="selesai" {{ $item->status_approval === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Pilih status baru untuk pendaftaran ini</div>
                        </div>

                        <div class="mb-3" id="tanggal-sidi-group" style="{{ in_array($item->status_approval, ['disetujui', 'selesai']) ? '' : 'display: none;' }}">
                            <label for="tanggal_sidi" class="form-label fw-bold">Tanggal Peneguhan Sidi</label>
                            <input type="date"
                                   name="tanggal_sidi"
                                   id="tanggal_sidi"
                                   class="form-control @error('tanggal_sidi') is-invalid @enderror"
                                   value="{{ old('tanggal_sidi', $item->tanggal_sidi ? $item->tanggal_sidi->format('Y-m-d') : '') }}"
                                  min="{{ date('Y-m-d') }}">
                            @error('tanggal_sidi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Pilih tanggal dan waktu pelaksanaan peneguhan sidi</div>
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
@if($item->status_approval !== 'selesai')
<script>
$(document).ready(function() {
    const $statusSelect = $('#status_pendaftaran');
    const $tanggalGroup = $('#tanggal-sidi-group');
    const $tanggalInput = $('#tanggal_sidi');

    function toggleTanggalSidi() {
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
        toggleTanggalSidi();
    });

    // Delay initial call to ensure DOM is fully loaded
    setTimeout(function() {
        toggleTanggalSidi();
    }, 100);
});
</script>
@endif
@endsection
