<!-- Welcome Section -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
                <p class="text-muted mb-0">Berikut adalah ringkasan aktivitas sistem GMIT Pelita Ne'e hari ini.</p>
            </div>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">{{ \Carbon\Carbon::now()->format('l, d F Y') }}</li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>
