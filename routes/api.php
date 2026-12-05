<?php

use App\Http\Controllers\Backend\Api\PortalApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/settings', [PortalApiController::class, 'settings']);
    Route::get('/hero-slides', [PortalApiController::class, 'heroSlides']);
    Route::get('/banners', [PortalApiController::class, 'banners']);
    Route::get('/berita', [PortalApiController::class, 'beritas']);
    Route::get('/berita/{slug}', [PortalApiController::class, 'beritaShow']);
    Route::get('/monografi', [PortalApiController::class, 'monografi']);
    Route::get('/apbdes', [PortalApiController::class, 'apbdes']);
    Route::get('/pejabat', [PortalApiController::class, 'pejabats']);
    Route::get('/kegiatan', [PortalApiController::class, 'kegiatans']);
    Route::get('/galeri', [PortalApiController::class, 'galeris']);
    Route::get('/pelapak', [PortalApiController::class, 'pelapaks']);
    Route::get('/produk', [PortalApiController::class, 'products']);
    Route::get('/saran', [PortalApiController::class, 'sarans']);
    Route::post('/saran', [PortalApiController::class, 'storeSaran'])->middleware('throttle:10,1');
    Route::post('/newsletter', [PortalApiController::class, 'storeNewsletter'])->middleware('throttle:10,1');
});
