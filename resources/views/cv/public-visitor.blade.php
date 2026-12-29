<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cv['full_name'] }} — Public CV PortoCV</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    @include('cv.partials.live-preview-styles')

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #f4f7fa;
            color: #0f172a;
        }

        .public-live-sheet .pv-sheet {
            font-size: 13px;
            aspect-ratio: auto;
            min-height: 760px;
            border: 0;
            box-shadow: none;
        }

        @media print {
            body {
                background-color: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .cv-sheet {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
            .public-live-sheet .pv-sheet {
                min-height: auto;
                font-size: 10pt;
            }
        }
    </style>
</head>
<body class="min-h-dvh antialiased">
    {{-- Clean Public Top Header Bar --}}
    <header class="no-print sticky top-0 z-20 border-b border-[#E5EBF2] bg-white">
        <div class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-8">
            <div class="flex flex-wrap items-center gap-3 min-w-0">
                <a href="{{ auth()->check() ? route('dashboard') : route('public-visitor') }}" class="text-[18px] font-bold tracking-tight text-[#132C46]">
                    PortoCV
                </a>
                <span class="hidden sm:inline-block h-4 w-px bg-[#CBD5E1]" aria-hidden="true"></span>
                <span id="public-cv-display-url" class="truncate text-[12.5px] text-[#64748B]">{{ $cv['display_url'] }}</span>
                <span id="public-cv-version-badge" class="inline-flex items-center rounded-md bg-[#EBF2FA] px-2.5 py-1 text-[11px] font-semibold text-[#1E3A5F]">
                    Snapshot Resmi {{ $cv['version'] }}
                </span>
            </div>

            <div class="flex items-center gap-2.5">
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-2 rounded-lg border border-[#CBD5E1] bg-white px-3.5 py-2 text-[12.5px] font-semibold text-[#132C46] transition hover:bg-slate-50 cursor-pointer">
                    <svg class="h-4 w-4 text-[#475569]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>
                    <span>Cetak</span>
                </button>

                <a id="public-cv-pdf-btn"
                   href="{{ route('cv.public.pdf', ['slug' => $cv['slug']]) }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-[#2B77C5] px-4 py-2 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Unduh PDF</span>
                </a>
            </div>
        </div>
    </header>

    {{-- Centered CV Sheet & Publication Info Sidebar --}}
    <main class="px-4 py-8 sm:px-6">
        <div class="mx-auto grid max-w-[1040px] grid-cols-1 gap-6 lg:grid-cols-[1fr_285px] items-start">
            {{-- Left: A4 Corporate CV Document Card --}}
            <article id="public-cv-article" class="cv-sheet overflow-hidden rounded-xl border border-[#E2E8F0] bg-white shadow-[0_2px_10px_rgba(15,23,42,0.04)]">
                {{-- Dark Navy Banner Header --}}
                <div class="bg-[#132C46] px-7 py-7 text-white sm:px-9">
                    <h1 class="text-[24px] font-bold leading-tight tracking-tight">{{ $cv['full_name'] }}</h1>
                    <p class="mt-1.5 text-[11.5px] font-medium uppercase tracking-[0.06em] text-[#B8CADC]">
                        {{ $cv['headline'] }}
                    </p>
                    <p class="mt-2.5 text-[11.5px] leading-relaxed text-[#CBD5E1]">
                        {{ $cv['contact_line'] }}
                    </p>
                </div>

                {{-- CV Body Content --}}
                <div class="divide-y divide-[#EEF2F6] px-7 py-2 sm:px-9">
                    {{-- Professional Summary --}}
                    <section class="py-6">
                        <h2 class="text-[11.5px] font-bold uppercase tracking-[0.04em] text-[#132C46]">
                            Professional Summary
                        </h2>
                        <p class="mt-2.5 text-[12.5px] leading-[1.65] text-[#334155]">
                            {{ $cv['summary'] }}
                        </p>
                    </section>

                    {{-- Training & Speaking Experience --}}
                    <section class="py-6">
                        <h2 class="text-[11.5px] font-bold uppercase tracking-[0.04em] text-[#132C46]">
                            Training &amp; Speaking Experience
                        </h2>

                        <div class="mt-3.5 space-y-4">
                            @foreach ($cv['experiences'] as $exp)
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-[13px] font-bold text-[#132C46]">{{ $exp['title'] }}</h3>
                                        <p class="mt-0.5 text-[12px] leading-relaxed text-[#64748B]">{{ $exp['detail'] }}</p>
                                    </div>
                                    <span class="shrink-0 text-[12px] font-bold text-[#2B77C5] tabular-nums">
                                        {{ $exp['year'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    {{-- Certifications & Education --}}
                    <section class="py-6">
                        <h2 class="text-[11.5px] font-bold uppercase tracking-[0.04em] text-[#132C46]">
                            Certifications &amp; Education
                        </h2>

                        <ul class="mt-3 space-y-2 text-[12.5px] text-[#334155]">
                            @foreach ($cv['certifications_education'] as $line)
                                <li class="flex items-start gap-2">
                                    <span class="mt-[7px] h-1 w-1 shrink-0 rounded-full bg-[#475569]" aria-hidden="true"></span>
                                    <span>{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    {{-- Public Attachments --}}
                    <section class="py-6">
                        <h2 class="text-[11.5px] font-bold uppercase tracking-[0.04em] text-[#132C46]">
                            Lampiran Publik Terpilih
                        </h2>

                        <div class="mt-3 space-y-2.5">
                            @foreach ($cv['attachments'] as $file)
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3">
                                    <p class="text-[12px] font-medium text-[#132C46]">
                                        {{ $file['name'] }}
                                        <span class="text-[#64748B]">({{ $file['size'] }})</span>
                                    </p>
                                    <a href="{{ route('cv.public.pdf', ['slug' => $cv['slug']]) }}"
                                       class="text-[12px] font-semibold text-[#2B77C5] hover:underline">
                                        Unduh Lampiran
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>
            </article>

            {{-- Right: Publication Metadata & Controlled Snapshot Notice --}}
            <aside class="no-print space-y-4">
                <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                    <h2 class="text-[14px] font-bold text-[#132C46]">Informasi Publikasi CV</h2>

                    <dl class="mt-4 divide-y divide-[#EEF2F6] text-[12px]">
                        <div class="flex items-center justify-between py-2.5 first:pt-0">
                            <dt class="text-[#64748B]">Status Publikasi</dt>
                            <dd class="font-bold text-[#16A34A]">{{ $cv['status_label'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <dt class="text-[#64748B]">Versi Snapshot</dt>
                            <dd id="meta-version" class="font-bold text-[#132C46]">{{ $cv['version'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <dt class="text-[#64748B]">Diperbarui</dt>
                            <dd id="meta-updated" class="font-semibold text-[#132C46]">{{ $cv['updated_at'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-2.5 last:pb-0">
                            <dt class="text-[#64748B]">Template</dt>
                            <dd id="meta-template" class="font-semibold text-[#132C46]">{{ $cv['template_name'] }}</dd>
                        </div>
                    </dl>

                    <button type="button"
                            id="copy-public-link-btn"
                            data-copy-url="{{ url()->current() }}"
                            class="mt-5 inline-flex w-full items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12.5px] font-semibold text-[#132C46] transition hover:bg-slate-50 cursor-pointer">
                        Salin Tautan Publik
                    </button>
                </section>

                <div class="rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-4 py-3.5">
                    <p class="border-l-[3px] border-[#132C46] pl-3 text-[11.5px] leading-relaxed text-[#1E3A5F]">
                        <strong class="font-semibold">Snapshot Terkendali:</strong>
                        Halaman ini hanya menampilkan isi CV dan lampiran yang dibagikan eksplisit oleh pemilik akun. Master Portfolio tetap privat.
                    </p>
                </div>
            </aside>
        </div>
    </main>

    <script>
        (function () {
            const btn = document.getElementById('copy-public-link-btn');
            if (btn) {
                btn.addEventListener('click', async () => {
                    const url = btn.getAttribute('data-copy-url') || window.location.href;
                    const original = btn.textContent;
                    try {
                        await navigator.clipboard.writeText(url);
                    } catch (_) {
                        const input = document.createElement('input');
                        input.value = url;
                        document.body.appendChild(input);
                        input.select();
                        document.execCommand('copy');
                        document.body.removeChild(input);
                    }
                    btn.textContent = 'Tautan Berhasil Disalin';
                    setTimeout(() => {
                        btn.textContent = original;
                    }, 1800);
                });
            }

            const LIST_KEY = 'cv_builder_saved_list';
            const currentSlug = {{ \Illuminate\Support\Js::from(strtolower(trim($slug))) }};
            const TEMPLATE_NAMES = {
                'ats-friendly': 'ATS Friendly A4',
                corporate: 'Corporate A4',
                modern: 'Modern A4',
                academic: 'Academic A4',
                executive: 'Executive A4',
                minimalist: 'Minimalist A4',
                'crimson-editorial': 'Crimson Editorial A4',
                'slate-pill': 'Slate Pill A4',
                'gold-ribbon': 'Gold Ribbon A4',
                'espresso-grid': 'Espresso Grid A4',
            };
            const MONTHS_ID = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            function slugify(text) {
                return String(text || '')
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }

            function formatShortDate(iso) {
                if (!iso) return '-';
                const d = new Date(iso);
                if (Number.isNaN(d.getTime())) return String(iso);
                return `${String(d.getDate()).padStart(2, '0')} ${MONTHS_ID[d.getMonth()] || ''} ${d.getFullYear()}`;
            }

            function hydratePublishedLocalCv() {
                if (!window.CvPreviewRenderer || !currentSlug) return;
                let savedList = [];
                try {
                    const raw = localStorage.getItem(LIST_KEY);
                    const parsed = raw ? JSON.parse(raw) : [];
                    savedList = Array.isArray(parsed) ? parsed : [];
                } catch (_) {
                    return;
                }

                const match = savedList.find((item) => {
                    if (!item || typeof item !== 'object') return false;
                    if (String(item.status || '').toLowerCase() !== 'published') return false;
                    const itemSlug = slugify(item.slug || item.title);
                    return itemSlug === currentSlug || String(item.slug || '').trim().toLowerCase() === currentSlug;
                });

                if (!match) return;

                const state = match.published_data || match.draft_data;
                if (!state || !Array.isArray(state.sections)) return;

                const articleEl = document.getElementById('public-cv-article');
                if (!articleEl) return;

                const sheetEl = document.createElement('div');
                articleEl.classList.add('public-live-sheet');
                articleEl.innerHTML = '';
                articleEl.appendChild(sheetEl);
                window.CvPreviewRenderer.renderInto(sheetEl, state);

                const resolvedSlug = slugify(match.slug || match.title) || currentSlug;
                const resolvedVersion = match.version || state.meta?.version || 'v1.0';
                const resolvedTemplate = TEMPLATE_NAMES[state.template || match.template] || 'Corporate A4';
                const resolvedUpdated = formatShortDate(match.published_at || match.updated_at);
                const resolvedName = String(state.personal?.full_name || match.title || 'Public CV').trim();

                document.title = `${resolvedName} — Public CV PortoCV`;

                const displayUrlEl = document.getElementById('public-cv-display-url');
                if (displayUrlEl) displayUrlEl.textContent = `portocv.id/cv/${resolvedSlug}`;

                const badgeEl = document.getElementById('public-cv-version-badge');
                if (badgeEl) badgeEl.textContent = `Snapshot Resmi ${resolvedVersion}`;

                const metaVerEl = document.getElementById('meta-version');
                if (metaVerEl) metaVerEl.textContent = resolvedVersion;

                const metaUpdEl = document.getElementById('meta-updated');
                if (metaUpdEl) metaUpdEl.textContent = resolvedUpdated;

                const metaTplEl = document.getElementById('meta-template');
                if (metaTplEl) metaTplEl.textContent = resolvedTemplate;

                const pdfBtn = document.getElementById('public-cv-pdf-btn');
                if (pdfBtn) {
                    pdfBtn.setAttribute('href', '#cetak-pdf');
                    pdfBtn.addEventListener('click', (event) => {
                        event.preventDefault();
                        window.print();
                    });
                }
            }

            hydratePublishedLocalCv();
        })();
    </script>
</body>
</html>
