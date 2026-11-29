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

        // 4. Jika kolom lama masih tersedia,
        // pindahkan relasi pembayaran ke pesanan induk.
        if ($hasOldColumn) {
            if (!Schema::hasTable('sub_pesanan')) {
                throw new RuntimeException(
                    'Tabel sub_pesanan tidak ditemukan.'
                );
            }

            DB::statement("
                UPDATE pembayaran AS p
                INNER JOIN sub_pesanan AS sp
                    ON sp.id_sub_pesanan = p.id_sub_pesanan
                SET p.id_pesanan = sp.id_pesanan
                WHERE p.id_pesanan IS NULL
            ");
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
        $column = DB::selectOne("
            SELECT IS_NULLABLE
            FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'pembayaran'
              AND COLUMN_NAME = 'id_pesanan'
        ");

        if ($column && $column->IS_NULLABLE === 'YES') {
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->unsignedInteger('id_pesanan')
                    ->nullable(false)
                    ->change();
            });
        }

        // 9. Hapus foreign key lama jika masih tersedia.
        if ($hasOldColumn) {
            $oldForeignKeys = DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'pembayaran'
                  AND COLUMN_NAME = 'id_sub_pesanan'
                  AND REFERENCED_TABLE_NAME IS NOT NULL
            ");

            foreach ($oldForeignKeys as $foreignKey) {
                Schema::table('pembayaran', function (Blueprint $table) use ($foreignKey) {
                    $table->dropForeign($foreignKey->CONSTRAINT_NAME);
                });
            }

            // Hapus kolom lama setelah relasi dipindahkan.
            Schema::table('pembayaran', function (Blueprint $table) {
                $table->dropColumn('id_sub_pesanan');
            });
        }

        // 10. Periksa apakah unique index sudah tersedia.
        $uniqueIndex = DB::selectOne("
            SELECT INDEX_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'pembayaran'
            GROUP BY INDEX_NAME
            HAVING COUNT(*) = 1
            AND SUM(
                CASE
                    WHEN COLUMN_NAME = 'id_pesanan'
                        AND NON_UNIQUE = 0
                    THEN 1
                    ELSE 0
                END
            ) = 1
        ");

        // 11. Periksa apakah foreign key baru sudah tersedia.
        $foreignKeyExists = DB::selectOne("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'pembayaran'
              AND COLUMN_NAME = 'id_pesanan'
              AND REFERENCED_TABLE_NAME = 'pesanan'
              AND REFERENCED_COLUMN_NAME = 'id_pesanan'
        ");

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
        if (DB::table('pembayaran')->exists()) {
            throw new RuntimeException(
                'Rollback dibatalkan: tabel pembayaran masih berisi data. '
                . 'Pemetaan kembali ke id_sub_pesanan tidak dapat '
                . 'dilakukan secara aman.'
            );
        }

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropForeign(
                'pembayaran_id_pesanan_foreign'
            );

            $table->dropUnique(
                'pembayaran_id_pesanan_unique'
            );

            $table->dropColumn('id_pesanan');

            $table->unsignedInteger('id_sub_pesanan')
                ->after('id_pembayaran');

            $table->foreign(
                'id_sub_pesanan',
                'pembayaran_id_sub_pesanan_foreign'
            )
                ->references('id_sub_pesanan')
                ->on('sub_pesanan');
        });
    }
};
