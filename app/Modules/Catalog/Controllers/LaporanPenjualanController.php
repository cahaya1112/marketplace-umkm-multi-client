<?php

namespace App\Modules\Catalog\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanPenjualanController extends KelolaController
{
    public function index(Request $request)
    {
        $umkm = $this->umkmSaya();
        [$tanggalMulai, $tanggalAkhir] = $this->periode($request);
        $baris = $this->queryRincian($umkm->id_umkm, $tanggalMulai, $tanggalAkhir)->get();

        $ringkasan = [
            'jumlah_produk' => $baris->count(),
            'jumlah_pesanan' => DB::table('sub_pesanan as sp')
                ->join('pesanan as p', 'p.id_pesanan', '=', 'sp.id_pesanan')
                ->join('pembayaran as pb', 'pb.id_pesanan', '=', 'p.id_pesanan')
                ->where('sp.id_umkm', $umkm->id_umkm)
                ->where('pb.status_pembayaran', 'PAID')
                ->where('sp.status_sub_pesanan', '<>', 'DIBATALKAN')
                ->whereBetween('p.tanggal_pesanan', [$tanggalMulai, $tanggalAkhir])
                ->distinct('sp.id_sub_pesanan')->count('sp.id_sub_pesanan'),
            'total_penjualan' => $baris->sum('total_penjualan'),
            'total_produk_terjual' => $baris->sum('jumlah_terjual'),
        ];

        return view('catalog::kelola.laporan-penjualan.index', compact(
            'umkm', 'baris', 'ringkasan', 'tanggalMulai', 'tanggalAkhir'
        ));
    }

    public function ekspor(Request $request): StreamedResponse
    {
        $umkm = $this->umkmSaya();
        [$tanggalMulai, $tanggalAkhir] = $this->periode($request);
        $baris = $this->queryRincian($umkm->id_umkm, $tanggalMulai, $tanggalAkhir)->get();
        $namaFile = 'laporan-penjualan-' . $tanggalMulai . '-sampai-' . $tanggalAkhir . '.csv';

        return response()->streamDownload(function () use ($baris) {
            $output = fopen('php://output', 'w');
            // BOM agar karakter UTF-8 terbaca baik di Microsoft Excel.
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Produk', 'Jumlah Terjual', 'Total Penjualan'], ';');
            foreach ($baris as $item) {
                fputcsv($output, [
                    $item->nama_produk,
                    $item->jumlah_terjual,
                    $item->total_penjualan,
                ], ';');
            }
            fclose($output);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function periode(Request $request): array
    {
        $data = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $mulai = $data['tanggal_mulai'] ?? now()->startOfMonth()->toDateString();
        $akhir = $data['tanggal_akhir'] ?? now()->toDateString();

        return [$mulai . ' 00:00:00', $akhir . ' 23:59:59'];
    }

    private function queryRincian(int $idUmkm, string $tanggalMulai, string $tanggalAkhir)
    {
        return DB::table('detail_pesanan as dp')
            ->join('sub_pesanan as sp', 'sp.id_sub_pesanan', '=', 'dp.id_sub_pesanan')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'sp.id_pesanan')
            ->join('pembayaran as pb', 'pb.id_pesanan', '=', 'p.id_pesanan')
            ->leftJoin('produk as pr', 'pr.id_produk', '=', 'dp.id_produk')
            ->where('sp.id_umkm', $idUmkm)
            ->where('pb.status_pembayaran', 'PAID')
            ->where('sp.status_sub_pesanan', '<>', 'DIBATALKAN')
            ->whereBetween('p.tanggal_pesanan', [$tanggalMulai, $tanggalAkhir])
            ->selectRaw("dp.id_produk, COALESCE(dp.nama_produk_snapshot, pr.nama) as nama_produk")
            ->selectRaw('SUM(dp.jumlah) as jumlah_terjual')
            // harga_custom adalah harga pengganti harga retail pada checkout, bukan tambahan.
            ->selectRaw('SUM(COALESCE(dp.harga_custom, dp.harga_retail) * dp.jumlah) as total_penjualan')
            ->groupBy('dp.id_produk', 'dp.nama_produk_snapshot', 'pr.nama')
            ->orderBy('nama_produk');
    }
}
