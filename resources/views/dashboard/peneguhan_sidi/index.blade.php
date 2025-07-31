@extends('layout.app')

@section('title', 'Data Pendaftaran Peneguhan Sidi')
@section('page-title', 'Peneguhan Sidi')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">GMIT PELITA NE'E</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Peneguhan Sidi</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center border-bottom border-dashed">
        <h5 class="mb-0">Daftar Pendaftaran Sidi</h5>
        <a href="{{ route('dashboard.peneguhan-sidi.create') }}" class="btn btn-primary ms-auto">
            Tambah Pendaftaran
        </a>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Filter Status -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label for="statusFilter" class="form-label">Filter Status:</label>
                <select id="statusFilter" class="form-select">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table id="sidiTable" class="table table-bordered table-striped table-hover align-middle text-nowrap" style="width: 100%">
                <thead class="table-light text-center">
                    <tr>
                        <th>#</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Jenis Pendaftaran</th>
                        <th>No HP</th>
                        <th>Status Approval</th>
                        <th>Tanggal Sidi</th>
                        <th>Pendaftar</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                @if($item->jenis_pendaftaran === 'orang_lain' && $item->nama_pendaftar)
                                    {{ $item->nama_pendaftar }}
                                    <br><small class="text-muted">mendaftarkan: {{ $item->nama_lengkap }}</small>
                                @else
                                    {{ $item->nama_lengkap }}
                                @endif
                            </td>
                            <td class="text-center">{{ $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td class="text-center">
                                @if($item->jenis_pendaftaran === 'orang_lain')
                                    <span class="badge bg-info">Untuk Orang Lain</span>
                                    @if($item->hubungan_dengan_calon)
                                        <br><small class="text-muted">{{ $item->hubungan_dengan_calon }}</small>
                                    @endif
                                @else
                                    <span class="badge bg-primary">Untuk Diri Sendiri</span>
                                @endif
                            </td>
                            <td>{{ $item->no_hp ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $item->status_badge }}">
                                    {{ $item->status_text }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{ $item->tanggal_sidi ? \Carbon\Carbon::parse($item->tanggal_sidi)->format('d-m-Y') : '-' }}
                            </td>
                            <td>{{ $item->user ? $item->user->name : 'Sistem' }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}</td>
                            <td class="text-center">
                                <x-action-buttons
                                    :item="$item"
                                    module="peneguhan_sidi"
                                    :routes="[
                                        'show' => 'dashboard.peneguhan-sidi.show',
                                        'edit' => 'dashboard.peneguhan-sidi.edit',
                                        'destroy' => 'dashboard.peneguhan-sidi.destroy'
                                    ]"
                                />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Approve -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalLabel">Setujui Permohonan Peneguhan Sidi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="approveForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal_sidi" class="form-label">Tanggal Sidi <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_sidi" name="tanggal_sidi" required>
                    </div>
                    <div class="mb-3">
                        <label for="catatan_admin_approve" class="form-label">Catatan Admin</label>
                        <textarea class="form-control" id="catatan_admin_approve" name="catatan_admin" rows="3" placeholder="Masukkan catatan jika diperlukan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Setujui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Tolak Permohonan Peneguhan Sidi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="catatan_admin_reject" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="catatan_admin_reject" name="catatan_admin" rows="4" placeholder="Masukkan alasan penolakan..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Update Schedule -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="scheduleModalLabel">Ubah Jadwal Sidi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="scheduleForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal_sidi_update" class="form-label">Tanggal Sidi Baru <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal_sidi_update" name="tanggal_sidi" required>
                    </div>
                    <div class="mb-3">
                        <label for="catatan_admin_schedule" class="form-label">Catatan Admin</label>
                        <textarea class="form-control" id="catatan_admin_schedule" name="catatan_admin" rows="3" placeholder="Masukkan catatan perubahan jadwal..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Ubah Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let currentSidiId;

    $(document).ready(function () {
        // Initialize DataTable - Check if already initialized
        if (!$.fn.DataTable.isDataTable('#sidiTable')) {
            $('#sidiTable').DataTable({
                pageLength: 10,
                responsive: true,
                autoWidth: false,
                columnDefs: [
                    { targets: [0, 2, 3, 4, 5, 6, 7, 8], className: 'text-center' }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
        }

        // Status filter
        $('#statusFilter').on('change', function() {
            const status = $(this).val();
            window.location.href = `{{ route('dashboard.peneguhan-sidi.index') }}?status=${status}`;
        });

        // Set minimum date to tomorrow
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().split('T')[0];
        $('#tanggal_sidi, #tanggal_sidi_update').attr('min', minDate);
    });

    // Approve Functions
    function approveSidi(id) {
        currentSidiId = id;
        $('#approveModal').modal('show');
    }

    $('#approveForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: `{{ url('/dashboard/pendaftaran/sidi') }}/${currentSidiId}/approve`,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#approveModal').modal('hide');
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                let errorMessage = 'Terjadi kesalahan:';
                for (let field in errors) {
                    errorMessage += `\n- ${errors[field][0]}`;
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    });

    // Reject Functions
    function rejectSidi(id) {
        currentSidiId = id;
        $('#rejectModal').modal('show');
    }

    $('#rejectForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: `{{ url('/dashboard/pendaftaran/sidi') }}/${currentSidiId}/reject`,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#rejectModal').modal('hide');
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                let errorMessage = 'Terjadi kesalahan:';
                for (let field in errors) {
                    errorMessage += `\n- ${errors[field][0]}`;
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    });

    // Update Schedule Functions
    function updateSchedule(id) {
        currentSidiId = id;
        $('#scheduleModal').modal('show');
    }

    $('#scheduleForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: `{{ url('/dashboard/pendaftaran/sidi') }}/${currentSidiId}/update-schedule`,
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#scheduleModal').modal('hide');
                    Swal.fire('Berhasil!', response.message, 'success').then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON.errors;
                let errorMessage = 'Terjadi kesalahan:';
                for (let field in errors) {
                    errorMessage += `\n- ${errors[field][0]}`;
                }
                Swal.fire('Error!', errorMessage, 'error');
            }
        });
    });

    // Mark as Completed
    function markCompleted(id) {
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Tandai peneguhan sidi ini sebagai selesai?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, selesai!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ url('/dashboard/pendaftaran/sidi') }}/${id}/mark-completed`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Berhasil!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Terjadi kesalahan saat memproses permintaan', 'error');
                    }
                });
            }
        });
    }
</script>
@endsection
