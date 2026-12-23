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
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            background-color: #F4F7FA;
            color: #0F172A;
        }
    </style>
</head>
<body class="min-h-dvh antialiased selection:bg-[#2B77C5]/15 selection:text-[#0F172A]">
    @include('public.partials.navbar', [
        'activePublicNav' => 'visitor',
        'navLinks' => [
            ['key' => 'visitor', 'label' => 'Akses CV Publik', 'href' => route('public.visitor')],
            ['key' => 'directory', 'label' => 'Direktori CV', 'href' => route('public.directory')],
            ['key' => 'about', 'label' => 'Tentang PortoCV', 'href' => '#catatan-privasi'],
        ],
    ])

    <main class="px-4 py-12 sm:px-6 sm:py-16">
        <div class="mx-auto max-w-[780px] space-y-5">
            {{-- Heading --}}
            <header>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#2B77C5]">
                    Public Visitor Access
                </p>
                <h1 class="mt-2 text-[28px] font-bold leading-tight tracking-tight text-[#132C46] sm:text-[32px]">
                    Akses CV Profesional Melalui Tautan Publik
                </h1>
                <p class="mt-2 text-[13.5px] leading-relaxed text-[#64748B]">
                    Masukkan URL atau kode CV yang dibagikan untuk melihat profil dan riwayat terverifikasi tanpa perlu login.
                </p>
            </header>

            {{-- Public URL Input Card --}}
            <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
                <form method="POST" action="{{ route('public.visitor.open') }}" class="space-y-2.5">
                    @csrf
                    <label for="public-cv-target" class="block text-[12.5px] font-bold text-[#132C46]">
                        Tautan atau Kode CV Publik
                    </label>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                            </svg>
                            <input id="public-cv-target"
                                   name="target"
                                   type="text"
                                   value="{{ old('target') }}"
                                   required
                                   placeholder="portocv.id/cv/asep-surahmat-akademik-2026"
                                   class="w-full rounded-lg border border-[#CBD5E1] bg-white py-2.5 pl-10 pr-4 text-[13px] text-[#0F172A] placeholder:text-[#64748B] focus:border-[#2B77C5] focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </div>
                        <button type="submit"
                                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-5 py-2.5 text-[13px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2 cursor-pointer">
                            Buka CV Publik
                        </button>
                    </div>

                    @error('target')
                        <p role="alert" class="text-[12px] font-medium text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="text-[11.5px] text-[#64748B]">
                        Tautan hanya membuka snapshot versi CV yang secara eksplisit dipublikasikan oleh pemilik akun.
                    </p>
                </form>
            </section>

            {{-- Sample Links & Register Card --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
                <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
                    <h2 class="text-[13.5px] font-bold text-[#132C46]">Contoh Tautan CV Publik</h2>

                    <div class="mt-3.5 space-y-2.5">
                        @foreach ($sampleLinks as $sample)
                            <a href="{{ route('cv.public', ['slug' => $sample['slug']]) }}"
                               class="flex items-center justify-between gap-4 rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] px-4 py-3 transition hover:border-[#CBD5E1] hover:bg-[#F3F6FA]">
                                <div class="min-w-0">
                                    <p class="truncate text-[12.5px] font-bold text-[#132C46]">{{ $sample['title'] }}</p>
                                    <p class="mt-0.5 truncate text-[11.5px] text-[#64748B]">{{ $sample['url_label'] }}</p>
                                </div>
                                <span class="shrink-0 text-[12px] font-semibold text-[#2B77C5]">Lihat CV</span>
                            </a>
                        @endforeach
                    </div>
                </section>

                <section class="flex flex-col justify-between rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] sm:p-6">
                    <div>
                        <h2 class="text-[13.5px] font-bold text-[#132C46]">Buat Portofolio Sendiri</h2>
                        <p class="mt-2.5 text-[12.5px] leading-relaxed text-[#64748B]">
                            Daftar sebagai Registered User untuk mengelola Master Portfolio dan menghasilkan multi-versi CV siap cetak.
                        </p>
                    </div>

                    <a href="{{ route('register') }}"
                       class="mt-5 inline-flex w-full items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12.5px] font-semibold text-[#132C46] transition hover:bg-slate-50">
                        Daftar Registered User
                    </a>
                </section>
            </div>

            {{-- Privacy Notice Banner --}}
            <aside id="catatan-privasi" class="rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-5 py-3.5">
                <p class="border-l-[3px] border-[#132C46] pl-3.5 text-[12px] leading-relaxed text-[#1E3A5F]">
                    <strong class="font-semibold">Catatan Privasi:</strong>
                    Master portfolio, draft CV, dan lampiran dokumen pengguna bersifat privat secara default dan tidak dapat diakses oleh Public Visitor.
                </p>
            </aside>
        </div>
    </main>
</body>
</html>
