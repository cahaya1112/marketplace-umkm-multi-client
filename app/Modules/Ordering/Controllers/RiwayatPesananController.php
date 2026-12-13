<?php

namespace App\Modules\Ordering\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Ordering\Models\Pesanan;
use App\Modules\Ordering\Models\Retur;
use Illuminate\Database\Eloquent\Builder;

class RiwayatPesananController extends Controller
{
    /**
     * Menampilkan riwayat pesanan berdasarkan kategori.
     */
    public function index()
    {
        abort_unless(auth()->user()?->isPembeli(), 403);

        $daftarStatus = [
            'semua' => null,
            'belum_bayar' => 'MENUNGGU_PEMBAYARAN',
            'dikemas' => 'DIPROSES',
            'dikirim' => 'DIKIRIM',
            'selesai' => 'SELESAI',
            'dibatalkan' => 'DIBATALKAN',
        ];

        $statusAktif = request()->query('status', 'semua');

        // Jika parameter status tidak dikenal, tampilkan semua pesanan.
        if (!array_key_exists($statusAktif, $daftarStatus)
            && $statusAktif !== 'pengembalian') {
            $statusAktif = 'semua';
        }

        // Subquery untuk menemukan detail pesanan yang memiliki pengajuan retur.
        $detailDenganRetur = Retur::query()
            ->select('id_detail_pesanan');

        $query = Pesanan::query()
            ->where('id_pengguna', auth()->id());

        // Filter pesanan berdasarkan kategori yang dipilih.
        if ($statusAktif === 'pengembalian') {
            $query->whereHas('subPesanan.detail', function (Builder $query) use ($detailDenganRetur) {
                $query->whereIn('id_detail_pesanan', $detailDenganRetur);
            });
        } elseif ($daftarStatus[$statusAktif] !== null) {
            $status = $daftarStatus[$statusAktif];

            $query->whereHas('subPesanan', function (Builder $query) use ($status) {
                $query->where('status_sub_pesanan', $status);
            });
        }

        // Muat hanya subpesanan yang sesuai dengan kategori aktif.
        $query->with([
            'subPesanan' => function ($query) use (
                $statusAktif,
                $daftarStatus,
                $detailDenganRetur
            ) {
                if ($statusAktif === 'pengembalian') {
                    $query->whereHas('detail', function (Builder $query) use ($detailDenganRetur) {
                        $query->whereIn('id_detail_pesanan', $detailDenganRetur);
                    });
                } elseif ($daftarStatus[$statusAktif] !== null) {
                    $query->where(
                        'status_sub_pesanan',
                        $daftarStatus[$statusAktif]
                    );
                }

                $query->with('umkm');
            },
            'subPesanan.detail' => function ($query) use (
                $statusAktif,
                $detailDenganRetur
            ) {
                if ($statusAktif === 'pengembalian') {
                    $query->whereIn('id_detail_pesanan', $detailDenganRetur);
                }
            },
            'pembayaran',
        ]);

        $pesanan = $query
            ->orderByDesc('tanggal_pesanan')
            ->paginate(10)
            ->withQueryString();

        $tabs = [
            'semua' => 'Semua',
            'belum_bayar' => 'Belum Bayar',
            'dikemas' => 'Dikemas',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'pengembalian' => 'Pengembalian',
            'dibatalkan' => 'Dibatalkan',
        ];

        return view('ordering::riwayat.index', compact(
            'pesanan',
            'tabs',
            'statusAktif'
        ));
    }

    /**
     * Menampilkan detail satu pesanan milik pembeli.
     */
    public function detail($id)
    {
        abort_unless(auth()->user()?->isPembeli(), 403);

        $pesanan = Pesanan::with([
                'subPesanan.umkm',
                'subPesanan.detail',
                'subPesanan.riwayatPengiriman',
                'pembayaran',
            ])
            ->where('id_pengguna', auth()->id())
            ->where('id_pesanan', $id)
            ->firstOrFail();

        return view('ordering::riwayat.detail', compact('pesanan'));
    }
}
