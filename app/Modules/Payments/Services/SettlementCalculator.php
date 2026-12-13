<?php

namespace App\Modules\Payments\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Menghitung pratinjau alokasi settlement per sub-pesanan UMKM.
 *
 * Class ini BELUM menyimpan settlement atau menulis ledger.
 * Pencatatan ledger tetap dilakukan melalui integrasi milik Anggota 1.
 */
class SettlementCalculator
{
    /** Komisi marketplace yang disepakati kelompok: 5%. */
    public const KOMISI_MARKETPLACE_BASIS_POINTS = 500;

    /**
     * Menghitung subtotal barang, komisi marketplace, dan hak UMKM.
     *
     * $commissionBasisPoints menggunakan basis point:
     * 500 = 5%, 1000 = 10%, 10000 = 100%.
     */
    public function hitungUntukSubPesanan(
        int $idSubPesanan,
        int $commissionBasisPoints = self::KOMISI_MARKETPLACE_BASIS_POINTS
    ): array {
        if ($commissionBasisPoints < 0 || $commissionBasisPoints > 10000) {
            throw new RuntimeException('Nilai komisi harus berada pada rentang 0 sampai 10000 basis point.');
        }

        $subPesanan = DB::table('sub_pesanan as sp')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'sp.id_pesanan')
            ->join('pembayaran as pb', 'pb.id_pesanan', '=', 'p.id_pesanan')
            ->where('sp.id_sub_pesanan', $idSubPesanan)
            ->where('pb.status_pembayaran', 'PAID')
            ->where('pb.metode_pembayaran', 'MIDTRANS')
            ->where('sp.status_sub_pesanan', '<>', 'DIBATALKAN')
            ->select([
                'sp.id_sub_pesanan',
                'sp.id_umkm',
                'sp.id_pesanan',
                'sp.biaya_pengiriman',
                'p.kode_pesanan',
                'pb.id_pembayaran',
                'pb.waktu_bayar',
            ])
            ->first();

        if (!$subPesanan) {
            throw new RuntimeException('Sub-pesanan tidak ditemukan, dibatalkan, atau pembayarannya belum berhasil.');
        }

        $subtotalBarang = (int) DB::table('detail_pesanan')
            ->where('id_sub_pesanan', $idSubPesanan)
            ->selectRaw('COALESCE(SUM(COALESCE(harga_custom, harga_retail) * jumlah), 0) as subtotal')
            ->value('subtotal');

        // Pembulatan ke Rupiah terdekat. Biaya gateway tidak mengurangi hak UMKM.
        $komisi = intdiv(($subtotalBarang * $commissionBasisPoints) + 5000, 10000);
        $hakUmkm = $subtotalBarang - $komisi;
        $biayaPengiriman = (int) ($subPesanan->biaya_pengiriman ?? 0);
        $totalHakUmkm = $hakUmkm + $biayaPengiriman;

        return [
            'id_pembayaran' => (int) $subPesanan->id_pembayaran,
            'id_pesanan' => (int) $subPesanan->id_pesanan,
            'kode_pesanan' => $subPesanan->kode_pesanan,
            'id_sub_pesanan' => (int) $subPesanan->id_sub_pesanan,
            'id_umkm' => (int) $subPesanan->id_umkm,
            'waktu_bayar' => $subPesanan->waktu_bayar,
            'subtotal_barang' => $subtotalBarang,
            'komisi_basis_points' => $commissionBasisPoints,
            'komisi_marketplace' => $komisi,
            'hak_umkm' => $hakUmkm,
            'biaya_pengiriman' => $biayaPengiriman,
            'total_hak_umkm' => $totalHakUmkm,
            'total_dana_dibayar' => $subtotalBarang + $biayaPengiriman,
            'biaya_gateway_dibebankan_ke_umkm' => 0,
            'status' => 'PRATINJAU_BELUM_DICATAT',
        ];
    }
}
