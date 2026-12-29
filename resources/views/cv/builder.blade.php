@extends('layouts.cv-app')

@section('title', ($cvMeta['title'] !== '' ? $cvMeta['title'] : 'Buat CV Baru') . ' — CV Builder — PortoCV')
@section('body_class', 'h-dvh w-screen overflow-hidden bg-slate-100 text-slate-900 antialiased')

@push('styles')
    <style id="cv-print-page-style">
        @page { size: A4 portrait; margin: 0; }
    </style>
    @include('cv.partials.live-preview-styles')
    <style>
        /* ===== Cetak / Export PDF: cetak kertas preview penuh tanpa terpotong overflow ===== */
        @media print {
            html, body {
                height: auto !important;
                width: auto !important;
                overflow: visible !important;
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .builder-no-print { display: none !important; }
            .builder-print-shell,
            .builder-print-workspace,
            .builder-print-panel,
            .builder-print-scroll,
            #cv-print-area {
                display: block !important;
                position: static !important;
                height: auto !important;
                width: 100% !important;
                max-width: none !important;
                overflow: visible !important;
                padding: 0 !important;
                margin: 0 !important;
                border: 0 !important;
                background: #ffffff !important;
            }
            #cv-live-sheet {
                width: 210mm !important;
                min-height: 297mm !important;
                aspect-ratio: auto !important;
                border: 0 !important;
                box-shadow: none !important;
                font-size: 10pt !important;
            }
            #cv-live-sheet.pv-size-letter {
                width: 215.9mm !important;
                min-height: 279.4mm !important;
            }
        }
    </style>
@endpush

