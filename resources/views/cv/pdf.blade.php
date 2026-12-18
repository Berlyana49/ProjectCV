@php
    $user = $cv->user;
    $profile = $user?->profile;

    $fullName = $profile?->formatted_name ?: ($user?->name ?? $cv->title);
    $headline = $cv->custom_headline ?: ($profile?->profession ?? '');
    $summary = $cv->custom_summary ?: ($profile?->biography ?? '');

    $contactParts = array_values(array_filter([
        $profile?->email ?: $user?->email,
        $profile?->phone,
        $profile?->address,
        $profile?->linkedin_url,
        $profile?->website_url,
    ], fn (?string $value): bool => filled($value)));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $cv->title }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 16mm 18mm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            line-height: 1.45;
            color: #111827;
            margin: 0;
            padding: 0;
        }

        .header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .name {
            font-size: 18pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
            text-transform: uppercase;
        }

        .headline {
            font-size: 10.5pt;
            color: #334155;
            margin: 4px 0 0;
        }

        .contact {
            font-size: 8.5pt;
            color: #475569;
            margin: 6px 0 0;
        }

        .section {
            margin-top: 14px;
        }

        .section-title {
            font-size: 10pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #0f172a;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 3px;
            margin: 0 0 8px;
        }

        .summary {
            margin: 0;
            color: #1f2937;
        }

        .item {
            margin-bottom: 10px;
            page-break-inside: avoid;
        }

        .item-header {
            margin: 0;
        }

        .item-title {
            font-weight: bold;
            color: #0f172a;
        }

        .item-meta {
            font-size: 9pt;
            color: #475569;
            margin: 2px 0 0;
        }

        .item-description {
            margin: 4px 0 0;
            color: #1f2937;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1 class="name">{{ $fullName }}</h1>

        @if (filled($headline))
            <p class="headline">{{ $headline }}</p>
        @endif

        @if ($contactParts !== [])
            <p class="contact">{{ implode(' | ', $contactParts) }}</p>
        @endif
    </header>

    @if (filled($summary))
        <section class="section">
            <h2 class="section-title">Ringkasan Profesional</h2>
            <p class="summary">{{ $summary }}</p>
        </section>
    @endif

    @foreach ($cv->sections as $section)
        @if ($section->items->isNotEmpty())
            <section class="section">
                <h2 class="section-title">{{ $section->title }}</h2>

                @foreach ($section->items as $sectionItem)
                    @php
                        $portfolioItem = $sectionItem->portofolioItem;
                        $override = $sectionItem->override;
                        $itemTitle = $override?->custom_title ?: ($portfolioItem?->title ?? '');
                        $itemOrganization = $portfolioItem?->organization;
                        $itemPeriod = $portfolioItem?->period_label;
                        $itemDescription = $override?->custom_description
                            ?: ($portfolioItem?->short_description ?: $portfolioItem?->full_description);
                        $metaParts = array_values(array_filter([$itemOrganization, $itemPeriod], fn (?string $value): bool => filled($value)));
                    @endphp

                    @if (filled($itemTitle) || filled($itemDescription))
                        <div class="item">
                            @if (filled($itemTitle))
                                <p class="item-header"><span class="item-title">{{ $itemTitle }}</span></p>
                            @endif

                            @if ($metaParts !== [])
                                <p class="item-meta">{{ implode(' · ', $metaParts) }}</p>
                            @endif

                            @if (filled($itemDescription))
                                <p class="item-description">{{ $itemDescription }}</p>
                            @endif
                        </div>
                    @endif
                @endforeach
            </section>
        @endif
    @endforeach
</body>
</html>
