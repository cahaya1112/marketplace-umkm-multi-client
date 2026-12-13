<?php

namespace App\Modules\Payments\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Payments\Models\Pembayaran;
use App\Modules\Payments\Services\SettlementLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Menerima dan memproses notifikasi pembayaran Midtrans.
     */
    public function notification(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|string|max:255',
            'status_code' => 'required|string|max:10',
            'gross_amount' => 'required|string|max:30',
            'signature_key' => 'required|string',
            'transaction_status' => 'required|string|max:50',
            'transaction_id' => 'nullable|string|max:255',
            'fraud_status' => 'nullable|string|max:50',
            'payment_type' => 'nullable|string|max:100',
            'transaction_time' => 'nullable|string|max:100',
            'settlement_time' => 'nullable|string|max:100',
        ]);

        // Gunakan Signature Secret Key, bukan Server Key.
        $signatureSecretKey = config(
            'services.midtrans.signature_secret_key'
        );

        if (empty($signatureSecretKey)) {
            Log::error(
                'Notifikasi Midtrans ditolak: Signature Secret Key belum dikonfigurasi.'
            );

            return response()->json([
                'message' => 'Konfigurasi verifikasi pembayaran tidak tersedia.',
            ], 500);
        }

        // Verifikasi signature dari Midtrans.
        $signatureExpected = hash(
            'sha512',
            $data['order_id']
                . $data['status_code']
                . $data['gross_amount']
                . $signatureSecretKey
        );

        if (! hash_equals(
            $signatureExpected,
            $data['signature_key']
        )) {
            Log::warning('Signature notifikasi Midtrans tidak valid.', [
                'order_id' => $data['order_id'],
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        $jumlahDariGateway = (float) $data['gross_amount'];
        $statusGateway = strtolower($data['transaction_status']);
        $fraudStatus = strtolower($data['fraud_status'] ?? '');

        // Tentukan status berdasarkan respons resmi Midtrans.
        $statusPembayaran = match ($statusGateway) {
            'settlement' => 'PAID',

            'capture' => (
                $data['status_code'] === '200'
                && $fraudStatus === 'accept'
            ) ? 'PAID' : 'PENDING',

            'pending' => 'PENDING',
            'deny', 'cancel' => 'FAILED',
            'expire' => 'EXPIRED',

            default => null,
        };

        if ($statusPembayaran === null) {
            Log::info(
                'Status notifikasi Midtrans tidak mengubah status pembayaran.',
                [
                    'order_id' => $data['order_id'],
                    'transaction_status' => $statusGateway,
                ]
            );

            return response()->json([
                'message' => 'Notifikasi diterima; tidak ada perubahan status.',
            ]);
        }

        $hasil = DB::transaction(function () use (
            $data,
            $jumlahDariGateway,
            $statusPembayaran,
            $statusGateway
        ) {
            $pembayaran = Pembayaran::where(
                'order_id_gateway',
                $data['order_id']
            )
                ->lockForUpdate()
                ->first();

            if (! $pembayaran) {
                Log::warning(
                    'Pembayaran untuk order_id Midtrans tidak ditemukan.',
                    ['order_id' => $data['order_id']]
                );

                return 'NOT_FOUND';
            }

            if ($pembayaran->metode_pembayaran !== 'MIDTRANS') {
                Log::warning(
                    'Notifikasi Midtrans mengarah ke metode pembayaran lain.',
                    ['order_id' => $data['order_id']]
                );

                return 'WRONG_METHOD';
            }

            // Pastikan nominal dari Midtrans sama dengan database.
            if (
                (int) $pembayaran->jumlah_bayar
                !== (int) round($jumlahDariGateway)
            ) {
                Log::warning('Nominal notifikasi Midtrans tidak cocok.', [
                    'order_id' => $data['order_id'],
                    'nominal_database' => $pembayaran->jumlah_bayar,
                    'nominal_gateway' => $data['gross_amount'],
                ]);

                return 'AMOUNT_MISMATCH';
            }

            // Status PAID bersifat final: notifikasi lama tidak boleh menurunkannya.
            if ($pembayaran->status_pembayaran === 'PAID') {
                $pembayaran->payload_notifikasi = $data;

                $pembayaran->id_transaksi_gateway =
                    $data['transaction_id']
                    ?? $pembayaran->id_transaksi_gateway;

                $pembayaran->save();

                return 'OK';
            }

            // FAILED dan EXPIRED tidak boleh mundur ke PENDING akibat
            // notifikasi lama yang datang terlambat. Namun, transisi ke PAID
            // tetap diizinkan untuk mengakomodasi konfirmasi settlement sah.
            if (
                in_array(
                    $pembayaran->status_pembayaran,
                    ['FAILED', 'EXPIRED'],
                    true
                )
                && $statusPembayaran !== 'PAID'
            ) {
                Log::info('Notifikasi Midtrans lama diabaikan karena status pembayaran sudah final.', [
                    'order_id' => $data['order_id'],
                    'status_database' => $pembayaran->status_pembayaran,
                    'status_gateway' => $statusGateway,
                ]);

                return 'OK';
            }

            $pembayaran->status_pembayaran = $statusPembayaran;

            $pembayaran->id_transaksi_gateway =
                $data['transaction_id']
                ?? $pembayaran->id_transaksi_gateway;

            $pembayaran->payload_notifikasi = $data;

            if (
                $statusPembayaran === 'PAID'
                && empty($pembayaran->waktu_bayar)
            ) {
                $pembayaran->waktu_bayar = now();
            }

            if ($statusPembayaran === 'EXPIRED') {
                $pembayaran->expired_at = now();
            }

            $pembayaran->save();

            // Subpesanan hanya diproses setelah pembayaran terverifikasi.
            if ($statusPembayaran === 'PAID') {
                DB::table('sub_pesanan')
                    ->where(
                        'id_pesanan',
                        $pembayaran->id_pesanan
                    )
                    ->where(
                        'status_sub_pesanan',
                        'MENUNGGU_PEMBAYARAN'
                    )
                    ->update([
                        'status_sub_pesanan' => 'DIPROSES',
                    ]);
                // Catat alokasi settlement ke Ledger dalam transaksi webhook yang sama.
                // COD tidak melalui webhook ini dan tidak dicatat sebagai kas diterima.
                app(SettlementLedgerService::class)
                    ->catatDanaDitahanUntukPembayaran((int) $pembayaran->id_pembayaran);
            }

            Log::info('Status pembayaran Midtrans diperbarui.', [
                'order_id' => $data['order_id'],
                'status_gateway' => $statusGateway,
                'status_pembayaran' => $statusPembayaran,
            ]);

            return 'OK';
        });

        if ($hasil === 'NOT_FOUND') {
            return response()->json([
                'message' => 'Data pembayaran tidak ditemukan.',
            ], 404);
        }

        if ($hasil === 'WRONG_METHOD') {
            return response()->json([
                'message' => 'Metode pembayaran tidak sesuai.',
            ], 422);
        }

        if ($hasil === 'AMOUNT_MISMATCH') {
            return response()->json([
                'message' => 'Nominal pembayaran tidak sesuai.',
            ], 422);
        }

        return response()->json([
            'message' => 'Notifikasi pembayaran berhasil diproses.',
        ]);
    }
}
