@extends('layouts.masuk')

@section('title', 'Registrasi | GintanganCraft')
@section('caption_title', 'Bergabung Bersama Pengrajin Lokal')
@section('caption_text', 'Buat akun pembeli atau daftarkan UMKM Anda untuk bergabung bersama GintanganCraft.')

@section('form')

<div>
    <h1 class="font-serif text-2xl font-semibold">Buat Akun Baru</h1>
    <p class="mt-1 text-sm text-slate2">
        Pilih jenis akun yang ingin Anda daftarkan.
    </p>
</div>

@if ($errors->any())
    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
        <p class="font-semibold">Pendaftaran belum berhasil.</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    id="formRegistrasi"
    method="POST"
    action="{{ route('register.store') }}"
    enctype="multipart/form-data"
    class="mt-6 space-y-4"
>
    @csrf

    {{-- PILIH JENIS PENDAFTARAN --}}
    <div>
        <label class="mb-2 block text-sm font-medium">
            Jenis Pendaftaran
        </label>

        <div class="grid grid-cols-2 gap-3">

            {{-- PEMBELI --}}
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="jenis_pendaftaran"
                    value="PEMBELI"
                    class="peer sr-only"
                    @checked(old('jenis_pendaftaran', 'PEMBELI') === 'PEMBELI')
                    onchange="ubahJenisPendaftaran()"
                >

                <div class="rounded-xl border border-gray-200 p-3 text-center transition peer-checked:border-forest peer-checked:bg-green-50">
                    <span class="block text-sm font-semibold">
                        Pembeli
                    </span>

                    <span class="mt-1 block text-xs text-slate2">
                        Belanja produk UMKM
                    </span>
                </div>
            </label>

            {{-- MITRA UMKM --}}
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="jenis_pendaftaran"
                    value="MITRA_UMKM"
                    class="peer sr-only"
                    @checked(old('jenis_pendaftaran') === 'MITRA_UMKM')
                    onchange="ubahJenisPendaftaran()"
                >

                <div class="rounded-xl border border-gray-200 p-3 text-center transition peer-checked:border-forest peer-checked:bg-green-50">
                    <span class="block text-sm font-semibold">
                        Mitra UMKM
                    </span>

                    <span class="mt-1 block text-xs text-slate2">
                        Daftarkan toko Anda
                    </span>
                </div>
            </label>

        </div>
    </div>

    {{-- FORM PEMBELI --}}
    <div id="bagianPembeli">

        <h2 class="mb-4 text-sm font-semibold text-forest">
            Informasi Akun Pembeli
        </h2>

        <div class="space-y-4">

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Masukkan nama lengkap"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Masukkan email"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nomor Telepon (Opsional)
                </label>

                <input
                    type="tel"
                    name="nomor_telepon"
                    value="{{ old('nomor_telepon') }}"
                    autocomplete="tel"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Contoh: 081234567890"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Kata Sandi
                </label>

                <input
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Minimal 8 karakter"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Konfirmasi Kata Sandi
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Ulangi kata sandi"
                >
            </div>

        </div>
    </div>

    {{-- FORM MITRA UMKM --}}
    <div id="bagianMitra" class="hidden">

        <h2 class="mb-4 text-sm font-semibold text-forest">
            A. Data Admin
        </h2>

        <div class="space-y-4">

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nama Admin
                </label>

                <input
                    type="text"
                    name="nama_admin"
                    value="{{ old('nama_admin') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Nama pemilik atau admin UMKM"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Email
                </label>

                <input
                    type="email"
                    name="email_mitra"
                    value="{{ old('email_mitra') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Email aktif"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nomor Telepon
                </label>

                <input
                    type="tel"
                    name="telepon_mitra"
                    value="{{ old('telepon_mitra') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Contoh: 081234567890"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Kata Sandi
                </label>

                <input
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Minimal 8 karakter"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Konfirmasi Kata Sandi
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Ulangi kata sandi"
                >
            </div>

        </div>

        <h2 class="mb-4 mt-7 text-sm font-semibold text-forest">
            B. Data UMKM
        </h2>

        <div class="space-y-4">

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Nama UMKM
                </label>

                <input
                    type="text"
                    name="nama_umkm"
                    value="{{ old('nama_umkm') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Nama toko atau usaha"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Deskripsi UMKM
                </label>

                <textarea
                    name="deskripsi"
                    rows="3"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Jelaskan usaha dan produk yang dijual"
                >{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Alamat UMKM
                </label>

                <textarea
                    name="alamat"
                    rows="3"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Alamat lengkap tempat usaha"
                >{{ old('alamat') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Kontak UMKM
                </label>

                <input
                    type="tel"
                    name="kontak"
                    value="{{ old('kontak') }}"
                    class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-forest focus:outline-none"
                    placeholder="Nomor WhatsApp toko"
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">
                    Logo UMKM
                </label>

                <input
                    type="file"
                    name="gambar_logo"
                    accept="image/jpeg,image/png,image/webp"
                    class="w-full rounded-xl border border-gray-300 bg-white px-3 py-3 text-sm"
                >

                <p class="mt-1 text-xs text-slate2">
                    Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                </p>
            </div>

        </div>

        <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-relaxed text-amber-800">
            Setelah formulir dikirim, pendaftaran UMKM akan diperiksa oleh Super Admin.
            Anda harus menunggu sampai pengajuan disetujui sebelum dapat menggunakan
            dashboard penjual.
        </div>

    </div>

    {{-- TOMBOL SUBMIT --}}
    <button
        type="submit"
        class="mt-3 flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-forest text-sm font-medium text-white transition hover:bg-forestdark"
        data-test="register-user-button"
    >
        Kirim Pendaftaran
        <x-gi name="arrow" class="h-4 w-4" />
    </button>

</form>

<p class="mt-6 text-center text-sm text-slate2">
    Sudah punya akun?

    <a
        href="{{ route('login') }}"
        class="font-semibold text-forest hover:underline"
    >
        Login
    </a>
</p>

<script>
function ubahJenisPendaftaran() {

    const pilihan = document.querySelector(
        'input[name="jenis_pendaftaran"]:checked'
    );

    if (!pilihan) {
        return;
    }

    const jenis = pilihan.value;

    const bagianPembeli = document.getElementById('bagianPembeli');
    const bagianMitra = document.getElementById('bagianMitra');

    const inputPembeli = bagianPembeli.querySelectorAll('input, textarea');
    const inputMitra = bagianMitra.querySelectorAll('input, textarea');

    if (jenis === 'MITRA_UMKM') {

        bagianPembeli.classList.add('hidden');
        bagianMitra.classList.remove('hidden');

        inputPembeli.forEach(input => {
            input.disabled = true;
        });

        inputMitra.forEach(input => {
            input.disabled = false;
        });

    } else {

        bagianPembeli.classList.remove('hidden');
        bagianMitra.classList.add('hidden');

        inputPembeli.forEach(input => {
            input.disabled = false;
        });

        inputMitra.forEach(input => {
            input.disabled = true;
        });

    }
}

document.addEventListener('DOMContentLoaded', function () {
    ubahJenisPendaftaran();
});
</script>

@endsection
