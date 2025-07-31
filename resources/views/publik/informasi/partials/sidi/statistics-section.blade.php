<div class="row mb-2 g-3">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                    <svg class="icon icon-tabler icon-tabler-users text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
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
                        <path d="M11.5 21h-5.5a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v6"/>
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
                    <svg class="icon icon-tabler icon-tabler-gender-male text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M10 14m-5 0a5 5 0 1 0 10 0a5 5 0 1 0 -10 0"/>
                        <path d="M19 5l-5.4 5.4"/>
                        <path d="M19 5h-5"/>
                        <path d="M19 5v5"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-primary mb-1">{{ $data->where('jenis_kelamin', 'L')->count() }}</h4>
                <p class="text-muted mb-0 small">Laki-laki ({{ $data->count() > 0 ? round(($data->where('jenis_kelamin', 'L')->count() / $data->count()) * 100, 1) : 0 }}%)</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                    <svg class="icon icon-tabler icon-tabler-gender-female text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 9m-5 0a5 5 0 1 0 10 0a5 5 0 1 0 -10 0"/>
                        <path d="M12 14v7"/>
                        <path d="M9 18h6"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-danger mb-1">{{ $data->where('jenis_kelamin', 'P')->count() }}</h4>
                <p class="text-muted mb-0 small">Perempuan ({{ $data->count() > 0 ? round(($data->where('jenis_kelamin', 'P')->count() / $data->count()) * 100, 1) : 0 }}%)</p>
            </div>
        </div>
    </div>
</div>
