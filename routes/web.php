<?php

use App\Http\Controllers\Admin\AccountSecurityController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AnakAsuhController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailOtpController;
use App\Http\Controllers\Admin\KampanyeController;
use App\Http\Controllers\Admin\KelolaDonasiController;
use App\Http\Controllers\Admin\LaporanEksporController;
use App\Http\Controllers\Admin\PengajuanKegiatanController;
use App\Http\Controllers\Admin\PengeluaranOperasionalController;
use App\Http\Controllers\Admin\PenyaluranDanaController;
use App\Http\Controllers\Admin\RealtimeController;
use App\Http\Controllers\Admin\SertifikatController;
use App\Http\Controllers\BeritaKegiatanController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\User\LandingPageController;
use App\Http\Controllers\User\PublicRealtimeController;
use App\Http\Controllers\User\TentangKamiController;
use App\Livewire\User\KampanyeDonasi;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

$adminDomain = config('fortify.domain');
$publicHost = parse_url((string) config('app.url'), PHP_URL_HOST) ?: null;

$registerPublicRoutes = function () use ($adminDomain): void {
    // ─── SEO, GEO & AEO Endpoints (Stateless, Zero Session DB Hit) ───────────────
    Route::withoutMiddleware([
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        ShareErrorsFromSession::class,
        PreventRequestForgery::class,
    ])->group(function () {
        Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
        Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
        Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
        Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('seo.llms-full');
    });

    // ─── Halaman Publik Website Yayasan ──────────────────────────────────────────
    Route::get('/', [LandingPageController::class, 'index'])->name('home');
    Route::get('/kampanye', KampanyeDonasi::class)->name('kampanye.index');
    Route::get('/donasi', KampanyeDonasi::class)->name('donasi.index');
    Route::post('/donasi/{donasi}/bukti-transfer/upload', [ImageUploadController::class, 'donation'])
        ->middleware('throttle:10,1,donasi-bukti-upload')->name('donasi.bukti-transfer.upload');
    Route::get('/tentang-kami', [TentangKamiController::class, 'index'])->name('tentang-kami');
    Route::get('/profile', [TentangKamiController::class, 'index'])->name('profile');
    Route::get('/berita-kegiatan', [BeritaKegiatanController::class, 'index'])->name('berita-kegiatan.index');
    Route::get('/berita-kegiatan/{beritaKegiatan:slug}', [BeritaKegiatanController::class, 'show'])->name('berita-kegiatan.show');
    Route::post('/pengajuan-kegiatan/ajukan', [BeritaKegiatanController::class, 'storePengajuan'])
        ->middleware('throttle:5,1,pengajuan-kegiatan')->name('pengajuan-kegiatan.store');
    Route::get('/laporan-keuangan/pdf', [LandingPageController::class, 'downloadLaporanPdf'])->name('laporan-keuangan.pdf');

    // ─── Endpoint Real-Time Publik (Stateless, Zero Session DB Hit) ────────────────
    Route::prefix('realtime/public')
        ->name('realtime.public.')
        ->middleware('throttle:180,1,realtime-public')
        ->withoutMiddleware([
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            ShareErrorsFromSession::class,
            PreventRequestForgery::class,
        ])
        ->group(function () {
            Route::get('/landing', [PublicRealtimeController::class, 'landing'])->name('landing');
            Route::get('/kampanye', [PublicRealtimeController::class, 'kampanye'])->name('kampanye');
            Route::get('/kalender', [PublicRealtimeController::class, 'kalender'])->name('kalender');
        });

    // Halaman preview design system (hanya lokal)
    if (app()->environment('local')) {
        Route::view('/design-system', 'design-system')->name('design-system');
    }

    if ($adminDomain) {
        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'https';
        Route::get('/login', fn () => redirect()->away("{$scheme}://{$adminDomain}/login"));
        Route::get('/admin', fn () => redirect()->away("{$scheme}://{$adminDomain}/dashboard"));
        Route::get('/admin/{any}', fn (string $any) => redirect()->away("{$scheme}://{$adminDomain}/{$any}"))
            ->where('any', '.*');
    } else {
        // Redirect URL /login umum ke /admin/login (Fortify) dan sediakan alias kompatibilitas
        Route::redirect('/login', '/admin/login');
        Route::redirect('/admin/auth/login', '/admin/login')->name('admin.login');
    }
};

