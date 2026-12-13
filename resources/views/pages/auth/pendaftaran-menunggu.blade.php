@extends('layouts.masuk')

@section('title', 'Menunggu Verifikasi | GintanganCraft')
@section('caption_title', 'Bergabung Bersama Pengrajin Lokal')
@section('caption_text', 'Terima kasih telah mendaftarkan UMKM Anda di GintanganCraft.')

@section('form')

<div class="py-5">

    <div class="mb-6 flex justify-center">
        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-amber-100">
            <x-gi name="clock" class="h-10 w-10 text-amber-600" />
        </div>
    </div>

    <div class="text-center">

        <div class="mb-3 inline-flex rounded-full bg-amber-100 px-4 py-1.5 text-xs font-semibold text-amber-800">
            MENUNGGU VERIFIKASI
        </div>

        <h1 class="font-serif text-2xl font-semibold text-ink">
            Pendaftaran Berhasil!
        </h1>

        <p class="mt-4 text-sm leading-relaxed text-slate2">
            Terima kasih telah mendaftarkan UMKM Anda sebagai mitra penjual
            GintanganCraft.
        </p>

        <p class="mt-3 text-sm leading-relaxed text-slate2">
            Data pendaftaran dan informasi toko Anda telah kami terima.
            Saat ini pengajuan sedang menunggu pemeriksaan oleh Super Admin.
        </p>

    </div>

    <div class="mt-7 rounded-xl border border-amber-200 bg-amber-50 p-4">

        <h2 class="text-sm font-semibold text-amber-900">
            Apa yang harus dilakukan selanjutnya?
        </h2>

        <ul class="mt-3 space-y-3 text-sm leading-relaxed text-amber-900">

            <li class="flex gap-2">
                <span class="font-bold">1.</span>
                <span>Tunggu proses pemeriksaan data UMKM oleh Super Admin.</span>
            </li>

            <li class="flex gap-2">
                <span class="font-bold">2.</span>
                <span>Pastikan nomor telepon yang didaftarkan tetap aktif.</span>
            </li>

            <li class="flex gap-2">
                <span class="font-bold">3.</span>
                <span>Super Admin akan menghubungi Anda melalui nomor WhatsApp yang didaftarkan mengenai hasil verifikasi.</span>
            </li>

        </ul>

    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-4 text-center">

        <p class="text-sm font-semibold">
            Mohon tunggu persetujuan Super Admin.
        </p>

        <p class="mt-2 text-xs leading-relaxed text-slate2">
            Anda belum dapat menggunakan dashboard penjual sebelum pendaftaran disetujui.
        </p>

    </div>

    <div class="mt-7">
        <a
            href="{{ route('login') }}"
            class="flex h-11 w-full items-center justify-center rounded-xl bg-forest text-sm font-medium text-white transition hover:bg-forestdark"
        >
            Kembali ke Halaman Login
        </a>
    </div>

</div>

@endsection
