@extends('layouts.dasbor')
@section('title', 'Pengguna Admin UMKM')

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4">
<div>
<h1 class="text-2xl font-bold">Pengguna Admin UMKM</h1>
<p class="text-sm text-gray-500">Kelola akun admin UMKM</p>
</div>
<button type="button" data-buka="dialog-tambah" class="flex items-center gap-2 rounded-lg bg-forest px-5 py-2.5 text-xs font-medium text-cream hover:bg-forestdark">
<x-gi name="plus" class="h-4 w-4" />Tambah Pengguna Admin UMKM
</button>
</div>

@if (session('sukses'))
<div class="mt-5 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('sukses') }}</div>
@endif
@if (session('galat'))
<div class="mt-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('galat') }}</div>
@endif

<div class="mt-5 overflow-hidden rounded-xl border border-[#E0D6BC] bg-white shadow-sm">
<div class="overflow-x-auto">
<table class="w-full text-left text-sm">
<thead class="bg-[#EFE9DD] text-xs text-gray-500">
<tr>
<th class="px-6 py-3 font-medium">Nama</th>
<th class="px-6 py-3 font-medium">Email</th>
<th class="px-6 py-3 font-medium">Telepon</th>
<th class="px-6 py-3 font-medium">UMKM</th>
<th class="px-6 py-3 text-center font-medium">Aksi</th>
</tr>
</thead>
<tbody>
@forelse ($admin as $a)
<tr class="border-t border-[#E0D6BC]">
<td class="px-6 py-4 font-medium">{{ $a->nama }}</td>
<td class="px-6 py-4 text-gray-500">{{ $a->email }}</td>
<td class="px-6 py-4 text-gray-500">{{ $a->nomor_telepon ?: '-' }}</td>
<td class="px-6 py-4">
@if ($a->umkm)
<span class="flex items-center gap-1.5"><x-gi name="store" class="h-3.5 w-3.5 text-forest" />{{ $a->umkm }}</span>
@else
<span class="text-[11px] text-gray-500">Belum ada UMKM</span>
@endif
</td>
<td class="px-6 py-4 text-center">
<button type="button" data-hapus="{{ $a->nama }}" data-action="{{ route('admin.pengguna.destroy', ['pengguna' => $a->id_pengguna]) }}" class="text-[#E8694A] hover:opacity-70" aria-label="Hapus {{ $a->nama }}">
<x-gi name="trash" class="h-4 w-4" />
</button>
</td>
</tr>
@empty
<tr>
<td colspan="5" class="px-6 py-10 text-center text-xs text-gray-500">Belum ada pengguna admin UMKM.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>

<div class="mt-4">{{ $admin->links() }}</div>

{{-- POPUP TAMBAH --}}
<dialog id="dialog-tambah" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<div class="relative p-8">
<button type="button" data-tutup class="absolute right-5 top-5 text-gray-600 hover:text-ink" aria-label="Tutup"><x-gi name="x" class="h-5 w-5" /></button>
<h2 class="text-xl font-bold">Tambah Pengguna Admin UMKM</h2>
<p class="mt-1 text-sm text-gray-500">Akun ini akan dapat login sebagai Admin UMKM.</p>

<form method="POST" action="{{ route('admin.pengguna.store') }}" class="mt-6 space-y-4">
@csrf
<input type="hidden" name="_form" value="tambah">

<div>
<label for="nama" class="mb-1.5 block text-sm">Nama</label>
<input id="nama" type="text" name="nama" value="{{ old('nama') }}" required autocomplete="off" class="h-12 w-full rounded-xl border bg-transparent px-4 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30 {{ $errors->has('nama') ? 'border-red-400' : 'border-[#E0D6BC]' }}">
@error('nama')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
<label for="email" class="mb-1.5 block text-sm">Email</label>
<input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="off" class="h-12 w-full rounded-xl border bg-transparent px-4 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30 {{ $errors->has('email') ? 'border-red-400' : 'border-[#E0D6BC]' }}">
@error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
<label for="kata_sandi" class="mb-1.5 block text-sm">Kata Sandi</label>
<input id="kata_sandi" type="password" name="kata_sandi" required autocomplete="new-password" class="h-12 w-full rounded-xl border bg-transparent px-4 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30 {{ $errors->has('kata_sandi') ? 'border-red-400' : 'border-[#E0D6BC]' }}">
@error('kata_sandi')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div>
<label for="nomor_telepon" class="mb-1.5 block text-sm">Nomor Telepon</label>
<input id="nomor_telepon" type="tel" name="nomor_telepon" value="{{ old('nomor_telepon') }}" autocomplete="off" class="h-12 w-full rounded-xl border bg-transparent px-4 text-sm outline-none focus:border-forest focus:ring-2 focus:ring-forest/30 {{ $errors->has('nomor_telepon') ? 'border-red-400' : 'border-[#E0D6BC]' }}">
@error('nomor_telepon')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>

<div class="flex justify-end gap-3 pt-2">
<button type="button" data-tutup class="rounded-xl border border-[#E0D6BC] px-6 py-3 text-sm hover:bg-white/50">Batal</button>
<button type="submit" class="rounded-xl bg-forest px-7 py-3 text-sm font-semibold text-cream hover:bg-forestdark">Tambah</button>
</div>
</form>
</div>
</dialog>

{{-- POPUP KONFIRMASI HAPUS --}}
<dialog id="dialog-hapus" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl border border-[#E0D6BC] bg-cream p-0 shadow-xl backdrop:bg-black/40">
<form method="POST" action="#" class="p-8">
@csrf
@method('DELETE')
<h2 class="text-lg font-bold">Hapus Pengguna Admin UMKM?</h2>
<p class="mt-2 text-sm text-gray-600">Akun <span data-nama class="font-semibold"></span> akan dihapus dan tidak dapat login lagi.</p>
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
var dialogHapus = document.getElementById('dialog-hapus');
document.querySelectorAll('[data-hapus]').forEach(function (b) {
b.addEventListener('click', function () {
dialogHapus.querySelector('form').action = b.dataset.action;
dialogHapus.querySelector('[data-nama]').textContent = b.dataset.hapus;
dialogHapus.showModal();
});
});
</script>

@if ($errors->any() && old('_form') === 'tambah')
<script>document.getElementById('dialog-tambah').showModal();</script>
@endif
@endsection