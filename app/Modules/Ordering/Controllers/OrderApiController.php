<?php

namespace App\Modules\Ordering\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Ordering\Models\Pesanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    // Menampilkan daftar pesanan pembeli yang sedang login.
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        abort_unless(
            $user && $user->isPembeli(),
            403,
            'Akses hanya untuk pembeli.'
        );

        $orders = Pesanan::query()
            ->with(['subPesanan.umkm', 'subPesanan.detail'])
            ->where('id_pengguna', $user->id_pengguna)
            ->orderByDesc('tanggal_pesanan')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $orders->getCollection()->map(
                fn (Pesanan $order) => [
                    'id_pesanan' => $order->id_pesanan,
                    'kode_pesanan' => $order->kode_pesanan,
                    'tanggal_pesanan' => $order->tanggal_pesanan,

                    'sub_pesanan' => $order->subPesanan->map(
                        fn ($sub) => [
                            'id_sub_pesanan' => $sub->id_sub_pesanan,
                            'umkm' => $sub->umkm?->nama,
                            'status' => $sub->status_sub_pesanan,
                            'biaya_pengiriman' =>
                                (int) $sub->biaya_pengiriman,
                            'nomor_resi' => $sub->nomor_resi,

                            'items' => $sub->detail->map(
                                fn ($detail) => [
                                    'nama_produk' =>
                                        $detail->nama_produk_snapshot,
                                    'jumlah' => (int) $detail->jumlah,
                                    'harga_retail' =>
                                        $detail->harga_retail === null
                                            ? null
                                            : (int) $detail->harga_retail,
                                    'harga_custom' =>
                                        $detail->harga_custom === null
                                            ? null
                                            : (int) $detail->harga_custom,
                                ]
                            )->values(),
                        ]
                    )->values(),
                ]
            )->values(),

            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    // Menampilkan status pesanan milik pembeli yang login.
    public function status(
        Request $request,
        int $id
    ): JsonResponse {
        $user = $request->user();

        abort_unless(
            $user && $user->isPembeli(),
            403,
            'Akses hanya untuk pembeli.'
        );

        $order = Pesanan::query()
            ->with(['subPesanan.umkm'])
            ->where('id_pengguna', $user->id_pengguna)
            ->whereKey($id)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'id_pesanan' => $order->id_pesanan,
                'kode_pesanan' => $order->kode_pesanan,
                'tanggal_pesanan' => $order->tanggal_pesanan,

                'status' => $order->subPesanan->map(
                    fn ($sub) => [
                        'id_sub_pesanan' => $sub->id_sub_pesanan,
                        'umkm' => $sub->umkm?->nama,
                        'status' => $sub->status_sub_pesanan,
                        'nomor_resi' => $sub->nomor_resi,
                        'kurir' => $sub->kurir_layanan,
                        'estimasi_pengiriman' =>
                            $sub->estimasi_pengiriman,
                    ]
                )->values(),
            ],
        ]);
    }
}
