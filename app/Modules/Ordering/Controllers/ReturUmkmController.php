<?php

namespace App\Modules\Ordering\Controllers;

use App\Modules\Catalog\Controllers\KelolaController;
use App\Modules\Ordering\Models\Retur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturUmkmController extends KelolaController
{
    /**
     * Menampilkan daftar pengajuan retur milik UMKM.
     */
    public function index()
    {
        $umkm = $this->umkmSaya();

        $retur = Retur::query()
            ->with([
                'detailPesanan.subPesanan.pesanan',
                'detailPesanan.produk',
            ])
            ->whereHas('detailPesanan.subPesanan', function ($query) use ($umkm) {
                $query->where('id_umkm', $umkm->id_umkm);
            })
            ->orderByDesc('waktu_diajukan')
            ->paginate(10);

        return view('ordering::umkm.retur.index', compact(
            'umkm',
            'retur'
        ));
    }

    /**
     * Menampilkan detail pengajuan retur.
     */
    public function show(int $id)
    {
        $umkm = $this->umkmSaya();

        $retur = Retur::query()
            ->with([
                'detailPesanan.subPesanan.pesanan',
                'detailPesanan.produk',
            ])
            ->whereHas('detailPesanan.subPesanan', function ($query) use ($umkm) {
                $query->where('id_umkm', $umkm->id_umkm);
            })
            ->findOrFail($id);

        return view('ordering::umkm.retur.show', compact(
            'umkm',
            'retur'
        ));
    }

    /**
     * Menyetujui atau menolak pengajuan retur.
     */
    public function keputusan(Request $request, int $id, string $aksi)
    {
        $umkm = $this->umkmSaya();

        abort_unless(
            in_array($aksi, ['setujui', 'tolak'], true),
            404
        );

        $aturan = [
            'catatan_umkm' => [
                $aksi === 'tolak' ? 'required' : 'nullable',
                'string',
                'min:5',
                'max:1000',
            ],
        ];

        $data = $request->validate($aturan);

        DB::transaction(function () use ($id, $aksi, $umkm, $data) {
            $retur = Retur::query()
                ->whereHas('detailPesanan.subPesanan', function ($query) use ($umkm) {
                    $query->where('id_umkm', $umkm->id_umkm);
                })
                ->lockForUpdate()
                ->findOrFail($id);

            if ($retur->status_retur !== 'MENUNGGU_PERSETUJUAN') {
                throw ValidationException::withMessages([
                    'catatan_umkm' => 'Pengajuan retur ini sudah diproses sebelumnya.',
                ]);
            }

            $retur->status_retur = $aksi === 'setujui'
                ? 'DISETUJUI'
                : 'DITOLAK';

            if (isset($data['catatan_umkm'])) {
                $retur->catatan_umkm = $data['catatan_umkm'];
            }

            $retur->save();
        });

        $pesan = $aksi === 'setujui'
            ? 'Pengajuan retur berhasil disetujui. Pembeli dapat mengirim barang ke alamat UMKM.'
            : 'Pengajuan retur berhasil ditolak. Alasan penolakan telah disimpan.';

        return redirect()
            ->route('kelola.retur.show', $id)
            ->with('success', $pesan);
    }
}
