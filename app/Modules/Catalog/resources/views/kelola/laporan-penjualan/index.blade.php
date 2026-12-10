@extends('catalog::kelola.layout')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold">Laporan Penjualan</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Ringkasan produk, pesanan, dan penjualan {{ $umkm->nama }} berdasarkan periode.</p>

    @include('catalog::kelola.partials.menu')

    <div class="mb-6 rounded-2xl bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('kelola.laporan-penjualan.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="tanggal_mulai" class="mb-1 block text-sm font-medium text-slate-700">Dari tanggal</label>
                <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ substr($tanggalMulai, 0, 10) }}" required class="rounded-xl border border-[#D2A874]/60 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="tanggal_akhir" class="mb-1 block text-sm font-medium text-slate-700">Sampai tanggal</label>
                <input id="tanggal_akhir" type="date" name="tanggal_akhir" value="{{ substr($tanggalAkhir, 0, 10) }}" min="{{ substr($tanggalMulai, 0, 10) }}" required class="rounded-xl border border-[#D2A874]/60 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-xl bg-[#3E5D3C] px-5 py-2 text-sm font-semibold text-white">Tampilkan</button>
            <a href="{{ route('kelola.laporan-penjualan.index') }}" class="rounded-xl border border-[#D2A874]/60 px-4 py-2 text-sm">Reset</a>
            <a href="{{ route('kelola.laporan-penjualan.ekspor', request()->only('tanggal_mulai', 'tanggal_akhir')) }}" class="rounded-xl bg-[#E3D9BF] px-4 py-2 text-sm font-semibold text-slate-800">Ekspor CSV</a>
        </form>
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Produk Terjual</p>
            <p class="mt-2 text-2xl font-bold">{{ number_format($ringkasan['total_produk_terjual'], 0, ',', '.') }} unit</p>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($ringkasan['jumlah_produk'], 0, ',', '.') }} jenis produk</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Jumlah Pesanan</p>
            <p class="mt-2 text-2xl font-bold">{{ number_format($ringkasan['jumlah_pesanan'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm sm:col-span-2">
            <p class="text-sm text-slate-500">Total Penjualan</p>
            <p class="mt-2 text-2xl font-bold text-[#3E5D3C]">Rp{{ number_format($ringkasan['total_penjualan'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
        <div class="border-b border-[#E3D9BF] px-5 py-4">
            <h2 class="font-semibold">Rincian Penjualan per Produk</h2>
            <p class="mt-1 text-xs text-slate-500">Periode {{ substr($tanggalMulai, 0, 10) }} sampai {{ substr($tanggalAkhir, 0, 10) }} · hanya pesanan dengan pembayaran berhasil.</p>
        </div>
        @if ($baris->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">Data laporan tidak tersedia pada periode ini.</div>
        @else
            <table class="w-full text-left text-sm">
                <thead class="bg-[#E3D9BF]/50 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">Nama Produk</th>
                        <th class="px-5 py-3 text-right">Jumlah Terjual</th>
                        <th class="px-5 py-3 text-right">Total Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($baris as $index => $item)
                        <tr class="border-t border-[#E3D9BF]">
                            <td class="px-5 py-3">{{ $index + 1 }}</td>
                            <td class="px-5 py-3 font-medium">{{ $item->nama_produk }}</td>
                            <td class="px-5 py-3 text-right">{{ number_format($item->jumlah_terjual, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-right">Rp{{ number_format($item->total_penjualan, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
