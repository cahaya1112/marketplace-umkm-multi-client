
{{-- Perantara ke layouts.dasbor (butuh $brandSub dan $menu). --}}
@php
    $umkmSaya = auth()->user()?->umkm;
    $brandSub = $umkmSaya?->nama ?? 'Admin UMKM';
    $idUmkm   = $umkmSaya?->id_umkm ?? 0;

    $menu = [
        [
            'label' => 'Dashboard',
            'icon' => 'grid',
            'href' => route('umkm.dashboard', ['umkm' => $idUmkm]),
            'active' => request()->routeIs('umkm.dashboard'),
        ],
        [
            'label' => 'UMKM Saya',
            'icon' => 'store',
            'href' => route('kelola.toko.edit'),
            'active' => request()->routeIs('kelola.toko.*'),
        ],
        [
            'label' => 'Produk',
            'icon' => 'box',
            'href' => route('kelola.produk.index'),
            'active' => request()->routeIs('kelola.produk.*'),
        ],
        [
            'label' => 'Stok',
            'icon' => 'layers',
            'href' => route('kelola.stok.index'),
            'active' => request()->routeIs('kelola.stok.*'),
        ],

        // Bagian pesanan: fokus pada status dan riwayat pesanan.
        [
            'label' => 'Pesanan',
            'icon' => 'cart',
            'href' => route('kelola.pesanan.index'),
            'active' => request()->routeIs('kelola.pesanan.*'),
        ],

        // Fitur custom dikelola anggota lain.
        [
            'label' => 'Permintaan Custom',
            'icon' => 'filepen',
            'href' => route('kelola.custom.index'),
            'active' => request()->routeIs('kelola.custom.*'),
        ],

        // Bagian pengiriman.
        [
            'label' => 'Metode Pengiriman',
            'icon' => 'truck',
            'href' => '#',
            'active' => false,
        ],

        // Bagian Anggota 4.
        [
            'label' => 'Retur',
            'icon' => 'undo',
            'href' => '#',
            'active' => false,
        ],
        [
            'label' => 'Pengembalian Dana',
            'icon' => 'dollar',
            'href' => '#',
            'active' => false,
        ],
        [
            'label' => 'Notifikasi',
            'icon' => 'bell',
            'href' => '#',
            'active' => false,
        ],

        [
            'label' => 'Profil',
            'icon' => 'user',
            'href' => route('profil.edit'),
            'active' => request()->routeIs('profil.*'),
        ],
    ];
@endphp

@extends('layouts.dasbor')
