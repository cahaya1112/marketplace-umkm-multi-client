<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Umkm\Umkm;
use App\Support\Audit\AuditLogger;
use App\Support\MenuSuperAdmin;
use App\Support\UrlGambar;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UmkmController extends Controller
{
    public function index()
    {
        $daftar = DB::table('umkm')
            ->join('pengguna', 'pengguna.id_pengguna', '=', 'umkm.id_pengguna')
            ->select(
                'umkm.id_umkm',
                'umkm.nama',
                'umkm.deskripsi',
                'umkm.alamat',
                'umkm.kontak',
                'umkm.gambar_logo',
                'umkm.status',
                'pengguna.nama as admin'
            )
            ->selectSub(
                fn ($q) => $q->from('produk')
                    ->whereColumn('produk.id_umkm', 'umkm.id_umkm')
                    ->selectRaw('COUNT(*)'),
                'jumlah_produk'
            )
            ->orderByDesc('umkm.id_umkm')
            ->paginate(12)
            ->through(function ($u) {
                $u->logo_url = UrlGambar::dari($u->gambar_logo);

                return $u;
            });

        $menu = MenuSuperAdmin::buat('umkm');
        $brandSub = 'Super Admin';

        return view('admin.umkm', compact('daftar', 'menu', 'brandSub'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Email selalu disimpan huruf kecil (sama seperti registrasi Fortify).
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            // Akun admin
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'kata_sandi' => ['required', 'string', 'min:8'],
            'nomor_telepon' => ['nullable', 'regex:/^\+?[0-9]{8,15}$/'],
            // Data UMKM
            'nama_umkm' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kontak' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['AKTIF', 'NONAKTIF'])],
            'gambar_logo' => ['nullable', 'url', 'max:255'],
        ], [
            'nama.required' => 'Nama admin wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal 8 karakter.',
            'nomor_telepon.regex' => 'Nomor telepon harus 8-15 angka (contoh: 081234567890).',
            'nama_umkm.required' => 'Nama UMKM wajib diisi.',
            'status.in' => 'Status tidak valid.',
            'gambar_logo.url' => 'URL logo harus diawali http:// atau https://.',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'kata_sandi' => $data['kata_sandi'], // di-hash otomatis oleh cast 'hashed' pada model User
                'nomor_telepon' => $data['nomor_telepon'] ?? null,
                'peran' => 'ADMIN_UMKM',
            ]);

            AuditLogger::catat('CREATE', $user, null, $user->getAttributes());

            // Model Umkm memakai trait DicatatAuditLog, jadi pembuatan otomatis tercatat.
            Umkm::create([
                'id_pengguna' => $user->id_pengguna,
                'nama' => $data['nama_umkm'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'alamat' => $data['alamat'] ?? null,
                'kontak' => $data['kontak'] ?? null,
                'gambar_logo' => $data['gambar_logo'] ?? null,
                'status' => $data['status'],
            ]);
        });

        return redirect()
            ->route('admin.umkm.index')
            ->with('sukses', 'UMKM dan akun admin berhasil ditambahkan.');
    }

    public function ubahStatus(Umkm $umkm): RedirectResponse
    {
        $baru = $umkm->status === 'AKTIF' ? 'NONAKTIF' : 'AKTIF';

        // update() lewat model supaya perubahan tercatat di audit log.
        $umkm->update(['status' => $baru]);

        $pesan = $baru === 'AKTIF'
            ? "UMKM {$umkm->nama} berhasil diaktifkan."
            : "UMKM {$umkm->nama} berhasil dinonaktifkan.";

        return back()->with('sukses', $pesan);
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        $adaProduk = DB::table('produk')->where('id_umkm', $umkm->id_umkm)->exists();
        $adaPesanan = DB::table('sub_pesanan')->where('id_umkm', $umkm->id_umkm)->exists();

        if ($adaProduk || $adaPesanan) {
            return back()->with(
                'galat',
                "UMKM {$umkm->nama} masih memiliki produk atau riwayat pesanan sehingga tidak dapat dihapus. "
                .'Gunakan Nonaktifkan agar UMKM tidak tampil di katalog.'
            );
        }

        $pengguna = $umkm->pengguna;
        $akunIkutDihapus = false;

        try {
            DB::transaction(function () use ($umkm, $pengguna, &$akunIkutDihapus) {
                $umkm->delete(); // tercatat otomatis oleh trait DicatatAuditLog

                // Akun admin ikut dihapus jika tidak punya riwayat aktivitas.
                if ($pengguna && $pengguna->isAdminUmkm()) {
                    try {
                        DB::transaction(function () use ($pengguna) {
                            $dataSebelum = $pengguna->getAttributes();
                            $pengguna->delete();
                            AuditLogger::catat('DELETE', $pengguna, $dataSebelum, null);
                        });
                        $akunIkutDihapus = true;
                    } catch (QueryException) {
                        // Akun punya riwayat aktivitas: dibiarkan, bisa dikelola di
                        // halaman Pengguna Admin UMKM.
                    }
                }
            });
        } catch (QueryException) {
            return back()->with('galat', "UMKM {$umkm->nama} tidak dapat dihapus karena masih terhubung dengan data lain.");
        }

        return redirect()
            ->route('admin.umkm.index')
            ->with('sukses', $akunIkutDihapus
                ? 'UMKM beserta akun adminnya berhasil dihapus.'
                : 'UMKM berhasil dihapus. Akun adminnya masih ada di menu Pengguna Admin UMKM karena punya riwayat aktivitas.');
    }
}