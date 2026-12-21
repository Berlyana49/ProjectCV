@php
    $activeMenu = $activeMenu ?? 'cv-builder';
    $panelSubtitle = $panelSubtitle ?? 'Panel Registered User';
    $sidebarLinks = $sidebarLinks ?? [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('dashboard.user')],
        ['key' => 'master-portfolio', 'label' => 'Master Portfolio', 'href' => route('master-portfolio.index')],
        ['key' => 'my-cvs', 'label' => 'My CVs', 'href' => route('cv.my-cvs')],
        ['key' => 'cv-builder', 'label' => 'CV Builder', 'href' => route('cv.builder', ['new' => 1, 'step' => 1])],
        ['key' => 'cv-templates', 'label' => 'CV Templates', 'href' => route('cv.templates')],
    ];
    $footerHref = $footerHref ?? '/login';
    $footerLabel = $footerLabel ?? 'Kembali ke Login';
@endphp

<aside class="w-64 bg-slate-900 text-white flex flex-col justify-between h-full shrink-0">
    <div>
        <div class="p-6 border-b border-slate-800">
            <h2 class="text-xl font-bold tracking-wide">ProjectCV</h2>
            <p class="text-xs text-slate-400 mt-1">{{ $panelSubtitle }}</p>
        </div>
        <nav aria-label="Menu Utama ProjectCV" class="p-4 space-y-2 text-sm">
            @foreach ($sidebarLinks as $item)
                @php
                    $isActive = $item['key'] === $activeMenu;
                @endphp
                <a href="{{ $item['href'] }}"
                   @if ($isActive) aria-current="page" @endif
                   class="block px-4 py-2.5 rounded-lg transition {{ $isActive ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
    <div class="p-4 border-t border-slate-800">
        <a href="{{ $footerHref }}"
           class="block text-center px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition">
            {{ $footerLabel }}
        </a>
    </div>
</aside>
