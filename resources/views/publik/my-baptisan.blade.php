@extends('layout.app')

@section('title', 'Pendaftaran Baptisan Kudus Saya')
@section('page-title', 'Pendaftaran Baptisan Kudus Saya')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('publik.pendaftaran.baptisan-kudus') }}">Pendaftaran</a></li>
    <li class="breadcrumb-item active">Baptisan Kudus Saya</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Riwayat Pendaftaran Baptisan Kudus Saya</h5>
                <a href="{{ route('publik.pendaftaran.baptisan-kudus') }}" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus me-1"></i>Daftar Baru
                </a>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ti ti-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ti ti-alert-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($data->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jenis Pendaftaran</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Status</th>
                                    <th>Tanggal Baptisan</th>
                                    <th>Catatan Admin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $item->nama_lengkap }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $item->tempat_lahir }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d F Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->jenis_pendaftaran === 'orang_lain')
                                            <span class="badge bg-info">Untuk Orang Lain</span>
                                            @if($item->nama_pendaftar)
                                                <br><small class="text-muted">Pendaftar: {{ $item->nama_pendaftar }}</small>
                                            @endif
                                        @else
                                            <span class="badge bg-primary">Untuk Diri Sendiri</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d F Y') }}</td>
                                    <td>
                                        @php
                                            $statusConfig = [
                                                'menunggu' => ['class' => 'bg-warning text-dark', 'text' => 'Menunggu Persetujuan'],
                                                'disetujui' => ['class' => 'bg-success', 'text' => 'Disetujui'],
                                                'ditolak' => ['class' => 'bg-danger', 'text' => 'Ditolak'],
                                                'selesai' => ['class' => 'bg-primary', 'text' => 'Selesai'],
                                                'pending' => ['class' => 'bg-warning text-dark', 'text' => 'Menunggu Persetujuan']
                                            ];
                                            $config = $statusConfig[$item->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($item->status)];
                                        @endphp
                                        <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
                                    </td>
                                    <td>
                                        @if($item->tanggal_baptisan)
                                            {{ \Carbon\Carbon::parse($item->tanggal_baptisan)->format('d F Y') }}
                                        @else
                                            <span class="text-muted">Belum dijadwalkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->catatan_admin)
                                            <small>{{ \Str::limit($item->catatan_admin, 50) }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailModal{{ $item->id }}">
                                            <i class="ti ti-eye me-1"></i>Detail
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="ti ti-file-x" style="font-size: 4rem; color: #6c757d;"></i>
                        </div>
                        <h5 class="text-muted">Belum ada pendaftaran</h5>
                        <p class="text-muted">Anda belum pernah mendaftar baptisan kudus.</p>
                        <a href="{{ route('publik.pendaftaran.baptisan-kudus') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Daftar Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail untuk setiap item -->
@foreach($data as $item)
<div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">Detail Pendaftaran Baptisan Kudus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @php
                    $statusConfig = [
                        'menunggu' => ['class' => 'bg-warning text-dark', 'text' => 'Menunggu Persetujuan'],
                        'disetujui' => ['class' => 'bg-success', 'text' => 'Disetujui'],
                        'ditolak' => ['class' => 'bg-danger', 'text' => 'Ditolak'],
                        'selesai' => ['class' => 'bg-primary', 'text' => 'Selesai'],
                        'pending' => ['class' => 'bg-warning text-dark', 'text' => 'Menunggu Persetujuan']
                    ];
                    $config = $statusConfig[$item->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($item->status)];
                @endphp
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Data Pribadi</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td width="40%">Nama Lengkap</td>
                                <td>: {{ $item->nama_lengkap }}</td>
                            </tr>
                            <tr>
                                <td>Tempat Lahir</td>
                                <td>: {{ $item->tempat_lahir }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Lahir</td>
                                <td>: {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <td>Jenis Kelamin</td>
                                <td>: {{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            </tr>
                            <tr>
                                <td>No. HP</td>
                                <td>: {{ $item->no_hp ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Data Pendaftaran</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td width="40%">Jenis Pendaftaran</td>
                                <td>:
                                    @if($item->jenis_pendaftaran === 'orang_lain')
                                        <span class="badge bg-info">Untuk Orang Lain</span>
                                    @else
                                        <span class="badge bg-primary">Untuk Diri Sendiri</span>
                                    @endif
                                </td>
                            </tr>
                            @if($item->jenis_pendaftaran === 'orang_lain')
                                <tr>
                                    <td>Nama Pendaftar</td>
                                    <td>: {{ $item->nama_pendaftar ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Hubungan</td>
                                    <td>: {{ $item->hubungan_dengan_calon ?? '-' }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td width="40%">Orang Tua</td>
                                <td>: {{ $item->nama_orang_tua }}</td>
                            </tr>
                            <tr>
                                <td>Saksi Baptisan</td>
                                <td>: {{ $item->nama_saksi }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Daftar</td>
                                <td>: {{ \Carbon\Carbon::parse($item->created_at)->format('d F Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>: <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span></td>
                            </tr>
                            @if($item->tanggal_baptisan)
                            <tr>
                                <td>Tanggal Baptisan</td>
                                <td>: {{ \Carbon\Carbon::parse($item->tanggal_baptisan)->format('d F Y') }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                @if($item->catatan_admin)
                <div class="mt-3">
                    <h6 class="fw-bold">Catatan Admin</h6>
                    <div class="alert alert-info">
                        {{ $item->catatan_admin }}
                    </div>
                </div>
                @endif

                @if($item->dokumen_pdf_path)
                <div class="mt-3">
                    <h6 class="fw-bold">Dokumen</h6>
                    <a href="{{ asset('storage/' . $item->dokumen_pdf_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="ti ti-file-pdf me-1"></i>Lihat Dokumen PDF
                    </a>
                </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection
