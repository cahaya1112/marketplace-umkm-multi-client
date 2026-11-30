<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Saat UMKM dihapus, catatan audit tetap disimpan (id_umkm menjadi NULL).
     * Isi lengkap UMKM yang dihapus tetap ada di kolom data_sebelum.
     */
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign(['id_umkm']);
            $table->foreign('id_umkm')
                ->references('id_umkm')
                ->on('umkm')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign(['id_umkm']);
            $table->foreign('id_umkm')
                ->references('id_umkm')
                ->on('umkm');
        });
    }
};