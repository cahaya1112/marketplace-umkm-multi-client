@extends('layouts.dasbor')
@section('title', 'Monitoring Produk')

@section('content')
@php
$sel = 'h-11 w-full rounded-xl border border-[#E0D6BC] bg-transparent px-3 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30';
@endphp

<div>
<h1 class="text-2xl font-bold">Monitoring Produk</h1>
<p class="text-sm text-gray-500">Pantau semua produk di platform</p>
</div>

<form id="form-filter" method="GET" action="{{ route('admin.produk.index') }}" class="mt-5 grid gap-4 md:grid-cols-3">
<select name="umkm" class="{{ $sel }}">
<option value="">Semua UMKM</option>
@foreach ($daftarUmkm as $u)
<option value="{{ $u->id_umkm }}" @selected((string) ($f['umkm'] ?? '') === (string) $u->id_umkm)>{{ $u->nama }}</option>
@endforeach
</select>
<select name="kategori" class="{{ $sel }}">
<option value="">Semua Kategori</option>
@foreach ($daftarKategori as $k)
<option value="{{ $k->id_kategori }}" @selected((string) ($f['kategori'] ?? '') === (string) $k->id_kategori)>{{ $k->nama }}</option>
@endforeach
</select>
<select name="status" class="{{ $sel }}">
<option value="">Semua Status</option>
<option value="TERSEDIA" @selected(($f['status'] ?? '') === 'TERSEDIA')>Tersedia</option>
<option value="HABIS" @selected(($f['status'] ?? '') === 'HABIS')>Habis</option>
</select>
</form>

<div class="mt-5 overflow-hidden rounded-xl border border-[#E0D6BC] bg-white shadow-sm">
<div class="overflow-x-auto">
<table class="w-full text-left text-sm">
<thead class="bg-[#EFE9DD] text-xs text-gray-500">
<tr>
<th class="px-6 py-3 font-medium">Produk</th>
<th class="px-6 py-3 font-medium">UMKM</th>
<th class="px-6 py-3 font-medium">Kategori</th>
<th class="px-6 py-3 text-right font-medium">Harga</th>
<th class="px-6 py-3 text-center font-medium">Stok</th>
<th class="px-6 py-3 text-center font-medium">Status</th>
</tr>
</thead>
<tbody>
@forelse ($produk as $p)
<tr class="border-t border-[#E0D6BC]">
<td class="px-6 py-3">
<div class="flex items-center gap-3">
@if ($p->gambar_url)
<img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" class="h-7 w-7 shrink-0 rounded-md object-cover">
@else
<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-[#F3ECD6] text-gray-400"><x-gi name="box" class="h-4 w-4" /></span>
@endif
<span class="font-medium">{{ $p->nama }}</span>
</div>
</td>
<td class="px-6 py-3 text-gray-500">{{ $p->umkm }}</td>
<td class="px-6 py-3 text-gray-500">{{ $p->kategori }}</td>
<td class="whitespace-nowrap px-6 py-3 text-right font-semibold text-forest">Rp{{ number_format($p->harga_retail, 0, ',', '.') }}</td>
<td class="px-6 py-3 text-center">{{ $p->stok }}</td>
<td class="px-6 py-3 text-center">
@if ($p->stok > 0)
<span class="whitespace-nowrap rounded-full border border-green-200 bg-green-100 px-2.5 py-0.5 text-[11px] font-medium text-green-800">Tersedia</span>
@else
<span class="whitespace-nowrap rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-medium text-red-600">Habis</span>
@endif
</td>
</tr>
@empty
<tr>
<td colspan="6" class="px-6 py-10 text-center text-xs text-gray-500">Tidak ada produk yang sesuai.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>

<div class="mt-4">{{ $produk->links() }}</div>

<script>
document.querySelectorAll('#form-filter select').forEach(function (s) {
s.addEventListener('change', function () { document.getElementById('form-filter').submit(); });
});
</script>
@endsection