<?php

use App\Http\Controllers\Frontend\PortalController;
use Illuminate\Support\Facades\Route;

// ========================
// FRONTEND PORTAL ROUTES
// ========================
Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/info/{slug}', [PortalController::class, 'bannerShow'])->name('banner.show');

Route::get('/berita', [PortalController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PortalController::class, 'beritaShow'])->name('berita.show');

Route::get('/monografi/{sub?}', [PortalController::class, 'monografi'])->name('monografi.index');

Route::get('/tentang/pejabat/{slug}', [PortalController::class, 'pejabatShow'])->name('pejabat.show');
Route::get('/tentang/galeri/{slug}', [PortalController::class, 'galeriShow'])->name('galeri.show');
Route::get('/tentang/{sub?}', [PortalController::class, 'tentang'])->name('tentang.index');

Route::get('/lapak', [PortalController::class, 'lapakIndex'])->name('lapak.index');
Route::get('/lapak/produk/{slug}', [PortalController::class, 'lapakShow'])->name('lapak.show');
Route::get('/lapak/pelapak/{slug}', [PortalController::class, 'pelapakShow'])->name('pelapak.show');

Route::post('/saran', [PortalController::class, 'storeSaran'])->name('saran.store');
Route::post('/newsletter', [PortalController::class, 'storeNewsletter'])->name('newsletter.store');
