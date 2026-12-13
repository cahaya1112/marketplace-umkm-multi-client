<?php

namespace App\Services;

use App\Models\LedgerJurnal;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class LedgerService
{
    public const KAS_MARKETPLACE = 'KAS_MARKETPLACE';
    public const UTANG_UMKM = 'UTANG_UMKM';
    public const DANA_DITAHAN_UMKM = 'DANA_DITAHAN_UMKM';
    public const PENDAPATAN_KOMISI = 'PENDAPATAN_KOMISI';
    public const BEBAN_REFUND = 'BEBAN_REFUND';

    private const AKUN = [
        self::KAS_MARKETPLACE => 'Kas Marketplace',
        self::UTANG_UMKM => 'Saldo UMKM Tersedia',
        self::DANA_DITAHAN_UMKM => 'Dana UMKM Ditahan',
        self::PENDAPATAN_KOMISI => 'Pendapatan Komisi Marketplace',
        self::BEBAN_REFUND => 'Beban Refund',
    ];

    private const AKUN_GLOBAL = [
        self::KAS_MARKETPLACE,
        self::PENDAPATAN_KOMISI,
    ];

    private const AKUN_UMKM = [
        self::UTANG_UMKM,
        self::DANA_DITAHAN_UMKM,
        self::BEBAN_REFUND,
    ];

    /*
    |--------------------------------------------------------------------------
    | Konversi nominal ke satuan sen
    |--------------------------------------------------------------------------
    */

    private function keSen($nominal): int
    {
        $nilai = trim((string) $nominal);

        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $nilai)) {
            throw ValidationException::withMessages([
                'nominal' => 'Format nominal tidak valid.',
            ]);
        }

        [$rupiah, $sen] = array_pad(
            explode('.', $nilai, 2),
            2,
            '0'
        );

        return ((int) $rupiah * 100)
            + (int) str_pad($sen, 2, '0');
    }

    private function formatNominal(int $sen): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($sen, 100),
            $sen % 100
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Normalisasi dan validasi detail jurnal
    |--------------------------------------------------------------------------
    */

    private function normalisasiBaris(
        array $baris,
        array $data
    ): array {
        $hasil = [];
        $totalDebit = 0;
        $totalKredit = 0;

        foreach ($baris as $index => $item) {
            $kodeAkun = $item['kode_akun'] ?? '';

            if (!isset(self::AKUN[$kodeAkun])) {
                throw ValidationException::withMessages([
                    "baris.$index.kode_akun" =>
                        'Kode akun tidak dikenal.',
                ]);
            }

            $debit = $this->keSen($item['debit'] ?? '0');
            $kredit = $this->keSen($item['kredit'] ?? '0');

            if (
                ($debit > 0 && $kredit > 0) ||
                ($debit === 0 && $kredit === 0)
            ) {
                throw ValidationException::withMessages([
                    "baris.$index" =>
                        'Isi salah satu: debit atau kredit.',
                ]);
            }

            $totalDebit += $debit;
            $totalKredit += $kredit;

            $idSub = $item['id_sub_pesanan']
                ?? ($data['id_sub_pesanan'] ?? null);

            /*
             * Akun global tidak boleh memiliki id_umkm.
             * Akun UMKM harus memiliki id_umkm.
             */
            if (in_array($kodeAkun, self::AKUN_GLOBAL, true)) {
                if (!empty($item['id_umkm'])) {
                    throw ValidationException::withMessages([
                        "baris.$index.id_umkm" =>
                            'Akun global marketplace tidak boleh memiliki ID UMKM.',
                    ]);
                }

                $idUmkm = null;
            } else {
                $idUmkm = $item['id_umkm']
                    ?? ($data['id_umkm'] ?? null);

                /*
                 * Jika ID UMKM tidak dikirim tetapi sub-pesanan tersedia,
                 * tentukan pemiliknya dari data sub-pesanan.
                 */
                if ($idUmkm === null && $idSub !== null) {
                    $idUmkm = DB::table('sub_pesanan')
                        ->where('id_sub_pesanan', $idSub)
                        ->value('id_umkm');
                }

                if ($idUmkm === null) {
                    throw ValidationException::withMessages([
                        "baris.$index.id_umkm" =>
                            'Akun UMKM wajib memiliki ID UMKM.',
                    ]);
                }

                $idUmkm = (int) $idUmkm;
            }

            /*
             * Validasi kepemilikan sub-pesanan.
             */
            if ($idSub !== null) {
                $pemilik = DB::table('sub_pesanan')
                    ->where('id_sub_pesanan', $idSub)
                    ->value('id_umkm');

                if ($pemilik === null) {
                    throw ValidationException::withMessages([
                        "baris.$index.id_sub_pesanan" =>
                            'Sub-pesanan tidak ditemukan.',
                    ]);
                }

                if (
                    $idUmkm !== null &&
                    (int) $pemilik !== (int) $idUmkm
                ) {
                    throw ValidationException::withMessages([
                        "baris.$index.id_umkm" =>
                            'UMKM tidak sesuai dengan pemilik sub-pesanan.',
                    ]);
                }
            }

            $hasil[] = [
                'kode_akun' => $kodeAkun,
                'nama_akun' => self::AKUN[$kodeAkun],
                'id_umkm' => $idUmkm,
                'id_sub_pesanan' => $idSub !== null
                    ? (int) $idSub
                    : null,
                'debit' => $debit,
                'kredit' => $kredit,
                'keterangan' => $item['keterangan'] ?? null,
            ];
        }

        if ($totalDebit !== $totalKredit) {
            throw ValidationException::withMessages([
                'baris' =>
                    'Jurnal tidak seimbang. Total debit harus sama dengan kredit.',
            ]);
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalisasi detail untuk perbandingan idempotensi
    |--------------------------------------------------------------------------
    */

    private function normalisasiDetailTersimpan(
        LedgerJurnal $jurnal
    ): array {
        $hasil = [];

        foreach ($jurnal->entries as $item) {
            $hasil[] = [
                'kode_akun' => $item->kode_akun,
                'id_umkm' => $item->id_umkm !== null
                    ? (int) $item->id_umkm
                    : null,
                'id_sub_pesanan' => $item->id_sub_pesanan !== null
                    ? (int) $item->id_sub_pesanan
                    : null,
                'debit' => $this->keSen($item->debit),
                'kredit' => $this->keSen($item->kredit),
                'keterangan' => $item->keterangan,
            ];
        }

        $this->urutkanDetail($hasil);

        return $hasil;
    }

    private function normalisasiDetailBaru(array $baris): array
    {
        $hasil = [];

        foreach ($baris as $item) {
            $hasil[] = [
                'kode_akun' => $item['kode_akun'],
                'id_umkm' => $item['id_umkm'],
                'id_sub_pesanan' => $item['id_sub_pesanan'],
                'debit' => $item['debit'],
                'kredit' => $item['kredit'],
                'keterangan' => $item['keterangan'],
            ];
        }

        $this->urutkanDetail($hasil);

        return $hasil;
    }

    private function urutkanDetail(array &$detail): void
    {
        usort($detail, function ($a, $b) {
            return strcmp(
                json_encode($a),
                json_encode($b)
            );
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Membandingkan jurnal lama dengan request baru
    |--------------------------------------------------------------------------
    */

    private function payloadJurnalSama(
        LedgerJurnal $jurnalLama,
        array $data,
        array $barisBaru
    ): bool {
        $headerBaru = [
            'kode_jurnal' => $data['kode_jurnal'],
            'jenis_transaksi' => $data['jenis_transaksi'],
            'sumber_tipe' => $data['sumber_tipe'] ?? null,
            'sumber_id' => $data['sumber_id'] ?? null,
            'id_sub_pesanan' => $data['id_sub_pesanan'] ?? null,
            'id_pengguna' => $data['id_pengguna'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
        ];

        $headerLama = [
            'kode_jurnal' => $jurnalLama->kode_jurnal,
            'jenis_transaksi' => $jurnalLama->jenis_transaksi,
            'sumber_tipe' => $jurnalLama->sumber_tipe,
            'sumber_id' => $jurnalLama->sumber_id,
            'id_sub_pesanan' => $jurnalLama->id_sub_pesanan,
            'id_pengguna' => $jurnalLama->id_pengguna,
            'keterangan' => $jurnalLama->keterangan,
        ];

        foreach ([
            'sumber_id',
            'id_sub_pesanan',
            'id_pengguna',
        ] as $kolom) {
            $headerBaru[$kolom] = $headerBaru[$kolom] !== null
                ? (int) $headerBaru[$kolom]
                : null;

            $headerLama[$kolom] = $headerLama[$kolom] !== null
                ? (int) $headerLama[$kolom]
                : null;
        }

        return $headerBaru === $headerLama
            && $this->normalisasiDetailBaru($barisBaru)
                === $this->normalisasiDetailTersimpan($jurnalLama);
    }

    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan kunci idempotensi
    |--------------------------------------------------------------------------
    */

    private function ambilJurnalIdempoten(
        string $kunci,
        array $data,
        array $baris
    ): ?LedgerJurnal {
        $existing = LedgerJurnal::with('entries')
            ->where('kunci_idempotensi', $kunci)
            ->first();

        if (!$existing) {
            return null;
        }

        if (!$this->payloadJurnalSama($existing, $data, $baris)) {
            throw ValidationException::withMessages([
                'kunci_idempotensi' =>
                    'Kunci idempotensi sudah digunakan untuk jurnal dengan isi berbeda.',
            ]);
        }

        return $existing;
    }

    /*
    |--------------------------------------------------------------------------
    | Menentukan ID UMKM untuk audit log
    |--------------------------------------------------------------------------
    */

    private function tentukanIdUmkmAudit(array $baris): ?int
    {
        $daftarUmkm = [];

        foreach ($baris as $item) {
            if ($item['id_umkm'] !== null) {
                $daftarUmkm[] = (int) $item['id_umkm'];
            }
        }

        $daftarUmkm = array_values(array_unique($daftarUmkm));

        return count($daftarUmkm) === 1
            ? $daftarUmkm[0]
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | Pencatatan Jurnal
    |--------------------------------------------------------------------------
    */

    public function catat(array $data): LedgerJurnal
    {
        $barisMentah = $data['baris'] ?? [];

        if (!is_array($barisMentah) || count($barisMentah) < 2) {
            throw ValidationException::withMessages([
                'baris' => 'Jurnal minimal memiliki dua baris.',
            ]);
        }

        if (
            empty($data['kode_jurnal']) ||
            empty($data['jenis_transaksi']) ||
            empty($data['kunci_idempotensi'])
        ) {
            throw ValidationException::withMessages([
                'jurnal' =>
                    'Kode, jenis, dan kunci idempotensi wajib diisi.',
            ]);
        }

        /*
         * Validasi dan normalisasi seluruh baris sebelum transaksi database.
         */
        $baris = $this->normalisasiBaris($barisMentah, $data);

        try {
            return DB::transaction(function () use ($data, $baris) {

                /*
                |--------------------------------------------------------------------------
                | Periksa idempotensi sebelum insert
                |--------------------------------------------------------------------------
                */

                $existing = $this->ambilJurnalIdempoten(
                    $data['kunci_idempotensi'],
                    $data,
                    $baris
                );

                if ($existing) {
                    return $existing;
                }

                /*
                |--------------------------------------------------------------------------
                | Validasi pengguna pencatat
                |--------------------------------------------------------------------------
                */

                $pengguna = null;

                if (!empty($data['id_pengguna'])) {
                    $pengguna = DB::table('pengguna')
                        ->where('id_pengguna', $data['id_pengguna'])
                        ->first();

                    if (!$pengguna) {
                        throw ValidationException::withMessages([
                            'id_pengguna' =>
                                'Pengguna pencatat tidak ditemukan.',
                        ]);
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | Simpan jurnal utama
                |--------------------------------------------------------------------------
                */

                $jurnal = LedgerJurnal::create([
                    'kode_jurnal' => $data['kode_jurnal'],
                    'jenis_transaksi' => $data['jenis_transaksi'],
                    'sumber_tipe' => $data['sumber_tipe'] ?? null,
                    'sumber_id' => $data['sumber_id'] ?? null,
                    'kunci_idempotensi' => $data['kunci_idempotensi'],
                    'id_sub_pesanan' => $data['id_sub_pesanan'] ?? null,
                    'id_pengguna' => $data['id_pengguna'] ?? null,
                    'keterangan' => $data['keterangan'] ?? null,
                    'dicatat_pada' => now(),
                ]);

                /*
                |--------------------------------------------------------------------------
                | Simpan detail jurnal
                |--------------------------------------------------------------------------
                */

                foreach ($baris as $item) {
                    DB::table('ledger_entries')->insert([
                        'id_ledger_jurnal' => $jurnal->id_ledger_jurnal,
                        'kode_akun' => $item['kode_akun'],
                        'nama_akun' => $item['nama_akun'],
                        'id_umkm' => $item['id_umkm'],
                        'id_sub_pesanan' => $item['id_sub_pesanan'],
                        'debit' => $this->formatNominal($item['debit']),
                        'kredit' => $this->formatNominal($item['kredit']),
                        'keterangan' => $item['keterangan'],
                        'dicatat_pada' => now(),
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Catat aktivitas ke audit_logs
                |--------------------------------------------------------------------------
                */

                if ($pengguna) {
                    DB::table('audit_logs')->insert([
                        'id_pengguna' => $pengguna->id_pengguna,
                        'peran' => $pengguna->peran,
                        'id_umkm' => $this->tentukanIdUmkmAudit($baris),
                        'aksi' => 'LEDGER_POSTED',
                        'nama_entitas' => 'ledger_jurnals',
                        'id_entitas' => $jurnal->id_ledger_jurnal,
                        'data_sebelum' => null,
                        'data_sesudah' => json_encode([
                            'kode_jurnal' => $jurnal->kode_jurnal,
                            'jenis_transaksi' => $jurnal->jenis_transaksi,
                            'jumlah_baris' => count($baris),
                        ]),
                        'ip_address' => request()?->ip(),
                        'dibuat_pada' => now(),
                    ]);
                }

                return $jurnal->load('entries');

            }, 3);

        } catch (QueryException $exception) {
            /*
             * Jika dua request bersamaan menggunakan kunci yang sama,
             * ambil jurnal yang berhasil dibuat request lainnya.
             */
            $sqlState = (string) (
                $exception->errorInfo[0] ?? $exception->getCode()
            );

            if (in_array($sqlState, ['23000', '23505'], true)) {
                $existing = $this->ambilJurnalIdempoten(
                    $data['kunci_idempotensi'],
                    $data,
                    $baris
                );

                if ($existing) {
                    return $existing;
                }
            }

            throw $exception;
        }
    }
}
