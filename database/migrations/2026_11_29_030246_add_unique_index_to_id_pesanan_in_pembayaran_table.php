<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan kolom id_pesanan tersedia
        if (!Schema::hasColumn('pembayaran', 'id_pesanan')) {
            throw new RuntimeException(
                'Kolom id_pesanan tidak ditemukan pada tabel pembayaran.'
            );
        }

        // Periksa UNIQUE index dengan API Schema agar kompatibel
        // dengan MySQL maupun SQLite pada lingkungan pengujian.
        $hasUniqueIndex = collect(Schema::getIndexes('pembayaran'))
            ->contains(function (array $index): bool {
                return ($index['unique'] ?? false) === true
                    && ($index['columns'] ?? []) === ['id_pesanan'];
            });

        if ($hasUniqueIndex) {
            return;
        }

        // Pastikan tidak terdapat id_pesanan duplikat
        $duplicate = DB::selectOne("
            SELECT id_pesanan
            FROM pembayaran
            GROUP BY id_pesanan
            HAVING COUNT(*) > 1
            LIMIT 1
        ");

        if ($duplicate) {
            throw new RuntimeException(
                'Terdapat id_pesanan duplikat. UNIQUE index tidak dapat dibuat.'
            );
        }

        // Tambahkan UNIQUE index
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->unique(
                'id_pesanan',
                'pembayaran_id_pesanan_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropUnique('pembayaran_id_pesanan_unique');
        });
    }
};
