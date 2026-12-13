<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MidtransWebhookIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    private function buatPembayaran(string $status): string
    {
        $idPengguna = DB::table('pengguna')->insertGetId([
            'nama' => 'Pembeli Uji',
            'email' => 'pembeli-' . uniqid() . '@example.com',
            'kata_sandi' => bcrypt('password'),
            'peran' => 'PEMBELI',
        ], 'id_pengguna');

        $idAlamat = DB::table('alamat_pembeli')->insertGetId([
            'id_pengguna' => $idPengguna,
            'nama_penerima' => 'Pembeli Uji',
            'nomor_telepon' => '08123456789',
            'alamat_lengkap' => 'Alamat Pengujian',
            'id_wilayah_tujuan' => '3578',
            'kode_pos' => '68400',
        ], 'id_alamat');

        $idPesanan = DB::table('pesanan')->insertGetId([
            'id_pengguna' => $idPengguna,
            'id_alamat' => $idAlamat,
            'kode_pesanan' => 'ORD-' . strtoupper(uniqid()),
            'tanggal_pesanan' => now(),
        ], 'id_pesanan');

        DB::table('pembayaran')->insert([
            'id_pesanan' => $idPesanan,
            'order_id_gateway' => 'MID-' . strtoupper(uniqid()),
            'metode_pembayaran' => 'MIDTRANS',
            'jumlah_bayar' => 150000,
            'status_pembayaran' => $status,
        ]);

        return DB::table('pembayaran')
            ->where('id_pesanan', $idPesanan)
            ->value('order_id_gateway');
    }

    private function kirimNotifikasi(string $orderId, string $transactionStatus): void
    {
        $secret = 'testing-signature-secret';
        config(['services.midtrans.signature_secret_key' => $secret]);

        $statusCode = '201';
        $grossAmount = '150000.00';
        $signature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $secret
        );

        $this->postJson('/api/payments/midtrans/notification', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => $transactionStatus,
            'transaction_id' => 'TRX-TEST',
        ])->assertOk();
    }

    public function test_notifikasi_pending_terlambat_tidak_mengubah_status_failed(): void
    {
        $orderId = $this->buatPembayaran('FAILED');

        $this->kirimNotifikasi($orderId, 'pending');

        $this->assertDatabaseHas('pembayaran', [
            'order_id_gateway' => $orderId,
            'status_pembayaran' => 'FAILED',
        ]);
    }

    public function test_notifikasi_pending_terlambat_tidak_mengubah_status_expired(): void
    {
        $orderId = $this->buatPembayaran('EXPIRED');

        $this->kirimNotifikasi($orderId, 'pending');

        $this->assertDatabaseHas('pembayaran', [
            'order_id_gateway' => $orderId,
            'status_pembayaran' => 'EXPIRED',
        ]);
    }
}
