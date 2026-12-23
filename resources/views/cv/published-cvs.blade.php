@extends('layouts.workspace', [
    'activeNav' => 'published-cvs',
    'searchAction' => route('published-cvs.index'),
    'searchPlaceholder' => 'Cari CV publik, slug /p/..., atau versi snapshot...',
    'searchValue' => $search,
])

@section('title', 'Published CVs — PortoCV')

@php
    $samplePublishedRows = [
        [
            'id' => 'pub-1',
            'title' => 'CV Akademik 2026',
            'slug' => 'asep-surahmat-akademik',
            'display_url' => 'portocv.id/p/asep-surahmat-akademik',
            'attachment_count' => 2,
            'updated_label' => '16 Des 2026',
            'meta_label' => 'portocv.id/p/asep-surahmat-akademik · 2 lampiran publik · Update 16 Des 2026',
            'template' => 'academic',
            'template_label' => 'Academic',
            'version' => 'v1.2',
            'next_version' => 'v1.3',
            'views' => 142,
            'status' => 'aktif',
        ],
        [
            'id' => 'pub-2',
            'title' => 'CV Professional Trainer',
            'slug' => 'asep-surahmat-trainer',
            'display_url' => 'portocv.id/p/asep-surahmat-trainer',
            'attachment_count' => 1,
            'updated_label' => '16 Des 2026',
            'meta_label' => 'portocv.id/p/asep-surahmat-trainer · 1 lampiran publik · Update 16 Des 2026',
            'template' => 'corporate',
            'template_label' => 'Corporate',
            'version' => 'v2.0',
            'next_version' => 'v2.1',
            'views' => 98,
            'status' => 'aktif',
        ],
        [
            'id' => 'pub-3',
            'title' => 'CV Konsultan IT Governance',
            'slug' => 'asep-surahmat-governance',
            'display_url' => 'portocv.id/p/asep-surahmat-governance',
            'attachment_count' => 0,
            'updated_label' => '15 Des 2026',
            'meta_label' => 'portocv.id/p/asep-surahmat-governance · Draft baru v1.1 siap republish',
            'template' => 'executive',
            'template_label' => 'Executive',
            'version' => 'v1.0',
            'next_version' => 'v1.1',
            'views' => 44,
            'status' => 'needs_sync',
        ],
        [
            'id' => 'pub-4',
            'title' => 'CV Technopreneur & Produk Digital',
            'slug' => 'asep-surahmat-technopreneur',
            'display_url' => 'portocv.id/p/asep-surahmat-technopreneur',
            'attachment_count' => 0,
            'updated_label' => '14 Des 2026',
            'meta_label' => 'portocv.id/p/asep-surahmat-technopreneur · 0 lampiran publik · Update 14 Des 2026',
            'template' => 'modern',
            'template_label' => 'Modern',
            'version' => 'v1.0',
            'next_version' => 'v1.1',
            'views' => 18,
            'status' => 'aktif',
        ],
        [
            'id' => 'pub-5',
            'title' => 'CV General Professional 2025',
            'slug' => 'asep-surahmat-general',
            'display_url' => 'portocv.id/p/asep-surahmat-general',
            'attachment_count' => 0,
            'updated_label' => '10 Des 2025',
            'meta_label' => 'portocv.id/p/asep-surahmat-general · Tautan dinonaktifkan oleh pemilik akun',
            'template' => 'ats-friendly',
            'template_label' => 'ATS',
            'version' => 'v1.0',
            'next_version' => 'v1.1',
            'views' => 0,
            'status' => 'nonaktif',
        ],
    ];

    $totalSnapshots = count($samplePublishedRows);
    $activeCount = count(array_filter($samplePublishedRows, static fn (array $r): bool => in_array($r['status'], ['aktif', 'needs_sync'], true)));
    $needsSyncCount = count(array_filter($samplePublishedRows, static fn (array $r): bool => $r['status'] === 'needs_sync'));
    $inactiveCount = count(array_filter($samplePublishedRows, static fn (array $r): bool => $r['status'] === 'nonaktif'));
    $totalViews = array_sum(array_column($samplePublishedRows, 'views'));
    $totalAttachments = array_sum(array_column($samplePublishedRows, 'attachment_count'));

    $initialTab = (string) request()->query('status', 'all');
    if (! in_array($initialTab, ['all', 'aktif', 'needs_sync', 'nonaktif'], true)) {
        $initialTab = 'all';
    }
@endphp

