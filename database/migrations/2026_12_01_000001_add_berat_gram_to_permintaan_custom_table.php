<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Revisi SRS: berat produk setelah penyesuaian spesifikasi custom, ditetapkan UMKM.
// Boleh kosong: kalau kosong, berat standar produk (produk.berat_gram) yang dipakai.
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('permintaan_custom', 'berat_gram')) {
            Schema::table('permintaan_custom', function (Blueprint $table) {
                $table->unsignedInteger('berat_gram')->nullable()->after('harga_custom');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('permintaan_custom', 'berat_gram')) {
            Schema::table('permintaan_custom', function (Blueprint $table) {
                $table->dropColumn('berat_gram');
            });
        }
    }
};