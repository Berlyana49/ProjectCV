<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — PortoCV</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- Panel Kiri: Branding -->
        <div class="bg-[#122e42] text-white p-8 md:p-10 flex flex-col justify-between">
            <div>
                <p class="text-sky-300 text-xs font-semibold tracking-widest uppercase">PortoCV / v1.0</p>
                <h1 class="text-3xl font-bold mt-2">PortoCV</h1>
                <p class="text-slate-300 text-sm mt-2">
                    Dynamic CV & Portfolio Generator. One Portfolio, Multiple CVs.
                </p>
            </div>
            <div class="mt-8 space-y-3 text-xs text-slate-300">
                <div class="bg-white/10 p-3 rounded-lg">
                    <p class="font-semibold text-white">Super Administrator</p>
                    <p>Kelola sistem, pengguna, template & konfigurasi.</p>
                </div>
                <div class="bg-white/10 p-3 rounded-lg">
                    <p class="font-semibold text-white">Registered User</p>
                    <p>Kelola master portofolio, versi CV & ekspor PDF.</p>
                </div>
                <div class="bg-white/10 p-3 rounded-lg">
                    <p class="font-semibold text-white">Public Visitor</p>
                    <p>Akses versi CV yang dibagikan melalui tautan publik.</p>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <h2 class="text-2xl font-bold text-slate-800">Masuk ke Akun</h2>
            <p class="text-sm text-slate-500 mt-1">Pilih role atau masukkan email dan password Anda.</p>

            <!-- Tab Pilih Role -->
            <div class="grid grid-cols-3 gap-2 mt-6 bg-slate-100 p-1 rounded-lg text-xs font-medium">
                <button type="button" onclick="setRole('super_admin')" id="tab-super_admin"
                    class="py-2 rounded-md bg-white text-[#122e42] shadow-sm transition">
                    Admin
                </button>
                <button type="button" onclick="setRole('user')" id="tab-user"
                    class="py-2 rounded-md text-slate-600 hover:text-slate-900 transition">
                    User
                </button>
                <button type="button" onclick="setRole('visitor')" id="tab-visitor"
                    class="py-2 rounded-md text-slate-600 hover:text-slate-900 transition">
                    Visitor
                </button>
            </div>

            @if ($errors->any())
                <div class="mt-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form Login Admin & Registered User -->
            <form method="POST" action="{{ route('login.post') }}" id="form-login" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="role" id="role-input" value="super_admin">

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        placeholder="contoh@email.com"
                        class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" id="password" required
                        placeholder="••••••••"
                        class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                </div>

                <div class="flex items-center justify-between text-xs text-slate-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300">
                        Ingat saya
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-2.5 bg-[#122e42] hover:bg-[#1a405c] text-white font-semibold rounded-lg text-sm transition">
                    Login Sekarang
                </button>
            </form>

            <!-- Form Akses Public Visitor (Tanpa Password) -->
            <form method="GET" action="{{ url('/cv') }}" id="form-visitor" class="mt-6 space-y-4 hidden"
                onsubmit="event.preventDefault(); window.location.href='/cv/' + document.getElementById('slug').value;">
                <div>
                    <label for="slug" class="block text-sm font-medium text-slate-700">Kode / Tautan Publik CV</label>
                    <input type="text" id="slug" required
                        placeholder="misal: asep-cv-akademik-2026"
                        class="mt-1 w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-sky-600">
                    <p class="text-xs text-slate-400 mt-1">Public Visitor hanya dapat melihat CV yang sudah dipublikasikan pemiliknya.</p>
                </div>

                <button type="submit"
                    class="w-full py-2.5 bg-sky-700 hover:bg-sky-800 text-white font-semibold rounded-lg text-sm transition">
                    Lihat CV Publik
                </button>
            </form>
        </div>
    </div>

    <script>
        function setRole(role) {
            const roles = ['super_admin', 'user', 'visitor'];
            roles.forEach(r => {
                const btn = document.getElementById('tab-' + r);
                if (r === role) {
                    btn.className = 'py-2 rounded-md bg-white text-[#122e42] shadow-sm transition';
                } else {
                    btn.className = 'py-2 rounded-md text-slate-600 hover:text-slate-900 transition';
                }
            });

            const formLogin = document.getElementById('form-login');
            const formVisitor = document.getElementById('form-visitor');
            const roleInput = document.getElementById('role-input');

            if (role === 'visitor') {
                formLogin.classList.add('hidden');
                formVisitor.classList.remove('hidden');
            } else {
                formVisitor.classList.add('hidden');
                formLogin.classList.remove('hidden');
                roleInput.value = role;
            }
        }
    </script>
</body>
</html>
