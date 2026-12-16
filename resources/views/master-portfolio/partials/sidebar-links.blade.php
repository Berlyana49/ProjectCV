<p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-300/80 mb-2">
    Master Portfolio
</p>
<ul class="space-y-1.5" role="list">
    <li>
        <a href="{{ route('master-portfolio.profile.edit') }}"
           aria-current="page"
           class="flex min-h-11 items-center gap-3 rounded-lg bg-[#2563EB] px-3 py-2.5 text-sm font-semibold text-white shadow-xs transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            <span>Data Diri</span>
        </a>
    </li>

    @php
        $upcomingSections = [
            'Pendidikan',
            'Pengalaman Kerja',
            'Skill & Kompetensi',
            'Sertifikasi',
        ];
    @endphp

    @foreach ($upcomingSections as $sectionName)
        <li>
            <span class="flex min-h-11 items-center justify-between gap-2 rounded-lg px-3 py-2.5 text-sm text-slate-300/75 cursor-not-allowed"
                  aria-disabled="true"
                  title="Modul {{ $sectionName }} akan dikerjakan pada tahap berikutnya">
                <span class="truncate">{{ $sectionName }}</span>
                <span class="shrink-0 rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-medium text-slate-200/85">
                    Tahap berikut
                </span>
            </span>
        </li>
    @endforeach
</ul>
