@php
    $induk = $pengguna->isPembeli()
        ? 'layouts.pelanggan'
        : ($pengguna->isAdminUmkm() ? 'catalog::kelola.layout' : 'catalog::profil.layout-admin');
    $input = 'w-full rounded-xl border border-[#D2A874]/60 bg-white px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#3E5D3C]';
    $labelPeran = $pengguna->isPembeli() ? 'Pembeli' : ($pengguna->isAdminUmkm() ? 'Admin UMKM' : 'Super Admin');
    $fotoUrl = $pengguna->foto_profil ? asset('storage/' . $pengguna->foto_profil) : null;
    $inisial = mb_strtoupper(mb_substr($pengguna->nama, 0, 1));
    $bioSekarang = old('bio', $pengguna->bio);
    $jk = old('jenis_kelamin', $pengguna->jenis_kelamin);
@endphp
@extends($induk)

@section('title', 'Profil Saya')

@section('content')
<div class="max-w-5xl {{ $pengguna->isPembeli() ? 'mx-auto' : '' }}">
    <h1 class="text-3xl font-bold">Profil Saya</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Kelola informasi pribadi dan kontak akun kamu.</p>

    @if (session('sukses'))
        <div class="mb-4 rounded-xl bg-emerald-100 px-4 py-3 text-sm text-emerald-800">{{ session('sukses') }}</div>
    @endif

    <div class="flex flex-col gap-6 md:flex-row">
        @include('catalog::profil.partials.nav')

        <div class="min-w-0 flex-1">
            <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data"
                  class="rounded-2xl bg-white p-6 shadow-sm">
                @csrf
                @method('PUT')

                <h2 class="text-lg font-semibold">Profil Saya</h2>
                <p class="mb-5 text-sm text-slate-500">Peran: {{ $labelPeran }}
                    @if ($pengguna->isAdminUmkm() && $pengguna->umkm) | UMKM: {{ $pengguna->umkm->nama }} @endif
                </p>

                <div class="grid gap-8 md:grid-cols-3">
                    <div class="space-y-5 md:col-span-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium">Nama</label>
                            <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" class="{{ $input }}">
                            @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Bio</label>
                            <textarea name="bio" id="bio" rows="3" maxlength="300" class="{{ $input }}"
                                      placeholder="Ceritakan sedikit tentang kamu">{{ $bioSekarang }}</textarea>
                            <p class="mt-1 text-right text-xs text-slate-500"><span id="bio-hitung">{{ mb_strlen((string) $bioSekarang) }}</span>/300</p>
                            @error('bio') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <span class="mb-1 block text-sm font-medium">Jenis kelamin</span>
                            <div class="flex gap-6 text-sm">
                                <label class="flex items-center gap-2"><input type="radio" name="jenis_kelamin" value="L" @checked($jk === 'L')> Laki-laki</label>
                                <label class="flex items-center gap-2"><input type="radio" name="jenis_kelamin" value="P" @checked($jk === 'P')> Perempuan</label>
                            </div>
                            @error('jenis_kelamin') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium">Tanggal lahir</label>
                                <input type="date" name="tanggal_lahir" max="{{ now()->subDay()->format('Y-m-d') }}"
                                       value="{{ old('tanggal_lahir', $pengguna->tanggal_lahir) }}" class="{{ $input }}">
                                @error('tanggal_lahir') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium">Nomor handphone</label>
                                <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $pengguna->nomor_telepon) }}" class="{{ $input }}">
                                @error('nomor_telepon') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium">Email</label>
                            <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="{{ $input }}">
                            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Foto profil --}}
                    <div class="flex flex-col items-center gap-3">
                        <div class="h-32 w-32 overflow-hidden rounded-full bg-[#E3D9BF]">
                            <img id="foto-img" src="{{ $fotoUrl ?? '' }}" alt="Foto profil" class="h-full w-full object-cover {{ $fotoUrl ? '' : 'hidden' }}">
                            <div id="foto-inisial" class="flex h-full w-full items-center justify-center text-4xl font-bold text-[#3E5D3C] {{ $fotoUrl ? 'hidden' : '' }}">{{ $inisial }}</div>
                        </div>

                        <input type="file" name="foto" id="foto" accept="image/png,image/jpeg" class="hidden">
                        <label for="foto" class="cursor-pointer rounded-xl border border-[#D2A874] px-4 py-2 text-sm font-medium hover:bg-[#F9ECCD]">Pilih Foto</label>

                        @if ($fotoUrl)
                            <button type="submit" form="form-hapus-foto" class="text-xs font-medium text-red-500 hover:underline"
                                    onclick="return confirm('Hapus foto profil?')">Hapus foto</button>
                        @endif

                        <p class="text-center text-xs text-slate-500">Ukuran maksimal 2 MB.<br>Format JPG atau PNG.</p>
                        @error('foto') <p class="text-center text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="mt-6 rounded-xl bg-[#3E5D3C] px-6 py-2 text-sm font-semibold text-white">Simpan</button>
            </form>

            <form id="form-hapus-foto" method="POST" action="{{ route('profil.foto.hapus') }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        var bio = document.getElementById('bio');
        var hitung = document.getElementById('bio-hitung');
        bio.addEventListener('input', function () { hitung.textContent = bio.value.length; });

        var berkas = document.getElementById('foto');
        berkas.addEventListener('change', function (e) {
            var f = e.target.files[0];
            if (!f) { return; }
            var pembaca = new FileReader();
            pembaca.onload = function (ev) {
                var img = document.getElementById('foto-img');
                img.src = ev.target.result;
                img.classList.remove('hidden');
                document.getElementById('foto-inisial').classList.add('hidden');
            };
            pembaca.readAsDataURL(f);
        });
    })();
</script>
@endsection