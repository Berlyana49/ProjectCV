@extends('layouts.cv-app')

@section('title', ($templateMeta['code'] ?? 'CV') . ' · Preview Penuh — PortoCV')
@section('body_class', 'min-h-dvh bg-[#eef2f6] text-[#111827] antialiased')

@push('styles')
    @include('cv.partials.live-preview-styles')
    <style>
        @page { size: A4 portrait; margin: 0; }
        .full-pv-paper-wrap {
            width: min(210mm, 100%);
        }

        .full-pv-paper-wrap.is-letter {
            width: min(215.9mm, 100%);
        }

        .full-pv-paper-wrap .pv-sheet {
            font-size: 10pt;
            min-height: 297mm;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }

        .full-pv-paper-wrap.is-letter .pv-sheet {
            min-height: 279.4mm;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .full-pv-shell {
                padding: 0 !important;
                margin: 0 !important;
                background: #ffffff !important;
            }
            .full-pv-paper-wrap {
                width: 100% !important;
                max-width: none !important;
            }
            .full-pv-paper-wrap .pv-sheet {
                border: 0 !important;
                box-shadow: none !important;
                font-size: 10pt !important;
            }
        }
    </style>
@endpush

@section('body')
    <div class="full-pv-shell min-h-dvh bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        {{-- Bar kontrol pratinjau penuh (disembunyikan saat cetak / Export PDF) --}}
        <div class="no-print w-full max-w-[210mm] flex flex-wrap items-center justify-between gap-3 mb-4">
            <div class="flex flex-wrap items-center gap-2">
                <a id="back-to-builder-link"
                   href="{{ route('cv.builder', array_filter(['resume' => 1, 'id' => $previewId, 'cv' => $previewId ? null : $cvId, 'template' => $template])) }}"
                   class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-700 shadow-xs transition hover:bg-slate-50">
                    ← Kembali ke CV Builder
                </a>
                <div class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-1.5 text-xs font-medium text-white shadow-xs">
                    <span id="full-pv-code" class="font-bold text-indigo-300">{{ $templateMeta['code'] ?? 'T1' }}</span>
                    <span id="full-pv-title">{{ $templateMeta['title'] ?? 'Live Preview Penuh' }}</span>
                </div>
            </div>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-1.5 rounded-full bg-indigo-600 px-4 py-1.5 text-xs font-semibold text-white shadow-xs transition hover:bg-indigo-700 cursor-pointer">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 9V2h12v7" />
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                    <rect x="6" y="14" width="12" height="8" />
                </svg>
                <span>Cetak / Export PDF</span>
            </button>
        </div>

        <main id="full-pv-wrap" class="full-pv-paper-wrap pv-wrap">
            <div id="full-pv-sheet" class="pv-sheet pv-t-{{ $template }}" aria-label="Pratinjau Penuh CV"></div>
        </main>
    </div>
@endsection

@push('scripts')
    @include('cv.partials.cv-storage-script')
    <script>
        (function () {
            const store = window.CvStorage;
            const ACTIVE_DRAFT_KEY = store.ACTIVE_DRAFT_KEY;
            const previewKey = {{ \Illuminate\Support\Js::from($previewKey) }};
            const previewId = {{ \Illuminate\Support\Js::from($previewId) }};
            const previewMode = {{ \Illuminate\Support\Js::from($previewMode) }};
            const autoPrint = {{ \Illuminate\Support\Js::from($autoPrint) }};
            const fallbackState = {{ \Illuminate\Support\Js::from($fallbackBuilder) }};
            const catalogMap = {{ \Illuminate\Support\Js::from($templateCatalog) }};
            const sheetEl = document.getElementById('full-pv-sheet');
            const wrapEl = document.getElementById('full-pv-wrap');
            const backLinkEl = document.getElementById('back-to-builder-link');
            function updatePageRule(paperSize) {
                let dynamicStyle = document.getElementById('full-preview-dynamic-page-style');
                if (!dynamicStyle) {
                    dynamicStyle = document.createElement('style');
                    dynamicStyle.id = 'full-preview-dynamic-page-style';
                    document.head.appendChild(dynamicStyle);
                }
                dynamicStyle.textContent = `@page { size: ${paperSize === 'letter' ? 'letter' : 'A4'} portrait; margin: 0; }`;
            }
            const codeEl = document.getElementById('full-pv-code');
            const titleEl = document.getElementById('full-pv-title');

            function loadDraftState() {
                if (previewId) {
                    const saved = store.findById(previewId);
                    if (saved) {
                        const targetData = (previewMode === 'published' && saved.published_data)
                            ? saved.published_data
                            : saved.draft_data;
                        if (targetData && Array.isArray(targetData.sections)) {
                            return targetData;
                        }
                    }
                }

                const candidateKeys = [ACTIVE_DRAFT_KEY, previewKey].filter((k, idx, arr) => k && arr.indexOf(k) === idx);
                for (const key of candidateKeys) {
                    try {
                        const raw = localStorage.getItem(key);
                        if (raw) {
                            const parsed = JSON.parse(raw);
                            if (parsed && Array.isArray(parsed.sections)) {
                                return parsed;
                            }
                        }
                    } catch (e) {
                        // Lanjutkan ke kandidat key berikutnya
                    }
                }
                return fallbackState;
            }

            function loadAndRender() {
                const state = loadDraftState();

                window.CvPreviewRenderer.renderInto(sheetEl, state);

                const paperSize = state.style?.paperSize === 'letter' ? 'letter' : 'a4';
                wrapEl?.classList.toggle('is-letter', paperSize === 'letter');
                updatePageRule(paperSize);

                if (backLinkEl) {
                    const params = new URLSearchParams({ resume: '1' });
                    const resolvedId = previewId || state.meta?.id;
                    if (resolvedId && String(resolvedId).startsWith('cv_')) {
                        params.set('id', String(resolvedId));
                    } else if (resolvedId) {
                        params.set('cv', String(resolvedId));
                    }
                    if (state.template) params.set('template', state.template);
                    backLinkEl.href = `{{ route('cv.builder') }}?${params.toString()}`;
                }

                const tplMeta = catalogMap[state.template];
                if (tplMeta) {
                    if (codeEl) codeEl.textContent = tplMeta.code;
                    const modeTag = previewMode === 'published' ? ' · Versi Publik' : '';
                    const cvName = state.meta?.title
                        ? `${state.meta.title} (${tplMeta.title})${modeTag}`
                        : `${tplMeta.title}${modeTag}`;
                    if (titleEl) titleEl.textContent = cvName;
                    document.title = `${cvName} — Preview Penuh — PortoCV`;
                }
            }

            window.addEventListener('storage', function (event) {
                if (event.key === ACTIVE_DRAFT_KEY || event.key === previewKey || event.key === store.LIST_KEY) {
                    loadAndRender();
                }
            });

            loadAndRender();
            if (autoPrint) {
                setTimeout(() => window.print(), 350);
            }
        })();
    </script>
@endpush
