<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Laravel\Fortify\Fortify;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        // Jika yang mendaftar adalah Mitra UMKM,
        // jangan biarkan langsung masuk dashboard penjual.
        if ($user && $user->peran === 'ADMIN_UMKM') {

            // Logout setelah akun dan pengajuan berhasil dibuat.
            Auth::guard(config('fortify.guard'))->logout();

            // Hapus sesi login.
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Arahkan ke halaman menunggu verifikasi.
            return redirect()->route('pendaftaran.mitra.menunggu');
        }

        // Registrasi Pembeli tetap mengikuti perilaku Fortify.
        return $request->wantsJson()
            ? response()->json('', 201)
            : redirect()->intended(Fortify::redirects('register'));
    }
}
