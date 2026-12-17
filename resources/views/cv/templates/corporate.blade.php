@php
    use Illuminate\Support\Str;

    $fullName = $cv['full_name'] ?? '';
    $headline = $cv['headline'] ?? '';
    $contact = $cv['contact'] ?? [];
    $summary = $cv['summary'] ?? '';
    $experiences = $cv['experiences'] ?? [];
    $educations = $cv['educations'] ?? [];
    $certifications = $cv['certifications'] ?? [];
    $trainingsSpeaking = $cv['trainings_speaking'] ?? [];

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
    <title>{{ $fullName !== '' ? $fullName . ' — CV Corporate' : 'Preview CV — Corporate' }}</title>

    @fonts

    <x-cv.preview-styles />

    @if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
        {{-- Fallback CSS khusus template Corporate apabila asset Vite belum dibuild --}}
        <style>
            .cv-corporate-header {
                background-color: #131b2e;
                border-bottom: 3px solid #2563eb;
                color: #ffffff;
                padding: 14mm 19mm 12mm;
            }

            .cv-corporate-name {
                font-size: 21pt;
                line-height: 1.15;
                font-weight: 700;
                letter-spacing: -0.01em;
                text-transform: uppercase;
                color: #ffffff;
            }

            .cv-corporate-headline {
                margin-top: 0.35rem;
                font-size: 9.5pt;
                line-height: 1.35;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                color: #60a5fa;
            }

            .cv-corporate-contact {
                margin-top: 0.55rem;
                font-size: 8.75pt;
                line-height: 1.5;
                color: #cbd5e1;
            }

            .cv-corporate-body {
                padding: 11mm 19mm 16mm;
            }

            .cv-corporate-section + .cv-corporate-section {
                margin-top: 1.25rem;
            }

            .cv-corporate-title {
                font-size: 9.5pt;
                line-height: 1.3;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #2563eb;
                margin-bottom: 0.5rem;
            }

            .cv-corporate-text {
                font-size: 9.75pt;
                line-height: 1.55;
                color: #1f2937;
            }

            .cv-corporate-exp-list > * + * {
                margin-top: 0.9rem;
            }

            .cv-corporate-role {
                font-size: 9.75pt;
                line-height: 1.4;
                font-weight: 700;
                color: #0f172a;
            }

            .cv-corporate-meta {
                margin-top: 0.15rem;
                font-size: 8.75pt;
                line-height: 1.4;
                color: #64748b;
            }

            .cv-corporate-bullets {
                margin-top: 0.35rem;
                padding-left: 1.15rem;
                list-style-type: disc;
                font-size: 9.5pt;
                line-height: 1.52;
                color: #1f2937;
            }

            .cv-corporate-bullets > li + li {
                margin-top: 0.3rem;
            }

            .cv-corporate-edu-list {
                padding-left: 1.15rem;
                list-style-type: disc;
                font-size: 9.5pt;
                line-height: 1.52;
                color: #1f2937;
            }

            .cv-corporate-edu-list > li + li {
                margin-top: 0.3rem;
            }

            .cv-corporate-edu-item {
                font-weight: 700;
                color: #0f172a;
            }

            .cv-corporate-edu-note {
                font-weight: 400;
                color: #475569;
            }
        </style>
    @endif

    <style>
        body {
            font-family: 'Instrument Sans', 'Segoe UI', Arial, Helvetica, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Dimensi kertas A4 (210mm x 297mm, setara rasio 595 x 842 px) */
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            overflow: hidden;
        }

        .cv-corporate-header {
            padding: 14mm 19mm 12mm;
        }

        .cv-corporate-body {
            padding: 11mm 19mm 16mm;
        }

        .cv-entry {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .cv-corporate-contact a {
            color: inherit;
            text-decoration: none;
        }

        .cv-corporate-contact a:hover {
            text-decoration: underline;
        }

        @page {
            size: A4 portrait;
            margin: 14mm 0 14mm 0;
        }

        @page :first {
            margin: 0 0 14mm 0;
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

            .cv-corporate-contact a {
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
                margin: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                overflow: visible !important;
            }

            .cv-corporate-body {
                padding-bottom: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-[#eef2f6] text-[#111827] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        {{-- Bar kontrol pratinjau (disembunyikan saat cetak / export PDF) --}}
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T2'"
            :title="$templateMeta['title'] ?? 'Corporate — Formal Profesional & Header Tegas'"
        />

        {{-- Lembar Kertas A4 CV Corporate --}}
        <main class="cv-a4-sheet bg-white border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.06)]">
            {{-- 1. Header Blok Gelap Tegas + Aksen Biru --}}
            <header class="cv-corporate-header bg-[#131b2e] border-b-[3px] border-[#2563eb] text-white">
                @if ($fullName !== '')
                    <h1 class="cv-corporate-name text-[21pt] leading-[1.15] font-bold tracking-[-0.01em] uppercase text-white">
                        {{ $fullName }}
                    </h1>
                @endif

                @if ($headline !== '')
                    <p class="cv-corporate-headline mt-1.5 text-[9.5pt] leading-[1.35] font-semibold tracking-[0.04em] uppercase text-[#60a5fa]">
                        {{ $headline }}
                    </p>
                @endif

                @if (! empty($contactItems))
                    <p class="cv-corporate-contact mt-2 text-[8.75pt] leading-[1.5] text-[#cbd5e1]">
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

            {{-- Konten 1 Kolom Bersih --}}
            <div class="cv-corporate-body">
                {{-- 2. Profil Eksekutif --}}
                @if ($summary !== '')
                    <section class="cv-corporate-section" aria-labelledby="section-executive-profile">
                        <h2 id="section-executive-profile" class="cv-corporate-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#2563eb] mb-2">
                            Profil Eksekutif
                        </h2>
                        <p class="cv-corporate-text text-[9.75pt] leading-[1.55] text-[#1f2937]">
                            {{ $summary }}
                        </p>
                    </section>
                @endif

                {{-- 3. Pengalaman Profesional --}}
                @if (! empty($experiences))
                    <section class="cv-corporate-section mt-5" aria-labelledby="section-professional-experience">
                        <h2 id="section-professional-experience" class="cv-corporate-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#2563eb] mb-2">
                            Pengalaman Profesional
                        </h2>

                        <div class="cv-corporate-exp-list space-y-3.5">
                            @foreach ($experiences as $experience)
                                <article class="cv-entry">
                                    <h3 class="cv-corporate-role text-[9.75pt] leading-[1.4] font-bold text-[#0f172a]">
                                        {{ $experience['role'] }} — {{ $experience['organization'] }}
                                    </h3>

                                    <p class="cv-corporate-meta mt-0.5 text-[8.75pt] leading-[1.4] text-[#64748b]">
                                        {{ $experience['period'] }}@if (! empty($experience['location'])) · {{ $experience['location'] }}@endif
                                    </p>

                                    @if (! empty($experience['highlights']))
                                        <ul class="cv-corporate-bullets mt-1.5 list-disc pl-4.5 space-y-1 text-[9.5pt] leading-[1.52] text-[#1f2937]">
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

                {{-- 4. Pendidikan & Sertifikasi Utama --}}
                @if (! empty($educations) || ! empty($certificationLabels))
                    <section class="cv-corporate-section mt-5" aria-labelledby="section-education-certifications">
                        <h2 id="section-education-certifications" class="cv-corporate-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#2563eb] mb-2">
                            Pendidikan &amp; Sertifikasi Utama
                        </h2>

                        <ul class="cv-corporate-edu-list list-disc pl-4.5 space-y-1.5 text-[9.5pt] leading-[1.52] text-[#1f2937]">
                            @foreach ($educations as $education)
                                <li class="cv-entry cv-corporate-edu-item font-bold text-[#0f172a]">
                                    {{ $education['degree'] }} — {{ $education['institution'] }} ({{ $education['period'] }})
                                    @if (! empty($education['note']))
                                        <span class="cv-corporate-edu-note font-normal text-[#475569]">· {{ $education['note'] }}</span>
                                    @endif
                                </li>
                            @endforeach

                            @if (! empty($certificationLabels))
                                <li class="cv-entry">
                                    {{ implode(' · ', $certificationLabels) }}
                                </li>
                            @endif
                        </ul>
                    </section>
                @endif

                {{-- 5. Pelatihan & Speaking Terpilih --}}
                @if (! empty($trainingsSpeaking))
                    <section class="cv-corporate-section mt-5" aria-labelledby="section-training-speaking">
                        <h2 id="section-training-speaking" class="cv-corporate-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#2563eb] mb-2">
                            Pelatihan &amp; Speaking Terpilih
                        </h2>

                        <ul class="cv-corporate-bullets list-disc pl-4.5 space-y-1.5 text-[9.5pt] leading-[1.52] text-[#1f2937]">
                            @foreach ($trainingsSpeaking as $item)
                                <li class="cv-entry">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
