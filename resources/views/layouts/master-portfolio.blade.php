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
            --porto-primary: #1e3a5f;
            --porto-secondary: #2563eb;
            --porto-accent: #16a34a;
            --porto-bg: #f8fafc;
            --porto-fg: #0f172a;
            --porto-muted: #e9eef5;
            --porto-muted-fg: #475569;
            --porto-border: #cbd5e1;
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
<body class="min-h-dvh antialiased selection:bg-[#2563EB]/15 selection:text-[#1E3A5F]">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-[#1E3A5F] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#2563EB] focus:ring-offset-2">
        Langsung ke konten utama
    </a>

    <div class="min-h-dvh flex flex-col lg:flex-row">
        {{-- Mobile Top Bar --}}
        <header class="lg:hidden sticky top-0 z-30 flex items-center justify-between bg-[#1E3A5F] px-4 py-3 text-white shadow-sm">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 ring-1 ring-white/20" aria-hidden="true">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-bold leading-tight tracking-tight">PortoCV</p>
                    <p class="text-xs text-slate-300">Master Portfolio</p>
                </div>
            </div>

            <button type="button"
                    id="mobile-nav-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-nav-panel"
                    aria-label="Buka menu navigasi Master Portfolio"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-lg bg-white/10 text-white transition hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white cursor-pointer">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </header>

        {{-- Mobile Navigation Drawer --}}
        <nav id="mobile-nav-panel"
             aria-label="Navigasi Master Portfolio"
             class="hidden lg:hidden bg-[#1E3A5F] px-4 pb-4 text-white border-t border-white/10">
            @include('master-portfolio.partials.sidebar-links')
        </nav>

        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:flex lg:w-72 lg:shrink-0 lg:flex-col lg:justify-between bg-[#1E3A5F] text-white border-r border-slate-800/40">
            <div class="p-6">
                <div class="flex items-center gap-3 pb-6 border-b border-white/10">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/12 ring-1 ring-white/20" aria-hidden="true">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-base font-bold tracking-tight">PortoCV</p>
                        <p class="text-xs text-slate-300">One Portfolio, Multiple CVs</p>
                    </div>
                </div>

                <nav aria-label="Navigasi Master Portfolio" class="mt-6">
                    @include('master-portfolio.partials.sidebar-links')
                </nav>
            </div>

            <div class="p-6 pt-0">
                <div class="rounded-xl bg-white/8 p-4 ring-1 ring-white/12">
                    <div class="flex items-start gap-2.5">
                        <svg class="h-5 w-5 shrink-0 text-emerald-300 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <p class="text-xs leading-relaxed text-slate-200">
                            Profil dan foto Anda bersifat <strong class="font-semibold text-white">privat secara default</strong> dan hanya tampil pada CV yang Anda pilih.
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <main id="main-content" tabindex="-1" class="flex-1 min-w-0 px-4 py-6 sm:px-6 lg:px-10 lg:py-8">
            <div class="mx-auto max-w-6xl">
                @yield('content')
            </div>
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
