<?php

namespace App\Modules\Payments\Services;

use App\Services\LedgerService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Mencatat alokasi pembayaran Midtrans ke dana UMKM yang ditahan. */
class SettlementLedgerService
{
    public function __construct(
        private readonly SettlementCalculator $calculator,
        private readonly LedgerService $ledger
    ) {}

    /**
     * Satu pembayaran induk dapat memiliki beberapa sub-pesanan UMKM.
     * Karena itu jurnal dibuat satu per sub-pesanan agar kepemilikan dana jelas.
     */
    public function catatDanaDitahanUntukPembayaran(int $idPembayaran): void
    {
        $pembayaran = DB::table('pembayaran')
            ->where('id_pembayaran', $idPembayaran)
            ->where('metode_pembayaran', 'MIDTRANS')
            ->where('status_pembayaran', 'PAID')
            ->first();

        if (!$pembayaran) {
            throw new RuntimeException('Pembayaran Midtrans belum PAID atau tidak ditemukan.');
        }

        DB::transaction(function () use ($pembayaran, $idPembayaran): void {
            $subPesananIds = DB::table('sub_pesanan')
                ->where('id_pesanan', $pembayaran->id_pesanan)
                ->where('status_sub_pesanan', '<>', 'DIBATALKAN')
                ->orderBy('id_sub_pesanan')
                ->lockForUpdate()
                ->pluck('id_sub_pesanan');

            foreach ($subPesananIds as $idSubPesanan) {
                $alokasi = $this->calculator->hitungUntukSubPesanan((int) $idSubPesanan);

                if ($alokasi['subtotal_barang'] <= 0) {
                    continue;
                }

                $idSub = (int) $alokasi['id_sub_pesanan'];
                $this->ledger->catat([
                    'kode_jurnal' => 'HOLD-SUB-' . $idSub,
                    'jenis_transaksi' => 'SETTLEMENT_HOLD',
                    'sumber_tipe' => 'PEMBAYARAN_MIDTRANS',
                    'sumber_id' => (int) $idPembayaran,
                    'kunci_idempotensi' => 'MIDTRANS-HOLD-SUB-' . $idSub,
                    'id_sub_pesanan' => $idSub,
                    'id_pengguna' => null,
                    'keterangan' => 'Alokasi pembayaran terverifikasi untuk pesanan ' . $alokasi['kode_pesanan'] . ', dana UMKM ditahan.',
                    'baris' => [
                        [
                            'kode_akun' => LedgerService::KAS_MARKETPLACE,
                            'debit' => $alokasi['total_dana_dibayar'],
                            'kredit' => 0,
                            'id_sub_pesanan' => $idSub,
                            'keterangan' => 'Penerimaan pembayaran barang dan ongkir melalui Midtrans.',
                        ],
                        [
                            'kode_akun' => LedgerService::DANA_DITAHAN_UMKM,
                            'debit' => 0,
                            'kredit' => $alokasi['total_hak_umkm'],
                            'id_umkm' => $alokasi['id_umkm'],
                            'id_sub_pesanan' => $idSub,
                            'keterangan' => 'Hak UMKM termasuk ongkir ditahan sampai pesanan selesai.',
                        ],
                        [
                            'kode_akun' => LedgerService::PENDAPATAN_KOMISI,
                            'debit' => 0,
                            'kredit' => $alokasi['komisi_marketplace'],
                            'id_sub_pesanan' => $idSub,
                            'keterangan' => 'Komisi marketplace 5%.',
                        ],
                    ],
                ]);
            }
        }, 3);
    }
}
