<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MenuSuperAdmin;
use App\Support\UrlGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MonitoringProdukController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->validate([
            'umkm' => ['nullable', 'integer'],
            'kategori' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(['TERSEDIA', 'HABIS'])],
        ]);

        $produk = DB::table('produk')
            ->join('umkm', 'umkm.id_umkm', '=', 'produk.id_umkm')
            ->join('kategori', 'kategori.id_kategori', '=', 'produk.id_kategori')
            ->leftJoin('stok', 'stok.id_produk', '=', 'produk.id_produk')
            ->when($f['umkm'] ?? null, fn ($q, $v) => $q->where('produk.id_umkm', $v))
            ->when($f['kategori'] ?? null, fn ($q, $v) => $q->where('produk.id_kategori', $v))
            ->when($f['status'] ?? null, function ($q, $v) {
                // Habis = stok 0 atau produk belum punya baris stok (sama seperti Produk::scopeHabis).
                return $v === 'HABIS'
                    ? $q->whereRaw('COALESCE(stok.jumlah_stok, 0) <= 0')
                    : $q->where('stok.jumlah_stok', '>', 0);
            })
            ->select(
                'produk.id_produk',
                'produk.nama',
                'produk.harga_retail',
                'produk.gambar',
                'umkm.nama as umkm',
                'kategori.nama as kategori',
                DB::raw('COALESCE(stok.jumlah_stok, 0) as stok')
            )
            ->orderByDesc('produk.id_produk')
            ->paginate(15)
            ->withQueryString()
            ->through(function ($p) {
                $p->gambar_url = UrlGambar::dari($p->gambar);

                return $p;
            });

        $daftarUmkm = DB::table('umkm')->orderBy('nama')->get(['id_umkm', 'nama']);
        $daftarKategori = DB::table('kategori')->orderBy('nama')->get(['id_kategori', 'nama']);

        $menu = MenuSuperAdmin::buat('produk');
        $brandSub = 'Super Admin';

        return view('admin.monitoring-produk', compact('produk', 'daftarUmkm', 'daftarKategori', 'f', 'menu', 'brandSub'));
    }
}