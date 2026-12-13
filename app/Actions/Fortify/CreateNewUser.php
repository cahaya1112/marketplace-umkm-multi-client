<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use App\Modules\Umkm\Umkm;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Memvalidasi dan membuat akun Pembeli atau Mitra UMKM.
     */
    public function create(array $input): User
    {
        $jenis = $input['jenis_pendaftaran'] ?? 'PEMBELI';

        /*
         * REGISTRASI PEMBELI
         * Alur lama tetap dipertahankan.
         */
        if ($jenis === 'PEMBELI') {
            Validator::make($input, [
                ...$this->profileRules(),
                'nomor_telepon' => [
                    'nullable',
                    'regex:/^(\+62|62|0)8[0-9]{8,12}$/',
                ],
                'password' => $this->passwordRules(),
            ], [
                'nomor_telepon.regex' =>
                    'Nomor telepon tidak valid. Contoh: 081234567890.',
            ])->validate();

            return User::create([
                'nama' => $input['name'],
                'email' => $input['email'],
                'nomor_telepon' => $input['nomor_telepon'] ?? null,
                'kata_sandi' => $input['password'],
                'peran' => 'PEMBELI',
            ]);
        }

        /*
         * REGISTRASI MITRA UMKM
         */
        if ($jenis !== 'MITRA_UMKM') {
            throw ValidationException::withMessages([
                'jenis_pendaftaran' => 'Jenis pendaftaran tidak valid.',
            ]);
        }

        Validator::make($input, [
            'nama_admin' => [
                'required',
                'string',
                'max:255',
            ],
            'email_mitra' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:pengguna,email',
            ],
            'telepon_mitra' => [
                'required',
                'regex:/^(\+62|62|0)8[0-9]{8,12}$/',
            ],
            'password' => $this->passwordRules(),

            'nama_umkm' => [
                'required',
                'string',
                'max:255',
            ],
            'deskripsi' => [
                'required',
                'string',
            ],
            'alamat' => [
                'required',
                'string',
                'max:255',
            ],
            'kontak' => [
                'required',
                'string',
                'max:255',
            ],
            'gambar_logo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'email_mitra.unique' =>
                'Email tersebut sudah digunakan oleh akun lain.',
            'telepon_mitra.regex' =>
                'Nomor telepon tidak valid. Contoh: 081234567890.',
            'gambar_logo.required' =>
                'Logo UMKM wajib diunggah.',
            'gambar_logo.image' =>
                'File logo harus berupa gambar.',
            'gambar_logo.mimes' =>
                'Logo hanya boleh menggunakan JPG, JPEG, PNG, atau WEBP.',
            'gambar_logo.max' =>
                'Ukuran logo maksimal 2 MB.',
        ])->validate();

        /*
         * Simpan logo ke storage/app/public/umkm.
         */
        $pathLogo = $input['gambar_logo']->store(
            'umkm',
            'public'
        );

        try {
            /*
             * Buat akun dan data UMKM dalam satu transaksi.
             * Jika salah satu gagal, perubahan database dibatalkan.
             */
            $user = DB::transaction(function () use ($input, $pathLogo) {
                $user = User::create([
                    'nama' => $input['nama_admin'],
                    'email' => $input['email_mitra'],
                    'nomor_telepon' => $input['telepon_mitra'],
                    'kata_sandi' => $input['password'],
                    'peran' => 'ADMIN_UMKM',
                ]);

                Umkm::create([
                    'id_pengguna' => $user->id_pengguna,
                    'nama' => $input['nama_umkm'],
                    'deskripsi' => $input['deskripsi'],
                    'alamat' => $input['alamat'],
                    'kontak' => $input['kontak'],
                    'gambar_logo' => $pathLogo,
                    'status' => 'MENUNGGU_VERIFIKASI',
                ]);

                return $user;
            });

            return $user;
        } catch (Throwable $exception) {
            /*
             * Jika penyimpanan database gagal,
             * hapus logo yang telanjur diunggah.
             */
            Storage::disk('public')->delete($pathLogo);

            throw $exception;
        }
    }
}
