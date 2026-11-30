@extends('layouts.dasbor')
@section('title', 'UMKM')

@section('content')
@php
$bd = fn ($f) => $errors->has($f) ? 'border-red-400' : 'border-[#E0D6BC]';
$inp = 'h-11 w-full rounded-xl border bg-transparent px-4 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30';
$area = 'w-full rounded-xl border bg-transparent px-4 py-3 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30';
@endphp

<div class="flex flex-wrap items-start justify-between gap-4">
<div>
<h1 class="text-2xl font-bold">UMKM</h1>
<p class="text-sm text-gray-500">Daftar UMKM di platform</p>
</div>
<button type="button" data-buka="dialog-tambah" class="flex items-center gap-2 rounded-lg bg-forest px-5 py-2.5 text-xs font-medium text-cream hover:bg-forestdark">
<x-gi name="plus" class="h-4 w-4" />Tambah UMKM
</button>
</div>

@if (session('sukses'))
<div class="mt-5 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('sukses') }}</div>
@endif
@if (session('galat'))
<div class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('galat') }}</div>
@endif

<div class="mt-5 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
@forelse ($daftar as $u)
<div class="overflow-hidden rounded-xl border border-[#E0D6BC] bg-white shadow-sm {{ $u->status === 'NONAKTIF' ? 'opacity-80' : '' }}">
@if ($u->logo_url)
<img src="{{ $u->logo_url }}" alt="{{ $u->nama }}" class="h-28 w-full object-cover">
@else
<div class="flex h-28 w-full items-center justify-center bg-gradient-to-br from-forest to-[#6B8A5E] text-4xl font-bold text-cream/90">{{ strtoupper(mb_substr($u->nama, 0, 1)) }}</div>
@endif

<div class="p-4">
<h3 class="text-[15px] font-semibold">{{ $u->nama }}</h3>
<p class="mt-1 line-clamp-2 min-h-[2.5rem] text-xs text-gray-500">{{ $u->deskripsi ?: 'Belum ada deskripsi.' }}</p>

<ul class="mt-3 space-y-1.5 text-xs text-gray-500">
<li class="flex items-center gap-2"><x-gi name="user" class="h-3.5 w-3.5 shrink-0" />Admin: {{ $u->admin }}</li>
<li class="flex items-center gap-2"><x-gi name="phone" class="h-3.5 w-3.5 shrink-0" />{{ $u->kontak ?: '-' }}</li>
<li class="flex items-center gap-2"><x-gi name="pin" class="h-3.5 w-3.5 shrink-0" />{{ $u->alamat ?: '-' }}</li>
</ul>

<div class="mt-3 flex items-center justify-between gap-2 border-t border-[#E0D6BC] pt-3 text-xs">
<span class="text-gray-500">{{ $u->jumlah_produk }} produk</span>
<div class="flex items-center gap-1.5">
<button type="button" data-status data-nama="{{ $u->nama }}" data-aktif="{{ $u->status === 'AKTIF' ? '1' : '0' }}" data-action="{{ route('admin.umkm.status', ['umkm' => $u->id_umkm]) }}" class="flex items-center gap-1 rounded-md px-2 py-1 text-[11px] text-ink/70 hover:bg-[#F3ECD6]">
<x-gi name="power" class="h-3.5 w-3.5" />{{ $u->status === 'AKTIF' ? 'Nonaktifkan' : 'Aktifkan' }}
</button>
<button type="button" data-hapus data-nama="{{ $u->nama }}" data-action="{{ route('admin.umkm.destroy', ['umkm' => $u->id_umkm]) }}" class="rounded-md p-1.5 text-[#E8694A] hover:bg-[#F3ECD6]" aria-label="Hapus {{ $u->nama }}">
<x-gi name="trash" class="h-3.5 w-3.5" />
</button>
<x-lencana :status="$u->status" />
</div>
</div>
</div>
</div>
@empty
<div class="col-span-full rounded-xl border border-[#E0D6BC] bg-white px-6 py-12 text-center text-xs text-gray-500">Belum ada UMKM. Klik "Tambah UMKM" untuk menambahkan.</div>
@endforelse
</div>

