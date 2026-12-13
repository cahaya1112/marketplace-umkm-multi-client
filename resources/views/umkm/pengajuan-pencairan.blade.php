@extends('layouts.dasbor')
@section('title', 'Pengajuan Pencairan Dana')
@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    <div><p class="text-xs font-semibold uppercase tracking-wider text-forest">Keuangan UMKM</p><h1 class="mt-1 text-2xl font-bold">Pengajuan Pencairan Dana</h1><p class="mt-1 text-sm text-gray-600">Ajukan pencairan dari saldo penjualan yang sudah dilepas ke saldo tersedia.</p></div>
    @if(session('success'))<div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs text-gray-500">Saldo ledger</p><p class="mt-2 text-xl font-bold">Rp{{ number_format((float)$saldoLedger,0,',','.') }}</p></div>
        <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs text-gray-500">Dana dalam pengajuan</p><p class="mt-2 text-xl font-bold text-amber-700">Rp{{ number_format((float)$dipesan,0,',','.') }}</p></div>
        <div class="rounded-2xl bg-forest p-5 text-white shadow-sm"><p class="text-xs text-white/80">Saldo dapat diajukan</p><p class="mt-2 text-xl font-bold">Rp{{ number_format((float)$saldoTersedia,0,',','.') }}</p></div>
    </div>
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)]">
        <section class="rounded-2xl bg-white p-5 shadow-sm"><h2 class="font-semibold">Formulir pencairan</h2><p class="mt-1 text-xs text-gray-500">Minimal pengajuan Rp10.000. Pastikan data rekening benar.</p>
            <form method="POST" action="{{ route('umkm.pencairan.store', ['umkm'=>$umkm->id_umkm]) }}" class="mt-4 space-y-3">@csrf
                <label class="block text-sm font-medium">Nominal pencairan<input name="nominal" type="number" min="10000" step="0.01" value="{{ old('nominal') }}" required class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-forest focus:ring-forest"></label>
                <label class="block text-sm font-medium">Nama bank<input name="nama_bank" maxlength="100" value="{{ old('nama_bank') }}" required class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <label class="block text-sm font-medium">Nomor rekening<input name="nomor_rekening" maxlength="50" value="{{ old('nomor_rekening') }}" required class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <label class="block text-sm font-medium">Nama pemilik rekening<input name="nama_pemilik_rekening" maxlength="150" value="{{ old('nama_pemilik_rekening') }}" required class="mt-1 w-full rounded-lg border-gray-300 text-sm"></label>
                <button class="w-full rounded-lg bg-forest px-4 py-2.5 text-sm font-semibold text-white hover:bg-forestdark">Kirim pengajuan</button>
            </form>
        </section>
        <section class="rounded-2xl bg-white p-5 shadow-sm"><div class="mb-4 flex items-center justify-between"><h2 class="font-semibold">Riwayat pengajuan</h2><span class="text-xs text-gray-500">{{ $pengajuan->total() }} pengajuan</span></div>
            <div class="overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="border-b text-xs text-gray-500"><tr><th class="py-3 pr-3">Nominal</th><th class="py-3 pr-3">Status</th><th class="py-3 pr-3">Tanggal</th><th class="py-3">Catatan</th></tr></thead><tbody class="divide-y">
            @forelse($pengajuan as $p)<tr><td class="whitespace-nowrap py-3 pr-3 font-semibold">Rp{{ number_format((float)$p->nominal,0,',','.') }}<div class="text-xs font-normal text-gray-500">{{ $p->nama_bank }} · {{ $p->nomor_rekening }}</div></td><td class="py-3 pr-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $p->status==='DIBAYARKAN'?'bg-green-100 text-green-800':($p->status==='DITOLAK'?'bg-red-100 text-red-700':($p->status==='DISETUJUI'?'bg-blue-100 text-blue-700':'bg-amber-100 text-amber-800')) }}">{{ $p->status }}</span></td><td class="whitespace-nowrap py-3 pr-3 text-xs">{{ \Illuminate\Support\Carbon::parse($p->diajukan_pada)->format('d/m/Y') }}</td><td class="py-3 text-xs text-gray-600">{{ $p->catatan ?: ($p->referensi_transfer ?: '-') }}</td></tr>
            @empty<tr><td colspan="4" class="py-10 text-center text-gray-500">Belum ada pengajuan pencairan.</td></tr>@endforelse
            </tbody></table></div><div class="mt-4">{{ $pengajuan->links() }}</div>
        </section>
    </div>
</div>
@endsection