@section('content')
    {{-- Page Heading & Publish CTA --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Published CVs</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Kelola daftar CV yang ditayangkan ke publik, tautan /p/{slug}, versi snapshot, dan lampiran publik terpilih.
            </p>
        </div>

        <a href="{{ route('cv.my-cvs') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-[#2B77C5] px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
            </svg>
            <span>Publikasikan CV</span>
        </a>
    </div>

    {{-- 4 Summary KPI Cards --}}
    <section aria-label="Ringkasan Publikasi" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">CV Published Aktif</p>
            <p id="pub-stat-active" class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $activeCount }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Tautan publik aktif saat ini</p>
        </div>

        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Total Kunjungan Publik</p>
            <p id="pub-stat-views" class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $totalViews }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Akses tautan 30 hari terakhir</p>
        </div>

        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Snapshot Terpublikasi</p>
            <p id="pub-stat-snapshots" class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $totalSnapshots }}</p>
            <p id="pub-stat-snapshots-note" class="mt-2 text-[11px] text-[#64748B]">{{ $needsSyncCount }} CV memiliki draft baru siap sync</p>
        </div>

        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Lampiran Publik</p>
            <p id="pub-stat-attachments" class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $totalAttachments }} file</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Dipilih eksplisit dari Library</p>
        </div>
    </section>

    {{-- Filter Tabs + Published CVs Table --}}
    <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter status publikasi CV">
                <button type="button"
                        data-status-tab="all"
                        class="pub-tab inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition cursor-pointer {{ $initialTab === 'all' ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                    Semua Publikasi (<span id="pub-count-all">{{ $totalSnapshots }}</span>)
                </button>
                <button type="button"
                        data-status-tab="aktif"
                        class="pub-tab inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition cursor-pointer {{ $initialTab === 'aktif' ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                    Aktif (<span id="pub-count-aktif">{{ $activeCount }}</span>)
                </button>
                <button type="button"
                        data-status-tab="needs_sync"
                        class="pub-tab inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition cursor-pointer {{ $initialTab === 'needs_sync' ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                    Perlu Republish (<span id="pub-count-needs-sync">{{ $needsSyncCount }}</span>)
                </button>
                <button type="button"
                        data-status-tab="nonaktif"
                        class="pub-tab inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition cursor-pointer {{ $initialTab === 'nonaktif' ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                    Nonaktif (<span id="pub-count-nonaktif">{{ $inactiveCount }}</span>)
                </button>
            </div>

            <p class="text-[11px] text-[#64748B]">
                Ekspor PDF tidak otomatis menjadikan CV publik
            </p>
        </div>

        <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
            <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                    <tr>
                        <th scope="col" class="px-5 py-3">Nama CV &amp; Tautan Publik (/p/{slug})</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Template &amp; Versi</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Kunjungan</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Status Tayang</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Tindakan</th>
                    </tr>
                </thead>
                <tbody id="published-cvs-tbody" class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                    @foreach ($samplePublishedRows as $row)
                        @php
                            $badgeClass = match ($row['status']) {
                                'needs_sync' => 'bg-[#E8F1FD] text-[#2B77C5]',
                                'nonaktif' => 'bg-[#F1F5F9] text-[#334155]',
                                default => 'bg-[#E6F6EC] text-[#15803D]',
                            };
                            $badgeLabel = match ($row['status']) {
                                'needs_sync' => 'Perlu Sync',
                                'nonaktif' => 'Nonaktif',
                                default => 'Aktif',
                            };
                        @endphp
                        <tr class="transition hover:bg-[#F8FAFC]">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#132C46]">{{ $row['title'] }}</p>
                                <p class="mt-0.5 text-[11px] text-[#64748B]">{{ $row['meta_label'] }}</p>
                            </td>
                            <td class="px-4 py-4 text-[#334155] whitespace-nowrap">{{ $row['template_label'] }} · {{ $row['version'] }}</td>
                            <td class="px-4 py-4 text-[#334155] whitespace-nowrap tabular-nums">{{ $row['views'] }} views</td>
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex min-w-[78px] items-center justify-center rounded-md px-2.5 py-1 text-[11px] font-semibold {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-[12px] font-semibold">
                                @if ($row['status'] === 'needs_sync')
                                    <button type="button" data-action="republish" data-id="{{ $row['id'] }}" data-sample="1" class="text-[#2B77C5] hover:underline cursor-pointer">Republish</button>
                                    <span class="mx-1 text-[#94A3B8]">·</span>
                                    <button type="button" data-action="copy" data-copy-url="{{ url('/p/'.$row['slug']) }}" class="text-[#2B77C5] hover:underline cursor-pointer">Salin</button>
                                @elseif ($row['status'] === 'nonaktif')
                                    <button type="button" data-action="activate" data-id="{{ $row['id'] }}" data-sample="1" class="text-[#2B77C5] hover:underline cursor-pointer">Aktifkan</button>
                                    <span class="mx-1 text-[#94A3B8]">·</span>
                                    <a href="{{ route('cv.public.short', ['slug' => $row['slug']]) }}" target="_blank" rel="noopener noreferrer" class="text-[#2B77C5] hover:underline">Buka</a>
                                @else
                                    <button type="button" data-action="copy" data-copy-url="{{ url('/p/'.$row['slug']) }}" class="text-[#2B77C5] hover:underline cursor-pointer">Salin</button>
                                    <span class="mx-1 text-[#94A3B8]">·</span>
                                    <button type="button" data-action="unpublish" data-id="{{ $row['id'] }}" data-sample="1" class="text-[#2B77C5] hover:underline cursor-pointer">Unpublish</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Publication & Snapshot Policy Notice --}}
    <div class="rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-5 py-3.5">
        <p class="border-l-[3px] border-[#132C46] pl-3 text-[12px] text-[#1E3A5F]">
            <strong class="font-semibold">Aturan Publikasi &amp; Snapshot:</strong>
            Public URL hanya menampilkan snapshot CV yang dipilih dan tidak berubah saat draft diedit hingga Anda menekan Republish secara eksplisit. Tautan dapat dinonaktifkan kapan saja.
        </p>
    </div>

    <div id="pub-toast" role="status" class="pointer-events-none fixed bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-lg bg-[#132C46] px-4 py-2.5 text-xs font-medium text-white shadow-lg opacity-0 transition-opacity"></div>
