<?php

namespace App\Modules\Catalog\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController
{
    private const PESAN = [
        'nama.required'                  => 'Nama wajib diisi.',
        'nama.max'                       => 'Nama terlalu panjang.',
        'email.required'                 => 'Email wajib diisi.',
        'email.email'                    => 'Format email tidak valid.',
        'email.unique'                   => 'Email sudah dipakai akun lain.',
        'nomor_telepon.max'              => 'Nomor telepon terlalu panjang.',
        'nomor_telepon.regex'            => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + dan -.',
        'bio.max'                        => 'Bio maksimal 300 karakter.',
        'jenis_kelamin.in'               => 'Pilihan jenis kelamin tidak valid.',
        'tanggal_lahir.date'             => 'Format tanggal lahir tidak valid.',
        'tanggal_lahir.before'           => 'Tanggal lahir harus sebelum hari ini.',
        'tanggal_lahir.after'            => 'Tanggal lahir tidak valid.',
        'foto.image'                     => 'File harus berupa gambar.',
        'foto.mimes'                     => 'Foto harus berformat JPG atau PNG.',
        'foto.max'                       => 'Ukuran foto maksimal 2 MB.',
        'password_lama.required'         => 'Password lama wajib diisi.',
        'password_lama.current_password' => 'Password lama tidak sesuai.',
        'password.required'              => 'Password baru wajib diisi.',
        'password.confirmed'             => 'Konfirmasi password baru tidak cocok.',
        'password.min'                   => 'Password baru minimal 8 karakter.',
    ];

    // Halaman pengaturan pembeli menjadi pusat akses alamat, keamanan, profil, dan keluar.
    public function pengaturan()
    {
        abort_unless(auth()->user()?->isPembeli(), 403);

        return view('catalog::profil.pengaturan', ['pengguna' => auth()->user()]);
    }

    public function edit()
    {
        return view('catalog::profil.edit', ['pengguna' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $pengguna = auth()->user();

        $data = $request->validate([
            'nama'          => ['required', 'string', 'max:150'],
            'email'         => [
                'required', 'email', 'max:255',
                Rule::unique('pengguna', 'email')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'nomor_telepon' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s]+$/'],
            'bio'           => ['nullable', 'string', 'max:300'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], self::PESAN);

        $atribut = [
            'nama'          => $data['nama'],
            'email'         => $data['email'],
            'nomor_telepon' => $data['nomor_telepon'] ?? '',
            'bio'           => $data['bio'] ?? null,
            'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
        ];

        if ($request->hasFile('foto')) {
            $this->hapusFile($pengguna->foto_profil);
            $atribut['foto_profil'] = $request->file('foto')->store('foto-profil', 'public');
        }

        $pengguna->forceFill($atribut)->save();

        return redirect()->route('profil.edit')->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function hapusFoto()
    {
        $pengguna = auth()->user();

        $this->hapusFile($pengguna->foto_profil);
        $pengguna->forceFill(['foto_profil' => null])->save();

        return redirect()->route('profil.edit')->with('sukses', 'Foto profil dihapus.');
    }

    public function keamanan()
    {
        return view('catalog::profil.keamanan', ['pengguna' => auth()->user()]);
    }

    // Ganti password: password lama wajib benar, password baru minimal 8 karakter.
    public function password(Request $request)
    {
        $data = $request->validateWithBag('password', [
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'confirmed', Password::min(8)],
        ], self::PESAN);

        auth()->user()->forceFill(['kata_sandi' => $data['password']])->save(); // di-hash oleh cast 'hashed'

        return redirect()->route('profil.keamanan')->with('sukses', 'Password berhasil diganti.');
    }

    private function hapusFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}