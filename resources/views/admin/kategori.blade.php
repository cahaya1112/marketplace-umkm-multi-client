@extends('layouts.dasbor')
@section('title', 'Kategori')

@section('content')
@php
$inp = 'h-12 w-full rounded-xl border bg-transparent px-4 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30';
@endphp

<div class="flex flex-wrap items-start justify-between gap-4">
<div>
<h1 class="text-2xl font-bold">Kategori</h1>
<p class="text-sm text-gray-500">Kelola kategori produk</p>
</div>
<button type="button" data-buka="dialog-tambah" class="flex items-center gap-2 rounded-lg bg-forest px-5 py-2.5 text-xs font-medium text-cream hover:bg-forestdark">
<x-gi name="plus" class="h-4 w-4" />Tambah Kategori
</button>
</div>

@if (session('sukses'))
<div class="mt-5 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('sukses') }}</div>
@endif
@if (session('galat'))
<div class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('galat') }}</div>
@endif

<div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
@forelse ($kategori as $k)
<div class="flex items-center justify-between gap-3 rounded-xl border border-[#E0D6BC] bg-white p-3 shadow-sm">
<div class="flex min-w-0 items-center gap-3">
<span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#F6EADB] text-tan"><x-gi name="tag" class="h-5 w-5" /></span>
<div class="min-w-0">
<div class="truncate text-[15px] font-semibold">{{ $k->nama }}</div>
<div class="flex items-center gap-1 text-[11px] text-gray-500"><x-gi name="box" class="h-3 w-3" />{{ $k->jumlah_produk }} produk</div>
</div>
</div>
<div class="flex shrink-0 items-center gap-1">
<button type="button" data-edit data-nama="{{ $k->nama }}" data-action="{{ route('admin.kategori.update', ['kategori' => $k->id_kategori]) }}" class="rounded-md p-2 text-ink hover:bg-[#F3ECD6]" aria-label="Ubah {{ $k->nama }}"><x-gi name="pencil" class="h-4 w-4" /></button>
<button type="button" data-hapus data-nama="{{ $k->nama }}" data-action="{{ route('admin.kategori.destroy', ['kategori' => $k->id_kategori]) }}" class="rounded-md p-2 text-[#E8694A] hover:bg-[#F3ECD6]" aria-label="Hapus {{ $k->nama }}"><x-gi name="trash" class="h-4 w-4" /></button>
</div>
</div>
@empty
<div class="col-span-full rounded-xl border border-[#E0D6BC] bg-white px-6 py-12 text-center text-xs text-gray-500">Belum ada kategori. Klik "Tambah Kategori" untuk menambahkan.</div>
@endforelse
</div>

{{-- POPUP TAMBAH KATEGORI --}}
<dialog id="dialog-tambah" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<div class="relative p-7">
<button type="button" data-tutup class="absolute right-5 top-5 text-gray-600 hover:text-ink" aria-label="Tutup"><x-gi name="x" class="h-5 w-5" /></button>
<h2 class="text-xl font-bold">Tambah Kategori</h2>

<form method="POST" action="{{ route('admin.kategori.store') }}" class="mt-6">
@csrf
<label for="nama-tambah" class="mb-2 block text-sm">Nama Kategori</label>
<input id="nama-tambah" type="text" name="nama" value="{{ old('_form') === 'tambah' ? old('nama') : '' }}" placeholder="Anyaman" required autocomplete="off" class="{{ $inp }} {{ $errors->tambah->has('nama') ? 'border-red-400' : 'border-forest' }}">
@if ($errors->tambah->has('nama'))<p class="mt-1 text-xs text-red-600">{{ $errors->tambah->first('nama') }}</p>@endif
<input type="hidden" name="_form" value="tambah">

<div class="mt-5 flex justify-end gap-3">
<button type="button" data-tutup class="rounded-xl border border-[#E0D6BC] px-6 py-3 text-sm hover:bg-white/50">Batal</button>
<button type="submit" class="rounded-xl bg-forest px-7 py-3 text-sm font-semibold text-cream hover:bg-forestdark">Simpan</button>
</div>
</form>
</div>
</dialog>

{{-- POPUP UBAH KATEGORI --}}
<dialog id="dialog-edit" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<div class="relative p-7">
<button type="button" data-tutup class="absolute right-5 top-5 text-gray-600 hover:text-ink" aria-label="Tutup"><x-gi name="x" class="h-5 w-5" /></button>
<h2 class="text-xl font-bold">Ubah Kategori</h2>

<form method="POST" action="#" class="mt-6">
@csrf
@method('PUT')
<label for="nama-edit" class="mb-2 block text-sm">Nama Kategori</label>
<input id="nama-edit" type="text" name="nama" value="{{ old('_form') === 'edit' ? old('nama') : '' }}" required autocomplete="off" class="{{ $inp }} {{ $errors->edit->has('nama') ? 'border-red-400' : 'border-forest' }}">
@if ($errors->edit->has('nama'))<p class="mt-1 text-xs text-red-600">{{ $errors->edit->first('nama') }}</p>@endif
<input type="hidden" name="_form" value="edit">
<input type="hidden" name="_id" value="{{ old('_id') }}">

<div class="mt-5 flex justify-end gap-3">
<button type="button" data-tutup class="rounded-xl border border-[#E0D6BC] px-6 py-3 text-sm hover:bg-white/50">Batal</button>
<button type="submit" class="rounded-xl bg-forest px-7 py-3 text-sm font-semibold text-cream hover:bg-forestdark">Simpan</button>
</div>
</form>
</div>
</dialog>

{{-- POPUP KONFIRMASI HAPUS --}}
<dialog id="dialog-hapus" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<form method="POST" action="#" class="p-8">
@csrf
@method('DELETE')
<h2 class="text-lg font-bold">Hapus Kategori?</h2>
<p class="mt-2 text-sm text-gray-600">Kategori <span data-nama class="font-semibold"></span> akan dihapus. Kategori yang masih dipakai produk tidak dapat dihapus.</p>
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

var dialogEdit = document.getElementById('dialog-edit');
document.querySelectorAll('[data-edit]').forEach(function (b) {
b.addEventListener('click', function () {
var id = b.dataset.action.split('/').pop();
dialogEdit.querySelector('form').action = b.dataset.action;
dialogEdit.querySelector('[name=_id]').value = id;
dialogEdit.querySelector('[name=nama]').value = b.dataset.nama;
dialogEdit.showModal();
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

@if ($errors->tambah->any())
<script>document.getElementById('dialog-tambah').showModal();</script>
@endif
@if ($errors->edit->any() && old('_id'))
<script>
dialogEdit.querySelector('form').action = @js(route('admin.kategori.update', ['kategori' => old('_id')]));
dialogEdit.showModal();
</script>
@endif
@endsection