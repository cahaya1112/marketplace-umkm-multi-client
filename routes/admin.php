<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanPenjualanController;
use App\Http\Controllers\Admin\MonitoringProdukController;
use App\Http\Controllers\Admin\PenggunaAdminUmkmController;
use App\Http\Controllers\Admin\UmkmController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\LedgerController;
use App\Http\Controllers\Admin\PencairanController;
use App\Http\Controllers\Admin\SettlementController;
use Illuminate\Support\Facades\Route;

// Semua route di file ini sudah berada di bawah prefix admin
// dan middleware: auth, role:SUPER_ADMIN (lihat PortalRoutes).
Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

// Pengguna Admin UMKM
Route::get('/pengguna-admin-umkm', [PenggunaAdminUmkmController::class, 'index'])->name('pengguna.index');
Route::post('/pengguna-admin-umkm', [PenggunaAdminUmkmController::class, 'store'])->name('pengguna.store');
Route::delete('/pengguna-admin-umkm/{pengguna}', [PenggunaAdminUmkmController::class, 'destroy'])->name('pengguna.destroy');

// UMKM
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm.index');
Route::post('/umkm', [UmkmController::class, 'store'])->name('umkm.store');
Route::patch('/umkm/{umkm}/status', [UmkmController::class, 'ubahStatus'])->name('umkm.status');
Route::delete('/umkm/{umkm}', [UmkmController::class, 'destroy'])->name('umkm.destroy');

// Kategori
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

// Buku Besar (Ledger) Super Admin
Route::get('/ledger', [LedgerController::class, 'index'])
    ->name('ledger.index');

// Monitoring produk & laporan penjualan
Route::get('/monitoring-produk', [MonitoringProdukController::class, 'index'])->name('produk.index');
Route::get('/laporan-penjualan', [LaporanPenjualanController::class, 'index'])->name('laporan.index');
// Laporan settlement platform dan per-UMKM
Route::get('/settlement', [SettlementController::class, 'index'])->name('settlement.index');

// Pengelolaan pengajuan pencairan UMKM
Route::get('/pencairan', [PencairanController::class, 'index'])->name('pencairan.index');
Route::post('/pencairan/{id}/proses', [PencairanController::class, 'proses'])->name('pencairan.proses');
Route::post('/pencairan/{id}/dibayarkan', [PencairanController::class, 'tandaiDibayarkan'])->name('pencairan.dibayarkan');
