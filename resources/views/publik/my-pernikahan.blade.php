@extends('layout.app')

@section('title', 'Pendaftaran Pernikahan Saya')
@section('page-title', 'Pendaftaran Pernikahan Saya')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ route('publik.pendaftaran.pernikahan') }}">Pendaftaran</a></li>
    <li class="breadcrumb-item active">Pernikahan Saya</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Riwayat Pendaftaran Pernikahan Saya</h5>
                <a href="{{ route('publik.pendaftaran.pernikahan') }}" class="btn btn-primary btn-sm">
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
                        <table id="pernikahanTable" class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="25%">Mempelai Pria</th>
                                    <th width="25%">Mempelai Wanita</th>
                                    <th width="15%">Tanggal Daftar</th>
                                    <th width="15%">Status</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $index => $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-2">
                                                    <div class="avatar-title bg-primary rounded-circle">
                                                        <i class="ti ti-user text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $item->nama_laki_laki }}</h6>
                                                    <small class="text-muted">{{ $item->tempat_lahir_laki_laki }}, {{ $item->tanggal_lahir_laki_laki?->format('d M Y') }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-2">
                                                    <div class="avatar-title bg-info rounded-circle">
                                                        <i class="ti ti-user-heart text-white"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $item->nama_perempuan }}</h6>
                                                    <small class="text-muted">{{ $item->tempat_lahir_perempuan }}, {{ $item->tanggal_lahir_perempuan?->format('d M Y') }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $item->created_at?->format('d M Y') }}</small><br>
                                            <small class="text-muted">{{ $item->created_at?->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            @if($item->status == 'menunggu')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="ti ti-clock me-1"></i>Menunggu
                                                </span>
                                            @elseif($item->status == 'disetujui')
                                                <span class="badge bg-success">
                                                    <i class="ti ti-check me-1"></i>Disetujui
                                                </span>
                                            @elseif($item->status == 'ditolak')
                                                <span class="badge bg-danger">
                                                    <i class="ti ti-x me-1"></i>Ditolak
                                                </span>
                                            @elseif($item->status == 'selesai')
                                                <span class="badge bg-info">
                                                    <i class="ti ti-check-circle me-1"></i>Selesai
                                                </span>
                                            @elseif($item->status == 'dibatalkan')
                                                <span class="badge bg-secondary">
                                                    <i class="ti ti-ban me-1"></i>Dibatalkan
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}" title="Lihat Detail">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                                @if($item->status == 'menunggu')
                                                    <button type="button" class="btn btn-outline-danger" onclick="confirmCancel({{ $item->id }})" title="Batalkan">
                                                        <i class="ti ti-x"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Modal Details untuk setiap item -->
                    @foreach($data as $item)
                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel{{ $item->id }}">Detail Pendaftaran Pernikahan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <!-- Data Mempelai Pria -->
                                            <div class="col-md-6">
                                                <div class="card border-primary">
                                                    <div class="card-header bg-primary text-white">
                                                        <h6 class="mb-0"><i class="ti ti-user me-2"></i>Mempelai Pria</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm">
                                                            <tr><th width="40%">Nama</th><td>{{ $item->nama_laki_laki }}</td></tr>
                                                            <tr><th>TTL</th><td>{{ $item->tempat_lahir_laki_laki }}, {{ $item->tanggal_lahir_laki_laki?->format('d F Y') }}</td></tr>
                                                            <tr><th>Tempat Sidi</th><td>{{ $item->tempat_sidi_laki_laki }}</td></tr>
                                                            <tr><th>Tanggal Sidi</th><td>{{ $item->tanggal_sidi_laki_laki?->format('d F Y') }}</td></tr>
                                                            @if($item->email_laki_laki)
                                                                <tr><th>Email</th><td>{{ $item->email_laki_laki }}</td></tr>
                                                            @endif
                                                            @if($item->no_hp_laki_laki)
                                                                <tr><th>No HP</th><td>{{ $item->no_hp_laki_laki }}</td></tr>
                                                            @endif
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Data Mempelai Wanita -->
                                            <div class="col-md-6">
                                                <div class="card border-info">
                                                    <div class="card-header bg-info text-white">
                                                        <h6 class="mb-0"><i class="ti ti-user-heart me-2"></i>Mempelai Wanita</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm">
                                                            <tr><th width="40%">Nama</th><td>{{ $item->nama_perempuan }}</td></tr>
                                                            <tr><th>TTL</th><td>{{ $item->tempat_lahir_perempuan }}, {{ $item->tanggal_lahir_perempuan?->format('d F Y') }}</td></tr>
                                                            <tr><th>Tempat Sidi</th><td>{{ $item->tempat_sidi_perempuan }}</td></tr>
                                                            <tr><th>Tanggal Sidi</th><td>{{ $item->tanggal_sidi_perempuan?->format('d F Y') }}</td></tr>
                                                            @if($item->email_perempuan)
                                                                <tr><th>Email</th><td>{{ $item->email_perempuan }}</td></tr>
                                                            @endif
                                                            @if($item->no_hp_perempuan)
                                                                <tr><th>No HP</th><td>{{ $item->no_hp_perempuan }}</td></tr>
                                                            @endif
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Informasi Lainnya -->
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <div class="card border-success">
                                                    <div class="card-header bg-success text-white">
                                                        <h6 class="mb-0"><i class="ti ti-info-circle me-2"></i>Informasi Pernikahan</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <table class="table table-sm table-borderless">
                                                                    <tr><th width="40%">Tanggal Pernikahan</th><td>{{ $item->tanggal_pernikahan?->format('d F Y') ?? 'Belum ditentukan' }}</td></tr>
                                                                    <tr><th>Nama Saksi</th><td>{{ $item->nama_saksi ?? '-' }}</td></tr>
                                                                    <tr><th>Status</th><td><span class="badge {{ $item->status_badge }}">{{ $item->status_text }}</span></td></tr>
                                                                </table>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <table class="table table-sm table-borderless">
                                                                    <tr><th width="40%">Tanggal Daftar</th><td>{{ $item->created_at?->format('d F Y H:i') }}</td></tr>
                                                                    @if($item->catatan_admin)
                                                                        <tr><th>Catatan Admin</th><td><span class="text-muted">{{ $item->catatan_admin }}</span></td></tr>
                                                                    @endif
                                                                    @if($item->dokumen_pdf_path)
                                                                        <tr><th>Dokumen</th><td><a href="{{ asset('storage/' . $item->dokumen_pdf_path) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="ti ti-file-text me-1"></i>Lihat Dokumen</a></td></tr>
                                                                    @endif
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                        @if($item->status == 'menunggu')
                                            <button type="button" class="btn btn-outline-danger" onclick="confirmCancel({{ $item->id }})">
                                                <i class="ti ti-x me-1"></i>Batalkan Pendaftaran
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <i class="ti ti-heart-handshake display-1 text-muted"></i>
                        <h5 class="mt-3 text-muted">Belum Ada Pendaftaran Pernikahan</h5>
                        <p class="text-muted">Anda belum memiliki riwayat pendaftaran pernikahan.</p>
                        <a href="{{ route('publik.pendaftaran.pernikahan') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Daftar Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Form Cancel (Hidden) -->
<form id="cancelForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTable only if not already initialized
        if (!$.fn.DataTable.isDataTable('#pernikahanTable')) {
            $('#pernikahanTable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json'
                },
                pageLength: 10,
                order: [[3, 'desc']], // Sort by tanggal daftar column (index 3, 0-based)
                columnDefs: [
                    { orderable: false, targets: [5] } // Disable sorting on action column
                ]
            });
        }

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        // Auto dismiss alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                if (alert) {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }
            });
        }, 5000);
    });

    // Confirm cancel function
    function confirmCancel(id) {
        if (confirm('Apakah Anda yakin ingin membatalkan pendaftaran pernikahan ini?')) {
            const form = document.getElementById('cancelForm');
            form.action = `/pendaftaran/my-pernikahan/${id}`;
            form.submit();
        }
    }
</script>
@endsection
