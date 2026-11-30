<?php

use App\Http\Controllers\Admin\PenggunaAdminUmkmController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;

// Semua route di file ini sudah berada di bawah prefix admin
// dan middleware: auth, role:SUPER_ADMIN (lihat PortalRoutes).
Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

Route::get('/pengguna-admin-umkm', [PenggunaAdminUmkmController::class, 'index'])->name('pengguna.index');
Route::post('/pengguna-admin-umkm', [PenggunaAdminUmkmController::class, 'store'])->name('pengguna.store');
Route::delete('/pengguna-admin-umkm/{pengguna}', [PenggunaAdminUmkmController::class, 'destroy'])->name('pengguna.destroy');