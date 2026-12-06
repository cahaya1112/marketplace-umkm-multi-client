
@extends('catalog::kelola.layout')

@section('title', 'Pengajuan Retur UMKM')

@section('content')
@php
    $warnaStatus = [
        'MENUNGGU_PERSETUJUAN' => 'bg-amber-100 text-amber-800',
        'DISETUJUI' => 'bg-blue-100 text-blue-800',
        'DITOLAK' => 'bg-red-100 text-red-700',
        'DIPROSES' => 'bg-violet-100 text-violet-800',
        'SELESAI' => 'bg-emerald-100 text-emerald-800',
    ];
@endphp

<div class="w-full">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-800">
            Kelola Pengajuan Retur
        </h1>

        <p class="mt-1 text-sm text-slate-600">
            Daftar pengajuan retur dari pembeli untuk UMKM {{ $umkm->nama }}.
        </p>
    </div>

    @include('catalog::kelola.partials.menu')

    @if ($retur->isEmpty())

        <div class="rounded-2xl bg-white p-10 text-center text-slate-500 shadow-sm">
            Belum ada pengajuan retur untuk UMKM ini.
        </div>

    @else

        <div class="overflow-x-auto rounded-2xl bg-white shadow-sm">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#E3D9BF]/50 text-xs uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">ID Retur</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Pembeli</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Jenis Retur</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($retur as $item)

                        @php
                            $status = $item->status_retur;
                            $kelasStatus = $warnaStatus[$status] ?? 'bg-slate-100 text-slate-700';

                            $detail = $item->detailPesanan;
                            $subPesanan = $detail?->subPesanan;
                            $pesanan = $subPesanan?->pesanan;
                        @endphp

                        <tr class="border-t border-[#E3D9BF]">

                            <td class="px-4 py-3 font-semibold">
                                #{{ $item->id_retur }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $detail?->nama_produk_snapshot ?? $detail?->produk?->nama_produk ?? 'Produk' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $pesanan?->nama_penerima_snapshot ?? 'Pembeli' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->jumlah }} barang
                            </td>

                            <td class="px-4 py-3">
                                {{ str_replace('_', ' ', $item->jenis_retur) }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->waktu_diajukan?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-2.5 py-1 text-xs font-semibold {{ $kelasStatus }}">
                                    {{ str_replace('_', ' ', $status) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-right">
                                <a
                                    href="{{ route('kelola.retur.show', $item->id_retur) }}"
                                    class="font-semibold text-[#3E5D3C] hover:underline"
                                >
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="mt-6">
            {{ $retur->links() }}
        </div>

    @endif

</div>
@endsection
