@extends('layouts.dasbor')

@section('title', 'Profil Saya')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    {{-- JUDUL HALAMAN --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Profil Saya
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Kelola informasi akun Super Admin
        </p>
    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if (session('sukses'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('sukses') }}
        </div>
    @endif

    @if (session('sukses_password'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('sukses_password') }}
        </div>
    @endif

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="mb-1 font-semibold">
                Periksa kembali data yang dimasukkan:
            </p>

            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI PERAN --}}
    <div class="flex items-center gap-3 rounded-xl border border-[#E0D6BC] bg-white p-4 shadow-sm">

        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#E8EDE6] text-[#3E5D3C]">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-6 w-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.7"
                      d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div>
            <p class="text-xs text-gray-500">Peran</p>
            <p class="font-semibold text-gray-800">
                Super Admin
            </p>
        </div>

    </div>

    {{-- FORM INFORMASI AKUN --}}
    <div class="rounded-xl border border-[#E0D6BC] bg-white p-5 shadow-sm">

        <h2 class="mb-5 flex items-center gap-2 font-semibold text-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 text-gray-600"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.7"
                      d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 5l2 2 4-4"/>
            </svg>

            Informasi Akun
        </h2>

        <form method="POST" action="{{ route('admin.profil.update') }}"
              class="space-y-4">

            @csrf
            @method('PUT')

            {{-- NAMA --}}
            <div>
                <label for="nama"
                       class="mb-1 block text-sm font-medium text-gray-700">
                    Nama
                </label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $user->nama) }}"
                    required
                    maxlength="100"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#3E5D3C] focus:outline-none focus:ring-1 focus:ring-[#3E5D3C]"
                >
            </div>

            {{-- EMAIL --}}
            <div>
                <label for="email"
                       class="mb-1 block text-sm font-medium text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    value="{{ $user->email }}"
                    readonly
                    class="w-full cursor-not-allowed rounded-lg border border-[#E0D6BC] bg-[#E8E0C7] px-3 py-2 text-sm text-gray-600"
                >

                <p class="mt-1 text-xs text-gray-400">
                    Email akun tidak dapat diubah melalui halaman ini.
                </p>
            </div>

            {{-- NOMOR TELEPON --}}
            <div>
                <label for="nomor_telepon"
                       class="mb-1 block text-sm font-medium text-gray-700">
                    Nomor Telepon
                </label>

                <input
                    type="text"
                    id="nomor_telepon"
                    name="nomor_telepon"
                    value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                    maxlength="20"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#3E5D3C] focus:outline-none focus:ring-1 focus:ring-[#3E5D3C]"
                >
            </div>

            <button type="submit"
                    class="rounded-lg bg-[#3E5D3C] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#314A30]">
                Simpan Perubahan
            </button>

        </form>
    </div>

    {{-- FORM GANTI KATA SANDI --}}
    <div class="rounded-xl border border-[#E0D6BC] bg-white p-5 shadow-sm">

        <h2 class="mb-5 flex items-center gap-2 font-semibold text-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5 text-gray-600"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.7"
                      d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm10-9V7a4 4 0 00-8 0v3h8z"/>
            </svg>

            Ganti Kata Sandi
        </h2>

        <form method="POST"
              action="{{ route('admin.profil.password') }}"
              class="space-y-4">

            @csrf
            @method('PUT')

            {{-- KATA SANDI LAMA --}}
            <div>
                <label for="kata_sandi_lama"
                       class="mb-1 block text-sm font-medium text-gray-700">
                    Kata Sandi Lama
                </label>

                <input
                    type="password"
                    id="kata_sandi_lama"
                    name="kata_sandi_lama"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#3E5D3C] focus:outline-none focus:ring-1 focus:ring-[#3E5D3C]"
                >
            </div>

            {{-- KATA SANDI BARU --}}
            <div>
                <label for="kata_sandi_baru"
                       class="mb-1 block text-sm font-medium text-gray-700">
                    Kata Sandi Baru
                </label>

                <input
                    type="password"
                    id="kata_sandi_baru"
                    name="kata_sandi_baru"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#3E5D3C] focus:outline-none focus:ring-1 focus:ring-[#3E5D3C]"
                >

                <p class="mt-1 text-xs text-gray-400">
                    Minimal 8 karakter.
                </p>
            </div>

            {{-- KONFIRMASI --}}
            <div>
                <label for="kata_sandi_baru_confirmation"
                       class="mb-1 block text-sm font-medium text-gray-700">
                    Konfirmasi Kata Sandi Baru
                </label>

                <input
                    type="password"
                    id="kata_sandi_baru_confirmation"
                    name="kata_sandi_baru_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#3E5D3C] focus:outline-none focus:ring-1 focus:ring-[#3E5D3C]"
                >
            </div>

            <button type="submit"
                    class="rounded-lg bg-[#3E5D3C] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#314A30]">
                Ubah Kata Sandi
            </button>

        </form>
    </div>

</div>

@endsection
