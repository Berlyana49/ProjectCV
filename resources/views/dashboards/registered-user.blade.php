<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Registered User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between min-h-screen">
        <div>
            <div class="p-6 border-b border-slate-800">
                <h1 class="text-xl font-bold tracking-wide">ProjectCV</h1>
                <p class="text-xs text-slate-400 mt-1">Panel Registered User</p>
            </div>
            <nav class="p-4 space-y-2 text-sm">
                <a href="#" class="block px-4 py-2.5 rounded-lg bg-indigo-600 text-white font-medium">
                    Portofolio Saya
                </a>
                <a href="#" class="block px-4 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Versi CV Saya
                </a>
                <a href="#" class="block px-4 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Pilih Template
                </a>
                <a href="#" class="block px-4 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Ekspor CV
                </a>
                <a href="#" class="block px-4 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Pengaturan Publikasi & Tautan Publik
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-800 space-y-2">
            <a href="#" class="block text-center px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-medium transition">
                Lihat Contoh Tautan Publik CV
            </a>
            <a href="/login" class="block text-center px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition">
                Kembali ke Login
            </a>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-8">
        <header class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">Dashboard Registered User</h2>
            <p class="text-slate-500 mt-1">Mengelola portofolio, versi CV, template, ekspor, dan publikasi miliknya.</p>
        </header>

        <!-- Kartu Fitur Ringkas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Portofolio Saya</p>
                <p class="text-xl font-bold text-slate-900 mt-2">Kelola Proyek</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Versi CV Saya</p>
                <p class="text-xl font-bold text-slate-900 mt-2">Atur & Edit CV</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Template & Ekspor CV</p>
                <p class="text-xl font-bold text-slate-900 mt-2">Pilih & Unduh</p>
            </div>
        </div>

        <!-- Area Ringkasan -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-lg font-semibold text-slate-900 mb-3">Menu Utama</h3>
            <ul class="space-y-2 text-sm text-slate-600 list-disc list-inside">
                <li>Portofolio Saya</li>
                <li>Versi CV Saya</li>
                <li>Pilih Template</li>
                <li>Ekspor CV</li>
                <li>Pengaturan Publikasi & Tautan Publik</li>
            </ul>
            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-4 text-sm">
                <a href="#" class="text-indigo-600 hover:underline font-medium">Lihat Contoh Tautan Publik CV</a>
                <span class="text-slate-300">|</span>
                <a href="/login" class="text-red-600 hover:underline font-medium">Kembali ke Login</a>
            </div>
        </div>
    </main>

</body>
</html>