@extends('layouts.dasbor')

@section('title', 'Buku Besar')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Buku Besar (Ledger)
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Pencatatan seluruh aktivitas keuangan marketplace
            secara transparan dan dapat diaudit.
        </p>
    </div>



{{-- RINGKASAN KEUANGAN --}}

<div class="space-y-5">

    {{-- KEUANGAN GLOBAL MARKETPLACE --}}
    <div class="rounded-xl border border-[#E0D6BC] bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h2 class="font-semibold text-gray-800">
                Ringkasan Keuangan Marketplace
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                Saldo global marketplace, tidak mengikuti filter UMKM.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            {{-- KAS MARKETPLACE --}}
            <div class="rounded-xl border border-gray-100 p-4">

                <p class="text-sm font-semibold text-gray-700">
                    Kas Marketplace
                </p>

                <div class="mt-4 grid grid-cols-3 gap-2">

                    <div>
                        <p class="text-xs text-gray-400">Saldo Awal</p>
                        <p class="mt-1 text-sm font-semibold text-gray-700">
                            Rp{{ number_format((float) $ringkasan->kas_marketplace_awal, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400">Mutasi</p>
                        <p class="mt-1 text-sm font-semibold text-gray-700">
                            Rp{{ number_format((float) $ringkasan->kas_marketplace_mutasi, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400">Saldo Akhir</p>
                        <p class="mt-1 text-sm font-bold text-[#405D43]">
                            Rp{{ number_format((float) $ringkasan->kas_marketplace_akhir, 0, ',', '.') }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- PENDAPATAN KOMISI --}}
            <div class="rounded-xl border border-gray-100 p-4">

                <p class="text-sm font-semibold text-gray-700">
                    Pendapatan Komisi
                </p>

                <div class="mt-4 grid grid-cols-3 gap-2">

                    <div>
                        <p class="text-xs text-gray-400">Saldo Awal</p>
                        <p class="mt-1 text-sm font-semibold text-gray-700">
                            Rp{{ number_format((float) $ringkasan->pendapatan_komisi_awal, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400">Mutasi</p>
                        <p class="mt-1 text-sm font-semibold text-gray-700">
                            Rp{{ number_format((float) $ringkasan->pendapatan_komisi_mutasi, 0, ',', '.') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-400">Saldo Akhir</p>
                        <p class="mt-1 text-sm font-bold text-purple-700">
                            Rp{{ number_format((float) $ringkasan->pendapatan_komisi_akhir, 0, ',', '.') }}
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>


    {{-- KEUANGAN UMKM --}}
    <div class="rounded-xl border border-[#E0D6BC] bg-white p-5 shadow-sm">

        <div class="mb-5">
            <h2 class="font-semibold text-gray-800">
                Ringkasan Keuangan UMKM
            </h2>

            <p class="mt-1 text-xs text-gray-500">
                @if(!empty($filters['umkm']))
                    Ringkasan khusus UMKM yang dipilih.
                @else
                    Ringkasan seluruh UMKM.
                @endif

                Saldo marketplace tidak dicampurkan ke bagian ini.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

            {{-- SALDO UMKM --}}
            <div class="rounded-xl border border-gray-100 p-4">

                <p class="text-sm font-semibold text-gray-700">
                    Saldo UMKM Tersedia
                </p>

                <div class="mt-4 space-y-3">

                    <div class="flex justify-between gap-2">
                        <span class="text-xs text-gray-400">Saldo Awal</span>
                        <span class="text-sm text-gray-700">
                            Rp{{ number_format((float) $ringkasan->saldo_umkm_awal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-2">
                        <span class="text-xs text-gray-400">Mutasi</span>
                        <span class="text-sm text-gray-700">
                            Rp{{ number_format((float) $ringkasan->saldo_umkm_mutasi, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-2 border-t pt-3">
                        <span class="text-xs font-semibold text-gray-600">
                            Saldo Akhir
                        </span>
                        <span class="text-sm font-bold text-green-700">
                            Rp{{ number_format((float) $ringkasan->saldo_umkm_akhir, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>


            {{-- DANA DITAHAN --}}
            <div class="rounded-xl border border-gray-100 p-4">

                <p class="text-sm font-semibold text-gray-700">
                    Dana Ditahan
                </p>

                <div class="mt-4 space-y-3">

                    <div class="flex justify-between gap-2">
                        <span class="text-xs text-gray-400">Saldo Awal</span>
                        <span class="text-sm text-gray-700">
                            Rp{{ number_format((float) $ringkasan->dana_ditahan_awal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-2">
                        <span class="text-xs text-gray-400">Mutasi</span>
                        <span class="text-sm text-gray-700">
                            Rp{{ number_format((float) $ringkasan->dana_ditahan_mutasi, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-2 border-t pt-3">
                        <span class="text-xs font-semibold text-gray-600">
                            Saldo Akhir
                        </span>
                        <span class="text-sm font-bold text-amber-600">
                            Rp{{ number_format((float) $ringkasan->dana_ditahan_akhir, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>


            {{-- BEBAN REFUND --}}
            <div class="rounded-xl border border-gray-100 p-4">

                <p class="text-sm font-semibold text-gray-700">
                    Beban Refund
                </p>

                <div class="mt-4 space-y-3">

                    <div class="flex justify-between gap-2">
                        <span class="text-xs text-gray-400">Saldo Awal</span>
                        <span class="text-sm text-gray-700">
                            Rp{{ number_format((float) $ringkasan->beban_refund_awal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-2">
                        <span class="text-xs text-gray-400">Mutasi</span>
                        <span class="text-sm text-gray-700">
                            Rp{{ number_format((float) $ringkasan->beban_refund_mutasi, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-2 border-t pt-3">
                        <span class="text-xs font-semibold text-gray-600">
                            Saldo Akhir
                        </span>
                        <span class="text-sm font-bold text-red-600">
                            Rp{{ number_format((float) $ringkasan->beban_refund_akhir, 0, ',', '.') }}
                        </span>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>


    {{-- FILTER --}}
    <div class="rounded-xl border border-[#E0D6BC]
                bg-white p-5 shadow-sm">

        <h2 class="font-semibold text-gray-800">
            Filter Buku Besar
        </h2>


        <form method="GET"
              action="{{ route('admin.ledger.index') }}"
              class="mt-4 grid grid-cols-1 gap-4
                     md:grid-cols-2 xl:grid-cols-4">

            {{-- FILTER UMKM --}}
            <div>

                <label class="mb-2 block text-xs font-medium text-gray-600">
                    UMKM
                </label>

                <select name="umkm"
                        class="w-full rounded-lg border border-gray-300
                               px-3 py-2 text-sm">

                    <option value="">
                        Semua UMKM
                    </option>

                    @foreach($daftarUmkm as $umkm)

                        <option value="{{ $umkm->id_umkm }}"
                            @selected(
                                (string) ($filters['umkm'] ?? '') ===
                                (string) $umkm->id_umkm
                            )>

                            {{ $umkm->nama }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- FILTER AKUN --}}
            <div>

                <label class="mb-2 block text-xs font-medium text-gray-600">
                    Jenis Akun
                </label>

                <select name="akun"
                        class="w-full rounded-lg border border-gray-300
                               px-3 py-2 text-sm">

                    <option value="">
                        Semua Akun
                    </option>

                    @foreach($daftarAkun as $kode => $nama)

                        <option value="{{ $kode }}"
                            @selected(
                                ($filters['akun'] ?? '') === $kode
                            )>

                            {{ $nama }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- DARI TANGGAL --}}
            <div>

                <label class="mb-2 block text-xs font-medium text-gray-600">
                    Dari Tanggal
                </label>

                <input type="date"
                       name="dari"
                       value="{{ $filters['dari'] ?? '' }}"
                       class="w-full rounded-lg border border-gray-300
                              px-3 py-2 text-sm">

            </div>


            {{-- SAMPAI TANGGAL --}}
            <div>

                <label class="mb-2 block text-xs font-medium text-gray-600">
                    Sampai Tanggal
                </label>

                <input type="date"
                       name="sampai"
                       value="{{ $filters['sampai'] ?? '' }}"
                       class="w-full rounded-lg border border-gray-300
                              px-3 py-2 text-sm">

            </div>


            {{-- PENCARIAN --}}
            <div class="md:col-span-2">

                <label class="mb-2 block text-xs font-medium text-gray-600">
                    Cari Jurnal
                </label>

                <input type="text"
                       name="q"
                       value="{{ $filters['q'] ?? '' }}"
                       placeholder="Masukkan kode jurnal atau keterangan..."
                       class="w-full rounded-lg border border-gray-300
                              px-3 py-2 text-sm">

            </div>


            {{-- TOMBOL --}}
            <div class="flex items-end gap-2 md:col-span-2">

                <button type="submit"
                        class="rounded-lg bg-[#405D43] px-5 py-2
                               text-xs font-semibold text-white
                               hover:bg-[#304832]">

                    Terapkan Filter

                </button>

                <a href="{{ route('admin.ledger.index') }}"
                   class="rounded-lg border border-gray-300
                          px-5 py-2 text-xs font-semibold text-gray-600">

                    Reset

                </a>

            </div>

        </form>
    </div>


    {{-- RIWAYAT --}}
    <div class="overflow-hidden rounded-xl border
                border-[#E0D6BC] bg-white shadow-sm">

        <div class="border-b border-[#E0D6BC] p-5">

            <div class="flex flex-wrap items-center justify-between gap-2">

                <div>

                    <h2 class="font-semibold text-gray-800">
                        Riwayat Transaksi Buku Besar
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        Jurnal keuangan yang telah dicatat dalam database.
                    </p>

                </div>

                <span class="rounded-full bg-gray-100 px-3 py-1
                             text-xs text-gray-600">

                    {{ $riwayat->total() }} Baris Jurnal

                </span>

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full min-w-[1100px] text-left text-sm">

                <thead class="bg-[#EFE9DD] text-xs text-gray-600">

                    <tr>

                        <th class="px-4 py-3">Tanggal</th>

                        <th class="px-4 py-3">Kode Jurnal</th>

                        <th class="px-4 py-3">UMKM</th>

                        <th class="px-4 py-3">Jenis Transaksi</th>

                        <th class="px-4 py-3">Akun</th>

                        <th class="px-4 py-3 text-right">Debit</th>

                        <th class="px-4 py-3 text-right">Kredit</th>

                        <th class="px-4 py-3">Keterangan</th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($riwayat as $entry)

                        <tr class="hover:bg-gray-50">

                            <td class="whitespace-nowrap px-4 py-3">

                                {{ \Carbon\Carbon::parse(
                                    $entry->dicatat_pada
                                )->format('d/m/Y H:i') }}

                            </td>


                            <td class="whitespace-nowrap px-4 py-3
                                       font-semibold text-[#405D43]">

                                {{ $entry->kode_jurnal }}

                            </td>


                            <td class="px-4 py-3">

                                {{ $entry->nama_umkm ?? 'Marketplace' }}

                            </td>


                            <td class="px-4 py-3">

                                {{ str_replace(
                                    '_',
                                    ' ',
                                    $entry->jenis_transaksi
                                ) }}

                            </td>


                            <td class="px-4 py-3">

                                <span class="font-medium text-gray-700">
                                    {{ $entry->nama_akun }}
                                </span>

                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $entry->kode_akun }}
                                </p>

                            </td>


                            <td class="whitespace-nowrap px-4 py-3
                                       text-right font-medium">

                                @if((float) $entry->debit > 0)

                                    Rp{{ number_format(
                                        (float) $entry->debit,
                                        0, ',', '.'
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>


                            <td class="whitespace-nowrap px-4 py-3
                                       text-right font-medium">

                                @if((float) $entry->kredit > 0)

                                    Rp{{ number_format(
                                        (float) $entry->kredit,
                                        0, ',', '.'
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>


                            <td class="px-4 py-3 text-gray-500">

                                {{ $entry->keterangan_entry
                                    ?? $entry->keterangan_jurnal
                                    ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="px-4 py-14 text-center">

                                <div class="flex flex-col items-center">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-12 w-12 text-gray-300"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.5"
                                              d="M9 12h6m-6 4h6m2
                                              5H7a2 2 0 01-2-2V5a2
                                              2 0 012-2h5.586a1 1 0
                                              01.707.293l5.414 5.414a1
                                              1 0 01.293.707V19a2 2
                                              0 01-2 2z"/>

                                    </svg>

                                    <p class="mt-3 font-medium text-gray-600">
                                        Belum Ada Transaksi Ledger
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Riwayat akan muncul setelah
                                        jurnal berhasil dicatat.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($riwayat->hasPages())

            <div class="border-t border-gray-100 p-4">

                {{ $riwayat->links() }}

            </div>

        @endif

    </div>


    {{-- KEBIJAKAN AUDIT --}}
    <div class="rounded-xl border border-amber-200
                bg-amber-50 p-4">

        <div class="flex gap-3">

            <div class="text-amber-700">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 9v2m0 4h.01M5.07
                          19h13.86c1.54 0 2.5-1.67
                          1.73-3L13.73 4c-.77-1.33
                          -2.69-1.33-3.46 0L3.34
                          16c-.77 1.33.19 3 1.73 3z"/>

                </svg>

            </div>


            <div>

                <h3 class="text-sm font-semibold text-amber-900">
                    Kebijakan Audit Buku Besar
                </h3>

                <p class="mt-1 text-xs leading-relaxed text-amber-800">

                    Catatan transaksi ledger tidak dapat diedit
                    maupun dihapus. Apabila terjadi kesalahan,
                    sistem harus membuat transaksi koreksi baru
                    agar riwayat keuangan tetap dapat diaudit.

                </p>

            </div>

        </div>

    </div>

</div>

@endsection
