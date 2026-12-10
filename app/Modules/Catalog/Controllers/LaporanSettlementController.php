<?php

namespace App\Modules\Catalog\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanSettlementController extends KelolaController
{
    private const KOMISI_BASIS_POINTS = 500; // 5% sesuai kesepakatan kelompok.

    public function index(Request $request)
    {
        $umkm = $this->umkmSaya();
        $f = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        // Satu baris per sub-pesanan UMKM. Pembayaran induk hanya menjadi
        // syarat PAID; nominal pembayaran induk tidak dijumlahkan per UMKM.
        $dasar = DB::table('sub_pesanan as sp')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'sp.id_pesanan')
            ->join('pembayaran as pb', 'pb.id_pesanan', '=', 'p.id_pesanan')
            ->join('detail_pesanan as dp', 'dp.id_sub_pesanan', '=', 'sp.id_sub_pesanan')
            ->where('sp.id_umkm', $umkm->id_umkm)
            ->where('pb.status_pembayaran', 'PAID')
            ->where('sp.status_sub_pesanan', '<>', 'DIBATALKAN')
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->where('pb.waktu_bayar', '>=', $v.' 00:00:00'))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->where('pb.waktu_bayar', '<=', $v.' 23:59:59'))
            ->groupBy(
                'sp.id_sub_pesanan', 'sp.id_umkm', 'sp.id_pesanan', 'sp.status_sub_pesanan',
                'sp.biaya_pengiriman', 'p.kode_pesanan', 'pb.id_pembayaran', 'pb.waktu_bayar'
            )
            ->select([
                'sp.id_sub_pesanan', 'sp.id_umkm', 'sp.id_pesanan', 'sp.status_sub_pesanan',
                'sp.biaya_pengiriman', 'p.kode_pesanan', 'pb.id_pembayaran', 'pb.waktu_bayar',
            ])
            ->selectRaw('COALESCE(SUM(COALESCE(dp.harga_custom, dp.harga_retail) * dp.jumlah), 0) AS subtotal_barang');

        $ringkasan = DB::query()->fromSub(clone $dasar, 'preview')
            ->selectRaw('COUNT(*) AS jumlah_sub_pesanan')
            ->selectRaw('COALESCE(SUM(subtotal_barang), 0) AS total_penjualan_barang')
            ->selectRaw('COALESCE(SUM(ROUND(subtotal_barang * ? / 10000)), 0) AS total_komisi', [self::KOMISI_BASIS_POINTS])
            ->selectRaw('COALESCE(SUM(subtotal_barang - ROUND(subtotal_barang * ? / 10000)), 0) AS total_hak_umkm', [self::KOMISI_BASIS_POINTS])
            ->first();

        $transaksi = $dasar->orderByDesc('pb.waktu_bayar')
            ->paginate(10)
            ->withQueryString();

        $komisiBasisPoints = self::KOMISI_BASIS_POINTS;

        return view('kelola.laporan-settlement.index', compact(
            'umkm', 'f', 'ringkasan', 'transaksi', 'komisiBasisPoints'
        ));
    }
}
