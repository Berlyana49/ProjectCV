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

    $initials = trim((string) ($cv['initials'] ?? ''));
    if ($initials === '' && $fullName !== '') {
        $words = preg_split('/\s+/', preg_replace('/[^A-Za-z\s]/', '', $fullName)) ?: [];
        $words = array_values(array_filter($words));
        $initials = Str::upper(
            collect($words)->take(2)->map(static fn (string $word): string => Str::substr($word, 0, 1))->implode('')
        );
    }

    $nameParts = preg_split('/\s+/', $fullName) ?: [];
    $firstLineName = count($nameParts) > 1 ? $nameParts[0] : $fullName;
    $secondLineName = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullName !== '' ? $fullName . ' — CV Espresso Grid' : 'Preview CV — Espresso Grid' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <x-cv.preview-styles />

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, Helvetica, sans-serif;
            color: #1f1d1b;
            -webkit-font-smoothing: antialiased;
        }
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .eg-top-bar {
            position: absolute;
            top: 0;
            right: 0;
            width: 112mm;
            height: 11mm;
            z-index: 0;
            pointer-events: none;
        }
        .eg-header {
            position: relative;
            z-index: 1;
            padding: 15mm 15mm 8mm;
        }
        .eg-head-table {
            width: 100%;
            border-collapse: collapse;
        }
        .eg-avatar-cell {
            width: 44mm;
            vertical-align: middle;
        }
        .eg-avatar {
            width: 39mm;
            height: 41mm;
            background: #e8e5e1;
            overflow: hidden;
            text-align: center;
            line-height: 41mm;
            font-family: 'Montserrat', 'Plus Jakarta Sans', Arial, sans-serif;
            font-size: 26pt;
            font-weight: 900;
            color: #46372f;
        }
        .eg-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .eg-name-cell {
            vertical-align: middle;
            padding-left: 7mm;
        }
        .eg-name {
            margin: 0;
            font-family: 'Montserrat', 'Plus Jakarta Sans', Arial, sans-serif;
            font-size: 27pt;
            line-height: 1.05;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            color: #111111;
        }
        .eg-name span { display: block; }
        .eg-role-badge {
            display: inline-block;
            margin-top: 3.5mm;
            padding: 1.8mm 4.5mm;
            background: #46372f;
            color: #ffffff;
            font-family: 'Montserrat', 'Plus Jakarta Sans', Arial, sans-serif;
            font-size: 9pt;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .eg-divider {
            height: 1px;
            background: #c8c3be;
            margin: 0 15mm;
        }
        .eg-section-pad {
            padding: 6.5mm 15mm;
        }
        .eg-h {
            margin: 0 0 3.2mm;
            font-family: 'Montserrat', 'Plus Jakarta Sans', Arial, sans-serif;
            font-size: 11.5pt;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #46372f;
        }
        .eg-summary {
            margin: 0;
            font-size: 9pt;
            line-height: 1.6;
            color: #2b2724;
        }
        .eg-contact-bar {
            width: 100%;
            border-collapse: collapse;
        }
        .eg-contact-bar td {
            width: 50%;
            vertical-align: middle;
            font-size: 8.6pt;
            line-height: 1.4;
            color: #2b2724;
            padding-right: 4mm;
            overflow-wrap: anywhere;
        }
        .eg-contact-bar td:last-child { padding-right: 0; padding-left: 4mm; }
        .eg-contact-icon {
            display: inline-block;
            width: 5.5mm;
            height: 5.5mm;
            border-radius: 9999px;
            background: #46372f;
            color: #ffffff;
            text-align: center;
            line-height: 5.5mm;
            vertical-align: middle;
            margin-right: 2mm;
        }
        .eg-contact-icon svg {
            display: inline-block;
            vertical-align: middle;
            margin-top: -1px;
        }
        .eg-contact-bar a { color: inherit; text-decoration: none; }
        .eg-stone-band {
            background: #efede9;
            padding: 9mm 15mm;
        }
        .eg-white-band {
            background: #ffffff;
            padding: 9mm 15mm 14mm;
        }
        .eg-two-col {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .eg-two-col > tbody > tr > td {
            width: 50%;
            vertical-align: top;
        }
        .eg-col-left {
            padding-right: 7mm;
            border-right: 1px solid #8a817a;
        }
        .eg-col-right {
            padding-left: 7mm;
        }
        .eg-edu-item {
            margin-bottom: 4.5mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .eg-edu-item:last-child { margin-bottom: 0; }
        .eg-edu-school {
            margin: 0;
            font-size: 9.5pt;
            font-weight: 700;
            color: #46372f;
        }
        .eg-edu-deg {
            margin: 0.6mm 0;
            font-size: 8.6pt;
            color: #2b2724;
        }
        .eg-edu-year {
            margin: 0.4mm 0 0;
            font-size: 8pt;
            font-weight: 700;
            color: #2b2724;
        }
        .eg-skill-list {
            margin: 0;
            padding-left: 0;
            list-style: none;
            font-size: 8.9pt;
            line-height: 1.85;
            color: #2b2724;
        }
        .eg-skill-dot {
            display: inline-block;
            width: 2.3mm;
            height: 2.3mm;
            border-radius: 9999px;
            background: #46372f;
            margin-right: 2.8mm;
            vertical-align: middle;
        }
        .eg-timeline-item {
            position: relative;
            padding-left: 5.5mm;
            padding-bottom: 4.5mm;
            border-left: 1.2px solid #8a817a;
            margin-left: 1.4mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .eg-timeline-item:last-child { padding-bottom: 0; }
        .eg-timeline-dot {
            position: absolute;
            top: 0.9mm;
            left: -1.65mm;
            width: 3mm;
            height: 3mm;
            border-radius: 9999px;
            background: #46372f;
        }
        .eg-exp-role {
            margin: 0;
            font-size: 9.5pt;
            font-weight: 700;
            color: #46372f;
            line-height: 1.3;
        }
        .eg-exp-org {
            margin: 0.6mm 0;
            font-size: 8.7pt;
            color: #2b2724;
        }
        .eg-exp-period {
            margin: 0.4mm 0 1mm;
            font-size: 7.9pt;
            font-weight: 700;
            color: #2b2724;
        }
        .eg-exp-highlights {
            margin: 0.8mm 0 0;
            padding-left: 4mm;
            font-size: 8.1pt;
            line-height: 1.45;
            color: #443d39;
        }
        .eg-cert-item {
            margin-bottom: 4mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .eg-cert-item:last-child { margin-bottom: 0; }
        .eg-cert-head {
            width: 100%;
            border-collapse: collapse;
        }
        .eg-cert-head td { padding: 0; vertical-align: top; }
        .eg-cert-name {
            font-size: 9pt;
            font-weight: 700;
            color: #1f1d1b;
            line-height: 1.35;
        }
        .eg-cert-year {
            text-align: right;
            white-space: nowrap;
            width: 22mm;
            font-size: 7.8pt;
            font-weight: 700;
            color: #46372f;
            padding-left: 2mm;
        }
        .eg-cert-desc {
            margin: 1mm 0 0;
            font-size: 8.2pt;
            line-height: 1.48;
            color: #3a3531;
        }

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
        }
    </style>
</head>
<body class="bg-[#eef2f6] text-[#1f1d1b] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T10'"
            :title="$templateMeta['title'] ?? 'Espresso Grid — 2 Kolom Editorial Hangat & Timeline'"
        />

        <div class="cv-a4-sheet border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.08)]">
            {{-- Aksen Trapesium Espresso Kanan Atas --}}
            <svg class="eg-top-bar" viewBox="0 0 380 40" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="0,0 380,0 380,40 14,40" fill="#46372f" />
            </svg>

            {{-- Header Foto Kotak + Nama Bold + Badge Espresso --}}
            <header class="eg-header">
                <table class="eg-head-table">
                    <tr>
                        <td class="eg-avatar-cell">
                            <div class="eg-avatar">
                                @if (! empty($avatarUrl))
                                    <img src="{{ $avatarUrl }}" alt="{{ $fullName !== '' ? $fullName : 'Foto Profil' }}">
                                @else
                                    <span>{{ $initials !== '' ? $initials : 'CV' }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="eg-name-cell">
                            @if ($fullName !== '')
                                <h1 class="eg-name">
                                    <span>{{ $firstLineName }}</span>
                                    @if ($secondLineName !== '')
                                        <span>{{ $secondLineName }}</span>
                                    @endif
                                </h1>
                            @endif
                            @if ($headline !== '')
                                <p class="eg-role-badge">{{ $headline }}</p>
                            @endif
                        </td>
                    </tr>
                </table>
            </header>

            <div class="eg-divider"></div>

            {{-- Profil Pribadi --}}
            @if ($summary !== '')
                <section class="eg-section-pad" aria-label="Profil Pribadi">
                    <h2 class="eg-h">Profil Pribadi</h2>
                    <p class="eg-summary">{{ $summary }}</p>
                </section>
                <div class="eg-divider"></div>
            @endif

            {{-- Bar Kontak 2 Kolom --}}
            @if (! empty($contact['location']) || ! empty($contact['email']) || ! empty($contact['phone']) || ! empty($contact['portfolio_url']))
                <section style="padding: 4.5mm 15mm;" aria-label="Kontak">
                    <table class="eg-contact-bar">
                        <tr>
                            <td>
                                @if (! empty($contact['location']))
                                    <span class="eg-contact-icon">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>
                                    </span>
                                    <span>{{ $contact['location'] }}</span>
                                @elseif (! empty($contact['phone']))
                                    <span class="eg-contact-icon">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.2 15.2 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24c1.12.37 2.33.57 3.6.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02L6.6 10.8Z"/></svg>
                                    </span>
                                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a>
                                @endif
                            </td>
                            <td>
                                @if (! empty($contact['email']))
                                    <span class="eg-contact-icon">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5-8-5V6l8 5 8-5v2Z"/></svg>
                                    </span>
                                    <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
                                @elseif (! empty($contact['portfolio_url']))
                                    <span class="eg-contact-icon">
                                        <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="9"/></svg>
                                    </span>
                                    <span>{{ preg_replace('#^https?://#', '', $contact['portfolio_url']) }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </section>
            @endif

            {{-- Band Abu Hangat: Pendidikan | Keahlian --}}
            @if (! empty($educations) || ! empty($technicalSkills))
                <section class="eg-stone-band" aria-label="Pendidikan dan Keahlian">
                    <table class="eg-two-col">
                        <tbody>
                            <tr>
                                <td class="eg-col-left">
                                    @if (! empty($educations))
                                        <h2 class="eg-h">Pendidikan</h2>
                                        @foreach ($educations as $edu)
                                            <article class="eg-edu-item">
                                                <p class="eg-edu-school">{{ $edu['institution'] ?: $edu['degree'] }}</p>
                                                <p class="eg-edu-deg">{{ $edu['degree'] }}@if (! empty($edu['note'])) · {{ $edu['note'] }}@endif</p>
                                                @if (! empty($edu['period']))
                                                    <p class="eg-edu-year">{{ $edu['period'] }}</p>
                                                @endif
                                            </article>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="eg-col-right">
                                    @if (! empty($technicalSkills))
                                        <h2 class="eg-h">Keahlian</h2>
                                        <ul class="eg-skill-list">
                                            @foreach ($technicalSkills as $skill)
                                                <li><span class="eg-skill-dot"></span>{{ $skill }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>
            @endif

            {{-- Band Putih Bawah: Pengalaman (Timeline) | Sertifikasi --}}
            @if (! empty($experiences) || ! empty($certifications) || ! empty($trainingsSpeaking))
                <section class="eg-white-band" aria-label="Pengalaman dan Sertifikasi">
                    <table class="eg-two-col">
                        <tbody>
                            <tr>
                                <td class="eg-col-left">
                                    @if (! empty($experiences))
                                        <h2 class="eg-h">Pengalaman</h2>
                                        @foreach ($experiences as $exp)
                                            <article class="eg-timeline-item">
                                                <span class="eg-timeline-dot" aria-hidden="true"></span>
                                                <p class="eg-exp-role">{{ $exp['role'] }}</p>
                                                @if (! empty($exp['organization']))
                                                    <p class="eg-exp-org">{{ $exp['organization'] }}</p>
                                                @endif
                                                @if (! empty($exp['period']))
                                                    <p class="eg-exp-period">{{ $exp['period'] }}</p>
                                                @endif
                                                @if (! empty($exp['highlights']))
                                                    <ul class="eg-exp-highlights">
                                                        @foreach ($exp['highlights'] as $highlight)
                                                            <li>{{ $highlight }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </article>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="eg-col-right">
                                    @if (! empty($certifications) || ! empty($trainingsSpeaking))
                                        <h2 class="eg-h">Sertifikasi</h2>
                                        @foreach ($certifications as $cert)
                                            <article class="eg-cert-item">
                                                <table class="eg-cert-head">
                                                    <tr>
                                                        <td class="eg-cert-name">{{ $cert['name'] ?? '' }}</td>
                                                        @if (! empty($cert['year']))
                                                            <td class="eg-cert-year">Tahun {{ $cert['year'] }}</td>
                                                        @endif
                                                    </tr>
                                                </table>
                                                @if (! empty($cert['note']))
                                                    <p class="eg-cert-desc">{{ $cert['note'] }}</p>
                                                @endif
                                            </article>
                                        @endforeach
                                        @foreach ($trainingsSpeaking as $item)
                                            <p class="eg-cert-desc" style="margin-bottom: 2.5mm;">• {{ $item }}</p>
                                        @endforeach
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>
            @endif
        </div>
    </div>
</body>
</html>
