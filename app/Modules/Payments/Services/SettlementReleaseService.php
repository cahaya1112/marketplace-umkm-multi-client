<?php

namespace App\Modules\Payments\Services;

use App\Services\LedgerService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Memindahkan hak UMKM dari dana ditahan ke saldo tersedia saat pesanan selesai. */
class SettlementReleaseService
{
    private function keSen($nominal): int
    {
        $nilai = trim((string) $nominal);
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $nilai)) {
            throw new RuntimeException('Nominal ledger tidak valid.');
        }

        [$rupiah, $sen] = array_pad(explode('.', $nilai, 2), 2, '0');
        return ((int) $rupiah * 100) + (int) str_pad($sen, 2, '0');
    }

    public function __construct(
        private readonly SettlementCalculator $calculator,
        private readonly LedgerService $ledger
    ) {}

    public function lepaskanDanaUntukSubPesanan(int $idSubPesanan): void
    {
        DB::transaction(function () use ($idSubPesanan): void {
            $subPesanan = DB::table('sub_pesanan')
                ->where('id_sub_pesanan', $idSubPesanan)
                ->lockForUpdate()
                ->first();

            if (!$subPesanan) {
                throw new RuntimeException('Sub-pesanan tidak ditemukan.');
            }

            if ($subPesanan->status_sub_pesanan !== 'SELESAI') {
                throw new RuntimeException('Dana hanya dapat dilepas setelah sub-pesanan berstatus SELESAI.');
            }

            $alokasi = $this->calculator->hitungUntukSubPesanan($idSubPesanan);
            $idSub = (int) $alokasi['id_sub_pesanan'];

            // Pemanggilan ulang harus aman meskipun saldo HOLD sudah dipindahkan.
            $sudahRelease = DB::table('ledger_jurnals')
                ->where('kunci_idempotensi', 'MIDTRANS-RELEASE-SUB-' . $idSub)
                ->exists();
            if ($sudahRelease) {
                return;
            }
            $idUmkm = (int) $alokasi['id_umkm'];
            $nominalTargetSen = (int) $alokasi['total_hak_umkm'] * 100;

            if ($nominalTargetSen <= 0) {
                return;
            }

            $holdAda = DB::table('ledger_jurnals')
                ->where('kunci_idempotensi', 'MIDTRANS-HOLD-SUB-' . $idSub)
                ->exists();
            if (!$holdAda) {
                throw new RuntimeException('Jurnal HOLD belum tercatat untuk sub-pesanan ini.');
            }

            $hold = DB::table('ledger_entries')
                ->where('kode_akun', LedgerService::DANA_DITAHAN_UMKM)
                ->where('id_umkm', $idUmkm)
                ->where('id_sub_pesanan', $idSub)
                ->selectRaw('COALESCE(SUM(kredit - debit), 0) AS saldo_ditahan')
                ->value('saldo_ditahan');

            // Lepaskan sebesar dana yang benar-benar tercatat pada HOLD.
            // Ini juga menjaga kompatibilitas pesanan lama yang jurnal HOLD-nya
            // dibuat sebelum komponen ongkir dimasukkan ke settlement.
            $nominalSen = min($nominalTargetSen, $this->keSen($hold ?? '0'));
            if ($nominalSen <= 0) {
                throw new RuntimeException('Dana ditahan belum tersedia untuk dilepas.');
            }
            $nominal = sprintf('%d.%02d', intdiv($nominalSen, 100), $nominalSen % 100);

            $this->ledger->catat([
                'kode_jurnal' => 'RELEASE-SUB-' . $idSub,
                'jenis_transaksi' => 'SETTLEMENT_RELEASE',
                'sumber_tipe' => 'SUB_PESANAN_SELESAI',
                'sumber_id' => $idSub,
                'kunci_idempotensi' => 'MIDTRANS-RELEASE-SUB-' . $idSub,
                'id_sub_pesanan' => $idSub,
                'id_pengguna' => null,
                'keterangan' => 'Pelepasan hak UMKM untuk pesanan ' . $alokasi['kode_pesanan'] . ' setelah pesanan selesai.',
                'baris' => [
                    [
                        'kode_akun' => LedgerService::DANA_DITAHAN_UMKM,
                        'debit' => $nominal,
                        'kredit' => 0,
                        'id_umkm' => $idUmkm,
                        'id_sub_pesanan' => $idSub,
                        'keterangan' => 'Mengurangi dana UMKM yang ditahan.',
                    ],
                    [
                        'kode_akun' => LedgerService::UTANG_UMKM,
                        'debit' => 0,
                        'kredit' => $nominal,
                        'id_umkm' => $idUmkm,
                        'id_sub_pesanan' => $idSub,
                        'keterangan' => 'Menambahkan saldo UMKM yang tersedia untuk dicairkan.',
                    ],
                ],
            ]);
        }, 3);
    }
}
