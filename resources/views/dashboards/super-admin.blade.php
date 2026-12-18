<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Administrator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between min-h-screen">
        <div>
            <div class="p-6 border-b border-slate-800">
                <h1 class="text-xl font-bold tracking-wide">ProjectCV</h1>
                <p class="text-xs text-slate-400 mt-1">Panel Super Admin</p>
            </div>
            <nav class="p-4 space-y-2 text-sm">
                <a href="#" class="block px-4 py-2.5 rounded-lg bg-indigo-600 text-white font-medium">
                    Manajemen Sistem
                </a>
                <a href="#" class="block px-4 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Manajemen Pengguna
                </a>
                <a href="#" class="block px-4 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Manajemen Template Global
                </a>
                <a href="#" class="block px-4 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800 hover:text-white transition">
                    Konfigurasi Aplikasi
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-800">
            <a href="/login" class="block text-center px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition">
                Kembali ke Login
            </a>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 p-8">
        <header class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">Dashboard Super Administrator</h2>
            <p class="text-slate-500 mt-1">Mengelola sistem, pengguna, template, dan konfigurasi.</p>
        </header>

        <!-- Kartu Statistik Ringkas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Manajemen Sistem</p>
                <p class="text-xl font-bold text-slate-900 mt-2">Aktif</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Manajemen Pengguna</p>
                <p class="text-xl font-bold text-slate-900 mt-2">Kelola Akun</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Template Global</p>
                <p class="text-xl font-bold text-slate-900 mt-2">Atur Template CV</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <p class="text-sm text-slate-500">Konfigurasi Aplikasi</p>
                <p class="text-xl font-bold text-slate-900 mt-2">Pengaturan Inti</p>
            </div>
        </div>

        <!-- Area Ringkasan -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-lg font-semibold text-slate-900 mb-3">Menu Utama</h3>
            <ul class="space-y-2 text-sm text-slate-600 list-disc list-inside">
                <li>Manajemen Sistem</li>
                <li>Manajemen Pengguna</li>
                <li>Manajemen Template Global</li>
                <li>Konfigurasi Aplikasi</li>
            </ul>
        </div>
    </main>

</body>
</html>