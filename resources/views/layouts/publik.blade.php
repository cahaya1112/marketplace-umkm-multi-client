<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Marketplace UMKM')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    },
                    colors: {
                        forest: '#3E5D3C',
                        forestdark: '#2F4A2E',
                        cream: '#F9ECCD',
                        sand: '#E3D9BF',
                        tan: '#D2A874',
                        ink: '#232934'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-cream font-sans text-ink antialiased">

    {{-- HITUNG JUMLAH KERANJANG --}}
    @php
        $jumlahKeranjang = 0;

        if (auth()->check() && auth()->user()->peran === 'PEMBELI') {
            $jumlahKeranjang = \App\Modules\Ordering\Models\KeranjangItem::whereHas(
                'keranjang',
                fn ($query) => $query->where('id_pengguna', auth()->id())
            )->sum('jumlah');
        }
    @endphp

    {{-- HEADER --}}
    <header class="sticky top-0 z-50 bg-white shadow-sm">
        <div class="mx-auto flex h-16 max-w-full items-center gap-4 px-4 lg:px-6">

            {{-- LOGO --}}
            <a href="{{ route('pembeli.home') }}" class="flex shrink-0 items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-forest text-white">
                    <x-gi name="bag" class="h-4 w-4" />
                </span>

                <span class="whitespace-nowrap text-xs font-semibold">
                    Marketplace UMKM
                </span>
            </a>

            {{-- NAVBAR --}}
            <nav class="hidden min-w-0 flex-1 items-center justify-center gap-3 whitespace-nowrap text-[11px] lg:flex xl:gap-4">

                {{-- HOME --}}
                <a href="{{ route('pembeli.home') }}"
                   class="flex shrink-0 items-center gap-1 hover:text-forest">
                    <x-gi name="home" class="h-3.5 w-3.5" />
                    Home
                </a>

                {{-- KATALOG --}}
                <a href="{{ route('pembeli.home') }}#katalog"
                   class="flex shrink-0 items-center gap-1 hover:text-forest">
                    <x-gi name="box" class="h-3.5 w-3.5" />
                    Katalog
                </a>

                {{-- UMKM --}}
                <a href="{{ route('umkm.publik.index') }}"
   class="flex shrink-0 items-center gap-1 hover:text-forest {{ request()->routeIs('umkm.publik.*') ? 'font-semibold text-forest' : '' }}">
                    <x-gi name="store" class="h-3.5 w-3.5" />
                    UMKM
                </a>

                {{-- KATEGORI --}}
                <a href="{{ route('katalog.index') }}"
                   class="flex shrink-0 items-center gap-1 hover:text-forest">
                    <x-gi name="tag" class="h-3.5 w-3.5" />
                    Kategori
                </a>

                {{-- KERANJANG --}}
                {{-- KERANJANG --}}
                @if (auth()->check() && auth()->user()->peran === 'PEMBELI')
                    <a href="{{ route('keranjang.index') }}"
                    class="relative flex shrink-0 items-center gap-1 hover:text-forest">

                        <x-gi name="shopping-cart" class="h-3.5 w-3.5" />

                        <span>Keranjang</span>

                        @if ($jumlahKeranjang > 0)
                        <span class="ml-0.5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[9px] font-bold leading-none text-white">
                            {{ $jumlahKeranjang > 99 ? '99+' : $jumlahKeranjang }}
                        </span>
                         @endif

                    </a>
                @endif

                {{-- BANTUAN --}}
                <a href="{{ route('pembeli.bantuan') }}"
                   class="flex shrink-0 items-center gap-1 hover:text-forest">
                    <x-gi name="help" class="h-3.5 w-3.5" />
                    Bantuan
                </a>

            </nav>

            {{-- MENU AKUN --}}
            <div class="flex shrink-0 items-center gap-2 whitespace-nowrap text-[11px]">

                @auth

                    {{-- NAMA PENGGUNA --}}
                    <span class="hidden xl:inline">
                        Halo, {{ \Illuminate\Support\Str::words(auth()->user()->nama, 1, '') }}
                    </span>

                    {{-- DASHBOARD --}}
                    <a href="{{ route('dashboard') }}"
                       class="hidden xl:inline hover:text-forest">
                        Dashboard
                    </a>

                    {{-- LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="whitespace-nowrap rounded-lg bg-forest px-3 py-2 font-medium text-white hover:bg-forestdark">
                            Keluar
                        </button>
                    </form>

                @else

                    {{-- LOGIN --}}
                    <a href="{{ route('login') }}"
                       class="flex shrink-0 items-center gap-1 hover:text-forest">
                        <x-gi name="login" class="h-3.5 w-3.5" />
                        Login
                    </a>

                    {{-- REGISTRASI --}}
                    <a href="{{ route('register') }}"
                       class="shrink-0 rounded-lg bg-forest px-3 py-2 font-medium text-white hover:bg-forestdark">
                        Registrasi
                    </a>

                @endauth

            </div>

        </div>
    </header>

    {{-- FLASH MESSAGE --}}
    @if (session('status'))
        <div class="bg-tan/30 px-4 py-2 text-center text-xs">
            {{ session('status') }}
        </div>
    @endif

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer id="bantuan" class="bg-forest text-white/80">

        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 text-xs md:grid-cols-4">

            {{-- INFORMASI MARKETPLACE --}}
            <div>
                <div class="mb-3 flex items-center gap-2 text-white">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/15">
                        <x-gi name="bag" class="h-4 w-4" />
                    </span>

                    <span class="text-sm font-semibold">
                        Marketplace UMKM
                    </span>
                </div>

                <p class="leading-relaxed">
                    Platform marketplace produk kerajinan lokal Indonesia.
                    Mendukung UMKM dengan teknologi multi-client.
                </p>
            </div>

            {{-- MENU --}}
            <div>
                <h4 class="mb-3 text-sm font-semibold text-white">
                    Menu
                </h4>

                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('pembeli.home') }}#katalog" class="hover:text-white">
                            Katalog
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('umkm.publik.index') }}" class="hover:text-white">
                            UMKM
                        </a>
                    </li>

                    <li>
                       <a href="{{ route('katalog.index') }}" class="hover:text-white">
                            Kategori
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('pembeli.bantuan') }}" class="hover:text-white">
                            Bantuan
                        </a>
                    </li>
                </ul>
            </div>

            {{-- KATEGORI --}}
            <div>
                <h4 class="mb-3 text-sm font-semibold text-white">
                    Kategori
                </h4>

                <ul class="space-y-2">
                    @forelse (($kategori ?? []) as $k)
                        <li>
                            {{ $k->nama }}
                        </li>
                    @empty
                        <li>-</li>
                    @endforelse
                </ul>
            </div>

            {{-- KONTAK --}}
            <div>
                <h4 class="mb-3 text-sm font-semibold text-white">
                    Kontak
                </h4>

                <ul class="space-y-2">
                    <li>Email: info@marketplace-umkm.id</li>
                    <li>Telepon: 0800-1234-5678</li>
                    <li>Senin - Jumat, 08:00 - 17:00</li>
                </ul>
            </div>

        </div>

        {{-- COPYRIGHT --}}
        <div class="border-t border-white/10 py-5 text-center text-[11px] text-white/60">
            &copy; {{ date('Y') }} Marketplace UMKM. Semua hak dilindungi.
        </div>

    </footer>

</body>
</html>
