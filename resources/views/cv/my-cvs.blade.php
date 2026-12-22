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
            ['key' => 'total', 'label' => 'Total Versi CV', 'value' => $stats['total_versions'], 'caption' => 'Konfigurasi independen'],
            ['key' => 'published', 'label' => 'CV Published', 'value' => $stats['published_count'], 'caption' => 'Tautan publik aktif'],
            ['key' => 'draft', 'label' => 'Draft Aktif', 'value' => $stats['draft_count'], 'caption' => 'Dapat dilanjutkan di Builder'],
            ['key' => 'snapshots', 'label' => 'Snapshot Tersimpan', 'value' => $stats['snapshot_count'], 'caption' => 'Riwayat versi terlindungi'],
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
                                <p class="mt-1 text-3xl font-bold tabular-nums text-[#0F172A]" data-stat="{{ $card['key'] }}">{{ $card['value'] }}</p>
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
                                            data-label="{{ $tab['label'] }}"
                                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                            class="cv-filter-tab rounded-md border px-3 py-1.5 text-[12px] font-semibold transition cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#3A6BB3]/40 {{ $loop->first ? 'border-[#1F3350] bg-[#1F3350] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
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
                                <tbody id="cv-table-body" class="divide-y divide-slate-100">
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
                                                <a href="{{ route('cv.preview', ['template' => $cv['template_slug']]) }}" target="_blank" rel="noopener noreferrer" class="hover:underline">PDF</a>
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

    {{-- Modal: Rename CV --}}
    <div id="modal-rename-cv" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-rename-title">
        <div class="absolute inset-0 bg-slate-900/50" data-close-modal="modal-rename-cv"></div>
        <div class="relative w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-xl">
            <h2 id="modal-rename-title" class="text-base font-bold text-[#0F172A]">Ubah Nama CV</h2>
            <p class="mt-1 text-xs text-slate-500">Perubahan nama tidak mengubah ID unik maupun riwayat snapshot versi CV ini.</p>
            <form id="form-rename-cv" class="mt-4 space-y-4">
                <div>
                    <label for="rename-cv-input" class="block text-xs font-semibold text-slate-700">Nama CV Baru</label>
                    <input type="text"
                           id="rename-cv-input"
                           required
                           maxlength="120"
                           class="mt-1.5 h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                </div>
                <div class="flex items-center justify-end gap-2">
                    <button type="button" data-close-modal="modal-rename-cv"
                            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-[#2B77C5] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2264A8] cursor-pointer">
                        Simpan Nama
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Riwayat Versi (Snapshot) --}}
    <div id="modal-snapshots-cv" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-snapshots-title">
        <div class="absolute inset-0 bg-slate-900/50" data-close-modal="modal-snapshots-cv"></div>
        <div class="relative w-full max-w-xl rounded-xl border border-slate-200 bg-white p-5 shadow-xl">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="modal-snapshots-title" class="text-base font-bold text-[#0F172A]">Riwayat Versi (Snapshot)</h2>
                    <p id="modal-snapshots-subtitle" class="mt-0.5 text-xs text-slate-500"></p>
                </div>
                <button type="button" data-close-modal="modal-snapshots-cv"
                        aria-label="Tutup modal riwayat"
                        class="rounded-md px-2 py-1 text-xs font-semibold text-slate-500 hover:bg-slate-100 cursor-pointer">
                    Tutup
                </button>
            </div>
            <div id="modal-snapshots-list" class="mt-4 overflow-y-auto space-y-2" style="max-height: 70vh;"></div>
        </div>
    </div>

    {{-- Modal: Konfirmasi Hapus CV --}}
    <div id="modal-delete-cv" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
        <div class="absolute inset-0 bg-slate-900/50" data-close-modal="modal-delete-cv"></div>
        <div class="relative w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-xl">
            <h2 id="modal-delete-title" class="text-base font-bold text-[#0F172A]">Hapus CV Permanen?</h2>
            <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2.5 text-xs leading-relaxed text-red-700">
                CV <strong id="modal-delete-name" class="font-semibold"></strong> beserta seluruh data draft dan riwayat snapshot-nya akan <strong>dihapus permanen</strong> dari browser ini. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-4 flex items-center justify-end gap-2">
                <button type="button" data-close-modal="modal-delete-cv"
                        class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="button" id="confirm-delete-cv-btn"
                        class="rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700 cursor-pointer">
                    Hapus Permanen
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('cv.partials.cv-storage-script')
    <script>
        window.__MY_CVS_INIT__ = {{ \Illuminate\Support\Js::from([
            'dummyCvs' => $cvs,
            'defaultBuilderSkeleton' => $defaultBuilderSkeleton,
            'builderBaseUrl' => url('/cv/builder'),
            'previewBaseUrl' => url('/cv/preview'),
            'publicBaseUrl' => url('/cv'),
            'baselineSnapshots' => (int) $stats['snapshot_count'],
        ]) }};
    </script>
    <script>
        (function () {
            const init = window.__MY_CVS_INIT__;
            const store = window.CvStorage;
            const tbody = document.getElementById('cv-table-body');
            const tabs = Array.from(document.querySelectorAll('.cv-filter-tab'));
            const searchInput = document.getElementById('cv-search');
            const activeClasses = ['border-[#1F3350]', 'bg-[#1F3350]', 'text-white'];
            const idleClasses = ['border-slate-200', 'bg-white', 'text-slate-700', 'hover:bg-slate-50'];

            let activeFilter = 'all';
            let activeRenameTarget = null;
            let activeDeleteTarget = null;
            let activeSnapshotTarget = null;

            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[c]));

            function buildDummyItems() {
                const hidden = new Set(store.readHiddenDummies());
                const overrides = store.readDummyOverrides();

                return (init.dummyCvs || [])
                    .filter((cv) => !hidden.has(String(cv.id)))
                    .map((cv) => {
                        const ov = overrides[String(cv.id)] || {};
                        const status = store.normalizeStatus(ov.status || cv.status);
                        const title = ov.title || cv.title;
                        const slug = cv.public_slug || store.slugify(title);
                        const dummyDraft = store.clone(init.defaultBuilderSkeleton || {});
                        dummyDraft.template = cv.template_slug || 'corporate';
                        dummyDraft.meta = {
                            id: null,
                            title,
                            purpose: cv.headline || '',
                            language: 'Indonesia',
                            publicSlug: slug,
                            slugManual: true,
                            version: ov.version || cv.version || 'v1.0',
                            status,
                            statusLabel: status,
                            isNew: false,
                        };
                        dummyDraft.personal = {
                            ...(dummyDraft.personal || {}),
                            headline: cv.headline || dummyDraft.personal?.headline || '',
                        };

                        return {
                            id: String(cv.id),
                            is_dummy: true,
                            title,
                            headline: cv.headline,
                            template: cv.template_slug || 'corporate',
                            slug,
                            public_url: cv.public_url || `portocv.id/cv/${slug}`,
                            status,
                            version: ov.version || cv.version || 'v1.0',
                            needs_sync: Boolean(cv.needs_sync),
                            sync_count: Number(cv.sync_count || 0),
                            updated_at: ov.updated_at || null,
                            published_at: status === 'Published' ? (ov.published_at || null) : null,
                            draft_data: dummyDraft,
                            published_data: null,
                            snapshots: [],
                        };
                    });
            }

            function getAllItems() {
                const saved = store.readList().map((item) => ({
                    ...item,
                    is_dummy: false,
                    public_url: `portocv.id/cv/${item.slug || store.slugify(item.title)}`,
                    needs_sync: false,
                    sync_count: 0,
                }));
                const dummies = buildDummyItems();
                return [...saved, ...dummies];
            }

            function findAnyItem(id, isDummy) {
                return getAllItems().find((entry) => String(entry.id) === String(id) && Boolean(entry.is_dummy) === Boolean(isDummy)) || null;
            }

            function updateStatsAndTabs(allItems) {
                const total = allItems.length;
                const published = allItems.filter((i) => i.status === 'Published').length;
                const draft = allItems.filter((i) => i.status === 'Draft').length;
                const archived = allItems.filter((i) => i.status === 'Archived').length;

                const savedSnapshots = allItems
                    .filter((i) => !i.is_dummy)
                    .reduce((acc, i) => acc + (Array.isArray(i.snapshots) ? i.snapshots.length : 0), 0);
                const hiddenDummyCount = store.readHiddenDummies().length;
                const totalSnapshots = savedSnapshots + Math.max(0, Number(init.baselineSnapshots || 14) - hiddenDummyCount);

                const statMap = {
                    total,
                    published,
                    draft,
                    snapshots: totalSnapshots,
                };
                Object.entries(statMap).forEach(([key, value]) => {
                    const el = document.querySelector(`[data-stat="${key}"]`);
                    if (el) el.textContent = String(value);
                });

                const countMap = { all: total, published, draft, archived };
                tabs.forEach((tab) => {
                    const key = tab.dataset.filter;
                    const label = tab.dataset.label || key;
                    tab.textContent = `${label} (${countMap[key] ?? 0})`;
                });
            }

            function renderStatusBadge(status) {
                if (status === 'Published') {
                    return '<span class="inline-flex min-w-20 justify-center rounded bg-[#E3F4E6] px-2.5 py-1 text-[11px] font-semibold text-[#2F7A3D]">Published</span>';
                }
                if (status === 'Archived') {
                    return '<span class="inline-flex min-w-20 justify-center rounded bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Arsip</span>';
                }
                return '<span class="inline-flex min-w-20 justify-center rounded bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Draft</span>';
            }

            function renderSubline(item, unpublished) {
                const headline = esc(item.headline || 'Draft CV');
                if (item.status === 'Published') {
                    const pubUrl = item.is_dummy
                        ? `${init.publicBaseUrl}/${encodeURIComponent(item.slug)}`
                        : `${init.previewBaseUrl}/${encodeURIComponent(item.template)}?id=${encodeURIComponent(item.id)}&mode=published&previewKey=${encodeURIComponent(store.ACTIVE_DRAFT_KEY)}`;
                    const pendingPill = unpublished
                        ? ' <span class="mt-1 inline-flex items-center rounded border border-amber-200 bg-amber-50 px-1.5 py-0.5 text-[10px] font-semibold text-amber-800" style="margin-left: 0.25rem;">Ada perubahan belum dipublikasikan</span>'
                        : '';
                    return `${headline} · <a href="${pubUrl}" target="_blank" rel="noopener noreferrer" class="hover:text-[#3A6BB3] hover:underline">${esc(item.public_url)}</a>${pendingPill}`;
                }
                if (item.status === 'Archived') {
                    return `${headline} · <span>Diarsipkan (tidak tampil publik)</span>`;
                }
                if (item.needs_sync) {
                    return `${headline} · <span class="text-[#3A6BB3]">Pembaruan master tersedia (${item.sync_count} record)</span>`;
                }
                return `${headline} · <span>Privat (belum dipublikasikan)</span>`;
            }

            function renderActions(item, unpublished) {
                const dummyFlag = item.is_dummy ? '1' : '0';
                const editUrl = item.is_dummy
                    ? `${init.builderBaseUrl}?cv=${encodeURIComponent(item.id)}`
                    : `${init.builderBaseUrl}?resume=1&id=${encodeURIComponent(item.id)}`;
                const previewUrl = item.is_dummy
                    ? `${init.previewBaseUrl}/${encodeURIComponent(item.template)}`
                    : `${init.previewBaseUrl}/${encodeURIComponent(item.template)}?id=${encodeURIComponent(item.id)}&previewKey=${encodeURIComponent(store.ACTIVE_DRAFT_KEY)}`;
                const pdfUrl = item.is_dummy
                    ? `${init.previewBaseUrl}/${encodeURIComponent(item.template)}`
                    : `${init.previewBaseUrl}/${encodeURIComponent(item.template)}?id=${encodeURIComponent(item.id)}&previewKey=${encodeURIComponent(store.ACTIVE_DRAFT_KEY)}&print=1`;
                const snapCount = Array.isArray(item.snapshots) ? item.snapshots.length : 0;

                if (item.status === 'Archived') {
                    return `
                        <div class="flex flex-wrap items-center gap-1.5 text-[12px] font-semibold">
                            <button type="button" data-action="restore" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-[#2B77C5] hover:underline cursor-pointer">Pulihkan</button>
                            <span class="text-slate-300" aria-hidden="true">·</span>
                            <a href="${previewUrl}" target="_blank" rel="noopener noreferrer" class="text-[#3A6BB3] hover:underline">Preview</a>
                            <span class="text-slate-300" aria-hidden="true">·</span>
                            <button type="button" data-action="snapshots" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-slate-600 hover:underline cursor-pointer">Riwayat (${snapCount})</button>
                            <span class="text-slate-300" aria-hidden="true">·</span>
                            <button type="button" data-action="delete" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-red-600 hover:underline cursor-pointer">Hapus</button>
                        </div>`;
                }

                const publishControl = item.status === 'Published'
                    ? `${unpublished ? `<button type="button" data-action="publish" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-amber-700 hover:underline cursor-pointer">Republish</button><span class="text-slate-300" aria-hidden="true">·</span>` : ''}<button type="button" data-action="unpublish" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-slate-600 hover:underline cursor-pointer">Unpublish</button>`
                    : `<button type="button" data-action="publish" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-[#2F7A3D] hover:underline cursor-pointer">Publish</button>`;

                return `
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[12px] font-semibold">
                        <a href="${editUrl}" class="text-[#3A6BB3] hover:underline">Edit</a>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <button type="button" data-action="rename" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-slate-700 hover:underline cursor-pointer">Rename</button>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <a href="${previewUrl}" target="_blank" rel="noopener noreferrer" class="text-[#3A6BB3] hover:underline">Preview</a>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <a href="${pdfUrl}" target="_blank" rel="noopener noreferrer" class="text-[#3A6BB3] hover:underline">PDF</a>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <button type="button" data-action="duplicate" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-[#3A6BB3] hover:underline cursor-pointer">Duplikat</button>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <button type="button" data-action="snapshots" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-slate-600 hover:underline cursor-pointer">Riwayat (${snapCount})</button>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        ${publishControl}
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <button type="button" data-action="archive" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-amber-700 hover:underline cursor-pointer">Arsipkan</button>
                        <span class="text-slate-300" aria-hidden="true">·</span>
                        <button type="button" data-action="delete" data-id="${esc(item.id)}" data-dummy="${dummyFlag}" class="text-red-600 hover:underline cursor-pointer">Hapus</button>
                    </div>`;
            }

            function renderTable() {
                const allItems = getAllItems();
                updateStatsAndTabs(allItems);

                const query = (searchInput?.value || '').trim().toLowerCase();
                const filtered = allItems.filter((item) => {
                    const statusKey = item.status.toLowerCase();
                    const matchStatus = activeFilter === 'all' || statusKey === activeFilter;
                    const haystack = [item.title, item.headline, store.templateLabel(item.template), item.public_url, item.version].join(' ').toLowerCase();
                    const matchQuery = query === '' || haystack.includes(query);
                    return matchStatus && matchQuery;
                });

                if (filtered.length === 0) {
                    tbody.innerHTML = `
                        <tr id="cv-empty-row">
                            <td colspan="5" class="px-4 py-8 text-center text-[13px] text-slate-500">Tidak ada CV yang cocok dengan filter atau pencarian.</td>
                        </tr>`;
                    return;
                }

                tbody.innerHTML = filtered.map((item) => {
                    const unpublished = !item.is_dummy && store.hasUnpublishedChanges(item);
                    const updatedNote = item.updated_at ? `<span class="mt-0.5 block text-[11px] text-slate-400">Diperbarui ${esc(store.formatDateTime(item.updated_at))}</span>` : '';
                    return `
                        <tr class="cv-row odd:bg-white even:bg-slate-50/60 hover:bg-[#F3F6FB]"
                            data-status="${esc(item.status.toLowerCase())}">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-[#0F172A]">${esc(item.title)}</p>
                                <p class="mt-0.5 text-[12px] text-slate-500">${renderSubline(item, unpublished)}</p>
                                ${updatedNote}
                            </td>
                            <td class="px-4 py-3 text-slate-700">${esc(store.templateLabel(item.template))}</td>
                            <td class="px-4 py-3 font-semibold tabular-nums text-[#0F172A]">${esc(item.version)}</td>
                            <td class="px-4 py-3">${renderStatusBadge(item.status)}</td>
                            <td class="px-4 py-3">${renderActions(item, unpublished)}</td>
                        </tr>`;
                }).join('');
            }

            function openModal(id) {
                document.getElementById(id)?.classList.remove('hidden');
            }

            function closeModal(id) {
                document.getElementById(id)?.classList.add('hidden');
            }

            function openRenameModal(item) {
                activeRenameTarget = item;
                const input = document.getElementById('rename-cv-input');
                if (input) {
                    input.value = item.title;
                    setTimeout(() => {
                        input.focus();
                        input.select();
                    }, 20);
                }
                openModal('modal-rename-cv');
            }

            function openSnapshotsModal(item) {
                activeSnapshotTarget = item;
                const subtitle = document.getElementById('modal-snapshots-subtitle');
                const listEl = document.getElementById('modal-snapshots-list');
                if (subtitle) subtitle.textContent = `${item.title} (${store.templateLabel(item.template)} · ${item.version})`;

                if (listEl) {
                    if (item.is_dummy) {
                        listEl.innerHTML = `<div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-5 text-center text-xs text-slate-600">Versi ini adalah data contoh bawaan. Klik <strong>Edit</strong> lalu <strong>Simpan Snapshot</strong> di CV Builder (atau <strong>Duplikat</strong> terlebih dahulu) untuk membuat riwayat snapshot yang dapat dipulihkan.</div>`;
                    } else if (!Array.isArray(item.snapshots) || item.snapshots.length === 0) {
                        listEl.innerHTML = `<div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-5 text-center text-xs text-slate-600">Belum ada snapshot tersimpan untuk CV ini. Simpan snapshot dari Step 7 atau tombol <strong>Simpan Snapshot</strong> di CV Builder.</div>`;
                    } else {
                        listEl.innerHTML = item.snapshots.map((snap) => `
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-slate-200 bg-slate-50/70 px-3.5 py-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-[#0F172A]">${esc(snap.version)} <span class="font-normal text-slate-500">— ${esc(snap.note || 'Snapshot tersimpan')}</span></p>
                                    <p class="mt-0.5 text-[11px] text-slate-500">${esc(store.formatDateTime(snap.created_at))}</p>
                                </div>
                                <button type="button"
                                        data-restore-snap="${esc(snap.snapshot_id)}"
                                        class="rounded-md bg-indigo-600 px-3 py-1.5 text-[11px] font-semibold text-white hover:bg-indigo-700 cursor-pointer">
                                    Pulihkan Versi Ini
                                </button>
                            </div>`).join('');
                    }
                }
                openModal('modal-snapshots-cv');
            }

            function openDeleteModal(item) {
                activeDeleteTarget = item;
                const nameEl = document.getElementById('modal-delete-name');
                if (nameEl) nameEl.textContent = item.title;
                openModal('modal-delete-cv');
            }

            // Tab filter
            tabs.forEach((tab) => {
                tab.addEventListener('click', function () {
                    activeFilter = tab.dataset.filter;
                    tabs.forEach((other) => {
                        const isActive = other === tab;
                        other.setAttribute('aria-selected', String(isActive));
                        activeClasses.forEach((cls) => other.classList.toggle(cls, isActive));
                        idleClasses.forEach((cls) => other.classList.toggle(cls, !isActive));
                    });
                    renderTable();
                });
            });

            searchInput?.addEventListener('input', renderTable);

            // Action delegation pada tabel
            tbody.addEventListener('click', function (event) {
                const btn = event.target.closest('button[data-action]');
                if (!btn) return;
                const action = btn.dataset.action;
                const id = btn.dataset.id;
                const isDummy = btn.dataset.dummy === '1';
                const item = findAnyItem(id, isDummy);
                if (!item) return;

                if (action === 'rename') {
                    openRenameModal(item);
                } else if (action === 'duplicate') {
                    const copy = store.duplicateItem(item);
                    window.cvToast(`"${copy.title}" dibuat sebagai Draft independen.`);
                    renderTable();
                } else if (action === 'publish') {
                    if (isDummy) {
                        store.writeDummyOverride(id, { status: 'Published', published_at: new Date().toISOString(), updated_at: new Date().toISOString() });
                    } else {
                        store.publishItem(id);
                    }
                    window.cvToast(`"${item.title}" berhasil dipublikasikan.`);
                    renderTable();
                } else if (action === 'unpublish') {
                    if (isDummy) {
                        store.writeDummyOverride(id, { status: 'Draft', updated_at: new Date().toISOString() });
                    } else {
                        store.unpublishItem(id);
                    }
                    window.cvToast(`"${item.title}" dikembalikan ke status Draft.`);
                    renderTable();
                } else if (action === 'snapshots') {
                    openSnapshotsModal(item);
                } else if (action === 'archive') {
                    if (isDummy) {
                        store.writeDummyOverride(id, { status: 'Archived', updated_at: new Date().toISOString() });
                    } else {
                        store.archiveItem(id);
                    }
                    window.cvToast(`"${item.title}" dipindahkan ke tab Arsip.`);
                    renderTable();
                } else if (action === 'restore') {
                    if (isDummy) {
                        store.writeDummyOverride(id, { status: 'Draft', updated_at: new Date().toISOString() });
                    } else {
                        store.restoreArchivedItem(id);
                    }
                    window.cvToast(`"${item.title}" dipulihkan ke status Draft.`);
                    renderTable();
                } else if (action === 'delete') {
                    openDeleteModal(item);
                }
            });

            // Form Rename submit
            document.getElementById('form-rename-cv')?.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!activeRenameTarget) return;
                const input = document.getElementById('rename-cv-input');
                const newTitle = (input?.value || '').trim();
                if (!newTitle) return;

                if (activeRenameTarget.is_dummy) {
                    store.writeDummyOverride(activeRenameTarget.id, { title: newTitle, updated_at: new Date().toISOString() });
                } else {
                    store.renameItem(activeRenameTarget.id, newTitle);
                }
                closeModal('modal-rename-cv');
                activeRenameTarget = null;
                window.cvToast(`Nama CV diubah menjadi "${newTitle}".`);
                renderTable();
            });

            // Restore snapshot inside modal
            document.getElementById('modal-snapshots-list')?.addEventListener('click', function (event) {
                const btn = event.target.closest('button[data-restore-snap]');
                if (!btn || !activeSnapshotTarget || activeSnapshotTarget.is_dummy) return;
                const result = store.restoreSnapshot(activeSnapshotTarget.id, btn.dataset.restoreSnap);
                if (result) {
                    store.setActiveDraft(result.item.draft_data);
                    closeModal('modal-snapshots-cv');
                    window.cvToast(`Versi ${result.snapshot.version} dipulihkan ke draft "${result.item.title}".`);
                    renderTable();
                }
            });

            // Delete confirmation
            document.getElementById('confirm-delete-cv-btn')?.addEventListener('click', function () {
                if (!activeDeleteTarget) return;
                const title = activeDeleteTarget.title;
                if (activeDeleteTarget.is_dummy) {
                    store.hideDummy(activeDeleteTarget.id);
                } else {
                    store.removeById(activeDeleteTarget.id);
                }
                closeModal('modal-delete-cv');
                activeDeleteTarget = null;
                window.cvToast(`"${title}" berhasil dihapus permanen.`);
                renderTable();
            });

            // Close modal triggers
            document.querySelectorAll('[data-close-modal]').forEach((el) => {
                el.addEventListener('click', () => closeModal(el.dataset.closeModal));
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    ['modal-rename-cv', 'modal-snapshots-cv', 'modal-delete-cv'].forEach(closeModal);
                }
            });

            // Sinkron antar tab browser
            window.addEventListener('storage', function (event) {
                if (
                    event.key === store.LIST_KEY ||
                    event.key === store.HIDDEN_DUMMY_KEY ||
                    event.key === store.DUMMY_OVERRIDES_KEY
                ) {
                    renderTable();
                }
            });

            const sidebar = document.getElementById('mobile-sidebar');
            document.getElementById('open-sidebar')?.addEventListener('click', () => sidebar.classList.remove('hidden'));
            sidebar?.querySelector('[data-close-sidebar]')?.addEventListener('click', () => sidebar.classList.add('hidden'));

            renderTable();
        })();
    </script>
@endpush
