<?php

namespace App\Modules\Ordering\Services;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

class RajaOngkirTrackingService
{
    public function track(
        string $awb,
        string $courier,
        ?string $lastPhoneNumber = null
    ): array {
        $apiKey = config('services.rajaongkir.api_key');
        $baseUrl = config('services.rajaongkir.base_url');

        if (empty($apiKey)) {
            throw new InvalidArgumentException(
                'RajaOngkir API Key belum dikonfigurasi.'
            );
        }

        if (empty($awb) || empty($courier)) {
            throw new InvalidArgumentException(
                'Nomor resi dan kode kurir wajib diisi.'
            );
        }

        $payload = [
            'awb' => $awb,
            'courier' => strtolower($courier),
        ];

        if (!empty($lastPhoneNumber)) {
            $payload['last_phone_number'] = $lastPhoneNumber;
        }

        $response = Http::asForm()
            ->withHeaders([
                'key' => $apiKey,
            ])
            ->timeout(20)
            ->post(
                rtrim($baseUrl, '/') . '/track/waybill',
                $payload
            );

        $response->throw();

        return $response->json() ?? [];
    }
}
