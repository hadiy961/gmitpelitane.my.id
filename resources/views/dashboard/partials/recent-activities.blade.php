<!-- Recent Activities & Notifications -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Aktivitas Terkini</h5>
                    <div>
                        <a href="{{ route('dashboard.baptisan-kudus.index') }}" class="btn btn-sm btn-outline-primary me-1">Baptisan</a>
                        <a href="{{ route('dashboard.peneguhan-sidi.index') }}" class="btn btn-sm btn-outline-success me-1">Sidi</a>
                        <a href="{{ route('dashboard.pernikahan.index') }}" class="btn btn-sm btn-outline-danger me-1">Pernikahan</a>
                        <a href="{{ route('dashboard.jadwal-ibadah.index') }}" class="btn btn-sm btn-outline-info">Ibadah</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($recentActivities && $recentActivities->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>Nama</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities->take(10) as $activity)
                                <tr>
                                    <td>
                                        @if($activity->getTable() == 'pembaptisan_kudus')
                                            <span class="badge bg-primary">
                                                <i class="ti ti-droplets me-1"></i>Baptisan
                                            </span>
                                        @elseif($activity->getTable() == 'peneguhan_sidi')
                                            <span class="badge bg-success">
                                                <i class="ti ti-certificate me-1"></i>Sidi
                                            </span>
                                        @elseif($activity->getTable() == 'pernikahan')
                                            <span class="badge bg-danger">
                                                <i class="ti ti-heart-handshake me-1"></i>Pernikahan
                                            </span>
                                        @elseif($activity->getTable() == 'jadwal_ibadah')
                                            <span class="badge bg-info">
                                                <i class="ti ti-calendar-event me-1"></i>Ibadah
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            @if($activity->getTable() == 'jadwal_ibadah')
                                                <span class="fw-medium">{{ $activity->kategoriIbadah->nama ?? 'Ibadah' }}</span>
                                                <small class="text-muted">{{ $activity->tema ?? $activity->tempat }}</small>
                                            @else
                                                <span class="fw-medium">{{ $activity->nama_lengkap }}</span>
                                                @if($activity->user)
                                                    <small class="text-muted">{{ $activity->user->email }}</small>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @php
                                            // Tentukan status berdasarkan tabel
                                            if($activity->getTable() == 'pembaptisan_kudus') {
                                                $status = $activity->status ?? 'menunggu';
                                            } elseif($activity->getTable() == 'peneguhan_sidi') {
                                                $status = $activity->status_approval ?? 'menunggu';
                                            } elseif($activity->getTable() == 'jadwal_ibadah') {
                                                $status = $activity->is_aktif ? 'aktif' : 'tidak_aktif';
                                            } else {
                                                $status = $activity->status ?? 'menunggu';
                                            }

                                            $statusClass = match($status) {
                                                'menunggu' => 'warning',
                                                'disetujui' => 'success',
                                                'ditolak' => 'danger',
                                                'selesai' => 'secondary',
                                                'aktif' => 'success',
                                                'tidak_aktif' => 'secondary',
                                                default => 'info'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $statusClass }}">
                                            @if($activity->getTable() == 'jadwal_ibadah')
                                                {{ $status == 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                                            @else
                                                {{ ucfirst($status) }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ $activity->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        @if($activity->getTable() == 'pembaptisan_kudus')
                                            <a href="{{ route('dashboard.baptisan-kudus.show', $activity->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        @elseif($activity->getTable() == 'peneguhan_sidi')
                                            <a href="{{ route('dashboard.peneguhan-sidi.show', $activity->id) }}" class="btn btn-sm btn-outline-success">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        @elseif($activity->getTable() == 'jadwal_ibadah')
                                            <a href="{{ route('dashboard.jadwal-ibadah.show', $activity->id) }}" class="btn btn-sm btn-outline-info">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('dashboard.pernikahan.show', $activity->id) }}" class="btn btn-sm btn-outline-danger">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="ti ti-inbox display-4 text-muted"></i>
                        <h5 class="mt-3 text-muted">Belum Ada Aktivitas</h5>
                        <p class="text-muted">Aktivitas pendaftaran akan muncul di sini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Notifikasi Terkini</h5>
                    <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-warning">
                        <i class="ti ti-bell me-1"></i>Lihat Semua
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recentNotifications && $recentNotifications->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentNotifications->take(5) as $notification)
                        <div class="list-group-item px-0 {{ $notification->read_at ? '' : 'bg-light' }}">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    @php
                                        $type = $notification->data['type'] ?? 'default';
                                        $iconClass = match($type) {
                                            'pendaftaran' => 'ti-user-plus text-info',
                                            'disetujui' => 'ti-check text-success',
                                            'ditolak' => 'ti-x text-danger',
                                            'selesai' => 'ti-circle-check text-success',
                                            default => 'ti-bell text-primary'
                                        };
                                    @endphp
                                    <div class="avatar-xs">
                                        <span class="avatar-title rounded-circle">
                                            <i class="ti {{ $iconClass }}"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="mb-1 fw-medium {{ $notification->read_at ? 'text-muted' : '' }}">
                                        {{ $notification->data['subject'] ?? 'Notifikasi' }}
                                    </p>
                                    <p class="text-muted mb-1 small">
                                        {{ Str::limit($notification->data['message'] ?? 'Pesan notifikasi', 80) }}
                                    </p>
                                    <p class="text-muted mb-0" style="font-size: 11px;">
                                        {{ $notification->created_at->diffForHumans() }}
                                        @if(!$notification->read_at)
                                            <span class="badge bg-primary badge-pill ms-2">Baru</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="ti ti-bell-off display-4 text-muted"></i>
                        <h6 class="mt-3 text-muted">Tidak Ada Notifikasi</h6>
                        <p class="text-muted small">Notifikasi akan muncul di sini</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('dashboard.baptisan-kudus.create') }}" class="btn btn-outline-primary">
                        <i class="ti ti-droplets me-2"></i>Tambah Baptisan Kudus
                    </a>
                    <a href="{{ route('dashboard.peneguhan-sidi.create') }}" class="btn btn-outline-success">
                        <i class="ti ti-certificate me-2"></i>Tambah Peneguhan Sidi
                    </a>
                    <a href="{{ route('dashboard.pernikahan.create') }}" class="btn btn-outline-danger">
                        <i class="ti ti-heart-handshake me-2"></i>Tambah Pernikahan
                    </a>
                    <a href="{{ route('dashboard.jadwal-ibadah.create') }}" class="btn btn-outline-info">
                        <i class="ti ti-calendar-event me-2"></i>Tambah Jadwal Ibadah
                    </a>
                    <a href="{{ route('dashboard.keuangan.create', 'kolekta') }}" class="btn btn-outline-secondary">
                        <i class="ti ti-coins me-2"></i>Tambah Data Keuangan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
