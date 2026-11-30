<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Audit\AuditLogger;
use App\Support\MenuSuperAdmin;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PenggunaAdminUmkmController extends Controller
{
    public function index()
    {
        $admin = DB::table('pengguna')
            ->leftJoin('umkm', 'umkm.id_pengguna', '=', 'pengguna.id_pengguna')
            ->where('pengguna.peran', 'ADMIN_UMKM')
            ->orderByDesc('pengguna.id_pengguna')
            ->select('pengguna.id_pengguna', 'pengguna.nama', 'pengguna.email', 'pengguna.nomor_telepon', 'umkm.nama as umkm')
            ->paginate(10);

        $menu = MenuSuperAdmin::buat('pengguna');
        $brandSub = 'Super Admin';

        return view('admin.pengguna-admin-umkm', compact('admin', 'menu', 'brandSub'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Email selalu disimpan huruf kecil (sama seperti registrasi Fortify).
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'kata_sandi' => ['required', 'string', 'min:8'],
            'nomor_telepon' => ['nullable', 'regex:/^\+?[0-9]{8,15}$/'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal 8 karakter.',
            'nomor_telepon.regex' => 'Nomor telepon harus 8-15 angka (contoh: 081234567890).',
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'kata_sandi' => $data['kata_sandi'], // di-hash otomatis oleh cast 'hashed' pada model User
                'nomor_telepon' => $data['nomor_telepon'] ?? null,
                'peran' => 'ADMIN_UMKM',
            ]);

            // Kata sandi otomatis dibuang dari catatan oleh AuditLogger.
            AuditLogger::catat('CREATE', $user, null, $user->getAttributes());
        });

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', 'Pengguna admin UMKM berhasil ditambahkan.');
    }

    public function destroy(User $pengguna): RedirectResponse
    {
        // Hanya akun Admin UMKM yang boleh dihapus lewat halaman ini.
        abort_unless($pengguna->isAdminUmkm(), 404);

        $umkm = $pengguna->umkm;
        if ($umkm) {
            return back()->with('galat', "Admin {$pengguna->nama} masih mengelola UMKM {$umkm->nama}. Hapus atau pindahkan UMKM tersebut terlebih dahulu.");
        }

        try {
            DB::transaction(function () use ($pengguna) {
                $dataSebelum = $pengguna->getAttributes();
                $pengguna->delete();
                AuditLogger::catat('DELETE', $pengguna, $dataSebelum, null);
            });
        } catch (QueryException) {
            // Database menolak (mis. akun sudah punya riwayat audit log).
            return back()->with('galat', "Akun {$pengguna->nama} tidak dapat dihapus karena sudah memiliki riwayat aktivitas.");
        }

        return redirect()
            ->route('admin.pengguna.index')
            ->with('sukses', 'Pengguna admin UMKM berhasil dihapus.');
    }
}