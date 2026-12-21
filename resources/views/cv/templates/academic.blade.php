@php
    $fullName = $cv['full_name'] ?? '';
    $headline = $cv['headline'] ?? '';
    $contact = $cv['contact'] ?? [];
    $educations = $cv['educations'] ?? [];
    $teachingExperiences = $cv['teaching_experiences'] ?? ($cv['experiences'] ?? []);
    $publications = $cv['publications'] ?? [];
    $researchGrants = $cv['research_grants'] ?? [];
    $ipCommunity = $cv['ip_community'] ?? [];

    $headerMetaItems = [];
    if (! empty($contact['email'])) {
        $headerMetaItems[] = [
            'label' => $contact['email'],
            'href' => 'mailto:' . $contact['email'],
        ];
    }
    if (! empty($contact['orcid'])) {
        $headerMetaItems[] = [
            'label' => 'ORCID: ' . $contact['orcid'],
            'href' => 'https://orcid.org/' . $contact['orcid'],
        ];
    }
    if (! empty($contact['sinta_id'])) {
        $headerMetaItems[] = [
            'label' => 'SINTA ID: ' . $contact['sinta_id'],
            'href' => null,
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullName !== '' ? $fullName . ' — CV Academic' : 'Preview CV — Academic' }}</title>

    @fonts

    <x-cv.preview-styles />

    @if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
        {{-- Fallback CSS khusus template Academic apabila asset Vite belum dibuild --}}
        <style>
            .cv-academic-sheet {
                border-top: 4px solid #1e293b;
            }

            .cv-academic-header {
                border-bottom: 1px solid #cbd5e1;
                padding-bottom: 0.9rem;
            }

            .cv-academic-name {
                font-size: 19.5pt;
                line-height: 1.18;
                font-weight: 700;
                color: #0f172a;
            }

            .cv-academic-headline {
                margin-top: 0.28rem;
                font-size: 9.75pt;
                line-height: 1.4;
                font-weight: 600;
                color: #2563eb;
            }

            .cv-academic-meta {
                margin-top: 0.35rem;
                font-size: 8.5pt;
                line-height: 1.45;
                color: #475569;
            }

            .cv-academic-section {
                margin-top: 1.05rem;
            }

            .cv-academic-title {
                font-size: 9pt;
                line-height: 1.3;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #0f172a;
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: 0.25rem;
                margin-bottom: 0.5rem;
            }

            .cv-academic-bullets {
                padding-left: 1.15rem;
                list-style-type: disc;
                font-size: 9.25pt;
                line-height: 1.48;
                color: #1f2937;
            }

            .cv-academic-bullets > li + li {
                margin-top: 0.3rem;
            }

            .cv-academic-pub-list > * + * {
                margin-top: 0.65rem;
            }

            .cv-academic-pub-title {
                font-size: 9.25pt;
                line-height: 1.42;
                font-weight: 700;
                color: #0f172a;
            }

            .cv-academic-pub-meta {
                margin-top: 0.15rem;
                font-size: 8.5pt;
                line-height: 1.42;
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

        /* Dimensi kertas A4 dengan tipografi serif formal (210mm x 297mm) */
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            padding: 15mm 18mm 16mm;
            font-family: Georgia, Cambria, 'Times New Roman', Times, serif;
            border-top: 4px solid #1e293b;
        }

        .cv-entry {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .cv-academic-meta a {
            color: inherit;
            text-decoration: none;
        }

        .cv-academic-meta a:hover {
            text-decoration: underline;
        }

        @page {
            size: A4 portrait;
            margin: 15mm 0 15mm 0;
        }

        @page :first {
            margin: 0 0 15mm 0;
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

            .cv-academic-meta a {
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
                padding: 14mm 18mm 0 !important;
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
            :code="$templateMeta['code'] ?? 'T4'"
            :title="$templateMeta['title'] ?? 'Academic — Tipografi Serif (Pendidikan, Riset, Publikasi, HKI)'"
        />

        {{-- Lembar Kertas A4 CV Academic --}}
        <main class="cv-a4-sheet cv-academic-sheet bg-white border border-[#dde3ea] border-t-4 border-t-[#1e293b] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.06)]">
            {{-- Header Akademik --}}
            <header class="cv-academic-header border-b border-[#cbd5e1] pb-3.5">
                @if ($fullName !== '')
                    <h1 class="cv-academic-name text-[19.5pt] leading-[1.18] font-bold text-[#0f172a]">
                        {{ $fullName }}
                    </h1>
                @endif

                @if ($headline !== '')
                    <p class="cv-academic-headline mt-1 text-[9.75pt] leading-[1.4] font-semibold text-[#2563eb]">
                        {{ $headline }}
                    </p>
                @endif

                @if (! empty($headerMetaItems))
                    <p class="cv-academic-meta mt-1.5 text-[8.5pt] leading-[1.45] text-[#475569]">
                        @foreach ($headerMetaItems as $item)
                            @if (! $loop->first)
                                <span aria-hidden="true">·</span>
                            @endif
                            @if ($item['href'])
                                <a
                                    href="{{ $item['href'] }}"
                                    @if (str_starts_with($item['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif
                                    class="text-inherit no-underline hover:underline print:no-underline"
                                >{{ $item['label'] }}</a>
                            @else
                                <span>{{ $item['label'] }}</span>
                            @endif
                        @endforeach
                    </p>
                @endif
            </header>

            {{-- 1. Pendidikan Akademik --}}
            @if (! empty($educations))
                <section class="cv-academic-section mt-4.5" aria-labelledby="section-academic-education">
                    <h2 id="section-academic-education" class="cv-academic-title text-[9pt] leading-[1.3] font-bold tracking-[0.05em] uppercase text-[#0f172a] border-b border-[#e2e8f0] pb-1 mb-2">
                        Pendidikan Akademik
                    </h2>
                    <ul class="cv-academic-bullets list-disc pl-4.5 space-y-1 text-[9.25pt] leading-[1.48] text-[#1f2937]">
                        @foreach ($educations as $education)
                            <li class="cv-entry">
                                {{ $education['degree'] }} — {{ $education['institution'] }} ({{ $education['period'] }})@if (! empty($education['note'])) · {{ $education['note'] }}@endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- 2. Pengalaman Mengajar --}}
            @if (! empty($teachingExperiences))
                <section class="cv-academic-section mt-4.5" aria-labelledby="section-teaching">
                    <h2 id="section-teaching" class="cv-academic-title text-[9pt] leading-[1.3] font-bold tracking-[0.05em] uppercase text-[#0f172a] border-b border-[#e2e8f0] pb-1 mb-2">
                        Pengalaman Mengajar
                    </h2>
                    <ul class="cv-academic-bullets list-disc pl-4.5 space-y-1 text-[9.25pt] leading-[1.48] text-[#1f2937]">
                        @foreach ($teachingExperiences as $teaching)
                            <li class="cv-entry">
                                {{ $teaching['role'] }} — {{ $teaching['organization'] }} ({{ $teaching['period'] }})
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- 3. Publikasi Ilmiah Terpilih --}}
            @if (! empty($publications))
                <section class="cv-academic-section mt-4.5" aria-labelledby="section-publications">
                    <h2 id="section-publications" class="cv-academic-title text-[9pt] leading-[1.3] font-bold tracking-[0.05em] uppercase text-[#0f172a] border-b border-[#e2e8f0] pb-1 mb-2">
                        Publikasi Ilmiah Terpilih
                    </h2>
                    <div class="cv-academic-pub-list space-y-2.5">
                        @foreach ($publications as $index => $publication)
                            <article class="cv-entry">
                                <p class="cv-academic-pub-title text-[9.25pt] leading-[1.42] font-bold text-[#0f172a]">
                                    {{ $index + 1 }}. {{ $publication['title'] }} ({{ $publication['year'] }})
                                </p>
                                <p class="cv-academic-pub-meta mt-0.5 text-[8.5pt] leading-[1.42] text-[#475569]">
                                    {{ $publication['role'] }} · {{ $publication['venue'] }}@if (! empty($publication['doi'])) · DOI: {{ $publication['doi'] }}@endif
                                </p>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            {{-- 4. Penelitian & Hibah --}}
            @if (! empty($researchGrants))
                <section class="cv-academic-section mt-4.5" aria-labelledby="section-research-grants">
                    <h2 id="section-research-grants" class="cv-academic-title text-[9pt] leading-[1.3] font-bold tracking-[0.05em] uppercase text-[#0f172a] border-b border-[#e2e8f0] pb-1 mb-2">
                        Penelitian &amp; Hibah
                    </h2>
                    <ul class="cv-academic-bullets list-disc pl-4.5 space-y-1 text-[9.25pt] leading-[1.48] text-[#1f2937]">
                        @foreach ($researchGrants as $grant)
                            <li class="cv-entry">
                                {{ $grant['role'] }} — {{ $grant['title'] }} ({{ $grant['source'] }}, {{ $grant['year'] }})
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif

            {{-- 5. HKI & Pengabdian Masyarakat --}}
            @if (! empty($ipCommunity))
                <section class="cv-academic-section mt-4.5" aria-labelledby="section-ip-community">
                    <h2 id="section-ip-community" class="cv-academic-title text-[9pt] leading-[1.3] font-bold tracking-[0.05em] uppercase text-[#0f172a] border-b border-[#e2e8f0] pb-1 mb-2">
                        HKI &amp; Pengabdian Masyarakat
                    </h2>
                    <ul class="cv-academic-bullets list-disc pl-4.5 space-y-1 text-[9.25pt] leading-[1.48] text-[#1f2937]">
                        @foreach ($ipCommunity as $item)
                            <li class="cv-entry">{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </main>
    </div>
</body>
</html>
