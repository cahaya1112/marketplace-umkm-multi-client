<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class MenuSuperAdmin
{
    /**
     * Menu sidebar Super Admin. $aktif: 'dashboard' atau 'pengguna'.
     * Menu yang halamannya belum dibuat masih berisi '#'.
     */
    public static function buat(string $aktif): array
    {
        // Badge Notifikasi = jumlah UMKM nonaktif.
        $nonaktif = DB::table('umkm')->where('status', 'NONAKTIF')->count();

        return [
            ['label' => 'Dashboard', 'icon' => 'grid', 'href' => route('admin.dashboard'), 'active' => $aktif === 'dashboard'],
            ['label' => 'Pengguna Admin UMKM', 'icon' => 'users', 'href' => route('admin.pengguna.index'), 'active' => $aktif === 'pengguna'],
            ['label' => 'UMKM', 'icon' => 'store', 'href' => '#'],
            ['label' => 'Kategori', 'icon' => 'tag', 'href' => '#'],
            ['label' => 'Monitoring Produk', 'icon' => 'box', 'href' => '#'],
            ['label' => 'Laporan Penjualan', 'icon' => 'chart', 'href' => '#'],
            ['label' => 'Notifikasi', 'icon' => 'bell', 'href' => '#', 'badge' => $nonaktif ?: null],
            ['label' => 'Profil', 'icon' => 'user', 'href' => '#'],
        ];
    }
}