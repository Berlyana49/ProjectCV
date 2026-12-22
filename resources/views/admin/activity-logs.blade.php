@extends('layouts.admin', [
    'activeNav' => 'log-aktivitas',
    'searchAction' => route('admin.activity-logs'),
    'searchPlaceholder' => 'Cari aktor, aktivitas, atau IP address...',
    'searchValue' => $search,
])

@section('title', 'Log Aktivitas & Audit — PortoCV Admin')

@section('search_hidden_inputs')
    @if ($activeTab !== 'all')
        <input type="hidden" name="module" value="{{ $activeTab }}">
    @endif
@endsection

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Log Aktivitas &amp; Audit</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Jejak audit lintas platform untuk autentikasi, manajemen pengguna, template global, dan backup sistem.
            </p>
        </div>

        <a href="{{ route('admin.activity-logs.export', array_filter(['module' => $activeTab !== 'all' ? $activeTab : null, 'q' => $search !== '' ? $search : null])) }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12.5px] font-semibold text-[#132C46] shadow-2xs transition hover:bg-slate-50">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Ekspor Log CSV</span>
        </a>
    </div>

    <section class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-3 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter modul log admin">
                @foreach ($tabs as $slug => $label)
                    @php
                        $isActive = $activeTab === $slug;
                        $tabUrl = route('admin.activity-logs', array_filter([
                            'module' => $slug !== 'all' ? $slug : null,
                            'q' => $search !== '' ? $search : null,
                        ]));
                    @endphp
                    <a href="{{ $tabUrl }}"
                       class="inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition {{ $isActive ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <p class="text-[11.5px] text-[#64748B] whitespace-nowrap">Periode: 30 Hari Terakhir</p>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1fr_290px] items-start">
        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
            <h2 class="text-[14px] font-bold text-[#132C46]">Riwayat Audit Platform</h2>

            <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
                <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                    <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">Waktu</th>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">Aktor</th>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">Modul</th>
                            <th scope="col" class="px-4 py-3">Deskripsi Aktivitas</th>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                        @forelse ($logs as $row)
                            <tr class="transition hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3 text-[11.5px] text-[#64748B] whitespace-nowrap">{{ $row['time'] }}</td>
                                <td class="px-4 py-3 font-semibold text-[#132C46] whitespace-nowrap">{{ $row['actor'] }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="inline-flex rounded-md bg-[#EBF2FA] px-2.5 py-0.5 text-[11px] font-semibold text-[#1E3A5F]">{{ $row['module_label'] }}</span>
                                </td>
                                <td class="px-4 py-3 text-[#334155]">{{ $row['description'] }}</td>
                                <td class="px-4 py-3 text-[11.5px] text-[#64748B] whitespace-nowrap">{{ $row['ip'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-[12px] text-[#64748B]">
                                    Tidak ada log audit yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-3">
            <h2 class="text-[14px] font-bold text-[#132C46]">Ringkasan 30 Hari</h2>
            <div class="space-y-2.5">
                @foreach ($summary as $card)
                    <div class="flex items-center justify-between rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] px-3.5 py-3">
                        <span class="text-[12px] font-medium text-[#334155]">{{ $card['label'] }}</span>
                        <span class="text-[14px] font-bold text-[#132C46] tabular-nums">{{ $card['value'] }}</span>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>
@endsection
