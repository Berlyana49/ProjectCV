<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Master Portfolio — PortoCV')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
                --color-primary: #1e3a5f;
                --color-secondary: #2563eb;
                --color-accent: #16a34a;
                --color-background: #f8fafc;
                --color-foreground: #0f172a;
                --color-muted: #e9eef5;
                --color-muted-foreground: #475569;
                --color-border: #cbd5e1;
                --color-destructive: #dc2626;
            }
        </style>
    @endif

    <style>
        :root {
            --porto-navy: #0f1b2d;
            --porto-primary: #1e3a5f;
            --porto-secondary: #0284c7;
            --porto-blue: #2563eb;
            --porto-accent: #16a34a;
            --porto-bg: #f8fafc;
            --porto-fg: #0f172a;
            --porto-muted-fg: #475569;
            --porto-border: #e2e8f0;
            --porto-danger: #dc2626;
        }

        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: var(--porto-bg);
            color: var(--porto-fg);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="min-h-dvh antialiased selection:bg-[#2563EB]/15 selection:text-[#0F172A]">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-[#0F1B2D] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:ring-offset-2">
        Langsung ke konten utama
    </a>

    @php
        $sidebarCategories = $sidebarCategories ?? [];
        $activeSubmoduleSlug = $activeSubmoduleSlug ?? 'personal-profile';
        $appNavItems = [
            ['label' => 'Dashboard', 'active' => false],
            ['label' => 'Master Portfolio (17)', 'active' => true],
            ['label' => 'My CVs', 'active' => false],
            ['label' => 'CV Builder', 'active' => false],
            ['label' => 'CV Templates (6 A4)', 'active' => false],
            ['label' => 'Document Library', 'active' => false, 'href' => route('document-library.index')],
            ['label' => 'Published CVs', 'active' => false, 'href' => route('cv.public', ['slug' => 'asep-surahmat-trainer'])],
            ['label' => 'Activity History', 'active' => false, 'href' => route('activity-history.index')],
            ['label' => 'Settings', 'active' => false, 'href' => route('settings.index')],
        ];
    @endphp

    <div class="min-h-dvh flex flex-col lg:flex-row">
        {{-- Mobile / Tablet Top Header --}}
        <header class="lg:hidden sticky top-0 z-30 flex items-center justify-between bg-[#0F1B2D] px-4 py-3 text-white shadow-sm">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#0284C7] shadow-xs" aria-hidden="true">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.85" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-bold leading-tight tracking-tight">PortoCV</p>
                    <p class="text-[11px] text-slate-300">Master Portfolio (17)</p>
                </div>
            </div>

            <button type="button"
                    id="mobile-nav-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-nav-panel"
                    aria-label="Buka daftar 17 submodul Master Portfolio"
                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-white/10 px-3 text-xs font-semibold text-white transition hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white cursor-pointer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <span>Submodul</span>
            </button>
        </header>

        {{-- Mobile / Tablet Collapsible 17 Submodule Drawer --}}
        <nav id="mobile-nav-panel"
             aria-label="Daftar 17 Submodul Master Portfolio"
             class="hidden lg:hidden border-b border-slate-200 bg-white px-4 py-4 shadow-sm max-h-[65dvh] overflow-y-auto">
            @include('master-portfolio.partials.sidebar-links', [
                'sidebarCategories' => $sidebarCategories,
                'activeSubmoduleSlug' => $activeSubmoduleSlug,
            ])
        </nav>

        {{-- Column 1: Primary App Sidebar (Pict 2 Deep Navy Rail) --}}
        <aside class="hidden lg:flex lg:w-56 xl:w-60 lg:shrink-0 lg:flex-col lg:justify-between bg-[#0F1B2D] text-white">
            <div class="p-4">
                <div class="flex items-center gap-2.5 px-2 py-2 pb-5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#0284C7] shadow-xs" aria-hidden="true">
                        <svg class="h-4.5 w-4.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </span>
                    <span class="text-base font-bold tracking-tight">PortoCV</span>
                </div>

                <nav aria-label="Menu Utama Aplikasi" class="space-y-1">
                    @foreach ($appNavItems as $nav)
                        @if ($nav['active'])
                            <a href="{{ route('master-portfolio.index') }}"
                               aria-current="page"
                               class="flex min-h-10 items-center rounded-lg bg-white/12 px-3 py-2 text-xs font-semibold text-white ring-1 ring-white/12 transition hover:bg-white/16 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#38BDF8]">
                                {{ $nav['label'] }}
                            </a>
                        @elseif (! empty($nav['href']))
                            <a href="{{ $nav['href'] }}"
                               class="flex min-h-9 items-center rounded-lg px-3 py-1.5 text-xs font-medium text-slate-200/90 transition hover:bg-white/10 hover:text-white">
                                {{ $nav['label'] }}
                            </a>
                        @else
                            <span class="flex min-h-9 items-center rounded-lg px-3 py-1.5 text-xs font-medium text-slate-400/75 cursor-not-allowed select-none"
                                  aria-disabled="true"
                                  title="Dikerjakan oleh modul tim lain">
                                {{ $nav['label'] }}
                            </span>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="p-4 pt-0">
                <div class="rounded-xl bg-white/6 p-3.5 ring-1 ring-white/10">
                    <div class="flex items-start gap-2">
                        <svg class="h-4 w-4 shrink-0 text-emerald-300 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <p class="text-[11px] leading-relaxed text-slate-300">
                            Lampiran dan master data bersifat <strong class="font-semibold text-white">privat secara default</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Column 2: 17 Submodule Category Rail (Desktop) --}}
        <aside class="hidden lg:block lg:w-60 xl:w-64 lg:shrink-0 border-r border-[#E2E8F0] bg-white">
            <div class="sticky top-0 max-h-dvh overflow-y-auto p-4">
                @include('master-portfolio.partials.sidebar-links', [
                    'sidebarCategories' => $sidebarCategories,
                    'activeSubmoduleSlug' => $activeSubmoduleSlug,
                ])
            </div>
        </aside>

        {{-- Main Workspace (+ Optional Right Drawer inside @yield) --}}
        <main id="main-content" tabindex="-1" class="flex-1 min-w-0 flex flex-col">
            @include('master-portfolio.partials.mobile-submodule-strip', [
                'sidebarCategories' => $sidebarCategories,
                'activeSubmoduleSlug' => $activeSubmoduleSlug,
            ])

            @hasSection('full_workspace')
                @yield('full_workspace')
            @else
                <div class="px-4 py-6 sm:px-6 lg:px-8 lg:py-7">
                    <div class="mx-auto max-w-6xl">
                        @yield('content')
                    </div>
                </div>
            @endif
        </main>
    </div>

    <script>
        (function () {
            const toggle = document.getElementById('mobile-nav-toggle');
            const panel = document.getElementById('mobile-nav-panel');
            if (!toggle || !panel) return;

            toggle.addEventListener('click', function () {
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!isOpen));
                panel.classList.toggle('hidden', isOpen);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
