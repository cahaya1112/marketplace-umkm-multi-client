@extends('layouts.dasbor')
@section('title', 'Laporan Penjualan')

@section('content')
@php
$inp = 'h-11 w-full rounded-xl border border-[#E0D6BC] bg-transparent px-3 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30';
$rp = fn ($n) => 'Rp'.number_format((int) $n, 0, ',', '.');
$kosong = (int) $ringkasan->transaksi === 0;
@endphp

<div>
<h1 class="text-2xl font-bold">Laporan Penjualan</h1>
<p class="text-sm text-gray-500">Laporan penjualan per UMKM</p>
</div>

<form id="form-filter" method="GET" action="{{ route('admin.laporan.index') }}" class="mt-5 grid gap-4 rounded-xl border border-[#E0D6BC] bg-white p-4 shadow-sm md:grid-cols-3">
<div>
<label for="umkm" class="mb-1.5 block text-sm">UMKM</label>
<select id="umkm" name="umkm" class="{{ $inp }}">
<option value="">Semua UMKM</option>
@foreach ($daftarUmkm as $u)
<option value="{{ $u->id_umkm }}" @selected((string) ($f['umkm'] ?? '') === (string) $u->id_umkm)>{{ $u->nama }}</option>
@endforeach
</select>
</div>
<div>
<label for="dari" class="mb-1.5 block text-sm">Dari Tanggal</label>
<input id="dari" type="date" name="dari" value="{{ $f['dari'] ?? '' }}" class="{{ $inp }} {{ $errors->has('dari') ? 'border-red-400' : '' }}">
@error('dari')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
<div>
<label for="sampai" class="mb-1.5 block text-sm">Sampai Tanggal</label>
<input id="sampai" type="date" name="sampai" value="{{ $f['sampai'] ?? '' }}" class="{{ $inp }} {{ $errors->has('sampai') ? 'border-red-400' : '' }}">
@error('sampai')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
</form>

<div class="mt-5 grid gap-4 md:grid-cols-3">
<div class="flex items-center gap-3 rounded-xl border border-[#E0D6BC] bg-white p-3 shadow-sm">
<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E4ECE4] text-forest"><x-gi name="trend" class="h-5 w-5" /></span>
<div>
<div class="text-lg font-semibold leading-tight">{{ number_format((int) $ringkasan->terjual, 0, ',', '.') }}</div>
<div class="text-[11px] text-gray-500">Produk Terjual</div>
</div>
</div>
<div class="flex items-center gap-3 rounded-xl border border-[#E0D6BC] bg-white p-3 shadow-sm">
<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E4ECE4] text-forest"><x-gi name="dollar" class="h-5 w-5" /></span>
<div>
<div class="text-lg font-semibold leading-tight">{{ $rp($ringkasan->pendapatan) }}</div>
<div class="text-[11px] text-gray-500">Pendapatan</div>
</div>
</div>
<div class="flex items-center gap-3 rounded-xl border border-[#E0D6BC] bg-white p-3 shadow-sm">
<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#DCE8F1] text-[#447A9C]"><x-gi name="cart" class="h-5 w-5" /></span>
<div>
<div class="text-lg font-semibold leading-tight">{{ number_format((int) $ringkasan->transaksi, 0, ',', '.') }}</div>
<div class="text-[11px] text-gray-500">Transaksi</div>
</div>
</div>
</div>

@if ($kosong)
<div class="mt-16 flex flex-col items-center text-center">
<span class="flex h-16 w-16 items-center justify-center rounded-full bg-[#E3D9BF] text-gray-500"><x-gi name="chart" class="h-7 w-7" /></span>
<h2 class="mt-4 text-base font-semibold">Tidak ada data</h2>
<p class="mt-1 text-xs text-gray-500">Belum ada penjualan.</p>
</div>
@else
{{-- PRODUK TERJUAL --}}
<h2 class="mt-8 text-base font-semibold">Produk Terjual</h2>
<div class="mt-3 overflow-hidden rounded-xl border border-[#E0D6BC] bg-white shadow-sm">
<div class="overflow-x-auto">
<table class="w-full text-left text-sm">
<thead class="bg-[#EFE9DD] text-xs text-gray-500">
<tr>
<th class="px-6 py-3 font-medium">Produk</th>
<th class="px-6 py-3 font-medium">UMKM</th>
<th class="px-6 py-3 text-center font-medium">Terjual</th>
<th class="px-6 py-3 text-right font-medium">Pendapatan</th>
</tr>
</thead>
<tbody>
@foreach ($produkTerjual as $p)
<tr class="border-t border-[#E0D6BC]">
<td class="px-6 py-3 font-medium">{{ $p->produk }}</td>
<td class="px-6 py-3 text-gray-500">{{ $p->umkm }}</td>
<td class="px-6 py-3 text-center">{{ number_format((int) $p->terjual, 0, ',', '.') }}</td>
<td class="whitespace-nowrap px-6 py-3 text-right font-semibold text-forest">{{ $rp($p->pendapatan) }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>

{{-- DAFTAR TRANSAKSI --}}
<h2 class="mt-8 text-base font-semibold">Daftar Transaksi</h2>
<div class="mt-3 overflow-hidden rounded-xl border border-[#E0D6BC] bg-white shadow-sm">
<div class="overflow-x-auto">
<table class="w-full text-left text-sm">
<thead class="bg-[#EFE9DD] text-xs text-gray-500">
<tr>
<th class="px-6 py-3 font-medium">Kode Pesanan</th>
<th class="px-6 py-3 font-medium">Tanggal</th>
<th class="px-6 py-3 font-medium">UMKM</th>
<th class="px-6 py-3 font-medium">Pembeli</th>
<th class="px-6 py-3 text-center font-medium">Item</th>
<th class="px-6 py-3 text-right font-medium">Total</th>
<th class="px-6 py-3 text-center font-medium">Status</th>
</tr>
</thead>
<tbody>
@foreach ($transaksi as $t)
<tr class="border-t border-[#E0D6BC]">
<td class="whitespace-nowrap px-6 py-3 font-medium">{{ $t->kode_pesanan }}</td>
<td class="whitespace-nowrap px-6 py-3 text-gray-500">{{ \Carbon\Carbon::parse($t->dibuat_pada)->format('d/m/Y H:i') }}</td>
<td class="px-6 py-3 text-gray-500">{{ $t->umkm }}</td>
<td class="px-6 py-3 text-gray-500">{{ $t->pembeli }}</td>
<td class="px-6 py-3 text-center">{{ number_format((int) $t->jumlah_item, 0, ',', '.') }}</td>
<td class="whitespace-nowrap px-6 py-3 text-right font-semibold text-forest">{{ $rp($t->total) }}</td>
<td class="px-6 py-3 text-center"><x-lencana :status="$t->status" /></td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
<div class="mt-4">{{ $transaksi->links() }}</div>
@endif

<script>
document.querySelectorAll('#form-filter select, #form-filter input').forEach(function (el) {
el.addEventListener('change', function () { document.getElementById('form-filter').submit(); });
});
</script>
@endsection