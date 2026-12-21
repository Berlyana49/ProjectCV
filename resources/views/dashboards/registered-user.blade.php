@extends('layouts.workspace', [
    'activeNav' => 'dashboard',
    'displayName' => $displayName,
    'roleLabel' => 'Registered User',
    'searchAction' => route('dashboard.user'),
    'searchPlaceholder' => 'Cari portofolio, CV, atau dokumen...',
    'searchValue' => $search,
])

@section('title', 'Portfolio Overview — PortoCV')

@section('content')
    {{-- Page Heading --}}
    <div>
        <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Portfolio Overview</h1>
        <p class="mt-0.5 text-[12.5px] text-[#64748B]">
            Ringkasan master portofolio, jumlah versi CV, status publikasi, dan pintasan tindakan utama.
        </p>
    </div>

    {{-- 4 Summary KPI Cards --}}
    <section aria-label="Ringkasan Portofolio" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <p class="text-[11.5px] font-medium text-[#64748B]">{{ $stat['label'] }}</p>
                <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $stat['value'] }}</p>
                <p class="mt-2 text-[11px] text-[#64748B]">{{ $stat['caption'] }}</p>
            </div>
        @endforeach
    </section>

    {{-- Distribusi Portofolio + Quick Actions --}}
    <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 sm:p-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-[14px] font-bold text-[#132C46]">Distribusi Portofolio</h2>
            <p class="text-[11.5px] text-[#64748B]">6 kategori utama dari 128 total record</p>
        </div>

        <div class="mt-5 space-y-3" role="list" aria-label="Distribusi kategori portofolio">
            @foreach ($distribution as $bar)
                @php
                    $barPercent = $distributionMax > 0 ? round(($bar['count'] / $distributionMax) * 100, 1) : 0;
                @endphp
                <div role="listitem" class="grid grid-cols-[96px_1fr] items-center gap-3 sm:grid-cols-[110px_1fr]">
                    <span class="text-[12px] font-medium text-[#334155]">{{ $bar['label'] }}</span>
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-4.5 rounded-full transition-all duration-300"
                             style="width: calc((100% - 36px) * {{ $barPercent / 100 }}); min-width: 24px; background-color: {{ $bar['color'] }};"
                             aria-hidden="true"></div>
                        <span class="text-[12px] font-bold text-[#132C46] tabular-nums shrink-0">{{ $bar['count'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-7">
            <h3 class="text-[12.5px] font-bold text-[#132C46]">Quick Actions</h3>
            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                <a href="{{ route('master-portfolio.index') }}"
                   class="inline-flex w-full items-center justify-center rounded-lg bg-[#2B77C5] px-5 py-3 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2">
                    + Tambah Portofolio
                </a>
                <a href="{{ route('cv.builder', ['new' => 1, 'step' => 1]) }}"
                   class="inline-flex w-full items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-5 py-3 text-[12.5px] font-semibold text-[#132C46] shadow-2xs transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2">
                    + Buat CV Baru
                </a>
            </div>
        </div>
    </section>

    {{-- Bottom 2-Column Grid: CV Terakhir Diperbarui + Aktivitas Terbaru --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.85fr)_minmax(290px,1fr)] items-start">
        {{-- Left: CV Terakhir Diperbarui --}}
        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-[14px] font-bold text-[#132C46]">CV Terakhir Diperbarui</h2>
                <a href="{{ route('cv.my-cvs') }}"
                   class="text-[12px] font-semibold text-[#2B77C5] transition hover:text-[#1D5CA0] hover:underline">
                    Kelola My CVs
                </a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse ($recentCvs as $cv)
                    <a href="{{ $cv['href'] }}"
                       class="flex items-center justify-between gap-4 rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] px-4 py-3.5 transition hover:border-[#CBD5E1] hover:bg-[#F3F6FA]">
                        <div class="min-w-0">
                            <p class="truncate text-[13px] font-bold text-[#132C46]">{{ $cv['title'] }}</p>
                            <p class="mt-0.5 truncate text-[11.5px] text-[#64748B]">
                                {{ $cv['template'] }} · {{ $cv['updated_at'] }}
                            </p>
                        </div>
                        @if ($cv['status'] === 'published')
                            <span class="inline-flex shrink-0 items-center justify-center rounded-md bg-[#E3F5EB] px-3 py-1 text-[11px] font-semibold text-[#15803D]">
                                {{ $cv['status_label'] }}
                            </span>
                        @else
                            <span class="inline-flex shrink-0 items-center justify-center rounded-md bg-[#EEF2F6] px-3.5 py-1 text-[11px] font-semibold text-[#334155]">
                                {{ $cv['status_label'] }}
                            </span>
                        @endif
                    </a>
                @empty
                    <div class="rounded-lg border border-dashed border-[#CBD5E1] px-4 py-8 text-center text-[12px] text-[#64748B]">
                        Tidak ada CV yang cocok dengan pencarian Anda.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Right: Aktivitas Terbaru --}}
        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <h2 class="text-[14px] font-bold text-[#132C46]">Aktivitas Terbaru</h2>

            <ul class="mt-4 space-y-4">
                @forelse ($recentActivities as $activity)
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-[2px]"
                              style="background-color: {{ $activity['dot_color'] }};"
                              aria-hidden="true"></span>
                        <div class="min-w-0">
                            <p class="text-[12.5px] font-medium leading-snug text-[#132C46]">
                                {{ $activity['description'] }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-[#64748B]">
                                {{ $activity['meta'] }}
                            </p>
                        </div>
                    </li>
                @empty
                    <li class="py-4 text-center text-[12px] text-[#64748B]">
                        Tidak ada aktivitas yang cocok dengan pencarian Anda.
                    </li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