$registerAdminRoutes = function () use ($adminDomain): void {
    if ($adminDomain) {
        // Blokir crawling mesin pencari pada subdomain admin
        Route::get('/robots.txt', fn () => response("User-agent: *\nDisallow: /\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]))->withoutMiddleware([
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            ShareErrorsFromSession::class,
            PreventRequestForgery::class,
        ]);

        // Root subdomain admin langsung diarahkan ke dashboard (guest otomatis ke /login)
        Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('admin.home');
        Route::redirect('/auth/login', '/login')->name('admin.login');
    }

    // ─── Alur Pre-Auth & Keamanan Email OTP ──────────────────────────────────────
    Route::name('admin.')->group(function () {
        // Verifikasi Email OTP saat login dari perangkat baru / tidak dikenal
        Route::get('/email-otp', [EmailOtpController::class, 'show'])->name('email-otp.show');
        Route::post('/email-otp', [EmailOtpController::class, 'verify'])->name('email-otp.verify');
        Route::post('/email-otp/resend', [EmailOtpController::class, 'resend'])->name('email-otp.resend');
    });

    // ─── Endpoint Real-Time Admin (Passive Idle Timeout: tidak mereset 30m idle) ─
    Route::prefix('realtime')->name('admin.realtime.')->middleware([
        'auth',
        'admin',
        'verified',
        'idle.timeout:passive',
        'remember.challenge',
        'throttle:240,1,realtime-admin',
    ])->group(function () {
        Route::get('/pulse', [RealtimeController::class, 'pulse'])->name('pulse');
        Route::get('/dashboard', [RealtimeController::class, 'dashboard'])->name('dashboard');
    });

    // ─── Area Administrasi Terproteksi Penuh ─────────────────────────────────────
    // Seluruh rute dilindungi verifikasi berlapis: auth, role admin, verified email, 30m idle timeout, dan 7-day remember check.
    Route::name('admin.')->middleware([
        'auth',
        'admin',
        'verified',
        'idle.timeout',
        'remember.challenge',
    ])->group(function () {
        Route::post('/realtime/notifications/read', [RealtimeController::class, 'markNotificationsRead'])->name('realtime.notifications.read');
        Route::post('/image-uploads', [ImageUploadController::class, 'admin'])->middleware('throttle:30,1,admin-image-upload')->name('image-uploads.store');
        Route::get('/donasi/{donasi}/bukti-transfer', [ImageUploadController::class, 'receipt'])->name('donasi.bukti-transfer.show');

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/donasi/{donasi}/verifikasi', [DashboardController::class, 'verifikasi'])->name('donasi.verifikasi');
        Route::post('/donasi/{donasi}/tolak', [DashboardController::class, 'tolak'])->name('donasi.tolak');
        Route::get('/dashboard/export/excel', [DashboardController::class, 'exportExcel'])->name('dashboard.export.excel');
        Route::get('/dashboard/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');

        // Data Anak Asuh
        Route::get('/anak-asuh/export/excel', [AnakAsuhController::class, 'exportExcel'])->name('anak-asuh.export.excel');
        Route::get('/anak-asuh/export/pdf', [AnakAsuhController::class, 'exportPdf'])->name('anak-asuh.export.pdf');
        Route::resource('/anak-asuh', AnakAsuhController::class)->except(['create', 'show', 'edit']);

        // Kelola Donasi
        Route::get('/kelola-donasi', [KelolaDonasiController::class, 'index'])->name('kelola-donasi.index');
        Route::post('/kelola-donasi', [KelolaDonasiController::class, 'store'])->name('kelola-donasi.store');
        Route::put('/kelola-donasi/{donasi}', [KelolaDonasiController::class, 'update'])->name('kelola-donasi.update');
        Route::post('/kelola-donasi/{donasi}/verifikasi', [KelolaDonasiController::class, 'verifikasi'])->name('kelola-donasi.verifikasi');
        Route::post('/kelola-donasi/{donasi}/tolak', [KelolaDonasiController::class, 'tolak'])->name('kelola-donasi.tolak');
        Route::delete('/kelola-donasi/{donasi}', [KelolaDonasiController::class, 'destroy'])->name('kelola-donasi.destroy');
        Route::get('/kelola-donasi/export', [KelolaDonasiController::class, 'export'])->name('kelola-donasi.export');
        Route::get('/kelola-donasi/export-keuangan/pdf', [KelolaDonasiController::class, 'exportKeuanganPdf'])->name('kelola-donasi.export-keuangan.pdf');
        Route::get('/kelola-donasi/export-keuangan/excel', [KelolaDonasiController::class, 'exportKeuanganExcel'])->name('kelola-donasi.export-keuangan.excel');

        // Penyaluran Dana (CRUD)
        Route::post('/penyaluran-dana', [PenyaluranDanaController::class, 'store'])->name('penyaluran-dana.store');
        Route::put('/penyaluran-dana/{penyaluranDana}', [PenyaluranDanaController::class, 'update'])->name('penyaluran-dana.update');
        Route::delete('/penyaluran-dana/{penyaluranDana}', [PenyaluranDanaController::class, 'destroy'])->name('penyaluran-dana.destroy');

        // Pengeluaran Operasional (CRUD)
        Route::post('/pengeluaran-operasional', [PengeluaranOperasionalController::class, 'store'])->name('pengeluaran-operasional.store');
        Route::put('/pengeluaran-operasional/{pengeluaranOperasional}', [PengeluaranOperasionalController::class, 'update'])->name('pengeluaran-operasional.update');
        Route::delete('/pengeluaran-operasional/{pengeluaranOperasional}', [PengeluaranOperasionalController::class, 'destroy'])->name('pengeluaran-operasional.destroy');

        // Kelola Kampanye
        Route::resource('/kelola-kampanye', KampanyeController::class)->except(['show'])->parameters([
            'kelola-kampanye' => 'kampanye',
        ]);

        // CMS Berita
        Route::get('/cms-berita', [BeritaController::class, 'index'])->name('berita.index');
        Route::get('/cms-berita/create', [BeritaController::class, 'create'])->name('berita.create');
        Route::post('/cms-berita', [BeritaController::class, 'store'])->name('berita.store');
        Route::get('/cms-berita/{berita}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
        Route::put('/cms-berita/{berita}', [BeritaController::class, 'update'])->name('berita.update');
        Route::delete('/cms-berita/{berita}', [BeritaController::class, 'destroy'])->name('berita.destroy');

        // Sertifikat & Legalitas Lembaga
        Route::resource('/sertifikat', SertifikatController::class)->except(['create', 'show', 'edit']);

        // Pengajuan Kegiatan
        Route::get('/pengajuan-kegiatan', [PengajuanKegiatanController::class, 'index'])->name('pengajuan-kegiatan.index');
        Route::post('/pengajuan-kegiatan/{pengajuan}/setujui', [PengajuanKegiatanController::class, 'setujui'])->name('pengajuan-kegiatan.setujui');
        Route::post('/pengajuan-kegiatan/{pengajuan}/tolak', [PengajuanKegiatanController::class, 'tolak'])->name('pengajuan-kegiatan.tolak');
        Route::put('/pengajuan-kegiatan/{pengajuan}', [PengajuanKegiatanController::class, 'update'])->name('pengajuan-kegiatan.update');
        Route::delete('/pengajuan-kegiatan/{pengajuan}', [PengajuanKegiatanController::class, 'destroy'])->name('pengajuan-kegiatan.destroy');

        // Laporan & Ekspor
        Route::get('/laporan-ekspor', [LaporanEksporController::class, 'index'])->name('laporan-ekspor.index');
        Route::get('/laporan-ekspor/export/excel', [LaporanEksporController::class, 'exportExcel'])->name('laporan-ekspor.export.excel');
        Route::get('/laporan-ekspor/export/pdf', [LaporanEksporController::class, 'exportPdf'])->name('laporan-ekspor.export.pdf');

        // Manajemen Administrator (Server-side provisioning)
        Route::get('/kelola-admin', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/kelola-admin', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/kelola-admin/{admin}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/kelola-admin/{admin}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/kelola-admin/{admin}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::post('/kelola-admin/{admin}/resend-invitation', [AdminUserController::class, 'resendInvitation'])->middleware('throttle:1,1,admin-resend-invitation')->name('users.resend-invitation');

        // Keamanan Akun, Manajemen Sesi, dan Perangkat Terpercaya
        Route::get('/keamanan-akun', [AccountSecurityController::class, 'index'])->name('security.index');
        Route::post('/keamanan-akun/revoke-session', [AccountSecurityController::class, 'revokeSession'])->name('security.revoke-session');
        Route::post('/keamanan-akun/logout-all-others', [AccountSecurityController::class, 'logoutOtherSessions'])->name('security.logout-all-others');
        Route::delete('/keamanan-akun/trusted-devices/{device}', [AccountSecurityController::class, 'revokeDevice'])->name('security.revoke-device');
    });
};

if ($adminDomain) {
    Route::domain($adminDomain)->group($registerAdminRoutes);

    if ($publicHost && $publicHost !== $adminDomain) {
        Route::domain($publicHost)->group($registerPublicRoutes);
    } else {
        $registerPublicRoutes();
    }
} else {
    $registerPublicRoutes();
    Route::prefix('admin')->group($registerAdminRoutes);
}
