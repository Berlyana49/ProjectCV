<p class="px-2.5 text-[11px] font-bold uppercase tracking-wider text-[#64748B] mb-2.5">
    17 Submodul Kategori
</p>

<ul class="space-y-1" role="list">
    @foreach ($sidebarCategories as $cat)
        @php
            $isActive = $cat['slug'] === $activeSubmoduleSlug;
        @endphp
        <li>
            @if ($cat['is_implemented'] && $cat['url'])
                <a href="{{ $cat['url'] }}"
                   @if ($isActive) aria-current="page" @endif
                   class="flex min-h-9 items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-xs transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] {{ $isActive ? 'bg-[#EFF6FF] text-[#1D4ED8] border border-[#BFDBFE] font-semibold shadow-2xs' : 'text-[#334155] font-medium hover:bg-slate-100/80 hover:text-[#0F172A]' }}">
                    <span class="truncate">{{ $cat['number'] }}. {{ $cat['name'] }}</span>
                    <span class="shrink-0 tabular-nums text-[11px] {{ $isActive ? 'text-[#2563EB] font-bold' : 'text-[#64748B]' }}">
                        ({{ $cat['count'] }})
                    </span>
                </a>
            @else
                <span class="flex min-h-8 items-center justify-between gap-2 rounded-lg px-2.5 py-1 text-xs text-[#94A3B8] cursor-not-allowed"
                      aria-disabled="true"
                      title="Submodul {{ $cat['name'] }} belum diaktifkan pada tahap ini">
                    <span class="truncate">{{ $cat['number'] }}. {{ $cat['name'] }}</span>
                    <span class="shrink-0 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-[#94A3B8]">
                        Segera
                    </span>
                </span>
            @endif
        </li>
    @endforeach
</ul>
