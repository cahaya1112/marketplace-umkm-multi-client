<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class MenuSuperAdmin
{
    public static function buat(string $aktif): array
    {
        $menunggu = DB::table('umkm')
            ->where('status', 'MENUNGGU_VERIFIKASI')
            ->count();

        return [
            [
                'label' => 'Dashboard',
                'icon' => 'grid',
                'href' => route('admin.dashboard'),
                'active' => $aktif === 'dashboard',
            ],
            [
                'label' => 'Pengguna Admin UMKM',
                'icon' => 'users',
                'href' => route('admin.pengguna.index'),
                'active' => $aktif === 'pengguna',
            ],
            [
                'label' => 'UMKM',
                'icon' => 'store',
                'href' => route('admin.umkm.index'),
                'active' => $aktif === 'umkm',
            ],
            [
                'label' => 'Kategori',
                'icon' => 'tag',
                'href' => route('admin.kategori.index'),
                'active' => $aktif === 'kategori',
            ],
            [
                'label' => 'Monitoring Produk',
                'icon' => 'box',
                'href' => route('admin.produk.index'),
                'active' => $aktif === 'produk',
            ],
            [
                'label' => 'Laporan Penjualan',
                'icon' => 'chart',
                'href' => route('admin.laporan.index'),
                'active' => $aktif === 'laporan',
            ],
            [
                'label' => 'Laporan Settlement',
                'icon' => 'wallet',
                'href' => route('admin.settlement.index'),
                'active' => $aktif === 'settlement',
            ],
            [
                'label' => 'Pengajuan Pencairan',
                'icon' => 'wallet',
                'href' => route('admin.pencairan.index'),
                'active' => $aktif === 'pencairan',
            ],
            [
                'label' => 'Buku Besar (Ledger)',
                'icon' => 'book-open',
                'href' => route('admin.ledger.index'),
                'active' => $aktif === 'ledger',
            ],
            [
                'label' => 'Verifikasi UMKM',
                'icon' => 'clipboard-check',
                'href' => route('admin.verifikasi.index'),
                'active' => $aktif === 'verifikasi',
                'badge' => $menunggu ?: null,
            ],
            [
                'label' => 'Profil',
                'icon' => 'user',
                'href' => route('admin.profil.edit'),
                'active' => $aktif === 'profil',
            ],
        ];
    }
}
