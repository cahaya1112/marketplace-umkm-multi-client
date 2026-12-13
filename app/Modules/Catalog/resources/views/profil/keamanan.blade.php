@php
    $induk = $pengguna->isPembeli()
        ? 'layouts.pelanggan'
        : ($pengguna->isAdminUmkm() ? 'catalog::kelola.layout' : 'catalog::profil.layout-admin');
    $input = 'w-full rounded-xl border border-[#D2A874]/60 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#3E5D3C]';
@endphp
@extends($induk)

@section('title', 'Keamanan')

@section('content')
<div class="max-w-5xl {{ $pengguna->isPembeli() ? 'mx-auto' : '' }}">
    <h1 class="text-3xl font-bold">Keamanan Akun</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Kelola kata sandi dan keamanan akun kamu.</p>

    @if (session('sukses'))
        <div class="mb-4 rounded-xl bg-emerald-100 px-4 py-3 text-sm text-emerald-800">{{ session('sukses') }}</div>
    @endif

    <div class="flex flex-col gap-6 md:flex-row">
        @include('catalog::profil.partials.nav')

        <div class="min-w-0 flex-1">
            <form method="POST" action="{{ route('profil.password') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                <h2 class="text-lg font-semibold">Kata sandi</h2>
                <p class="text-sm text-slate-500">Gunakan minimal 8 karakter. Kamu perlu memasukkan password lama untuk mengganti.</p>

                <div>
                    <label class="mb-1 block text-sm font-medium">Password lama</label>
                    <input type="password" name="password_lama" autocomplete="current-password" class="{{ $input }} sandi">
                    @error('password_lama', 'password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">Password baru</label>
                        <input type="password" name="password" autocomplete="new-password" class="{{ $input }} sandi">
                        @error('password', 'password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">Ulangi password baru</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password" class="{{ $input }} sandi">
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" id="tampilkan-sandi"> Tampilkan password
                </label>

                <button type="submit" class="rounded-xl bg-[#3E5D3C] px-6 py-2 text-sm font-semibold text-white">Ganti Password</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('tampilkan-sandi').addEventListener('change', function (e) {
        document.querySelectorAll('.sandi').forEach(function (el) {
            el.type = e.target.checked ? 'text' : 'password';
        });
    });
</script>
@endsection