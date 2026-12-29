@php
    use Illuminate\Support\Str;

    $fullName = trim((string) ($cv['full_name'] ?? ''));
    $headline = trim((string) ($cv['headline'] ?? ''));
    $avatarUrl = $cv['avatar_url'] ?? null;
    $contact = $cv['contact'] ?? [];
    $summary = trim((string) ($cv['summary'] ?? ''));
    $experiences = $cv['experiences'] ?? [];
    $educations = $cv['educations'] ?? [];
    $certifications = $cv['certifications'] ?? [];
    $technicalSkills = $cv['technical_skills'] ?? [];
    $languages = $cv['languages'] ?? [];
    $references = $cv['references'] ?? [];
    $trainingsSpeaking = $cv['trainings_speaking'] ?? [];

    $initials = trim((string) ($cv['initials'] ?? ''));
    if ($initials === '' && $fullName !== '') {
        $words = preg_split('/\s+/', preg_replace('/[^A-Za-z\s]/', '', $fullName)) ?: [];
        $words = array_values(array_filter($words));
        $initials = Str::upper(
            collect($words)->take(2)->map(static fn (string $word): string => Str::substr($word, 0, 1))->implode('')
        );
    }

    $nameParts = preg_split('/\s+/', $fullName) ?: [];
    $firstName = $nameParts[0] ?? '';
    $restName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';

    $contactItems = [];
    if (! empty($contact['phone'])) {
        $contactItems[] = [
            'type' => 'phone',
            'label' => $contact['phone'],
            'href' => 'tel:' . preg_replace('/[^+\d]/', '', $contact['phone']),
            'external' => false,
        ];
    }
    if (! empty($contact['email'])) {
        $contactItems[] = [
            'type' => 'email',
            'label' => $contact['email'],
            'href' => 'mailto:' . $contact['email'],
            'external' => false,
        ];
    }
    if (! empty($contact['location'])) {
        $contactItems[] = [
            'type' => 'location',
            'label' => $contact['location'],
            'href' => null,
            'external' => false,
        ];
    }
    if (! empty($contact['portfolio_url'])) {
        $portfolioUrl = $contact['portfolio_url'];
        $contactItems[] = [
            'type' => 'web',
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

    $hasLanguages = ! empty($languages);
    $sideExtraTitle = $hasLanguages ? 'Language' : 'Sertifikasi';
    $sideExtraItems = $hasLanguages ? $languages : $certificationLabels;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullName !== '' ? $fullName . ' — CV Crimson Editorial' : 'Preview CV — Crimson Editorial' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <x-cv.preview-styles />

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, Helvetica, sans-serif;
            color: #2c2626;
            -webkit-font-smoothing: antialiased;
        }
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            background: #faf6f2;
            overflow: hidden;
            position: relative;
        }
        .ce-table {
            display: table;
            width: 100%;
            min-height: 297mm;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .ce-sidebar {
            display: table-cell;
            width: 39%;
            vertical-align: top;
            background-color: #8a2432;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .ce-diagonal {
            position: absolute;
            top: 0;
            right: -1px;
            width: calc(100% + 1px);
            height: 64mm;
            z-index: 0;
            pointer-events: none;
        }
        .ce-sidebar-inner {
            position: relative;
            z-index: 1;
            padding: 13mm 8mm 14mm 9mm;
        }
        .ce-avatar-wrap {
            width: 36mm;
            height: 36mm;
            border-radius: 9999px;
            border: 4px solid #faf6f2;
            background: #d8c8c0;
            margin: 0 auto;
            overflow: hidden;
            text-align: center;
            line-height: 34mm;
            color: #8a2432;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-size: 26pt;
            font-weight: 700;
        }
        .ce-avatar-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .ce-name {
            margin: 9mm 0 2mm;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-size: 22pt;
            line-height: 1.08;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #ffffff;
        }
        .ce-name-first { display: block; font-weight: 400; }
        .ce-name-rest { display: block; font-weight: 700; }
        .ce-headline {
            margin: 0;
            font-size: 10pt;
            line-height: 1.35;
            font-weight: 400;
            color: #f8e8ea;
        }
        .ce-side-sec {
            margin-top: 8.5mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .ce-side-title {
            margin: 0 0 2.5mm;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-size: 10.5pt;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #ffffff;
        }
        .ce-side-bar {
            width: 11mm;
            height: 1.5px;
            background: #f3d5d9;
            margin-bottom: 3.5mm;
        }
        .ce-contact-table {
            width: 100%;
            border-collapse: collapse;
        }
        .ce-contact-table td {
            padding: 1.3mm 0;
            vertical-align: top;
            font-size: 8.5pt;
            line-height: 1.4;
            color: #fdf2f3;
            overflow-wrap: anywhere;
        }
        .ce-contact-icon {
            width: 6mm;
            padding-right: 1.5mm;
        }
        .ce-contact-table a { color: inherit; text-decoration: none; }
        .ce-side-list {
            margin: 0;
            padding-left: 4.5mm;
            list-style-type: disc;
            font-size: 8.8pt;
            line-height: 1.55;
            color: #fdf2f3;
        }
        .ce-side-list li + li { margin-top: 1.2mm; }
        .ce-main {
            display: table-cell;
            width: 61%;
            vertical-align: top;
            background-color: #faf6f2;
            padding: 15mm 11mm 14mm 10mm;
        }
        .ce-main-sec {
            margin-top: 7.5mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .ce-main-sec:first-child { margin-top: 0; }
        .ce-main-title {
            margin: 0 0 3.2mm;
            padding-bottom: 1.6mm;
            border-bottom: 1px solid #d6b4b8;
            font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
            font-size: 11.5pt;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #8a2432;
        }
        .ce-summary {
            margin: 0;
            font-size: 9.2pt;
            line-height: 1.62;
            color: #362f2f;
        }
        .ce-entry {
            margin-bottom: 4.5mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .ce-entry:last-child { margin-bottom: 0; }
        .ce-row-head {
            width: 100%;
            border-collapse: collapse;
        }
        .ce-row-head td {
            padding: 0;
            vertical-align: baseline;
        }
        .ce-entry-title {
            font-size: 9.5pt;
            font-weight: 700;
            color: #211c1c;
            line-height: 1.35;
        }
        .ce-entry-period {
            text-align: right;
            white-space: nowrap;
            font-size: 8.5pt;
            font-weight: 500;
            color: #4f4646;
            padding-left: 3mm;
            width: 26mm;
        }
        .ce-entry-sub {
            margin: 0.6mm 0 1.4mm;
            font-size: 8.9pt;
            color: #4e4242;
            line-height: 1.38;
        }
        .ce-entry-bullets {
            margin: 1mm 0 0;
            padding-left: 4.2mm;
            font-size: 8.8pt;
            line-height: 1.52;
            color: #3a3232;
        }
        .ce-entry-bullets li + li { margin-top: 0.8mm; }
        .ce-ref-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .ce-ref-table td {
            width: 50%;
            vertical-align: top;
            padding-right: 4mm;
            font-size: 8.4pt;
            line-height: 1.45;
            color: #362f2f;
        }
        .ce-ref-table td:last-child { padding-right: 0; padding-left: 3mm; }
        .ce-ref-name {
            margin: 0;
            font-size: 9.5pt;
            font-weight: 700;
            color: #211c1c;
        }
        .ce-ref-org { margin: 0.4mm 0 1.5mm; font-size: 8.4pt; color: #544747; }
        .ce-ref-meta { margin: 0.3mm 0; font-size: 7.8pt; color: #3d3535; }
        .ce-ref-meta strong { color: #211c1c; }

        @page { size: A4 portrait; margin: 0; }
        @media print {
            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important; }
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
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                margin: 0 !important;
            }
            .ce-table { min-height: 296mm !important; }
        }
    </style>
</head>
<body class="bg-[#eef2f6] text-[#2c2626] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T7'"
            :title="$templateMeta['title'] ?? 'Crimson Editorial — 2 Kolom Burgundy Diagonal & Serif'"
        />

        <div class="cv-a4-sheet border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.08)]">
            <div class="ce-table">
                {{-- Sidebar Kiri Burgundy Diagonal --}}
                <aside class="ce-sidebar">
                    <svg class="ce-diagonal" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                        <polygon points="0,0 100,0 100,100" fill="#faf6f2" />
                    </svg>

                    <div class="ce-sidebar-inner">
                        <div class="ce-avatar-wrap">
                            @if (! empty($avatarUrl))
                                <img src="{{ $avatarUrl }}" alt="{{ $fullName !== '' ? $fullName : 'Foto Profil' }}">
                            @else
                                <span>{{ $initials !== '' ? $initials : 'CV' }}</span>
                            @endif
                        </div>

                        @if ($fullName !== '')
                            <h1 class="ce-name">
                                <span class="ce-name-first">{{ $firstName }}</span>
                                @if ($restName !== '')
                                    <span class="ce-name-rest">{{ $restName }}</span>
                                @endif
                            </h1>
                        @endif

                        @if ($headline !== '')
                            <p class="ce-headline">{{ $headline }}</p>
                        @endif

                        @if (! empty($contactItems))
                            <section class="ce-side-sec" aria-label="Contact">
                                <h2 class="ce-side-title">Contact</h2>
                                <div class="ce-side-bar"></div>
                                <table class="ce-contact-table">
                                    @foreach ($contactItems as $item)
                                        <tr>
                                            <td class="ce-contact-icon">
                                                @if ($item['type'] === 'phone')
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24c1.12.37 2.33.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02L6.6 10.8Z"/></svg>
                                                @elseif ($item['type'] === 'email')
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/></svg>
                                                @elseif ($item['type'] === 'location')
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                                                @else
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm6.9 9h-3.1a15.3 15.3 0 0 0-1.1-5.1A8 8 0 0 1 18.9 11ZM12 4.1A13.5 13.5 0 0 1 13.8 11h-3.6A13.5 13.5 0 0 1 12 4.1ZM9.3 5.9A15.3 15.3 0 0 0 8.2 11H5.1a8 8 0 0 1 4.2-5.1ZM5.1 13h3.1a15.3 15.3 0 0 0 1.1 5.1A8 8 0 0 1 5.1 13Zm6.9 6.9A13.5 13.5 0 0 1 10.2 13h3.6A13.5 13.5 0 0 1 12 19.9Zm2.7-1.8a15.3 15.3 0 0 0 1.1-5.1h3.1a8 8 0 0 1-4.2 5.1Z"/></svg>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item['href'])
                                                    <a href="{{ $item['href'] }}" @if ($item['external']) target="_blank" rel="noopener noreferrer" @endif>{{ $item['label'] }}</a>
                                                @else
                                                    {{ $item['label'] }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </table>
                            </section>
                        @endif

                        @if (! empty($technicalSkills))
                            <section class="ce-side-sec" aria-label="Skills">
                                <h2 class="ce-side-title">Skills</h2>
                                <div class="ce-side-bar"></div>
                                <ul class="ce-side-list">
                                    @foreach ($technicalSkills as $skill)
                                        <li>{{ $skill }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if (! empty($sideExtraItems))
                            <section class="ce-side-sec" aria-label="{{ $sideExtraTitle }}">
                                <h2 class="ce-side-title">{{ $sideExtraTitle }}</h2>
                                <div class="ce-side-bar"></div>
                                <ul class="ce-side-list">
                                    @foreach ($sideExtraItems as $entry)
                                        <li>{{ $entry }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                    </div>
                </aside>

                {{-- Konten Utama Kanan Krem Hangat --}}
                <main class="ce-main">
                    @if ($summary !== '')
                        <section class="ce-main-sec" aria-label="About Me">
                            <h2 class="ce-main-title">About Me</h2>
                            <p class="ce-summary">{{ $summary }}</p>
                        </section>
                    @endif

                    @if (! empty($experiences))
                        <section class="ce-main-sec" aria-label="Work Experience">
                            <h2 class="ce-main-title">Work Experience</h2>
                            @foreach ($experiences as $exp)
                                <article class="ce-entry">
                                    <table class="ce-row-head">
                                        <tr>
                                            <td class="ce-entry-title">{{ $exp['role'] }}</td>
                                            @if (! empty($exp['period']))
                                                <td class="ce-entry-period">{{ $exp['period'] }}</td>
                                            @endif
                                        </tr>
                                    </table>
                                    @if (! empty($exp['organization']))
                                        <p class="ce-entry-sub">{{ $exp['organization'] }}@if (! empty($exp['location'])) · {{ $exp['location'] }}@endif</p>
                                    @endif
                                    @if (! empty($exp['highlights']))
                                        <ul class="ce-entry-bullets">
                                            @foreach ($exp['highlights'] as $highlight)
                                                <li>{{ $highlight }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </article>
                            @endforeach
                        </section>
                    @endif

                    @if (! empty($educations))
                        <section class="ce-main-sec" aria-label="Education">
                            <h2 class="ce-main-title">Education</h2>
                            @foreach ($educations as $edu)
                                <article class="ce-entry">
                                    <table class="ce-row-head">
                                        <tr>
                                            <td class="ce-entry-title">{{ $edu['institution'] }}</td>
                                            @if (! empty($edu['period']))
                                                <td class="ce-entry-period">{{ $edu['period'] }}</td>
                                            @endif
                                        </tr>
                                    </table>
                                    <p class="ce-entry-sub">{{ $edu['degree'] }}@if (! empty($edu['note'])) · {{ $edu['note'] }}@endif</p>
                                </article>
                            @endforeach
                        </section>
                    @endif

                    @if (! empty($references))
                        <section class="ce-main-sec" aria-label="References">
                            <h2 class="ce-main-title">References</h2>
                            <table class="ce-ref-table">
                                <tr>
                                    @foreach (array_slice($references, 0, 2) as $ref)
                                        <td>
                                            <p class="ce-ref-name">{{ $ref['name'] ?? '' }}</p>
                                            @if (! empty($ref['role']))
                                                <p class="ce-ref-org">{{ $ref['role'] }}</p>
                                            @endif
                                            @if (! empty($ref['phone']))
                                                <p class="ce-ref-meta"><strong>Phone:</strong> {{ $ref['phone'] }}</p>
                                            @endif
                                            @if (! empty($ref['email']))
                                                <p class="ce-ref-meta"><strong>Email:</strong> {{ $ref['email'] }}</p>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            </table>
                        </section>
                    @elseif (! empty($trainingsSpeaking))
                        <section class="ce-main-sec" aria-label="Trainings and Speaking">
                            <h2 class="ce-main-title">Pelatihan &amp; Speaking</h2>
                            <ul class="ce-entry-bullets">
                                @foreach ($trainingsSpeaking as $item)
                                    <li class="ce-entry">{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @elseif ($hasLanguages && ! empty($certificationLabels))
                        <section class="ce-main-sec" aria-label="Certifications">
                            <h2 class="ce-main-title">Certifications</h2>
                            <ul class="ce-entry-bullets">
                                @foreach ($certificationLabels as $certLabel)
                                    <li class="ce-entry">{{ $certLabel }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                </main>
            </div>
        </div>
    </div>
</body>
</html>
