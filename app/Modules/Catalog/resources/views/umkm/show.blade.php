
@extends(auth()->check() && auth()->user()->peran === 'PEMBELI'
    ? 'layouts.pelanggan'
    : 'layouts.publik')

@section('content')
<div class="min-h-screen bg-[#F9ECCD]">

    {{-- Header Toko --}}
    <section class="bg-[#3E5D3C] px-6 py-10 text-white">
        <div class="mx-auto max-w-7xl">

            <a href="{{ route('umkm.publik.index') }}"
               class="mb-6 inline-flex items-center gap-2 text-sm text-white/80 hover:text-white">
                ← Kembali ke Daftar UMKM
            </a>

            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">

                <div class="flex h-32 w-32 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white p-3">
                    @if($toko->logo_url)
                        <img src="{{ $toko->logo_url }}"
                             alt="Logo {{ $toko->nama }}"
                             class="h-full w-full object-contain">
                    @else
                        <span class="text-5xl font-bold text-[#3E5D3C]">
                            {{ strtoupper(substr($toko->nama, 0, 1)) }}
                        </span>
                    @endif
                </div>

                <div>
                    <p class="mb-2 text-sm font-medium text-[#D2A874]">
                        TOKO UMKM
                    </p>

                    <h1 class="text-3xl font-bold md:text-4xl">
                        {{ $toko->nama }}
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80">
                        {{ $toko->deskripsi ?: 'Belum ada deskripsi toko.' }}
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-10">

        {{-- Informasi Toko --}}
        <div class="mb-10 grid grid-cols-1 gap-4 md:grid-cols-2">

            <div class="rounded-2xl border border-[#E3D9BF] bg-white p-5">
                <div class="flex items-start gap-3">
                    <div class="rounded-xl bg-[#F5F0E3] p-3 text-[#3E5D3C]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-[#263626]">
                            Alamat Toko
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ $toko->alamat ?: 'Alamat belum tersedia.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-[#E3D9BF] bg-white p-5">
                <div class="flex items-start gap-3">
                    <div class="rounded-xl bg-[#F5F0E3] p-3 text-[#3E5D3C]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M6 3h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                            <path d="M8 7h8M8 11h8M8 15h5"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-semibold text-[#263626]">
                            Jumlah Produk
                        </h3>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ $produk->total() }} produk
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Daftar Produk --}}
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-[#263626]">
                Produk dari {{ $toko->nama }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Temukan produk unggulan dari toko ini.
            </p>
        </div>

        @if($produk->count())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

                @foreach($produk as $item)
                    <a href="{{ route('produk.show', $item->id_produk) }}"
                       class="group overflow-hidden rounded-2xl border border-[#E3D9BF] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                        <div class="flex h-48 items-center justify-center overflow-hidden bg-[#F5F0E3] p-4">
                            @if($item->gambar_url)
                                <img src="{{ $item->gambar_url }}"
                                     alt="{{ $item->nama }}"
                                     class="h-full w-full object-contain transition group-hover:scale-105">
                            @else
                                <span class="text-sm text-gray-400">
                                    Gambar produk belum tersedia
                                </span>
                            @endif
                        </div>

                        <div class="p-4">
                            @if($item->kategori)
                                <p class="mb-2 text-xs font-medium text-[#8A7655]">
                                    {{ $item->kategori->nama }}
                                </p>
                            @endif

                            <h3 class="line-clamp-2 min-h-10 font-semibold text-[#263626] group-hover:text-[#3E5D3C]">
                                {{ $item->nama }}
                            </h3>

                            <p class="mt-3 text-lg font-bold text-[#3E5D3C]">
                                Rp{{ number_format($item->harga_retail, 0, ',', '.') }}
                            </p>

                            <div class="mt-3 border-t border-[#E3D9BF] pt-3">
                                @php
                                    $jumlahStok = $item->stok->jumlah_stok ?? 0;
                                @endphp

                                @if($jumlahStok > 0)
                                    <span class="text-xs font-medium text-green-700">
                                        Stok tersedia
                                    </span>
                                @else
                                    <span class="text-xs font-medium text-red-600">
                                        Stok habis
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach

            </div>

            <div class="mt-8">
                {{ $produk->links() }}
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-[#D2A874] bg-white px-6 py-16 text-center">
                <h3 class="text-lg font-bold text-[#263626]">
                    Belum Ada Produk
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Toko ini belum memiliki produk yang ditampilkan.
                </p>
            </div>
        @endif

    </section>
</div>
@endsection
