<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_pencairan', function (Blueprint $table) {
            $table->bigIncrements('id_pengajuan_pencairan');
            $table->unsignedInteger('id_umkm');
            $table->decimal('nominal', 18, 2);
            $table->string('nama_bank', 100);
            $table->string('nomor_rekening', 50);
            $table->string('nama_pemilik_rekening', 150);
            $table->enum('status', ['DIAJUKAN', 'DISETUJUI', 'DITOLAK', 'DIBAYARKAN'])->default('DIAJUKAN');
            $table->text('catatan')->nullable();
            $table->unsignedInteger('diproses_oleh')->nullable();
            $table->dateTime('diajukan_pada');
            $table->dateTime('diproses_pada')->nullable();
            $table->dateTime('dibayarkan_pada')->nullable();
            $table->string('referensi_transfer', 100)->nullable();
            $table->timestamps();
            $table->index(['id_umkm', 'status']);
            $table->foreign('id_umkm')->references('id_umkm')->on('umkm')->onDelete('restrict');
            $table->foreign('diproses_oleh')->references('id_pengguna')->on('pengguna')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pencairan');
    }
};