@section('body')
    @php
        $builderSteps = [
            ['number' => 1, 'label' => 'Create New CV'],
            ['number' => 2, 'label' => 'Personal Information'],
            ['number' => 3, 'label' => 'Select Portfolio'],
            ['number' => 4, 'label' => 'Manage Content'],
            ['number' => 5, 'label' => 'Choose Template'],
            ['number' => 6, 'label' => 'Live Preview'],
            ['number' => 7, 'label' => 'Save & Export'],
        ];
    @endphp

    <div class="builder-print-shell flex h-dvh w-screen overflow-hidden bg-slate-100">
        {{-- ===== Sidebar Utama Aplikasi PortoCV ===== --}}
        <div class="builder-no-print hidden h-full shrink-0 lg:flex">
            @include('cv.partials.projectcv-sidebar', [
                'activeMenu' => 'cv-builder',
                'footerName' => $currentUser['name'],
                'footerSubtitle' => $currentUser['role_label'],
            ])
        </div>

        {{-- Drawer Sidebar Mobile (< lg) --}}
        <div id="mobile-app-sidebar" class="builder-no-print fixed inset-0 z-50 hidden lg:hidden">
            <div class="absolute inset-0 bg-slate-900/50" data-close-app-sidebar></div>
            <div class="relative h-full w-60 shadow-xl">
                @include('cv.partials.projectcv-sidebar', [
                    'activeMenu' => 'cv-builder',
                    'footerName' => $currentUser['name'],
                    'footerSubtitle' => $currentUser['role_label'],
                ])
            </div>
        </div>

        {{-- ===== Area Kerja CV Builder Full-Height di Kanan Sidebar Utama ===== --}}
        <div class="builder-print-workspace flex flex-1 min-w-0 h-dvh flex-col overflow-hidden bg-white">
            {{-- ===== Topbar PortoCV + Bar Aksi Builder + Stepper 7 Langkah ===== --}}
            <header class="builder-no-print shrink-0 border-b border-[#E5EBF2] bg-white">
                {{-- Baris 1: Topbar PortoCV (selaras dengan /dashboard/user) --}}
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-2.5 sm:px-6">
                    <div class="flex min-w-0 flex-1 items-center gap-3">
                        <button type="button"
                                id="open-app-sidebar"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-[#E2E8F0] text-slate-600 hover:bg-slate-50 lg:hidden cursor-pointer"
                                aria-label="Buka menu navigasi PortoCV">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                        <form method="GET" action="{{ route('dashboard.user') }}" class="relative w-full sm:max-w-[360px]">
                            <label for="builder-workspace-search" class="sr-only">Cari portofolio, CV, atau dokumen</label>
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#94A3B8]" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <input id="builder-workspace-search"
                                   name="q"
                                   type="search"
                                   placeholder="Cari portofolio, CV, atau dokumen..."
                                   class="w-full rounded-lg border border-[#E2E8F0] bg-[#F5F7FA] pl-9 pr-3 py-1.5 text-[12px] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </form>
                    </div>

                    <div class="ml-auto flex shrink-0 items-center gap-3">
                        <span class="hidden sm:inline-flex rounded-md bg-[#EBF2FA] px-2.5 py-1 text-[11px] font-semibold text-[#1E3A5F]">{{ $currentUser['role_label'] }}</span>
                        <span class="hidden md:inline text-[12px] font-semibold text-[#132C46]">{{ $currentUser['name'] }}</span>
                    </div>
                </div>

                {{-- Baris 2: Bar Judul & Aksi Builder --}}
                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#E5EBF2] px-4 py-2 sm:px-6">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <a href="{{ route('cv.my-cvs') }}"
                           class="inline-flex shrink-0 items-center gap-1 rounded-md px-2 py-1 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-indigo-600">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                            My CVs
                        </a>
                        <span class="h-4 w-px bg-slate-200" aria-hidden="true"></span>
                        <h1 id="topbar-cv-title" class="truncate text-sm font-bold text-slate-900">{{ $cvMeta['title'] !== '' ? $cvMeta['title'] : 'CV Baru (Belum Dinamai)' }}</h1>
                        <span id="autosave-badge"
                              class="shrink-0 rounded-full border border-indigo-200 bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700">
                            {{ $cvMeta['status_label'] }} · Auto-save
                        </span>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" id="btn-snapshot"
                                class="h-8 rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 cursor-pointer">
                            Simpan Snapshot
                        </button>
                        <button type="button" id="btn-publish"
                                class="h-8 rounded-lg bg-indigo-600 px-3.5 text-xs font-semibold text-white shadow-xs transition hover:bg-indigo-700 cursor-pointer">
                            Publish CV
                        </button>
                    </div>
                </div>

                <nav aria-label="7 Langkah Pembuatan CV" class="w-full overflow-x-auto border-t border-slate-100 bg-slate-50/70 px-4 py-1.5">
                    <ol id="stepper-list" class="flex items-center gap-1 text-xs whitespace-nowrap xl:justify-center">
                        @foreach ($builderSteps as $step)
                            <li>
                                <button type="button"
                                        data-step="{{ $step['number'] }}"
                                        @if ($step['number'] === $activeStep) aria-current="step" @endif
                                        class="cv-step rounded-md px-2 py-1 font-medium transition cursor-pointer {{ $step['number'] === $activeStep ? 'bg-indigo-600 text-white font-semibold shadow-xs' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}">
                                    {{ $step['number'] }}. {{ $step['label'] }}
                                </button>
                            </li>
                        @endforeach
                    </ol>
                </nav>
            </header>

            {{-- ===== Tab Navigasi Mobile (< lg): Konten / Preview ===== --}}
            <div class="builder-no-print grid shrink-0 grid-cols-2 border-b border-slate-200 bg-white text-xs font-semibold lg:hidden" role="tablist" aria-label="Panel CV Builder">
                <button type="button" role="tab" data-mobile-panel="content" aria-selected="true"
                        class="mobile-tab border-b-2 border-indigo-600 bg-indigo-50/50 py-2.5 text-indigo-600 transition cursor-pointer">
                    Konten
                </button>
                <button type="button" role="tab" data-mobile-panel="preview" aria-selected="false"
                        class="mobile-tab py-2.5 text-slate-500 transition cursor-pointer">
                    Preview
                </button>
            </div>

            {{-- ===== Layout 2 Panel Sejajar Full Height (Editor Konten Lega + Live Preview A4) ===== --}}
            <div class="builder-print-panel flex-1 min-h-0 flex flex-col lg:grid lg:grid-cols-[minmax(0,1.15fr)_minmax(20rem,0.85fr)] xl:grid-cols-[minmax(0,1.2fr)_minmax(24rem,0.9fr)] overflow-hidden">
                {{-- Panel 1 (Kiri/Tengah): Editor 7 Langkah --}}
                <section id="panel-content"
                         aria-live="polite"
                         class="builder-no-print block lg:block flex-1 min-h-0 h-full overflow-y-auto border-r border-slate-200 bg-white p-5 sm:p-7">
                    <div id="editor-panel" class="mx-auto max-w-3xl space-y-5">
                        <p class="text-sm text-slate-500">Memuat editor CV Builder...</p>
                    </div>
                </section>

                {{-- Panel 3 (Kanan): Live Preview Real-time A4/Letter --}}
                <section id="panel-preview"
                         aria-labelledby="preview-title"
                         class="builder-print-panel hidden h-full min-h-0 flex-col bg-slate-100 lg:flex">
                    <div class="builder-no-print flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-white px-4 py-2.5">
                        <div class="flex items-center gap-2">
                            <h2 id="preview-title" class="text-xs font-bold uppercase tracking-wide text-slate-700">Live Preview</h2>
                            <span class="text-slate-300" aria-hidden="true">·</span>
                            <label for="template-select" class="sr-only">Pilih template</label>
                            <select id="template-select"
                                    class="rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-800 focus:border-indigo-500 focus:outline-none cursor-pointer">
                                @foreach ($templates as $tpl)
                                    <option value="{{ $tpl['slug'] }}" @selected($tpl['slug'] === $builder['template'])>{{ $tpl['code'] }} · {{ $tpl['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <div class="inline-flex rounded-md border border-slate-200 bg-slate-50 p-0.5 text-[11px] font-semibold">
                                <button type="button" data-zoom="fit" class="pv-zoom-btn rounded bg-white px-2 py-0.5 text-indigo-600 shadow-2xs cursor-pointer">Fit</button>
                                <button type="button" data-zoom="85" class="pv-zoom-btn rounded px-2 py-0.5 text-slate-600 hover:text-slate-900 cursor-pointer">85%</button>
                                <button type="button" data-zoom="100" class="pv-zoom-btn rounded px-2 py-0.5 text-slate-600 hover:text-slate-900 cursor-pointer">100%</button>
                            </div>
                            <span id="page-indicator" class="rounded bg-slate-100 px-2 py-1 text-[11px] font-semibold text-slate-600">Halaman 1 / 1</span>
                        </div>
                    </div>

                    <div class="builder-print-scroll flex-1 min-h-0 overflow-y-auto p-4 sm:p-5">
                        <div id="cv-print-area" class="pv-wrap mx-auto max-w-[540px] transition-all">
                            <div id="cv-live-sheet" class="pv-sheet pv-t-{{ $builder['template'] }}" aria-label="Pratinjau dokumen CV"></div>
                        </div>
                    </div>

                    <div class="builder-no-print flex shrink-0 items-center justify-between gap-2 border-t border-slate-200 bg-white px-4 py-2.5">
                        <a id="open-full-preview"
                           href="{{ route('cv.preview', ['template' => $builder['template']]) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="text-xs font-semibold text-slate-600 hover:text-indigo-600">
                            Buka Preview Penuh ↗
                        </a>
                        <button type="button" id="btn-export-pdf"
                                data-export-url="{{ route('cv.preview', ['template' => $builder['template']]) }}"
                                class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 text-xs font-semibold text-white shadow-xs transition hover:bg-indigo-700 cursor-pointer">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            Export PDF
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('cv.partials.cv-storage-script')
    <script>
        window.__CV_BUILDER_INIT__ = {{ \Illuminate\Support\Js::from([
            'cvMeta' => $cvMeta,
            'masterMeta' => $masterMeta,
            'templates' => $templates,
            'builder' => $builder,
            'activeStep' => $activeStep,
            'previewBaseUrl' => url('/cv/preview'),
        ]) }};
    </script>
    <script>
        (function () {
            const init = window.__CV_BUILDER_INIT__;
            const store = window.CvStorage;
            const masterMeta = init.masterMeta || {
                has_profile: false,
                total_items: 0,
                profile_url: '/master-portfolio/profile',
                portfolio_url: '/master-portfolio',
            };
            const masterPersonal = store.clone(init.builder.personal || {});
            const masterSummary = String(init.builder.summary || '');
            const masterSections = store.clone(init.builder.sections || []);
            const state = init.builder;

            const ACTIVE_DRAFT_KEY = store.ACTIVE_DRAFT_KEY;
            const urlParams = new URLSearchParams(window.location.search);
            const isNewMode = Boolean(init.cvMeta.is_new) || urlParams.get('new') === '1';
            const isResumeMode = !isNewMode && (Boolean(init.cvMeta.is_resume) || urlParams.get('resume') === '1');
            const resumeId = urlParams.get('id') || init.cvMeta.resume_id || null;
            let restoredFromDraft = false;

            const LEGACY_SECTION_KEYS = {
                work: 'work-experience',
                training: 'training-speaking',
                skills: 'skills-competencies',
                publications: 'scientific-publications',
            };
            const isDummyRecordId = (id) => /^(work|training|cert|skill|edu|pub)-\d+$/i.test(String(id || ''));

            function mergeMasterSectionsIntoDraft(draftSections, freshMasterSections) {
                const masterList = store.clone(freshMasterSections || []);
                const masterByKey = new Map(masterList.map((sec) => [sec.key, sec]));
                const seenKeys = new Set();
                const merged = [];

                (Array.isArray(draftSections) ? draftSections : []).forEach((draftSec) => {
                    if (!draftSec || !draftSec.key) return;
                    const canonicalKey = LEGACY_SECTION_KEYS[draftSec.key] || draftSec.key;
                    if (seenKeys.has(canonicalKey)) return;
                    const masterSec = masterByKey.get(canonicalKey);
                    if (!masterSec) return;
                    seenKeys.add(canonicalKey);

                    if (masterSec.type !== 'records') {
                        merged.push({
                            ...masterSec,
                            enabled: draftSec.enabled !== undefined ? draftSec.enabled !== false : masterSec.enabled,
                        });
                        return;
                    }

                    const masterItemsById = new Map((masterSec.items || []).map((item) => [String(item.id), item]));
                    const seenItemIds = new Set();
                    const mergedItems = [];

                    (Array.isArray(draftSec.items) ? draftSec.items : []).forEach((savedItem) => {
                        if (!savedItem || !savedItem.id || isDummyRecordId(savedItem.id)) return;
                        const itemId = String(savedItem.id);
                        if (seenItemIds.has(itemId)) return;

                        const liveItem = masterItemsById.get(itemId);
                        if (liveItem) {
                            seenItemIds.add(itemId);
                            mergedItems.push({
                                ...liveItem,
                                selected: Boolean(savedItem.selected),
                                override_title: savedItem.override_title ?? null,
                                override_description: savedItem.override_description ?? null,
                            });
                        } else if (savedItem.selected && itemId.startsWith('mp-')) {
                            seenItemIds.add(itemId);
                            mergedItems.push({
                                ...savedItem,
                                selected: true,
                                tags: Array.isArray(savedItem.tags) ? savedItem.tags : (savedItem.tag ? [savedItem.tag] : []),
                                featured: Boolean(savedItem.featured),
                                sort_year: Number(savedItem.sort_year || 0),
                            });
                        }
                    });

                    (masterSec.items || []).forEach((liveItem) => {
                        const itemId = String(liveItem.id);
                        if (!seenItemIds.has(itemId)) {
                            mergedItems.push({
                                ...liveItem,
                                selected: false,
                                override_title: null,
                                override_description: null,
                            });
                        }
                    });

                    merged.push({
                        ...masterSec,
                        enabled: draftSec.enabled !== undefined ? draftSec.enabled !== false : mergedItems.some((i) => i.selected),
                        items: mergedItems,
                    });
                });

                masterList.forEach((masterSec) => {
                    if (!seenKeys.has(masterSec.key)) {
                        merged.push(masterSec);
                    }
                });

                return merged;
            }

            // Lengkapi properti state agar mendukung 7 langkah & filter lanjutan
            state.meta = {
                id: isNewMode ? store.generateId('cv') : (resumeId || init.cvMeta.id || null),
                title: isNewMode ? '' : (init.cvMeta.title ?? ''),
                purpose: isNewMode ? '' : (init.cvMeta.purpose ?? ''),
                language: 'Indonesia',
                publicSlug: isNewMode ? '' : (init.cvMeta.public_slug ?? ''),
                slugManual: isNewMode ? false : Boolean(init.cvMeta.public_slug),
                version: isNewMode ? 'v0.1' : (init.cvMeta.version || 'v0.1'),
                status: isNewMode ? 'Draft' : store.normalizeStatus(init.cvMeta.status || 'Draft'),
                statusLabel: isNewMode ? 'Draft' : store.normalizeStatus(init.cvMeta.status_label || init.cvMeta.status || 'Draft'),
                isNew: isNewMode,
            };

            state.step = isNewMode ? 1 : (init.activeStep || 1);
            state.mobilePanel = 'content';
            state.zoom = 'fit';
            state.search = '';
            state.tag = 'Semua';
            state.yearFilter = 'Semua';
            state.featuredOnly = false;
            state.sortBy = 'custom';
            state.showAdvancedFilters = false;
            state.showAllCategories = false;
            state.dragSectionKey = null;
            state.dragItemId = null;

            const initialTplMeta = (init.templates || []).find((t) => t.slug === state.template);
            state.style = {
                accent: initialTplMeta?.default_accent || '#4f46e5',
                customAccent: false,
                font: '',
                margin: 'normal',
                paperSize: 'a4',
            };

            state.published_data = null;
            state.published_at = null;
            state.snapshots = [];

            function hydrateFromDraftObject(draft, savedRecord = null) {
                restoredFromDraft = true;
                if (draft.template) state.template = draft.template;
                if (draft.active_section) {
                    state.active_section = LEGACY_SECTION_KEYS[draft.active_section] || draft.active_section;
                }

                const draftMeta = draft.meta || {};
                const resolvedStatus = store.normalizeStatus(savedRecord?.status || draftMeta.status || state.meta.status);
                state.meta = {
                    ...state.meta,
                    ...draftMeta,
                    id: savedRecord?.id || draftMeta.id || state.meta.id || store.generateId('cv'),
                    title: draftMeta.title ?? savedRecord?.title ?? '',
                    publicSlug: draftMeta.publicSlug ?? savedRecord?.slug ?? '',
                    version: savedRecord?.version || draftMeta.version || state.meta.version || 'v0.1',
                    status: resolvedStatus,
                    statusLabel: resolvedStatus,
                    isNew: savedRecord ? false : Boolean(draftMeta.isNew),
                };

                state.style = {
                    ...state.style,
                    ...(draft.style || {}),
                };
                state.personal = {
                    ...store.clone(masterPersonal),
                    ...(draft.personal || {}),
                };
                state.summary = draft.summary !== undefined && draft.summary !== ''
                    ? draft.summary
                    : masterSummary;
                state.sections = Array.isArray(draft.sections)
                    ? mergeMasterSectionsIntoDraft(draft.sections, masterSections)
                    : store.clone(masterSections);

                const activeSec = state.sections.find((s) => s.key === state.active_section && s.type === 'records');
                if (!activeSec) {
                    const fallbackSec = state.sections.find((s) => s.type === 'records' && (s.items || []).length > 0)
                        || state.sections.find((s) => s.type === 'records');
                    if (fallbackSec) state.active_section = fallbackSec.key;
                }

                state.snapshots = Array.isArray(savedRecord?.snapshots)
                    ? store.clone(savedRecord.snapshots)
                    : (Array.isArray(draft.snapshots) ? store.clone(draft.snapshots) : []);
                state.published_data = savedRecord?.published_data
                    ? store.clone(savedRecord.published_data)
                    : null;
                state.published_at = savedRecord?.published_at ?? null;
                state.step = urlParams.has('step')
                    ? (init.activeStep || 1)
                    : Math.max(1, Math.min(7, Number(draft.step || init.activeStep || 1)));
            }

            if (isNewMode) {
                store.clearActiveDraft();
                state.personal = store.clone(masterPersonal);
                state.summary = masterSummary;
                state.sections = store.clone(masterSections);
                (state.sections || []).forEach((sec) => {
                    (sec.items || []).forEach((item) => {
                        item.selected = false;
                        item.override_title = null;
                        item.override_description = null;
                    });
                });
            } else if (isResumeMode) {
                const savedRecord = resumeId ? store.findById(resumeId) : null;
                if (savedRecord && savedRecord.draft_data) {
                    hydrateFromDraftObject(savedRecord.draft_data, savedRecord);
                } else {
                    try {
                        const rawDraft = localStorage.getItem(ACTIVE_DRAFT_KEY);
                        if (rawDraft) {
                            const parsed = JSON.parse(rawDraft);
                            if (parsed && Array.isArray(parsed.sections)) {
                                const linkedSaved = parsed.meta?.id ? store.findById(parsed.meta.id) : null;
                                hydrateFromDraftObject(parsed, linkedSaved);
                            }
                        }
                    } catch (e) {
                        // Abaikan jika localStorage tidak tersedia atau rusak
                    }
                }
            } else if (state.meta.id) {
                const savedRecord = store.findById(state.meta.id);
                if (savedRecord && savedRecord.draft_data) {
                    hydrateFromDraftObject(savedRecord.draft_data, savedRecord);
                }
            }

            state.sections.forEach((sec) => {
                (sec.items || []).forEach((item) => {
                    item.featured = Boolean(item.featured);
                    if (!Array.isArray(item.tags)) {
                        item.tags = item.tag ? [item.tag] : [];
                    }
                    if (!Number.isFinite(Number(item.sort_year))) {
                        const match = String(item.year || '').match(/\d{4}/);
                        item.sort_year = match ? parseInt(match[0], 10) : 0;
                    } else {
                        item.sort_year = Number(item.sort_year);
                    }
                });
            });

            const els = {
                topbarTitle: document.getElementById('topbar-cv-title'),
                autosave: document.getElementById('autosave-badge'),
                editor: document.getElementById('editor-panel'),
                sheet: document.getElementById('cv-live-sheet'),
                printArea: document.getElementById('cv-print-area'),
                printPageStyle: document.getElementById('cv-print-page-style'),
                pageIndicator: document.getElementById('page-indicator'),
                templateSelect: document.getElementById('template-select'),
                openFullPreview: document.getElementById('open-full-preview'),
                exportBtn: document.getElementById('btn-export-pdf'),
                panelContent: document.getElementById('panel-content'),
                panelPreview: document.getElementById('panel-preview'),
            };

            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            const section = (key) => state.sections.find((s) => s.key === key);
            const activeSection = () => section(state.active_section);
            const selectedItems = (sec) => (sec?.items || []).filter((i) => i.selected);
            const itemTitle = (i) => i.override_title || i.title;
            const itemDesc = (i) => i.override_description || i.description;
            const hasOverride = (i) => Boolean(i.override_title || i.override_description);

            function itemLabel(item, display) {
                if (display === 'inline') return itemTitle(item);
                const head = item.organization ? `${itemTitle(item)} — ${item.organization}` : itemTitle(item);
                const meta = [item.role, item.year].filter(Boolean).join(', ');
                return meta ? `${head} (${meta})` : head;
            }

            function isStep1Valid() {
                return String(state.meta.title || '').trim() !== '' && String(state.meta.purpose || '').trim() !== '';
            }

            function hasCurrentUnpublishedChanges() {
                return store.hasUnpublishedChanges({
                    status: state.meta.status,
                    draft_data: store.buildDraftPayload(state),
                    published_data: state.published_data,
                });
            }

            function updateStatusIndicators(saving = false) {
                const statusLabel = store.normalizeStatus(state.meta.status);
                const unpublished = hasCurrentUnpublishedChanges();
                const badgeEl = els.autosave;
                const publishTopBtn = document.getElementById('btn-publish');

                if (badgeEl) {
                    badgeEl.classList.remove(
                        'border-indigo-200', 'bg-indigo-50', 'text-indigo-700',
                        'border-amber-200', 'bg-amber-50', 'text-amber-800',
                        'border-slate-200', 'bg-[#E3F4E6]', 'text-[#2F7A3D]'
                    );
                    if (saving) {
                        badgeEl.textContent = `${statusLabel} · Menyimpan...`;
                        badgeEl.classList.add('border-indigo-200', 'bg-indigo-50', 'text-indigo-700');
                    } else if (unpublished) {
                        badgeEl.textContent = 'Published · Ada perubahan belum dipublikasikan';
                        badgeEl.classList.add('border-amber-200', 'bg-amber-50', 'text-amber-800');
                    } else if (statusLabel === 'Published') {
                        badgeEl.textContent = `Published (${state.meta.version}) · Versi aktif`;
                        badgeEl.classList.add('border-slate-200', 'bg-[#E3F4E6]', 'text-[#2F7A3D]');
                    } else if (statusLabel === 'Archived') {
                        badgeEl.textContent = `Arsip (${state.meta.version}) · Non-publik`;
                        badgeEl.classList.add('border-amber-200', 'bg-amber-50', 'text-amber-800');
                    } else {
                        badgeEl.textContent = `${statusLabel} · Auto-save`;
                        badgeEl.classList.add('border-indigo-200', 'bg-indigo-50', 'text-indigo-700');
                    }
                }

                if (publishTopBtn) {
                    publishTopBtn.textContent = unpublished ? 'Republish CV' : 'Publish CV';
                }
            }

            function saveStateForFullPreview(syncList = false) {
                if (syncList === true) {
                    const saved = store.upsertFromBuilder(state, { mode: 'autosave' });
                    if (saved) {
                        state.meta.id = saved.id;
                        state.meta.version = saved.version;
                        state.meta.status = saved.status;
                        state.meta.statusLabel = saved.status;
                        state.snapshots = saved.snapshots;
                        state.published_data = saved.published_data;
                        state.published_at = saved.published_at;
                    }
                }

                try {
                    localStorage.setItem(ACTIVE_DRAFT_KEY, JSON.stringify({
                        step: state.step,
                        template: state.template,
                        active_section: state.active_section,
                        meta: state.meta,
                        style: state.style,
                        personal: state.personal,
                        summary: state.summary,
                        sections: state.sections,
                        snapshots: state.snapshots,
                    }));
                } catch (e) {
                    // Abaikan jika storage dibatasi
                }

                const idParam = encodeURIComponent(state.meta.id || 'new');
                const fullUrl = `${init.previewBaseUrl}/${state.template}?id=${idParam}&cv=${idParam}&previewKey=${encodeURIComponent(ACTIVE_DRAFT_KEY)}`;
                if (els.openFullPreview) els.openFullPreview.href = fullUrl;
                if (els.exportBtn) els.exportBtn.dataset.exportUrl = fullUrl;
            }

            let autosaveTimer;
            function markDirty() {
                saveStateForFullPreview(true);
                updateStatusIndicators(true);
                clearTimeout(autosaveTimer);
                autosaveTimer = setTimeout(() => {
                    updateStatusIndicators(false);
                }, 650);
            }

            function renderMobileTabs() {
                const panels = [
                    ['content', els.panelContent, 'block'],
                    ['preview', els.panelPreview, 'flex'],
                ];
                panels.forEach(([key, el, activeDisplay]) => {
                    const active = state.mobilePanel === key;
                    el.classList.toggle('hidden', !active);
                    el.classList.toggle(activeDisplay, active);
                });

                document.querySelectorAll('.mobile-tab').forEach((tab) => {
                    const active = tab.dataset.mobilePanel === state.mobilePanel;
                    tab.setAttribute('aria-selected', String(active));
                    tab.classList.toggle('border-b-2', active);
                    tab.classList.toggle('border-indigo-600', active);
                    tab.classList.toggle('bg-indigo-50/50', active);
                    tab.classList.toggle('text-indigo-600', active);
                    tab.classList.toggle('text-slate-500', !active);
                });
            }

            function renderStepper() {
                const step1Ready = isStep1Valid();
                document.querySelectorAll('.cv-step').forEach((btn) => {
                    const num = Number(btn.dataset.step);
                    const isActive = num === state.step;
                    const isLocked = num > 1 && !step1Ready;
                    btn.classList.toggle('bg-indigo-600', isActive);
                    btn.classList.toggle('text-white', isActive);
                    btn.classList.toggle('font-semibold', isActive);
                    btn.classList.toggle('shadow-xs', isActive);
                    btn.classList.toggle('text-slate-600', !isActive && !isLocked);
                    btn.classList.toggle('text-slate-400', isLocked);
                    btn.classList.toggle('opacity-55', isLocked);
                    btn.classList.toggle('cursor-not-allowed', isLocked);
                    btn.classList.toggle('cursor-pointer', !isLocked);
                    btn.setAttribute('aria-disabled', String(isLocked));
                    isActive ? btn.setAttribute('aria-current', 'step') : btn.removeAttribute('aria-current');
                });
            }

            function updateStep1Controls() {
                const valid = isStep1Valid();
                const nextBtn = els.editor.querySelector('[data-next-step]');
                if (nextBtn && state.step === 1) {
                    nextBtn.disabled = !valid;
                    nextBtn.classList.toggle('opacity-50', !valid);
                    nextBtn.classList.toggle('cursor-not-allowed', !valid);
                    nextBtn.classList.toggle('cursor-pointer', valid);
                }
                const hint = document.getElementById('step1-validation-msg');
                if (hint) {
                    hint.classList.toggle('hidden', valid);
                }
                renderStepper();
            }

            const friendlySectionNames = {
                personal: 'Informasi Pribadi',
                summary: 'Ringkasan Profil',
                'work-experience': 'Pengalaman Kerja',
                education: 'Pendidikan',
                'training-speaking': 'Pelatihan & Pembicara',
                'project-experience': 'Pengalaman Proyek',
                certifications: 'Sertifikasi',
                'skills-competencies': 'Keahlian & Kompetensi',
                'teaching-experience': 'Pengalaman Mengajar',
                research: 'Penelitian',
                'scientific-publications': 'Publikasi Ilmiah',
                'awards-achievements': 'Penghargaan & Prestasi',
                'organization-experience': 'Pengalaman Organisasi',
                'intellectual-property': 'HKI / Paten',
                'community-service': 'Pengabdian Masyarakat',
                'business-entrepreneurship': 'Bisnis & Kewirausahaan',
                'professional-references': 'Referensi Profesional',
                'custom-portfolio': 'Portofolio Kustom',
                work: 'Pengalaman Kerja',
                training: 'Pelatihan & Pembicara',
                skills: 'Keahlian',
                publications: 'Publikasi',
            };
            const coreSixCategories = [
                'work-experience',
                'education',
                'training-speaking',
                'project-experience',
                'certifications',
                'skills-competencies',
            ];
            const sectionLabel = (sec) => friendlySectionNames[sec?.key] || sec?.label || '';

            /* ---------- Panel Kiri/Tengah: Editor 7 Langkah ---------- */
            function inputClass() {
                return 'mt-1.5 h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm font-normal text-slate-800 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20';
            }

            function renderStep1Create() {
                const valid = isStep1Valid();
                return `
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">1. Create New CV</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Isi nama versi CV dan tujuan/target posisi terlebih dahulu sebelum melanjutkan.</p>
                    </div>
                    <div id="step1-validation-msg" class="${valid ? 'hidden ' : ''}rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-800">
                        Lengkapi <strong>Nama CV</strong> dan <strong>Tujuan / Target Posisi CV</strong> agar tombol <strong>Selanjutnya</strong> aktif.
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block text-xs font-semibold text-slate-700 sm:col-span-2">Nama CV <span class="text-red-500">*</span>
                            <input type="text" data-meta="title" value="${esc(state.meta.title)}" placeholder="Contoh: CV Cloud Architect 2026" class="${inputClass()}" required>
                        </label>
                        <label class="block text-xs font-semibold text-slate-700 sm:col-span-2">Tujuan / Target Posisi CV <span class="text-red-500">*</span>
                            <input type="text" data-meta="purpose" value="${esc(state.meta.purpose)}" placeholder="Contoh: Lamaran Senior IT Consultant & Corporate Trainer" class="${inputClass()}" required>
                        </label>
                        <label class="block text-xs font-semibold text-slate-700">Bahasa CV
                            <select data-meta="language" class="${inputClass()} cursor-pointer">
                                <option value="Indonesia" ${state.meta.language === 'Indonesia' ? 'selected' : ''}>Bahasa Indonesia</option>
                                <option value="Inggris" ${state.meta.language === 'Inggris' ? 'selected' : ''}>English</option>
                            </select>
                        </label>
                        <label class="block text-xs font-semibold text-slate-700">Slug Public URL
                            <input type="text" data-meta="publicSlug" value="${esc(state.meta.publicSlug)}" placeholder="contoh: cv-cloud-architect-2026" class="${inputClass()}">
                        </label>
                    </div>`;
            }

            function renderStep2Personal() {
                const fields = [
                    ['full_name', 'Nama Lengkap & Gelar', 'Contoh: Nadia Kusuma, S.Kom.'],
                    ['headline', 'Headline / Jabatan', 'Contoh: Cloud Architect & IT Trainer'],
                    ['email', 'Email', 'Contoh: nama@email.com'],
                    ['phone', 'Nomor Telepon', 'Contoh: +62 812-0000-0000'],
                    ['location', 'Lokasi / Kota', 'Contoh: Jakarta, Indonesia'],
                    ['portfolio_url', 'Tautan Portofolio / LinkedIn', 'Contoh: portocv.id/cv/nama-anda'],
                ];
                const profileBanner = masterMeta.has_profile
                    ? `<div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-[#DCE6F2] bg-[#EEF4FA] px-3.5 py-2.5 text-xs text-[#1E3A5F]">
                            <span>Biodata terhubung dengan <strong>Personal Profile</strong> di Master Portfolio. Perubahan di sini hanya berlaku untuk versi CV ini.</span>
                            <button type="button" data-sync-master-profile
                                    class="shrink-0 rounded-md border border-[#CBD5E1] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#132C46] hover:bg-slate-50 cursor-pointer">
                                Muat Ulang dari Master Profile
                            </button>
                       </div>`
                    : `<div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-800">
                            <span>Data diri di <strong>Master Portfolio</strong> belum diisi. Kamu tetap bisa mengetik langsung di bawah atau melengkapinya dulu di Master Portfolio.</span>
                            <a href="${esc(masterMeta.profile_url)}"
                               class="shrink-0 rounded-md bg-[#2B77C5] px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-[#2264A8]">
                                Lengkapi Data Diri di Master Portfolio →
                            </a>
                       </div>`;

                return `
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">2. Personal Information</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Biodata diambil otomatis dari Personal Profile Master Portfolio. Suntingan di sini hanya berlaku untuk versi CV ini.</p>
                    </div>
                    ${profileBanner}
                    <div class="grid gap-3.5 sm:grid-cols-2">
                        ${fields.map(([k, label, ph]) => `
                            <label class="block text-xs font-semibold text-slate-700">${label}
                                <input type="text" data-personal="${k}" value="${esc(state.personal[k] || '')}" placeholder="${ph}" class="${inputClass()}">
                            </label>`).join('')}
                    </div>
                    <label class="block text-xs font-semibold text-slate-700">Ringkasan Profil (Professional Summary)
                        <textarea data-summary rows="4"
                                  placeholder="Tuliskan ringkasan singkat pengalaman, bidang keahlian, dan pencapaian utama Anda..."
                                  class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-normal leading-relaxed text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">${esc(state.summary || '')}</textarea>
                    </label>`;
            }

            function visibleRecords(sec) {
                const q = state.search.trim().toLowerCase();
                let list = (sec.items || []).filter((item) => {
                    const itemTags = Array.isArray(item.tags) && item.tags.length > 0 ? item.tags : (item.tag ? [item.tag] : []);
                    const hay = [itemTitle(item), item.organization, item.role, item.year, itemDesc(item), ...itemTags].join(' ').toLowerCase();
                    const matchTag = state.tag === 'Semua' || itemTags.includes(state.tag) || item.tag === state.tag;
                    const matchFeat = !state.featuredOnly || item.featured;
                    const matchYear = state.yearFilter === 'Semua'
                        || (state.yearFilter === '< 2024' ? (item.sort_year > 0 && item.sort_year < 2024) : String(item.sort_year) === state.yearFilter);
                    return matchTag && matchFeat && matchYear && (q === '' || hay.includes(q));
                });

                if (state.sortBy === 'newest') list = [...list].sort((a, b) => b.sort_year - a.sort_year);
                if (state.sortBy === 'oldest') list = [...list].sort((a, b) => a.sort_year - b.sort_year);
                if (state.sortBy === 'title') list = [...list].sort((a, b) => itemTitle(a).localeCompare(itemTitle(b)));
                return list;
            }

            function renderRecordCard(item, mode = 'select') {
                const isManage = mode === 'manage';
                const descLine = [item.year, item.organization, item.role].filter(Boolean).join(' · ');
                const shortDesc = hasOverride(item) && item.override_description ? item.override_description : itemDesc(item);
                const titleText = itemTitle(item);
                const editForm = item.editing ? `
                    <div class="border-t border-indigo-200 bg-indigo-50/40 px-4 pb-3.5 pt-3">
                        <p class="text-xs font-semibold text-indigo-800">Edit Lokal — khusus untuk CV ini (data asli di Master Portfolio tidak berubah)</p>
                        <div class="mt-2.5 grid gap-2.5 sm:grid-cols-2">
                            <label class="block text-[11px] font-semibold text-slate-600">Judul di CV ini
                                <input type="text" data-override-title="${item.id}" value="${esc(item.override_title || '')}" placeholder="${esc(item.title)}"
                                       class="mt-1 h-9 w-full rounded-lg border border-slate-200 bg-white px-2.5 text-xs text-slate-800 focus:border-indigo-500 focus:outline-none">
                            </label>
                            <label class="block text-[11px] font-semibold text-slate-600">Deskripsi singkat di CV ini
                                <input type="text" data-override-description="${item.id}" value="${esc(item.override_description || '')}" placeholder="${esc(item.description)}"
                                       class="mt-1 h-9 w-full rounded-lg border border-slate-200 bg-white px-2.5 text-xs text-slate-800 focus:border-indigo-500 focus:outline-none">
                            </label>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-xs font-semibold">
                            <button type="button" data-close-edit="${item.id}" class="rounded-md bg-indigo-600 px-3 py-1 text-white hover:bg-indigo-700 cursor-pointer">Simpan</button>
                            <button type="button" data-reset-override="${item.id}" class="text-slate-600 hover:text-slate-900 hover:underline cursor-pointer">Kembalikan ke Asli</button>
                        </div>
                    </div>` : '';

                if (isManage) {
                    return `
                        <div ${!item.editing ? `draggable="true" data-drag-item="${item.id}"` : ''}
                             class="rounded-xl border border-slate-200 bg-white transition hover:border-slate-300">
                            <div class="flex items-center gap-3 p-3.5">
                                <span class="cursor-grab text-slate-400 hover:text-slate-600" title="Seret untuk mengubah urutan" aria-hidden="true">⋮⋮</span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="truncate text-sm font-semibold text-slate-900">${esc(titleText)}</p>
                                        ${hasOverride(item) ? '<span class="rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700">Diedit Lokal</span>' : ''}
                                    </div>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">${esc([descLine, shortDesc].filter(Boolean).join(' — '))}</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-1.5">
                                    <button type="button" data-move-item="${item.id}:up" class="rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer" title="Geser naik">↑</button>
                                    <button type="button" data-move-item="${item.id}:down" class="rounded-md border border-slate-200 bg-white px-2 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer" title="Geser turun">↓</button>
                                    <button type="button" data-edit-record="${item.id}" class="rounded-md border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 cursor-pointer">Edit Lokal</button>
                                </div>
                            </div>
                            ${editForm}
                        </div>`;
                }

                return `
                    <div class="rounded-xl border transition ${item.selected ? 'border-indigo-500 bg-indigo-50/50 shadow-2xs' : 'border-slate-200 bg-white hover:border-slate-300'}">
                        <label class="flex cursor-pointer items-start gap-3.5 p-3.5">
                            <input type="checkbox" class="sr-only" data-record="${item.id}" ${item.selected ? 'checked' : ''}>
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-md border transition ${item.selected ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 bg-white'}" aria-hidden="true">
                                ${item.selected ? '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>' : ''}
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold text-slate-900">${esc(item.organization ? `${titleText} — ${item.organization}` : titleText)}</span>
                                    ${item.year ? `<span class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-600">${esc(item.year)}</span>` : ''}
                                </span>
                                ${shortDesc ? `<span class="mt-1 block text-xs leading-relaxed text-slate-500">${esc(item.role ? `${item.role} · ${shortDesc}` : shortDesc)}</span>` : ''}
                            </span>
                        </label>
                    </div>`;
            }

            function renderStep3Portfolio() {
                const recordSections = state.sections.filter((s) => s.type === 'records');
                let sec = activeSection();
                if (!sec || sec.type !== 'records') {
                    sec = recordSections.find((s) => (s.items || []).length > 0)
                        || recordSections.find((s) => s.key === 'work-experience')
                        || recordSections[0];
                    state.active_section = sec.key;
                }

                const totalAvailableItems = recordSections.reduce((acc, s) => acc + (s.items || []).length, 0);
                const smartTabs = recordSections.filter((rs) =>
                    coreSixCategories.includes(rs.key)
                    || (rs.items || []).length > 0
                    || selectedItems(rs).length > 0
                    || rs.key === sec.key
                );
                const hasHiddenCategories = recordSections.length > smartTabs.length;
                const shownTabs = state.showAllCategories ? recordSections : smartTabs;

                const tagSet = new Set();
                (sec.items || []).forEach((i) => {
                    const itemTags = Array.isArray(i.tags) && i.tags.length > 0 ? i.tags : (i.tag ? [i.tag] : []);
                    itemTags.forEach((t) => tagSet.add(t));
                });
                const tags = ['Semua', ...tagSet];
                if (!tags.includes(state.tag)) state.tag = 'Semua';

                const years = ['Semua', ...[...new Set((sec.items || []).map((i) => i.sort_year).filter((y) => y >= 2024))].sort((a, b) => b - a).map(String)];
                if ((sec.items || []).some((i) => i.sort_year > 0 && i.sort_year < 2024)) years.push('< 2024');
                if (!years.includes(state.yearFilter)) state.yearFilter = 'Semua';

                const records = visibleRecords(sec);
                const allSelected = records.length > 0 && records.every((i) => i.selected);
                const hasExtraFilter = state.tag !== 'Semua' || state.yearFilter !== 'Semua' || state.featuredOnly || state.sortBy !== 'custom';
                const categoryAddUrl = sec.master_url || masterMeta.portfolio_url;

                const emptyMasterBanner = totalAvailableItems === 0
                    ? `<div class="flex flex-col gap-3 rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-bold text-[#132C46]">Master Portfolio Anda masih kosong</p>
                                <p class="mt-0.5 text-[11.5px] text-[#1E3A5F]">Isi data Pendidikan, Pengalaman Kerja, Proyek, Sertifikasi, atau Keahlian terlebih dahulu agar bisa dicentang di sini.</p>
                            </div>
                            <a href="${esc(masterMeta.portfolio_url)}"
                               class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#2264A8]">
                                Isi Master Portfolio Sekarang →
                            </a>
                       </div>`
                    : '';

                const recordListHtml = (sec.items || []).length === 0
                    ? `<div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-4 py-8 text-center">
                            <p class="text-xs font-semibold text-slate-700">Belum ada data <strong>${esc(sectionLabel(sec))}</strong> di Master Portfolio.</p>
                            <p class="mt-1 text-[11.5px] text-slate-500">Tambahkan data pada submodul ini lalu kembali ke CV Builder untuk mencentangnya.</p>
                            <a href="${esc(categoryAddUrl)}"
                               class="mt-3 inline-flex items-center justify-center rounded-lg bg-[#2B77C5] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#2264A8]">
                                + Tambah ${esc(sectionLabel(sec))} di Master Portfolio
                            </a>
                       </div>`
                    : (records.length === 0
                        ? `<p class="rounded-xl border border-dashed border-slate-300 px-4 py-8 text-center text-xs text-slate-500">Tidak ada item portofolio yang cocok dengan kata kunci atau filter.</p>`
                        : records.map((item) => renderRecordCard(item, 'select')).join(''));

                return `
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">3. Select Portfolio — ${esc(sectionLabel(sec))}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Pilih kategori dari Master Portfolio asli Anda, lalu centang item yang ingin masuk ke CV.</p>
                        </div>
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">${selectedItems(sec).length} item dipilih</span>
                    </div>

                    ${emptyMasterBanner}

                    ${(!sec.enabled && selectedItems(sec).length > 0) ? `
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-amber-200 bg-amber-50 px-3.5 py-2.5 text-xs text-amber-800">
                            <span>Kategori <strong>${esc(sectionLabel(sec))}</strong> sedang disembunyikan di CV.</span>
                            <button type="button" data-toggle-section="${sec.key}" class="font-semibold underline cursor-pointer">Tampilkan Kembali</button>
                        </div>` : ''}

                    <div class="flex flex-wrap gap-2">
                        ${shownTabs.map((rs) => `
                            <button type="button" data-select-section="${rs.key}"
                                    class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition cursor-pointer ${rs.key === sec.key ? 'border-indigo-600 bg-indigo-600 text-white shadow-2xs' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50'}">
                                ${esc(sectionLabel(rs))} (${selectedItems(rs).length}/${(rs.items || []).length})
                            </button>`).join('')}
                        ${hasHiddenCategories ? `
                            <button type="button" data-toggle-all-categories
                                    class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 cursor-pointer">
                                ${state.showAllCategories ? 'Ringkas Kategori' : `Semua ${recordSections.length} Kategori`}
                            </button>` : ''}
                    </div>

                    <div class="space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="relative min-w-0 flex-1">
                                <span class="sr-only">Cari item portofolio</span>
                                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                <input type="search" data-search value="${esc(state.search)}" placeholder="Cari ${esc(sectionLabel(sec).toLowerCase())}..."
                                       class="h-10 w-full rounded-lg border border-slate-200 bg-white pl-9 pr-3 text-xs text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            </label>
                            <button type="button" data-toggle-advanced-filter aria-expanded="${state.showAdvancedFilters || hasExtraFilter}"
                                    class="h-10 shrink-0 rounded-lg border px-3 text-xs font-semibold transition cursor-pointer ${(state.showAdvancedFilters || hasExtraFilter) ? 'border-indigo-300 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'}">
                                Filter Lanjutan
                            </button>
                        </div>

                        ${(state.showAdvancedFilters || hasExtraFilter) ? `
                            <div class="flex flex-wrap items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2.5">
                                <select data-tag aria-label="Filter tag" class="h-8.5 rounded-md border border-slate-200 bg-white px-2.5 text-xs text-slate-700 focus:border-indigo-500 focus:outline-none cursor-pointer">
                                    ${tags.map((t) => `<option value="${esc(t)}" ${t === state.tag ? 'selected' : ''}>Topik: ${esc(t)}</option>`).join('')}
                                </select>
                                <select data-year aria-label="Filter tahun" class="h-8.5 rounded-md border border-slate-200 bg-white px-2.5 text-xs text-slate-700 focus:border-indigo-500 focus:outline-none cursor-pointer">
                                    ${years.map((y) => `<option value="${esc(y)}" ${y === state.yearFilter ? 'selected' : ''}>Tahun: ${esc(y)}</option>`).join('')}
                                </select>
                                <button type="button" data-toggle-featured aria-pressed="${state.featuredOnly}"
                                        class="h-8.5 rounded-md border px-2.5 text-xs font-semibold transition cursor-pointer ${state.featuredOnly ? 'border-amber-400 bg-amber-50 text-amber-800' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'}">
                                    ★ Unggulan
                                </button>
                                <select data-sort aria-label="Urutkan" class="h-8.5 rounded-md border border-slate-200 bg-white px-2.5 text-xs text-slate-700 focus:border-indigo-500 focus:outline-none cursor-pointer">
                                    <option value="custom" ${state.sortBy === 'custom' ? 'selected' : ''}>Urut: Standar</option>
                                    <option value="newest" ${state.sortBy === 'newest' ? 'selected' : ''}>Urut: Terbaru</option>
                                    <option value="oldest" ${state.sortBy === 'oldest' ? 'selected' : ''}>Urut: Terlama</option>
                                    <option value="title" ${state.sortBy === 'title' ? 'selected' : ''}>Urut: A–Z</option>
                                </select>
                            </div>` : ''}
                    </div>

                    <div id="record-list" class="space-y-2.5">
                        ${recordListHtml}
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-3">
                        <p class="text-xs text-slate-500">Hanya item aktif dari <a href="${esc(masterMeta.portfolio_url)}" class="font-semibold text-[#2B77C5] hover:underline">Master Portfolio</a> akun Anda yang muncul di sini.</p>
                        ${records.length > 0 ? `
                            <button type="button" data-select-all class="text-xs font-semibold text-indigo-600 hover:underline cursor-pointer">
                                ${allSelected ? 'Batal Pilih Semua' : 'Pilih Semua di Kategori Ini'}
                            </button>` : ''}
                    </div>`;
            }

            function renderStep4Manage() {
                const recordSections = state.sections.filter((s) => s.type === 'records');
                const populatedRecordSections = recordSections.filter((s) => (s.items || []).length > 0 || selectedItems(s).length > 0);
                const visibleOrderSections = state.sections.filter((s) =>
                    s.type !== 'records' || (s.items || []).length > 0 || selectedItems(s).length > 0
                );
                const hiddenEmptyCount = recordSections.length - populatedRecordSections.length;

                let sec = activeSection();
                if (!sec || sec.type !== 'records' || ((sec.items || []).length === 0 && selectedItems(sec).length === 0 && populatedRecordSections.length > 0)) {
                    sec = populatedRecordSections.find((s) => selectedItems(s).length > 0)
                        || populatedRecordSections[0]
                        || recordSections[0];
                    state.active_section = sec.key;
                }
                const chosenItems = selectedItems(sec);

                return `
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">4. Manage Content</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Atur urutan bagian CV (tampil/sembunyikan atau naik/turun) dan gunakan Edit Lokal untuk mengubah teks khusus CV ini.</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-4 space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">1. Urutan &amp; Tampilan Bagian CV</h3>
                            <span class="text-[11px] text-slate-500">Klik ↑ / ↓ atau seret baris untuk mengubah posisi</span>
                        </div>
                        <div class="space-y-1.5">
                            ${visibleOrderSections.map((s, idx) => `
                                <div draggable="true" data-drag-section="${s.key}"
                                     class="flex items-center justify-between gap-2 rounded-lg border px-3 py-2 text-xs transition ${s.key === sec.key ? 'border-indigo-300 bg-indigo-50/40' : 'border-slate-200 bg-white'}">
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span class="cursor-grab text-slate-400" title="Seret untuk mengurutkan" aria-hidden="true">⋮⋮</span>
                                        ${s.type === 'records'
                                            ? `<button type="button" data-select-section="${s.key}" class="truncate font-semibold text-slate-800 hover:text-indigo-600 cursor-pointer">${esc(sectionLabel(s))}</button>`
                                            : `<span class="truncate font-semibold text-slate-800">${esc(sectionLabel(s))}</span>`}
                                        ${s.type === 'records' ? `<span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-500">${selectedItems(s).length} dipilih</span>` : ''}
                                    </div>
                                    <div class="flex shrink-0 items-center gap-1.5">
                                        <button type="button" data-move-section="${s.key}:up" ${idx === 0 ? 'disabled' : ''} title="Geser ke atas" class="rounded border border-slate-200 bg-white px-2 py-1 font-semibold text-slate-600 hover:bg-slate-50 disabled:opacity-35 cursor-pointer">↑</button>
                                        <button type="button" data-move-section="${s.key}:down" ${idx === visibleOrderSections.length - 1 ? 'disabled' : ''} title="Geser ke bawah" class="rounded border border-slate-200 bg-white px-2 py-1 font-semibold text-slate-600 hover:bg-slate-50 disabled:opacity-35 cursor-pointer">↓</button>
                                        <button type="button" data-toggle-section="${s.key}"
                                                class="min-w-[5.25rem] rounded-md px-2.5 py-1 text-[11px] font-semibold transition cursor-pointer ${s.enabled ? 'bg-indigo-600 text-white hover:bg-indigo-700' : 'bg-slate-200 text-slate-600 hover:bg-slate-300'}">
                                            ${s.enabled ? 'Tampil' : 'Sembunyi'}
                                        </button>
                                    </div>
                                </div>`).join('')}
                        </div>
                        ${hiddenEmptyCount > 0 ? `
                            <p class="pt-1 text-[11px] text-slate-500">${hiddenEmptyCount} kategori Master Portfolio lainnya masih kosong dan akan tampil otomatis setelah Anda mengisi data di <a href="${esc(masterMeta.portfolio_url)}" class="font-semibold text-[#2B77C5] hover:underline">Master Portfolio</a>.</p>` : ''}
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">2. Edit Lokal &amp; Urutan Item Terpilih</h3>
                                <p class="mt-0.5 text-[11px] text-slate-500">Ubah judul atau deskripsi item khusus untuk CV ini tanpa mengubah data asli di Master Portfolio.</p>
                            </div>
                        </div>

                        ${populatedRecordSections.length > 0 ? `
                            <div class="flex flex-wrap gap-1.5">
                                ${populatedRecordSections.map((rs) => `
                                    <button type="button" data-select-section="${rs.key}"
                                            class="rounded-lg border px-2.5 py-1 text-xs font-semibold transition cursor-pointer ${rs.key === sec.key ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100'}">
                                        ${esc(sectionLabel(rs))} (${selectedItems(rs).length})
                                    </button>`).join('')}
                            </div>` : ''}

                        <div class="space-y-2">
                            ${chosenItems.length === 0 ? `
                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-5 text-center">
                                    <p class="text-xs text-slate-600">Belum ada item <strong>${esc(sectionLabel(sec))}</strong> yang dipilih pada Langkah 3.</p>
                                    <button type="button" data-goto-step="3"
                                            class="mt-2.5 inline-flex items-center rounded-lg border border-indigo-200 bg-white px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 cursor-pointer">
                                        ← Pilih Item di Langkah 3
                                    </button>
                                </div>` : chosenItems.map((item) => renderRecordCard(item, 'manage')).join('')}
                        </div>
                    </div>`;
            }

            function renderStep5Template() {
                const colors = [
                    ['#4f46e5', 'Indigo'],
                    ['#1f3350', 'Navy'],
                    ['#2563eb', 'Cobalt'],
                    ['#059669', 'Emerald'],
                    ['#0f172a', 'Hitam'],
                    ['#8A2432', 'Crimson'],
                    ['#3B4754', 'Slate'],
                    ['#C9AC68', 'Gold'],
                    ['#46372F', 'Espresso'],
                ];
                const fonts = [
                    ['', 'Default Template'],
                    ["'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif", 'Plus Jakarta Sans'],
                    ["'Instrument Sans', ui-sans-serif, system-ui, sans-serif", 'Instrument Sans'],
                    ["Georgia, Cambria, 'Times New Roman', serif", 'Georgia Serif'],
                    ["Arial, Helvetica, sans-serif", 'Arial / Sans'],
                ];
                return `
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">5. Choose Template &amp; Gaya</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Pilih 1 dari ${init.templates.length} Master CV Templates dan sesuaikan warna aksen, font, margin, serta ukuran kertas.</p>
                    </div>

                    <div class="grid gap-2.5 sm:grid-cols-2">
                        ${init.templates.map((tpl) => {
                            const active = tpl.slug === state.template;
                            const layoutDesc = tpl.layout_label ? `Layout ${tpl.layout_label}` : ((tpl.slug === 'modern' || tpl.slug === 'executive') ? 'Layout 2 kolom sidebar gelap' : 'Layout 1 kolom bersih');
                            return `
                                <button type="button" data-pick-template="${tpl.slug}"
                                        class="flex items-center justify-between rounded-lg border p-3 text-left transition cursor-pointer ${active ? 'border-indigo-600 bg-indigo-50/70 ring-1 ring-indigo-600' : 'border-slate-200 bg-white hover:border-slate-300'}">
                                    <div>
                                        <p class="text-xs font-bold ${active ? 'text-indigo-700' : 'text-slate-900'}">${esc(tpl.code)} · ${esc(tpl.name)}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">${esc(layoutDesc)}</p>
                                    </div>
                                    ${active ? '<span class="rounded bg-indigo-600 px-2 py-0.5 text-[10px] font-semibold text-white">Dipilih</span>' : ''}
                                </button>`;
                        }).join('')}
                    </div>

                    <div class="grid gap-4 rounded-lg border border-slate-200 bg-slate-50/70 p-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold text-slate-700">Warna Aksen</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                ${colors.map(([hex, label]) => `
                                    <button type="button" data-style-accent="${hex}" title="${label}"
                                            class="flex h-7 w-7 items-center justify-center rounded-full border-2 transition cursor-pointer ${state.style.accent === hex ? 'border-slate-900 scale-110' : 'border-white shadow-xs'}"
                                            style="background-color: ${hex}">
                                        ${state.style.accent === hex ? '<span class="h-2 w-2 rounded-full bg-white"></span>' : ''}
                                    </button>`).join('')}
                            </div>
                        </div>

                        <label class="block text-xs font-semibold text-slate-700">Tipografi / Font
                            <select data-style-font class="${inputClass()} cursor-pointer">
                                ${fonts.map(([val, label]) => `<option value="${esc(val)}" ${state.style.font === val ? 'selected' : ''}>${esc(label)}</option>`).join('')}
                            </select>
                        </label>

                        <label class="block text-xs font-semibold text-slate-700">Margin Kertas
                            <select data-style-margin class="${inputClass()} cursor-pointer">
                                <option value="compact" ${state.style.margin === 'compact' ? 'selected' : ''}>Rapat (Compact)</option>
                                <option value="normal" ${state.style.margin === 'normal' ? 'selected' : ''}>Normal (Standar A4)</option>
                                <option value="relaxed" ${state.style.margin === 'relaxed' ? 'selected' : ''}>Lega (Relaxed)</option>
                            </select>
                        </label>

                        <label class="block text-xs font-semibold text-slate-700">Ukuran Kertas
                            <select data-style-paper class="${inputClass()} cursor-pointer">
                                <option value="a4" ${state.style.paperSize === 'a4' ? 'selected' : ''}>A4 (210 × 297 mm)</option>
                                <option value="letter" ${state.style.paperSize === 'letter' ? 'selected' : ''}>Letter (8.5 × 11 in)</option>
                            </select>
                        </label>
                    </div>`;
            }

            function renderStep6Preview() {
                const enabledCount = state.sections.filter((s) => s.enabled).length;
                const totalSelected = state.sections.reduce((acc, s) => acc + selectedItems(s).length, 0);
                return `
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">6. Live Preview</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Periksa tata letak final pada panel pratinjau di sebelah kanan sebelum menyimpan atau ekspor PDF.</p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-slate-200 p-3.5">
                            <p class="text-[11px] font-medium text-slate-500">Template Aktif</p>
                            <p class="mt-1 text-sm font-bold text-slate-900 uppercase">${esc(state.template)}</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 p-3.5">
                            <p class="text-[11px] font-medium text-slate-500">Section Aktif</p>
                            <p class="mt-1 text-sm font-bold text-slate-900">${enabledCount} / ${state.sections.length}</p>
                        </div>
                        <div class="rounded-lg border border-slate-200 p-3.5">
                            <p class="text-[11px] font-medium text-slate-500">Record Terpilih</p>
                            <p class="mt-1 text-sm font-bold text-indigo-600">${totalSelected} item</p>
                        </div>
                    </div>

                    <div class="rounded-lg border border-indigo-200 bg-indigo-50/60 p-4 text-xs leading-relaxed text-slate-700">
                        <p class="font-semibold text-indigo-900">Siap Cetak (${state.style.paperSize === 'letter' ? 'US Letter' : 'A4'})</p>
                        <p class="mt-1">Tampilan di panel kanan identik dengan hasil cetak/Export PDF. Jika ada bagian yang terlalu padat, Anda dapat menyesuaikan margin atau menonaktifkan section di Langkah 4 (Manage Content).</p>
                    </div>`;
            }

            function renderStep7Export() {
                return `
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">7. Save &amp; Export</h2>
                        <p class="mt-0.5 text-xs text-slate-500">Simpan snapshot riwayat versi, unduh PDF, atau publikasikan CV secara eksplisit.</p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-slate-200 p-4">
                            <p class="text-xs font-bold text-slate-900">Snapshot Riwayat</p>
                            <p class="mt-1 text-[11px] text-slate-500">Lindungi konfigurasi CV saat ini sebelum perubahan besar.</p>
                            <button type="button" data-action="snapshot" class="mt-3 w-full rounded-lg border border-slate-300 bg-white py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                                Simpan Snapshot
                            </button>
                        </div>
                        <div class="rounded-lg border border-slate-200 p-4">
                            <p class="text-xs font-bold text-slate-900">Ekspor Dokumen</p>
                            <p class="mt-1 text-[11px] text-slate-500">Cetak atau simpan sebagai PDF (${state.style.paperSize.toUpperCase()}).</p>
                            <button type="button" data-action="export" class="mt-3 w-full rounded-lg bg-indigo-600 py-2 text-xs font-semibold text-white hover:bg-indigo-700 cursor-pointer">
                                Export PDF
                            </button>
                        </div>
                        <div class="rounded-lg border border-slate-200 p-4">
                            <p class="text-xs font-bold text-slate-900">Publikasi CV</p>
                            <p class="mt-1 text-[11px] text-slate-500">URL: portocv.id/cv/${esc(state.meta.publicSlug || 'draft-cv')}</p>
                            <button type="button" data-action="publish" class="mt-3 w-full rounded-lg bg-slate-900 py-2 text-xs font-semibold text-white hover:bg-slate-800 cursor-pointer">
                                Publish CV
                            </button>
                        </div>
                    </div>

                    <div class="rounded-lg border border-slate-200 p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Riwayat Snapshot Tersimpan</h3>
                        ${state.snapshots.length === 0
                            ? `<p class="mt-2 text-xs text-slate-500">Belum ada snapshot tersimpan untuk CV ini.</p>`
                            : `<ul class="mt-2.5 divide-y divide-slate-100 text-xs">
                                ${state.snapshots.map((snap) => `
                                    <li class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                                        <div class="min-w-0">
                                            <p><strong class="text-slate-900">${esc(snap.version)}</strong> — ${esc(snap.note || 'Snapshot tersimpan')}</p>
                                            <p class="mt-0.5 text-[11px] text-slate-400">${esc(snap.created_at ? store.formatDateTime(snap.created_at) : (snap.time || '-'))}</p>
                                        </div>
                                        ${snap.data ? `<button type="button" data-restore-snapshot="${esc(snap.snapshot_id)}" class="rounded-md border border-indigo-200 bg-indigo-50 px-2.5 py-1 text-[11px] font-semibold text-indigo-700 hover:bg-indigo-100 cursor-pointer">Pulihkan Versi Ini</button>` : ''}
                                    </li>`).join('')}
                            </ul>`}
                    </div>`;
            }

            function renderStepFooter() {
                const hasPrev = state.step > 1;
                const hasNext = state.step < 7;
                const nextDisabled = state.step === 1 && !isStep1Valid();

                return `
                    <div class="mt-6 flex items-center justify-between gap-3 border-t border-slate-200 pt-4">
                        <div>
                            ${hasPrev ? `
                                <button type="button" data-prev-step
                                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 cursor-pointer">
                                    ← Sebelumnya
                                </button>` : ''}
                        </div>
                        <div>
                            ${hasNext ? `
                                <button type="button" data-next-step ${nextDisabled ? 'disabled' : ''}
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-indigo-700 ${nextDisabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'}">
                                    Selanjutnya →
                                </button>` : `
                                <a href="{{ route('cv.my-cvs') }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                    Kembali ke My CVs →
                                </a>`}
                        </div>
                    </div>`;
            }

            function renderEditor() {
                const views = {
                    1: renderStep1Create,
                    2: renderStep2Personal,
                    3: renderStep3Portfolio,
                    4: renderStep4Manage,
                    5: renderStep5Template,
                    6: renderStep6Preview,
                    7: renderStep7Export,
                };
                els.editor.innerHTML = (views[state.step] || renderStep1Create)() + renderStepFooter();
            }

            /* ---------- Panel Kanan: Live Preview Real-Time ---------- */
            function renderPreview() {
                window.CvPreviewRenderer.renderInto(els.sheet, state);
                saveStateForFullPreview();

                els.printPageStyle.textContent = `@page { size: ${state.style.paperSize === 'letter' ? 'letter' : 'A4'} portrait; margin: 0; }`;

                const zoomWidths = { fit: '540px', '85': '460px', '100': '680px' };
                els.printArea.style.maxWidth = zoomWidths[state.zoom] || '540px';

                requestAnimationFrame(() => {
                    const inner = els.sheet.firstElementChild;
                    const pages = inner && els.sheet.clientHeight > 0
                        ? Math.max(1, Math.ceil((inner.scrollHeight - 2) / els.sheet.clientHeight))
                        : 1;
                    els.pageIndicator.textContent = `Halaman 1 / ${pages}`;
                });
            }

            function renderAll() {
                if (els.topbarTitle) {
                    els.topbarTitle.textContent = String(state.meta.title || '').trim() || 'CV Baru (Belum Dinamai)';
                }
                if (els.templateSelect) {
                    els.templateSelect.value = state.template;
                }
                updateStatusIndicators(false);
                renderMobileTabs();
                renderStepper();
                renderEditor();
                renderPreview();
            }

            /* ---------- Interaksi & Event Handlers ---------- */
            function moveArrayItem(arr, index, delta) {
                const target = index + delta;
                if (index < 0 || target < 0 || target >= arr.length) return false;
                const [item] = arr.splice(index, 1);
                arr.splice(target, 0, item);
                return true;
            }

            function findItem(id) {
                return activeSection()?.items.find((i) => i.id === id);
            }

            function triggerSnapshot() {
                const saved = store.upsertFromBuilder(state, { mode: 'snapshot' });
                if (saved) {
                    state.meta.id = saved.id;
                    state.meta.version = saved.version;
                    state.meta.status = saved.status;
                    state.meta.statusLabel = saved.status;
                    state.snapshots = saved.snapshots;
                    state.published_data = saved.published_data;
                    state.published_at = saved.published_at;
                    state.meta.isNew = false;
                }
                saveStateForFullPreview(false);
                updateStatusIndicators(false);
                window.cvToast(`Snapshot ${state.meta.version} tersimpan.`);
                if (state.step === 7) renderEditor();
            }

            function triggerPublish() {
                const saved = store.upsertFromBuilder(state, { mode: 'publish' });
                if (saved) {
                    state.meta.id = saved.id;
                    state.meta.version = saved.version;
                    state.meta.status = 'Published';
                    state.meta.statusLabel = 'Published';
                    state.meta.isNew = false;
                    state.snapshots = saved.snapshots;
                    state.published_data = saved.published_data;
                    state.published_at = saved.published_at;
                }
                saveStateForFullPreview(false);
                updateStatusIndicators(false);
                window.cvToast(`CV dipublikasikan (${state.meta.version}) ke portocv.id/cv/${state.meta.publicSlug || store.slugify(state.meta.title)}.`);
                if (state.step === 7) renderEditor();
            }

            function setTemplate(slug) {
                state.template = slug;
                if (!state.style.customAccent) {
                    const tplMeta = (init.templates || []).find((t) => t.slug === slug);
                    state.style.accent = tplMeta?.default_accent || '#4f46e5';
                }
                els.templateSelect.value = slug;
                markDirty();
                renderPreview();
                if (state.step === 5) renderEditor();
            }

            function goToStep(targetStep) {
                const nextStep = Math.max(1, Math.min(7, Number(targetStep)));
                if (nextStep > 1 && !isStep1Valid()) {
                    window.cvToast('Lengkapi Nama CV dan Tujuan / Target Posisi CV terlebih dahulu.');
                    if (state.step !== 1) {
                        state.step = 1;
                        renderAll();
                    } else {
                        updateStep1Controls();
                    }
                    const titleInput = els.editor.querySelector('[data-meta="title"]');
                    const purposeInput = els.editor.querySelector('[data-meta="purpose"]');
                    if (titleInput && !String(state.meta.title || '').trim()) titleInput.focus();
                    else if (purposeInput && !String(state.meta.purpose || '').trim()) purposeInput.focus();
                    return;
                }
                state.step = nextStep;
                if (state.step === 6 && window.innerWidth < 1024) state.mobilePanel = 'preview';
                else if (window.innerWidth < 1024) state.mobilePanel = 'content';
                saveStateForFullPreview();
                renderAll();
            }

            document.addEventListener('click', (event) => {
                const btn = event.target.closest('button');
                if (!btn) return;

                if (btn.dataset.mobilePanel) {
                    state.mobilePanel = btn.dataset.mobilePanel;
                    renderMobileTabs();
                    if (state.mobilePanel === 'preview') renderPreview();
                } else if (btn.dataset.step) {
                    goToStep(btn.dataset.step);
                } else if (btn.hasAttribute('data-prev-step')) {
                    goToStep(state.step - 1);
                } else if (btn.hasAttribute('data-next-step')) {
                    goToStep(state.step + 1);
                } else if (btn.dataset.gotoStep) {
                    goToStep(btn.dataset.gotoStep);
                } else if (btn.dataset.selectSection) {
                    if (!isStep1Valid()) {
                        goToStep(2);
                        return;
                    }
                    state.active_section = btn.dataset.selectSection;
                    state.search = '';
                    state.tag = 'Semua';
                    state.yearFilter = 'Semua';
                    if (state.active_section === 'personal' || state.active_section === 'summary') state.step = 2;
                    else if (state.step !== 4) state.step = 3;
                    if (window.innerWidth < 1024) state.mobilePanel = 'content';
                    renderAll();
                } else if (btn.dataset.toggleSection) {
                    const sec = section(btn.dataset.toggleSection);
                    sec.enabled = !sec.enabled;
                    markDirty();
                    renderAll();
                } else if (btn.dataset.moveSection) {
                    const [key, dir] = btn.dataset.moveSection.split(':');
                    const visibleList = state.sections.filter((s) =>
                        s.type !== 'records' || (s.items || []).length > 0 || selectedItems(s).length > 0
                    );
                    const visIdx = visibleList.findIndex((s) => s.key === key);
                    const targetVis = visibleList[visIdx + (dir === 'up' ? -1 : 1)];
                    if (targetVis) {
                        const fromIdx = state.sections.findIndex((s) => s.key === key);
                        const toIdx = state.sections.findIndex((s) => s.key === targetVis.key);
                        const [moved] = state.sections.splice(fromIdx, 1);
                        state.sections.splice(toIdx, 0, moved);
                        markDirty();
                        renderAll();
                    }
                } else if (btn.hasAttribute('data-sync-master-profile')) {
                    state.personal = store.clone(masterPersonal);
                    state.summary = masterSummary;
                    markDirty();
                    renderEditor();
                    renderPreview();
                    window.cvToast('Biodata dimuat ulang dari Master Portfolio.');
                } else if (btn.hasAttribute('data-toggle-all-categories')) {
                    state.showAllCategories = !state.showAllCategories;
                    renderEditor();
                } else if (btn.dataset.moveItem) {
                    const [id, dir] = btn.dataset.moveItem.split(':');
                    const sec = activeSection();
                    const chosen = selectedItems(sec);
                    const chosenIdx = chosen.findIndex((i) => i.id === id);
                    const targetChosen = chosen[chosenIdx + (dir === 'up' ? -1 : 1)];
                    if (targetChosen) {
                        const fromIdx = sec.items.findIndex((i) => i.id === id);
                        const toIdx = sec.items.findIndex((i) => i.id === targetChosen.id);
                        const [moved] = sec.items.splice(fromIdx, 1);
                        sec.items.splice(toIdx, 0, moved);
                        markDirty();
                        renderEditor();
                        renderPreview();
                    }
                } else if (btn.hasAttribute('data-toggle-advanced-filter')) {
                    state.showAdvancedFilters = !state.showAdvancedFilters;
                    renderEditor();
                } else if (btn.dataset.toggleFeatured !== undefined && btn.hasAttribute('data-toggle-featured')) {
                    state.featuredOnly = !state.featuredOnly;
                    renderEditor();
                } else if (btn.dataset.editRecord) {
                    const item = findItem(btn.dataset.editRecord);
                    item.editing = !item.editing;
                    renderEditor();
                } else if (btn.dataset.closeEdit) {
                    findItem(btn.dataset.closeEdit).editing = false;
                    renderEditor();
                } else if (btn.dataset.resetOverride) {
                    const item = findItem(btn.dataset.resetOverride);
                    item.override_title = null;
                    item.override_description = null;
                    item.editing = false;
                    markDirty();
                    renderEditor();
                    renderPreview();
                } else if (btn.hasAttribute('data-select-all')) {
                    const sec = activeSection();
                    const records = visibleRecords(sec);
                    const allSelected = records.length > 0 && records.every((i) => i.selected);
                    records.forEach((i) => { i.selected = !allSelected; });
                    if (!allSelected && records.length > 0) sec.enabled = true;
                    markDirty();
                    renderEditor();
                    renderPreview();
                } else if (btn.dataset.pickTemplate) {
                    setTemplate(btn.dataset.pickTemplate);
                } else if (btn.dataset.styleAccent) {
                    state.style.accent = btn.dataset.styleAccent;
                    state.style.customAccent = true;
                    markDirty();
                    renderEditor();
                    renderPreview();
                } else if (btn.dataset.zoom) {
                    state.zoom = btn.dataset.zoom;
                    document.querySelectorAll('.pv-zoom-btn').forEach((z) => {
                        const active = z.dataset.zoom === state.zoom;
                        z.classList.toggle('bg-white', active);
                        z.classList.toggle('text-indigo-600', active);
                        z.classList.toggle('shadow-2xs', active);
                        z.classList.toggle('text-slate-600', !active);
                    });
                    renderPreview();
                } else if (btn.dataset.action === 'snapshot') {
                    triggerSnapshot();
                } else if (btn.dataset.action === 'publish') {
                    triggerPublish();
                } else if (btn.dataset.action === 'export') {
                    window.print();
                } else if (btn.dataset.restoreSnapshot) {
                    const result = store.restoreSnapshot(state.meta.id, btn.dataset.restoreSnapshot);
                    if (result?.item?.draft_data) {
                        hydrateFromDraftObject(result.item.draft_data, result.item);
                        saveStateForFullPreview(false);
                        renderAll();
                        window.cvToast(`Versi ${result.snapshot.version} dipulihkan ke draft aktif.`);
                    }
                }
            });

            document.addEventListener('change', (event) => {
                const target = event.target;
                if (target.dataset.record) {
                    const sec = activeSection();
                    const item = findItem(target.dataset.record);
                    item.selected = target.checked;
                    if (item.selected && sec) sec.enabled = true;
                    if (!item.selected) item.editing = false;
                    markDirty();
                    renderEditor();
                    renderPreview();
                } else if (target.hasAttribute('data-tag')) {
                    state.tag = target.value;
                    renderEditor();
                } else if (target.hasAttribute('data-year')) {
                    state.yearFilter = target.value;
                    renderEditor();
                } else if (target.hasAttribute('data-sort')) {
                    state.sortBy = target.value;
                    renderEditor();
                } else if (target.dataset.meta === 'language') {
                    state.meta.language = target.value;
                    markDirty();
                } else if (target.hasAttribute('data-style-font')) {
                    state.style.font = target.value;
                    markDirty();
                    renderPreview();
                } else if (target.hasAttribute('data-style-margin')) {
                    state.style.margin = target.value;
                    markDirty();
                    renderPreview();
                } else if (target.hasAttribute('data-style-paper')) {
                    state.style.paperSize = target.value;
                    markDirty();
                    renderPreview();
                }
            });

            document.addEventListener('input', (event) => {
                const target = event.target;
                if (target.dataset.meta) {
                    state.meta[target.dataset.meta] = target.value;
                    if (target.dataset.meta === 'title') {
                        els.topbarTitle.textContent = target.value.trim() || 'CV Baru (Belum Dinamai)';
                        if (!state.meta.slugManual) {
                            const autoSlug = target.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                            state.meta.publicSlug = autoSlug;
                            const slugInput = els.editor.querySelector('[data-meta="publicSlug"]');
                            if (slugInput) slugInput.value = autoSlug;
                        }
                    }
                    if (target.dataset.meta === 'publicSlug') {
                        state.meta.slugManual = target.value.trim() !== '';
                    }
                    updateStep1Controls();
                    markDirty();
                    return;
                }
                if (target.dataset.personal) {
                    state.personal[target.dataset.personal] = target.value;
                } else if (target.hasAttribute('data-summary')) {
                    state.summary = target.value;
                } else if (target.hasAttribute('data-search')) {
                    state.search = target.value;
                    const cursor = target.selectionStart;
                    renderEditor();
                    const nextSearch = els.editor.querySelector('[data-search]');
                    if (nextSearch) {
                        nextSearch.focus();
                        nextSearch.setSelectionRange(cursor, cursor);
                    }
                    return;
                } else if (target.dataset.overrideTitle) {
                    findItem(target.dataset.overrideTitle).override_title = target.value.trim() || null;
                } else if (target.dataset.overrideDescription) {
                    findItem(target.dataset.overrideDescription).override_description = target.value.trim() || null;
                } else {
                    return;
                }
                markDirty();
                renderPreview();
            });

            /* Drag-and-drop Section & Item */
            document.addEventListener('dragstart', (event) => {
                if (event.target.closest('input, textarea, select, button')) {
                    event.preventDefault();
                    return;
                }
                const secEl = event.target.closest('[data-drag-section]');
                const itemEl = event.target.closest('[data-drag-item]');
                if (secEl) {
                    state.dragSectionKey = secEl.dataset.dragSection;
                    state.dragItemId = null;
                    event.dataTransfer.effectAllowed = 'move';
                } else if (itemEl) {
                    state.dragItemId = itemEl.dataset.dragItem;
                    state.dragSectionKey = null;
                    event.dataTransfer.effectAllowed = 'move';
                }
            });

            document.addEventListener('dragover', (event) => {
                if (state.dragSectionKey && event.target.closest('[data-drag-section]')) {
                    event.preventDefault();
                } else if (state.dragItemId && event.target.closest('[data-drag-item]')) {
                    event.preventDefault();
                }
            });

            document.addEventListener('drop', (event) => {
                const secTarget = event.target.closest('[data-drag-section]');
                const itemTarget = event.target.closest('[data-drag-item]');

                if (state.dragSectionKey && secTarget) {
                    event.preventDefault();
                    const fromIdx = state.sections.findIndex((s) => s.key === state.dragSectionKey);
                    const toIdx = state.sections.findIndex((s) => s.key === secTarget.dataset.dragSection);
                    if (fromIdx !== -1 && toIdx !== -1 && fromIdx !== toIdx) {
                        const [moved] = state.sections.splice(fromIdx, 1);
                        state.sections.splice(toIdx, 0, moved);
                        markDirty();
                        renderAll();
                    }
                } else if (state.dragItemId && itemTarget) {
                    event.preventDefault();
                    const sec = activeSection();
                    const fromIdx = sec.items.findIndex((i) => i.id === state.dragItemId);
                    const toIdx = sec.items.findIndex((i) => i.id === itemTarget.dataset.dragItem);
                    if (fromIdx !== -1 && toIdx !== -1 && fromIdx !== toIdx) {
                        const [moved] = sec.items.splice(fromIdx, 1);
                        sec.items.splice(toIdx, 0, moved);
                        markDirty();
                        renderEditor();
                        renderPreview();
                    }
                }
                state.dragSectionKey = null;
                state.dragItemId = null;
            });

            els.templateSelect.addEventListener('change', () => setTemplate(els.templateSelect.value));
            els.openFullPreview.addEventListener('pointerdown', () => saveStateForFullPreview(true));
            els.openFullPreview.addEventListener('click', () => saveStateForFullPreview(true));
            document.getElementById('btn-snapshot').addEventListener('click', triggerSnapshot);
            document.getElementById('btn-publish').addEventListener('click', triggerPublish);
            els.exportBtn.addEventListener('click', () => window.print());

            const appDrawer = document.getElementById('mobile-app-sidebar');
            document.getElementById('open-app-sidebar')?.addEventListener('click', () => appDrawer?.classList.remove('hidden'));
            appDrawer?.querySelector('[data-close-app-sidebar]')?.addEventListener('click', () => appDrawer.classList.add('hidden'));

            window.addEventListener('pagehide', () => saveStateForFullPreview(false));
            window.addEventListener('beforeunload', () => saveStateForFullPreview(false));
            window.addEventListener('resize', renderPreview);
            renderAll();
        })();
    </script>
@endpush
