@php
    use Illuminate\Support\Str;

    $fullName = $cv['full_name'] ?? '';
    $headline = $cv['headline'] ?? '';
    $avatarUrl = $cv['avatar_url'] ?? null;
    $contact = $cv['contact'] ?? [];
    $summary = $cv['summary'] ?? '';
    $experiences = $cv['experiences'] ?? [];
    $educations = $cv['educations'] ?? [];
    $certifications = $cv['certifications'] ?? [];
    $strategicSkills = $cv['technical_skills'] ?? [];

    $initials = trim((string) ($cv['initials'] ?? ''));
    if ($initials === '' && $fullName !== '') {
        $words = preg_split('/\s+/', preg_replace('/[^A-Za-z\s]/', '', $fullName)) ?: [];
        $words = array_values(array_filter($words));
        $initials = Str::upper(
            collect($words)->take(2)->map(static fn (string $word): string => Str::substr($word, 0, 1))->implode('')
        );
    }

    $contactItems = [];
    if (! empty($contact['email'])) {
        $contactItems[] = [
            'label' => $contact['email'],
            'href' => 'mailto:' . $contact['email'],
            'external' => false,
        ];
    }
    if (! empty($contact['phone'])) {
        $contactItems[] = [
            'label' => $contact['phone'],
            'href' => 'tel:' . preg_replace('/[^+\d]/', '', $contact['phone']),
            'external' => false,
        ];
    }
    if (! empty($contact['location'])) {
        $contactItems[] = [
            'label' => $contact['location'],
            'href' => null,
            'external' => false,
        ];
    }
    if (! empty($contact['portfolio_url'])) {
        $portfolioUrl = $contact['portfolio_url'];
        $contactItems[] = [
            'label' => $contact['portfolio_label'] ?? preg_replace('#^https?://#', '', $portfolioUrl),
            'href' => Str::startsWith($portfolioUrl, ['http://', 'https://']) ? $portfolioUrl : 'https://' . $portfolioUrl,
            'external' => true,
        ];
    }

    $credentialLabels = array_values(array_filter(array_map(static function (array $cert): string {
        $name = trim((string) ($cert['name'] ?? ''));
        $year = trim((string) ($cert['year'] ?? ''));

        if ($name === '') {
            return '';
        }

        return $year !== '' ? "{$name} ({$year})" : $name;
    }, $certifications)));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullName !== '' ? $fullName . ' — CV Executive' : 'Preview CV — Executive' }}</title>

    @fonts

    <x-cv.preview-styles />

    @if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
        {{-- Fallback CSS khusus template Executive apabila asset Vite belum dibuild --}}
        <style>
            .cv-exec-sidebar {
                background-color: #1e2b3e;
                color: #ffffff;
                padding: 12mm 6.5mm;
            }

            .cv-exec-avatar {
                width: 18mm;
                height: 18mm;
                margin: 0 auto;
                border-radius: 9999px;
                background-color: #ffffff;
                color: #1e2b3e;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18pt;
                font-weight: 700;
                letter-spacing: -0.02em;
                overflow: hidden;
            }

            .cv-exec-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .cv-exec-side-section {
                margin-top: 1.4rem;
            }

            .cv-exec-side-title {
                font-size: 8pt;
                line-height: 1.3;
                font-weight: 700;
                letter-spacing: 0.07em;
                text-transform: uppercase;
                color: #93c5fd;
                margin-bottom: 0.45rem;
            }

            .cv-exec-side-plain {
                list-style: none;
                padding-left: 0;
                font-size: 8pt;
                line-height: 1.45;
                color: #e2e8f0;
                overflow-wrap: anywhere;
            }

            .cv-exec-side-plain > li + li {
                margin-top: 0.3rem;
            }

            .cv-exec-side-bullets {
                padding-left: 0.95rem;
                list-style-type: disc;
                font-size: 8.25pt;
                line-height: 1.45;
                color: #e2e8f0;
            }

            .cv-exec-side-bullets > li + li {
                margin-top: 0.28rem;
            }

            .cv-exec-main {
                background-color: #ffffff;
                color: #1f2937;
                padding: 12mm 11mm;
            }

            .cv-exec-header {
                border-bottom: 1px solid #cbd5e1;
                padding-bottom: 0.85rem;
            }

            .cv-exec-name {
                font-size: 19.5pt;
                line-height: 1.18;
                font-weight: 700;
                color: #0f172a;
            }

            .cv-exec-headline {
                margin-top: 0.28rem;
                font-size: 8.75pt;
                line-height: 1.35;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                color: #2563eb;
            }

            .cv-exec-section {
                margin-top: 1.15rem;
            }

            .cv-exec-title {
                font-size: 9pt;
                line-height: 1.3;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #0f172a;
                margin-bottom: 0.45rem;
            }

            .cv-exec-text {
                font-size: 9.25pt;
                line-height: 1.55;
                color: #1f2937;
            }

            .cv-exec-exp-list > * + * {
                margin-top: 0.9rem;
            }

            .cv-exec-role {
                font-size: 9.5pt;
                line-height: 1.4;
                font-weight: 700;
                color: #0f172a;
            }

            .cv-nowrap {
                white-space: nowrap;
            }

            .cv-exec-bullets {
                margin-top: 0.3rem;
                padding-left: 1.1rem;
                list-style-type: disc;
                font-size: 9.25pt;
                line-height: 1.5;
                color: #1f2937;
            }

            .cv-exec-bullets > li + li {
                margin-top: 0.25rem;
            }

            .cv-exec-edu-list > * + * {
                margin-top: 0.35rem;
            }
        </style>
    @endif

    <style>
        body {
            font-family: 'Instrument Sans', 'Segoe UI', Arial, Helvetica, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Dimensi kertas A4 2 kolom Executive (210mm x 297mm) */
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            overflow: hidden;
        }

        .cv-exec-grid {
            display: grid;
            grid-template-columns: 60mm minmax(0, 1fr);
        }

        .cv-exec-sidebar {
            padding: 12mm 6.5mm;
        }

        .cv-exec-main {
            padding: 12mm 11mm;
        }

        .cv-exec-avatar {
            width: 18mm;
            height: 18mm;
        }

        .cv-entry {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .cv-exec-side-plain a {
            color: inherit;
            text-decoration: none;
        }

        .cv-exec-side-plain a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width: 639px) {
            .cv-exec-grid {
                grid-template-columns: 1fr;
            }
        }

        @page {
            size: A4 portrait;
            margin: 0;
        }

        @media print {
            html,
            body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .cv-exec-side-plain a {
                text-decoration: none !important;
            }

            .cv-preview-shell {
                min-height: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                background: #ffffff !important;
                display: block !important;
            }

            .cv-a4-sheet {
                width: 210mm !important;
                max-width: none !important;
                min-height: 296mm !important;
                margin: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            .cv-exec-grid {
                grid-template-columns: 60mm minmax(0, 1fr) !important;
            }
        }
    </style>
</head>
<body class="bg-[#eef2f6] text-[#111827] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        {{-- Bar kontrol pratinjau (disembunyikan saat cetak / export PDF) --}}
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T5'"
            :title="$templateMeta['title'] ?? 'Executive — Aksen Garis Tebal & Summary Menonjol'"
        />

        {{-- Lembar Kertas A4 CV Executive 2 Kolom --}}
        <div class="cv-a4-sheet cv-exec-grid bg-white border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.06)]">
            {{-- Kolom Kiri: Sidebar Gelap Eksekutif --}}
            <aside class="cv-exec-sidebar bg-[#1e2b3e] text-white">
                {{-- Lingkaran Inisial Putih / Foto --}}
                <div class="cv-exec-avatar mx-auto rounded-full bg-white text-[#1e2b3e] flex items-center justify-center font-bold text-[18pt] tracking-tight overflow-hidden">
                    @if (! empty($avatarUrl))
                        <img src="{{ $avatarUrl }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                    @else
                        <span>{{ $initials !== '' ? $initials : 'CV' }}</span>
                    @endif
                </div>

                {{-- Kontak Eksekutif --}}
                @if (! empty($contactItems))
                    <section class="cv-exec-side-section mt-6" aria-labelledby="exec-sidebar-contact">
                        <h2 id="exec-sidebar-contact" class="cv-exec-side-title text-[8pt] leading-[1.3] font-bold uppercase tracking-[0.07em] text-[#93c5fd] mb-2">
                            Kontak Eksekutif
                        </h2>
                        <ul class="cv-exec-side-plain list-none pl-0 space-y-1.5 text-[8pt] leading-[1.45] text-[#e2e8f0] break-words">
                            @foreach ($contactItems as $item)
                                <li>
                                    @if ($item['href'])
                                        <a
                                            href="{{ $item['href'] }}"
                                            @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                                            class="text-inherit no-underline hover:underline print:no-underline"
                                        >{{ $item['label'] }}</a>
                                    @else
                                        <span>{{ $item['label'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- Keahlian Strategis --}}
                @if (! empty($strategicSkills))
                    <section class="cv-exec-side-section mt-6" aria-labelledby="exec-sidebar-skills">
                        <h2 id="exec-sidebar-skills" class="cv-exec-side-title text-[8pt] leading-[1.3] font-bold uppercase tracking-[0.07em] text-[#93c5fd] mb-2">
                            Keahlian Strategis
                        </h2>
                        <ul class="cv-exec-side-bullets list-disc pl-3.5 space-y-1 text-[8.25pt] leading-[1.45] text-[#e2e8f0]">
                            @foreach ($strategicSkills as $skill)
                                <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- Kredensial --}}
                @if (! empty($credentialLabels))
                    <section class="cv-exec-side-section mt-6" aria-labelledby="exec-sidebar-credentials">
                        <h2 id="exec-sidebar-credentials" class="cv-exec-side-title text-[8pt] leading-[1.3] font-bold uppercase tracking-[0.07em] text-[#93c5fd] mb-2">
                            Kredensial
                        </h2>
                        <ul class="cv-exec-side-plain list-none pl-0 space-y-1.5 text-[8.25pt] leading-[1.45] text-[#e2e8f0]">
                            @foreach ($credentialLabels as $credential)
                                <li>{{ $credential }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </aside>

            {{-- Kolom Kanan: Konten Utama Eksekutif --}}
            <main class="cv-exec-main bg-white text-[#1f2937]">
                {{-- Header Nama & Jabatan --}}
                <header class="cv-exec-header border-b border-[#cbd5e1] pb-3.5">
                    @if ($fullName !== '')
                        <h1 class="cv-exec-name text-[19.5pt] leading-[1.18] font-bold text-[#0f172a]">
                            {{ $fullName }}
                        </h1>
                    @endif

                    @if ($headline !== '')
                        <p class="cv-exec-headline mt-1 text-[8.75pt] leading-[1.35] font-bold tracking-[0.04em] uppercase text-[#2563eb]">
                            {{ $headline }}
                        </p>
                    @endif
                </header>

                {{-- 1. Ringkasan Eksekutif --}}
                @if ($summary !== '')
                    <section class="cv-exec-section mt-4.5" aria-labelledby="section-exec-summary">
                        <h2 id="section-exec-summary" class="cv-exec-title text-[9pt] leading-[1.3] font-bold uppercase tracking-[0.05em] text-[#0f172a] mb-1.5">
                            Ringkasan Eksekutif
                        </h2>
                        <p class="cv-exec-text text-[9.25pt] leading-[1.55] text-[#1f2937]">
                            {{ $summary }}
                        </p>
                    </section>
                @endif

                {{-- 2. Pengalaman Kepemimpinan --}}
                @if (! empty($experiences))
                    <section class="cv-exec-section mt-4.5" aria-labelledby="section-exec-leadership">
                        <h2 id="section-exec-leadership" class="cv-exec-title text-[9pt] leading-[1.3] font-bold uppercase tracking-[0.05em] text-[#0f172a] mb-2">
                            Pengalaman Kepemimpinan
                        </h2>

                        <div class="cv-exec-exp-list space-y-3.5">
                            @foreach ($experiences as $experience)
                                <article class="cv-entry">
                                    <h3 class="cv-exec-role text-[9.5pt] leading-[1.4] font-bold text-[#0f172a]">
                                        {{ $experience['role'] }} — {{ $experience['organization'] }} <span class="cv-nowrap whitespace-nowrap">({{ $experience['period'] }})</span>
                                    </h3>

                                    @if (! empty($experience['highlights']))
                                        <ul class="cv-exec-bullets mt-1 list-disc pl-4.5 space-y-1 text-[9.25pt] leading-[1.5] text-[#1f2937]">
                                            @foreach ($experience['highlights'] as $highlight)
                                                <li>{{ $highlight }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- 3. Pendidikan --}}
                @if (! empty($educations))
                    <section class="cv-exec-section mt-4.5" aria-labelledby="section-exec-education">
                        <h2 id="section-exec-education" class="cv-exec-title text-[9pt] leading-[1.3] font-bold uppercase tracking-[0.05em] text-[#0f172a] mb-2">
                            Pendidikan
                        </h2>

                        <div class="cv-exec-edu-list space-y-1.5">
                            @foreach ($educations as $education)
                                <p class="cv-entry cv-exec-text text-[9.25pt] leading-[1.48] text-[#1f2937]">
                                    {{ $education['degree'] }} — {{ $education['institution'] }} ({{ $education['period'] }})@if (! empty($education['note'])) · {{ $education['note'] }}@endif
                                </p>
                            @endforeach
                        </div>
                    </section>
                @endif
            </main>
        </div>
    </div>
</body>
</html>
