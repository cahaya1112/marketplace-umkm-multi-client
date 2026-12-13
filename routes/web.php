<?php

use App\Http\Controllers\Admin\VerifikasiUmkmController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\DashboardRedirectController;
use Illuminate\Support\Facades\Route;

// Rute ini akan dipanggil otomatis setelah user berhasil login
Route::get('dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Pertahankan rute settings bawaan dari starter kit Anda
require __DIR__.'/settings.php';

// Halaman informasi setelah pendaftaran Mitra UMKM.
Route::view(
    '/pendaftaran/menunggu-verifikasi',
    'pages.auth.pendaftaran-menunggu'
)->name('pendaftaran.mitra.menunggu');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Menampilkan profil Super Admin.
    Route::get('/profil', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    // Menyimpan informasi akun.
    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    // Mengganti kata sandi.
    Route::put('/profil/kata-sandi', [ProfilController::class, 'updatePassword'])
        ->name('profil.password');

    // Verifikasi pendaftaran mitra UMKM.
Route::get('/verifikasi-umkm', [
    VerifikasiUmkmController::class,
    'index'
])->name('verifikasi.index');

Route::patch('/verifikasi-umkm/{id}/setujui', [
    VerifikasiUmkmController::class,
    'setujui'
])->whereNumber('id')->name('verifikasi.setujui');

Route::patch('/verifikasi-umkm/{id}/tolak', [
    VerifikasiUmkmController::class,
    'tolak'
])->whereNumber('id')->name('verifikasi.tolak');    
});