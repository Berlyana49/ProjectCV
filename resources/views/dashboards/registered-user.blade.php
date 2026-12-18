<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Kerja — PortoCV</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f1f5f9] text-slate-800">
    <div class="min-h-screen lg:flex">
        <aside class="flex w-full flex-col bg-[#173b55] text-white lg:min-h-screen lg:w-64 lg:shrink-0">
            <a href="{{ route('dashboard.user') }}" class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2f70b7] text-lg font-bold">P</span>
                <span>
                    <span class="block text-lg font-bold tracking-wide">PortoCV</span>
                    <span class="block text-[10px] tracking-[0.16em] text-slate-300">PORTFOLIO & CV SYSTEM</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="grid grid-cols-2 gap-1 p-3 text-sm sm:grid-cols-4 lg:flex lg:flex-1 lg:flex-col lg:gap-1">
                <a href="{{ route('dashboard.user') }}" aria-current="page"
                    class="rounded-lg bg-[#2f70b7] px-3 py-2.5 font-semibold text-white">
                    Ringkasan
                </a>
                <a href="{{ route('master-portfolio.index') }}"
                    class="rounded-lg px-3 py-2.5 text-slate-200 transition hover:bg-white/10 hover:text-white">
                    Master Portfolio
                </a>
                <a href="{{ route('cv.preview', ['template' => 'modern']) }}"
                    class="rounded-lg px-3 py-2.5 text-slate-200 transition hover:bg-white/10 hover:text-white">
                    Pratinjau CV
                </a>
                <a href="{{ route('master-portfolio.profile.edit') }}"
                    class="rounded-lg px-3 py-2.5 text-slate-200 transition hover:bg-white/10 hover:text-white">
                    Profil Saya
                </a>
            </nav>

            <div class="hidden border-t border-white/10 p-4 text-xs leading-5 text-slate-400 lg:block">
                Simpan data portofolio dan siapkan CV profesional dari satu ruang kerja.
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex max-w-[1500px] items-center justify-between gap-4 px-5 py-4 sm:px-8">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Ruang kerja pengguna</p>
                        <p class="mt-0.5 text-sm font-semibold text-[#173b55]">Portofolio & CV</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden text-right sm:block">
                            <span class="block text-sm font-semibold text-slate-800">{{ auth()->user()?->name ?? 'Registered User' }}</span>
                            <span class="block text-xs text-slate-500">Pengguna terdaftar</span>
                        </span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#e2effa] text-sm font-bold text-[#2f70b7]">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'P', 0, 1)) }}
                        </span>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1500px] space-y-6 px-5 py-7 sm:px-8">
                <section class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <p class="text-sm font-semibold text-[#2f70b7]">Selamat datang, {{ auth()->user()?->name ?? 'Pengguna' }}</p>
                        <h1 class="mt-1 text-2xl font-bold text-[#173b55] sm:text-3xl">Ringkasan Portofolio</h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                            Kelola informasi profesional dan siapkan CV yang sesuai dengan tujuan Anda.
                        </p>
                    </div>
                    <a href="{{ route('master-portfolio.index') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-[#2f70b7] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#255d98]">
                        Buka Master Portfolio
                    </a>
                </section>

                <section aria-label="Akses cepat" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <a href="{{ route('master-portfolio.profile.edit') }}"
                        class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-lg font-bold text-[#2f70b7]">01</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Profil Pribadi</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Perbarui informasi dasar dan data profesional.</p>
                        <span class="mt-4 inline-block text-xs font-semibold text-[#2f70b7] group-hover:underline">Kelola profil →</span>
                    </a>
                    <a href="{{ route('master-portfolio.index') }}"
                        class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-lg font-bold text-[#2f70b7]">02</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Master Portfolio</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Atur pengalaman, pendidikan, proyek, dan pencapaian.</p>
                        <span class="mt-4 inline-block text-xs font-semibold text-[#2f70b7] group-hover:underline">Lihat portofolio →</span>
                    </a>
                    <a href="{{ route('cv.preview', ['template' => 'modern']) }}"
                        class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-lg font-bold text-[#2f70b7]">03</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Template CV</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Lihat contoh tampilan CV sebelum memilih gaya.</p>
                        <span class="mt-4 inline-block text-xs font-semibold text-[#2f70b7] group-hover:underline">Lihat pratinjau →</span>
                    </a>
                    <a href="{{ route('master-portfolio.category', ['category' => 'education']) }}"
                        class="group rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-200 hover:shadow-md">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-50 text-lg font-bold text-[#2f70b7]">04</span>
                        <h2 class="mt-4 font-bold text-[#173b55]">Pendidikan</h2>
                        <p class="mt-1 text-sm leading-5 text-slate-500">Tambahkan riwayat pendidikan ke portofolio Anda.</p>
                        <span class="mt-4 inline-block text-xs font-semibold text-[#2f70b7] group-hover:underline">Kelola data →</span>
                    </a>
                </section>

                <section class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold text-[#173b55]">Mulai susun portofolio</h2>
                                <p class="mt-1 text-sm text-slate-500">Langkah yang bisa Anda lakukan di PortoCV.</p>
                            </div>
                            <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-[#2f70b7]">Panduan cepat</span>
                        </div>
                        <div class="mt-5 space-y-3">
                            <a href="{{ route('master-portfolio.profile.edit') }}" class="flex items-center gap-3 rounded-lg border border-slate-100 p-3 transition hover:border-sky-200 hover:bg-sky-50/50">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#e2effa] text-sm font-bold text-[#2f70b7]">1</span>
                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-slate-700">Lengkapi profil pribadi</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">Tambahkan informasi kontak dan ringkasan diri.</span>
                                </span>
                                <span class="text-[#2f70b7]">→</span>
                            </a>
                            <a href="{{ route('master-portfolio.index') }}" class="flex items-center gap-3 rounded-lg border border-slate-100 p-3 transition hover:border-sky-200 hover:bg-sky-50/50">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#e2effa] text-sm font-bold text-[#2f70b7]">2</span>
                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-slate-700">Masukkan pengalaman dan karya</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">Kelompokkan data pada modul Master Portfolio.</span>
                                </span>
                                <span class="text-[#2f70b7]">→</span>
                            </a>
                            <a href="{{ route('cv.preview', ['template' => 'modern']) }}" class="flex items-center gap-3 rounded-lg border border-slate-100 p-3 transition hover:border-sky-200 hover:bg-sky-50/50">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#e2effa] text-sm font-bold text-[#2f70b7]">3</span>
                                <span class="flex-1">
                                    <span class="block text-sm font-semibold text-slate-700">Tinjau tampilan CV</span>
                                    <span class="mt-0.5 block text-xs text-slate-500">Lihat salah satu pratinjau template yang tersedia.</span>
                                </span>
                                <span class="text-[#2f70b7]">→</span>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <h2 class="text-lg font-bold text-[#173b55]">Aktivitas Terbaru</h2>
                        <p class="mt-1 text-sm text-slate-500">Ringkasan kegiatan di ruang kerja Anda.</p>
                        <div class="mt-5 rounded-lg bg-[#f6f9fc] px-4 py-8 text-center">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-white text-lg text-[#2f70b7] shadow-sm">i</span>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada aktivitas untuk ditampilkan</p>
                            <p class="mx-auto mt-1 max-w-xs text-xs leading-5 text-slate-500">
                                Perubahan yang Anda lakukan pada profil dan portofolio akan tersedia di sini.
                            </p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
