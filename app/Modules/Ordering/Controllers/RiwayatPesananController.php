<?php

namespace App\Modules\Ordering\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Ordering\Models\Pesanan;
use App\Modules\Ordering\Models\Retur;
use App\Modules\Ordering\Models\SubPesanan;
use App\Modules\Ordering\Models\RiwayatPengiriman;
use App\Modules\Catalog\Stok;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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
        if (
            !array_key_exists($statusAktif, $daftarStatus)
            && $statusAktif !== 'pengembalian'
        ) {
            $statusAktif = 'semua';
        }

        // Subquery untuk menemukan detail pesanan yang memiliki pengajuan retur.
        $detailDenganRetur = Retur::query()
            ->select('id_detail_pesanan');

        $query = Pesanan::query()
            ->where('id_pengguna', auth()->id());

        // Filter pesanan berdasarkan kategori yang dipilih.
        if ($statusAktif === 'pengembalian') {
            $query->whereHas(
                'subPesanan.detail',
                function (Builder $query) use ($detailDenganRetur) {
                    $query->whereIn(
                        'id_detail_pesanan',
                        $detailDenganRetur
                    );
                }
            );
        } elseif ($daftarStatus[$statusAktif] !== null) {
            $status = $daftarStatus[$statusAktif];

            $query->whereHas(
                'subPesanan',
                function (Builder $query) use ($status) {
                    $query->where(
                        'status_sub_pesanan',
                        $status
                    );
                }
            );
        }

        // Muat hanya subpesanan yang sesuai dengan kategori aktif.
        $query->with([
            'subPesanan' => function ($query) use (
                $statusAktif,
                $daftarStatus,
                $detailDenganRetur
            ) {
                if ($statusAktif === 'pengembalian') {
                    $query->whereHas(
                        'detail',
                        function (Builder $query) use ($detailDenganRetur) {
                            $query->whereIn(
                                'id_detail_pesanan',
                                $detailDenganRetur
                            );
                        }
                    );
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
                    $query->whereIn(
                        'id_detail_pesanan',
                        $detailDenganRetur
                    );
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

    /**
     * Membatalkan satu subpesanan milik pembeli.
     * Pembatalan hanya diizinkan untuk COD yang belum diproses.
     */
    public function batalkanSubPesanan(int $id)
    {
        abort_unless(auth()->user()?->isPembeli(), 403);

        $idPesanan = DB::transaction(function () use ($id) {

            // Kunci subpesanan agar tidak terjadi pembatalan bersamaan.
            $subPesanan = SubPesanan::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan subpesanan merupakan milik pembeli yang sedang login.
            $pesanan = Pesanan::query()
                ->where('id_pesanan', $subPesanan->id_pesanan)
                ->where('id_pengguna', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            // Ambil dan kunci data pembayaran milik pesanan utama.
            $pembayaran = $pesanan->pembayaran()
                ->lockForUpdate()
                ->first();

            // Pembatalan hanya boleh dilakukan sebelum pesanan diproses.
            if (
                $subPesanan->status_sub_pesanan !== 'MENUNGGU_PEMBAYARAN'
            ) {
                throw ValidationException::withMessages([
                    'pembatalan' => 'Pesanan tidak dapat dibatalkan karena sudah diproses atau sudah memiliki status lain.',
                ]);
            }

            // Untuk sementara, pembatalan hanya tersedia pada COD pending.
            if (
                ! $pembayaran ||
                $pembayaran->metode_pembayaran !== 'COD' ||
                $pembayaran->status_pembayaran !== 'PENDING'
            ) {
                throw ValidationException::withMessages([
                    'pembatalan' => 'Pembatalan hanya tersedia untuk pesanan COD yang belum dibayar.',
                ]);
            }

            // Kunci detail pesanan agar proses pengembalian stok aman.
            $detailPesanan = $subPesanan->detail()
                ->lockForUpdate()
                ->get();

            foreach ($detailPesanan as $detail) {

                // Produk reguler selalu mengurangi stok saat checkout.
                $perluKembalikanStok = true;

                // Custom langsung tidak pernah mengurangi stok reguler.
                if ($detail->id_custom !== null) {
                    $jenisCustom = DB::table('permintaan_custom')
                        ->where('id_custom', $detail->id_custom)
                        ->value('jenis_pesanan');

                    $perluKembalikanStok =
                        $jenisCustom === 'CUSTOM_DARI_STOK';
                }

                // Lewati pengembalian stok untuk custom langsung.
                if (! $perluKembalikanStok) {
                    continue;
                }

                // Kunci stok produk sebelum menambahkan kembali jumlahnya.
                $stok = Stok::query()
                    ->where('id_produk', $detail->id_produk)
                    ->lockForUpdate()
                    ->first();

                if (! $stok) {
                    throw ValidationException::withMessages([
                        'pembatalan' => 'Data stok produk tidak ditemukan. Pembatalan tidak dapat dilanjutkan.',
                    ]);
                }

                $stok->jumlah_stok += (int) $detail->jumlah;
                $stok->save();
            }

            // Ubah status setelah seluruh stok berhasil dikembalikan.
            $subPesanan->status_sub_pesanan = 'DIBATALKAN';
            $subPesanan->save();

            // Catat pembatalan pada riwayat subpesanan.
            RiwayatPengiriman::create([
                'id_sub_pesanan' => $subPesanan->id_sub_pesanan,
                'status_pengiriman' => 'DIBATALKAN',
                'keterangan' => 'Pembeli membatalkan subpesanan.',
                'lokasi' => null,
                'waktu_status' => now(),
                'sumber_data' => 'MANUAL',
            ]);

            return $pesanan->id_pesanan;
        });

        return redirect()
            ->route('pesanan.detail', $idPesanan)
            ->with(
                'success',
                'Subpesanan berhasil dibatalkan dan stok telah dikembalikan.'
            );
    }
}
