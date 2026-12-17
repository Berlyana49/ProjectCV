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
    $technicalSkills = $cv['technical_skills'] ?? [];
    $trainingsSpeaking = $cv['trainings_speaking'] ?? [];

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
    <title>{{ $fullName !== '' ? $fullName . ' — CV Modern' : 'Preview CV — Modern' }}</title>

    @fonts

    <x-cv.preview-styles />

    @if (! file_exists(public_path('build/manifest.json')) && ! file_exists(public_path('hot')))
        {{-- Fallback CSS khusus template Modern apabila asset Vite belum dibuild --}}
        <style>
            .cv-modern-sidebar {
                background-color: #131b2e;
                color: #ffffff;
                padding: 13mm 7.5mm;
            }

            .cv-modern-avatar {
                width: 20mm;
                height: 20mm;
                margin: 0 auto;
                border-radius: 9999px;
                background-color: #3b82f6;
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20pt;
                font-weight: 700;
                letter-spacing: -0.02em;
                overflow: hidden;
            }

            .cv-modern-avatar img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .cv-modern-name {
                margin-top: 1.2rem;
                font-size: 13.5pt;
                line-height: 1.22;
                font-weight: 700;
                color: #ffffff;
            }

            .cv-modern-headline {
                margin-top: 0.35rem;
                font-size: 9pt;
                line-height: 1.4;
                color: #94a3b8;
            }

            .cv-modern-side-section {
                margin-top: 1.35rem;
            }

            .cv-modern-side-title {
                font-size: 8.5pt;
                line-height: 1.3;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #60a5fa;
                margin-bottom: 0.45rem;
            }

            .cv-modern-contact-list {
                list-style: none;
                padding-left: 0;
            }

            .cv-modern-contact-list > * + * {
                margin-top: 0.3rem;
            }

            .cv-modern-contact-item {
                font-size: 8.25pt;
                line-height: 1.42;
                color: #e2e8f0;
                overflow-wrap: anywhere;
            }

            .cv-modern-side-bullets {
                padding-left: 0.95rem;
                list-style-type: disc;
                font-size: 8.5pt;
                line-height: 1.45;
                color: #e2e8f0;
            }

            .cv-modern-side-bullets > li + li {
                margin-top: 0.25rem;
            }

            .cv-modern-main {
                background-color: #ffffff;
                color: #1f2937;
                padding: 13mm 12mm;
            }

            .cv-modern-section + .cv-modern-section {
                margin-top: 1.25rem;
            }

            .cv-modern-main-title {
                font-size: 9.5pt;
                line-height: 1.3;
                font-weight: 700;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #2563eb;
                margin-bottom: 0.5rem;
            }

            .cv-modern-text {
                font-size: 9.5pt;
                line-height: 1.55;
                color: #1f2937;
            }

            .cv-modern-exp-list > * + * {
                margin-top: 0.9rem;
            }

            .cv-modern-role {
                font-size: 9.75pt;
                line-height: 1.4;
                font-weight: 700;
                color: #0f172a;
            }

            .cv-modern-bullets {
                margin-top: 0.3rem;
                padding-left: 1.1rem;
                list-style-type: disc;
                font-size: 9.5pt;
                line-height: 1.52;
                color: #1f2937;
            }

            .cv-modern-bullets > li + li {
                margin-top: 0.28rem;
            }

            .cv-modern-edu-list > * + * {
                margin-top: 0.625rem;
            }

            .cv-modern-edu-note {
                margin-top: 0.2rem;
                font-size: 9pt;
                line-height: 1.45;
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

        /* Dimensi kertas A4 2 kolom (210mm x 297mm, setara rasio 595 x 842 px) */
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            overflow: hidden;
        }

        .cv-modern-grid {
            display: grid;
            grid-template-columns: 68mm minmax(0, 1fr);
        }

        .cv-modern-sidebar {
            padding: 13mm 7.5mm;
        }

        .cv-modern-main {
            padding: 13mm 12mm;
        }

        .cv-modern-avatar {
            width: 20mm;
            height: 20mm;
        }

        .cv-entry {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .cv-modern-contact-item a {
            color: inherit;
            text-decoration: none;
        }

        .cv-modern-contact-item a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width: 639px) {
            .cv-modern-grid {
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

            .cv-modern-contact-item a {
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

            .cv-modern-grid {
                grid-template-columns: 68mm minmax(0, 1fr) !important;
            }
        }
    </style>
</head>
<body class="bg-[#eef2f6] text-[#111827] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        {{-- Bar kontrol pratinjau (disembunyikan saat cetak / export PDF) --}}
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T3'"
            :title="$templateMeta['title'] ?? 'Modern — 2 Kolom (Sidebar Berwarna + Konten Kanan)'"
        />

        {{-- Lembar Kertas A4 CV Modern 2 Kolom --}}
        <div class="cv-a4-sheet cv-modern-grid bg-white border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.06)]">
            {{-- Kolom Kiri: Sidebar Gelap --}}
            <aside class="cv-modern-sidebar bg-[#131b2e] text-white">
                {{-- Lingkaran Inisial / Foto --}}
                <div class="cv-modern-avatar mx-auto rounded-full bg-[#3b82f6] text-white flex items-center justify-center font-bold text-[20pt] tracking-tight overflow-hidden">
                    @if (! empty($avatarUrl))
                        <img src="{{ $avatarUrl }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                    @else
                        <span>{{ $initials !== '' ? $initials : 'CV' }}</span>
                    @endif
                </div>

                {{-- Nama & Jabatan --}}
                @if ($fullName !== '')
                    <h1 class="cv-modern-name mt-5 text-[13.5pt] leading-[1.22] font-bold text-white">
                        {{ $fullName }}
                    </h1>
                @endif

                @if ($headline !== '')
                    <p class="cv-modern-headline mt-1.5 text-[9pt] leading-[1.4] text-[#94a3b8]">
                        {{ $headline }}
                    </p>
                @endif

                {{-- Kontak --}}
                @if (! empty($contactItems))
                    <section class="cv-modern-side-section mt-5.5" aria-labelledby="sidebar-contact">
                        <h2 id="sidebar-contact" class="cv-modern-side-title text-[8.5pt] leading-[1.3] font-bold uppercase tracking-[0.08em] text-[#60a5fa] mb-2">
                            Kontak
                        </h2>
                        <ul class="cv-modern-contact-list list-none pl-0 space-y-1.5">
                            @foreach ($contactItems as $item)
                                <li class="cv-modern-contact-item text-[8.25pt] leading-[1.42] text-[#e2e8f0] break-words">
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

                {{-- Keahlian Utama --}}
                @if (! empty($technicalSkills))
                    <section class="cv-modern-side-section mt-5.5" aria-labelledby="sidebar-skills">
                        <h2 id="sidebar-skills" class="cv-modern-side-title text-[8.5pt] leading-[1.3] font-bold uppercase tracking-[0.08em] text-[#60a5fa] mb-2">
                            Keahlian Utama
                        </h2>
                        <ul class="cv-modern-side-bullets list-disc pl-3.5 space-y-1 text-[8.5pt] leading-[1.45] text-[#e2e8f0]">
                            @foreach ($technicalSkills as $skill)
                                <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- Sertifikasi --}}
                @if (! empty($certificationLabels))
                    <section class="cv-modern-side-section mt-5.5" aria-labelledby="sidebar-certifications">
                        <h2 id="sidebar-certifications" class="cv-modern-side-title text-[8.5pt] leading-[1.3] font-bold uppercase tracking-[0.08em] text-[#60a5fa] mb-2">
                            Sertifikasi
                        </h2>
                        <ul class="cv-modern-side-bullets list-disc pl-3.5 space-y-1 text-[8.5pt] leading-[1.45] text-[#e2e8f0]">
                            @foreach ($certificationLabels as $certLabel)
                                <li>{{ $certLabel }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </aside>

            {{-- Kolom Kanan: Konten Utama Putih --}}
            <main class="cv-modern-main bg-white text-[#1f2937]">
                {{-- 1. Tentang Saya --}}
                @if ($summary !== '')
                    <section class="cv-modern-section" aria-labelledby="section-about">
                        <h2 id="section-about" class="cv-modern-main-title text-[9.5pt] leading-[1.3] font-bold uppercase tracking-[0.06em] text-[#2563eb] mb-2">
                            Tentang Saya
                        </h2>
                        <p class="cv-modern-text text-[9.5pt] leading-[1.55] text-[#1f2937]">
                            {{ $summary }}
                        </p>
                    </section>
                @endif

                {{-- 2. Pengalaman Kerja --}}
                @if (! empty($experiences))
                    <section class="cv-modern-section mt-5" aria-labelledby="section-work-experience">
                        <h2 id="section-work-experience" class="cv-modern-main-title text-[9.5pt] leading-[1.3] font-bold uppercase tracking-[0.06em] text-[#2563eb] mb-2">
                            Pengalaman Kerja
                        </h2>

                        <div class="cv-modern-exp-list space-y-3.5">
                            @foreach ($experiences as $experience)
                                <article class="cv-entry">
                                    <h3 class="cv-modern-role text-[9.75pt] leading-[1.4] font-bold text-[#0f172a]">
                                        {{ $experience['role'] }} — {{ $experience['organization'] }} ({{ $experience['period'] }})
                                    </h3>

                                    @if (! empty($experience['highlights']))
                                        <ul class="cv-modern-bullets mt-1.5 list-disc pl-4.5 space-y-1 text-[9.5pt] leading-[1.52] text-[#1f2937]">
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

                {{-- 3. Proyek & Pelatihan Unggulan --}}
                @if (! empty($trainingsSpeaking))
                    <section class="cv-modern-section mt-5" aria-labelledby="section-featured-projects">
                        <h2 id="section-featured-projects" class="cv-modern-main-title text-[9.5pt] leading-[1.3] font-bold uppercase tracking-[0.06em] text-[#2563eb] mb-2">
                            Proyek &amp; Pelatihan Unggulan
                        </h2>

                        <ul class="cv-modern-bullets list-disc pl-4.5 space-y-1.5 text-[9.5pt] leading-[1.52] text-[#1f2937]">
                            @foreach ($trainingsSpeaking as $item)
                                <li class="cv-entry">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- 4. Pendidikan --}}
                @if (! empty($educations))
                    <section class="cv-modern-section mt-5" aria-labelledby="section-modern-education">
                        <h2 id="section-modern-education" class="cv-modern-main-title text-[9.5pt] leading-[1.3] font-bold uppercase tracking-[0.06em] text-[#2563eb] mb-2">
                            Pendidikan
                        </h2>

                        <div class="cv-modern-edu-list space-y-2.5">
                            @foreach ($educations as $education)
                                <div class="cv-entry">
                                    <p class="cv-modern-role text-[9.75pt] leading-[1.4] font-bold text-[#0f172a]">
                                        {{ $education['degree'] }} — {{ $education['institution'] }} ({{ $education['period'] }})
                                    </p>
                                    @if (! empty($education['note']))
                                        <p class="cv-modern-edu-note mt-0.5 text-[9pt] leading-[1.45] text-[#64748b]">
                                            {{ $education['note'] }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </main>
        </div>
    </div>
</body>
</html>
