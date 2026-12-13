<?php

namespace App\Modules\Catalog\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanSettlementController extends KelolaController
{
    private const KOMISI_BASIS_POINTS = 500;

    public function index(Request $request)
    {
        $umkm = $this->umkmSaya();
        $f = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'metode' => ['nullable', 'in:SEMUA,MIDTRANS,COD'],
        ], ['sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.']);

        $dasar = DB::table('sub_pesanan as sp')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'sp.id_pesanan')
            ->join('pembayaran as pb', 'pb.id_pesanan', '=', 'p.id_pesanan')
            ->join('detail_pesanan as dp', 'dp.id_sub_pesanan', '=', 'sp.id_sub_pesanan')
            ->where('sp.id_umkm', $umkm->id_umkm)
            ->where('pb.status_pembayaran', 'PAID')
            ->whereIn('pb.metode_pembayaran', ['MIDTRANS', 'COD'])
            ->where('sp.status_sub_pesanan', '<>', 'DIBATALKAN')
            ->when(($f['metode'] ?? 'SEMUA') !== 'SEMUA', fn ($q) => $q->where('pb.metode_pembayaran', $f['metode']))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->where('pb.waktu_bayar', '>=', $v.' 00:00:00'))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->where('pb.waktu_bayar', '<', \Illuminate\Support\Carbon::parse($v)->addDay()->startOfDay()))
            ->groupBy('sp.id_sub_pesanan', 'sp.id_umkm', 'sp.id_pesanan', 'sp.status_sub_pesanan', 'sp.biaya_pengiriman', 'p.kode_pesanan', 'pb.id_pembayaran', 'pb.metode_pembayaran', 'pb.waktu_bayar')
            ->select([
                'sp.id_sub_pesanan', 'sp.id_umkm', 'sp.id_pesanan', 'sp.status_sub_pesanan',
                'sp.biaya_pengiriman', 'p.kode_pesanan', 'pb.id_pembayaran', 'pb.metode_pembayaran', 'pb.waktu_bayar',
            ])
            ->selectRaw('COALESCE(SUM(COALESCE(dp.harga_custom, dp.harga_retail) * dp.jumlah), 0) AS subtotal_barang');

        $rows = DB::query()->fromSub(clone $dasar, 's');
        $ringkasan = (clone $rows)->selectRaw('COUNT(*) AS jumlah_sub_pesanan')
            ->selectRaw('COALESCE(SUM(subtotal_barang),0) AS total_penjualan_barang')
            ->selectRaw('COALESCE(SUM(ROUND(subtotal_barang * ? / 10000)),0) AS total_komisi', [self::KOMISI_BASIS_POINTS])
            ->selectRaw('COALESCE(SUM(biaya_pengiriman),0) AS total_ongkir')
            ->selectRaw('COALESCE(SUM(subtotal_barang - ROUND(subtotal_barang * ? / 10000) + biaya_pengiriman),0) AS total_hak_umkm', [self::KOMISI_BASIS_POINTS])
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_pembayaran = 'MIDTRANS' THEN subtotal_barang ELSE 0 END),0) AS penjualan_midtrans")
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_pembayaran = 'COD' THEN subtotal_barang ELSE 0 END),0) AS penjualan_cod")
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_pembayaran = 'COD' THEN 1 ELSE 0 END),0) AS jumlah_cod")
            ->first();

        $transaksi = $dasar->orderByDesc('pb.waktu_bayar')->paginate(10)->withQueryString();
        $saldo = DB::table('ledger_entries')->where('id_umkm', $umkm->id_umkm)
            ->whereIn('kode_akun', ['UTANG_UMKM', 'DANA_DITAHAN_UMKM'])
            ->selectRaw("COALESCE(SUM(CASE WHEN kode_akun='UTANG_UMKM' THEN kredit-debit ELSE 0 END),0) AS tersedia")
            ->selectRaw("COALESCE(SUM(CASE WHEN kode_akun='DANA_DITAHAN_UMKM' THEN kredit-debit ELSE 0 END),0) AS ditahan")
            ->first();
        $pengajuan = DB::table('pengajuan_pencairan')->where('id_umkm', $umkm->id_umkm)
            ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('DIAJUKAN','DISETUJUI') THEN nominal ELSE 0 END),0) AS dipesan")
            ->selectRaw("COALESCE(SUM(CASE WHEN status='DIBAYARKAN' THEN nominal ELSE 0 END),0) AS sudah_dicairkan")
            ->first();

        $komisiBasisPoints = self::KOMISI_BASIS_POINTS;
        $saldoTersedia = max(0, (float) ($saldo->tersedia ?? 0) - (float) ($pengajuan->dipesan ?? 0));
        return view('kelola.laporan-settlement.index', compact('umkm', 'f', 'ringkasan', 'transaksi', 'komisiBasisPoints', 'saldo', 'pengajuan', 'saldoTersedia'));
    }
}
