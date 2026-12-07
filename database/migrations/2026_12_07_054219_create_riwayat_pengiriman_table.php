
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pengiriman', function (Blueprint $table) {
            $table->id('id_riwayat');

            $table->unsignedInteger('id_sub_pesanan');

            $table->string('status_pengiriman', 100);
            $table->text('keterangan')->nullable();
            $table->string('lokasi')->nullable();

            $table->dateTime('waktu_status');
            $table->string('sumber_data', 30)->default('MANUAL');

            $table->foreign('id_sub_pesanan')
                ->references('id_sub_pesanan')
                ->on('sub_pesanan')
                ->cascadeOnDelete();

            $table->index(['id_sub_pesanan', 'waktu_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pengiriman');
    }
};
