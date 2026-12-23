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

    $hasActiveExtra = collect($extraItems)->contains(
        fn (array $cat): bool => $cat['slug'] === $activeSubmoduleSlug
    );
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
            <a href="{{ $cat['url'] }}"
               @if ($isActive) aria-current="page" @endif
               class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-[12px] transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] {{ $isActive ? 'mp-submodule-active bg-[#EBF2FA] text-[#132C46] font-bold' : 'text-[#334155] font-medium hover:bg-slate-50 hover:text-[#132C46]' }}">
                <span class="truncate">{{ str_replace(' / HKI', '', $cat['name']) }}</span>
                <span class="shrink-0 tabular-nums text-[11.5px] {{ $isActive ? 'text-[#132C46] font-bold' : 'text-[#64748B]' }}">
                    {{ $cat['count'] }}
                </span>
            </a>
        </li>
    @endforeach
</ul>

@if ($extraItems !== [])
    <details @if ($hasActiveExtra) open @endif class="mt-2.5 border-t border-[#EEF2F6] pt-2.5 group">
        <summary class="flex cursor-pointer list-none items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-[11px] font-medium leading-relaxed text-[#64748B] hover:bg-slate-50 hover:text-[#132C46] select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5]">
            <span>+ {{ count($extraItems) }} Submodul Lainnya (Community, Organization, Business, References, Custom)</span>
            <svg class="h-3.5 w-3.5 shrink-0 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
            </svg>
        </summary>
        <ul class="mt-1.5 space-y-0.5" role="list">
            @foreach ($extraItems as $cat)
                @php
                    $isActive = $cat['slug'] === $activeSubmoduleSlug;
                @endphp
                <li>
                    <a href="{{ $cat['url'] }}"
                       @if ($isActive) aria-current="page" @endif
                       class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-[11.5px] transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] {{ $isActive ? 'mp-submodule-active bg-[#EBF2FA] text-[#132C46] font-bold' : 'text-[#334155] font-medium hover:bg-slate-50 hover:text-[#132C46]' }}">
                        <span class="truncate">{{ $cat['name'] }}</span>
                        <span class="shrink-0 tabular-nums text-[11px] {{ $isActive ? 'text-[#132C46] font-bold' : 'text-[#64748B]' }}">
                            {{ $cat['count'] }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </details>
@endif
