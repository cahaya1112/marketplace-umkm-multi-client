<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class MenuSuperAdmin
{
    /**
     * Menu sidebar Super Admin.
     * $aktif: 'dashboard', 'pengguna', 'umkm', 'kategori', 'produk', atau 'laporan'.
     * Menu yang halamannya belum dibuat masih berisi '#'.
     */
    public static function buat(string $aktif): array
    {
        // Badge Notifikasi = jumlah UMKM nonaktif.
        $nonaktif = DB::table('umkm')->where('status', 'NONAKTIF')->count();

        return [
            ['label' => 'Dashboard', 'icon' => 'grid', 'href' => route('admin.dashboard'), 'active' => $aktif === 'dashboard'],
            ['label' => 'Pengguna Admin UMKM', 'icon' => 'users', 'href' => route('admin.pengguna.index'), 'active' => $aktif === 'pengguna'],
            ['label' => 'UMKM', 'icon' => 'store', 'href' => route('admin.umkm.index'), 'active' => $aktif === 'umkm'],
            ['label' => 'Kategori', 'icon' => 'tag', 'href' => route('admin.kategori.index'), 'active' => $aktif === 'kategori'],
            ['label' => 'Monitoring Produk', 'icon' => 'box', 'href' => route('admin.produk.index'), 'active' => $aktif === 'produk'],
            ['label' => 'Laporan Penjualan', 'icon' => 'chart', 'href' => route('admin.laporan.index'), 'active' => $aktif === 'laporan'],
            ['label' => 'Notifikasi', 'icon' => 'bell', 'href' => '#', 'badge' => $nonaktif ?: null],
            ['label' => 'Profil', 'icon' => 'user', 'href' => route('profil.edit'), 'active' => $aktif === 'profil'],
        ];
    }
}