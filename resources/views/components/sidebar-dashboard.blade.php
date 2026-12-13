@props(['menu' => [], 'brandSub' => 'Marketplace UMKM'])
<aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-[#F8F3E7] px-3 py-5 md:flex">
    <div class="mb-6 flex items-center gap-3 px-2">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-forest text-base font-bold text-white">M</span>
        <div class="min-w-0"><div class="text-[13px] font-semibold leading-tight">Marketplace UMKM</div><div class="truncate text-[11px] text-gray-500">{{ $brandSub }}</div></div>
    </div>
    <nav class="flex-1 overflow-y-auto">
        @foreach ($menu as $m)
            <a href="{{ $m['href'] }}" @if(!empty($m['active'])) aria-current="page" @endif class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] transition {{ !empty($m['active']) ? 'bg-forest text-cream shadow' : 'text-ink/80 hover:bg-white/70' }}">
                <x-gi :name="$m['icon']" class="h-4 w-4" />
                <span class="flex-1">{{ $m['label'] }}</span>
                @if (!empty($m['badge']))<span class="rounded-full bg-[#E8694A] px-1.5 text-[10px] font-semibold text-white">{{ $m['badge'] }}</span>@endif
            </a>
        @endforeach
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="border-t border-black/10 pt-3">@csrf
        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] text-[#E8694A] hover:bg-white/60"><x-gi name="logout" class="h-4 w-4" />Keluar</button>
    </form>
</aside>
<header class="flex items-center justify-between bg-[#F8F3E7] px-4 py-3 md:hidden">
    <div><div class="text-sm font-semibold">Marketplace UMKM</div><div class="text-[11px] text-gray-500">{{ $brandSub }}</div></div>
    <details class="relative"><summary class="cursor-pointer list-none rounded-lg border border-[#D2A874] px-3 py-2 text-sm">Menu</summary>
        <nav class="absolute right-0 z-50 mt-2 max-h-[70vh] w-64 overflow-y-auto rounded-xl border bg-white p-2 shadow-xl">
            @foreach ($menu as $m)<a href="{{ $m['href'] }}" class="mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm {{ !empty($m['active']) ? 'bg-forest text-white' : 'text-ink hover:bg-[#F8F3E7]' }}"><x-gi :name="$m['icon']" class="h-4 w-4" />{{ $m['label'] }}</a>@endforeach
            <form method="POST" action="{{ route('logout') }}" class="border-t pt-2">@csrf<button class="w-full rounded-lg px-3 py-2 text-left text-sm text-red-600">Keluar</button></form>
        </nav>
    </details>
</header>
