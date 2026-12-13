@php
    $fotoNav = $pengguna->foto_profil ? asset('storage/' . $pengguna->foto_profil) : null;
    $inisialNav = mb_strtoupper(mb_substr($pengguna->nama, 0, 1));
@endphp

<nav class="rounded-2xl bg-white p-3 shadow-sm md:w-64 md:shrink-0">
    <div class="mb-3 flex items-center gap-3 border-b border-[#E3D9BF] px-2 pb-3">
        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full bg-[#E3D9BF]">
            @if ($fotoNav)
                <img src="{{ $fotoNav }}" alt="Foto profil" class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center font-bold text-[#3E5D3C]">{{ $inisialNav }}</div>
            @endif
        </div>
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold">{{ $pengguna->nama }}</p>
            <p class="truncate text-xs text-slate-500">{{ $pengguna->isPembeli() ? 'Profil Saya' : 'Pengaturan akun' }}</p>
        </div>
    </div>

    @if ($pengguna->isPembeli())
        <a href="{{ route('pengaturan.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-[#E3D9BF]/60">← Kembali ke Pengaturan</a>
    @else
        <a href="{{ route('profil.edit') }}" class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('profil.edit', 'profil.update', 'profil.foto.*') ? 'bg-[#3E5D3C] text-white' : 'hover:bg-[#E3D9BF]/60' }}">Profil Saya</a>
        <a href="{{ route('profil.keamanan') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('profil.keamanan', 'profil.password') ? 'bg-[#3E5D3C] text-white' : 'hover:bg-[#E3D9BF]/60' }}">Keamanan</a>
    @endif
</nav>