<div class="mt-4">{{ $daftar->links() }}</div>

{{-- POPUP TAMBAH UMKM --}}
<dialog id="dialog-tambah" class="m-auto max-h-[92vh] w-[calc(100%-2rem)] max-w-xl overflow-y-auto rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<div class="relative p-7">
<button type="button" data-tutup class="absolute right-5 top-5 text-gray-600 hover:text-ink" aria-label="Tutup"><x-gi name="x" class="h-5 w-5" /></button>
<h2 class="text-xl font-bold">Tambah UMKM</h2>
<p class="mt-1 max-w-md text-sm text-gray-500">Buat akun admin dan data UMKM sekaligus. UMKM tidak dapat diedit setelah dibuat.</p>

<form method="POST" action="{{ route('admin.umkm.store') }}" class="mt-5 space-y-5">
@csrf
<input type="hidden" name="_form" value="tambah">

<div class="space-y-4 rounded-2xl bg-[#EBE1C3] p-5">
<h3 class="text-sm font-medium text-forest">Akun Admin</h3>

<div>
<label for="nama" class="mb-1.5 block text-sm">Nama Admin</label>
<input id="nama" type="text" name="nama" value="{{ old('nama') }}" required autocomplete="off" class="{{ $inp }} {{ $bd('nama') }}">
@error('nama')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
<div>
<label for="email" class="mb-1.5 block text-sm">Email</label>
<input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="off" class="{{ $inp }} {{ $bd('email') }}">
@error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
<div>
<label for="kata_sandi" class="mb-1.5 block text-sm">Kata Sandi</label>
<input id="kata_sandi" type="password" name="kata_sandi" required autocomplete="new-password" class="{{ $inp }} {{ $bd('kata_sandi') }}">
@error('kata_sandi')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
</div>

<div>
<label for="nomor_telepon" class="mb-1.5 block text-sm">Nomor Telepon</label>
<input id="nomor_telepon" type="tel" name="nomor_telepon" value="{{ old('nomor_telepon') }}" autocomplete="off" class="{{ $inp }} {{ $bd('nomor_telepon') }}">
@error('nomor_telepon')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
</div>

<div class="space-y-4 rounded-2xl bg-[#F3E6C4] p-5">
<h3 class="text-sm font-medium text-tan">Data UMKM</h3>

<div>
<label for="nama_umkm" class="mb-1.5 block text-sm">Nama UMKM</label>
<input id="nama_umkm" type="text" name="nama_umkm" value="{{ old('nama_umkm') }}" required autocomplete="off" class="{{ $inp }} {{ $bd('nama_umkm') }}">
@error('nama_umkm')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
<label for="deskripsi" class="mb-1.5 block text-sm">Deskripsi</label>
<textarea id="deskripsi" name="deskripsi" rows="3" class="{{ $area }} {{ $bd('deskripsi') }}">{{ old('deskripsi') }}</textarea>
@error('deskripsi')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
<label for="alamat" class="mb-1.5 block text-sm">Alamat</label>
<textarea id="alamat" name="alamat" rows="3" class="{{ $area }} {{ $bd('alamat') }}">{{ old('alamat') }}</textarea>
@error('alamat')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
<div>
<label for="kontak" class="mb-1.5 block text-sm">Kontak</label>
<input id="kontak" type="text" name="kontak" value="{{ old('kontak') }}" autocomplete="off" class="{{ $inp }} {{ $bd('kontak') }}">
@error('kontak')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
<div>
<label for="status" class="mb-1.5 block text-sm">Status</label>
<select id="status" name="status" class="{{ $inp }} {{ $bd('status') }}">
<option value="AKTIF" @selected(old('status', 'AKTIF') === 'AKTIF')>Aktif</option>
<option value="NONAKTIF" @selected(old('status') === 'NONAKTIF')>Nonaktif</option>
</select>
@error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
</div>

