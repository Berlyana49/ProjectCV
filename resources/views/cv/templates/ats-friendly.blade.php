@php
    use Illuminate\Support\Str;

    $fullName = $cv['full_name'] ?? '';
    $headline = $cv['headline'] ?? '';
    $contact = $cv['contact'] ?? [];
    $summary = $cv['summary'] ?? '';
    $experiences = $cv['experiences'] ?? [];
    $educations = $cv['educations'] ?? [];
    $certifications = $cv['certifications'] ?? [];
    $technicalSkills = $cv['technical_skills'] ?? [];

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
    <title>{{ $fullName !== '' ? $fullName . ' — CV ATS Friendly' : 'Preview CV — ATS Friendly' }}</title>

    @fonts

    <x-cv.preview-styles />

    @if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
        {{-- Fallback CSS khusus template ATS Friendly apabila asset Vite belum dibuild --}}
        <style>
            .cv-header {
                border-bottom: 2px solid #0f172a;
                padding-bottom: 0.9rem;
            }

            .cv-name {
                font-size: 21pt;
                line-height: 1.15;
                font-weight: 700;
                letter-spacing: -0.015em;
                text-transform: uppercase;
                color: #0f172a;
            }

            .cv-headline {
                margin-top: 0.3rem;
                font-size: 11pt;
                line-height: 1.35;
                font-weight: 400;
                color: #1e293b;
            }

            .cv-contact {
                margin-top: 0.4rem;
                font-size: 9.25pt;
                line-height: 1.45;
                color: #475569;
            }

            .cv-section {
                margin-top: 1.15rem;
            }

            .cv-section-title {
                font-size: 9.5pt;
                line-height: 1.3;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #0f172a;
                border-bottom: 1px solid #d4d4d8;
                padding-bottom: 0.3rem;
                margin-bottom: 0.6rem;
            }

            .cv-body-text {
                font-size: 9.75pt;
                line-height: 1.55;
                color: #1f2937;
            }

            .cv-stack-md > * + * {
                margin-top: 0.8rem;
            }

            .cv-stack-sm > * + * {
                margin-top: 0.4rem;
            }

            .cv-exp-title {
                font-size: 9.75pt;
                line-height: 1.45;
                font-weight: 700;
                color: #0f172a;
            }

            .cv-exp-bullets {
                margin-top: 0.3rem;
                padding-left: 1.15rem;
                list-style-type: disc;
                font-size: 9.75pt;
                line-height: 1.52;
                color: #1f2937;
            }

            .cv-exp-bullets > li + li {
                margin-top: 0.25rem;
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
            padding: 17mm 19mm;
        }

        .cv-entry {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .cv-contact a {
            color: inherit;
            text-decoration: none;
        }

        .cv-contact a:hover {
            text-decoration: underline;
        }

        @page {
            size: A4 portrait;
            margin: 17mm 19mm;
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

            .cv-contact a {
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
                padding: 0 !important;
                margin: 0 !important;
                border: 0 !important;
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
            :code="$templateMeta['code'] ?? 'T1'"
            :title="$templateMeta['title'] ?? 'ATS Friendly — 1 Kolom Bersih (Hitam-Putih)'"
        />

        {{-- Lembar Kertas A4 CV --}}
        <main class="cv-a4-sheet bg-white border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.06)]">
            {{-- 1. Header: Nama, Headline, Kontak/URL --}}
            <header class="cv-header border-b-2 border-[#0f172a] pb-3.5">
                @if ($fullName !== '')
                    <h1 class="cv-name text-[21pt] leading-[1.15] font-bold tracking-[-0.015em] uppercase text-[#0f172a]">
                        {{ $fullName }}
                    </h1>
                @endif

                @if ($headline !== '')
                    <p class="cv-headline mt-1 text-[11pt] leading-[1.35] font-normal text-[#1e293b]">
                        {{ $headline }}
                    </p>
                @endif

                @if (! empty($contactItems))
                    <p class="cv-contact mt-1.5 text-[9.25pt] leading-[1.45] text-[#475569]">
                        @foreach ($contactItems as $item)
                            @if (! $loop->first)
                                <span aria-hidden="true">|</span>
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

            {{-- 2. Ringkasan Profesional --}}
            @if ($summary !== '')
                <section class="cv-section mt-4.5" aria-labelledby="section-summary">
                    <h2 id="section-summary" class="cv-section-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#0f172a] border-b border-[#d4d4d8] pb-1 mb-2.5">
                        Ringkasan Profesional
                    </h2>
                    <p class="cv-body-text text-[9.75pt] leading-[1.55] text-[#1f2937]">
                        {{ $summary }}
                    </p>
                </section>
            @endif

            {{-- 3. Pengalaman Kerja --}}
            @if (! empty($experiences))
                <section class="cv-section mt-4.5" aria-labelledby="section-experience">
                    <h2 id="section-experience" class="cv-section-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#0f172a] border-b border-[#d4d4d8] pb-1 mb-2.5">
                        Pengalaman Kerja
                    </h2>

                    <div class="cv-stack-md space-y-3">
                        @foreach ($experiences as $experience)
                            <article class="cv-entry">
                                <h3 class="cv-exp-title text-[9.75pt] leading-[1.45] font-bold text-[#0f172a]">
                                    {{ $experience['role'] }} — {{ $experience['organization'] }} ({{ $experience['period'] }})
                                </h3>

                                @if (! empty($experience['highlights']))
                                    <ul class="cv-exp-bullets mt-1 list-disc pl-4.5 space-y-1 text-[9.75pt] leading-[1.52] text-[#1f2937]">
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

            {{-- 4. Pendidikan --}}
            @if (! empty($educations))
                <section class="cv-section mt-4.5" aria-labelledby="section-education">
                    <h2 id="section-education" class="cv-section-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#0f172a] border-b border-[#d4d4d8] pb-1 mb-2.5">
                        Pendidikan
                    </h2>

                    <div class="cv-stack-sm space-y-1.5">
                        @foreach ($educations as $education)
                            <p class="cv-entry cv-body-text text-[9.75pt] leading-[1.52] text-[#1f2937]">
                                {{ $education['degree'] }} — {{ $education['institution'] }} ({{ $education['period'] }})
                                @if (! empty($education['note']))
                                    · {{ $education['note'] }}
                                @endif
                            </p>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 5. Sertifikasi & Keahlian Teknis --}}
            @if (! empty($certificationLabels) || ! empty($technicalSkills))
                <section class="cv-section mt-4.5" aria-labelledby="section-certifications-skills">
                    <h2 id="section-certifications-skills" class="cv-section-title text-[9.5pt] leading-[1.3] font-bold tracking-[0.06em] uppercase text-[#0f172a] border-b border-[#d4d4d8] pb-1 mb-2.5">
                        Sertifikasi &amp; Keahlian Teknis
                    </h2>

                    <div class="cv-stack-sm space-y-2 text-[9.75pt] leading-[1.52] text-[#1f2937]">
                        @if (! empty($certificationLabels))
                            <p class="cv-body-text">
                                Sertifikasi: {{ implode(', ', $certificationLabels) }}.
                            </p>
                        @endif

                        @if (! empty($technicalSkills))
                            <p class="cv-body-text">
                                Keahlian: {{ implode(', ', $technicalSkills) }}.
                            </p>
                        @endif
                    </div>
                </section>
            @endif
        </main>
    </div>
</body>
</html>
