@extends('layouts.dasbor')

@section('title', 'Verifikasi UMKM')

@section('content')

<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Verifikasi Pendaftaran UMKM
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Periksa dan proses pengajuan mitra penjual GintanganCraft.
        </p>
    </div>

    @if (session('sukses'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ $jumlahMenunggu }}
            </p>
        </div>

        <div class="rounded-xl border border-green-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">UMKM Disetujui</p>
            <p class="mt-2 text-3xl font-bold text-green-600">
                {{ $jumlahAktif }}
            </p>
        </div>

        <div class="rounded-xl border border-red-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">UMKM Ditolak</p>
            <p class="mt-2 text-3xl font-bold text-red-600">
                {{ $jumlahDitolak }}
            </p>
        </div>

    </div>

    {{-- FILTER STATUS --}}
    <div class="flex flex-wrap gap-2">

        <a
            href="{{ route('admin.verifikasi.index', ['status' => 'MENUNGGU_VERIFIKASI']) }}"
            class="rounded-lg px-4 py-2 text-sm font-medium {{ $filter === 'MENUNGGU_VERIFIKASI' ? 'bg-forest text-white' : 'border bg-white text-gray-600' }}"
        >
            Menunggu
        </a>

        <a
            href="{{ route('admin.verifikasi.index', ['status' => 'AKTIF']) }}"
            class="rounded-lg px-4 py-2 text-sm font-medium {{ $filter === 'AKTIF' ? 'bg-forest text-white' : 'border bg-white text-gray-600' }}"
        >
            Disetujui
        </a>

        <a
            href="{{ route('admin.verifikasi.index', ['status' => 'DITOLAK']) }}"
            class="rounded-lg px-4 py-2 text-sm font-medium {{ $filter === 'DITOLAK' ? 'bg-forest text-white' : 'border bg-white text-gray-600' }}"
        >
            Ditolak
        </a>

        <a
            href="{{ route('admin.verifikasi.index', ['status' => 'SEMUA']) }}"
            class="rounded-lg px-4 py-2 text-sm font-medium {{ $filter === 'SEMUA' ? 'bg-forest text-white' : 'border bg-white text-gray-600' }}"
        >
            Semua
        </a>

    </div>

    {{-- DAFTAR PENGAJUAN --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-800">
                Daftar Pendaftaran UMKM
            </h2>
        </div>

        @forelse ($pengajuan as $umkm)

            <div class="border-b border-gray-100 p-5 last:border-b-0">

                <div class="flex flex-col gap-5 lg:flex-row">

                    {{-- LOGO --}}
                    <div class="shrink-0">

                        @if ($umkm->gambar_logo)
                            <img
                                src="{{ asset('storage/' . $umkm->gambar_logo) }}"
                                alt="Logo {{ $umkm->nama }}"
                                class="h-24 w-24 rounded-xl border border-gray-200 object-cover"
                            >
                        @else
                            <div class="flex h-24 w-24 items-center justify-center rounded-xl bg-gray-100 text-xs text-gray-400">
                                Tidak ada logo
                            </div>
                        @endif

                    </div>

                    {{-- INFORMASI --}}
                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-2">

                            <h3 class="text-lg font-semibold text-gray-800">
                                {{ $umkm->nama }}
                            </h3>

                            @if ($umkm->status === 'MENUNGGU_VERIFIKASI')
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                    Menunggu Verifikasi
                                </span>
                            @elseif ($umkm->status === 'AKTIF')
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                    Disetujui
                                </span>
                            @elseif ($umkm->status === 'DITOLAK')
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                    Ditolak
                                </span>
                            @else
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                    {{ $umkm->status }}
                                </span>
                            @endif

                        </div>

                        <div class="mt-3 grid grid-cols-1 gap-2 text-sm text-gray-600 md:grid-cols-2">

                            <p>
                                <strong>Admin:</strong>
                                {{ $umkm->pengguna?->nama ?? '-' }}
                            </p>

                            <p>
                                <strong>Email:</strong>
                                {{ $umkm->pengguna?->email ?? '-' }}
                            </p>

                            <p>
                                <strong>Telepon Admin:</strong>
                                {{ $umkm->pengguna?->nomor_telepon ?? '-' }}
                            </p>

                            <p>
                                <strong>Kontak Toko:</strong>
                                {{ $umkm->kontak ?? '-' }}
                            </p>

                            <p class="md:col-span-2">
                                <strong>Alamat:</strong>
                                {{ $umkm->alamat ?? '-' }}
                            </p>

                        </div>

                        <div class="mt-3">
                            <p class="text-sm font-semibold text-gray-700">
                                Deskripsi UMKM
                            </p>

                            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-gray-600">
                                {{ $umkm->deskripsi ?? '-' }}
                            </p>
                        </div>

                        @if ($umkm->catatan_verifikasi)
                            <div class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                                <strong>Alasan penolakan:</strong>
                                {{ $umkm->catatan_verifikasi }}
                            </div>
                        @endif

                        {{-- TOMBOL WHATSAPP --}}
                        @php
                            $nomorWa = preg_replace(
                                '/\D/',
                                '',
                                (string) ($umkm->pengguna?->nomor_telepon ?: $umkm->kontak)
                            );

                            if (str_starts_with($nomorWa, '0')) {
                                $nomorWa = '62' . substr($nomorWa, 1);
                            } elseif (str_starts_with($nomorWa, '8')) {
                                $nomorWa = '62' . $nomorWa;
                            }

                            $pesanWa = rawurlencode(
                                "Halo {$umkm->pengguna?->nama}, kami dari GintanganCraft ingin menghubungi Anda mengenai pendaftaran UMKM {$umkm->nama}."
                            );

                            $urlWa = $nomorWa
                                ? "https://wa.me/{$nomorWa}?text={$pesanWa}"
                                : null;
                        @endphp

                        <div class="mt-4 flex flex-wrap gap-2">

                            @if ($urlWa)
                                <a
                                    href="{{ $urlWa }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                                >
                                    Hubungi WhatsApp
                                </a>
                            @else
                                <span class="rounded-lg bg-gray-100 px-4 py-2 text-sm text-gray-500">
                                    Nomor WhatsApp tidak tersedia
                                </span>
                            @endif

                        </div>

                        {{-- AKSI VERIFIKASI --}}
                        @if ($umkm->status === 'MENUNGGU_VERIFIKASI')

                            <div class="mt-5 grid grid-cols-1 gap-3 border-t border-gray-100 pt-4 md:grid-cols-2">

                                {{-- SETUJUI --}}
                                <form
                                    method="POST"
                                    action="{{ route('admin.verifikasi.setujui', $umkm->id_umkm) }}"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menyetujui UMKM ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="w-full rounded-lg bg-green-600 px-4 py-3 text-sm font-semibold text-white hover:bg-green-700"
                                    >
                                        Setujui Pendaftaran
                                    </button>
                                </form>

                                {{-- TOLAK --}}
                                <form
                                    method="POST"
                                    action="{{ route('admin.verifikasi.tolak', $umkm->id_umkm) }}"
                                    class="space-y-2"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <textarea
                                        name="catatan_verifikasi"
                                        rows="2"
                                        required
                                        minlength="5"
                                        maxlength="2000"
                                        placeholder="Tuliskan alasan penolakan..."
                                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-400 focus:outline-none"
                                    ></textarea>

                                    <button
                                        type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin menolak pendaftaran UMKM ini?')"
                                        class="w-full rounded-lg bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700"
                                    >
                                        Tolak Pendaftaran
                                    </button>
                                </form>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="p-12 text-center">
                <div class="text-4xl"> <icon name="store" /> </div>

                <p class="mt-3 font-semibold text-gray-700">
                    Belum ada pengajuan UMKM.
                </p>

                <p class="mt-1 text-sm text-gray-500">
                    Pengajuan yang masuk akan ditampilkan di halaman ini.
                </p>
            </div>

        @endforelse

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $pengajuan->links() }}
        </div>

    </div>

</div>

@endsection
