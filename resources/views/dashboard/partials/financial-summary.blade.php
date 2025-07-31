<!-- Financial Summary Card -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Ringkasan Keuangan</h5>
                    <a href="{{ route('dashboard.keuangan.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="ti ti-eye me-1"></i>Lihat Detail
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Total Kolekta -->
                    <div class="col-md-3 col-6">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Kolekta</p>
                                <h5 class="mb-0 text-primary">{{ $financial['kolekta'] }}</h5>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-primary-subtle text-primary rounded">
                                    <i class="ti ti-coins"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Total Natsar -->
                    <div class="col-md-3 col-6">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Natsar</p>
                                <h5 class="mb-0 text-success">{{ $financial['natsar'] }}</h5>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-success-subtle text-success rounded">
                                    <i class="ti ti-wallet"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Total Rayon -->
                    <div class="col-md-3 col-6">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Rayon</p>
                                <h5 class="mb-0 text-info">{{ $financial['rayon'] }}</h5>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-info-subtle text-info rounded">
                                    <i class="ti ti-building-community"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Total Syukuran -->
                    <div class="col-md-3 col-6">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Syukuran</p>
                                <h5 class="mb-0 text-warning">{{ $financial['syukuran'] }}</h5>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-warning-subtle text-warning rounded">
                                    <i class="ti ti-heart"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-3">

                <div class="row">
                    <!-- Total Lelang -->
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Lelang</p>
                                <h5 class="mb-0 text-secondary">{{ $financial['lelang'] }}</h5>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-secondary-subtle text-secondary rounded">
                                    <i class="ti ti-hammer"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Total Pemasukan -->
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Total Pemasukan</p>
                                <h4 class="mb-0 text-success">{{ $financial['total_pemasukan'] }}</h4>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-success-subtle text-success rounded">
                                    <i class="ti ti-trending-up"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Bulan Ini -->
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="text-muted mb-1">Bulan Ini</p>
                                <h5 class="mb-0 text-primary">{{ $financial['bulan_ini'] }}</h5>
                                <small class="text-muted">{{ \Carbon\Carbon::now()->format('F Y') }}</small>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-primary-subtle text-primary rounded">
                                    <i class="ti ti-calendar-month"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
