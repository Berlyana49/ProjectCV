@extends('layouts.workspace', [
    'activeNav' => 'activity-history',
    'displayName' => $displayName,
    'searchAction' => route('activity-history.index'),
    'searchPlaceholder' => 'Cari aktivitas, versi CV, atau nama dokumen...',
    'searchValue' => $search,
])

@section('title', 'Activity History & Audit Log — PortoCV')

@section('search_hidden_inputs')
    @if ($activeTab !== 'all')
        <input type="hidden" name="module" value="{{ $activeTab }}">
    @endif
@endsection

@section('content')
    {{-- Page Heading & Export CSV Button --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Activity History &amp; Audit Log</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Catatan kronologis perubahan Master Portfolio, snapshot CV, ekspor PDF, dan publikasi tautan.
            </p>
        </div>

        <a href="{{ route('activity-history.export', array_filter(['module' => $activeTab !== 'all' ? $activeTab : null, 'q' => $search !== '' ? $search : null])) }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12.5px] font-semibold text-[#132C46] shadow-2xs transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Ekspor Log CSV</span>
        </a>
    </div>

    {{-- Module Filter Bar --}}
    <section class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-3 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter modul aktivitas">
                @foreach ($tabs as $slug => $label)
                    @php
                        $isActive = $activeTab === $slug;
                        $tabUrl = route('activity-history.index', array_filter([
                            'module' => $slug !== 'all' ? $slug : null,
                            'q' => $search !== '' ? $search : null,
                        ]));
                    @endphp
                    <a href="{{ $tabUrl }}"
                       class="inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition {{ $isActive ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                        {{ $label }}@if ($slug === 'all') ({{ $totalCount }})@endif
                    </a>
                @endforeach
            </div>

            <p class="text-[11.5px] text-[#64748B] whitespace-nowrap">
                Periode: 30 Hari Terakhir
            </p>
        </div>
    </section>

    {{-- Main 2-Column Layout: Table + 30-Day Summary --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1fr_290px] items-start">
        {{-- Left: Activity Log Table --}}
        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
            <h2 class="text-[14px] font-bold text-[#132C46]">Riwayat Log Aktivitas</h2>

            <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
                <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                    <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">Waktu</th>
                            <th scope="col" class="px-4 py-3">Deskripsi Aktivitas</th>
                            <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Modul</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                        @forelse ($logs as $log)
                            <tr class="transition hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3.5 text-[11.5px] text-[#64748B] whitespace-nowrap tabular-nums">
                                    {{ $log['time'] }}
                                </td>
                                <td class="px-4 py-3.5 text-[#1E293B]">
                                    {{ $log['description'] }}
                                </td>
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    <span class="inline-flex min-w-[116px] items-center justify-center rounded-md px-3 py-1 text-[11px] font-semibold {{ $log['badge_class'] }}">
                                        {{ $log['module'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-10 text-center text-xs text-[#64748B]">
                                    Tidak ada catatan aktivitas yang sesuai dengan filter atau pencarian Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Right: 30-Day Summary & Audit Trail Notice --}}
        <aside class="space-y-4">
            <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <h2 class="text-[14px] font-bold text-[#132C46]">Ringkasan 30 Hari</h2>

                <dl class="mt-4 divide-y divide-[#EEF2F6] text-[12.5px]">
                    @foreach ($summary as $metric)
                        <div class="flex items-center justify-between py-2.5 first:pt-0 last:pb-0">
                            <dt class="text-[#334155]">{{ $metric['label'] }}</dt>
                            <dd class="font-bold text-[#132C46] tabular-nums">{{ $metric['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            <div class="rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-4 py-3.5">
                <p class="border-l-[3px] border-[#132C46] pl-3 text-[11.5px] leading-relaxed text-[#1E3A5F]">
                    <strong class="font-semibold">Audit Trail:</strong>
                    Setiap aksi ekspor PDF dan publikasi mencatat versi snapshot CV secara otomatis untuk menjamin ketertelusuran dokumen.
                </p>
            </div>
        </aside>
    </div>
@endsection
