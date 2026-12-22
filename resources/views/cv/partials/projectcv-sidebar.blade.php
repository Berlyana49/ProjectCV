@php
    $activeMenu = $activeMenu ?? 'cv-builder';
    $brandTitle = $brandTitle ?? 'PortoCV';
    $brandSubtitle = $brandSubtitle ?? 'Portfolio & CV System';
    $brandHref = $brandHref ?? route('dashboard.user');
    $authUser = auth()->user();
    $resolvedRoleLabel = match ((string) ($authUser?->role ?? '')) {
        'super_admin' => 'Super Administrator',
        'user' => 'Registered User',
        default => 'Guest',
    };
    $footerName = $authUser?->name ?? 'Guest';
    $footerSubtitle = $resolvedRoleLabel;
    $sidebarLinks = $sidebarLinks ?? [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('dashboard.user')],
        ['key' => 'master-portfolio', 'label' => 'Master Portfolio', 'href' => route('master-portfolio.index')],
        ['key' => 'my-cvs', 'label' => 'My CVs', 'href' => route('cv.my-cvs')],
        ['key' => 'cv-builder', 'label' => 'CV Builder', 'href' => route('cv.builder', ['new' => 1, 'step' => 1])],
        ['key' => 'cv-templates', 'label' => 'CV Templates', 'href' => route('cv.templates')],
        ['key' => 'document-library', 'label' => 'Document Library', 'href' => route('document-library.index')],
        ['key' => 'published-cvs', 'label' => 'Published CVs', 'href' => route('published-cvs.index')],
        ['key' => 'activity-history', 'label' => 'Activity History', 'href' => route('activity-history.index')],
        ['key' => 'settings', 'label' => 'Settings', 'href' => route('settings.index')],
    ];
@endphp

<aside class="w-60 lg:w-[228px] bg-[#132C46] text-white flex flex-col justify-between h-full shrink-0">
    <div class="px-3.5 pt-6 pb-4 overflow-y-auto">
        <a href="{{ $brandHref }}" class="block px-2.5 pb-6">
            <p class="text-[20px] font-bold leading-tight tracking-tight text-white">{{ $brandTitle }}</p>
            <p class="mt-0.5 text-[11px] text-[#8FA7C0]">{{ $brandSubtitle }}</p>
        </a>

        <nav aria-label="Navigasi Utama PortoCV" class="space-y-1">
            @foreach ($sidebarLinks as $item)
                @php
                    $isActive = $item['key'] === $activeMenu;
                @endphp
                @if ($isActive)
                    <a href="{{ $item['href'] }}"
                       aria-current="page"
                       class="flex items-center rounded-md bg-[#2B77C5] px-3 py-2.5 text-[13px] font-semibold text-white shadow-xs transition">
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

    <div class="border-t border-white/10 px-6 py-5 shrink-0 space-y-3">
        <div>
            <p class="truncate text-[12px] font-semibold text-white">{{ $footerName }}</p>
            <p class="mt-0.5 truncate text-[11px] text-[#8FA7C0]">{{ $footerSubtitle }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full rounded-md border border-white/15 bg-white/10 px-3 py-1.5 text-[11.5px] font-semibold text-white transition hover:bg-white/20 cursor-pointer">
                Keluar
            </button>
        </form>
    </div>
</aside>
