@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    {{-- Fallback CSS dasar apabila asset Vite belum dibuild --}}
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        h1,
        h2,
        h3,
        p,
        ul,
        li {
            margin: 0;
        }

        .cv-preview-shell {
            min-height: 100vh;
            background-color: #eef2f6;
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #111827;
        }

        .cv-toolbar {
            width: min(210mm, 100%);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .cv-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 9999px;
            background-color: #0f172a;
            color: #ffffff;
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1.25;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
        }

        .cv-badge-code {
            font-weight: 700;
            color: #93c5fd;
        }

        .cv-print-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            border-radius: 9999px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #111827;
            padding: 0.4rem 0.9rem;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .cv-print-btn:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
        }

        .cv-print-icon {
            width: 0.9rem;
            height: 0.9rem;
            flex-shrink: 0;
        }

        .cv-a4-sheet {
            background-color: #ffffff;
            border: 1px solid #dde3ea;
            border-radius: 2px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
        }
    </style>
@endif
