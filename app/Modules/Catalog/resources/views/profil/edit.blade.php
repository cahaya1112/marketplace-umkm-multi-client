@php
    $induk = $pengguna->isPembeli()
        ? 'layouts.pelanggan'
        : ($pengguna->isAdminUmkm() ? 'catalog::kelola.layout' : 'catalog::profil.layout-admin');
    $labelPeran = $pengguna->isPembeli()
        ? 'Pembeli'
        : ($pengguna->isAdminUmkm() ? 'Admin UMKM' : 'Super Admin');
    $input = 'w-full rounded-xl border border-[#D2A874]/60 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#3E5D3C]';
@endphp
@extends($induk)

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-3xl {{ $pengguna->isPembeli() ? 'mx-auto' : '' }}">
    <h1 class="text-3xl font-bold">Profil Saya</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Kelola informasi akun dan password kamu.</p>

    @if (session('sukses'))
        <div class="mb-4 rounded-xl bg-emerald-100 px-4 py-3 text-sm text-emerald-800">{{ session('sukses') }}</div>
    @endif

    {{-- Informasi akun --}}
    <form method="POST" action="{{ route('profil.update') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <h2 class="text-lg font-semibold">Informasi akun</h2>

        <div class="flex flex-wrap items-center gap-2 text-sm">
            <span>Peran:</span>
            <span class="rounded-full bg-[#E3D9BF] px-3 py-1 font-medium">{{ $labelPeran }}</span>
            @if ($pengguna->isAdminUmkm() && $pengguna->umkm)
                <span class="text-slate-500">UMKM: {{ $pengguna->umkm->nama }}</span>
            @endif
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" class="{{ $input }}">
            @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="{{ $input }}">
                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Nomor telepon</label>
                <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $pengguna->nomor_telepon) }}" class="{{ $input }}">
                @error('nomor_telepon') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <button type="submit" class="rounded-xl bg-[#3E5D3C] px-6 py-2 text-sm font-semibold text-white">Simpan Perubahan</button>
    </form>

    {{-- Ganti password --}}
    <form method="POST" action="{{ route('profil.password') }}" class="mt-6 space-y-5 rounded-2xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        <h2 class="text-lg font-semibold">Ganti password</h2>

        <div>
            <label class="mb-1 block text-sm font-medium">Password lama</label>
            <input type="password" name="password_lama" autocomplete="current-password" class="{{ $input }}">
            @error('password_lama', 'password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium">Password baru (minimal 8 karakter)</label>
                <input type="password" name="password" autocomplete="new-password" class="{{ $input }}">
                @error('password', 'password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Ulangi password baru</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" class="{{ $input }}">
            </div>
        </div>

        <button type="submit" class="rounded-xl bg-[#3E5D3C] px-6 py-2 text-sm font-semibold text-white">Ganti Password</button>
    </form>
</div>
@endsection