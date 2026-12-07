
@extends('layouts.pelanggan')

@section('title', 'Pesanan Saya | Marketplace UMKM')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-forest">Pesanan Saya</h1>
    <p class="mt-1 text-sm text-gray-500">
        Lihat daftar transaksi dan perkembangan pesananmu.
    </p>
</div>

{{-- Navigasi kategori pesanan --}}
<div class="mb-6 overflow-x-auto">
    <div class="flex min-w-max gap-2 border-b border-[#E8DFC6] pb-2">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('pesanan.saya', ['status' => $key]) }}"
               class="rounded-lg px-4 py-2.5 text-sm font-medium transition
                   {{ $statusAktif === $key
                       ? 'bg-forest text-white'
                       : 'bg-white text-gray-600 hover:bg-[#F4F0E5] hover:text-forest' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</div>

@if ($pesanan->isEmpty())
    <div class="rounded-2xl border border-[#E8DFC6] bg-white p-10 text-center shadow-sm">
        <div class="mb-3 text-4xl">📦</div>

        @if ($statusAktif === 'semua')
            <h2 class="font-semibold text-ink">Belum Ada Pesanan</h2>
            <p class="mt-2 text-sm text-gray-500">
                Kamu belum memiliki pesanan. Yuk, temukan produk UMKM favoritmu!
            </p>

            <a href="{{ route('katalog.index') }}"
               class="mt-5 inline-block rounded-lg bg-forest px-5 py-2.5 text-sm font-medium text-white hover:bg-forestdark">
                Lihat Katalog
            </a>
        @else
            <h2 class="font-semibold text-ink">
                Belum Ada Pesanan {{ $tabs[$statusAktif] }}
            </h2>
            <p class="mt-2 text-sm text-gray-500">
                Belum ada transaksi dalam kategori ini.
            </p>
        @endif
    </div>
@else
    <div class="space-y-4">
        @foreach ($pesanan as $item)
            <div class="rounded-xl border border-[#E8DFC6] bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-3">
                    <div>
                        <p class="text-xs text-gray-400">Kode Pesanan</p>
                        <p class="font-semibold text-forest">
                            {{ $item->kode_pesanan }}
                        </p>
                    </div>

                    <p class="text-xs text-gray-500">
                        {{ $item->tanggal_pesanan?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div class="space-y-4 py-4">
                    @foreach ($item->subPesanan as $sub)
                        <div>
                            <p class="mb-2 text-sm font-semibold text-ink">
                                {{ $sub->umkm->nama_umkm ?? 'UMKM' }}
                            </p>

                            @foreach ($sub->detail as $detail)
                                <div class="flex justify-between gap-3 py-1 text-sm">
                                    <div>
                                        <p class="text-gray-700">
                                            {{ $detail->nama_produk_snapshot ?? 'Produk' }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            {{ $detail->jumlah }} produk
                                        </p>
                                    </div>

                                    <p class="whitespace-nowrap font-medium">
                                        Rp{{ number_format(
                                            (($detail->harga_custom ?? 0) > 0
                                                ? $detail->harga_custom
                                                : $detail->harga_retail) * $detail->jumlah,
                                            0, ',', '.'
                                        ) }}
                                    </p>
                                </div>
                            @endforeach

                            <div class="mt-3">
                                @php
                                    $statusBadge = match ($sub->status_sub_pesanan) {
                                        'MENUNGGU_PEMBAYARAN' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'DIPROSES' => 'bg-blue-100 text-blue-800 border-blue-300',
                                        'DIKIRIM' => 'bg-violet-100 text-violet-800 border-violet-300',
                                        'SELESAI' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        'DIBATALKAN' => 'bg-red-100 text-red-800 border-red-300',
                                        default => 'bg-gray-100 text-gray-700 border-gray-300',
                                    };
                                @endphp

                                <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $statusBadge }}">
                                    {{ str_replace('_', ' ', $sub->status_sub_pesanan) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end border-t border-gray-100 pt-3">
                    <a href="{{ route('pesanan.detail', $item->id_pesanan) }}"
                       class="rounded-lg bg-forest px-4 py-2 text-xs font-medium text-white hover:bg-forestdark">
                        Lihat Detail
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $pesanan->links() }}
    </div>
@endif
@endsection