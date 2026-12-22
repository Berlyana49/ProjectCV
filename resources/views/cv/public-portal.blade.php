<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses CV Publik — PortoCV</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #F4F6FA;
            color: #0F172A;
        }
        .portal-main {
            max-width: 760px;
            margin: 0 auto;
            padding: 56px 20px 72px;
        }
        .portal-card {
            background: #ffffff;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }
        .portal-card-compact {
            background: #ffffff;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
        }
        .portal-input-row {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        @media (min-width: 640px) {
            .portal-input-row {
                flex-direction: row;
                align-items: stretch;
            }
        }
        .portal-cards-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
            margin-top: 18px;
            align-items: stretch;
        }
        @media (min-width: 768px) {
            .portal-cards-grid {
                grid-template-columns: 1.55fr 1fr;
            }
        }
        .portal-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #F8FAFC;
            border: 1px solid #E5EBF2;
            border-radius: 10px;
            padding: 12px 14px;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .portal-item:hover {
            border-color: #CBD5E1;
            background: #F1F5F9;
        }
        .portal-outline-btn {
            display: inline-flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            border: 1px solid #2B77C5;
            background: #ffffff;
            color: #2B77C5;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 12.5px;
            font-weight: 600;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .portal-outline-btn:hover {
            background: #EEF4FA;
        }
        .portal-nav {
            display: none;
            font-size: 13px;
        }
        @media (min-width: 768px) {
            .portal-nav {
                display: flex;
                align-items: center;
                gap: 28px;
            }
        }
        .portal-input-icon {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            color: #94A3B8;
        }
        .portal-input-field {
            width: 100%;
            border-radius: 8px;
            border: 1px solid #CBD5E1;
            background: #ffffff;
            padding: 10px 12px 10px 38px;
            font-size: 13px;
            color: #132C46;
            outline: none;
            transition: border-color 0.15s ease;
        }
        .portal-input-field::placeholder {
            color: #94A3B8;
        }
        .portal-input-field:focus {
            border-color: #2B77C5;
        }
        .portal-nav-btn {
            background: transparent;
            border: 0;
            padding: 0;
            cursor: pointer;
            font: inherit;
        }
        .portal-card-highlight {
            border-color: #2B77C5;
            box-shadow: 0 0 0 3px rgba(43, 119, 197, 0.12);
        }
        dialog#modal-about-portocv {
            max-width: 520px;
            width: calc(100% - 32px);
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 0;
            background: #ffffff;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
            margin: auto;
        }
        dialog#modal-about-portocv::backdrop {
            background: rgba(15, 23, 42, 0.45);
        }
    </style>
