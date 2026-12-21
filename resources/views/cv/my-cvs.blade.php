@extends('layouts.cv-app')

@section('title', 'My CVs & Versi Publikasi — PortoCV')
@section('body_class', 'min-h-dvh bg-[#F4F6FA] text-[#0F172A] antialiased')

@section('body')
    @php
        $tabs = [
            ['key' => 'all', 'label' => 'Semua', 'count' => $stats['total_versions']],
            ['key' => 'published', 'label' => 'Published', 'count' => $stats['published_count']],
            ['key' => 'draft', 'label' => 'Draft', 'count' => $stats['draft_count']],
            ['key' => 'archived', 'label' => 'Arsip', 'count' => $stats['archived_count']],
        ];

        $statCards = [
            ['label' => 'Total Versi CV', 'value' => $stats['total_versions'], 'caption' => 'Konfigurasi independen'],
            ['label' => 'CV Published', 'value' => $stats['published_count'], 'caption' => 'Tautan publik aktif'],
            ['label' => 'Draft Aktif', 'value' => $stats['draft_count'], 'caption' => 'Dapat dilanjutkan di Builder'],
            ['label' => 'Snapshot Tersimpan', 'value' => $stats['snapshot_count'], 'caption' => 'Riwayat versi terlindungi'],
        ];
    @endphp

    <div class="min-h-dvh lg:flex">
        {{-- Sidebar Utama PortoCV --}}
        <div class="hidden lg:flex lg:shrink-0">
            <div class="sticky top-0 h-dvh">
                @include('cv.partials.projectcv-sidebar', [
                    'activeMenu' => 'my-cvs',
                    'footerName' => $currentUser['name'],
                    'footerSubtitle' => $currentUser['role_label'],
                ])
            </div>
        </div>

        {{-- Sidebar Mobile (drawer) --}}
        <div id="mobile-sidebar" class="fixed inset-0 z-40 hidden lg:hidden">
            <div class="absolute inset-0 bg-slate-900/50" data-close-sidebar></div>
            <div class="relative h-full w-60 shadow-xl">
                @include('cv.partials.projectcv-sidebar', [
                    'activeMenu' => 'my-cvs',
                    'footerName' => $currentUser['name'],
                    'footerSubtitle' => $currentUser['role_label'],
                ])
            </div>
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 border-b border-[#E5EBF2] bg-white px-4 py-3 sm:px-8">
                <div class="mx-auto flex max-w-[1160px] flex-wrap items-center justify-between gap-3">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <button type="button"
                                id="open-sidebar"
                                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#E2E8F0] text-slate-600 lg:hidden cursor-pointer"
                                aria-label="Buka menu navigasi">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>

                        <label class="relative w-full sm:max-w-[360px]">
                            <span class="sr-only">Cari CV</span>
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#94A3B8]" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <input type="search"
                                   id="cv-search"
                                   placeholder="Cari portofolio, CV, atau dokumen..."
                                   class="w-full rounded-lg border border-[#E2E8F0] bg-[#F5F7FA] pl-9 pr-3 py-2 text-[12px] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </label>
                    </div>

                    <div class="ml-auto flex items-center gap-3">
                        <span class="hidden sm:inline-flex rounded-md bg-[#EBF2FA] px-2.5 py-1 text-[11px] font-semibold text-[#1E3A5F]">{{ $currentUser['role_label'] }}</span>
                        <span class="hidden md:inline text-[12px] font-semibold text-[#132C46]">{{ $currentUser['name'] }}</span>
                    </div>
                </div>
            </header>

            <main id="main-content" class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-6xl space-y-4">
                    {{-- Header Halaman --}}
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-[#0F172A]">My CVs &amp; Versi Publikasi</h1>
                            <p class="mt-1 text-[13px] text-slate-500">Kelola multi-versi CV independen, snapshot riwayat, ekspor PDF, dan kontrol tautan publik.</p>
                        </div>
                        <a href="{{ route('cv.builder', ['new' => 1, 'step' => 1]) }}"
                           class="inline-flex h-10 shrink-0 items-center justify-center gap-1.5 rounded-md bg-[#3A6BB3] px-4 text-[13px] font-semibold text-white shadow-sm transition hover:bg-[#2F5C9F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#3A6BB3]/40">
                            <span aria-hidden="true">+</span> Buat CV Baru
                        </a>
                    </div>

                    {{-- Kartu Statistik --}}
                    <section aria-label="Statistik CV" class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                        @foreach ($statCards as $card)
                            <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-xs">
                                <p class="text-[12px] font-medium text-slate-600">{{ $card['label'] }}</p>
                                <p class="mt-1 text-3xl font-bold tabular-nums text-[#0F172A]">{{ $card['value'] }}</p>
                                <p class="mt-1 text-[11px] text-slate-500">{{ $card['caption'] }}</p>
                            </div>
                        @endforeach
                    </section>

                    {{-- Alur Status Versi CV --}}
                    <section aria-labelledby="status-flow-title" class="rounded-lg border border-slate-200 bg-white p-4 shadow-xs">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                            <h2 id="status-flow-title" class="text-[14px] font-bold text-[#0F172A]">Alur Status Versi CV</h2>
                            <p class="text-[11px] text-slate-500">Perubahan draft tidak otomatis mengubah versi publik hingga republish eksplisit.</p>
                        </div>
                        <ol class="mt-3 grid gap-3 sm:grid-cols-3">
                            @foreach ($statusFlow as $flow)
                                <li class="rounded-md border px-3 py-2.5 {{ $flow['is_highlighted'] ? 'border-[#1F3350] bg-[#1F3350] text-white' : 'border-[#C9D5E8] bg-[#EEF2F9] text-[#0F172A]' }}">
                                    <p class="text-[13px] font-semibold">{{ $flow['step'] }}</p>
                                    <p class="text-[11px] {{ $flow['is_highlighted'] ? 'text-slate-200' : 'text-slate-500' }}">{{ $flow['description'] }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    {{-- Tabel Daftar CV --}}
                    <section aria-labelledby="cv-list-title" class="rounded-lg border border-slate-200 bg-white p-4 shadow-xs">
                        <h2 id="cv-list-title" class="sr-only">Daftar Versi CV</h2>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter status CV">
                                @foreach ($tabs as $tab)
                                    <button type="button"
                                            role="tab"
                                            data-filter="{{ $tab['key'] }}"
                                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                            class="cv-filter-tab rounded-md border px-3 py-1.5 text-[12px] font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#3A6BB3]/40 {{ $loop->first ? 'border-[#1F3350] bg-[#1F3350] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                                        {{ $tab['label'] }} ({{ $tab['count'] }})
                                    </button>
                                @endforeach
                            </div>
                            <p class="text-[11px] text-slate-500">Duplikasi menghasilkan versi independen</p>
                        </div>

                        <div class="mt-3 overflow-x-auto rounded-md border border-slate-200">
                            <table class="w-full min-w-[760px] text-left text-[13px]">
                                <thead class="bg-[#1F3350] text-white">
                                    <tr>
                                        <th scope="col" class="px-4 py-2.5 text-[12px] font-semibold">Nama CV &amp; Headline</th>
                                        <th scope="col" class="px-4 py-2.5 text-[12px] font-semibold">Template</th>
                                        <th scope="col" class="px-4 py-2.5 text-[12px] font-semibold">Versi</th>
                                        <th scope="col" class="px-4 py-2.5 text-[12px] font-semibold">Status</th>
                                        <th scope="col" class="px-4 py-2.5 text-[12px] font-semibold">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($cvs as $cv)
                                        @php
                                            $searchText = strtolower(implode(' ', array_filter([$cv['title'], $cv['headline'], $cv['template_name'], $cv['public_url'], $cv['version']])));
                                            $editUrl = route('cv.builder', ['cv' => $cv['id']]);
                                        @endphp
                                        <tr class="cv-row odd:bg-white even:bg-slate-50/60 hover:bg-[#F3F6FB]"
                                            data-status="{{ $cv['status'] }}"
                                            data-search="{{ $searchText }}">
                                            <td class="px-4 py-3">
                                                <p class="font-semibold text-[#0F172A]">{{ $cv['title'] }}</p>
                                                <p class="mt-0.5 text-[12px] text-slate-500">
                                                    {{ $cv['headline'] }} ·
                                                    @if ($cv['status'] === 'published' && $cv['public_slug'])
                                                        <a href="{{ route('cv.public', ['slug' => $cv['public_slug']]) }}"
                                                           target="_blank"
                                                           rel="noopener noreferrer"
                                                           class="hover:text-[#3A6BB3] hover:underline">{{ $cv['public_url'] }}</a>
                                                    @elseif ($cv['needs_sync'])
                                                        <span class="text-[#3A6BB3]">Pembaruan master tersedia ({{ $cv['sync_count'] }} record)</span>
                                                    @elseif ($cv['status'] === 'archived')
                                                        <span>Diarsipkan (tidak tampil publik)</span>
                                                    @else
                                                        <span>Privat (belum dipublikasikan)</span>
                                                    @endif
                                                </p>
                                            </td>
                                            <td class="px-4 py-3 text-slate-700">{{ $cv['template_name'] }}</td>
                                            <td class="px-4 py-3 font-semibold tabular-nums text-[#0F172A]">{{ $cv['version'] }}</td>
                                            <td class="px-4 py-3">
                                                @if ($cv['status'] === 'published')
                                                    <span class="inline-flex min-w-20 justify-center rounded bg-[#E3F4E6] px-2.5 py-1 text-[11px] font-semibold text-[#2F7A3D]">Published</span>
                                                @elseif ($cv['status'] === 'archived')
                                                    <span class="inline-flex min-w-20 justify-center rounded bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Arsip</span>
                                                @else
                                                    <span class="inline-flex min-w-20 justify-center rounded bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Draft</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-[12px] font-semibold text-[#3A6BB3]">
                                                <a href="{{ $editUrl }}" class="hover:underline">Edit</a>
                                                <span class="text-slate-400" aria-hidden="true">·</span>
                                                @if ($cv['needs_sync'])
                                                    <button type="button" class="hover:underline cursor-pointer" data-toast="Sinkronisasi {{ $cv['sync_count'] }} record master ke {{ $cv['title'] }} (dummy).">Sinkron</button>
                                                @else
                                                    <button type="button" class="hover:underline cursor-pointer" data-toast="{{ $cv['title'] }} diduplikasi sebagai versi baru (dummy).">Duplikat</button>
                                                @endif
                                                <span class="text-slate-400" aria-hidden="true">·</span>
                                                @if ($cv['status'] === 'draft')
                                                    <button type="button" class="hover:underline cursor-pointer" data-toast="{{ $cv['title'] }} siap dipublikasikan (dummy).">Publish</button>
                                                @else
                                                    <a href="{{ route('cv.preview', ['template' => $cv['template_slug']]) }}"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       class="hover:underline">PDF</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr id="cv-empty-row" class="hidden">
                                        <td colspan="5" class="px-4 py-8 text-center text-[13px] text-slate-500">Tidak ada CV yang cocok dengan filter atau pencarian.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const tabs = Array.from(document.querySelectorAll('.cv-filter-tab'));
            const rows = Array.from(document.querySelectorAll('.cv-row'));
            const emptyRow = document.getElementById('cv-empty-row');
            const searchInput = document.getElementById('cv-search');
            const activeClasses = ['border-[#1F3350]', 'bg-[#1F3350]', 'text-white'];
            const idleClasses = ['border-slate-200', 'bg-white', 'text-slate-700', 'hover:bg-slate-50'];
            let activeFilter = 'all';

            function applyFilters() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const matchesStatus = activeFilter === 'all' || row.dataset.status === activeFilter;
                    const matchesSearch = query === '' || row.dataset.search.includes(query);
                    const isVisible = matchesStatus && matchesSearch;
                    row.classList.toggle('hidden', !isVisible);
                    if (isVisible) visibleCount++;
                });

                emptyRow.classList.toggle('hidden', visibleCount > 0);
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    activeFilter = tab.dataset.filter;
                    tabs.forEach(function (other) {
                        const isActive = other === tab;
                        other.setAttribute('aria-selected', String(isActive));
                        activeClasses.forEach((cls) => other.classList.toggle(cls, isActive));
                        idleClasses.forEach((cls) => other.classList.toggle(cls, !isActive));
                    });
                    applyFilters();
                });
            });

            searchInput?.addEventListener('input', applyFilters);

            document.querySelectorAll('[data-toast]').forEach(function (button) {
                button.addEventListener('click', function () {
                    window.cvToast(button.dataset.toast);
                });
            });

            const sidebar = document.getElementById('mobile-sidebar');
            document.getElementById('open-sidebar')?.addEventListener('click', () => sidebar.classList.remove('hidden'));
            sidebar?.querySelector('[data-close-sidebar]')?.addEventListener('click', () => sidebar.classList.add('hidden'));
        })();
    </script>
@endpush
