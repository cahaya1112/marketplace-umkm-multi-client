<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LedgerService;
use App\Support\MenuSuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PencairanController extends Controller
{
    private function keSen($nominal): int
    {
        $nilai = trim((string) $nominal);
        if (!preg_match('/^\d+(?:\.\d{1,2})?$/', $nilai)) {
            throw ValidationException::withMessages(['nominal' => 'Format nominal pencairan tidak valid.']);
        }

        [$rupiah, $sen] = array_pad(explode('.', $nilai, 2), 2, '0');
        return ((int) $rupiah * 100) + (int) str_pad($sen, 2, '0');
    }

    private function formatRupiah(int $sen): string
    {
        return sprintf('%d.%02d', intdiv($sen, 100), $sen % 100);
    }

    public function index(Request $request)
    {
        $status = $request->validate(['status' => ['nullable', 'in:DIAJUKAN,DISETUJUI,DITOLAK,DIBAYARKAN']])['status'] ?? null;
        $pengajuan = DB::table('pengajuan_pencairan as pp')
            ->join('umkm as u', 'u.id_umkm', '=', 'pp.id_umkm')
            ->when($status, fn ($q) => $q->where('pp.status', $status))
            ->select('pp.*', 'u.nama as nama_umkm')
            ->orderByRaw("CASE pp.status WHEN 'DIAJUKAN' THEN 1 WHEN 'DISETUJUI' THEN 2 WHEN 'DITOLAK' THEN 3 WHEN 'DIBAYARKAN' THEN 4 ELSE 5 END")
            ->orderByDesc('pp.id_pengajuan_pencairan')->paginate(15)->withQueryString();

        $ringkasan = DB::table('pengajuan_pencairan')
            ->selectRaw("COUNT(CASE WHEN status='DIAJUKAN' THEN 1 END) AS menunggu")
            ->selectRaw("COUNT(CASE WHEN status='DISETUJUI' THEN 1 END) AS disetujui")
            ->selectRaw("COUNT(CASE WHEN status='DITOLAK' THEN 1 END) AS ditolak")
            ->selectRaw("COALESCE(SUM(CASE WHEN status='DIBAYARKAN' THEN nominal ELSE 0 END),0) AS total_dibayarkan")
            ->first();

        $menu = MenuSuperAdmin::buat('pencairan');
        $brandSub = 'Super Admin';

        return view('admin.pencairan', compact('pengajuan', 'status', 'ringkasan', 'menu', 'brandSub'));
    }

    public function proses(Request $request, int $id)
    {
        $data = $request->validate([
            'aksi' => ['required', 'in:setujui,tolak'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $id, $data) {
            $row = DB::table('pengajuan_pencairan')->where('id_pengajuan_pencairan', $id)->lockForUpdate()->first();
            abort_unless($row, 404);
            DB::table('umkm')->where('id_umkm', $row->id_umkm)->lockForUpdate()->first();
            if ($row->status !== 'DIAJUKAN') {
                throw ValidationException::withMessages(['status' => 'Pengajuan ini sudah diproses.']);
            }

            DB::table('pengajuan_pencairan')->where('id_pengajuan_pencairan', $id)->update([
                'status' => $data['aksi'] === 'setujui' ? 'DISETUJUI' : 'DITOLAK',
                'catatan' => $data['catatan'] ?? null,
                'diproses_oleh' => $request->user()->id_pengguna,
                'diproses_pada' => now(), 'updated_at' => now(),
            ]);
        }, 3);

        return back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function tandaiDibayarkan(Request $request, int $id, LedgerService $ledger)
    {
        $data = $request->validate(['referensi_transfer' => ['required', 'string', 'max:100']]);

        DB::transaction(function () use ($request, $id, $data, $ledger) {
            $row = DB::table('pengajuan_pencairan')->where('id_pengajuan_pencairan', $id)->lockForUpdate()->first();
            abort_unless($row, 404);
            DB::table('umkm')->where('id_umkm', $row->id_umkm)->lockForUpdate()->first();
            if ($row->status !== 'DISETUJUI') {
                throw ValidationException::withMessages(['status' => 'Hanya pengajuan yang disetujui yang dapat ditandai sudah dibayarkan.']);
            }

            $nominalSen = $this->keSen($row->nominal);
            $saldoSen = $this->keSen(DB::table('ledger_entries')
                ->where('kode_akun', LedgerService::UTANG_UMKM)
                ->where('id_umkm', $row->id_umkm)
                ->selectRaw('COALESCE(SUM(kredit - debit), 0) AS saldo')
                ->value('saldo') ?? '0');
            $pengajuanLainSen = $this->keSen(DB::table('pengajuan_pencairan')
                ->where('id_umkm', $row->id_umkm)
                ->where('id_pengajuan_pencairan', '<>', $row->id_pengajuan_pencairan)
                ->whereIn('status', ['DIAJUKAN', 'DISETUJUI'])
                ->sum('nominal') ?: '0');

            if ($nominalSen > ($saldoSen - $pengajuanLainSen)) {
                throw ValidationException::withMessages([
                    'nominal' => 'Saldo tersedia tidak mencukupi untuk menyelesaikan pencairan ini.',
                ]);
            }

            // Jangan mencatat transfer jika kas marketplace di ledger belum cukup.
            // Penjualan COD tidak menambah kas marketplace karena diterima melalui kurir/UMKM.
            $kasMarketplaceSen = $this->keSen(DB::table('ledger_entries')
                ->where('kode_akun', LedgerService::KAS_MARKETPLACE)
                ->selectRaw('COALESCE(SUM(debit - kredit), 0) AS saldo')
                ->value('saldo') ?? '0');
            if ($nominalSen > $kasMarketplaceSen) {
                throw ValidationException::withMessages([
                    'referensi_transfer' => 'Kas marketplace pada ledger belum mencukupi. Pastikan dana benar-benar tersedia sebelum mencatat transfer.',
                ]);
            }

            $nominal = $this->formatRupiah($nominalSen);
            $ledger->catat([
                'kode_jurnal' => 'WITHDRAWAL-' . $row->id_pengajuan_pencairan,
                'jenis_transaksi' => 'WITHDRAWAL_UMKM',
                'sumber_tipe' => 'PENGAJUAN_PENCAIRAN',
                'sumber_id' => $row->id_pengajuan_pencairan,
                'kunci_idempotensi' => 'WITHDRAWAL-PAID-' . $row->id_pengajuan_pencairan,
                'id_pengguna' => $request->user()->id_pengguna,
                'keterangan' => 'Pencairan dana UMKM berdasarkan referensi transfer ' . $data['referensi_transfer'],
                'baris' => [
                    ['kode_akun' => LedgerService::UTANG_UMKM, 'debit' => $nominal, 'kredit' => 0, 'id_umkm' => $row->id_umkm, 'keterangan' => 'Mengurangi saldo tersedia UMKM.'],
                    ['kode_akun' => LedgerService::KAS_MARKETPLACE, 'debit' => 0, 'kredit' => $nominal, 'keterangan' => 'Pencairan dana kepada UMKM.'],
                ],
            ]);

            DB::table('pengajuan_pencairan')->where('id_pengajuan_pencairan', $id)->update([
                'status' => 'DIBAYARKAN', 'referensi_transfer' => $data['referensi_transfer'],
                'dibayarkan_pada' => now(), 'updated_at' => now(),
            ]);
        }, 3);

        return back()->with('success', 'Pencairan ditandai selesai dan jurnal Ledger telah dicatat.');
    }
}
