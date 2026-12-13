<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan status verifikasi tanpa mengubah
        // data UMKM yang sudah tersimpan.
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE umkm
                MODIFY status ENUM(
                    'AKTIF',
                    'NONAKTIF',
                    'MENUNGGU_VERIFIKASI',
                    'DITOLAK'
                ) NOT NULL
            ");
        }
    }

    public function down(): void
    {
        // Sebelum menghapus pilihan status baru,
        // ubah status baru menjadi NONAKTIF agar
        // tidak ada data yang kehilangan nilai status.
        DB::table('umkm')
            ->whereIn('status', [
                'MENUNGGU_VERIFIKASI',
                'DITOLAK',
            ])
            ->update([
                'status' => 'NONAKTIF',
            ]);

        // Kembalikan enum ke pilihan awal.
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
