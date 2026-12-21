@extends('layouts.cv-app')

@section('title', 'CV Templates (6 Master A4) — PortoCV')
@section('body_class', 'min-h-dvh bg-slate-100 text-slate-900 antialiased')

@push('styles')
    @include('cv.partials.live-preview-styles')
    <style>
        .tpl-thumb-frame .pv-sheet {
            font-size: 1.68cqw;
            pointer-events: none;
            user-select: none;
            border: 0;
            box-shadow: none;
        }
    </style>
@endpush

@section('body')
    <div class="min-h-dvh lg:flex">
        {{-- Sidebar Utama ProjectCV --}}
        <div class="hidden lg:flex lg:shrink-0">
            <div class="sticky top-0 h-dvh">
                @include('cv.partials.projectcv-sidebar', [
                    'activeMenu' => 'cv-templates',
                    'panelSubtitle' => 'Panel Registered User',
                ])
            </div>
        </div>

        {{-- Drawer Mobile (< lg) --}}
        <div id="mobile-tpl-sidebar" class="fixed inset-0 z-50 hidden lg:hidden">
            <div class="absolute inset-0 bg-slate-900/50" data-close-tpl-sidebar></div>
            <div class="relative h-full w-64 shadow-xl">
                @include('cv.partials.projectcv-sidebar', [
                    'activeMenu' => 'cv-templates',
                    'panelSubtitle' => 'Panel Registered User',
                ])
            </div>
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button"
                            id="open-tpl-sidebar"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-slate-200 text-slate-600 hover:bg-slate-50 lg:hidden cursor-pointer"
                            aria-label="Buka menu navigasi">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg font-bold text-slate-900">Galeri Template CV (6 Master A4)</h1>
                        <p class="text-xs text-slate-500">Pilih desain CV A4 siap cetak dan langsung sesuaikan di CV Builder.</p>
                    </div>
                </div>

                <a href="{{ route('cv.my-cvs') }}"
                   class="shrink-0 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    ← My CVs
                </a>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-7xl space-y-5">
                    {{-- Filter Kategori Layout --}}
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter jenis layout template">
                            <button type="button" data-tpl-filter="all" aria-selected="true"
                                    class="tpl-filter-btn rounded-lg bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white cursor-pointer">
                                Semua ({{ count($templates) }})
                            </button>
                            <button type="button" data-tpl-filter="1-kolom" aria-selected="false"
                                    class="tpl-filter-btn rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                1 Kolom ({{ collect($templates)->where('layout_key', '1-kolom')->count() }})
                            </button>
                            <button type="button" data-tpl-filter="2-kolom" aria-selected="false"
                                    class="tpl-filter-btn rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                2 Kolom ({{ collect($templates)->where('layout_key', '2-kolom')->count() }})
                            </button>
                        </div>
                        <p class="text-xs text-slate-500">Semua template menggunakan proporsi kertas A4 (210 × 297 mm)</p>
                    </div>

                    {{-- Grid 6 Kartu Template CV dengan Thumbnail Asli --}}
                    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($templates as $tpl)
                            <article class="tpl-card group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs transition hover:border-indigo-300 hover:shadow-md"
                                     data-layout="{{ $tpl['layout_key'] }}">
                                {{-- Thumbnail Live A4 Template --}}
                                <div class="border-b border-slate-200 bg-slate-100 p-4">
                                    <div class="tpl-thumb-frame pv-wrap mx-auto max-w-[270px] overflow-hidden rounded-sm border border-slate-200 bg-white shadow-sm transition duration-200 group-hover:scale-[1.015]">
                                        <div class="pv-sheet pv-t-{{ $tpl['slug'] }}" data-tpl-preview="{{ $tpl['slug'] }}"></div>
                                    </div>
                                </div>

                                {{-- Metadata & Aksi Kartu --}}
                                <div class="flex flex-1 flex-col justify-between p-4">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-0.5 text-[11px] font-bold text-indigo-700">
                                                {{ $tpl['code'] }}
                                            </span>
                                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">
                                                {{ $tpl['layout_label'] }}
                                            </span>
                                        </div>

                                        <h2 class="mt-2.5 text-base font-bold text-slate-900">
                                            {{ $tpl['code'] }} - {{ $tpl['name'] }}
                                        </h2>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                            {{ $tpl['description'] }}
                                        </p>
                                    </div>

                                    <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3">
                                        <a href="{{ route('cv.builder', ['new' => 1, 'step' => 1, 'template' => strtolower($tpl['code'])]) }}"
                                           class="inline-flex flex-1 items-center justify-center rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700">
                                            Gunakan Template
                                        </a>
                                        <a href="{{ route('cv.preview', ['template' => $tpl['slug']]) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                                            Preview A4
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const templates = {{ \Illuminate\Support\Js::from($templates) }};
            templates.forEach(function (tpl) {
                const sheetEl = document.querySelector(`[data-tpl-preview="${tpl.slug}"]`);
                if (sheetEl && window.CvPreviewRenderer) {
                    window.CvPreviewRenderer.renderInto(sheetEl, tpl.preview_state);
                }
            });

            const filterButtons = Array.from(document.querySelectorAll('.tpl-filter-btn'));
            const cards = Array.from(document.querySelectorAll('.tpl-card'));
            filterButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const filter = btn.dataset.tplFilter;
                    filterButtons.forEach(function (other) {
                        const active = other === btn;
                        other.setAttribute('aria-selected', String(active));
                        other.className = active
                            ? 'tpl-filter-btn rounded-lg bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-white cursor-pointer'
                            : 'tpl-filter-btn rounded-lg border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer';
                    });
                    cards.forEach(function (card) {
                        const visible = filter === 'all' || card.dataset.layout === filter;
                        card.classList.toggle('hidden', !visible);
                    });
                });
            });

            const drawer = document.getElementById('mobile-tpl-sidebar');
            document.getElementById('open-tpl-sidebar')?.addEventListener('click', () => drawer?.classList.remove('hidden'));
            drawer?.querySelector('[data-close-tpl-sidebar]')?.addEventListener('click', () => drawer.classList.add('hidden'));
        })();
    </script>
@endpush
