<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilGerejaController;
use App\Http\Controllers\KategoriIbadahController;
use App\Http\Controllers\JadwalIbadahController;
use App\Http\Controllers\PembaptisanKudusController;
use App\Http\Controllers\WebSettingController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PeneguhanSidiController;
use App\Http\Controllers\PernikahanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\EmailTestController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/', [ProfilGerejaController::class, 'publik'])->name('publik.home');
Route::prefix('ibadah')->group(function () {
    Route::get('/', [KategoriIbadahController::class, 'ibadah'])->name('publik.ibadah.index');
    Route::get('/{slug}', [KategoriIbadahController::class, 'showPublic'])->name('publik.ibadah.show');
});
Route::prefix('informasi')->group(function () {
    Route::get('/baptisan-kudus', [PembaptisanKudusController::class, 'publikIndex'])->name('publik.informasi.baptisan-kudus');
    Route::get('/sidi', [PeneguhanSidiController::class, 'publikIndex'])->name('publik.informasi.peneguhan-sidi');
    Route::get('/pernikahan', [PernikahanController::class, 'publikIndex'])->name('publik.informasi.pernikahan');
});
Route::prefix('administrasi')->group(function () {
    Route::get('/kolekta-natsar', [KeuanganController::class, 'kolektaNatsar'])->name('publik.administrasi.kolekta-natsar');
    Route::get('/rayon', [KeuanganController::class, 'rayon'])->name('publik.administrasi.rayon');
    Route::get('/syukuran', [KeuanganController::class, 'syukuran'])->name('publik.administrasi.syukuran');
    Route::get('/lelang', [KeuanganController::class, 'lelang'])->name('publik.administrasi.lelang');
});
Route::prefix('pendaftaran')->middleware(['verified.email'])->group(function () {
    Route::get('/baptisan-kudus', [PembaptisanKudusController::class, 'publikPendaftaran'])->name('publik.pendaftaran.baptisan-kudus');
    Route::post('/baptisan-kudus', [PembaptisanKudusController::class, 'publikPendaftaranStore'])->name('publik.pendaftaran.baptisan-kudus.store')->middleware(['auth', 'verified', 'role:jemaat|admin']);
    Route::get('/my-baptisan', [PembaptisanKudusController::class, 'myBaptisan'])->name('publik.my-baptisan')->middleware(['auth', 'verified', 'role:jemaat|admin']);
    Route::get('/sidi', [PeneguhanSidiController::class, 'publikPendaftaran'])->name('publik.pendaftaran.sidi');
    Route::post('/sidi', [PeneguhanSidiController::class, 'publikPendaftaranStore'])->name('publik.pendaftaran.sidi.store')->middleware(['auth', 'verified', 'role:jemaat|admin']);
    Route::get('/my-sidi', [PeneguhanSidiController::class, 'mySidi'])->name('publik.my-sidi')->middleware(['auth', 'verified', 'role:jemaat|admin']);
    Route::get('/pernikahan', [PernikahanController::class, 'publikPendaftaran'])->name('publik.pendaftaran.pernikahan');
    Route::post('/pernikahan', [PernikahanController::class, 'publikPendaftaranStore'])->name('publik.pendaftaran.pernikahan.store')->middleware(['auth', 'verified', 'role:jemaat|admin']);
    Route::get('/my-pernikahan', [PernikahanController::class, 'myPernikahan'])->name('publik.my-pernikahan')->middleware(['auth', 'verified', 'role:jemaat|admin']);
    Route::delete('/my-pernikahan/{id}', [PernikahanController::class, 'cancelMyPernikahan'])->name('publik.my-pernikahan.cancel')->middleware(['auth', 'verified', 'role:jemaat|admin']);
});

// My Account Routes - accessible by all authenticated users
Route::prefix('my-account')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [MyAccountController::class, 'index'])->name('my-account.index');
    Route::put('/profile', [MyAccountController::class, 'updateProfile'])->name('my-account.update-profile');
    Route::put('/password', [MyAccountController::class, 'updatePassword'])->name('my-account.update-password');
    Route::post('/email/request-change', [MyAccountController::class, 'requestEmailChange'])->name('my-account.request-email-change');
    Route::get('/email/verify-change', [MyAccountController::class, 'showVerifyEmailChange'])->name('my-account.verify-email-change');
    Route::post('/email/verify-change', [MyAccountController::class, 'verifyEmailChange'])->name('my-account.verify-email-change.post');
    Route::post('/email/resend-otp', [MyAccountController::class, 'resendEmailChangeOTP'])->name('my-account.resend-email-change-otp');
    Route::post('/email/cancel-change', [MyAccountController::class, 'cancelEmailChange'])->name('my-account.cancel-email-change');
});