<div>
<label for="gambar_logo" class="mb-1.5 block text-sm">URL Logo (opsional)</label>
<input id="gambar_logo" type="url" name="gambar_logo" value="{{ old('gambar_logo') }}" placeholder="Otomatis jika dikosongkan" autocomplete="off" class="{{ $inp }} placeholder:text-gray-400 {{ $bd('gambar_logo') }}">
@error('gambar_logo')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
</div>

<div class="flex justify-end gap-3">
<button type="button" data-tutup class="rounded-xl border border-[#E0D6BC] px-6 py-3 text-sm hover:bg-white/50">Batal</button>
<button type="submit" class="rounded-xl bg-forest px-7 py-3 text-sm font-semibold text-cream hover:bg-forestdark">Tambah UMKM</button>
</div>
</form>
</div>
</dialog>

{{-- POPUP KONFIRMASI NONAKTIFKAN / AKTIFKAN --}}
<dialog id="dialog-status" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<form method="POST" action="#" class="p-8">
@csrf
@method('PATCH')
<h2 data-judul class="text-lg font-bold"></h2>
<p data-isi class="mt-2 text-sm text-gray-600"></p>
<div class="mt-6 flex justify-end gap-3">
<button type="button" data-tutup class="rounded-xl border border-[#E0D6BC] px-5 py-2.5 text-sm hover:bg-white/50">Batal</button>
<button type="submit" data-tombol class="rounded-xl bg-forest px-5 py-2.5 text-sm font-semibold text-cream hover:bg-forestdark"></button>
</div>
</form>
</dialog>

{{-- POPUP KONFIRMASI HAPUS --}}
<dialog id="dialog-hapus" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<form method="POST" action="#" class="p-8">
@csrf
@method('DELETE')
<h2 class="text-lg font-bold">Hapus UMKM?</h2>
<p class="mt-2 text-sm text-gray-600"><span data-nama class="font-semibold"></span> akan dihapus permanen beserta akun adminnya. UMKM yang sudah punya produk atau riwayat pesanan tidak dapat dihapus, gunakan Nonaktifkan.</p>
<div class="mt-6 flex justify-end gap-3">
<button type="button" data-tutup class="rounded-xl border border-[#E0D6BC] px-5 py-2.5 text-sm hover:bg-white/50">Batal</button>
<button type="submit" class="rounded-xl bg-[#E8694A] px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90">Hapus</button>
</div>
</form>
</dialog>

<script>
document.querySelectorAll('[data-buka]').forEach(function (b) {
b.addEventListener('click', function () { document.getElementById(b.dataset.buka).showModal(); });
});
document.querySelectorAll('[data-tutup]').forEach(function (b) {
b.addEventListener('click', function () { b.closest('dialog').close(); });
});
document.querySelectorAll('dialog').forEach(function (d) {
d.addEventListener('click', function (e) { if (e.target === d) { d.close(); } });
});

var dialogStatus = document.getElementById('dialog-status');
document.querySelectorAll('[data-status]').forEach(function (b) {
b.addEventListener('click', function () {
var aktif = b.dataset.aktif === '1';
dialogStatus.querySelector('form').action = b.dataset.action;
dialogStatus.querySelector('[data-judul]').textContent = (aktif ? 'Nonaktifkan' : 'Aktifkan') + ' UMKM?';
dialogStatus.querySelector('[data-isi]').textContent = aktif
? b.dataset.nama + ' dan seluruh produknya tidak akan tampil di katalog sampai diaktifkan kembali.'
: b.dataset.nama + ' akan kembali tampil di katalog.';
dialogStatus.querySelector('[data-tombol]').textContent = aktif ? 'Nonaktifkan' : 'Aktifkan';
dialogStatus.showModal();
});
});

var dialogHapus = document.getElementById('dialog-hapus');
document.querySelectorAll('[data-hapus]').forEach(function (b) {
b.addEventListener('click', function () {
dialogHapus.querySelector('form').action = b.dataset.action;
dialogHapus.querySelector('[data-nama]').textContent = b.dataset.nama;
dialogHapus.showModal();
});
});
</script>

@if ($errors->any() && old('_form') === 'tambah')
<script>document.getElementById('dialog-tambah').showModal();</script>
@endif
@endsection