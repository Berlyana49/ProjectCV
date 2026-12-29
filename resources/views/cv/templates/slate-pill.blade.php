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
    $trainingsSpeaking = $cv['trainings_speaking'] ?? [];
    $personalDetails = $cv['personal_details'] ?? [];
    $socialMedia = $cv['social_media'] ?? [];

    $initials = trim((string) ($cv['initials'] ?? ''));
    if ($initials === '' && $fullName !== '') {
        $words = preg_split('/\s+/', preg_replace('/[^A-Za-z\s]/', '', $fullName)) ?: [];
        $words = array_values(array_filter($words));
        $initials = Str::upper(
            collect($words)->take(2)->map(static fn (string $word): string => Str::substr($word, 0, 1))->implode('')
        );
    }

    if (empty($personalDetails)) {
        if (! empty($contact['location'])) {
            $personalDetails[] = ['label' => 'Domisili', 'value' => $contact['location']];
        }
        if ($headline !== '') {
            $personalDetails[] = ['label' => 'Profesi', 'value' => $headline];
        }
    }

    $contactItems = [];
    if (! empty($contact['phone'])) {
        $contactItems[] = ['type' => 'phone', 'label' => $contact['phone'], 'href' => 'tel:' . preg_replace('/[^+\d]/', '', $contact['phone'])];
    }
    if (! empty($contact['email'])) {
        $contactItems[] = ['type' => 'email', 'label' => $contact['email'], 'href' => 'mailto:' . $contact['email']];
    }
    if (! empty($contact['location'])) {
        $contactItems[] = ['type' => 'location', 'label' => $contact['location'], 'href' => null];
    }

    if (empty($socialMedia) && ! empty($contact['portfolio_url'])) {
        $socialMedia[] = $contact['portfolio_label'] ?? preg_replace('#^https?://#', '', $contact['portfolio_url']);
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
    <title>{{ $fullName !== '' ? $fullName . ' — CV Slate Pill' : 'Preview CV — Slate Pill' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <x-cv.preview-styles />

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, Helvetica, sans-serif;
            color: #2f3a47;
            -webkit-font-smoothing: antialiased;
        }
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            background: #dfe3e8;
            padding: 6mm;
            overflow: hidden;
        }
        .sp-card {
            background: #ffffff;
            border-radius: 28px;
            min-height: 285mm;
            padding: 2mm;
            overflow: hidden;
        }
        .sp-table {
            display: table;
            width: 100%;
            min-height: 281mm;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .sp-side-cell {
            display: table-cell;
            width: 34%;
            vertical-align: top;
        }
        .sp-capsule {
            background-color: #3b4754;
            color: #f1f5f9;
            border-radius: 34mm;
            min-height: 281mm;
            padding: 7mm 0 14mm;
            overflow: hidden;
        }
        .sp-avatar-ring {
            width: 42mm;
            height: 42mm;
            border-radius: 9999px;
            border: 1.5px solid #cbd5e1;
            padding: 1.8mm;
            margin: 0 auto 6mm;
        }
        .sp-avatar-inner {
            width: 100%;
            height: 100%;
            border-radius: 9999px;
            border: 3px solid #ffffff;
            background: #e2e8f0;
            overflow: hidden;
            text-align: center;
            line-height: 33mm;
            color: #3b4754;
            font-size: 24pt;
            font-weight: 800;
        }
        .sp-avatar-inner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .sp-ribbon {
            background: #ffffff;
            color: #2f3a47;
            font-size: 9pt;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            text-align: center;
            padding: 1.8mm 3mm;
            margin: 5mm 0 3.5mm;
        }
        .sp-side-body {
            padding: 0 5.5mm;
        }
        .sp-detail-item {
            margin-bottom: 2.6mm;
            font-size: 8pt;
            line-height: 1.38;
        }
        .sp-detail-label {
            display: block;
            font-weight: 700;
            color: #ffffff;
        }
        .sp-detail-value {
            display: block;
            color: #dce3eb;
            overflow-wrap: anywhere;
        }
        .sp-contact-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sp-contact-table td {
            padding: 1.5mm 0;
            vertical-align: middle;
            font-size: 7.9pt;
            line-height: 1.38;
            color: #e8edf2;
            overflow-wrap: anywhere;
        }
        .sp-contact-icon {
            width: 6.2mm;
            padding-right: 1.5mm;
        }
        .sp-contact-table a { color: inherit; text-decoration: none; }
        .sp-side-list {
            margin: 0;
            padding-left: 4mm;
            font-size: 8pt;
            line-height: 1.48;
            color: #e8edf2;
        }
        .sp-side-list li + li { margin-top: 1mm; }
        .sp-main {
            display: table-cell;
            width: 66%;
            vertical-align: top;
            padding: 12mm 9mm 10mm 9mm;
        }
        .sp-header {
            margin-bottom: 7mm;
        }
        .sp-name {
            margin: 0;
            font-size: 25pt;
            line-height: 1.08;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.01em;
            color: #2f3a47;
        }
        .sp-headline {
            margin: 1.5mm 0 0;
            font-size: 12.5pt;
            font-style: italic;
            font-weight: 400;
            color: #4a5568;
        }
        .sp-sec {
            margin-top: 6mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .sp-sec:first-of-type { margin-top: 0; }
        .sp-pill {
            display: block;
            width: 82%;
            background: #3b4754;
            color: #ffffff;
            border-radius: 9999px;
            padding: 1.8mm 4.5mm;
            margin: 0 0 3.2mm;
            font-size: 9.5pt;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .sp-pill-dot {
            display: inline-block;
            width: 2.3mm;
            height: 2.3mm;
            border-radius: 9999px;
            background: #ffffff;
            margin-right: 3mm;
            vertical-align: middle;
        }
        .sp-text {
            margin: 0;
            font-size: 8.9pt;
            line-height: 1.58;
            color: #364152;
        }
        .sp-edu-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sp-edu-table td {
            padding: 1.2mm 0;
            vertical-align: baseline;
            font-size: 8.9pt;
            line-height: 1.42;
            color: #2f3a47;
        }
        .sp-edu-period {
            text-align: right;
            white-space: nowrap;
            width: 26mm;
            padding-left: 3mm;
            color: #475569;
            font-weight: 500;
        }
        .sp-exp-item {
            margin-bottom: 4mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .sp-exp-item:last-child { margin-bottom: 0; }
        .sp-exp-title {
            margin: 0;
            font-size: 9.2pt;
            font-weight: 700;
            color: #1e293b;
        }
        .sp-exp-meta {
            margin: 0.4mm 0 1mm;
            font-size: 8.2pt;
            color: #64748b;
        }
        .sp-bullets {
            margin: 0.8mm 0 0;
            padding-left: 4.5mm;
            font-size: 8.8pt;
            line-height: 1.52;
            color: #364152;
        }
        .sp-bullets li + li { margin-top: 0.8mm; }

        @page { size: A4 portrait; margin: 0; }
        @media print {
            html, body {
                background: #dfe3e8 !important;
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
                background: #dfe3e8 !important;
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
        }
    </style>
</head>
<body class="bg-[#eef2f6] text-[#2f3a47] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T8'"
            :title="$templateMeta['title'] ?? 'Slate Pill — 2 Kolom Sidebar Kapsul & Pill Gelap'"
        />

        <div class="cv-a4-sheet border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.08)]">
            <div class="sp-card">
                <div class="sp-table">
                    {{-- Kolom Kiri Kapsul Slate Gelap --}}
                    <aside class="sp-side-cell">
                        <div class="sp-capsule">
                            <div class="sp-avatar-ring">
                                <div class="sp-avatar-inner">
                                    @if (! empty($avatarUrl))
                                        <img src="{{ $avatarUrl }}" alt="{{ $fullName !== '' ? $fullName : 'Foto Profil' }}">
                                    @else
                                        <span>{{ $initials !== '' ? $initials : 'CV' }}</span>
                                    @endif
                                </div>
                            </div>

                            @if (! empty($personalDetails))
                                <h2 class="sp-ribbon">Data Diri</h2>
                                <div class="sp-side-body">
                                    @foreach ($personalDetails as $detail)
                                        <div class="sp-detail-item">
                                            <span class="sp-detail-label">{{ $detail['label'] ?? '' }}</span>
                                            <span class="sp-detail-value">{{ $detail['value'] ?? '' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (! empty($contactItems))
                                <h2 class="sp-ribbon">Kontak</h2>
                                <div class="sp-side-body">
                                    <table class="sp-contact-table">
                                        @foreach ($contactItems as $item)
                                            <tr>
                                                <td class="sp-contact-icon">
                                                    @if ($item['type'] === 'phone')
                                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24c1.12.37 2.33.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02L6.6 10.8Z"/></svg>
                                                    @elseif ($item['type'] === 'email')
                                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/></svg>
                                                    @else
                                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($item['href'])
                                                        <a href="{{ $item['href'] }}">{{ $item['label'] }}</a>
                                                    @else
                                                        {{ $item['label'] }}
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            @endif

                            @if (! empty($socialMedia))
                                <h2 class="sp-ribbon">Sosial Media</h2>
                                <div class="sp-side-body">
                                    <ul class="sp-side-list" style="list-style: none; padding-left: 0;">
                                        @foreach ($socialMedia as $handle)
                                            <li>{{ $handle }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if (! empty($certificationLabels))
                                <h2 class="sp-ribbon">Sertifikasi</h2>
                                <div class="sp-side-body">
                                    <ul class="sp-side-list">
                                        @foreach ($certificationLabels as $certLabel)
                                            <li>{{ $certLabel }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </aside>

                    {{-- Kolom Kanan Putih dengan Pill Headers --}}
                    <main class="sp-main">
                        <header class="sp-header">
                            @if ($fullName !== '')
                                <h1 class="sp-name">{{ $fullName }}</h1>
                            @endif
                            @if ($headline !== '')
                                <p class="sp-headline">{{ $headline }}</p>
                            @endif
                        </header>

                        @if ($summary !== '')
                            <section class="sp-sec" aria-label="Tentang Saya">
                                <h2 class="sp-pill"><span class="sp-pill-dot"></span>Tentang Saya</h2>
                                <p class="sp-text">{{ $summary }}</p>
                            </section>
                        @endif

                        @if (! empty($educations))
                            <section class="sp-sec" aria-label="Pendidikan">
                                <h2 class="sp-pill"><span class="sp-pill-dot"></span>Pendidikan</h2>
                                <table class="sp-edu-table">
                                    @foreach ($educations as $edu)
                                        <tr>
                                            <td>
                                                <strong>{{ $edu['degree'] }}</strong>@if (! empty($edu['institution'])) — {{ $edu['institution'] }}@endif
                                                @if (! empty($edu['note']))<br><span style="color: #64748b; font-size: 8.1pt;">{{ $edu['note'] }}</span>@endif
                                            </td>
                                            @if (! empty($edu['period']))
                                                <td class="sp-edu-period">{{ $edu['period'] }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </table>
                            </section>
                        @endif

                        @if (! empty($experiences))
                            <section class="sp-sec" aria-label="Pengalaman Kerja">
                                <h2 class="sp-pill"><span class="sp-pill-dot"></span>Pengalaman Kerja</h2>
                                @foreach ($experiences as $exp)
                                    <article class="sp-exp-item">
                                        <p class="sp-exp-title">{{ $exp['organization'] ?: $exp['role'] }}</p>
                                        <p class="sp-exp-meta">
                                            {{ $exp['role'] }}@if (! empty($exp['period'])) · {{ $exp['period'] }}@endif @if (! empty($exp['location'])) · {{ $exp['location'] }}@endif
                                        </p>
                                        @if (! empty($exp['highlights']))
                                            <ul class="sp-bullets">
                                                @foreach ($exp['highlights'] as $highlight)
                                                    <li>{{ $highlight }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </article>
                                @endforeach
                            </section>
                        @endif

                        @if (! empty($technicalSkills))
                            <section class="sp-sec" aria-label="Kemampuan">
                                <h2 class="sp-pill"><span class="sp-pill-dot"></span>Kemampuan</h2>
                                <ul class="sp-bullets">
                                    @foreach ($technicalSkills as $skill)
                                        <li>{{ $skill }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if (! empty($trainingsSpeaking))
                            <section class="sp-sec" aria-label="Pelatihan">
                                <h2 class="sp-pill"><span class="sp-pill-dot"></span>Pelatihan &amp; Proyek</h2>
                                <ul class="sp-bullets">
                                    @foreach ($trainingsSpeaking as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                    </main>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
