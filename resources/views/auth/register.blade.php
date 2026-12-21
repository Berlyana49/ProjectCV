<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — PortoCV</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#eef4f8] text-slate-800">
    <header class="bg-[#173b55] text-white shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#2f70b7] text-lg font-bold">P</span>
                <span>
                    <span class="block text-lg font-bold tracking-wide">PortoCV</span>
                    <span class="block text-[10px] tracking-[0.18em] text-slate-300">PORTFOLIO & CV SYSTEM</span>
                </span>
            </a>
            <a href="{{ route('login') }}" class="rounded-lg border border-white/25 px-4 py-2 text-sm font-semibold transition hover:bg-white/10">
                Masuk
            </a>
        </div>
    </header>

    <main class="mx-auto grid min-h-[calc(100vh-72px)] max-w-7xl items-center gap-10 px-5 py-10 lg:grid-cols-[1fr_520px] lg:px-8">
        <section class="hidden max-w-xl lg:block">
            <p class="mb-4 inline-flex rounded-full border border-sky-200 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#2f70b7]">
                Mulai perjalanan profesional
            </p>
            <h1 class="text-4xl font-bold leading-tight text-[#173b55] xl:text-5xl">
                Bangun profil yang<br>
                <span class="text-[#2f70b7]">mewakili karya Anda.</span>
            </h1>
            <p class="mt-5 max-w-lg text-base leading-7 text-slate-600">
                Buat akun untuk merapikan pengalaman, mengelola portofolio, dan menyiapkan CV dalam satu ruang kerja.
            </p>
            <div class="mt-8 space-y-3">
                <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-50 font-bold text-[#2f70b7]">1</span>
                    <div>
                        <p class="text-sm font-semibold text-[#173b55]">Simpan data portofolio</p>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Atur pengalaman, pendidikan, keterampilan, dan pencapaian.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-50 font-bold text-[#2f70b7]">2</span>
                    <div>
                        <p class="text-sm font-semibold text-[#173b55]">Siapkan CV profesional</p>
                        <p class="mt-1 text-xs leading-5 text-slate-500">Pilih tampilan CV yang sesuai tujuan Anda.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-30px_rgba(23,59,85,0.35)] sm:p-9">
            <div class="mb-7">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#2f70b7]">Akun pengguna</p>
                <h2 class="mt-2 text-2xl font-bold text-[#173b55]">Buat akun PortoCV</h2>
                <p class="mt-1 text-sm text-slate-500">Isi data berikut untuk memulai.</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name"
                        placeholder="Nama Anda"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Kata sandi</label>
                    <input type="password" name="password" id="password" required minlength="8" autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Konfirmasi kata sandi</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8" autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-[#2f70b7] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#255d98] focus:outline-none focus:ring-4 focus:ring-sky-200">
                    Buat Akun
                </button>
            </form>

            <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#2f70b7] hover:text-[#173b55]">Masuk di sini</a>
            </p>
        </section>
    </main>
</body>
</html>
