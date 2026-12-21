@php
    $displayName = $displayName ?? ($profile?->formatted_name ?: ($user->name ?? 'Ir. Asep Surahmat, M.Kom.'));
    $roleLabel = $roleLabel ?? 'Registered User';
    $brandTitle = $brandTitle ?? 'PortoCV';
    $brandSubtitle = $brandSubtitle ?? 'Portfolio & CV System';
    $brandHref = $brandHref ?? route('dashboard.user');
    $footerName = $footerName ?? $displayName;
    $footerSubtitle = $footerSubtitle ?? $roleLabel;
    $headerStatusBadge = $headerStatusBadge ?? null;
    $activeNav = $activeNav ?? '';
    $searchAction = $searchAction ?? url()->current();
    $searchPlaceholder = $searchPlaceholder ?? 'Cari sertifikat, ijazah, surat tugas, atau HKI...';
    $searchValue = $searchValue ?? '';

    $navItems = $navItems ?? [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('dashboard.user')],
        ['key' => 'master-portfolio', 'label' => 'Master Portfolio', 'href' => route('master-portfolio.index')],
        ['key' => 'my-cvs', 'label' => 'My CVs', 'href' => route('cv.my-cvs')],
        ['key' => 'cv-builder', 'label' => 'CV Builder', 'href' => route('cv.builder', ['new' => 1, 'step' => 1])],
        ['key' => 'cv-templates', 'label' => 'CV Templates', 'href' => route('cv.templates')],
        ['key' => 'document-library', 'label' => 'Document Library', 'href' => route('document-library.index')],
        ['key' => 'published-cvs', 'label' => 'Published CVs', 'href' => route('cv.public', ['slug' => 'asep-surahmat-trainer'])],
        ['key' => 'activity-history', 'label' => 'Activity History', 'href' => route('activity-history.index')],
        ['key' => 'settings', 'label' => 'Settings', 'href' => route('settings.index')],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PortoCV — Portfolio & CV System')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #f4f7fa;
            color: #0f172a;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-dvh antialiased selection:bg-[#2B77C5]/15 selection:text-[#0F172A]">
    <div class="min-h-dvh flex flex-col lg:flex-row">
        {{-- Mobile Top Bar --}}
        <header class="lg:hidden flex items-center justify-between bg-[#132C46] px-4 py-3 text-white">
            <div>
                <p class="text-base font-bold tracking-tight">{{ $brandTitle }}</p>
                <p class="text-[11px] text-[#9BB0C6]">{{ $brandSubtitle }}</p>
            </div>
            <button type="button"
                    id="mobile-sidebar-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-sidebar-nav"
                    class="rounded-lg bg-white/10 px-3 py-1.5 text-xs font-semibold text-white cursor-pointer">
                Menu
            </button>
        </header>

        <nav id="mobile-sidebar-nav" aria-label="Navigasi Mobile PortoCV" class="hidden lg:hidden bg-[#132C46] px-4 pb-4 text-white space-y-1">
            @foreach ($navItems as $item)
                @php($isActive = $activeNav === $item['key'])
                @if ($item['href'])
                    <a href="{{ $item['href'] }}"
                       class="block rounded-lg px-3.5 py-2 text-xs {{ $isActive ? 'bg-[#2B77C5] text-white font-semibold' : 'font-medium text-[#D5E0EC] hover:bg-white/10 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="block rounded-lg px-3.5 py-2 text-xs font-medium text-[#7C95AF] cursor-not-allowed">
                        {{ $item['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>

        {{-- Desktop Left Sidebar --}}
        <aside class="hidden lg:flex lg:w-[228px] lg:shrink-0 lg:flex-col lg:justify-between bg-[#132C46] text-white">
            <div class="px-3.5 pt-6 pb-4">
                <a href="{{ $brandHref }}" class="block px-2.5 pb-6">
                    <p class="text-[20px] font-bold leading-tight tracking-tight text-white">{{ $brandTitle }}</p>
                    <p class="mt-0.5 text-[11px] text-[#8FA7C0]">{{ $brandSubtitle }}</p>
                </a>

                <nav aria-label="Navigasi Utama PortoCV" class="space-y-1">
                    @foreach ($navItems as $item)
                        @php($isActive = $activeNav === $item['key'])
                        @if ($isActive)
                            <a href="{{ $item['href'] ?? '#' }}"
                               aria-current="page"
                               class="flex items-center rounded-md bg-[#2B77C5] px-3 py-2.5 text-[13px] font-semibold text-white shadow-xs">
                                {{ $item['label'] }}
                            </a>
                        @elseif ($item['href'])
                            <a href="{{ $item['href'] }}"
                               class="flex items-center rounded-md px-3 py-2.5 text-[13px] font-medium text-[#DCE5EF] transition hover:bg-white/10 hover:text-white">
                                {{ $item['label'] }}
                            </a>
                        @else
                            <span class="flex items-center rounded-md px-3 py-2.5 text-[13px] font-medium text-[#9BB0C6] cursor-default select-none"
                                  title="Modul sedang disiapkan">
                                {{ $item['label'] }}
                            </span>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="border-t border-white/10 px-6 py-5">
                <p class="truncate text-[12px] font-semibold text-white">{{ $footerName }}</p>
                <p class="mt-0.5 truncate text-[11px] text-[#8FA7C0]">{{ $footerSubtitle }}</p>
            </div>
        </aside>

        {{-- Right Workspace Area --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Top Search & Account Header --}}
            <header class="border-b border-[#E5EBF2] bg-white px-4 py-3 sm:px-8">
                <div class="mx-auto flex max-w-[1160px] flex-wrap items-center justify-between gap-3">
                    <form method="GET" action="{{ $searchAction }}" class="relative w-full sm:max-w-[360px]">
                        @yield('search_hidden_inputs')
                        <label for="workspace-search" class="sr-only">Cari</label>
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#94A3B8]" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input id="workspace-search"
                               name="q"
                               type="search"
                               value="{{ $searchValue }}"
                               placeholder="{{ $searchPlaceholder }}"
                               class="w-full rounded-lg border border-[#E2E8F0] bg-[#F5F7FA] pl-9 pr-3 py-2 text-[12px] text-[#0F172A] placeholder:text-[#94A3B8] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                    </form>

                    <div class="flex items-center gap-3 ml-auto">
                        @if ($headerStatusBadge)
                            <span class="inline-flex items-center rounded-md bg-[#E3F5EB] px-3 py-1.5 text-[11.5px] font-semibold text-[#15803D]">
                                {{ $headerStatusBadge }}
                            </span>
                        @else
                            <span class="rounded-md bg-[#EBF2FA] px-2.5 py-1 text-[11px] font-semibold text-[#1E3A5F]">
                                {{ $roleLabel }}
                            </span>
                            <span class="text-[12px] font-semibold text-[#132C46]">{{ $displayName }}</span>
                        @endif
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-7 sm:px-8">
                <div class="mx-auto max-w-[1160px] space-y-5">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        (function () {
            const mobileBtn = document.getElementById('mobile-sidebar-toggle');
            const mobileNav = document.getElementById('mobile-sidebar-nav');
            if (mobileBtn && mobileNav) {
                mobileBtn.addEventListener('click', () => {
                    const expanded = mobileBtn.getAttribute('aria-expanded') === 'true';
                    mobileBtn.setAttribute('aria-expanded', String(!expanded));
                    mobileNav.classList.toggle('hidden', expanded);
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
