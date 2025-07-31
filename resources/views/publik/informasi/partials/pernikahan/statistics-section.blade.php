<div class="row mb-2 g-3">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                    <svg class="icon icon-tabler icon-tabler-hearts text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M14.017 18l-2.017 2l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.566l-2.441 2.428"/>
                        <path d="M13.5 6.5l2.5 2.5l-2.5 2.5"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-success mb-1">{{ $data->count() }}</h4>
                <p class="text-muted mb-0 small">Total Pendaftar</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                    <svg class="icon icon-tabler icon-tabler-calendar-check text-warning" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 2h12a2 2 0 0 1 2 2v6"/>
                        <path d="M16 3v4"/>
                        <path d="M8 3v4"/>
                        <path d="M4 11h16"/>
                        <path d="M15 19l2 2l4 -4"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-warning mb-1">{{ $data->filter(function($item) { return \Carbon\Carbon::parse($item->created_at)->year == date('Y'); })->count() }}</h4>
                <p class="text-muted mb-0 small">Tahun {{ date('Y') }}</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                    <svg class="icon icon-tabler icon-tabler-calendar-month text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"/>
                        <path d="M16 3v4"/>
                        <path d="M8 3v4"/>
                        <path d="M4 11h16"/>
                        <path d="M7 14h.013"/>
                        <path d="M10.01 14h.005"/>
                        <path d="M13.01 14h.005"/>
                        <path d="M16.015 14h.005"/>
                        <path d="M13.015 17h.005"/>
                        <path d="M7.01 17h.005"/>
                        <path d="M10.01 17h.005"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-primary mb-1">{{ $data->filter(function($item) { return \Carbon\Carbon::parse($item->created_at)->month == date('n'); })->count() }}</h4>
                <p class="text-muted mb-0 small">Bulan Ini</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                    <svg class="icon icon-tabler icon-tabler-clock text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                        <path d="M12 7v5l3 3"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-danger mb-1">{{ $data->where('status', 'pending')->count() }}</h4>
                <p class="text-muted mb-0 small">Menunggu Persetujuan</p>
            </div>
        </div>
    </div>
</div>
