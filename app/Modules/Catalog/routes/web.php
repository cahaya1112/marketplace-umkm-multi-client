<?php

use App\Modules\Catalog\Controllers\CatalogController;
use App\Modules\Catalog\Controllers\UmkmPublikController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/katalog', [CatalogController::class, 'index'])
        ->name('katalog.index');

    Route::get('/produk/{id}', [CatalogController::class, 'show'])
        ->whereNumber('id')
        ->name('produk.show');

    // Halaman daftar UMKM
    Route::get('/umkm', [UmkmPublikController::class, 'index'])
        ->name('umkm.publik.index');

    // Halaman detail UMKM
    Route::get('/umkm/{id}', [UmkmPublikController::class, 'show'])
        ->whereNumber('id')
        ->name('umkm.publik.show');

        // Halaman Bantuan Pembeli
Route::view('/bantuan', 'pembeli.bantuan')
    ->name('pembeli.bantuan');
});