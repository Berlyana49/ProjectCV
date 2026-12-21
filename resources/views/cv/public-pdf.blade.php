<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $cv['full_name'] }} — {{ $cv['version'] }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9.5pt;
            line-height: 1.5;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #132c46;
            color: #ffffff;
            padding: 26px 34px;
        }
        .name {
            margin: 0;
            font-size: 19pt;
            font-weight: bold;
        }
        .headline {
            margin: 4px 0 0;
            font-size: 9pt;
            letter-spacing: 0.06em;
            color: #b8cadc;
            text-transform: uppercase;
        }
        .contact {
            margin: 8px 0 0;
            font-size: 8.5pt;
            color: #cbd5e1;
        }
        .body {
            padding: 10px 34px 28px;
        }
        .section {
            padding: 16px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .section:last-child {
            border-bottom: none;
        }
        .section-title {
            margin: 0 0 8px;
            font-size: 9pt;
            font-weight: bold;
            color: #132c46;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .exp-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .exp-title {
            font-weight: bold;
            color: #132c46;
            margin: 0;
        }
        .exp-detail {
            font-size: 8.8pt;
            color: #64748b;
            margin: 2px 0 0;
        }
        .exp-year {
            text-align: right;
            vertical-align: top;
            font-weight: bold;
            color: #2b77c5;
            white-space: nowrap;
            width: 60px;
        }
        ul {
            margin: 0;
            padding-left: 16px;
        }
        li {
            margin-bottom: 4px;
        }
        .attachment-box {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 9pt;
            color: #132c46;
        }
    </style>
</head>
<body>
    <div class="header">
        <p class="name">{{ $cv['full_name'] }}</p>
        <p class="headline">{{ $cv['headline'] }}</p>
        <p class="contact">{{ $cv['contact_line'] }}</p>
    </div>

    <div class="body">
        <div class="section">
            <p class="section-title">Professional Summary</p>
            <p style="margin: 0;">{{ $cv['summary'] }}</p>
        </div>

        <div class="section">
            <p class="section-title">Training &amp; Speaking Experience</p>
            @foreach ($cv['experiences'] as $exp)
                <table class="exp-table">
                    <tr>
                        <td>
                            <p class="exp-title">{{ $exp['title'] }}</p>
                            <p class="exp-detail">{{ $exp['detail'] }}</p>
                        </td>
                        <td class="exp-year">{{ $exp['year'] }}</td>
                    </tr>
                </table>
            @endforeach
        </div>

        <div class="section">
            <p class="section-title">Certifications &amp; Education</p>
            <ul>
                @foreach ($cv['certifications_education'] as $line)
                    <li>{{ $line }}</li>
                @endforeach
            </ul>
        </div>

        <div class="section">
            <p class="section-title">Lampiran Publik Terpilih</p>
            @foreach ($cv['attachments'] as $file)
                <div class="attachment-box">
                    {{ $file['name'] }} ({{ $file['size'] }})
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
