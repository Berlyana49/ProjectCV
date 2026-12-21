@php
    $activeMenu = $activeMenu ?? 'my-cvs';
    $sidebarUser = $sidebarUser ?? ['name' => 'Ir. Asep Surahmat, M.Kom.', 'role_label' => 'Registered User'];
    $appNavItems = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => route('dashboard.user')],
        ['key' => 'master-portfolio', 'label' => 'Master Portfolio', 'url' => route('master-portfolio.index')],
        ['key' => 'my-cvs', 'label' => 'My CVs', 'url' => route('cv.my-cvs')],
        ['key' => 'cv-builder', 'label' => 'CV Builder', 'url' => route('cv.builder', ['new' => 1, 'step' => 1])],
        ['key' => 'cv-templates', 'label' => 'CV Templates', 'url' => route('cv.templates')],
        ['key' => 'document-library', 'label' => 'Document Library', 'url' => null],
        ['key' => 'published-cvs', 'label' => 'Published CVs', 'url' => null],
        ['key' => 'activity-history', 'label' => 'Activity History', 'url' => null],
        ['key' => 'settings', 'label' => 'Settings', 'url' => null],
    ];
@endphp

<div class="flex h-full flex-col justify-between">
    <div class="p-4">
        <div class="px-2 pb-6 pt-2">
            <p class="text-xl font-bold tracking-tight text-white">PortoCV</p>
            <p class="text-[11px] text-slate-400">Portfolio &amp; CV System</p>
        </div>

        <nav aria-label="Menu Utama Aplikasi" class="space-y-1">
            @foreach ($appNavItems as $nav)
                @if ($nav['key'] === $activeMenu)
                    <a href="{{ $nav['url'] }}"
                       aria-current="page"
                       class="flex min-h-10 items-center rounded-md bg-[#3A6BB3] px-3 py-2 text-[13px] font-semibold text-white shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                        {{ $nav['label'] }}
                    </a>
                @elseif ($nav['url'])
                    <a href="{{ $nav['url'] }}"
                       class="flex min-h-10 items-center rounded-md px-3 py-2 text-[13px] font-medium text-slate-300 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300">
                        {{ $nav['label'] }}
                    </a>
                @else
                    <span class="flex min-h-10 items-center rounded-md px-3 py-2 text-[13px] font-medium text-slate-500 cursor-not-allowed select-none"
                          aria-disabled="true"
                          title="Dikerjakan oleh modul tim lain">
                        {{ $nav['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="border-t border-white/10 p-4">
        <p class="text-[13px] font-semibold text-white">{{ $sidebarUser['name'] }}</p>
        <p class="text-[11px] text-slate-400">{{ $sidebarUser['role_label'] }}</p>
    </div>
</div>
