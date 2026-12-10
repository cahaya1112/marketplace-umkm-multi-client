@extends('catalog::kelola.layout')

@section('title', 'Laporan Settlement')

@section('content')
<div class="mb-6 flex flex-wrap items-start justify-between gap-3">
    <div>
        <h1 class="text-2xl font-semibold">Laporan Settlement</h1>
        <p class="mt-1 text-sm text-gray-600">Pratinjau pembagian hasil penjualan UMKM setelah komisi marketplace 5%.</p>
    </div>
    <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-800">PRATINJAU — BELUM DICATAT</span>
</div>

<div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
    Data di halaman ini merupakan perhitungan pratinjau dari sub-pesanan yang pembayarannya sudah <strong>PAID</strong>.
    Ini belum membuktikan dana telah ditransfer atau settlement telah dicatat ke ledger.
</div>

<form method="GET" action="{{ route('kelola.laporan-settlement.index') }}" class="mb-6 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4 shadow-sm">
    <div>
        <label for="dari" class="mb-1 block text-xs font-medium text-gray-600">Dari tanggal pembayaran</label>
        <input id="dari" type="date" name="dari" value="{{ $f['dari'] ?? '' }}" class="rounded-lg border-gray-300 text-sm">
    </div>
    <div>
        <label for="sampai" class="mb-1 block text-xs font-medium text-gray-600">Sampai tanggal</label>
        <input id="sampai" type="date" name="sampai" value="{{ $f['sampai'] ?? '' }}" class="rounded-lg border-gray-300 text-sm">
    </div>
    <button type="submit" class="rounded-lg bg-forest px-4 py-2 text-sm font-medium text-white">Terapkan</button>
    <a href="{{ route('kelola.laporan-settlement.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm">Reset</a>
    @error('sampai') <p class="w-full text-xs text-red-600">{{ $message }}</p> @enderror
</form>

<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Sub-pesanan dibayar</p><p class="mt-2 text-2xl font-semibold">{{ number_format((int) $ringkasan->jumlah_sub_pesanan, 0, ',', '.') }}</p></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Total penjualan barang</p><p class="mt-2 text-xl font-semibold">Rp{{ number_format((int) $ringkasan->total_penjualan_barang, 0, ',', '.') }}</p></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Komisi marketplace (5%)</p><p class="mt-2 text-xl font-semibold">Rp{{ number_format((int) $ringkasan->total_komisi, 0, ',', '.') }}</p></div>
    <div class="rounded-xl bg-white p-4 shadow-sm"><p class="text-xs text-gray-500">Pratinjau hak UMKM</p><p class="mt-2 text-xl font-semibold text-forest">Rp{{ number_format((int) $ringkasan->total_hak_umkm, 0, ',', '.') }}</p></div>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow-sm">
    <div class="border-b border-gray-100 px-4 py-4"><h2 class="font-semibold">Rincian per sub-pesanan</h2></div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-4 py-3">Tanggal bayar</th><th class="px-4 py-3">Kode pesanan</th><th class="px-4 py-3">Sub-pesanan</th>
                    <th class="px-4 py-3 text-right">Subtotal barang</th><th class="px-4 py-3 text-right">Komisi 5%</th><th class="px-4 py-3 text-right">Hak UMKM</th><th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($transaksi as $item)
                    @php
                        $komisi = intdiv(((int) $item->subtotal_barang * $komisiBasisPoints) + 5000, 10000);
                        $hakUmkm = (int) $item->subtotal_barang - $komisi;
                    @endphp
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3">{{ $item->waktu_bayar ? \Illuminate\Support\Carbon::parse($item->waktu_bayar)->format('d/m/Y H:i') : '-' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $item->kode_pesanan }}</td>
                        <td class="px-4 py-3">#{{ $item->id_sub_pesanan }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">Rp{{ number_format((int) $item->subtotal_barang, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">Rp{{ number_format($komisi, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-semibold">Rp{{ number_format($hakUmkm, 0, ',', '.') }}</td>
                        <td class="px-4 py-3"><span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800">Pratinjau</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-gray-500">Belum ada sub-pesanan dengan pembayaran berhasil pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-gray-100 px-4 py-3">{{ $transaksi->links() }}</div>
</div>
@endsection
