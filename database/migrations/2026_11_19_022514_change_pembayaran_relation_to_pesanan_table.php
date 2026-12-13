<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mengubah relasi pembayaran dari sub_pesanan
     * menjadi pesanan utama.
     */
    public function up(): void
    {
        // 1. Pastikan tabel tersedia.
        if (
            !Schema::hasTable('pembayaran') ||
            !Schema::hasTable('pesanan')
        ) {
            throw new RuntimeException(
                'Tabel pembayaran atau pesanan tidak ditemukan.'
            );
        }

        // 2. Periksa kolom relasi lama dan baru.
        $hasOldColumn = Schema::hasColumn(
            'pembayaran',
            'id_sub_pesanan'
        );

        $hasNewColumn = Schema::hasColumn(
            'pembayaran',
            'id_pesanan'
        );

        if (!$hasOldColumn && !$hasNewColumn) {
            throw new RuntimeException(
                'Kolom id_sub_pesanan maupun id_pesanan tidak ditemukan.'
            );
        }

        // 3. Jika id_pesanan belum tersedia, buat sementara nullable.
        if (!$hasNewColumn) {
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->unsignedInteger('id_pesanan')
                    ->nullable()
                    ->after('id_pembayaran');
            });
        }

        // 4. Pindahkan relasi pembayaran ke pesanan induk.
        if ($hasOldColumn) {
            if (!Schema::hasTable('sub_pesanan')) {
                throw new RuntimeException(
                    'Tabel sub_pesanan tidak ditemukan.'
                );
            }

            $payments = DB::table('pembayaran as p')
                ->join(
                    'sub_pesanan as sp',
                    'sp.id_sub_pesanan',
                    '=',
                    'p.id_sub_pesanan'
                )
                ->whereNull('p.id_pesanan')
                ->select(
                    'p.id_pembayaran',
                    'sp.id_pesanan'
                )
                ->get();

            foreach ($payments as $payment) {
                DB::table('pembayaran')
                    ->where(
                        'id_pembayaran',
                        $payment->id_pembayaran
                    )
                    ->update([
                        'id_pesanan' => $payment->id_pesanan,
                    ]);
            }
        }

        // 5. Pastikan tidak ada id_pesanan yang NULL.
        $nullCount = DB::table('pembayaran')
            ->whereNull('id_pesanan')
            ->count();

        if ($nullCount > 0) {
            throw new RuntimeException(
                "Ditemukan {$nullCount} pembayaran tanpa id_pesanan. "
                . 'Periksa data sebelum melanjutkan migration.'
            );
        }

        // 6. Pastikan seluruh id_pesanan mempunyai induk.
        $orphanCount = DB::table('pembayaran as p')
            ->leftJoin(
                'pesanan as ps',
                'ps.id_pesanan',
                '=',
                'p.id_pesanan'
            )
            ->whereNull('ps.id_pesanan')
            ->count();

        if ($orphanCount > 0) {
            throw new RuntimeException(
                "Ditemukan {$orphanCount} pembayaran yang tidak "
                . 'memiliki pesanan induk. Periksa data terlebih dahulu.'
            );
        }

        // 7. Pastikan satu pesanan tidak memiliki pembayaran ganda.
        $duplicateCount = DB::table('pembayaran')
            ->select('id_pesanan')
            ->groupBy('id_pesanan')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        if ($duplicateCount > 0) {
            throw new RuntimeException(
                "Ditemukan {$duplicateCount} pesanan dengan pembayaran "
                . 'ganda. Unique index tidak dapat ditambahkan.'
            );
        }

        // 8. Ubah id_pesanan menjadi NOT NULL jika masih nullable.
        $columns = Schema::getColumns('pembayaran');

        $paymentColumn = collect($columns)
            ->firstWhere('name', 'id_pesanan');

        if ($paymentColumn && $paymentColumn['nullable']) {
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->unsignedInteger('id_pesanan')
                    ->nullable(false)
                    ->change();
            });
        }

        // 9. Hapus foreign key lama jika masih tersedia.
        if ($hasOldColumn) {
            $foreignKeys = Schema::getForeignKeys('pembayaran');

            foreach ($foreignKeys as $foreignKey) {
                if (
                    in_array(
                        'id_sub_pesanan',
                        $foreignKey['columns']
                    )
                ) {
                    Schema::table('pembayaran', function (Blueprint $table) use ($foreignKey) {
                        // Gunakan nama kolom agar kompatibel dengan SQLite.
                        $table->dropForeign($foreignKey['columns']);
                    });
                }
            }

            // Hapus kolom lama setelah foreign key dihapus.
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->dropColumn('id_sub_pesanan');
            });
        }

        // 10. Periksa apakah foreign key baru sudah tersedia.
        $foreignKeys = Schema::getForeignKeys('pembayaran');

        $foreignKeyExists = collect($foreignKeys)->contains(
            function ($foreignKey) {
                return in_array(
                    'id_pesanan',
                    $foreignKey['columns']
                )
                    && $foreignKey['foreign_table'] === 'pesanan'
                    && in_array(
                        'id_pesanan',
                        $foreignKey['foreign_columns']
                    );
            }
        );

        if (!$foreignKeyExists) {
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->foreign(
                    'id_pesanan',
                    'pembayaran_id_pesanan_foreign'
                )
                    ->references('id_pesanan')
                    ->on('pesanan')
                    ->onDelete('cascade');
            });
        }
    }

    /**
     * Mengembalikan struktur lama.
     *
     * Rollback hanya diperbolehkan jika tabel pembayaran kosong,
     * karena relasi satu pembayaran ke satu pesanan induk tidak
     * dapat dipetakan kembali secara pasti ke satu sub_pesanan.
     */
    public function down(): void
    {
        if (
            Schema::hasTable('pembayaran') &&
            DB::table('pembayaran')->exists()
        ) {
            throw new RuntimeException(
                'Rollback dibatalkan: tabel pembayaran masih berisi data. '
                . 'Pemetaan kembali ke id_sub_pesanan tidak dapat '
                . 'dilakukan secara aman.'
            );
        }

        if (!Schema::hasTable('pembayaran')) {
            return;
        }

        $foreignKeys = Schema::getForeignKeys('pembayaran');

        foreach ($foreignKeys as $foreignKey) {
            if (
                in_array('id_pesanan', $foreignKey['columns'])
                && $foreignKey['foreign_table'] === 'pesanan'
            ) {
                Schema::table('pembayaran', function (Blueprint $table) use ($foreignKey) {
                    // Gunakan nama kolom agar kompatibel dengan SQLite.
                    $table->dropForeign($foreignKey['columns']);
                });
            }
        }

        // Hapus unique index jika tersedia.
        $indexes = Schema::getIndexes('pembayaran');

        foreach ($indexes as $index) {
            if (
                ($index['unique'] ?? false)
                && ($index['columns'] ?? []) === ['id_pesanan']
            ) {
                Schema::table('pembayaran', function (Blueprint $table) use ($index) {
                    $table->dropUnique($index['name']);
                });
            }
        }

        Schema::table('pembayaran', function (Blueprint $table) {
            if (Schema::hasColumn('pembayaran', 'id_pesanan')) {
                $table->dropColumn('id_pesanan');
            }

            if (!Schema::hasColumn('pembayaran', 'id_sub_pesanan')) {
                $table->unsignedInteger('id_sub_pesanan')
                    ->after('id_pembayaran');

                $table->foreign(
                    'id_sub_pesanan',
                    'pembayaran_id_sub_pesanan_foreign'
                )
                    ->references('id_sub_pesanan')
                    ->on('sub_pesanan');
            }
        });
    }
};
