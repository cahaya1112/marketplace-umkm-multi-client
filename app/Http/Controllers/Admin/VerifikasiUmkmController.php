<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Umkm\Umkm;
use App\Support\MenuSuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerifikasiUmkmController extends Controller
{
    /**
     * Memastikan hanya Super Admin yang dapat mengakses fitur ini.
     */
    private function pastikanSuperAdmin(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->peran === 'SUPER_ADMIN',
            403,
            'Anda tidak memiliki akses ke halaman verifikasi UMKM.'
        );
    }

    /**
     * Menampilkan daftar pengajuan UMKM.
     */
    public function index(Request $request)
    {
        $this->pastikanSuperAdmin();

        $statusValid = [
            'MENUNGGU_VERIFIKASI',
            'AKTIF',
            'DITOLAK',
            'NONAKTIF',
            'SEMUA',
        ];

        $filter = $request->query(
            'status',
            'MENUNGGU_VERIFIKASI'
        );

        if (! in_array($filter, $statusValid, true)) {
            $filter = 'MENUNGGU_VERIFIKASI';
        }

        $query = Umkm::with('pengguna')
            ->orderByDesc('id_umkm');

        if ($filter !== 'SEMUA') {
            $query->where('status', $filter);
        }

        $pengajuan = $query
            ->paginate(10)
            ->withQueryString();

        $jumlahMenunggu = Umkm::where(
            'status',
            'MENUNGGU_VERIFIKASI'
        )->count();

        $jumlahAktif = Umkm::where(
            'status',
            'AKTIF'
        )->count();

        $jumlahDitolak = Umkm::where(
            'status',
            'DITOLAK'
        )->count();

        $menu = MenuSuperAdmin::buat('verifikasi');

        $brandSub = 'Super Admin';

        return view('admin.verifikasi-umkm', compact(
            'pengajuan',
            'filter',
            'jumlahMenunggu',
            'jumlahAktif',
            'jumlahDitolak',
            'menu',
            'brandSub'
        ));
    }

    /**
     * Menyetujui pendaftaran UMKM.
     */
    public function setujui(int $id)
    {
        $this->pastikanSuperAdmin();

        DB::transaction(function () use ($id) {

            $umkm = Umkm::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($umkm->status !== 'MENUNGGU_VERIFIKASI') {
                throw ValidationException::withMessages([
                    'verifikasi' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $umkm->status = 'AKTIF';
            $umkm->catatan_verifikasi = null;
            $umkm->save();
        });

        return redirect()
            ->route('admin.verifikasi.index')
            ->with(
                'sukses',
                'Pendaftaran UMKM berhasil disetujui.'
            );
    }

    /**
     * Menolak pendaftaran UMKM.
     */
    public function tolak(Request $request, int $id)
    {
        $this->pastikanSuperAdmin();

        $data = $request->validate([
            'catatan_verifikasi' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ], [
            'catatan_verifikasi.required' =>
                'Alasan penolakan wajib diisi.',
            'catatan_verifikasi.min' =>
                'Alasan penolakan minimal 5 karakter.',
            'catatan_verifikasi.max' =>
                'Alasan penolakan maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($id, $data) {

            $umkm = Umkm::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($umkm->status !== 'MENUNGGU_VERIFIKASI') {
                throw ValidationException::withMessages([
                    'verifikasi' => 'Pengajuan ini sudah diproses sebelumnya.',
                ]);
            }

            $umkm->status = 'DITOLAK';

            $umkm->catatan_verifikasi =
                $data['catatan_verifikasi'];

            $umkm->save();
        });

        return redirect()
            ->route('admin.verifikasi.index')
            ->with(
                'sukses',
                'Pendaftaran UMKM berhasil ditolak.'
            );
    }
}
