<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MenuSuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SettlementController extends Controller
{
    private const KOMISI_BASIS_POINTS = 500;

    public function index(Request $request)
    {
        $f = $request->validate([
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'umkm' => ['nullable', 'integer', 'exists:umkm,id_umkm'],
        ]);

        $dasar = DB::table('sub_pesanan as sp')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'sp.id_pesanan')
            ->join('pembayaran as pb', 'pb.id_pesanan', '=', 'p.id_pesanan')
            ->join('umkm as u', 'u.id_umkm', '=', 'sp.id_umkm')
            ->join('detail_pesanan as dp', 'dp.id_sub_pesanan', '=', 'sp.id_sub_pesanan')
            ->where('pb.status_pembayaran', 'PAID')
            ->whereIn('pb.metode_pembayaran', ['MIDTRANS', 'COD'])
            ->where('sp.status_sub_pesanan', '<>', 'DIBATALKAN')
            ->when($f['umkm'] ?? null, fn ($q, $v) => $q->where('sp.id_umkm', $v))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->where('pb.waktu_bayar', '>=', $v.' 00:00:00'))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->where('pb.waktu_bayar', '<', Carbon::parse($v)->addDay()->startOfDay()))
            ->groupBy('sp.id_sub_pesanan', 'sp.id_umkm', 'u.nama', 'sp.id_pesanan', 'sp.biaya_pengiriman', 'p.kode_pesanan', 'pb.metode_pembayaran', 'pb.waktu_bayar')
            ->select(['sp.id_sub_pesanan','sp.id_umkm','u.nama as nama_umkm','sp.id_pesanan','sp.biaya_pengiriman','p.kode_pesanan','pb.metode_pembayaran','pb.waktu_bayar'])
            ->selectRaw('COALESCE(SUM(COALESCE(dp.harga_custom,dp.harga_retail)*dp.jumlah),0) AS subtotal_barang');

        $ringkasan = DB::query()->fromSub(clone $dasar, 's')
            ->selectRaw('COUNT(*) AS jumlah_sub_pesanan')
            ->selectRaw('COALESCE(SUM(subtotal_barang),0) AS total_produk')
            ->selectRaw('COALESCE(SUM(ROUND(subtotal_barang * ? / 10000)),0) AS komisi_estimasi', [self::KOMISI_BASIS_POINTS])
            ->selectRaw('COALESCE(SUM(biaya_pengiriman),0) AS total_ongkir')
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_pembayaran='MIDTRANS' THEN subtotal_barang ELSE 0 END),0) AS total_midtrans")
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_pembayaran='COD' THEN subtotal_barang ELSE 0 END),0) AS total_cod")
            ->selectRaw("COALESCE(SUM(CASE WHEN metode_pembayaran='COD' THEN 1 ELSE 0 END),0) AS jumlah_cod")
            ->first();

        $transaksi = $dasar->orderByDesc('pb.waktu_bayar')->paginate(15)->withQueryString();
        $daftarUmkm = DB::table('umkm')->orderBy('nama')->get(['id_umkm','nama']);
        $saldo = DB::table('ledger_entries')
            ->selectRaw("COALESCE(SUM(CASE WHEN kode_akun='UTANG_UMKM' THEN kredit-debit ELSE 0 END),0) AS saldo_umkm")
            ->selectRaw("COALESCE(SUM(CASE WHEN kode_akun='DANA_DITAHAN_UMKM' THEN kredit-debit ELSE 0 END),0) AS dana_ditahan")
            ->selectRaw("COALESCE(SUM(CASE WHEN kode_akun='PENDAPATAN_KOMISI' THEN kredit-debit ELSE 0 END),0) AS komisi_ledger")
            ->selectRaw("COALESCE(SUM(CASE WHEN kode_akun='KAS_MARKETPLACE' THEN debit-kredit ELSE 0 END),0) AS kas_ledger")
            ->first();
        $pencairan = DB::table('pengajuan_pencairan')
            ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('DIAJUKAN','DISETUJUI') THEN nominal ELSE 0 END),0) AS pengajuan_aktif")
            ->selectRaw("COALESCE(SUM(CASE WHEN status='DIBAYARKAN' THEN nominal ELSE 0 END),0) AS sudah_dibayarkan")
            ->selectRaw("COUNT(CASE WHEN status='DIAJUKAN' THEN 1 END) AS menunggu")
            ->first();

        $menu = MenuSuperAdmin::buat('settlement');
        $brandSub = 'Super Admin';
        return view('admin.settlement', compact('f','ringkasan','transaksi','daftarUmkm','saldo','pencairan','menu','brandSub'));
    }
}
