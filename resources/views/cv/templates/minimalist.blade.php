@php
    use Illuminate\Support\Str;

    $fullName = $cv['full_name'] ?? '';
    $headline = $cv['headline'] ?? '';
    $contact = $cv['contact'] ?? [];
    $summary = $cv['summary'] ?? '';
    $experiences = $cv['experiences'] ?? [];
    $trainingsSpeaking = $cv['trainings_speaking'] ?? [];
    $educations = $cv['educations'] ?? [];
    $certifications = $cv['certifications'] ?? [];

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
            'label' => preg_replace('#^https?://#', '', $portfolioUrl),
            'href' => Str::startsWith($portfolioUrl, ['http://', 'https://']) ? $portfolioUrl : 'https://' . $portfolioUrl,
            'external' => true,
        ];
    }

    $educationLabels = array_values(array_filter(array_map(static function (array $edu): string {
        if (! empty($edu['display'])) {
            return (string) $edu['display'];
        }

        $degree = trim((string) ($edu['degree'] ?? ''));
        $institution = trim((string) ($edu['institution'] ?? ''));
        $period = trim((string) ($edu['period'] ?? ''));

        if ($degree === '' && $institution === '') {
            return '';
        }

        $label = $institution !== '' ? "{$degree}, {$institution}" : $degree;

        return $period !== '' ? "{$label} ({$period})" : $label;
    }, $educations)));

    $certificationLabels = array_values(array_filter(array_map(static function (array $cert): string {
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
    <title>{{ $fullName !== '' ? $fullName . ' — CV Minimalist' : 'Preview CV — Minimalist' }}</title>

    @fonts

    <x-cv.preview-styles />

    @if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
        {{-- Fallback CSS khusus template Minimalist apabila asset Vite belum dibuild --}}
        <style>
            .cv-min-sheet {
                border-top: 3px solid #475569;
            }

            .cv-min-header {
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: 1rem;
            }

            .cv-min-name {
                font-size: 20pt;
                line-height: 1.18;
                font-weight: 600;
                letter-spacing: -0.015em;
                color: #0f172a;
            }

            .cv-min-headline {
                margin-top: 0.3rem;
                font-size: 9.75pt;
                line-height: 1.4;
                font-weight: 400;
                color: #64748b;
            }

            .cv-min-contact {
                margin-top: 0.4rem;
                font-size: 8.5pt;
                line-height: 1.45;
                color: #64748b;
            }

            .cv-min-section {
                margin-top: 1.35rem;
            }

            .cv-min-section-divided {
                border-top: 1px solid #f1f5f9;
                padding-top: 1.15rem;
            }

            .cv-min-title {
                font-size: 8.5pt;
                line-height: 1.3;
                font-weight: 600;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #475569;
                margin-bottom: 0.55rem;
            }

            .cv-min-text {
                font-size: 9.25pt;
                line-height: 1.6;
                color: #334155;
            }

            .cv-min-exp-list > * + * {
                margin-top: 0.95rem;
            }

            .cv-min-exp-row {
                display: flex;
                justify-content: space-between;
                align-items: baseline;
                gap: 1rem;
            }

            .cv-min-role {
                font-size: 9.5pt;
                line-height: 1.4;
                font-weight: 600;
                color: #0f172a;
            }

            .cv-min-period {
                font-size: 8.5pt;
                line-height: 1.4;
                color: #64748b;
                flex-shrink: 0;
            }

            .cv-min-exp-desc {
                margin-top: 0.2rem;
                font-size: 9.25pt;
                line-height: 1.55;
                color: #475569;
            }

            .cv-min-bullets {
                padding-left: 1.1rem;
                list-style-type: disc;
                font-size: 9.25pt;
                line-height: 1.55;
                color: #334155;
            }

            .cv-min-bullets > li + li {
                margin-top: 0.35rem;
            }

            .cv-min-edu-primary {
                font-size: 9.25pt;
                line-height: 1.55;
                color: #1e293b;
            }

            .cv-min-edu-secondary {
                margin-top: 0.3rem;
                font-size: 8.75pt;
                line-height: 1.5;
                color: #64748b;
            }
        </style>
    @endif

    <style>
        body {
            font-family: 'Instrument Sans', 'Segoe UI', Arial, Helvetica, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Dimensi kertas A4 Minimalist dengan whitespace lega (210mm x 297mm) */
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            padding: 18mm 20mm;
            border-top: 3px solid #475569;
        }

        .cv-entry {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .cv-min-contact a {
            color: inherit;
            text-decoration: none;
        }

        .cv-min-contact a:hover {
            text-decoration: underline;
        }

        @page {
            size: A4 portrait;
            margin: 16mm 0 16mm 0;
        }

        @page :first {
            margin: 0 0 16mm 0;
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

            .cv-min-contact a {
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
                width: 100% !important;
                max-width: none !important;
                min-height: auto !important;
                padding: 16mm 20mm 0 !important;
                margin: 0 !important;
                border-right: 0 !important;
                border-bottom: 0 !important;
                border-left: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body class="bg-[#eef2f6] text-[#111827] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        {{-- Bar kontrol pratinjau (disembunyikan saat cetak / export PDF) --}}
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T6'"
            :title="$templateMeta['title'] ?? 'Minimalist — Whitespace Lega & Tipografi Ringan'"
        />

        {{-- Lembar Kertas A4 CV Minimalist --}}
        <main class="cv-a4-sheet cv-min-sheet bg-white border border-[#dde3ea] border-t-[3px] border-t-[#475569] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.06)]">
            {{-- 1. Nama & Kontak --}}
            <header class="cv-min-header border-b border-[#e2e8f0] pb-4">
                @if ($fullName !== '')
                    <h1 class="cv-min-name text-[20pt] leading-[1.18] font-semibold tracking-[-0.015em] text-[#0f172a]">
                        {{ $fullName }}
                    </h1>
                @endif

                @if ($headline !== '')
                    <p class="cv-min-headline mt-1 text-[9.75pt] leading-[1.4] font-normal text-[#64748b]">
                        {{ $headline }}
                    </p>
                @endif

                @if (! empty($contactItems))
                    <p class="cv-min-contact mt-1.5 text-[8.5pt] leading-[1.45] text-[#64748b]">
                        @foreach ($contactItems as $item)
                            @if (! $loop->first)
                                <span aria-hidden="true">·</span>
                            @endif
                            @if ($item['href'])
                                <a
                                    href="{{ $item['href'] }}"
                                    @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif
                                    class="text-inherit no-underline hover:underline print:no-underline"
                                >{{ $item['label'] }}</a>
                            @else
                                <span>{{ $item['label'] }}</span>
                            @endif
                        @endforeach
                    </p>
                @endif
            </header>

            {{-- 2. Tentang / Profil --}}
            @if ($summary !== '')
                <section class="cv-min-section mt-5.5" aria-labelledby="section-min-about">
                    <h2 id="section-min-about" class="cv-min-title text-[8.5pt] leading-[1.3] font-semibold uppercase tracking-[0.08em] text-[#475569] mb-2">
                        Tentang
                    </h2>
                    <p class="cv-min-text text-[9.25pt] leading-[1.6] text-[#334155]">
                        {{ $summary }}
                    </p>
                </section>
            @endif

            {{-- 3. Pengalaman Utama --}}
            @if (! empty($experiences))
                <section class="cv-min-section cv-min-section-divided mt-5.5 border-t border-[#f1f5f9] pt-4.5" aria-labelledby="section-min-experience">
                    <h2 id="section-min-experience" class="cv-min-title text-[8.5pt] leading-[1.3] font-semibold uppercase tracking-[0.08em] text-[#475569] mb-2.5">
                        Pengalaman Utama
                    </h2>

                    <div class="cv-min-exp-list space-y-4">
                        @foreach ($experiences as $experience)
                            <article class="cv-entry">
                                <div class="cv-min-exp-row flex justify-between items-baseline gap-4">
                                    <h3 class="cv-min-role text-[9.5pt] leading-[1.4] font-semibold text-[#0f172a]">
                                        {{ $experience['role'] }} — {{ $experience['organization'] }}
                                    </h3>
                                    @if (! empty($experience['period']))
                                        <span class="cv-min-period text-[8.5pt] leading-[1.4] text-[#64748b] shrink-0">
                                            {{ $experience['period'] }}
                                        </span>
                                    @endif
                                </div>

                                @foreach ($experience['highlights'] ?? [] as $highlight)
                                    <p class="cv-min-exp-desc mt-1 text-[9.25pt] leading-[1.55] text-[#475569]">
                                        {{ $highlight }}
                                    </p>
                                @endforeach
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 4. Pelatihan & Publikasi Terpilih --}}
            @if (! empty($trainingsSpeaking))
                <section class="cv-min-section cv-min-section-divided mt-5.5 border-t border-[#f1f5f9] pt-4.5" aria-labelledby="section-min-trainings">
                    <h2 id="section-min-trainings" class="cv-min-title text-[8.5pt] leading-[1.3] font-semibold uppercase tracking-[0.08em] text-[#475569] mb-2.5">
                        Pelatihan &amp; Publikasi Terpilih
                    </h2>

                    <ul class="cv-min-bullets list-disc pl-4.5 space-y-1.5 text-[9.25pt] leading-[1.55] text-[#334155]">
                        @foreach ($trainingsSpeaking as $item)
                            <li class="cv-entry">{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- 5. Pendidikan & Sertifikasi --}}
            @if (! empty($educationLabels) || ! empty($certificationLabels))
                <section class="cv-min-section cv-min-section-divided mt-5.5 border-t border-[#f1f5f9] pt-4.5" aria-labelledby="section-min-education">
                    <h2 id="section-min-education" class="cv-min-title text-[8.5pt] leading-[1.3] font-semibold uppercase tracking-[0.08em] text-[#475569] mb-2">
                        Pendidikan &amp; Sertifikasi
                    </h2>

                    @if (! empty($educationLabels))
                        <p class="cv-min-edu-primary text-[9.25pt] leading-[1.55] text-[#1e293b]">
                            {{ implode(' · ', $educationLabels) }}
                        </p>
                    @endif

                    @if (! empty($certificationLabels))
                        <p class="cv-min-edu-secondary mt-1.5 text-[8.75pt] leading-[1.5] text-[#64748b]">
                            {{ implode(' · ', $certificationLabels) }}
                        </p>
                    @endif
                </section>
            @endif
        </main>
    </div>
</body>
</html>
