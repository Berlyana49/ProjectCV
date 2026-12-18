<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Publik - {{ $slug }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-10 px-4">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-900 text-white p-8">
            <span class="inline-block text-xs uppercase tracking-wider bg-indigo-500/20 text-indigo-300 px-3 py-1 rounded-full mb-3">
                Halaman Public Visitor
            </span>
            <h1 class="text-2xl font-bold">Ringkasan CV Publik</h1>
            <p class="text-slate-300 text-sm mt-2">
                Menampilkan versi CV yang dibagikan melalui tautan publik:
                <strong class="text-white">{{ $slug }}</strong>
            </p>
        </div>

        <div class="p-8 space-y-6">
            <section class="bg-slate-50 border border-slate-200 rounded-xl p-5">
                <h2 class="text-lg font-semibold text-slate-900 mb-1">Informasi Publikasi</h2>
                <p class="text-sm text-slate-600">
                    Konten CV yang dibagikan secara eksplisit oleh pemiliknya.
                </p>
            </section>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-sm">
                <a href="/login" class="text-indigo-600 hover:underline font-medium">
                    Halaman Login
                </a>
                <span class="text-slate-400">Slug: {{ $slug }}</span>
            </div>
        </div>
    </div>
</body>
</html>