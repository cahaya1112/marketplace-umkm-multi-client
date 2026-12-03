<?php

namespace App\Modules\Catalog\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController
{
    private const PESAN = [
        'nama.required'                 => 'Nama wajib diisi.',
        'nama.max'                      => 'Nama terlalu panjang.',
        'email.required'                => 'Email wajib diisi.',
        'email.email'                   => 'Format email tidak valid.',
        'email.unique'                  => 'Email sudah dipakai akun lain.',
        'nomor_telepon.max'             => 'Nomor telepon terlalu panjang.',
        'nomor_telepon.regex'           => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + dan -.',
        'password_lama.required'        => 'Password lama wajib diisi.',
        'password_lama.current_password' => 'Password lama tidak sesuai.',
        'password.required'             => 'Password baru wajib diisi.',
        'password.confirmed'            => 'Konfirmasi password baru tidak cocok.',
        'password.min'                  => 'Password baru minimal 8 karakter.',
    ];

    public function edit()
    {
        return view('catalog::profil.edit', ['pengguna' => auth()->user()]);
    }

    // Ubah nama, email, dan nomor telepon milik akun yang sedang login.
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
        ], self::PESAN);

        $pengguna->forceFill([
            'nama'          => $data['nama'],
            'email'         => $data['email'],
            'nomor_telepon' => $data['nomor_telepon'] ?? '',
        ])->save();

        return redirect()->route('profil.edit')->with('sukses', 'Profil berhasil diperbarui.');
    }

    // Ganti password: password lama wajib benar, password baru minimal 8 karakter.
    public function password(Request $request)
    {
        $data = $request->validateWithBag('password', [
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'confirmed', Password::min(8)],
        ], self::PESAN);

        auth()->user()->forceFill(['kata_sandi' => $data['password']])->save(); // di-hash oleh cast 'hashed'

        return redirect()->route('profil.edit')->with('sukses', 'Password berhasil diganti.');
    }
}