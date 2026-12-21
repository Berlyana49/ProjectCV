<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PortoCV')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Fallback Tailwind (CDN) apabila asset Vite belum dibuild, mengikuti layout master-portfolio --}}
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class', 'min-h-dvh bg-[#F4F6FA] text-[#0F172A] antialiased')">
    @yield('body')

    {{-- Toast notifikasi aksi dummy --}}
    <div id="cv-toast"
         role="status"
         aria-live="polite"
         class="pointer-events-none fixed bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-lg bg-[#0F172A] px-4 py-2.5 text-xs font-medium text-white shadow-lg opacity-0 transition-opacity duration-200 print:hidden"></div>

    <script>
        window.cvToast = function (message) {
            const toast = document.getElementById('cv-toast');
            if (!toast) return;
            toast.textContent = message;
            toast.classList.remove('opacity-0');
            clearTimeout(window.__cvToastTimer);
            window.__cvToastTimer = setTimeout(function () {
                toast.classList.add('opacity-0');
            }, 2400);
        };
    </script>
    @stack('scripts')
</body>
</html>
