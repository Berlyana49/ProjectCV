<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Admin — PortoCV</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f1f5f9] text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside class="flex w-full flex-col bg-[#173b55] text-white lg:min-h-screen lg:w-64 lg:shrink-0">
            <a href="{{ route('dashboard.super-admin') }}" class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2f70b7] text-lg font-bold">P</span>
                <span>
                    <span class="block text-lg font-bold tracking-wide">PortoCV Admin</span>
                    <span class="block text-[10px] tracking-[0.16em] text-slate-300">CONTROL CENTER</span>
                </span>
            </a>

            <nav aria-label="Navigasi administrasi" class="grid grid-cols-2 gap-1 p-3 text-sm sm:grid-cols-3 lg:flex lg:flex-1 lg:flex-col lg:gap-1">
                <a href="{{ route('dashboard.super-admin') }}" aria-current="page"
                    class="rounded-lg bg-[#2f70b7] px-3 py-2.5 font-semibold text-white">
                    Ringkasan
                </a>
                <span aria-disabled="true" title="Modul ini belum tersedia"
                    class="cursor-not-allowed rounded-lg px-3 py-2.5 text-slate-400">
                    Manajemen Pengguna
                </span>
                <a href="{{ route('cv.preview', ['template' => 'modern']) }}"
                    class="rounded-lg px-3 py-2.5 text-slate-200 transition hover:bg-white/10 hover:text-white">
                    Template CV
                </a>
                <span aria-disabled="true" title="Modul ini belum tersedia"
                    class="cursor-not-allowed rounded-lg px-3 py-2.5 text-slate-400">
                    Konfigurasi Sistem
                </span>
                <span aria-disabled="true" title="Modul ini belum tersedia"
                    class="cursor-not-allowed rounded-lg px-3 py-2.5 text-slate-400">
                    Aktivitas & Audit
                </span>
            </nav>

            <div class="hidden border-t border-white/10 p-4 text-xs leading-5 text-slate-400 lg:block">
                Area administrasi PortoCV untuk pengelolaan sistem dan template.
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex max-w-[1500px] items-center justify-between gap-4 px-5 py-4 sm:px-8">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Control center</p>
                        <p class="mt-0.5 text-sm font-semibold text-[#173b55]">Administrasi PortoCV</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-right sm:block">
                            <span class="block text-sm font-semibold text-slate-800">{{ auth()->user()?->name ?? 'Super Administrator' }}</span>
                            <span class="block text-xs text-slate-500">Super Administrator</span>
                        </span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#e2effa] text-sm font-bold text-[#2f70b7]">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
                        </span>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1500px] space-y-6 px-5 py-7 sm:px-8">
                <section class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <p class="text-sm font-semibold text-[#2f70b7]">Super Administrator</p>
                        <h1 class="mt-1 text-2xl font-bold text-[#173b55] sm:text-3xl">Ringkasan Sistem</h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                            Pantau area pengelolaan PortoCV dan akses modul yang telah tersedia.
                        </p>
                    </div>
                    <a href="{{ route('cv.preview', ['template' => 'modern']) }}"
                        class="inline-flex items-center justify-center rounded-lg bg-[#2f70b7] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#255d98]">
                        Pratinjau Template CV
                    </a>
                </section>

                <section aria-label="Modul administrasi" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sm font-bold text-[#2f70b7]">01</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Manajemen Pengguna</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Area untuk mengelola akun dan akses pengguna.</p>
                        <span class="mt-4 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum tersedia</span>
                    </article>
                    <a href="{{ route('cv.preview', ['template' => 'modern']) }}"
                        class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sm font-bold text-[#2f70b7]">02</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Template CV</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Lihat pratinjau desain template yang tersedia.</p>
                        <span class="mt-4 inline-block text-xs font-semibold text-[#2f70b7] group-hover:underline">Buka pratinjau →</span>
                    </a>
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sm font-bold text-[#2f70b7]">03</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Konfigurasi Sistem</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Area pengaturan aplikasi dan preferensi sistem.</p>
                        <span class="mt-4 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum tersedia</span>
                    </article>
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-sm font-bold text-[#2f70b7]">04</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Aktivitas & Audit</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Area untuk meninjau aktivitas dan catatan sistem.</p>
                        <span class="mt-4 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum tersedia</span>
                    </article>
                </section>

                <section class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-[#173b55]">Modul Administrasi</h2>
                                <p class="mt-1 text-sm text-slate-500">Gambaran area pengelolaan dalam sistem.</p>
                            </div>
                            <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-[#2f70b7]">Control center</span>
                        </div>
                        <div class="mt-5 divide-y divide-slate-100">
                            <div class="flex items-center justify-between gap-4 py-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">Akun dan hak akses</p>
                                    <p class="mt-1 text-xs text-slate-500">Pengelolaan pengguna sistem.</p>
                                </div>
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum tersedia</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">Pratinjau template</p>
                                    <p class="mt-1 text-xs text-slate-500">Kumpulan tampilan CV yang dapat ditinjau.</p>
                                </div>
                                <a href="{{ route('cv.preview', ['template' => 'modern']) }}" class="text-xs font-semibold text-[#2f70b7] hover:underline">Lihat →</a>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">Konfigurasi dan audit</p>
                                    <p class="mt-1 text-xs text-slate-500">Pengaturan inti dan peninjauan aktivitas.</p>
                                </div>
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Belum tersedia</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-lg font-bold text-[#173b55]">Status Area Sistem</h2>
                        <p class="mt-1 text-sm text-slate-500">Modul yang siap dibuka dari control center.</p>
                        <div class="mt-5 rounded-lg bg-[#f6f9fc] p-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-sm font-bold text-[#2f70b7] shadow-sm">CV</span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">Pratinjau CV</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Template dapat dibuka untuk ditinjau.</p>
                                </div>
                            </div>
                            <a href="{{ route('cv.preview', ['template' => 'modern']) }}"
                                class="mt-4 block rounded-lg border border-slate-200 bg-white px-3 py-2 text-center text-sm font-semibold text-[#2f70b7] transition hover:border-[#2f70b7]">
                                Buka Pratinjau
                            </a>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
