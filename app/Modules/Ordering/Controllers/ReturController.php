<?php

namespace App\Modules\Ordering\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Ordering\Models\DetailPesanan;
use App\Modules\Ordering\Models\Retur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ReturController extends Controller
{
    /**
     * Menampilkan formulir pengajuan retur.
     */
    public function create(int $id)
    {
        $detail = DetailPesanan::query()
            ->with(['subPesanan.pesanan', 'produk'])
            ->whereHas('subPesanan.pesanan', function ($query) {
                $query->where('id_pengguna', auth()->id());
            })
            ->findOrFail($id);

        if ($detail->subPesanan->status_sub_pesanan !== 'SELESAI') {
            return redirect()
                ->route('pesanan.saya')
                ->with('error', 'Retur hanya dapat diajukan untuk pesanan yang sudah selesai.');
        }

        $jumlahSudahDiajukan = Retur::query()
            ->where('id_detail_pesanan', $detail->id_detail_pesanan)
            ->where('status_retur', '!=', 'DITOLAK')
            ->sum('jumlah');

        $sisaJumlah = $detail->jumlah - $jumlahSudahDiajukan;

        if ($sisaJumlah <= 0) {
            return redirect()
                ->route('pesanan.saya')
                ->with('error', 'Jumlah barang sudah diajukan seluruhnya untuk retur.');
        }

        return view('ordering::retur.create', compact(
            'detail',
            'sisaJumlah'
        ));
    }

    /**
     * Menyimpan pengajuan retur pembeli.
     */
    public function store(Request $request, int $id)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'jenis_retur' => [
                'required',
                'in:PENGEMBALIAN_DANA,PENUKARAN_BARANG'
            ],
            'alasan' => ['required', 'string', 'min:5'],
            'bukti_gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $detail = DetailPesanan::query()
            ->whereHas('subPesanan.pesanan', function ($query) {
                $query->where('id_pengguna', auth()->id());
            })
            ->whereKey($id)
            ->firstOrFail();

        $path = $request->hasFile('bukti_gambar')
            ? $request->file('bukti_gambar')->store('bukti-retur', 'public')
            : null;

        try {
            DB::transaction(function () use ($detail, $data, $path) {
                $detailTerkunci = DetailPesanan::query()
                    ->whereKey($detail->id_detail_pesanan)
                    ->lockForUpdate()
                    ->firstOrFail();

                $subPesanan = $detailTerkunci->subPesanan()
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($subPesanan->status_sub_pesanan !== 'SELESAI') {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Retur hanya dapat diajukan untuk pesanan yang sudah selesai.',
                    ]);
                }

                $jumlahSudahDiajukan = Retur::query()
                    ->where('id_detail_pesanan', $detailTerkunci->id_detail_pesanan)
                    ->where('status_retur', '!=', 'DITOLAK')
                    ->sum('jumlah');

                $sisaJumlah = $detailTerkunci->jumlah - $jumlahSudahDiajukan;

                if ($data['jumlah'] > $sisaJumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Jumlah retur melebihi sisa barang yang dapat diajukan ({$sisaJumlah}).",
                    ]);
                }

                Retur::create([
                    'id_detail_pesanan' => $detailTerkunci->id_detail_pesanan,
                    'jumlah' => $data['jumlah'],
                    'alasan' => $data['alasan'],
                    'jenis_retur' => $data['jenis_retur'],
                    'status_retur' => 'MENUNGGU_PERSETUJUAN',
                    'bukti_gambar' => $path,
                    'waktu_diajukan' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('pesanan.saya')
            ->with('success', 'Pengajuan retur berhasil dikirim dan menunggu persetujuan UMKM.');
    }

    /**
     * Menampilkan daftar pengajuan retur milik pembeli.
     */
    public function index()
    {
        $retur = Retur::query()
            ->with([
                'detailPesanan.subPesanan.umkm',
                'detailPesanan.produk',
            ])
            ->whereHas(
                'detailPesanan.subPesanan.pesanan',
                function ($query) {
                    $query->where('id_pengguna', auth()->id());
                }
            )
            ->orderByDesc('waktu_diajukan')
            ->paginate(10);

        return view('ordering::retur.index', compact('retur'));
    }

    /**
     * Menyimpan informasi pengiriman barang retur dari pembeli.
     */
    public function kirimBarang(Request $request, int $id)
    {
        $data = $request->validate([
            'kurir_retur' => ['required', 'string', 'max:255'],
            'nomor_resi_retur' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($id, $data) {
            $retur = Retur::query()
                ->whereHas('detailPesanan.subPesanan.pesanan', function ($query) {
                    $query->where('id_pengguna', auth()->id());
                })
                ->lockForUpdate()
                ->findOrFail($id);

            if ($retur->status_retur !== 'DISETUJUI') {
                throw ValidationException::withMessages([
                    'nomor_resi_retur' => 'Pengiriman hanya dapat dilakukan setelah retur disetujui.',
                ]);
            }

            if ($retur->nomor_resi_retur) {
                throw ValidationException::withMessages([
                    'nomor_resi_retur' => 'Informasi pengiriman retur sudah pernah dikirim.',
                ]);
            }

            $retur->update([
                'kurir_retur' => $data['kurir_retur'],
                'nomor_resi_retur' => $data['nomor_resi_retur'],
            ]);
        });

        return redirect()
            ->route('retur.saya')
            ->with('success', 'Informasi pengiriman barang retur berhasil dikirim ke UMKM.');
    }
}
