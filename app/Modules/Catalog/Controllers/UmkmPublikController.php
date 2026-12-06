<?php

namespace App\Modules\Catalog\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Produk;
use App\Modules\Umkm\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UmkmPublikController extends Controller
{
    /**
     * Menampilkan daftar UMKM aktif.
     */
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $umkm = Umkm::query()
            ->where('status', 'AKTIF')
            ->when($request->filled('q'), function ($query) use ($request) {
                $kataKunci = $request->query('q');

                $query->where(function ($q) use ($kataKunci) {
                    $q->where('nama', 'like', "%{$kataKunci}%")
                      ->orWhere('deskripsi', 'like', "%{$kataKunci}%");
                });
            })
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $umkm->getCollection()->transform(function ($toko) {
            $toko->logo_url = $this->urlFile($toko->gambar_logo);

            $toko->jumlah_produk = Produk::where(
                'id_umkm',
                $toko->id_umkm
            )->count();

            return $toko;
        });

        return view('catalog::umkm.index', compact('umkm'));
    }

    /**
     * Menampilkan detail UMKM beserta produknya.
     */
    public function show(int $id)
    {
        $toko = Umkm::where('status', 'AKTIF')
            ->findOrFail($id);

        $toko->logo_url = $this->urlFile($toko->gambar_logo);

        $produk = Produk::query()
            ->with(['kategori', 'stok'])
            ->where('id_umkm', $toko->id_umkm)
            ->tampilDiKatalog()
            ->orderByDesc('id_produk')
            ->paginate(12);

        return view('catalog::umkm.show', compact('toko', 'produk'));
    }

    /**
     * Mengubah path gambar menjadi URL.
     */
    private function urlFile(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : asset('storage/' . $path);
    }
}
