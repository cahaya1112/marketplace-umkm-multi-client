<?php

namespace App\Modules\Catalog\Controllers;

use App\Modules\Catalog\Kategori;
use App\Modules\Catalog\Produk;
use App\Modules\Umkm\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController
{
    // FR-CUS-01 Lihat Katalog + FR-CUS-02 Pencarian dan Filter Produk
    public function index(Request $request)
    {
        $request->validate([
            'q'            => ['nullable', 'string', 'max:100'],
            'kategori'     => ['nullable', 'integer'],
            'umkm'         => ['nullable', 'integer'],
            'ketersediaan' => ['nullable', 'in:tersedia,habis'],
        ]);

        $produk = Produk::query()
            ->with(['umkm', 'kategori', 'stok'])
            ->tampilDiKatalog()
            ->cari($request->query('q'))
            ->when(
                $request->filled('kategori'),
                fn ($q) => $q->where(
                    'id_kategori',
                    $request->integer('kategori')
                )
            )
            ->when(
                $request->filled('umkm'),
                fn ($q) => $q->where(
                    'id_umkm',
                    $request->integer('umkm')
                )
            )
            ->when(
                $request->query('ketersediaan') === 'tersedia',
                fn ($q) => $q->tersedia()
            )
            ->when(
                $request->query('ketersediaan') === 'habis',
                fn ($q) => $q->habis()
            )
            ->orderByDesc('id_produk')
            ->paginate(12)
            ->withQueryString();

        $daftarKategori = Kategori::orderBy('nama')->get();

        // Menghitung jumlah produk yang sudah ada di keranjang pembeli.
        // CUSTOM_LANGSUNG tidak mengurangi stok reguler.
        $jumlahDalamKeranjang = collect();

        if (auth()->check() && auth()->user()->isPembeli()) {
            $jumlahDalamKeranjang = DB::table('keranjang_item as ki')
                ->join(
                    'keranjang as k',
                    'k.id_keranjang',
                    '=',
                    'ki.id_keranjang'
                )
                ->leftJoin(
                    'permintaan_custom as pc',
                    'pc.id_keranjang_item',
                    '=',
                    'ki.id_keranjang_item'
                )
                ->where('k.id_pengguna', auth()->id())
                ->where(function ($query) {
                    $query->whereNull('pc.id_custom')
                        ->orWhere(
                            'pc.jenis_pesanan',
                            'CUSTOM_DARI_STOK'
                        );
                })
                ->select(
                    'ki.id_produk',
                    DB::raw('SUM(ki.jumlah) as jumlah_dalam_keranjang')
                )
                ->groupBy('ki.id_produk')
                ->pluck('jumlah_dalam_keranjang', 'ki.id_produk');
        }

        return view('catalog::index', [
            'produk'              => $produk,
            'daftarKategori'      => $daftarKategori,
            'kategori'            => $daftarKategori,
            'daftarUmkm'           => Umkm::where('status', 'AKTIF')
                ->orderBy('nama')
                ->get(),
            'jumlahDalamKeranjang' => $jumlahDalamKeranjang,
        ]);
    }

    // FR-CUS-01: detail produk + informasi toko pemilik
    public function show(int $id)
    {
        $produk = Produk::query()
            ->with(['umkm', 'kategori', 'stok'])
            ->tampilDiKatalog()
            ->findOrFail($id);

        return view('catalog::show', [
            'produk'   => $produk,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }
}
