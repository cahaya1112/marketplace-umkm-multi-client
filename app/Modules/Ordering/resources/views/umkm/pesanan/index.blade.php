
@extends('catalog::kelola.layout')

@section('title', 'Kelola Pesanan')

@section('content')
@php
    $warnaStatus = [
        'MENUNGGU_PEMBAYARAN' => 'bg-amber-100 text-amber-800',
        'DIPROSES' => 'bg-blue-100 text-blue-800',
        'DIKIRIM' => 'bg-violet-100 text-violet-800',
        'SELESAI' => 'bg-emerald-100 text-emerald-800',
        'DIBATALKAN' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="w-full">
    <h1 class="text-3xl font-bold">Kelola Pesanan</h1>

    <p class="mb-6 mt-1 text-sm text-slate-600">
        Daftar pesanan pelanggan untuk UMKM {{ $umkm->nama }}.
        Kelola pesanan dan perbarui status pengiriman di sini.
    </p>

    @include('catalog::kelola.partials.menu')

    @if (session('sukses'))
        <div class="mb-4 rounded-xl bg-emerald-100 px-4 py-3 text-sm text-emerald-800">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($subPesanan->isEmpty())
        <div class="rounded-2xl bg-white p-10 text-center text-slate-500 shadow-sm">
            <p class="font-semibold">Belum ada pesanan.</p>
            <p class="mt-1 text-sm">Pesanan pelanggan akan muncul di halaman ini.</p>
        </div>
    @else
        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#E3D9BF]/50 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Kode Pesanan</th>
                        <th class="px-4 py-3">Pembeli</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($subPesanan as $item)
                        @php
                            $pesanan = $item->pesanan;
                            $pengguna = $pesanan?->pengguna;
                            $status = $item->status_sub_pesanan;
                            $kelasStatus = $warnaStatus[$status] ?? 'bg-slate-100 text-slate-700';
                        @endphp

                        <tr class="border-t border-[#E3D9BF]">
                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $pesanan?->kode_pesanan ?? 'Pesanan #' . $item->id_pesanan }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    Subpesanan #{{ $item->id_sub_pesanan }}
                                </p>
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $pesanan?->nama_penerima_snapshot ?? $pengguna?->nama ?? 'Pembeli' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $pesanan?->nomor_telepon_snapshot ?? $pengguna?->nomor_telepon ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $item->detail->count() }} produk
                                </p>

                                @foreach ($item->detail->take(2) as $detail)
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $detail->nama_produk_snapshot ?? 'Produk' }}
                                        ({{ $detail->jumlah ?? 1 }})
                                    </p>
                                @endforeach

                                @if ($item->detail->count() > 2)
                                    <p class="mt-1 text-xs text-slate-400">
                                        +{{ $item->detail->count() - 2 }} produk lainnya
                                    </p>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-slate-600">
                                {{ $pesanan?->tanggal_pesanan?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $kelasStatus }}">
                                    {{ str_replace('_', ' ', $status) }}
                                </span>

                                @if ($status === 'DIKIRIM' && $item->nomor_resi)
                                    <p class="mt-2 text-xs text-slate-500">
                                        Resi: {{ $item->nomor_resi }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('kelola.pesanan.show', $item->id_sub_pesanan) }}"
                                   class="inline-block rounded-lg bg-[#3E5D3C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#304A2F]">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $subPesanan->links() }}
        </div>
    @endif
</div>
@endsection
