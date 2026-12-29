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

    $initials = trim((string) ($cv['initials'] ?? ''));
    if ($initials === '' && $fullName !== '') {
        $words = preg_split('/\s+/', preg_replace('/[^A-Za-z\s]/', '', $fullName)) ?: [];
        $words = array_values(array_filter($words));
        $initials = Str::upper(
            collect($words)->take(2)->map(static fn (string $word): string => Str::substr($word, 0, 1))->implode('')
        );
    }

    $bioRows = [];
    if ($fullName !== '') {
        $bioRows[] = ['label' => 'Nama', 'value' => $fullName];
    }
    foreach ($personalDetails as $detail) {
        if (! empty($detail['label']) && ! empty($detail['value'])) {
            $bioRows[] = $detail;
        }
    }
    if (empty($personalDetails)) {
        if (! empty($contact['location'])) {
            $bioRows[] = ['label' => 'Alamat', 'value' => $contact['location']];
        }
        if (! empty($contact['email'])) {
            $bioRows[] = ['label' => 'Email', 'value' => $contact['email']];
        }
        if (! empty($contact['phone'])) {
            $bioRows[] = ['label' => 'Telepon', 'value' => $contact['phone']];
        }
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
    <title>{{ $fullName !== '' ? $fullName . ' — CV Gold Ribbon' : 'Preview CV — Gold Ribbon' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <x-cv.preview-styles />

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, Helvetica, sans-serif;
            color: #2d3748;
            -webkit-font-smoothing: antialiased;
        }
        .cv-a4-sheet {
            width: min(210mm, 100%);
            min-height: 297mm;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .gr-top-ribbon {
            position: absolute;
            top: 0;
            right: 0;
            width: 120mm;
            height: 44mm;
            z-index: 0;
            pointer-events: none;
        }
        .gr-bottom-ribbon {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 36mm;
            z-index: 0;
            pointer-events: none;
        }
        .gr-dots-top {
            position: absolute;
            top: 5mm;
            left: 7mm;
            z-index: 0;
            pointer-events: none;
        }
        .gr-dots-side {
            position: absolute;
            bottom: 42mm;
            right: 7mm;
            z-index: 0;
            pointer-events: none;
        }
        .gr-body {
            position: relative;
            z-index: 1;
            padding: 20mm 18mm 38mm;
        }
        .gr-header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 9mm;
        }
        .gr-avatar-cell {
            width: 36mm;
            vertical-align: middle;
        }
        .gr-avatar {
            width: 31mm;
            height: 31mm;
            border-radius: 14px;
            border: 3px solid #c9ac68;
            background: #e5e7eb;
            overflow: hidden;
            text-align: center;
            line-height: 29mm;
            font-size: 22pt;
            font-weight: 800;
            color: #2f3542;
        }
        .gr-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .gr-head-info {
            vertical-align: middle;
            padding-left: 5mm;
        }
        .gr-name {
            margin: 0;
            font-size: 24pt;
            line-height: 1.12;
            font-weight: 800;
            color: #373e4c;
        }
        .gr-headline {
            margin: 1mm 0 2.5mm;
            font-size: 12.5pt;
            font-weight: 400;
            color: #525b6b;
        }
        .gr-contact-line {
            margin: 0.9mm 0;
            font-size: 8.6pt;
            color: #3f4858;
        }
        .gr-contact-line svg {
            display: inline-block;
            vertical-align: -1.5px;
            margin-right: 1.5mm;
            color: #373e4c;
        }
        .gr-contact-line a { color: inherit; text-decoration: none; }
        .gr-sec {
            margin-top: 6.5mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .gr-pill-heading {
            display: inline-block;
            min-width: 58%;
            margin: 0 0 3.2mm;
            padding: 1.8mm 5mm;
            border-radius: 8px;
            background: #3c4352;
            color: #ffffff;
            font-size: 11.5pt;
            font-weight: 700;
            letter-spacing: 0.01em;
        }
        .gr-bio-table {
            width: 100%;
            border-collapse: collapse;
        }
        .gr-bio-table td {
            padding: 1mm 0;
            font-size: 9.2pt;
            line-height: 1.48;
            color: #2d3748;
            vertical-align: top;
        }
        .gr-bio-label {
            width: 44mm;
            white-space: nowrap;
        }
        .gr-bio-dot {
            display: inline-block;
            width: 1.3mm;
            height: 1.3mm;
            border-radius: 9999px;
            background: #2f3542;
            margin-right: 2.5mm;
            vertical-align: middle;
        }
        .gr-summary {
            margin: 2.5mm 0 0;
            font-size: 9pt;
            line-height: 1.55;
            color: #3e4756;
        }
        .gr-list {
            margin: 0;
            padding-left: 5.5mm;
            font-size: 9.3pt;
            line-height: 1.58;
            color: #2d3748;
        }
        .gr-list li + li { margin-top: 1.2mm; }
        .gr-sub-bullets {
            margin: 0.8mm 0 0;
            padding-left: 4.5mm;
            font-size: 8.7pt;
            color: #4a5568;
            list-style-type: circle;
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
<body class="bg-[#eef2f6] text-[#2d3748] antialiased">
    <div class="cv-preview-shell min-h-screen bg-[#eef2f6] py-8 px-4 sm:px-6 flex flex-col items-center">
        <x-cv.preview-toolbar
            :code="$templateMeta['code'] ?? 'T9'"
            :title="$templateMeta['title'] ?? 'Gold Ribbon — 1 Kolom Geometris Navy & Emas'"
        />

        <div class="cv-a4-sheet border border-[#dde3ea] rounded-[2px] shadow-[0_4px_20px_rgba(15,23,42,0.08)]">
            {{-- Ornamen Geometris Navy & Emas (Atas & Bawah) --}}
            <svg class="gr-top-ribbon" viewBox="0 0 420 150" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="0,0 420,0 420,76" fill="#c9ac68" />
                <polygon points="150,0 420,0 420,126" fill="#2f3542" />
            </svg>

            <svg class="gr-dots-top" width="160" height="30" viewBox="0 0 160 30" aria-hidden="true">
                @for ($r = 0; $r < 2; $r++)
                    @for ($c = 0; $c < 8; $c++)
                        <circle cx="{{ 6 + $c * 20 }}" cy="{{ 6 + $r * 16 }}" r="2.2" fill="#3c4352" />
                    @endfor
                @endfor
            </svg>

            <svg class="gr-dots-side" width="32" height="160" viewBox="0 0 32 160" aria-hidden="true">
                @for ($r = 0; $r < 8; $r++)
                    @for ($c = 0; $c < 2; $c++)
                        <circle cx="{{ 8 + $c * 16 }}" cy="{{ 6 + $r * 20 }}" r="2.2" fill="#3c4352" />
                    @endfor
                @endfor
            </svg>

            <svg class="gr-bottom-ribbon" viewBox="0 0 794 140" preserveAspectRatio="none" aria-hidden="true">
                <polygon points="0,28 310,140 0,140" fill="#2f3542" />
                <polygon points="130,68 410,140 165,140" fill="#c9ac68" />
                <polygon points="270,140 794,4 794,140" fill="#2f3542" />
                <polygon points="365,140 794,34 794,56 445,140" fill="#c9ac68" />
            </svg>

            <main class="gr-body">
                {{-- Header Foto Rounded Gold + Nama & Kontak --}}
                <table class="gr-header-table">
                    <tr>
                        <td class="gr-avatar-cell">
                            <div class="gr-avatar">
                                @if (! empty($avatarUrl))
                                    <img src="{{ $avatarUrl }}" alt="{{ $fullName !== '' ? $fullName : 'Foto Profil' }}">
                                @else
                                    <span>{{ $initials !== '' ? $initials : 'CV' }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="gr-head-info">
                            @if ($fullName !== '')
                                <h1 class="gr-name">{{ $fullName }}</h1>
                            @endif
                            @if ($headline !== '')
                                <p class="gr-headline">{{ $headline }}</p>
                            @endif
                            @if (! empty($contact['phone']))
                                <p class="gr-contact-line">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.5 8.5c.3 2.5 2.5 4.7 5 5"/></svg>
                                    <a href="tel:{{ preg_replace('/[^+\d]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a>
                                </p>
                            @endif
                            @if (! empty($contact['email']))
                                <p class="gr-contact-line">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m7 9 5 4 5-4"/></svg>
                                    <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
                                </p>
                            @endif
                            @if (! empty($contact['portfolio_url']))
                                <p class="gr-contact-line">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg>
                                    {{ preg_replace('#^https?://#', '', $contact['portfolio_url']) }}
                                </p>
                            @endif
                        </td>
                    </tr>
                </table>

                {{-- 1. Data Pribadi --}}
                @if (! empty($bioRows) || $summary !== '')
                    <section class="gr-sec" aria-label="Data Pribadi">
                        <h2 class="gr-pill-heading">Data Pribadi</h2>
                        @if (! empty($bioRows))
                            <table class="gr-bio-table">
                                @foreach ($bioRows as $row)
                                    <tr>
                                        <td class="gr-bio-label"><span class="gr-bio-dot"></span>{{ $row['label'] }}</td>
                                        <td>: {{ $row['value'] }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif
                        @if ($summary !== '')
                            <p class="gr-summary">{{ $summary }}</p>
                        @endif
                    </section>
                @endif

                {{-- 2. Pendidikan --}}
                @if (! empty($educations))
                    <section class="gr-sec" aria-label="Pendidikan">
                        <h2 class="gr-pill-heading">Pendidikan</h2>
                        <ul class="gr-list">
                            @foreach ($educations as $edu)
                                <li>
                                    <strong>{{ $edu['degree'] }}</strong>@if (! empty($edu['institution'])) — {{ $edu['institution'] }}@endif @if (! empty($edu['period'])) ({{ $edu['period'] }})@endif
                                    @if (! empty($edu['note'])) — {{ $edu['note'] }}@endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- 3. Pengalaman --}}
                @if (! empty($experiences))
                    <section class="gr-sec" aria-label="Pengalaman">
                        <h2 class="gr-pill-heading">Pengalaman</h2>
                        <ul class="gr-list">
                            @foreach ($experiences as $exp)
                                <li>
                                    <strong>{{ $exp['role'] }}</strong>@if (! empty($exp['organization'])) — {{ $exp['organization'] }}@endif @if (! empty($exp['period'])) ({{ $exp['period'] }})@endif
                                    @if (! empty($exp['highlights']))
                                        <ul class="gr-sub-bullets">
                                            @foreach ($exp['highlights'] as $highlight)
                                                <li>{{ $highlight }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- 4. Keterampilan --}}
                @if (! empty($technicalSkills))
                    <section class="gr-sec" aria-label="Keterampilan">
                        <h2 class="gr-pill-heading">Keterampilan</h2>
                        <ul class="gr-list">
                            @foreach ($technicalSkills as $skill)
                                <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- 5. Sertifikasi & Pelatihan (Opsional) --}}
                @if (! empty($certificationLabels) || ! empty($trainingsSpeaking))
                    <section class="gr-sec" aria-label="Sertifikasi dan Pelatihan">
                        <h2 class="gr-pill-heading">Sertifikasi &amp; Pelatihan</h2>
                        <ul class="gr-list">
                            @foreach ($certificationLabels as $certLabel)
                                <li>{{ $certLabel }}</li>
                            @endforeach
                            @foreach ($trainingsSpeaking as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </main>
        </div>
    </div>
</body>
</html>
