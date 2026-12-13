<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Tabel Ledger Jurnals
        |--------------------------------------------------------------------------
        | Menyimpan identitas transaksi keuangan.
        */

        Schema::create('ledger_jurnals', function (Blueprint $table) {
            $table->bigIncrements('id_ledger_jurnal');

            $table->string('kode_jurnal', 50)->unique();

            // Contoh: PENJUALAN, SETTLEMENT, HOLD,
            // RELEASE, KOMISI, REFUND, KOREKSI.
            $table->string('jenis_transaksi', 50);

            // Sumber transaksi untuk integrasi modul lain.
            $table->string('sumber_tipe', 50)->nullable();
            $table->unsignedBigInteger('sumber_id')->nullable();

            // Mencegah transaksi yang sama dicatat dua kali.
            $table->string('kunci_idempotensi', 100)
                ->nullable()
                ->unique();

            // Referensi sub-pesanan jika transaksi berkaitan
            // dengan transaksi penjualan UMKM.
            $table->unsignedInteger('id_sub_pesanan')->nullable();

            // Pengguna yang mencatat transaksi.
            // NULL diperbolehkan untuk pencatatan otomatis sistem.
            $table->unsignedInteger('id_pengguna')->nullable();

            $table->text('keterangan')->nullable();

            $table->dateTime('dicatat_pada')->useCurrent();

            $table->index(
                ['sumber_tipe', 'sumber_id'],
                'ledger_jurnals_sumber_index'
            );

            $table->index(
                ['jenis_transaksi', 'dicatat_pada'],
                'ledger_jurnals_jenis_tanggal_index'
            );

            $table->foreign('id_sub_pesanan')
                ->references('id_sub_pesanan')
                ->on('sub_pesanan')
                ->onDelete('restrict');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onDelete('restrict');
        });


        /*
        |--------------------------------------------------------------------------
        | 2. Tabel Ledger Entries
        |--------------------------------------------------------------------------
        | Menyimpan rincian debit dan kredit setiap jurnal.
        */

        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->bigIncrements('id_ledger_entry');

            $table->unsignedBigInteger('id_ledger_jurnal');

            // Snapshot identitas akun saat transaksi dicatat.
            $table->string('kode_akun', 50);
            $table->string('nama_akun', 100);

            // UMKM yang memiliki transaksi.
            // NULL untuk akun umum marketplace.
            $table->unsignedInteger('id_umkm')->nullable();

            $table->unsignedInteger('id_sub_pesanan')->nullable();

            // Nilai uang menggunakan DECIMAL agar presisi.
            $table->decimal('debit', 18, 2)->default(0);
            $table->decimal('kredit', 18, 2)->default(0);

            $table->text('keterangan')->nullable();

            $table->dateTime('dicatat_pada')->useCurrent();

            $table->index(
                ['kode_akun', 'id_umkm'],
                'ledger_entries_akun_umkm_index'
            );

            $table->index(
                'id_sub_pesanan',
                'ledger_entries_sub_pesanan_index'
            );

            $table->foreign('id_ledger_jurnal')
                ->references('id_ledger_jurnal')
                ->on('ledger_jurnals')
                ->onDelete('restrict');

            $table->foreign('id_umkm')
                ->references('id_umkm')
                ->on('umkm')
                ->onDelete('restrict');

            $table->foreign('id_sub_pesanan')
                ->references('id_sub_pesanan')
                ->on('sub_pesanan')
                ->onDelete('restrict');
        });


        /*
        |--------------------------------------------------------------------------
        | 3. Proteksi Database: Jurnal Tidak Boleh Diubah
        |--------------------------------------------------------------------------
        | Trigger ini ditujukan untuk MySQL/MariaDB.
        | Semua koreksi harus dicatat sebagai jurnal baru.
        */

        // Sintaks SIGNAL di bawah khusus MySQL/MariaDB. Pada SQLite,
        // perlindungan perubahan jurnal tetap dilakukan oleh model LedgerJurnal
        // dan service aplikasi agar migration/testing tetap dapat dijalankan.
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared("
                CREATE TRIGGER ledger_jurnals_no_update
                BEFORE UPDATE ON ledger_jurnals
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Jurnal ledger tidak boleh diubah. Buat jurnal koreksi.'
            ");

            DB::unprepared("
                CREATE TRIGGER ledger_jurnals_no_delete
                BEFORE DELETE ON ledger_jurnals
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Jurnal ledger tidak boleh dihapus.'
            ");

            DB::unprepared("
                CREATE TRIGGER ledger_entries_no_update
                BEFORE UPDATE ON ledger_entries
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Detail ledger tidak boleh diubah. Buat jurnal koreksi.'
            ");

            DB::unprepared("
                CREATE TRIGGER ledger_entries_no_delete
                BEFORE DELETE ON ledger_entries
                FOR EACH ROW
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Detail ledger tidak boleh dihapus.'
            ");
        }
    }

    public function down(): void
    {
        /*
        | Rollback struktur hanya untuk kebutuhan migration.
        | Jangan gunakan rollback pada database produksi
        | yang sudah berisi jurnal keuangan.
        */

        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS ledger_entries_no_update');
            DB::unprepared('DROP TRIGGER IF EXISTS ledger_entries_no_delete');
            DB::unprepared('DROP TRIGGER IF EXISTS ledger_jurnals_no_update');
            DB::unprepared('DROP TRIGGER IF EXISTS ledger_jurnals_no_delete');
        }

        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('ledger_jurnals');
    }
};
