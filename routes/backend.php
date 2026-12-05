<?php

use App\Http\Controllers\Backend\AdminUserController;
use App\Http\Controllers\Backend\ApbdesController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\BeritaController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\GaleriController;
use App\Http\Controllers\Backend\HeroSlideController;
use App\Http\Controllers\Backend\KegiatanController;
use App\Http\Controllers\Backend\MonografiController;
use App\Http\Controllers\Backend\NewsletterController;
use App\Http\Controllers\Backend\PejabatController;
use App\Http\Controllers\Backend\PelapakController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SaranController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SuratController;
use Illuminate\Support\Facades\Route;

// ========================
// BACKEND ADMIN ROUTES
// ========================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('hero-slides', HeroSlideController::class)->except(['show']);
        Route::resource('berita', BeritaController::class)->except(['show'])->parameters(['berita' => 'berita']);
        Route::resource('banners', BannerController::class)->except(['show']);
        Route::resource('pejabat', PejabatController::class)->except(['show']);
        Route::resource('kegiatan', KegiatanController::class)->except(['show']);
        Route::resource('galeri', GaleriController::class)->except(['show']);
        Route::resource('pelapak', PelapakController::class)->except(['show']);
        Route::resource('produk', ProductController::class)->except(['show']);
        Route::resource('apbdes', ApbdesController::class)->except(['show']);
        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::get('/profile', [AdminUserController::class, 'profile'])->name('profile');
        Route::put('/profile', [AdminUserController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [AdminUserController::class, 'updatePassword'])->name('profile.password');

        Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');
        Route::patch('/surat/{surat}', [SuratController::class, 'update'])->name('surat.update');
        Route::get('/surat/{surat}/print', [SuratController::class, 'print'])->name('surat.print');
        Route::delete('/surat/{surat}', [SuratController::class, 'destroy'])->name('surat.destroy');

        Route::get('/saran', [SaranController::class, 'index'])->name('saran.index');
        Route::patch('/saran/{saran}/status', [SaranController::class, 'updateStatus'])->name('saran.status');
        Route::delete('/saran/{saran}', [SaranController::class, 'destroy'])->name('saran.destroy');

        Route::get('/newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
        Route::get('/newsletter/export', [NewsletterController::class, 'export'])->name('newsletter.export');
        Route::delete('/newsletter/{newsletter}', [NewsletterController::class, 'destroy'])->name('newsletter.destroy');

        Route::get('/monografi', [MonografiController::class, 'edit'])->name('monografi.edit');
        Route::put('/monografi', [MonografiController::class, 'update'])->name('monografi.update');
    });
});
