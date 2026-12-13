<?php

use App\Http\Controllers\UmkmDashboardController;
use App\Http\Controllers\Umkm\PengajuanPencairanController;
use Illuminate\Support\Facades\Route;

// Semua route di file ini sudah berada di bawah prefix umkm/{umkm}
// dan middleware: auth, role:ADMIN_UMKM, umkm.access (lihat PortalRoutes).
Route::get('/dashboard', UmkmDashboardController::class)->name('dashboard');
// Pengajuan pencairan dana UMKM
Route::get('/pengajuan-pencairan', [PengajuanPencairanController::class, 'index'])->name('pencairan.index');
Route::post('/pengajuan-pencairan', [PengajuanPencairanController::class, 'store'])->name('pencairan.store');
