<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\MenuSuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    /**
     * Memastikan hanya Super Admin yang bisa mengakses profil ini.
     */
    private function pastikanSuperAdmin(Request $request): User
    {
        $user = $request->user();

        abort_unless(
            $user && $user->peran === 'SUPER_ADMIN',
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );

        return $user;
    }

    /**
     * Menampilkan halaman profil.
     */
    public function edit(Request $request)
    {
        $user = $this->pastikanSuperAdmin($request);

        $menu = \App\Support\MenuSuperAdmin::buat('profil');

        // Teks kecil di bawah nama Marketplace UMKM.
        $brandSub = 'Super Admin';

        return view('admin.profil', compact('user', 'menu', 'brandSub'));
    }

    /**
     * Menyimpan perubahan informasi akun.
     */
    public function update(Request $request)
    {
        $user = $this->pastikanSuperAdmin($request);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
        ]);

        $user->nama = $data['nama'];
        $user->nomor_telepon = $data['nomor_telepon'] ?? null;

        $user->save();

        return redirect()
            ->route('admin.profil.edit')
            ->with('sukses', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Mengganti kata sandi Super Admin.
     */
    public function updatePassword(Request $request)
    {
        $user = $this->pastikanSuperAdmin($request);

        $data = $request->validate([
            'kata_sandi_lama' => ['required', 'string'],
            'kata_sandi_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Pastikan kata sandi lama benar.
        if (!Hash::check($data['kata_sandi_lama'], $user->kata_sandi)) {
            return back()->withErrors([
                'kata_sandi_lama' => 'Kata sandi lama tidak sesuai.',
            ]);
        }

        // Model User memiliki cast hashed untuk kata_sandi.
        $user->kata_sandi = $data['kata_sandi_baru'];
        $user->save();

        return redirect()
            ->route('admin.profil.edit')
            ->with('sukses_password', 'Kata sandi berhasil diubah.');
    }
}
