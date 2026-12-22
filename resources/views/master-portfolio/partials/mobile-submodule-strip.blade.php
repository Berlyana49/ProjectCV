<div class="lg:hidden rounded-xl border border-[#E2E8F0] bg-white px-3 py-2.5 flex items-center gap-2 overflow-x-auto shadow-[0_1px_2px_rgba(15,23,42,0.03)]"
     aria-label="Navigasi cepat submodul aktif">
    @foreach ($sidebarCategories as $cat)
        @if ($cat['is_implemented'] && $cat['url'])
            @php $isActive = $cat['slug'] === $activeSubmoduleSlug; @endphp
            <a href="{{ $cat['url'] }}"
               @if ($isActive) aria-current="page" @endif
               class="inline-flex min-h-8 shrink-0 items-center gap-1.5 rounded-md px-3 py-1 text-[11.5px] font-semibold whitespace-nowrap transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] {{ $isActive ? 'mp-submodule-active bg-[#EBF2FA] text-[#132C46] font-bold' : 'border border-[#E2E8F0] bg-white text-[#334155] hover:bg-slate-50' }}">
                <span>{{ $cat['name'] }}</span>
                <span class="tabular-nums text-[11px] opacity-75">{{ $cat['count'] }}</span>
            </a>
        @endif
    @endforeach
</div>
