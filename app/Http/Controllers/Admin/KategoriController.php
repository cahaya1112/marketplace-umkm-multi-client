<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Kategori;
use App\Support\MenuSuperAdmin;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = DB::table('kategori')
            ->leftJoin('produk', 'produk.id_kategori', '=', 'kategori.id_kategori')
            ->groupBy('kategori.id_kategori', 'kategori.nama')
            ->orderBy('kategori.nama')
            ->selectRaw('kategori.id_kategori, kategori.nama, COUNT(produk.id_produk) AS jumlah_produk')
            ->get();

        $menu = MenuSuperAdmin::buat('kategori');
        $brandSub = 'Super Admin';

        return view('admin.kategori', compact('kategori', 'menu', 'brandSub'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['nama' => trim((string) $request->input('nama'))]);

        $data = $request->validateWithBag('tambah', [
            'nama' => ['required', 'string', 'max:255', Rule::unique('kategori', 'nama')],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        Kategori::create(['nama' => $data['nama']]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $request->merge(['nama' => trim((string) $request->input('nama'))]);

        $data = $request->validateWithBag('edit', [
            'nama' => [
                'required', 'string', 'max:255',
                Rule::unique('kategori', 'nama')->ignore($kategori->id_kategori, 'id_kategori'),
            ],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        $kategori->update(['nama' => $data['nama']]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->produk()->exists()) {
            return back()->with('galat', "Kategori {$kategori->nama} masih dipakai oleh produk sehingga tidak dapat dihapus.");
        }

        try {
            $kategori->delete();
        } catch (QueryException) {
            return back()->with('galat', "Kategori {$kategori->nama} tidak dapat dihapus karena masih terhubung dengan data lain.");
        }

        return redirect()
            ->route('admin.kategori.index')
            ->with('sukses', 'Kategori berhasil dihapus.');
    }
}