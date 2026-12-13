<?php

namespace App\Modules\Catalog\Controllers;

use App\Modules\Umkm\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class KelolaController
{
    /**
     * Mengambil UMKM milik pengguna yang sedang login.
     */
    protected function umkmSaya(): Umkm
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->isAdminUmkm(),
            403,
            'Hanya Admin UMKM yang dapat mengakses halaman ini.'
        );

        $umkm = $user->umkm;

        abort_unless(
            $umkm,
            403,
            'Akun ini belum terhubung dengan UMKM.'
        );

        abort_unless(
            $umkm->status === 'AKTIF',
            403,
            'UMKM Anda belum aktif. Silakan menunggu persetujuan Super Admin.'
        );

        return $umkm;
    }

    protected function simpanFile(
        Request $request,
        string $field,
        string $folder
    ): ?string {
        return $request->hasFile($field)
            ? $request->file($field)->store($folder, 'public')
            : null;
    }

    protected function hapusFile(?string $path): void
    {
        if (
            $path &&
            ! Str::startsWith($path, ['http://', 'https://'])
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