@endsection

@push('scripts')
    @include('cv.partials.cv-storage-script')
    <script>
        (function () {
            const store = window.CvStorage;
            const tbodyEl = document.getElementById('published-cvs-tbody');
            const searchInput = document.getElementById('workspace-search');
            const tabButtons = document.querySelectorAll('.pub-tab');
            const SAMPLE_STATE_KEY = 'portocv_published_sample_states';
            const sampleRows = {{ \Illuminate\Support\Js::from($samplePublishedRows) }};
            const baseShortUrl = {{ \Illuminate\Support\Js::from(url('/p')) }};
            const basePreviewUrl = {{ \Illuminate\Support\Js::from(url('/cv/preview')) }};

            let activeTab = {{ \Illuminate\Support\Js::from($initialTab) }};

            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            function toast(msg) {
                const el = document.getElementById('pub-toast');
                if (!el) return;
                el.textContent = msg;
                el.classList.remove('opacity-0');
                clearTimeout(window.__pubToastTimer);
                window.__pubToastTimer = setTimeout(() => el.classList.add('opacity-0'), 2200);
            }

            function readSampleStates() {
                try {
                    const raw = localStorage.getItem(SAMPLE_STATE_KEY);
                    const parsed = raw ? JSON.parse(raw) : {};
                    return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
                } catch (_) {
                    return {};
                }
            }

            function writeSampleState(id, patch) {
                const states = readSampleStates();
                states[id] = { ...(states[id] || {}), ...patch };
                try {
                    localStorage.setItem(SAMPLE_STATE_KEY, JSON.stringify(states));
                } catch (_) {
                    // Abaikan jika localStorage dibatasi
                }
            }

            function formatTodayShort() {
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                const now = new Date();
                return `${String(now.getDate()).padStart(2, '0')} ${months[now.getMonth()] || ''} ${now.getFullYear()}`;
            }

            function buildAllRows() {
                const sampleStates = readSampleStates();

                const savedPublished = store.readList()
                    .filter((item) => item.status === 'Published')
                    .map((item) => {
                        const slug = item.slug || store.slugify(item.title);
                        const needsSync = store.hasUnpublishedChanges(item);
                        const displayUrl = `portocv.id/p/${slug}`;
                        const metaLabel = needsSync
                            ? `${displayUrl} · Draft baru siap republish`
                            : `${displayUrl} · 0 lampiran publik · Update ${store.formatDateTime(item.published_at || item.updated_at).split(',')[0]}`;

                        return {
                            id: String(item.id),
                            is_sample: false,
                            title: item.title,
                            slug,
                            display_url: displayUrl,
                            meta_label: metaLabel,
                            template_label: store.templateLabel(item.template),
                            version: item.version || 'v1.0',
                            views: 0,
                            attachment_count: 0,
                            status: needsSync ? 'needs_sync' : 'aktif',
                            copy_url: `${window.location.origin}/cv/preview/${encodeURIComponent(item.template)}?id=${encodeURIComponent(item.id)}&mode=published`,
                            open_url: `${basePreviewUrl}/${encodeURIComponent(item.template)}?id=${encodeURIComponent(item.id)}&mode=published&previewKey=${encodeURIComponent(store.ACTIVE_DRAFT_KEY)}`,
                        };
                    });

                const sampleMapped = sampleRows.map((row) => {
                    const state = sampleStates[row.id] || {};
                    const status = state.status || row.status;
                    const version = state.version || row.version;
                    const updatedLabel = state.updated_label || row.updated_label;

                    let metaLabel = row.meta_label;
                    if (state.status || state.version) {
                        if (status === 'nonaktif') {
                            metaLabel = `${row.display_url} · Tautan dinonaktifkan oleh pemilik akun`;
                        } else if (status === 'needs_sync') {
                            metaLabel = `${row.display_url} · Draft baru ${row.next_version} siap republish`;
                        } else {
                            metaLabel = `${row.display_url} · ${row.attachment_count} lampiran publik · Update ${updatedLabel}`;
                        }
                    }

                    return {
                        ...row,
                        is_sample: true,
                        status,
                        version,
                        meta_label: metaLabel,
                        copy_url: `${baseShortUrl}/${encodeURIComponent(row.slug)}`,
                        open_url: `${baseShortUrl}/${encodeURIComponent(row.slug)}`,
                    };
                });

                return [...savedPublished, ...sampleMapped];
            }

            function syncTabStyles() {
                tabButtons.forEach((btn) => {
                    const isActive = btn.dataset.statusTab === activeTab;
                    btn.className = `pub-tab inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition cursor-pointer ${
                        isActive
                            ? 'bg-[#132C46] text-white'
                            : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50'
                    }`;
                });
            }

            function statusBadge(status) {
                if (status === 'needs_sync') {
                    return '<span class="inline-flex min-w-[78px] items-center justify-center rounded-md bg-[#E8F1FD] px-2.5 py-1 text-[11px] font-semibold text-[#2B77C5]">Perlu Sync</span>';
                }
                if (status === 'nonaktif') {
                    return '<span class="inline-flex min-w-[78px] items-center justify-center rounded-md bg-[#F1F5F9] px-2.5 py-1 text-[11px] font-semibold text-[#334155]">Nonaktif</span>';
                }
                return '<span class="inline-flex min-w-[78px] items-center justify-center rounded-md bg-[#E6F6EC] px-2.5 py-1 text-[11px] font-semibold text-[#15803D]">Aktif</span>';
            }

            function actionsHtml(item) {
                const sampleFlag = item.is_sample ? '1' : '0';
                if (item.status === 'needs_sync') {
                    return `
                        <button type="button" data-action="republish" data-id="${esc(item.id)}" data-sample="${sampleFlag}" class="text-[#2B77C5] hover:underline cursor-pointer">Republish</button>
                        <span class="mx-1 text-[#94A3B8]">·</span>
                        <button type="button" data-action="copy" data-copy-url="${esc(item.copy_url)}" class="text-[#2B77C5] hover:underline cursor-pointer">Salin</button>
                    `;
                }
                if (item.status === 'nonaktif') {
                    return `
                        <button type="button" data-action="activate" data-id="${esc(item.id)}" data-sample="${sampleFlag}" class="text-[#2B77C5] hover:underline cursor-pointer">Aktifkan</button>
                        <span class="mx-1 text-[#94A3B8]">·</span>
                        <a href="${esc(item.open_url)}" target="_blank" rel="noopener noreferrer" class="text-[#2B77C5] hover:underline">Buka</a>
                    `;
                }
                return `
                    <button type="button" data-action="copy" data-copy-url="${esc(item.copy_url)}" class="text-[#2B77C5] hover:underline cursor-pointer">Salin</button>
                    <span class="mx-1 text-[#94A3B8]">·</span>
                    <button type="button" data-action="unpublish" data-id="${esc(item.id)}" data-sample="${sampleFlag}" class="text-[#2B77C5] hover:underline cursor-pointer">Unpublish</button>
                `;
            }

            function render() {
                const all = buildAllRows();
                const activeCount = all.filter((r) => r.status === 'aktif' || r.status === 'needs_sync').length;
                const needsSyncCount = all.filter((r) => r.status === 'needs_sync').length;
                const inactiveCount = all.filter((r) => r.status === 'nonaktif').length;
                const totalViews = all.reduce((sum, r) => sum + Number(r.views || 0), 0);
                const totalAttachments = all.reduce((sum, r) => sum + Number(r.attachment_count || 0), 0);

                document.getElementById('pub-stat-active').textContent = String(activeCount);
                document.getElementById('pub-stat-views').textContent = String(totalViews);
                document.getElementById('pub-stat-snapshots').textContent = String(all.length);
                document.getElementById('pub-stat-snapshots-note').textContent = `${needsSyncCount} CV memiliki draft baru siap sync`;
                document.getElementById('pub-stat-attachments').textContent = `${totalAttachments} file`;

                document.getElementById('pub-count-all').textContent = String(all.length);
                document.getElementById('pub-count-aktif').textContent = String(activeCount);
                document.getElementById('pub-count-needs-sync').textContent = String(needsSyncCount);
                document.getElementById('pub-count-nonaktif').textContent = String(inactiveCount);

                syncTabStyles();

                const query = (searchInput?.value || '').trim().toLowerCase();
                const visible = all.filter((item) => {
                    if (activeTab === 'aktif' && item.status !== 'aktif' && item.status !== 'needs_sync') {
                        return false;
                    }
                    if (activeTab === 'needs_sync' && item.status !== 'needs_sync') {
                        return false;
                    }
                    if (activeTab === 'nonaktif' && item.status !== 'nonaktif') {
                        return false;
                    }
                    if (query) {
                        const haystack = [item.title, item.slug, item.display_url, item.template_label, item.version, item.meta_label]
                            .join(' ')
                            .toLowerCase();
                        return haystack.includes(query);
                    }
                    return true;
                });

                if (visible.length === 0) {
                    tbodyEl.innerHTML = `
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-xs text-[#64748B]">
                                Tidak ada CV publik yang sesuai dengan filter atau kata kunci pencarian saat ini.
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbodyEl.innerHTML = visible.map((item) => `
                    <tr class="transition hover:bg-[#F8FAFC]">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-[#132C46]">${esc(item.title)}</p>
                            <p class="mt-0.5 text-[11px] text-[#64748B]">${esc(item.meta_label)}</p>
                        </td>
                        <td class="px-4 py-4 text-[#334155] whitespace-nowrap">${esc(item.template_label)} · ${esc(item.version)}</td>
                        <td class="px-4 py-4 text-[#334155] whitespace-nowrap tabular-nums">${esc(item.views)} views</td>
                        <td class="px-4 py-4 text-center whitespace-nowrap">${statusBadge(item.status)}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-[12px] font-semibold">${actionsHtml(item)}</td>
                    </tr>
                `).join('');
            }

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    activeTab = btn.dataset.statusTab || 'all';
                    render();
                });
            });

            tbodyEl?.addEventListener('click', (event) => {
                const actionBtn = event.target.closest('button[data-action]');
                if (!actionBtn) return;

                const action = actionBtn.dataset.action;
                const id = actionBtn.dataset.id || '';
                const isSample = actionBtn.dataset.sample === '1';

                if (action === 'copy') {
                    const url = actionBtn.dataset.copyUrl || '';
                    navigator.clipboard?.writeText(url).catch(() => {});
                    toast('Tautan publik CV berhasil disalin.');
                    return;
                }

                if (action === 'unpublish') {
                    if (isSample) {
                        writeSampleState(id, { status: 'nonaktif' });
                    } else {
                        store.unpublishItem(id);
                    }
                    toast('CV berhasil di-unpublish dan dinonaktifkan dari tautan publik.');
                    render();
                    return;
                }

                if (action === 'republish') {
                    if (isSample) {
                        const row = sampleRows.find((r) => r.id === id);
                        writeSampleState(id, {
                            status: 'aktif',
                            version: row?.next_version || 'v1.1',
                            updated_label: formatTodayShort(),
                        });
                    } else {
                        store.publishItem(id);
                    }
                    toast('Snapshot terbaru CV berhasil dipublikasikan ulang.');
                    render();
                    return;
                }

                if (action === 'activate') {
                    if (isSample) {
                        writeSampleState(id, { status: 'aktif', updated_label: formatTodayShort() });
                    } else {
                        store.publishItem(id);
                    }
                    toast('Tautan publik CV berhasil diaktifkan kembali.');
                    render();
                }
            });

            searchInput?.addEventListener('input', render);
            searchInput?.closest('form')?.addEventListener('submit', (event) => {
                event.preventDefault();
                render();
            });
            window.addEventListener('storage', (e) => {
                if (e.key === store.LIST_KEY || e.key === SAMPLE_STATE_KEY) render();
            });

            render();
        })();
    </script>
@endpush
