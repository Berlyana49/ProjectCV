<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Direktori CV Publik — PortoCV</title>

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
            background-color: #F4F7FA;
            color: #0F172A;
        }
    </style>
</head>
<body class="min-h-dvh antialiased selection:bg-[#2B77C5]/15 selection:text-[#0F172A]">
    @include('public.partials.navbar', [
        'activePublicNav' => 'directory',
        'navLinks' => [
            ['key' => 'directory', 'label' => 'Direktori CV Publik', 'href' => route('public.directory')],
            ['key' => 'templates', 'label' => 'Template CV', 'href' => route('cv.templates')],
            ['key' => 'about', 'label' => 'Tentang PortoCV', 'href' => route('public.visitor')],
        ],
    ])

    <main class="px-4 py-8 sm:px-8 sm:py-10">
        <div class="mx-auto max-w-[1200px] space-y-6">
            {{-- Dark Navy Hero Banner --}}
            <section class="rounded-xl bg-[#132C46] px-6 py-8 text-white sm:px-10 sm:py-9">
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#9BB7D4]">
                    Direktori CV Publik PortoCV
                </p>
                <h1 class="mt-2 text-[26px] font-bold leading-tight tracking-tight sm:text-[30px]">
                    Jelajahi Profil &amp; CV Profesional Terpublikasi
                </h1>
                <p class="mt-2 max-w-2xl text-[13.5px] leading-relaxed text-[#CBD5E1]">
                    Temukan akademisi, IT trainer, konsultan, dan praktisi yang membagikan versi CV publik mereka secara resmi.
                </p>

                <form method="GET" action="{{ route('public.directory') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
                    @if ($activeCategory !== 'all')
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                    <div class="relative flex-1">
                        <label for="directory-search" class="sr-only">Cari profil atau CV publik</label>
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input id="directory-search"
                               name="q"
                               type="search"
                               value="{{ $search }}"
                               placeholder="Cari nama, keahlian, atau klasifikasi (mis. Akademik, IT Governance, Cyber Security)..."
                               class="w-full rounded-lg bg-white py-2.5 pl-10 pr-4 text-[13px] text-[#0F172A] placeholder:text-[#64748B] focus:outline-none focus:ring-2 focus:ring-[#2B77C5]">
                    </div>
                    <button type="submit"
                            class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-6 py-2.5 text-[13px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] cursor-pointer">
                        Cari CV Publik
                    </button>
                </form>
            </section>

            {{-- Category Filter Pills & Count --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter kategori profil">
                    @foreach ($filters as $filter)
                        @php
                            $isActive = $activeCategory === $filter['key'];
                            $query = array_filter([
                                'category' => $filter['key'] !== 'all' ? $filter['key'] : null,
                                'q' => $search !== '' ? $search : null,
                            ]);
                        @endphp
                        <a href="{{ route('public.directory', $query) }}"
                           class="inline-flex items-center rounded-lg px-3.5 py-1.5 text-[12px] font-semibold transition {{ $isActive ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#334155] hover:border-[#CBD5E1] hover:bg-slate-50' }}">
                            {{ $filter['label'] }}
                        </a>
                    @endforeach
                </div>

                <p class="text-[12px] text-[#64748B]">
                    Menampilkan {{ count($profiles) }} profil unggulan dari {{ $totalPublicCvs }} CV publik
                </p>
            </div>

            {{-- 3-Column Profile Cards --}}
            <section aria-label="Profil Profesional Terpublikasi" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($profiles as $profile)
                    <article class="flex h-full flex-col justify-between rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] transition hover:border-[#CBD5E1] sm:p-6">
                        <div>
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#EBF2FA] text-[13px] font-bold text-[#132C46]">
                                    {{ $profile['initials'] }}
                                </div>
                                <div class="min-w-0">
                                    <h2 class="truncate text-[14.5px] font-bold text-[#132C46]">{{ $profile['name'] }}</h2>
                                    <p class="truncate text-[12px] text-[#64748B]">{{ $profile['role'] }}</p>
                                </div>
                            </div>

                            <p class="mt-4 text-[12.5px] leading-[1.6] text-[#475569]">
                                {{ $profile['bio'] }}
                            </p>

                            <p class="mt-4 text-[11.5px] font-medium text-[#64748B]">
                                {{ $profile['metrics'] }}
                            </p>

                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($profile['tags'] as $tag)
                                    <span class="inline-flex items-center rounded-md bg-[#EBF2FA] px-2.5 py-1 text-[11px] font-semibold text-[#1E3A5F]">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <a href="{{ route('cv.public', ['slug' => $profile['slug']]) }}"
                           class="mt-5 inline-flex w-full items-center justify-center rounded-lg px-4 py-2.5 text-[12.5px] font-semibold transition {{ $profile['is_primary'] ? 'bg-[#2B77C5] text-white shadow-xs hover:bg-[#2264A8]' : 'border border-[#CBD5E1] bg-white text-[#132C46] hover:bg-slate-50' }}">
                            Lihat CV Publik
                        </a>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 rounded-xl border border-dashed border-[#CBD5E1] bg-white px-6 py-12 text-center">
                        <p class="text-[13.5px] font-semibold text-[#132C46]">Tidak ada profil publik yang cocok</p>
                        <p class="mt-1 text-[12px] text-[#64748B]">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        <a href="{{ route('public.directory') }}"
                           class="mt-4 inline-flex items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50">
                            Tampilkan Semua Profil
                        </a>
                    </div>
                @endforelse
            </section>

            {{-- Privacy Notice Banner --}}
            <aside class="rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-5 py-3.5">
                <p class="border-l-[3px] border-[#132C46] pl-3.5 text-[12px] leading-relaxed text-[#1E3A5F]">
                    Public Visitor hanya dapat melihat snapshot CV yang dipublikasikan secara eksplisit. Data Master Portfolio dan lampiran dokumen tetap bersifat privat.
                </p>
            </aside>
        </div>
    </main>
</body>
</html>
