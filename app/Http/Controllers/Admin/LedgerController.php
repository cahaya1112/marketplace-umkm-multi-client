<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MenuSuperAdmin;
use App\Modules\Umkm\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class LedgerController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Validasi filter
        |--------------------------------------------------------------------------
        */

        $filters = $request->validate([
            'umkm' => ['nullable', 'integer', 'exists:umkm,id_umkm'],
            'akun' => [
                'nullable',
                'in:KAS_MARKETPLACE,UTANG_UMKM,DANA_DITAHAN_UMKM,PENDAPATAN_KOMISI,BEBAN_REFUND',
            ],
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:dari',
            ],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | 2. Daftar UMKM
        |--------------------------------------------------------------------------
        */

        $daftarUmkm = Umkm::query()
            ->orderBy('nama')
            ->get(['id_umkm', 'nama']);

        /*
        |--------------------------------------------------------------------------
        | 3. Persiapan tanggal periode
        |--------------------------------------------------------------------------
        */

        $tanggalMulai = !empty($filters['dari'])
            ? $filters['dari'] . ' 00:00:00'
            : null;

        $tanggalAkhirEksklusif = !empty($filters['sampai'])
            ? Carbon::parse($filters['sampai'])
                ->addDay()
                ->startOfDay()
                ->toDateTimeString()
            : null;

        /*
        |--------------------------------------------------------------------------
        | 4. Fungsi agregasi saldo SQL
        |--------------------------------------------------------------------------
        |
        | Saldo awal  : seluruh transaksi sebelum tanggal mulai.
        | Mutasi      : transaksi sejak tanggal mulai.
        | Saldo akhir : seluruh transaksi sampai batas akhir periode.
        |
        | Jika tanggal mulai kosong, saldo awal = 0 dan seluruh transaksi
        | sampai batas akhir dihitung sebagai mutasi.
        */

        $buatRingkasanScope = function (
            array $akun,
            string $scope
        ) use (
            $filters,
            $tanggalMulai,
            $tanggalAkhirEksklusif
        ) {
            $query = DB::table('ledger_entries as le')
                ->join(
                    'ledger_jurnals as lj',
                    'lj.id_ledger_jurnal',
                    '=',
                    'le.id_ledger_jurnal'
                )
                ->whereIn('le.kode_akun', $akun);

            // Pisahkan transaksi global marketplace dan transaksi UMKM.
            if ($scope === 'global') {
                $query->whereNull('le.id_umkm');
            } else {
                if (!empty($filters['umkm'])) {
                    $query->where(
                        'le.id_umkm',
                        $filters['umkm']
                    );
                } else {
                    $query->whereNotNull('le.id_umkm');
                }
            }

            // Batas akhir berlaku untuk saldo awal, mutasi, dan saldo akhir.
            if ($tanggalAkhirEksklusif !== null) {
                $query->where(
                    'lj.dicatat_pada',
                    '<',
                    $tanggalAkhirEksklusif
                );
            }

            /*
             * Konfigurasi saldo normal setiap akun.
             * debit  = debit - kredit
             * kredit = kredit - debit
             */

            $konfigurasiAkun = [
                'KAS_MARKETPLACE' => [
                    'saldo_normal' => 'debit',
                    'prefix' => 'kas_marketplace',
                ],
                'UTANG_UMKM' => [
                    'saldo_normal' => 'kredit',
                    'prefix' => 'saldo_umkm',
                ],
                'DANA_DITAHAN_UMKM' => [
                    'saldo_normal' => 'kredit',
                    'prefix' => 'dana_ditahan',
                ],
                'PENDAPATAN_KOMISI' => [
                    'saldo_normal' => 'kredit',
                    'prefix' => 'pendapatan_komisi',
                ],
                'BEBAN_REFUND' => [
                    'saldo_normal' => 'debit',
                    'prefix' => 'beban_refund',
                ],
            ];

            $hasil = [];

            foreach ($akun as $kodeAkun) {
                $config = $konfigurasiAkun[$kodeAkun];

                $prefix = $config['prefix'];

                $nilai = $config['saldo_normal'] === 'debit'
                    ? '(le.debit - le.kredit)'
                    : '(le.kredit - le.debit)';

                // Saldo awal.
                if ($tanggalMulai !== null) {
                    $query->selectRaw(
                        "
                        COALESCE(
                            SUM(
                                CASE
                                    WHEN le.kode_akun = ?
                                     AND lj.dicatat_pada < ?
                                    THEN {$nilai}
                                    ELSE 0
                                END
                            ), 0
                        ) AS {$prefix}_awal
                        ",
                        [$kodeAkun, $tanggalMulai]
                    );
                } else {
                    $query->selectRaw(
                        "0 AS {$prefix}_awal"
                    );
                }

                // Mutasi periode.
                if ($tanggalMulai !== null) {
                    $query->selectRaw(
                        "
                        COALESCE(
                            SUM(
                                CASE
                                    WHEN le.kode_akun = ?
                                     AND lj.dicatat_pada >= ?
                                    THEN {$nilai}
                                    ELSE 0
                                END
                            ), 0
                        ) AS {$prefix}_mutasi
                        ",
                        [$kodeAkun, $tanggalMulai]
                    );
                } else {
                    $query->selectRaw(
                        "
                        COALESCE(
                            SUM(
                                CASE
                                    WHEN le.kode_akun = ?
                                    THEN {$nilai}
                                    ELSE 0
                                END
                            ), 0
                        ) AS {$prefix}_mutasi
                        ",
                        [$kodeAkun]
                    );
                }

                // Saldo akhir.
                $query->selectRaw(
                    "
                    COALESCE(
                        SUM(
                            CASE
                                WHEN le.kode_akun = ?
                                THEN {$nilai}
                                ELSE 0
                            END
                        ), 0
                    ) AS {$prefix}_akhir
                    ",
                    [$kodeAkun]
                );
            }

            return $query->first();
        };

        /*
        |--------------------------------------------------------------------------
        | 5. Ringkasan global marketplace
        |--------------------------------------------------------------------------
        |
        | Tidak difilter berdasarkan UMKM.
        | Hanya mengambil entry global dengan id_umkm NULL.
        */

        $ringkasanGlobal = $buatRingkasanScope(
            [
                'KAS_MARKETPLACE',
                'PENDAPATAN_KOMISI',
            ],
            'global'
        );

        /*
        |--------------------------------------------------------------------------
        | 6. Ringkasan UMKM
        |--------------------------------------------------------------------------
        |
        | Jika UMKM dipilih, hanya entry milik UMKM tersebut.
        | Jika tidak, seluruh entry UMKM dihitung.
        */

        $ringkasanUmkm = $buatRingkasanScope(
            [
                'UTANG_UMKM',
                'DANA_DITAHAN_UMKM',
                'BEBAN_REFUND',
            ],
            'umkm'
        );

        /*
        |--------------------------------------------------------------------------
        | 7. Gabungkan hasil agregasi SQL
        |--------------------------------------------------------------------------
        |
        | Yang digabung hanya hasil agregasi, bukan transaksi mentah.
        */

        $ringkasan = new \stdClass();

        $mappingRingkasan = [
            'kas_marketplace' => $ringkasanGlobal,
            'pendapatan_komisi' => $ringkasanGlobal,
            'saldo_umkm' => $ringkasanUmkm,
            'dana_ditahan' => $ringkasanUmkm,
            'beban_refund' => $ringkasanUmkm,
        ];

        foreach ($mappingRingkasan as $prefix => $sumber) {
            $ringkasan->{$prefix . '_awal'} =
                $sumber->{$prefix . '_awal'} ?? 0;

            $ringkasan->{$prefix . '_mutasi'} =
                $sumber->{$prefix . '_mutasi'} ?? 0;

            $ringkasan->{$prefix . '_akhir'} =
                $sumber->{$prefix . '_akhir'} ?? 0;

            // Properti lama dipertahankan untuk kompatibilitas Blade.
            $ringkasan->{$prefix} =
                $ringkasan->{$prefix . '_akhir'};
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Query riwayat jurnal
        |--------------------------------------------------------------------------
        */

        $riwayatQuery = DB::table('ledger_entries as le')
            ->join(
                'ledger_jurnals as lj',
                'lj.id_ledger_jurnal',
                '=',
                'le.id_ledger_jurnal'
            )
            ->leftJoin(
                'umkm as u',
                'u.id_umkm',
                '=',
                'le.id_umkm'
            )
            ->select([
                'le.id_ledger_entry',
                'le.kode_akun',
                'le.nama_akun',
                'le.debit',
                'le.kredit',
                'le.keterangan as keterangan_entry',
                'le.id_umkm',
                'u.nama as nama_umkm',
                'lj.id_ledger_jurnal',
                'lj.kode_jurnal',
                'lj.jenis_transaksi',
                'lj.keterangan as keterangan_jurnal',
                'lj.dicatat_pada',
            ]);

        // Filter UMKM pada riwayat hanya menampilkan entry UMKM tersebut.
        if (!empty($filters['umkm'])) {
            $riwayatQuery->where(
                'le.id_umkm',
                $filters['umkm']
            );
        }

        if (!empty($filters['dari'])) {
            $riwayatQuery->where(
                'lj.dicatat_pada',
                '>=',
                $tanggalMulai
            );
        }

        if ($tanggalAkhirEksklusif !== null) {
            $riwayatQuery->where(
                'lj.dicatat_pada',
                '<',
                $tanggalAkhirEksklusif
            );
        }

        if (!empty($filters['akun'])) {
            $riwayatQuery->where(
                'le.kode_akun',
                $filters['akun']
            );
        }

        if (!empty($filters['q'])) {
            $kataKunci = $filters['q'];

            $riwayatQuery->where(function ($query) use ($kataKunci) {
                $query->where(
                    'lj.kode_jurnal',
                    'like',
                    "%{$kataKunci}%"
                )
                ->orWhere(
                    'le.nama_akun',
                    'like',
                    "%{$kataKunci}%"
                )
                ->orWhere(
                    'lj.keterangan',
                    'like',
                    "%{$kataKunci}%"
                )
                ->orWhere(
                    'le.keterangan',
                    'like',
                    "%{$kataKunci}%"
                );
            });
        }

        $riwayat = $riwayatQuery
            ->orderByDesc('lj.dicatat_pada')
            ->orderByDesc('le.id_ledger_entry')
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | 9. Data halaman
        |--------------------------------------------------------------------------
        */

        $menu = MenuSuperAdmin::buat('ledger');

        $brandSub = 'Super Admin';

        $daftarAkun = [
            'KAS_MARKETPLACE' => 'Kas Marketplace',
            'UTANG_UMKM' => 'Saldo UMKM Tersedia',
            'DANA_DITAHAN_UMKM' => 'Dana Ditahan',
            'PENDAPATAN_KOMISI' => 'Pendapatan Komisi',
            'BEBAN_REFUND' => 'Beban Refund',
        ];

        return view('admin.ledger', compact(
            'menu',
            'brandSub',
            'ringkasan',
            'daftarUmkm',
            'daftarAkun',
            'riwayat',
            'filters'
        ));
    }
}
