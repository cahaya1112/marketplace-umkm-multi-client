
@extends('catalog::kelola.layout')

@section('title', 'Detail Pengajuan Retur')

@section('content')
@php
    $detail = $retur->detailPesanan;
    $subPesanan = $detail?->subPesanan;
    $pesanan = $subPesanan?->pesanan;

    $warnaStatus = [
        'MENUNGGU_PERSETUJUAN' => 'bg-amber-100 text-amber-800',
        'DISETUJUI' => 'bg-blue-100 text-blue-800',
        'DITOLAK' => 'bg-red-100 text-red-700',
        'DIPROSES' => 'bg-violet-100 text-violet-800',
        'SELESAI' => 'bg-emerald-100 text-emerald-800',
    ];

    $kelasStatus = $warnaStatus[$retur->status_retur]
        ?? 'bg-slate-100 text-slate-700';
@endphp

<div class="w-full">

    {{-- HEADER --}}
    <div class="mb-6">
        <a href="{{ route('kelola.retur.index') }}"
           class="text-sm font-semibold text-[#3E5D3C] hover:underline">
            ← Kembali ke Daftar Retur
        </a>

        <h1 class="mt-3 text-3xl font-bold text-slate-800">
            Detail Pengajuan Retur #{{ $retur->id_retur }}
        </h1>

        <p class="mt-1 text-sm text-slate-600">
            Periksa informasi pengajuan retur sebelum mengambil keputusan.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- INFORMASI PENGAJUAN --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-slate-800">
                Informasi Pengajuan
            </h2>

            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-slate-500">ID Retur</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        #{{ $retur->id_retur }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Jenis Retur</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ str_replace('_', ' ', $retur->jenis_retur) }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Jumlah Barang</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $retur->jumlah }} barang
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Alasan Retur</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $retur->alasan }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Tanggal Pengajuan</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $retur->waktu_diajukan?->format('d/m/Y H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Status Pengajuan</p>
                    <span class="mt-1 inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $kelasStatus }}">
                        {{ str_replace('_', ' ', $retur->status_retur) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- INFORMASI PRODUK DAN PEMBELI --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-slate-800">
                Informasi Produk dan Pembeli
            </h2>

            <div class="space-y-4 text-sm">
                <div>
                    <p class="text-slate-500">Nama Produk</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $detail?->nama_produk_snapshot ?? $detail?->produk?->nama_produk ?? 'Produk' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">ID Pesanan</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pesanan?->id_pesanan ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Nama Pembeli</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pesanan?->nama_penerima_snapshot ?? 'Pembeli' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Bukti Foto Retur</p>

                    @if ($retur->bukti_gambar)
                        <a href="{{ asset('storage/' . $retur->bukti_gambar) }}"
                           target="_blank">
                            <img
                                src="{{ asset('storage/' . $retur->bukti_gambar) }}"
                                alt="Bukti retur"
                                class="mt-2 h-48 w-full rounded-xl border border-slate-200 object-cover"
                            >
                        </a>
                    @else
                        <p class="mt-1 text-slate-500">
                            Tidak ada bukti foto.
                        </p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- ALAMAT TUJUAN PENGEMBALIAN BARANG --}}
    <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold text-slate-800">
            Alamat Tujuan Pengembalian Barang
        </h2>

        <div class="rounded-xl bg-[#F5F3EB] p-4">
            <p class="font-semibold text-slate-800">
                {{ $umkm->nama }}
            </p>

            <p class="mt-2 text-sm leading-relaxed text-slate-700">
                {{ $umkm->alamat ?: 'Alamat UMKM belum diisi. Silakan lengkapi profil UMKM.' }}
            </p>

            <p class="mt-2 text-sm text-slate-600">
                Kontak: {{ $umkm->kontak ?? 'Belum tersedia' }}
            </p>
        </div>

        <p class="mt-3 text-xs text-slate-500">
            Alamat ini merupakan alamat UMKM yang tersimpan pada profil UMKM
            dan menjadi tujuan pengiriman barang retur dari pembeli.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
            <div>
                <p class="text-slate-500">Kurir Pengembalian Barang</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $retur->kurir_retur ?? 'Belum ditentukan' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500">Nomor Resi Retur</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $retur->nomor_resi_retur ?? 'Belum tersedia' }}
                </p>
            </div>
        </div>
    </div>

    {{-- INFORMASI SESUAI JENIS RETUR --}}
    @if ($retur->jenis_retur === 'PENGEMBALIAN_DANA')

        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-800">
                Informasi Pengembalian Dana
            </h2>

            <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-800">
                Pengembalian dana akan diproses setelah pengajuan retur
                disetujui dan barang retur diterima serta diperiksa oleh UMKM.
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
                <div>
                    <p class="text-slate-500">Metode Pembayaran Awal</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pesanan?->pembayaran?->metode_pembayaran ?? 'Belum tersedia' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Status Pengembalian Dana</p>
                    <p class="mt-1 font-medium text-slate-800">
                        Belum diproses
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Jumlah Pengembalian</p>
                    <p class="mt-1 font-medium text-slate-800">
                        Akan dihitung setelah pengajuan disetujui
                    </p>
                </div>
            </div>

            @if ($retur->catatan_umkm)
                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p class="text-sm text-slate-500">Catatan UMKM</p>
                    <p class="mt-1 text-sm text-slate-700">
                        {{ $retur->catatan_umkm }}
                    </p>
                </div>
            @endif
        </div>

    @elseif ($retur->jenis_retur === 'PENUKARAN_BARANG')

        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-800">
                Informasi Barang Pengganti
            </h2>

            <div class="rounded-xl bg-blue-50 p-4 text-sm text-blue-800">
                Barang pengganti akan dikirimkan oleh UMKM setelah barang
                retur diterima dan diperiksa.
            </div>

            <div class="mt-5 grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
                <div>
                    <p class="text-slate-500">Kurir Barang Pengganti</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $retur->kurir_barang_pengganti ?? 'Belum ditentukan' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Nomor Resi Barang Pengganti</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $retur->nomor_resi_barang_pengganti ?? 'Belum tersedia' }}
                    </p>
                </div>
            </div>

            @if ($retur->catatan_umkm)
                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p class="text-sm text-slate-500">Catatan UMKM</p>
                    <p class="mt-1 text-sm text-slate-700">
                        {{ $retur->catatan_umkm }}
                    </p>
                </div>
            @endif
        </div>

    @endif


    {{-- KEPUTUSAN PENGAJUAN RETUR --}}
    @if ($retur->status_retur === 'MENUNGGU_PERSETUJUAN')

        <div class="mt-6 rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-2 text-lg font-bold text-slate-800">
                Keputusan Pengajuan Retur
            </h2>

            <p class="mb-5 text-sm text-slate-600">
                Periksa bukti dan informasi retur sebelum menentukan keputusan.
            </p>

            <div class="flex flex-wrap gap-3">

                {{-- FORM SETUJUI --}}
                <form
                    action="{{ route('kelola.retur.keputusan', [
                        'id' => $retur->id_retur,
                        'aksi' => 'setujui'
                    ]) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan retur ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white hover:bg-green-700"
                    >
                        Setujui Retur
                    </button>
                </form>

            </div>

            {{-- FORM TOLAK --}}
            <div class="mt-6 border-t border-slate-100 pt-5">
                <h3 class="mb-3 font-semibold text-slate-800">
                    Tolak Pengajuan Retur
                </h3>

                <form
                    action="{{ route('kelola.retur.keputusan', [
                        'id' => $retur->id_retur,
                        'aksi' => 'tolak'
                    ]) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan retur ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <label
                        for="catatan_umkm"
                        class="mb-2 block text-sm font-medium text-slate-700"
                    >
                        Alasan Penolakan
                    </label>

                    <textarea
                        id="catatan_umkm"
                        name="catatan_umkm"
                        rows="3"
                        required
                        minlength="5"
                        maxlength="1000"
                        placeholder="Tuliskan alasan penolakan retur..."
                        class="w-full rounded-xl border border-slate-300 p-3 text-sm focus:border-[#3E5D3C] focus:outline-none"
                    >{{ old('catatan_umkm') }}</textarea>

                    @error('catatan_umkm')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <button
                        type="submit"
                        class="mt-3 rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Tolak Retur
                    </button>
                </form>
            </div>
        </div>

    @else

        <div class="mt-6 rounded-2xl bg-slate-100 p-5 text-sm text-slate-600">
            Pengajuan retur ini sudah diproses.
            Keputusan tidak dapat diubah kembali.
        </div>

    @endif

</div>
@endsection
