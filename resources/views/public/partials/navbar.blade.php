@php
    $activePublicNav = $activePublicNav ?? 'visitor';
    $navLinks = $navLinks ?? [
        ['key' => 'visitor', 'label' => 'Akses CV Publik', 'href' => route('public.visitor')],
        ['key' => 'directory', 'label' => 'Direktori CV', 'href' => route('public.directory')],
        ['key' => 'about', 'label' => 'Tentang PortoCV', 'href' => route('public.visitor').'#catatan-privasi'],
    ];
@endphp

<header class="sticky top-0 z-20 border-b border-[#E5EBF2] bg-white">
    <div class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-8">
        <a href="{{ route('public.directory') }}" class="text-[19px] font-bold tracking-tight text-[#132C46]">
            PortoCV
        </a>

        <nav aria-label="Navigasi Publik PortoCV" class="flex flex-wrap items-center gap-5 sm:gap-7">
            @foreach ($navLinks as $link)
                @if ($activePublicNav === $link['key'])
                    <a href="{{ $link['href'] }}"
                       aria-current="page"
                       class="text-[13px] font-semibold text-[#2B77C5] transition hover:text-[#1D5CA0]">
                        {{ $link['label'] }}
                    </a>
                @else
                    <a href="{{ $link['href'] }}"
                       class="text-[13px] font-medium text-[#334155] transition hover:text-[#132C46]">
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12.5px] font-semibold text-[#132C46] transition hover:bg-slate-50">
                Masuk
            </a>
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center rounded-lg bg-[#2B77C5] px-4 py-2 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8]">
                Daftar Akun
            </a>
        </div>
    </div>
</header>