</head>
<body class="min-h-dvh antialiased">
    {{-- Topbar Publik (tanpa sidebar admin maupun user) --}}
    <header class="sticky top-0 z-20 border-b border-[#E5EBF2] bg-white">
        <div class="mx-auto flex max-w-[1280px] items-center justify-between gap-4 px-5 py-3.5 sm:px-8">
            <a href="{{ route('public-visitor') }}" class="text-[18px] font-bold tracking-tight text-[#132C46]">
                PortoCV
            </a>

            <nav aria-label="Navigasi Publik" class="portal-nav">
                <a href="#akses-cv" class="font-semibold text-[#2B77C5]">
                    Akses CV Publik
                </a>
                <a href="#direktori-cv" id="nav-direktori-cv" class="font-medium text-[#475569] transition hover:text-[#132C46]">
                    Direktori CV
                </a>
                <button type="button" id="nav-about-btn" class="portal-nav-btn font-medium text-[#475569] transition hover:text-[#132C46]">
                    Tentang PortoCV
                </button>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12.5px] font-semibold text-[#132C46] transition hover:bg-slate-50">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-[#2B77C5] px-4 py-2 text-[12.5px] font-semibold text-white transition hover:bg-[#2264A8]">
                    Daftar Akun
                </a>
            </div>
        </div>
    </header>

    <main class="portal-main">
        {{-- Header Utama --}}
        <section class="mb-6">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#2B77C5]">
                PUBLIC VISITOR ACCESS
            </p>
            <h1 class="mt-2 text-[28px] font-bold leading-tight tracking-tight text-[#132C46]">
                Akses CV Profesional Melalui Tautan Publik
            </h1>
            <p class="mt-2 text-[13px] leading-relaxed text-[#64748B]">
                Masukkan URL atau kode CV yang dibagikan untuk melihat profil dan riwayat terverifikasi tanpa perlu login.
            </p>
        </section>

        {{-- Kartu 1: Input Tautan atau Kode CV Publik --}}
        <section id="akses-cv" class="portal-card">
            <form method="GET" action="{{ route('public-visitor.open') }}" id="public-cv-form" novalidate>
                <label for="public-cv-input" class="block text-[12.5px] font-semibold text-[#132C46]">
                    Tautan atau Kode CV Publik
                </label>

                <div class="portal-input-row mt-2.5">
                    <div class="relative flex-1 min-w-0">
                        <span class="portal-input-icon" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                            </svg>
                        </span>
                        <input type="text"
                               id="public-cv-input"
                               name="q"
                               value="{{ old('q', $prefillQuery) }}"
                               placeholder="portocv.id/cv/asep-surahmat-akademik-2026"
                               autocomplete="off"
                               class="portal-input-field">
                    </div>

                    <button type="submit"
                            class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-[#2264A8] cursor-pointer">
                        Buka CV Publik
                    </button>
                </div>

                @if ($errors->has('q'))
                    <p id="public-cv-server-error" role="alert" class="mt-2.5 text-[12px] font-medium text-red-600">
                        {{ $errors->first('q') }}
                    </p>
                @endif
                <p id="public-cv-error" role="alert" class="mt-2.5 hidden text-[12px] font-medium text-red-600"></p>

                <p class="mt-3 text-[11.5px] text-[#64748B]">
                    Tautan hanya membuka snapshot versi CV yang secara eksplisit dipublikasikan oleh pemilik akun.
                </p>
            </form>
        </section>

        {{-- Grid 2 Kolom: Contoh Tautan CV Publik & Buat Portofolio Sendiri --}}
        <div class="portal-cards-grid">
            {{-- Kartu 2: Direktori Contoh Tautan CV Publik --}}
            <section id="direktori-cv" class="portal-card-compact transition">
                <h2 class="text-[14px] font-bold text-[#132C46]">Contoh Tautan CV Publik</h2>

                <div id="public-cv-directory-list" class="mt-3.5 space-y-2.5">
                    @foreach ($samplePublicCvs as $item)
                        <div class="portal-item">
                            <div class="min-w-0">
                                <p class="truncate text-[12.5px] font-bold text-[#132C46]">{{ $item['title'] }}</p>
                                <p class="mt-0.5 truncate text-[11.5px] text-[#64748B]">{{ $item['display_url'] }}</p>
                            </div>
                            <a href="{{ route('cv.public', ['slug' => $item['slug']]) }}"
                               class="shrink-0 text-[12px] font-semibold text-[#2B77C5] hover:underline">
                                Lihat CV
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Kartu 3: Buat Portofolio Sendiri --}}
            <section class="portal-card-compact flex flex-col justify-between">
                <div>
                    <h2 class="text-[14px] font-bold text-[#132C46]">Buat Portofolio Sendiri</h2>
                    <p class="mt-2.5 text-[12.5px] leading-relaxed text-[#64748B]">
                        Daftar sebagai Registered User untuk mengelola Master Portfolio dan menghasilkan multi-versi CV siap cetak.
                    </p>
                </div>

                <div class="mt-5">
                    <a href="{{ route('register') }}" class="portal-outline-btn">
                        Daftar Registered User
                    </a>
                </div>
            </section>
        </div>

        {{-- Banner Catatan Privasi --}}
        <aside class="mt-5 rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-4 py-3.5">
            <p class="border-l-[3px] border-[#132C46] pl-3 text-[11.5px] leading-relaxed text-[#1E3A5F]">
                <strong class="font-semibold">Catatan Privasi:</strong>
                Master portfolio, draft CV, dan lampiran dokumen pengguna bersifat privat secara default dan tidak dapat diakses oleh Public Visitor.
            </p>
        </aside>
    </main>

    {{-- Modal Informasi Tentang PortoCV --}}
    <dialog id="modal-about-portocv" aria-labelledby="about-modal-title">
        <div class="p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#2B77C5]">Tentang Platform</p>
                    <h2 id="about-modal-title" class="mt-1 text-[18px] font-bold text-[#132C46]">PortoCV — Portfolio &amp; CV System</h2>
                </div>
                <button type="button"
                        id="close-about-btn"
                        aria-label="Tutup dialog"
                        class="rounded-lg border border-[#E2E8F0] px-2.5 py-1 text-[12px] font-semibold text-[#64748B] hover:bg-slate-50 cursor-pointer">
                    Tutup
                </button>
            </div>

            <div class="mt-4 space-y-3 text-[12.5px] leading-relaxed text-[#475569]">
                <p>
                    PortoCV memisahkan pengelolaan data menjadi 3 peran utama: <strong class="text-[#132C46]">Super Administrator</strong> (kelola platform &amp; master template A4), <strong class="text-[#132C46]">Registered User</strong> (Master Portfolio &amp; multi-versi CV), serta <strong class="text-[#132C46]">Public Visitor</strong> (akses baca tautan CV publik).
                </p>
                <p>
                    Setiap CV publik yang tampil pada halaman ini adalah <em>snapshot</em> versi yang telah dipublikasikan secara eksplisit oleh pemilik akun. Perubahan pada draft maupun isi Master Portfolio tetap bersifat privat hingga dipublikasikan ulang.
                </p>
            </div>

            <div class="mt-5 flex items-center justify-end gap-2.5 border-t border-[#E5EBF2] pt-4">
                <a href="{{ route('login') }}"
                   class="rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12.5px] font-semibold text-[#132C46] hover:bg-slate-50">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-[#2B77C5] px-4 py-2 text-[12.5px] font-semibold text-white hover:bg-[#2264A8]">
                    Daftar Akun
                </a>
            </div>
        </div>
    </dialog>

    <script>
        (function () {
            const LIST_KEY = 'cv_builder_saved_list';
            const RESERVED_SLUGS = new Set(['cv', 'p', 'public', 'public-visitor', 'akses-publik']);
            const basePublicUrl = {{ \Illuminate\Support\Js::from(url('/cv')) }};
            const defaultItems = {{ \Illuminate\Support\Js::from($samplePublicCvs) }};

            const form = document.getElementById('public-cv-form');
            const input = document.getElementById('public-cv-input');
            const errorEl = document.getElementById('public-cv-error');
            const serverErrorEl = document.getElementById('public-cv-server-error');
            const dirList = document.getElementById('public-cv-directory-list');
            const dirCard = document.getElementById('direktori-cv');
            const navDirLink = document.getElementById('nav-direktori-cv');
            const aboutModal = document.getElementById('modal-about-portocv');
            const navAboutBtn = document.getElementById('nav-about-btn');
            const closeAboutBtn = document.getElementById('close-about-btn');

            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[c]));

            function slugify(text) {
                return String(text || '')
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }

            function extractPublicCvSlug(raw) {
                let value = String(raw || '').trim();
                if (!value) return '';

                for (let i = 0; i < 2; i++) {
                    if (!value.includes('%')) break;
                    try {
                        const decoded = decodeURIComponent(value);
                        if (decoded === value) break;
                        value = decoded.trim();
                    } catch (_) {
                        break;
                    }
                }

                value = value.replace(/\\/g, '/');
                value = value.split('#')[0].split('?')[0].trim();
                if (!value) return '';

                const withScheme = value.match(/^https?:\/\/[^/]+(\/.*)?$/i);
                if (withScheme) {
                    value = withScheme[1] || '';
                } else {
                    const bareHost = value.match(/^(?:localhost|(?:[a-z0-9-]+\.)+[a-z]{2,}|\d{1,3}(?:\.\d{1,3}){3})(?::\d+)?(\/.*)?$/i);
                    if (bareHost) {
                        value = bareHost[1] || '';
                    }
                }

                const segments = value.split('/').map((seg) => seg.trim()).filter(Boolean);
                if (segments.length === 0) return '';

                if (segments.length > 1 && segments[segments.length - 1].toLowerCase() === 'pdf') {
                    segments.pop();
                }

                const candidate = (segments[segments.length - 1] || '').trim();
                if (!candidate || RESERVED_SLUGS.has(candidate.toLowerCase()) || candidate.includes('.')) {
                    return '';
                }

                return candidate;
            }

            function showError(message) {
                if (serverErrorEl) serverErrorEl.classList.add('hidden');
                if (!errorEl) return;
                errorEl.textContent = message;
                errorEl.classList.remove('hidden');
            }

            function clearError() {
                if (errorEl) {
                    errorEl.textContent = '';
                    errorEl.classList.add('hidden');
                }
                if (serverErrorEl) serverErrorEl.classList.add('hidden');
            }

            form?.addEventListener('submit', (event) => {
                event.preventDefault();
                clearError();

                const slug = extractPublicCvSlug(input?.value || '');
                if (!slug) {
                    showError('Masukkan tautan atau kode slug CV publik yang valid, misalnya asep-surahmat-akademik.');
                    input?.focus();
                    return;
                }

                window.location.href = `${basePublicUrl}/${encodeURIComponent(slug)}`;
            });

            input?.addEventListener('input', clearError);

            function readPublishedFromStorage() {
                try {
                    const raw = localStorage.getItem(LIST_KEY);
                    if (!raw) return [];
                    const parsed = JSON.parse(raw);
                    if (!Array.isArray(parsed)) return [];

                    return parsed
                        .filter((item) => item && typeof item === 'object' && String(item.status || '').toLowerCase() === 'published')
                        .map((item) => {
                            const slug = slugify(item.slug || item.title);
                            if (!slug) return null;
                            const fullName = String(item.published_data?.personal?.full_name || item.draft_data?.personal?.full_name || '').trim();
                            const baseTitle = String(item.title || 'CV Publik').trim();
                            return {
                                title: fullName && !baseTitle.toLowerCase().includes(fullName.toLowerCase())
                                    ? `${baseTitle} — ${fullName}`
                                    : baseTitle,
                                slug,
                                display_url: `portocv.id/cv/${slug}`,
                                is_local: true,
                            };
                        })
                        .filter(Boolean);
                } catch (_) {
                    return [];
                }
            }

            function renderDirectory() {
                if (!dirList) return;
                const seen = new Set();
                const merged = [];

                for (const entry of readPublishedFromStorage()) {
                    const key = entry.slug.toLowerCase();
                    if (seen.has(key)) continue;
                    seen.add(key);
                    merged.push(entry);
                }

                for (const entry of defaultItems) {
                    const key = String(entry.slug || '').toLowerCase();
                    if (!key || seen.has(key)) continue;
                    seen.add(key);
                    merged.push({ ...entry, is_local: false });
                }

                dirList.innerHTML = merged.map((item) => `
                    <div class="portal-item">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate text-[12.5px] font-bold text-[#132C46]">${esc(item.title)}</p>
                                ${item.is_local ? '<span class="rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-800">Published</span>' : ''}
                            </div>
                            <p class="mt-0.5 truncate text-[11.5px] text-[#64748B]">${esc(item.display_url)}</p>
                        </div>
                        <a href="${basePublicUrl}/${encodeURIComponent(item.slug)}"
                           class="shrink-0 text-[12px] font-semibold text-[#2B77C5] hover:underline">
                            Lihat CV
                        </a>
                    </div>
                `).join('');
            }

            navDirLink?.addEventListener('click', () => {
                if (!dirCard) return;
                dirCard.classList.add('portal-card-highlight');
                setTimeout(() => dirCard.classList.remove('portal-card-highlight'), 1400);
            });

            navAboutBtn?.addEventListener('click', () => {
                aboutModal?.showModal?.();
            });

            closeAboutBtn?.addEventListener('click', () => {
                aboutModal?.close?.();
            });

            aboutModal?.addEventListener('click', (event) => {
                if (event.target === aboutModal) {
                    aboutModal.close();
                }
            });

            window.addEventListener('storage', (event) => {
                if (event.key === LIST_KEY) {
                    renderDirectory();
                }
            });

            renderDirectory();
        })();
    </script>
</body>
</html>
