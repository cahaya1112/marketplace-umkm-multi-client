
@extends('layouts.pelanggan')

@section('title', 'Pengajuan Retur Barang')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-8">

        <div class="mb-6">
            <a href="{{ route('pesanan.saya') }}"
               class="text-sm text-forest hover:underline">
                ← Kembali ke Pesanan Saya
            </a>

            <h1 class="text-2xl font-bold text-gray-800 mt-3">
                Pengajuan Retur Barang
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Lengkapi formulir berikut untuk mengajukan retur barang.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
            <h2 class="font-semibold text-gray-800 mb-3">
                Detail Barang
            </h2>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-gray-500">Nama Produk</span>
                    <span class="font-medium text-right">
                        {{ $detail->nama_produk_snapshot ?? 'Produk' }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Jumlah Dibeli</span>
                    <span class="font-medium">
                        {{ $detail->jumlah }} barang
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Jumlah Bisa Diretur</span>
                    <span class="font-semibold text-forest">
                        {{ $sisaJumlah }} barang
                    </span>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-5">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('retur.store', $detail->id_detail_pesanan) }}"
            method="POST"
            enctype="multipart/form-data"
            class="bg-white border border-gray-200 rounded-xl p-5 space-y-5"
        >
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jumlah Barang yang Diretur
                </label>

                <input
                    type="number"
                    name="jumlah"
                    min="1"
                    max="{{ $sisaJumlah }}"
                    value="{{ old('jumlah', 1) }}"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-forest"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Maksimal {{ $sisaJumlah }} barang.
                </p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Retur
                </label>

                <select
                    name="jenis_retur"
                    required
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                >
                    <option value="">Pilih jenis retur</option>

                    <option value="PENGEMBALIAN_DANA"
                        @selected(old('jenis_retur') === 'PENGEMBALIAN_DANA')>
                        Pengembalian Dana
                    </option>

                    <option value="PENUKARAN_BARANG"
                        @selected(old('jenis_retur') === 'PENUKARAN_BARANG')>
                        Penukaran Barang
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Alasan Retur
                </label>

                <textarea
                    name="alasan"
                    rows="4"
                    required
                    minlength="5"
                    placeholder="Jelaskan alasan pengajuan retur..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2"
                >{{ old('alasan') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Bukti Foto (Opsional)
                </label>

                <input
                    type="file"
                    name="bukti_gambar"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"
                >

                <p class="text-xs text-gray-500 mt-1">
                    Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                </p>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <a
                    href="{{ route('pesanan.saya') }}"
                    class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-forest text-white hover:bg-forestdark"
                >
                    Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>
@endsection
