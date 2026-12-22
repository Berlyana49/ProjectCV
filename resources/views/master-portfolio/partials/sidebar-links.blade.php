@php
    $primarySlugs = [
        'personal-profile',
        'education',
        'work-experience',
        'teaching-experience',
        'training-speaking',
        'project-experience',
        'research',
        'scientific-publications',
        'certifications',
        'skills-competencies',
        'awards-achievements',
        'intellectual-property',
    ];

    $primaryItems = [];
    $extraItems = [];

    foreach ($sidebarCategories as $cat) {
        if (in_array($cat['slug'], $primarySlugs, true)) {
            $primaryItems[] = $cat;
        } else {
            $extraItems[] = $cat;
        }
    }
@endphp

<p class="px-2.5 pb-2.5 text-[10.5px] font-bold uppercase tracking-[0.04em] text-[#64748B]">
    17 Submodul Data
</p>

<ul class="space-y-0.5" role="list">
    @foreach ($primaryItems as $cat)
        @php
            $isActive = $cat['slug'] === $activeSubmoduleSlug;
        @endphp
        <li>
            @if ($cat['is_implemented'] && $cat['url'])
                <a href="{{ $cat['url'] }}"
                   @if ($isActive) aria-current="page" @endif
                   class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-[12px] transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] {{ $isActive ? 'mp-submodule-active bg-[#EBF2FA] text-[#132C46] font-bold' : 'text-[#334155] font-medium hover:bg-slate-50 hover:text-[#132C46]' }}">
                    <span class="truncate">{{ $cat['name'] }}</span>
                    <span class="shrink-0 tabular-nums text-[11.5px] {{ $isActive ? 'text-[#132C46] font-bold' : 'text-[#64748B]' }}">
                        {{ $cat['count'] }}
                    </span>
                </a>
            @else
                <span class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-[12px] font-medium text-[#64748B] cursor-default select-none"
                      aria-disabled="true"
                      title="Submodul {{ $cat['name'] }} segera hadir">
                    <span class="truncate">{{ str_replace(' / HKI', '', $cat['name']) }}</span>
                    <span class="shrink-0 tabular-nums text-[11.5px] text-[#94A3B8]">
                        {{ $cat['count'] }}
                    </span>
                </span>
            @endif
        </li>
    @endforeach
</ul>

@if ($extraItems !== [])
    <details class="mt-2.5 border-t border-[#EEF2F6] pt-2.5 group">
        <summary class="cursor-pointer list-none px-2.5 py-1 text-[11px] leading-relaxed text-[#64748B] hover:text-[#132C46] select-none">
            + {{ count($extraItems) }} Submodul Lainnya (Community, Organization, Business, References, Custom)
        </summary>
        <ul class="mt-1.5 space-y-0.5" role="list">
            @foreach ($extraItems as $cat)
                <li>
                    <span class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-[11.5px] font-medium text-[#64748B] cursor-default select-none"
                          aria-disabled="true"
                          title="Submodul {{ $cat['name'] }} segera hadir">
                        <span class="truncate">{{ $cat['name'] }}</span>
                        <span class="shrink-0 tabular-nums text-[11px] text-[#94A3B8]">{{ $cat['count'] }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </details>
@endif
