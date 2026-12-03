<?php

use App\Modules\Catalog\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Halaman profil untuk semua peran yang sudah login.
Route::middleware(['web', 'auth'])->prefix('profil')->name('profil.')->group(function () {
    Route::get('/', [ProfilController::class, 'edit'])->name('edit');
    Route::put('/', [ProfilController::class, 'update'])->name('update');
    Route::put('password', [ProfilController::class, 'password'])->name('password');
});