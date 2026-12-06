@php
    $fotoNav = $pengguna->foto_profil ? asset('storage/' . $pengguna->foto_profil) : null;
    $inisialNav = mb_strtoupper(mb_substr($pengguna->nama, 0, 1));

    $itemNav = [
        ['Profil Saya', route('profil.edit'), request()->routeIs('profil.edit', 'profil.update', 'profil.foto.*')],
        ['Keamanan', route('profil.keamanan'), request()->routeIs('profil.keamanan', 'profil.password')],
    ];

    // Alamat Saya hanya untuk pembeli, dan baru muncul kalau halamannya sudah dibuat.
    if ($pengguna->isPembeli() && Route::has('profil.alamat')) {
        $itemNav[] = ['Alamat Saya', route('profil.alamat'), request()->routeIs('profil.alamat*')];
    }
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
            <p class="truncate text-xs text-slate-500">Pengaturan akun</p>
        </div>
    </div>

    @foreach ($itemNav as [$label, $url, $aktif])
        <a href="{{ $url }}"
           class="mb-1 block rounded-lg px-3 py-2 text-sm font-medium {{ $aktif ? 'bg-[#3E5D3C] text-white' : 'hover:bg-[#E3D9BF]/60' }}">{{ $label }}</a>
    @endforeach

    @if ($pengguna->isPembeli())
        <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-[#E3D9BF] pt-3">
            @csrf
            <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-500 hover:bg-red-50">Keluar</button>
        </form>
    @endif
</nav>