@extends('layouts.pelanggan')

@section('title', 'Pengaturan | Marketplace UMKM')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="mb-7">
        <p class="text-sm font-medium text-forest">Akun Pembeli</p>
        <h1 class="mt-1 text-3xl font-bold text-ink">Pengaturan</h1>
        <p class="mt-2 text-sm text-gray-600">Pilih bagian akun yang ingin kamu kelola.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <a href="{{ route('alamat.index') }}" class="group flex items-start gap-4 rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-forest hover:shadow-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F3E4C3] text-2xl">📍</span>
            <span><span class="block font-semibold text-ink group-hover:text-forest">Alamat</span><span class="mt-1 block text-sm text-gray-500">Tambah, ubah, dan kelola alamat pengiriman.</span></span>
        </a>

        <a href="{{ route('profil.keamanan') }}" class="group flex items-start gap-4 rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-forest hover:shadow-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F3E4C3] text-2xl">🔒</span>
            <span><span class="block font-semibold text-ink group-hover:text-forest">Keamanan</span><span class="mt-1 block text-sm text-gray-500">Ganti kata sandi dan jaga keamanan akun.</span></span>
        </a>

        <a href="{{ route('profil.edit') }}" class="group flex items-start gap-4 rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-forest hover:shadow-md">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F3E4C3] text-2xl">👤</span>
            <span><span class="block font-semibold text-ink group-hover:text-forest">Profil</span><span class="mt-1 block text-sm text-gray-500">Ubah nama, email, nomor telepon, dan foto profil.</span></span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
            @csrf
            <button type="submit" class="flex w-full items-start gap-4 text-left">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-50 text-2xl">↪</span>
                <span><span class="block font-semibold text-red-600">Keluar</span><span class="mt-1 block text-sm text-gray-500">Keluar dari akun marketplace ini.</span></span>
            </button>
        </form>
    </div>

    <a href="{{ route('pembeli.home') }}" class="mt-6 inline-flex text-sm font-medium text-forest hover:underline">← Kembali ke beranda</a>
</div>
@endsection
