<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Pemulihan 2FA — PortoCV</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#eef4f8] px-5 py-10 text-slate-800">
    <main class="mx-auto max-w-xl">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_20px_60px_-30px_rgba(23,59,85,0.35)] sm:p-9">
            <p class="inline-flex rounded-md bg-[#EAF2F9] px-2.5 py-1 text-xs font-bold uppercase tracking-wide text-[#173b55]">
                2FA aktif
            </p>
            <h1 class="mt-4 text-2xl font-bold text-[#173b55]">Simpan kode pemulihan</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                Setiap kode hanya dapat digunakan sekali jika Anda kehilangan akses ke aplikasi Authenticator. Simpan di tempat aman; kode ini tidak akan ditampilkan lagi.
            </p>

            @if (count($recoveryCodes) > 0)
                <div class="mt-6 grid grid-cols-1 gap-2 rounded-lg border border-slate-200 bg-slate-50 p-4 sm:grid-cols-2">
                    @foreach ($recoveryCodes as $code)
                        <code class="rounded-md bg-white px-3 py-2 text-center font-mono text-sm font-semibold tracking-wider text-[#173b55]">{{ $code }}</code>
                    @endforeach
                </div>
            @else
                <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    Kode pemulihan sudah pernah ditampilkan. Jika belum menyimpannya, hubungi administrator sistem untuk mereset 2FA.
                </div>
            @endif

            <a href="{{ route('dashboard.super-admin') }}"
                class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-[#173b55] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#102d42] focus:outline-none focus:ring-4 focus:ring-slate-200">
                Lanjut ke Control Center
            </a>
        </section>
    </main>
</body>
</html>
