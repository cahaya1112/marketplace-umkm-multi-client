{{-- Perantara ke layouts.dasbor (butuh $brandSub dan $menu). Menu sama dengan UmkmDashboardController. --}}
@php
    $umkmSaya = auth()->user()?->umkm;
    $brandSub = $umkmSaya?->nama ?? 'Admin UMKM';
    $menu = \App\Support\MenuUmkm::buat($umkmSaya, match (true) {
        request()->routeIs('kelola.toko.*') => 'toko',
        request()->routeIs('kelola.produk.*') => 'produk',
        request()->routeIs('kelola.stok.*') => 'stok',
        request()->routeIs('kelola.pesanan.*') => 'pesanan',
        request()->routeIs('kelola.custom.*') => 'custom',
        request()->routeIs('kelola.laporan-penjualan.*') => 'laporan',
        request()->routeIs('kelola.laporan-settlement.*') => 'settlement',
        request()->routeIs('kelola.retur.*') => 'retur',
        request()->routeIs('profil.*') => 'profil',
        default => '',
    });
@endphp
@extends('layouts.dasbor')