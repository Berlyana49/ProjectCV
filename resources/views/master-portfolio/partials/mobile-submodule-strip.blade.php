<div class="lg:hidden border-b border-[#E2E8F0] bg-white px-4 py-2.5 flex items-center gap-2 overflow-x-auto"
     aria-label="Navigasi cepat submodul aktif">
    @foreach ($sidebarCategories as $cat)
        @if ($cat['is_implemented'] && $cat['url'])
            @php $isActive = $cat['slug'] === $activeSubmoduleSlug; @endphp
            <a href="{{ $cat['url'] }}"
               @if ($isActive) aria-current="page" @endif
               class="inline-flex min-h-9 shrink-0 items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold whitespace-nowrap transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] {{ $isActive ? 'border-[#2563EB] bg-[#EFF6FF] text-[#1D4ED8]' : 'border-[#CBD5E1] bg-white text-[#334155] hover:bg-slate-50' }}">
                <span>{{ $cat['number'] }}. {{ $cat['name'] }}</span>
                <span class="tabular-nums opacity-75">({{ $cat['count'] }})</span>
            </a>
        @endif
    @endforeach
</div>
