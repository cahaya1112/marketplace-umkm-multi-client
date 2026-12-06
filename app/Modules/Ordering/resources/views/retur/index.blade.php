
@extends('layouts.pelanggan')

@section('title', 'Retur Saya')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Retur Saya
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Pantau status pengajuan dan proses pengembalian barang.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($retur->isEmpty())
        <div class="rounded-xl border border-gray-200 bg-white p-10 text-center">
            <p class="font-semibold text-gray-700">
                Belum ada pengajuan retur.
            </p>
            <p class="mt-1 text-sm text-gray-500">
                Pengajuan retur yang kamu buat akan muncul di halaman ini.
            </p>
        </div>
    @else

        @php
            $warnaStatus = [
                'MENUNGGU_PERSETUJUAN' => 'bg-amber-100 text-amber-800',
                'DISETUJUI' => 'bg-blue-100 text-blue-800',
                'DITOLAK' => 'bg-red-100 text-red-700',
                'DIPROSES' => 'bg-violet-100 text-violet-800',
                'SELESAI' => 'bg-emerald-100 text-emerald-800',
            ];
        @endphp

        <div class="space-y-4">
            @foreach ($retur as $item)
                @php
                    $detail = $item->detailPesanan;
                    $status = $item->status_retur;
                    $kelasStatus = $warnaStatus[$status] ?? 'bg-gray-100 text-gray-700';
                @endphp

                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-xs text-gray-500">
                                Pengajuan Retur #{{ $item->id_retur }}
                            </p>

                            <h2 class="mt-1 font-semibold text-gray-800">
                                {{ $detail?->nama_produk_snapshot ?? $detail?->produk?->nama_produk ?? 'Produk' }}
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $item->jumlah }} barang
                                ·
                                {{ str_replace('_', ' ', $item->jenis_retur) }}
                            </p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $kelasStatus }}">
                            {{ str_replace('_', ' ', $status) }}
                        </span>
                    </div>

                    <div class="mt-4 border-t border-gray-100 pt-3">
                        <p class="text-sm text-gray-500">
                            Alasan: {{ $item->alasan }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Diajukan:
                            {{ $item->waktu_diajukan?->format('d/m/Y H:i') ?? '-' }}
                        </p>

                        
@if ($status === 'DISETUJUI')

    <div class="mt-4 rounded-lg bg-blue-50 p-4 text-sm text-blue-800">
        <p class="font-semibold">
            Pengajuan retur disetujui.
        </p>
        <p class="mt-1">
            Silakan kirim barang ke alamat UMKM berikut.
        </p>
    </div>

    @php
        $umkm = $detail?->subPesanan?->umkm;
    @endphp

    <div class="mt-4 rounded-lg border border-gray-200 p-4">
        <p class="font-semibold text-gray-800">
            {{ $umkm?->nama ?? 'UMKM' }}
        </p>

        <p class="mt-1 text-sm text-gray-600">
            {{ $umkm?->alamat ?? 'Alamat UMKM belum tersedia.' }}
        </p>

        <p class="mt-1 text-sm text-gray-600">
            Kontak: {{ $umkm?->kontak ?? 'Belum tersedia' }}
        </p>
    </div>

    @if ($item->nomor_resi_retur)

        <div class="mt-4 rounded-lg bg-green-50 p-4 text-sm text-green-800">
            <p class="font-semibold">Informasi pengiriman sudah dikirim.</p>
            <p class="mt-2">
                Kurir: {{ $item->kurir_retur }}
            </p>
            <p>
                Nomor resi: {{ $item->nomor_resi_retur }}
            </p>
        </div>

    @else

        <form
            action="{{ route('retur.kirim-barang', $item->id_retur) }}"
            method="POST"
            class="mt-4 space-y-3 rounded-lg border border-gray-200 p-4"
        >
            @csrf

            <h3 class="font-semibold text-gray-800">
                Informasi Pengiriman Barang
            </h3>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">
                    Nama Kurir
                </label>

                <input
                    type="text"
                    name="kurir_retur"
                    required
                    maxlength="255"
                    placeholder="Contoh: JNE, J&T, SiCepat"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700">
                    Nomor Resi
                </label>

                <input
                    type="text"
                    name="nomor_resi_retur"
                    required
                    maxlength="255"
                    placeholder="Masukkan nomor resi pengiriman"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                >
            </div>

            <button
                type="submit"
                class="rounded-lg bg-[#3E5D3C] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#304A2E]"
            >
                Kirim Informasi Pengiriman
            </button>
        </form>

    @endif

@endif

                    </div>

                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $retur->links() }}
        </div>
    @endif

</div>
@endsection
