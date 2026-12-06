<?php

use App\Modules\Catalog\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Pengaturan akun untuk semua peran yang sudah login.
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('pengaturan', [ProfilController::class, 'pengaturan'])->name('pengaturan.index');

    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/', [ProfilController::class, 'edit'])->name('edit');
        Route::put('/', [ProfilController::class, 'update'])->name('update');
        Route::delete('foto', [ProfilController::class, 'hapusFoto'])->name('foto.hapus');
        Route::get('keamanan', [ProfilController::class, 'keamanan'])->name('keamanan');
        Route::put('keamanan', [ProfilController::class, 'password'])->name('password');
    });
});