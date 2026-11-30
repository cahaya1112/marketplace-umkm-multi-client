<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MenuSuperAdmin;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanPenjualanController extends Controller
{
    // Sama dengan dashboard: sub-pesanan yang dianggap sudah dibayar.
    private const STATUS_DIBAYAR = ['DIPROSES', 'DIKIRIM', 'SELESAI'];

    // Rumus nilai penjualan per baris detail (harga custom jika ada).
    private const NILAI = 'd.jumlah * COALESCE(d.harga_custom, d.harga_retail)';

    public function index(Request $request)
    {
        $f = $request->validate([
            'umkm' => ['nullable', 'integer'],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        // Ringkasan tiga kartu.
        $ringkasan = $this->dasar($f)
            ->join('detail_pesanan as d', 'd.id_sub_pesanan', '=', 'sp.id_sub_pesanan')
            ->selectRaw('COALESCE(SUM(d.jumlah), 0) AS terjual')
            ->selectRaw('COALESCE(SUM('.self::NILAI.'), 0) AS pendapatan')
            ->selectRaw('COUNT(DISTINCT sp.id_sub_pesanan) AS transaksi')
            ->first();

        // 10 produk terlaris.
        $produkTerjual = $this->dasar($f)
            ->join('detail_pesanan as d', 'd.id_sub_pesanan', '=', 'sp.id_sub_pesanan')
            ->join('produk as p', 'p.id_produk', '=', 'd.id_produk')
            ->join('umkm as u', 'u.id_umkm', '=', 'sp.id_umkm')
            ->groupBy('p.id_produk', 'p.nama', 'u.nama')
            ->selectRaw('p.nama AS produk, u.nama AS umkm, SUM(d.jumlah) AS terjual')
            ->selectRaw('SUM('.self::NILAI.') AS pendapatan')
            ->orderByDesc('terjual')
            ->limit(10)
            ->get();

        // Daftar transaksi (satu baris = satu sub-pesanan UMKM).
        $transaksi = $this->dasar($f)
            ->join('detail_pesanan as d', 'd.id_sub_pesanan', '=', 'sp.id_sub_pesanan')
            ->join('pesanan as ps', 'ps.id_pesanan', '=', 'sp.id_pesanan')
            ->join('pengguna as pb', 'pb.id_pengguna', '=', 'ps.id_pengguna')
            ->join('umkm as u', 'u.id_umkm', '=', 'sp.id_umkm')
            ->groupBy('sp.id_sub_pesanan', 'ps.kode_pesanan', 'sp.dibuat_pada', 'sp.status_sub_pesanan', 'u.nama', 'pb.nama')
            ->selectRaw('sp.id_sub_pesanan, ps.kode_pesanan, sp.dibuat_pada, sp.status_sub_pesanan AS status')
            ->selectRaw('u.nama AS umkm, pb.nama AS pembeli, SUM(d.jumlah) AS jumlah_item')
            ->selectRaw('SUM('.self::NILAI.') AS total')
            ->orderByDesc('sp.dibuat_pada')
            ->paginate(10)
            ->withQueryString();

        $daftarUmkm = DB::table('umkm')->orderBy('nama')->get(['id_umkm', 'nama']);

        $menu = MenuSuperAdmin::buat('laporan');
        $brandSub = 'Super Admin';

        return view('admin.laporan-penjualan', compact('ringkasan', 'produkTerjual', 'transaksi', 'daftarUmkm', 'f', 'menu', 'brandSub'));
    }

    // Query dasar: sub-pesanan berstatus dibayar + filter UMKM dan rentang tanggal.
    private function dasar(array $f): Builder
    {
        return DB::table('sub_pesanan as sp')
            ->whereIn('sp.status_sub_pesanan', self::STATUS_DIBAYAR)
            ->when($f['umkm'] ?? null, fn ($q, $v) => $q->where('sp.id_umkm', $v))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->where('sp.dibuat_pada', '>=', $v.' 00:00:00'))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->where('sp.dibuat_pada', '<=', $v.' 23:59:59'));
    }
}