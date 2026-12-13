<?php

namespace App\Support;

use App\Modules\Umkm\Umkm;

final class MenuUmkm
{
    public static function buat(Umkm $umkm, string $aktif, int $notifikasi = 0): array
    {
        $id = $umkm->id_umkm;
        return [
            ['label' => 'Dashboard', 'icon' => 'grid', 'href' => route('umkm.dashboard', ['umkm' => $id]), 'active' => $aktif === 'dashboard'],
            ['label' => 'UMKM Saya', 'icon' => 'store', 'href' => route('kelola.toko.edit'), 'active' => $aktif === 'toko'],
            ['label' => 'Produk', 'icon' => 'box', 'href' => route('kelola.produk.index'), 'active' => $aktif === 'produk'],
            ['label' => 'Stok', 'icon' => 'layers', 'href' => route('kelola.stok.index'), 'active' => $aktif === 'stok'],
            ['label' => 'Pesanan', 'icon' => 'cart', 'href' => route('kelola.pesanan.index'), 'active' => $aktif === 'pesanan'],
            ['label' => 'Permintaan Custom', 'icon' => 'filepen', 'href' => route('kelola.custom.index'), 'active' => $aktif === 'custom'],
            ['label' => 'Laporan Penjualan', 'icon' => 'chart', 'href' => route('kelola.laporan-penjualan.index'), 'active' => $aktif === 'laporan'],
            ['label' => 'Laporan Settlement', 'icon' => 'wallet', 'href' => route('kelola.laporan-settlement.index'), 'active' => $aktif === 'settlement'],
            ['label' => 'Pengajuan Pencairan', 'icon' => 'banknote', 'href' => route('umkm.pencairan.index', ['umkm' => $id]), 'active' => $aktif === 'pencairan'],
            ['label' => 'Return & Refund', 'icon' => 'undo', 'href' => route('kelola.retur.index'), 'active' => $aktif === 'retur'],
            ['label' => 'Profil', 'icon' => 'user', 'href' => route('profil.edit'), 'active' => $aktif === 'profil'],
        ];
    }
}
