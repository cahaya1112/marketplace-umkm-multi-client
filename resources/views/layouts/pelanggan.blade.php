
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

<body class="min-h-screen bg-cream font-sans text-ink antialiased">

@php
    /*
    |--------------------------------------------------------------------------
    | JUMLAH KERANJANG
    |--------------------------------------------------------------------------
    | Perhitungan dilakukan di layout agar badge tersedia
    | pada seluruh halaman yang menggunakan layout pelanggan.
    */

    $jumlahKeranjang = 0;

    if (auth()->check() && auth()->user()->peran === 'PEMBELI') {
        $jumlahKeranjang = \App\Modules\Ordering\Models\KeranjangItem::whereHas(
            'keranjang',
            fn ($query) => $query->where('id_pengguna', auth()->id())
        )->sum('jumlah');
    }

    /*
    |--------------------------------------------------------------------------
    | NAVIGASI
    |--------------------------------------------------------------------------
    */

    $nav = [
        [
            'label' => 'Home',
            'icon' => 'home',
            'href' => route('pembeli.home'),
            'active' => request()->routeIs('pembeli.home'),
        ],
        [
            'label' => 'Katalog',
            'icon' => 'box',
            'href' => route('katalog.index'),
            'active' => request()->routeIs('katalog.*', 'produk.*'),
        ],
        [
            'label' => 'UMKM',
            'icon' => 'store',
            'href' => route('umkm.publik.index'),
            'active' => request()->routeIs('umkm.publik.*'),
        ],
        [
            'label' => 'Kategori',
            'icon' => 'tag',
            'href' => route('katalog.index'),
'active' => false,
            'active' => false,
        ],
        [
            'label' => 'Keranjang',
            'icon' => 'shopping-cart',
            'href' => route('keranjang.index'),
            'active' => request()->routeIs('keranjang.*'),
        ],
        [
            'label' => 'Custom Saya',
            'icon' => 'box',
            'href' => route('custom.saya'),
            'active' => request()->routeIs('custom.*'),
        ],
        [
            'label' => 'Pesanan Saya',
            'icon' => 'box',
            'href' => route('pesanan.saya'),
            'active' => request()->routeIs('pesanan.*'),
        ],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-gray-100 bg-white shadow-sm">

    <div class="mx-auto flex min-h-16 max-w-screen-2xl items-center gap-4 px-4 lg:px-6">

        {{-- BRAND --}}
        <a href="{{ route('pembeli.home') }}"
           class="flex shrink-0 items-center gap-2">

            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-forest text-sm font-bold text-white">
                M
            </span>

            <span class="whitespace-nowrap text-xs font-semibold text-ink">
                Marketplace UMKM
            </span>

        </a>

        {{-- NAVIGASI --}}
        <nav class="hidden min-w-0 flex-1 items-center justify-center gap-2 whitespace-nowrap lg:flex xl:gap-3">

            @foreach ($nav as $menu)

                <a href="{{ $menu['href'] }}"
                   class="relative flex shrink-0 items-center gap-1.5 rounded-lg px-2.5 py-2 text-[11px] transition xl:px-3
                   {{ $menu['active']
                       ? 'bg-forest font-medium text-white'
                       : 'text-ink/80 hover:bg-sand/50 hover:text-forest' }}">

                    <x-gi :name="$menu['icon']" class="h-3.5 w-3.5 shrink-0" />

                    <span>{{ $menu['label'] }}</span>

                    {{-- BADGE KERANJANG --}}
                    @if ($menu['label'] === 'Keranjang' && $jumlahKeranjang > 0)

                        <span class="flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[9px] font-bold text-white">
                            {{ $jumlahKeranjang }}
                        </span>

                    @endif

                </a>

            @endforeach

        </nav>

        {{-- AKSI AKUN --}}
        <div class="flex shrink-0 items-center gap-2 whitespace-nowrap text-[11px]">

            @auth

                <a href="{{ route('profil.edit') }}" class="hidden hover:text-forest xl:inline">
                    Halo, {{ \Illuminate\Support\Str::words(auth()->user()->nama ?? 'Pelanggan', 1, '') }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="flex items-center gap-1.5 whitespace-nowrap rounded-lg px-3 py-2 font-medium text-[#E8694A] transition hover:bg-red-50">

                        <x-gi name="logout" class="h-3.5 w-3.5" />

                        Keluar

                    </button>
                </form>

            @endauth

        </div>

    </div>

</header>

{{-- NOTIFIKASI --}}
@if (session('status'))

    <div class="border-b border-[#E3D9BF] bg-[#F3E4C3] px-4 py-3 text-center text-xs text-ink">
        {{ session('status') }}
    </div>

@endif

{{-- KONTEN --}}
<main class="mx-auto w-full max-w-6xl px-4 py-8">

    @yield('content')

</main>

{{-- FOOTER --}}
<footer id="bantuan" class="mt-auto bg-forest text-white/80">

    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 text-xs md:grid-cols-3">

        {{-- INFORMASI --}}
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
                    <a href="{{ route('katalog.index') }}" class="hover:text-white">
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
                    <a href="{{ url('/#bantuan') }}" class="hover:text-white">
                        Bantuan
                    </a>
                </li>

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

    <div class="border-t border-white/10 py-5 text-center text-[11px] text-white/60">

        &copy; {{ date('Y') }} Marketplace UMKM. Semua hak dilindungi.

    </div>

</footer>

</body>
</html>