// Notification Routes - accessible by all authenticated users
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/recent', [NotificationController::class, 'getRecent'])->name('notifications.recent');
});

// Notification Routes - accessible by all authenticated users
Route::prefix('notifications')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/data', [NotificationController::class, 'data'])->name('notifications.data');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/{id}/unread', [NotificationController::class, 'markAsUnread'])->name('notifications.unread');
    Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::get('/recent', [NotificationController::class, 'getRecent'])->name('notifications.recent');
});

Route::prefix('dashboard')->middleware(['auth', 'verified', 'role:admin', 'verified.email'])->group(function () {
    //route dashboard return view dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats/monthly', [DashboardController::class, 'getMonthlyStats'])->name('dashboard.stats.monthly');
    Route::get('/stats/financial', [DashboardController::class, 'getFinancialBreakdown'])->name('dashboard.stats.financial');
    Route::get('web-settings', [WebSettingController::class, 'edit'])->name('dashboard.web-settings.index');
    Route::post('web-settings', [WebSettingController::class, 'update'])->name('dashboard.web-settings.update');
    Route::get('profil-gereja', [ProfilGerejaController::class, 'dashboard'])->name('dashboard.profil-gereja.index');
    Route::post('profil-gereja', [ProfilGerejaController::class, 'update'])->name('dashboard.profil-gereja.update');
    Route::resource('kategori-ibadah', KategoriIbadahController::class)->names([
        'index' => 'dashboard.kategori-ibadah.index',
        'create' => 'dashboard.kategori-ibadah.create',
        'store' => 'dashboard.kategori-ibadah.store',
        'show' => 'dashboard.kategori-ibadah.show',
        'edit' => 'dashboard.kategori-ibadah.edit',
        'update' => 'dashboard.kategori-ibadah.update',
        'destroy' => 'dashboard.kategori-ibadah.destroy',
    ]);
    Route::resource('jadwal-ibadah', JadwalIbadahController::class)->names([
        'index' => 'dashboard.jadwal-ibadah.index',
        'create' => 'dashboard.jadwal-ibadah.create',
        'store' => 'dashboard.jadwal-ibadah.store',
        'show' => 'dashboard.jadwal-ibadah.show',
        'edit' => 'dashboard.jadwal-ibadah.edit',
        'update' => 'dashboard.jadwal-ibadah.update',
        'destroy' => 'dashboard.jadwal-ibadah.destroy',
    ]);
    Route::resource('/pendaftaran/baptisan-kudus', PembaptisanKudusController::class)->names([
        'index' => 'dashboard.baptisan-kudus.index',
        'create' => 'dashboard.baptisan-kudus.create',
        'store' => 'dashboard.baptisan-kudus.store',
        'show' => 'dashboard.baptisan-kudus.show',
        'edit' => 'dashboard.baptisan-kudus.edit',
        'update' => 'dashboard.baptisan-kudus.update',
        'destroy' => 'dashboard.baptisan-kudus.destroy',
    ]);
    Route::post('/pendaftaran/baptisan-kudus/{id}/update-status', [PembaptisanKudusController::class, 'updateStatus'])->name('dashboard.baptisan-kudus.update-status');

    // Baptisan approval routes
    Route::post('/pendaftaran/baptisan-kudus/{id}/approve', [PembaptisanKudusController::class, 'approve'])->name('dashboard.baptisan-kudus.approve');
    Route::post('/pendaftaran/baptisan-kudus/{id}/reject', [PembaptisanKudusController::class, 'reject'])->name('dashboard.baptisan-kudus.reject');
        Route::post('/pendaftaran/baptisan-kudus/{id}/update-schedule', [PembaptisanKudusController::class, 'updateSchedule'])->name('dashboard.baptisan-kudus.update-schedule');

    // Email Test Routes (untuk testing notification email)
    Route::prefix('email-test')->group(function () {
        Route::get('/', [EmailTestController::class, 'index'])->name('email-test.index');
        Route::post('/send', [EmailTestController::class, 'sendTestEmail'])->name('email-test.send');
        Route::post('/bulk', [EmailTestController::class, 'bulkTest'])->name('email-test.bulk');
        Route::get('/preview', [EmailTestController::class, 'preview'])->name('email-test.preview');
    });

    Route::post('/pendaftaran/baptisan-kudus/{id}/mark-completed', [PembaptisanKudusController::class, 'markAsCompleted'])->name('dashboard.baptisan-kudus.mark-completed');

    Route::prefix('keuangan')->group(function () {
        Route::get('/', [KeuanganController::class, 'index'])->name('dashboard.keuangan.index');
        Route::get('/laporan', [KeuanganController::class, 'laporan'])->name('dashboard.keuangan.laporan');
        Route::get('/show/{jenis}/{id}', [KeuanganController::class, 'show'])->name('dashboard.keuangan.show');
        Route::get('/edit/{jenis}/{id}', [KeuanganController::class, 'edit'])->name('dashboard.keuangan.edit');
        Route::delete('/destroy/{id}', [KeuanganController::class, 'destroy'])->name('dashboard.keuangan.destroy');
        Route::get('/create/{jenis}', [KeuanganController::class, 'create'])->name('dashboard.keuangan.create');
        Route::post('/store/{jenis}', [KeuanganController::class, 'store'])->name('dashboard.keuangan.store');
        Route::put('/update/{jenis}/{id}', [KeuanganController::class, 'update'])->name('dashboard.keuangan.update');
    });

    Route::resource('/pendaftaran/sidi', PeneguhanSidiController::class)->names([
        'index'   => 'dashboard.peneguhan-sidi.index',
        'create'  => 'dashboard.peneguhan-sidi.create',
        'store'   => 'dashboard.peneguhan-sidi.store',
        'show'    => 'dashboard.peneguhan-sidi.show',
        'edit'    => 'dashboard.peneguhan-sidi.edit',
        'update'  => 'dashboard.peneguhan-sidi.update',
        'destroy' => 'dashboard.peneguhan-sidi.destroy',
    ]);

    // Peneguhan Sidi status management
    Route::post('/pendaftaran/sidi/{id}/update-status', [PeneguhanSidiController::class, 'updateStatus'])->name('dashboard.peneguhan-sidi.update-status');
    Route::resource('/pendaftaran/pernikahan', PernikahanController::class)->names([
        'index'   => 'dashboard.pernikahan.index',
        'create'  => 'dashboard.pernikahan.create',
        'store'   => 'dashboard.pernikahan.store',
        'show'    => 'dashboard.pernikahan.show',
        'edit'    => 'dashboard.pernikahan.edit',
        'update'  => 'dashboard.pernikahan.update',
        'destroy' => 'dashboard.pernikahan.destroy',
    ]);

    // Pernikahan status management
    Route::post('/pendaftaran/pernikahan/{id}/update-status', [PernikahanController::class, 'updateStatus'])->name('dashboard.pernikahan.update-status');
    Route::post('/pendaftaran/pernikahan/{id}/approve', [PernikahanController::class, 'approve'])->name('dashboard.pernikahan.approve');
    Route::post('/pendaftaran/pernikahan/{id}/reject', [PernikahanController::class, 'reject'])->name('dashboard.pernikahan.reject');
    Route::post('/pendaftaran/pernikahan/{id}/update-schedule', [PernikahanController::class, 'updateSchedule'])->name('dashboard.pernikahan.update-schedule');
    Route::post('/pendaftaran/pernikahan/{id}/mark-completed', [PernikahanController::class, 'markAsCompleted'])->name('dashboard.pernikahan.mark-completed');

    Route::resource('pengguna', PenggunaController::class)->names([
        'index'   => 'dashboard.pengguna.index',
        'create'  => 'dashboard.pengguna.create',
        'store'   => 'dashboard.pengguna.store',
        'show'    => 'dashboard.pengguna.show',
        'edit'    => 'dashboard.pengguna.edit',
        'update'  => 'dashboard.pengguna.update',
        'destroy' => 'dashboard.pengguna.destroy',
    ]);
});

// Email preview routes (only for development)
if (app()->environment('local')) {
    Route::get('/email-preview', function () {
        return view('emails.preview');
    })->name('email.preview');

    Route::get('/email-preview/baptisan/{type?}', function ($type = 'pendaftaran') {
        // Sample baptisan data untuk preview
        $baptisan = new \App\Models\PembaptisanKudus([
            'nama_lengkap' => 'John Doe',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'nama_orang_tua' => 'Mr. & Mrs. Doe',
            'nama_saksi' => 'Jane Smith',
            'no_hp' => '081234567890',
            'tanggal_baptisan' => now()->addDays(7),
            'catatan_admin' => 'Silakan hadir tepat waktu.',
            'created_at' => now()
        ]);

        return view('emails.baptisan.notification', compact('baptisan', 'type'));
    })->name('email.preview.baptisan');
}

//route auth
require __DIR__.'/auth.php';
