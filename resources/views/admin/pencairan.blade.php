@extends('layouts.dasbor')
@section('title', 'Pengajuan Pencairan UMKM')
@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div><p class="text-xs font-semibold uppercase tracking-wider text-forest">Keuangan platform</p><h1 class="mt-1 text-2xl font-bold">Pengajuan Pencairan UMKM</h1><p class="mt-1 text-sm text-gray-600">Periksa permintaan pencairan dan catat bukti transfer setelah pembayaran dilakukan.</p></div>
    @if(session('success'))<div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Menunggu pemeriksaan</p><p class="mt-2 text-2xl font-bold">{{ $ringkasan->menunggu }}</p></div>
        <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Disetujui, menunggu transfer</p><p class="mt-2 text-2xl font-bold text-blue-700">{{ $ringkasan->disetujui }}</p></div>
        <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Ditolak</p><p class="mt-2 text-2xl font-bold text-red-700">{{ $ringkasan->ditolak }}</p></div>
        <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Total sudah dibayarkan</p><p class="mt-2 text-xl font-bold text-forest">Rp{{ number_format((float)$ringkasan->total_dibayarkan,0,',','.') }}</p></div>
    </div>
    <form method="GET" class="flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm"><label class="text-xs text-gray-600">Filter status<select name="status" class="mt-1 block rounded-lg border-gray-300 text-sm"><option value="">Semua status</option>@foreach(['DIAJUKAN','DISETUJUI','DITOLAK','DIBAYARKAN'] as $s)<option value="{{ $s }}" @selected($status===$s)>{{ $s }}</option>@endforeach</select></label><button class="rounded-lg bg-forest px-4 py-2 text-sm font-semibold text-white">Terapkan</button><a href="{{ route('admin.pencairan.index') }}" class="rounded-lg border px-4 py-2 text-sm">Reset</a></form>
    <div class="overflow-hidden rounded-xl bg-white shadow-sm"><div class="border-b px-4 py-4"><h2 class="font-semibold">Daftar pengajuan</h2></div><div class="overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="px-4 py-3">UMKM / ID</th><th class="px-4 py-3 text-right">Nominal</th><th class="px-4 py-3">Rekening tujuan</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Tanggal</th><th class="min-w-64 px-4 py-3">Tindakan / catatan</th></tr></thead><tbody class="divide-y">
    @forelse($pengajuan as $p)<tr class="align-top"><td class="px-4 py-4 font-semibold">{{ $p->nama_umkm }}<div class="text-xs font-normal text-gray-500">#{{ $p->id_pengajuan_pencairan }}</div></td><td class="whitespace-nowrap px-4 py-4 text-right font-semibold">Rp{{ number_format((float)$p->nominal,0,',','.') }}</td><td class="px-4 py-4">{{ $p->nama_bank }}<div class="text-xs text-gray-600">{{ $p->nomor_rekening }}</div><div class="text-xs text-gray-500">a.n. {{ $p->nama_pemilik_rekening }}</div></td><td class="px-4 py-4"><span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $p->status==='DIBAYARKAN'?'bg-green-100 text-green-800':($p->status==='DITOLAK'?'bg-red-100 text-red-700':($p->status==='DISETUJUI'?'bg-blue-100 text-blue-700':'bg-amber-100 text-amber-800')) }}">{{ $p->status }}</span></td><td class="whitespace-nowrap px-4 py-4 text-xs">{{ \Illuminate\Support\Carbon::parse($p->diajukan_pada)->format('d/m/Y H:i') }}</td><td class="px-4 py-4">
        @if($p->status==='DIAJUKAN')
            <form method="POST" action="{{ route('admin.pencairan.proses',$p->id_pengajuan_pencairan) }}" class="space-y-2">@csrf<input type="hidden" name="aksi" value="setujui"><input name="catatan" placeholder="Catatan persetujuan (opsional)" class="w-full rounded-lg border-gray-300 text-xs"><button class="rounded-lg bg-green-700 px-3 py-2 text-xs font-semibold text-white">Setujui pengajuan</button></form>
            <form method="POST" action="{{ route('admin.pencairan.proses',$p->id_pengajuan_pencairan) }}" class="mt-3 space-y-2">@csrf<input type="hidden" name="aksi" value="tolak"><input name="catatan" placeholder="Alasan penolakan" required class="w-full rounded-lg border-gray-300 text-xs"><button class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700">Tolak pengajuan</button></form>
        @elseif($p->status==='DISETUJUI')
            <form method="POST" action="{{ route('admin.pencairan.dibayarkan',$p->id_pengajuan_pencairan) }}" class="space-y-2">@csrf<label class="block text-xs text-gray-600">Referensi / bukti transfer<input name="referensi_transfer" required maxlength="100" placeholder="Nomor referensi transfer" class="mt-1 w-full rounded-lg border-gray-300 text-xs"></label><button class="rounded-lg bg-forest px-3 py-2 text-xs font-semibold text-white">Konfirmasi sudah dibayar</button></form>
        @else
            <p class="text-xs text-gray-700">{{ $p->catatan ?: '-' }}</p>@if($p->referensi_transfer)<p class="mt-1 text-xs text-gray-500">Referensi: {{ $p->referensi_transfer }}</p>@endif
            @if($p->dibayarkan_pada)<p class="mt-1 text-xs text-gray-500">Dibayarkan: {{ \Illuminate\Support\Carbon::parse($p->dibayarkan_pada)->format('d/m/Y H:i') }}</p>@endif
        @endif
    </td></tr>
    @empty<tr><td colspan="6" class="px-4 py-12 text-center text-gray-500">Belum ada pengajuan pencairan.</td></tr>@endforelse
    </tbody></table></div><div class="border-t px-4 py-3">{{ $pengajuan->links() }}</div></div>
</div>
@endsection
