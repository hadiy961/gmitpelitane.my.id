<!-- Statistics Cards Row -->
<div class="row">
    <!-- Baptisan Kudus -->
    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Baptisan Kudus</p>
                        <h4 class="mb-0">{{ $stats['baptisan']['total'] }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                            <span class="avatar-title">
                                <i class="ti ti-droplets font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap mt-3">
                    <div class="me-3">
                        <span class="badge bg-info">Menunggu: {{ $stats['baptisan']['menunggu'] }}</span>
                    </div>
                    <div class="me-3">
                        <span class="badge bg-success">Disetujui: {{ $stats['baptisan']['disetujui'] }}</span>
                    </div>
                    <div>
                        <span class="badge bg-secondary">Selesai: {{ $stats['baptisan']['selesai'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peneguhan Sidi -->
    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Peneguhan Sidi</p>
                        <h4 class="mb-0">{{ $stats['sidi']['total'] }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-success">
                            <span class="avatar-title">
                                <i class="ti ti-certificate font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap mt-3">
                    <div class="me-3">
                        <span class="badge bg-info">Menunggu: {{ $stats['sidi']['menunggu'] }}</span>
                    </div>
                    <div class="me-3">
                        <span class="badge bg-success">Disetujui: {{ $stats['sidi']['disetujui'] }}</span>
                    </div>
                    <div>
                        <span class="badge bg-secondary">Selesai: {{ $stats['sidi']['selesai'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pernikahan -->
    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Pernikahan</p>
                        <h4 class="mb-0">{{ $stats['pernikahan']['total'] }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-danger">
                            <span class="avatar-title">
                                <i class="ti ti-heart-handshake font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap mt-3">
                    <div class="me-3">
                        <span class="badge bg-info">Menunggu: {{ $stats['pernikahan']['menunggu'] }}</span>
                    </div>
                    <div class="me-3">
                        <span class="badge bg-success">Disetujui: {{ $stats['pernikahan']['disetujui'] }}</span>
                    </div>
                    <div>
                        <span class="badge bg-secondary">Selesai: {{ $stats['pernikahan']['selesai'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Ibadah -->
    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Jadwal Ibadah</p>
                        <h4 class="mb-0">{{ $stats['ibadah']['total'] }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-info">
                            <span class="avatar-title">
                                <i class="ti ti-calendar-event font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap mt-3">
                    <div class="me-3">
                        <span class="badge bg-success">Aktif: {{ $stats['ibadah']['aktif'] }}</span>
                    </div>
                    <div class="me-3">
                        <span class="badge bg-info">Bulan Ini: {{ $stats['ibadah']['bulan_ini'] }}</span>
                    </div>
                    <div>
                        <span class="badge bg-primary">Minggu Ini: {{ $stats['ibadah']['minggu_ini'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengguna -->
    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Pengguna</p>
                        <h4 class="mb-0">{{ $stats['pengguna']['total'] }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-secondary">
                            <span class="avatar-title">
                                <i class="ti ti-users font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap mt-3">
                    <div class="me-3">
                        <span class="badge bg-danger">Admin: {{ $stats['pengguna']['admin'] }}</span>
                    </div>
                    <div class="me-3">
                        <span class="badge bg-primary">User: {{ $stats['pengguna']['user'] }}</span>
                    </div>
                    <div>
                        <span class="badge bg-info">Baru: {{ $stats['pengguna']['bulan_ini'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifikasi -->
    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium">Notifikasi</p>
                        <h4 class="mb-0">{{ $stats['notifications']['total'] }}</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-warning">
                            <span class="avatar-title">
                                <i class="ti ti-bell font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap mt-3">
                    <div class="me-3">
                        <span class="badge bg-primary">Belum Dibaca: {{ $stats['notifications']['unread'] }}</span>
                    </div>
                    <div>
                        <span class="badge bg-success">Sudah Dibaca: {{ $stats['notifications']['read'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
