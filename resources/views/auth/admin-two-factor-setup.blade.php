<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup 2FA — PortoCV</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#eef4f8] px-5 py-10 text-slate-800">
    <main class="mx-auto max-w-xl">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-30px_rgba(23,59,85,0.35)] sm:p-9">
            <p class="inline-flex rounded-md bg-[#EAF2F9] px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-[#173b55]">
                Setup wajib · Super Administrator
            </p>
            <h1 class="mt-4 text-2xl font-bold text-[#173b55]">Hubungkan aplikasi Authenticator</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                Tambahkan akun PortoCV di Google Authenticator, Microsoft Authenticator, atau aplikasi TOTP lain dengan memasukkan kunci setup ini secara manual.
            </p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mt-6 rounded-lg border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kunci setup rahasia</p>
                <code class="mt-2 block break-all rounded-md bg-white px-3 py-3 font-mono text-sm font-bold tracking-wider text-[#173b55]">{{ $secret }}</code>
                <p class="mt-2 text-xs leading-5 text-slate-600">
                    Simpan kunci ini hanya di aplikasi Authenticator. Jangan bagikan kepada siapa pun.
                </p>
            </div>

            <ol class="mt-5 list-inside list-decimal space-y-2 text-sm text-slate-600">
                <li>Buat akun baru dengan nama PortoCV dan email administrator Anda.</li>
                <li>Masukkan kunci setup di atas sebagai secret TOTP.</li>
                <li>Ketik kode 6 digit terbaru dari aplikasi untuk mengaktifkan 2FA.</li>
            </ol>

            <form method="POST" action="{{ route('admin.two-factor.setup.confirm') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="code" class="mb-1.5 block text-sm font-medium text-[#173b55]">Kode dari Authenticator</label>
                    <input type="text" name="code" id="code" inputmode="numeric" autocomplete="one-time-code"
                        pattern="[0-9]{6}" maxlength="6" required autofocus
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm tracking-[0.3em] outline-none transition focus:border-[#2f70b7] focus:ring-4 focus:ring-sky-100">
                </div>
                <button type="submit"
                    class="w-full rounded-lg bg-[#173b55] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#102d42] focus:outline-none focus:ring-4 focus:ring-slate-200">
                    Aktifkan 2FA
                </button>
            </form>

            <p class="mt-5 text-center text-xs text-slate-500">Sesi setup berlaku selama 10 menit.</p>
        </section>
    </main>
</body>
</html>
