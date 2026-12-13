<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE umkm
                MODIFY status ENUM(
                    'AKTIF',
                    'NONAKTIF',
                    'MENUNGGU_VERIFIKASI',
                    'DITOLAK'
                ) NOT NULL DEFAULT 'AKTIF'
            ");
        }
    }

    public function down(): void
    {
        // Jangan menghapus status baru jika masih digunakan.
        // Kembalikan migration ini hanya setelah data baru ditangani.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE umkm
                MODIFY status ENUM(
                    'AKTIF',
                    'NONAKTIF'
                ) NOT NULL
            ");
        }
    }
};
