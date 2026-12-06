
@extends(auth()->check() && auth()->user()->peran === 'PEMBELI'
    ? 'layouts.pelanggan'
    : 'layouts.publik')

@section('content')
<div class="min-h-screen bg-[#F9ECCD]">
    <section class="bg-[#3E5D3C] px-6 py-12 text-white">
        <div class="mx-auto max-w-7xl">
            <p class="mb-2 text-sm font-medium text-[#D2A874]">
                MARKETPLACE UMKM
            </p>

            <h1 class="text-3xl font-bold md:text-4xl">
                Jelajahi Toko UMKM
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80">
                Temukan berbagai toko UMKM dan produk unggulan dari
                para pelaku usaha lokal.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-10">
        <form action="{{ route('umkm.publik.index') }}"
              method="GET"
              class="mb-8 flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nama toko UMKM..."
                class="w-full rounded-xl border border-[#D2A874] bg-white px-4 py-3 text-sm outline-none focus:border-[#3E5D3C] focus:ring-1 focus:ring-[#3E5D3C]"
            >

            <button
                type="submit"
                class="rounded-xl bg-[#3E5D3C] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#30482F]">
                Cari Toko
            </button>
        </form>

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-[#263626]">
                    Daftar UMKM
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    Menampilkan {{ $umkm->total() }} toko UMKM aktif
                </p>
            </div>
        </div>

        @if($umkm->count())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($umkm as $toko)
                    <a href="{{ route('umkm.publik.show', $toko->id_umkm) }}"
                       class="group overflow-hidden rounded-2xl border border-[#E3D9BF] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                        <div class="flex h-44 items-center justify-center bg-[#F5F0E3] p-6">
                            @if($toko->logo_url)
                                <img
                                    src="{{ $toko->logo_url }}"
                                    alt="Logo {{ $toko->nama }}"
                                    class="h-full w-full object-contain transition group-hover:scale-105"
                                >
                            @else
                                <div class="flex h-20 w-20 items-center justify-center rounded-full bg-[#3E5D3C] text-3xl font-bold text-white">
                                    {{ strtoupper(substr($toko->nama, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="p-5">
                            <h3 class="text-lg font-bold text-[#263626] group-hover:text-[#3E5D3C]">
                                {{ $toko->nama }}
                            </h3>

                            <p class="mt-2 line-clamp-2 min-h-10 text-sm leading-relaxed text-gray-600">
                                {{ $toko->deskripsi ?: 'Belum ada deskripsi toko.' }}
                            </p>

                            <div class="mt-4 flex items-center justify-between border-t border-[#E3D9BF] pt-4">
                                <span class="text-xs text-gray-500">
                                    {{ $toko->jumlah_produk }} Produk
                                </span>

                                <span class="text-sm font-semibold text-[#3E5D3C]">
                                    Lihat Toko →
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $umkm->links() }}
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-[#D2A874] bg-white px-6 py-16 text-center">
                <h3 class="text-lg font-bold text-[#263626]">
                    UMKM Tidak Ditemukan
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Belum ada toko yang sesuai dengan pencarianmu.
                </p>

                @if(request('q'))
                    <a href="{{ route('umkm.publik.index') }}"
                       class="mt-5 inline-block rounded-xl bg-[#3E5D3C] px-5 py-2.5 text-sm font-semibold text-white">
                        Lihat Semua UMKM
                    </a>
                @endif
            </div>
        @endif
    </section>
</div>
@endsection
