<?php

namespace App\Http\Middleware;

use App\Modules\Umkm\Umkm;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

/**
 * FR-AUTH-04 / UC-AUTH-04 - Otorisasi Client.
 *
 * Memastikan:
 * 1. UMKM benar-benar dimiliki pengguna yang login.
 * 2. UMKM sudah disetujui dan berstatus AKTIF.
 *
 * ID UMKM dari URL tidak pernah dipercaya
 * sebelum dicocokkan dengan data di server.
 */
final class EnsureUmkmAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $umkm = $request->route('umkm');

        // Pastikan parameter UMKM berupa model.
        if (! $umkm instanceof Umkm) {
            $umkm = Umkm::find($umkm);

            abort_if(
                $umkm === null,
                404,
                'UMKM tidak ditemukan.'
            );

            $request->route()->setParameter('umkm', $umkm);
        }

        // Pastikan pengguna memiliki hak atas UMKM tersebut.
        if (
            $user === null ||
            ! Gate::forUser($user)->allows('manage', $umkm)
        ) {
            abort(
                403,
                'Anda tidak memiliki hak akses terhadap data UMKM ini.'
            );
        }

        // UMKM harus sudah disetujui Super Admin.
        if ($umkm->status !== 'AKTIF') {
            abort(
                403,
                'UMKM Anda belum aktif. Silakan menunggu persetujuan Super Admin.'
            );
        }

        return $next($request);
    }
}
