
@extends('layouts.publik')

@section('title', 'Bantuan | Marketplace UMKM')

@section('content')
<div class="min-h-screen bg-[#F9ECCD]">

    {{-- HEADER BANTUAN --}}
    <section class="px-4 pb-12 pt-12 text-center">
        <div class="mx-auto max-w-3xl">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#3E5D3C] text-white shadow-md">
                <x-gi name="help" class="h-7 w-7" />
            </span>

            <h1 class="mt-5 text-3xl font-bold text-[#263626] md:text-4xl">
                Pusat Bantuan
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-gray-600">
                Temukan jawaban atas pertanyaan yang sering diajukan
                seputar Marketplace UMKM.
            </p>
        </div>
    </section>

    {{-- DAFTAR FAQ --}}
    <section class="mx-auto max-w-4xl space-y-5 px-4 pb-20">

        {{-- CARA MEMBELI --}}
        <div class="rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm md:p-6">
            <div class="mb-4 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E6ECE6] text-[#3E5D3C]">
                    <x-gi name="shopping-cart" class="h-5 w-5" />
                </span>
                <h2 class="text-lg font-bold text-[#263626]">Cara Membeli</h2>
            </div>

            <div class="divide-y divide-[#E3D9BF]">
                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Bagaimana cara membeli produk?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Pilih produk melalui halaman katalog, buka detail produk,
                        lalu tambahkan produk ke keranjang. Setelah selesai memilih,
                        buka keranjang untuk memeriksa pesanan dan melanjutkan proses checkout.
                        Pembelian dapat dilanjutkan setelah kamu login sebagai pembeli.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Apakah saya bisa membeli dari beberapa UMKM sekaligus?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Kamu dapat memilih produk dari beberapa UMKM melalui marketplace.
                        Produk dari toko yang berbeda akan dikelompokkan berdasarkan
                        UMKM pada proses pemesanan, sehingga informasi pesanan setiap
                        toko dapat dikelola secara terpisah.
                    </p>
                </details>
            </div>
        </div>

        {{-- CARA CUSTOM --}}
        <div class="rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm md:p-6">
            <div class="mb-4 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F6EADB] text-[#A47B42]">
                    <x-gi name="palette" class="h-5 w-5" />
                </span>
                <h2 class="text-lg font-bold text-[#263626]">Cara Custom</h2>
            </div>

            <div class="divide-y divide-[#E3D9BF]">
                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Bagaimana cara mengajukan custom pesanan?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Pilih fitur pesanan custom, kemudian isi informasi produk
                        yang ingin dibuat sesuai kebutuhan. Jelaskan spesifikasi,
                        ukuran, bahan, jumlah, dan detail lainnya agar UMKM dapat
                        memahami permintaanmu. Selanjutnya, kirim pengajuan untuk
                        diproses oleh UMKM.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Berapa lama proses persetujuan custom?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Waktu persetujuan bergantung pada UMKM dan tingkat kerumitan
                        permintaan. Kamu dapat memantau status pengajuan melalui
                        halaman pesanan custom.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Apakah harga custom berbeda?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Harga pesanan custom dapat berbeda dari harga produk biasa.
                        Penentuan harga disesuaikan dengan spesifikasi, bahan,
                        ukuran, jumlah, dan tingkat kesulitan pengerjaan.
                        Harga akan mengikuti penawaran dari UMKM.
                    </p>
                </details>
            </div>
        </div>

        {{-- CARA PEMBAYARAN --}}
        <div class="rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm md:p-6">
            <div class="mb-4 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DCE8F1] text-[#447A9C]">
                    <x-gi name="credit-card" class="h-5 w-5" />
                </span>
                <h2 class="text-lg font-bold text-[#263626]">Cara Pembayaran</h2>
            </div>

            <div class="divide-y divide-[#E3D9BF]">
                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Metode pembayaran apa saja yang tersedia?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Metode pembayaran yang tersedia dapat dilihat pada halaman
                        checkout. Pilihan pembayaran mengikuti metode yang
                        disediakan dan diaktifkan pada sistem marketplace.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Apakah pembayaran dilakukan per UMKM?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Pesanan dari beberapa UMKM dikelompokkan berdasarkan toko.
                        Rincian pembayaran mengikuti mekanisme checkout dan
                        informasi tagihan yang ditampilkan oleh sistem.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Bagaimana jika saya memilih Transfer Bank?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Ikuti instruksi pembayaran yang ditampilkan setelah memilih
                        Transfer Bank. Pastikan nominal dan informasi tujuan
                        pembayaran sesuai dengan tagihan pesananmu.
                    </p>
                </details>
            </div>
        </div>

        {{-- CARA RETUR --}}
        <div class="rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm md:p-6">
            <div class="mb-4 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F5E5E1] text-[#C66B53]">
                    <x-gi name="package" class="h-5 w-5" />
                </span>
                <h2 class="text-lg font-bold text-[#263626]">Cara Retur</h2>
            </div>

            <div class="divide-y divide-[#E3D9BF]">
                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Kapan saya bisa mengajukan retur?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Pengajuan retur dapat dilakukan apabila pesanan memenuhi
                        ketentuan retur yang berlaku. Pastikan alasan pengajuan
                        sesuai dengan kondisi produk dan ketentuan marketplace.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Jenis retur apa saja yang tersedia?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Jenis dan alasan retur mengikuti pilihan yang tersedia
                        pada formulir pengajuan retur. Pilih alasan yang paling
                        sesuai dengan kondisi pesananmu.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Berapa lama proses retur?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Lama proses retur bergantung pada pemeriksaan pengajuan
                        dan tindak lanjut dari UMKM. Kamu dapat memantau
                        perkembangan pengajuan melalui halaman retur.
                    </p>
                </details>
            </div>
        </div>

        {{-- CARA REFUND --}}
        <div class="rounded-2xl border border-[#E3D9BF] bg-white p-5 shadow-sm md:p-6">
            <div class="mb-4 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAE4F1] text-[#8063A3]">
                    <x-gi name="wallet" class="h-5 w-5" />
                </span>
                <h2 class="text-lg font-bold text-[#263626]">Cara Refund</h2>
            </div>

            <div class="divide-y divide-[#E3D9BF]">
                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Bagaimana cara mendapatkan refund?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Refund dapat diproses sesuai hasil pemeriksaan dan
                        persetujuan pengajuan yang memenuhi ketentuan.
                        Ikuti proses pengajuan yang tersedia pada sistem
                        dan pantau statusnya melalui akun pembeli.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Berapa lama proses refund?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Waktu pengembalian dana bergantung pada proses verifikasi
                        dan metode pembayaran yang digunakan. Status pengajuan
                        dapat dipantau melalui informasi pesanan.
                    </p>
                </details>

                <details class="group py-3">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-sm font-medium text-gray-700">
                        Ke mana dana refund dikirim?
                        <span class="text-[#3E5D3C] transition group-open:rotate-180">
                            <x-gi name="chevron-down" class="h-4 w-4" />
                        </span>
                    </summary>
                    <p class="mt-3 text-sm leading-relaxed text-gray-600">
                        Tujuan pengembalian dana mengikuti ketentuan refund
                        dan metode pembayaran yang digunakan. Periksa informasi
                        pengembalian dana yang diberikan pada sistem.
                    </p>
                </details>
            </div>
        </div>

        {{-- CTA --}}
        <div class="rounded-2xl bg-[#3E5D3C] px-6 py-8 text-center text-white">
            <h2 class="text-lg font-bold">Masih membutuhkan bantuan?</h2>
            <p class="mt-2 text-sm text-white/80">
                Hubungi kami melalui informasi kontak yang tersedia.
            </p>
            <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Marketplace%20UMKM,%20saya%20ingin%20bertanya."
   target="_blank"
   rel="noopener noreferrer"
   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#25D366] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1DA851]">

    <x-gi name="message-circle" class="h-5 w-5" />

    Hubungi Kami via WhatsApp
</a>
        </div>

    </section>
</div>
@endsection
