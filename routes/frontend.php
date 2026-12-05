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

Route::get('/monografi/unduh-csv', [PortalController::class, 'monografiExport'])->name('monografi.export');
Route::get('/monografi/{sub?}', [PortalController::class, 'monografi'])->name('monografi.index');

Route::get('/apbdes', [PortalController::class, 'apbdes'])->name('apbdes.index');

Route::get('/layanan-surat', [PortalController::class, 'suratIndex'])->name('surat.index');
Route::post('/layanan-surat', [PortalController::class, 'storeSurat'])->middleware('throttle:10,1')->name('surat.store');

Route::get('/tentang/pejabat/{slug}', [PortalController::class, 'pejabatShow'])->name('pejabat.show');
Route::get('/tentang/galeri/{slug}', [PortalController::class, 'galeriShow'])->name('galeri.show');
Route::get('/tentang/{sub?}', [PortalController::class, 'tentang'])->name('tentang.index');

Route::get('/lapak', [PortalController::class, 'lapakIndex'])->name('lapak.index');
Route::get('/lapak/produk/{slug}', [PortalController::class, 'lapakShow'])->name('lapak.show');
Route::get('/lapak/pelapak/{slug}', [PortalController::class, 'pelapakShow'])->name('pelapak.show');

Route::post('/saran', [PortalController::class, 'storeSaran'])->middleware('throttle:10,1')->name('saran.store');
Route::post('/newsletter', [PortalController::class, 'storeNewsletter'])->middleware('throttle:10,1')->name('newsletter.store');

Route::get('/sitemap.xml', [PortalController::class, 'sitemap'])->name('sitemap');
