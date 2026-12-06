<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Kolom profil tambahan di tabel pengguna (semua boleh kosong).
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (! Schema::hasColumn('pengguna', 'bio')) {
                $table->string('bio', 300)->nullable();
            }
            if (! Schema::hasColumn('pengguna', 'jenis_kelamin')) {
                $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            }
            if (! Schema::hasColumn('pengguna', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable();
            }
            if (! Schema::hasColumn('pengguna', 'foto_profil')) {
                $table->string('foto_profil')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            foreach (['bio', 'jenis_kelamin', 'tanggal_lahir', 'foto_profil'] as $kolom) {
                if (Schema::hasColumn('pengguna', $kolom)) {
                    $table->dropColumn($kolom);
                }
            }
        });
    }
};