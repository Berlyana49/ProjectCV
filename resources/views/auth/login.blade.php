<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PortoCV</title>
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
            <a href="{{ route('register') }}" class="rounded-lg border border-white/25 px-4 py-2 text-sm font-semibold transition hover:bg-white/10">
                Buat Akun
            </a>
        </div>
    </header>

    <main class="mx-auto grid min-h-[calc(100vh-72px)] max-w-7xl items-center gap-10 px-5 py-10 lg:grid-cols-[1fr_480px] lg:px-8">
        <section class="hidden max-w-xl lg:block">
            <p class="mb-4 inline-flex rounded-full border border-sky-200 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#2f70b7]">
                Ruang kerja profesional
            </p>
            <h1 class="text-4xl font-bold leading-tight text-[#173b55] xl:text-5xl">
                Satu portofolio.<br>
                <span class="text-[#2f70b7]">Beragam CV.</span>
            </h1>
            <p class="mt-5 max-w-lg text-base leading-7 text-slate-600">
                Kelola pengalaman, susun CV yang sesuai tujuan, dan bagikan profil profesional Anda.
            </p>
            <div class="mt-8 grid max-w-lg grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-sm font-semibold text-[#173b55]">Master Portfolio</p>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Simpan pengalaman dan pencapaian dalam satu tempat.</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-sm font-semibold text-[#173b55]">CV Profesional</p>
                    <p class="mt-1 text-xs leading-5 text-slate-500">Pilih template dan siapkan CV sesuai kebutuhan.</p>
                </div>
            </div>
        </section>

        <section class="w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-30px_rgba(23,59,85,0.35)] sm:p-9">
            <div class="mb-7" id="admin-login-heading">
                <p class="inline-flex rounded-md bg-[#EAF2F9] px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-[#173b55]">
                    Super Administrator
                </p>
                <h2 class="mt-3 text-2xl font-bold text-[#173b55]">Masuk Control Center</h2>
                <p class="mt-1 text-sm leading-5 text-slate-500">
                    Kelola akun pengguna, master template CV, dan konfigurasi sistem PortoCV.
                </p>
            </div>

            <div class="mb-7 hidden" id="user-login-heading">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#2f70b7]">Selamat datang kembali</p>
                <h2 class="mt-2 text-2xl font-bold text-[#173b55]">Masuk ke PortoCV</h2>
                <p class="mt-1 text-sm text-slate-500">Masuk untuk mengelola portofolio dan CV Anda.</p>
            </div>

            <div class="grid grid-cols-3 gap-1 rounded-xl bg-slate-100 p-1.5 text-xs font-semibold sm:text-sm">
                <button type="button" onclick="setRole('super_admin')" id="tab-super_admin"
                    class="rounded-lg bg-[#173b55] px-2 py-2.5 text-white shadow-sm transition">
                    Admin
                </button>
                <button type="button" onclick="setRole('user')" id="tab-user"
                    class="rounded-lg px-2 py-2.5 text-slate-600 transition hover:bg-white hover:text-[#173b55]">
                    Pengguna
                </button>
                <a href="{{ route('public-visitor') }}" id="tab-visitor"
                    class="rounded-lg px-2 py-2.5 text-center text-slate-600 transition hover:bg-white hover:text-[#173b55]">
                    Pengunjung
                </a>
            </div>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="form-login" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="role" id="role-input" value="super_admin">

                <div>
                    <label for="email" id="email-label" class="mb-1.5 block text-sm font-medium text-[#173b55]">Email Administrator</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                        placeholder="superadmin@portocv.id"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-[#173b55]">Kata Sandi</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="11" rx="2"></rect>
                            <path stroke-linecap="round" d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                            <circle cx="12" cy="15.5" r="1"></circle>
                        </svg>
                        <input type="password" name="password" id="password" required autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full rounded-lg border border-slate-300 bg-white py-3 pl-11 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                    </div>
                </div>

                <div id="admin-2fa-wrapper">
                    <label for="admin-2fa" class="mb-1.5 block text-sm font-medium text-[#173b55]">Kode Autentikasi (2FA)</label>
                    <input type="text" name="two_factor_code" id="admin-2fa" maxlength="26" autocomplete="one-time-code"
                        placeholder="Kode 6 digit atau kode pemulihan" aria-describedby="admin-2fa-help"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                    <p id="admin-2fa-help" class="mt-1 text-xs text-slate-500">
                        Masukkan kode dari aplikasi Authenticator atau satu kode pemulihan.
                    </p>
                </div>

                <label id="remember-wrapper" class="hidden flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-[#2f70b7]">
                    Ingat saya
                </label>

                <button type="submit" id="login-submit"
                    class="w-full rounded-lg bg-[#173b55] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#102d42] focus:outline-none focus:ring-4 focus:ring-slate-200">
                    <span id="login-submit-label">Masuk Control Center</span>
                </button>
            </form>

            <div id="admin-access-note" class="mt-5 flex items-start gap-2.5 rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-3 text-xs leading-4 text-slate-600">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#173b55]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 19 6v5c0 4.5-2.9 7.7-7 10-4.1-2.3-7-5.5-7-10V6l7-3Z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"></path>
                </svg>
                <p>Login pertama kali akan meminta Anda menghubungkan aplikasi Authenticator dan menyimpan kode pemulihan.</p>
            </div>

            <p id="register-prompt" class="mt-6 hidden border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#2f70b7] hover:text-[#173b55]">Daftar sekarang</a>
            </p>
        </section>
    </main>

    <script>
        function setRole(role) {
            const roles = ['super_admin', 'user'];
            roles.forEach((item) => {
                const button = document.getElementById('tab-' + item);
                if (!button) return;
                button.className = item === role
                    ? 'rounded-lg bg-[#173b55] px-2 py-2.5 text-white shadow-sm transition'
                    : 'rounded-lg px-2 py-2.5 text-slate-600 transition hover:bg-white hover:text-[#173b55]';
            });

            const roleInput = document.getElementById('role-input');
            const isAdmin = role === 'super_admin';
            const emailLabel = document.getElementById('email-label');
            const emailInput = document.getElementById('email');
            const submitButton = document.getElementById('login-submit');
            const submitLabel = document.getElementById('login-submit-label');
            const twoFactorInput = document.getElementById('admin-2fa');
            if (roleInput) {
                roleInput.value = role;
            }
            document.getElementById('admin-login-heading').classList.toggle('hidden', !isAdmin);
            document.getElementById('user-login-heading').classList.toggle('hidden', isAdmin);
            document.getElementById('admin-2fa-wrapper').classList.toggle('hidden', !isAdmin);
            document.getElementById('admin-access-note').classList.toggle('hidden', !isAdmin);
            document.getElementById('remember-wrapper').classList.toggle('hidden', isAdmin);
            document.getElementById('register-prompt').classList.toggle('hidden', isAdmin);
            if (twoFactorInput) {
                twoFactorInput.disabled = !isAdmin;
            }

            if (emailLabel && emailInput) {
                emailLabel.textContent = isAdmin ? 'Email Administrator' : 'Email';
                emailInput.placeholder = isAdmin ? 'superadmin@portocv.id' : 'nama@email.com';
            }
            if (submitLabel && submitButton) {
                submitLabel.textContent = isAdmin ? 'Masuk Control Center' : 'Masuk';
                submitButton.className = isAdmin
                    ? 'w-full rounded-lg bg-[#173b55] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#102d42] focus:outline-none focus:ring-4 focus:ring-slate-200'
                    : 'w-full rounded-xl bg-[#2f70b7] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#255d98] focus:outline-none focus:ring-4 focus:ring-sky-200';
            }
        }
    </script>
</body>
</html>
