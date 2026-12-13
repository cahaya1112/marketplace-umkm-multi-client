<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Modules\Umkm\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengajuanPencairanController extends Controller
{
    private function keSen($nominal): int
    {
        $nilai = trim((string) $nominal);
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $nilai)) {
            throw ValidationException::withMessages(['nominal' => 'Format nominal tidak valid.']);
        }

        [$rupiah, $sen] = array_pad(explode('.', $nilai, 2), 2, '0');
        return ((int) $rupiah * 100) + (int) str_pad($sen, 2, '0');
    }

    private function formatRupiah(int $sen): string
    {
        return sprintf('%d.%02d', intdiv($sen, 100), $sen % 100);
    }

    private function saldoTersediaSen(int $idUmkm): int
    {
        $saldo = DB::table('ledger_entries')
            ->where('kode_akun', 'UTANG_UMKM')
            ->where('id_umkm', $idUmkm)
            ->selectRaw('COALESCE(SUM(kredit - debit), 0) AS saldo')
            ->value('saldo');

        return $this->keSen($saldo ?? '0');
    }

    public function index(Umkm $umkm)
    {
        $saldoLedgerSen = $this->saldoTersediaSen($umkm->id_umkm);
        $dipesanSen = $this->keSen(DB::table('pengajuan_pencairan')
            ->where('id_umkm', $umkm->id_umkm)
            ->whereIn('status', ['DIAJUKAN', 'DISETUJUI'])
            ->sum('nominal') ?: '0');
        $saldoTersediaSen = max(0, $saldoLedgerSen - $dipesanSen);

        // Nilai dikirim sebagai string desimal agar tidak kehilangan presisi.
        $saldoLedger = $this->formatRupiah($saldoLedgerSen);
        $dipesan = $this->formatRupiah($dipesanSen);
        $saldoTersedia = $this->formatRupiah($saldoTersediaSen);

        $pengajuan = DB::table('pengajuan_pencairan')
            ->where('id_umkm', $umkm->id_umkm)
            ->orderByDesc('id_pengajuan_pencairan')
            ->paginate(10);

        $menu = \App\Support\MenuUmkm::buat($umkm, 'pencairan');
        $brandSub = $umkm->nama;
        return view('umkm.pengajuan-pencairan', compact('umkm', 'saldoLedger', 'dipesan', 'saldoTersedia', 'pengajuan', 'menu', 'brandSub'));
    }

    public function store(Request $request, Umkm $umkm)
    {
        $data = $request->validate([
            'nominal' => ['required', 'numeric', 'min:10000', 'regex:/^\d+(\.\d{1,2})?$/'],
            'nama_bank' => ['required', 'string', 'max:100'],
            'nomor_rekening' => ['required', 'string', 'max:50'],
            'nama_pemilik_rekening' => ['required', 'string', 'max:150'],
        ]);

        $nominalSen = $this->keSen($data['nominal']);

        DB::transaction(function () use ($umkm, $data, $nominalSen) {
            // Semua pengajuan untuk UMKM yang sama diserialisasi melalui baris UMKM.
            DB::table('umkm')->where('id_umkm', $umkm->id_umkm)->lockForUpdate()->first();

            $saldoSen = $this->saldoTersediaSen($umkm->id_umkm);
            $terpesanSen = $this->keSen(DB::table('pengajuan_pencairan')
                ->where('id_umkm', $umkm->id_umkm)
                ->whereIn('status', ['DIAJUKAN', 'DISETUJUI'])
                ->sum('nominal') ?: '0');

            if ($nominalSen > ($saldoSen - $terpesanSen)) {
                throw ValidationException::withMessages(['nominal' => 'Nominal melebihi saldo tersedia yang dapat dicairkan.']);
            }

            DB::table('pengajuan_pencairan')->insert([
                'id_umkm' => $umkm->id_umkm,
                'nominal' => $this->formatRupiah($nominalSen),
                'nama_bank' => $data['nama_bank'],
                'nomor_rekening' => $data['nomor_rekening'],
                'nama_pemilik_rekening' => $data['nama_pemilik_rekening'],
                'status' => 'DIAJUKAN',
                'diajukan_pada' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }, 3);

        return back()->with('success', 'Pengajuan pencairan berhasil dikirim ke Super Admin.');
    }
}
