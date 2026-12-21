@extends('layouts.workspace', [
    'activeNav' => 'dashboard-admin',
    'brandTitle' => 'PortoCV Admin',
    'brandSubtitle' => 'Super Administrator',
    'brandHref' => route('dashboard.super-admin'),
    'footerName' => $displayName,
    'footerSubtitle' => $displayEmail,
    'headerStatusBadge' => 'Sistem Normal · Uptime 99.9%',
    'searchAction' => route('dashboard.super-admin'),
    'searchPlaceholder' => 'Cari pengguna, email, atau log aktivitas...',
    'searchValue' => $search,
    'navItems' => [
        ['key' => 'dashboard-admin', 'label' => 'Dashboard Admin', 'href' => route('dashboard.super-admin')],
        ['key' => 'manajemen-pengguna', 'label' => 'Manajemen Pengguna', 'href' => '#manajemen-pengguna'],
        ['key' => 'master-template-cv', 'label' => 'Master Template CV', 'href' => route('cv.templates')],
        ['key' => 'konfigurasi-sistem', 'label' => 'Konfigurasi Sistem', 'href' => null],
        ['key' => 'log-aktivitas', 'label' => 'Log Aktivitas & Audit', 'href' => route('activity-history.index')],
        ['key' => 'backup-retensi', 'label' => 'Backup & Retensi', 'href' => '#penyimpanan-backup'],
    ],
])

@section('title', 'Dashboard Super Administrator — PortoCV Admin')

@section('content')
    {{-- Page Heading & Action Buttons --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Dashboard Super Administrator</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Pengelolaan akun pengguna, master template CV, penyimpanan, dan konfigurasi platform.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('cv.templates') }}"
               class="inline-flex items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12.5px] font-semibold text-[#132C46] shadow-2xs transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2">
                Kelola Template
            </a>
            <button type="button"
                    id="open-add-user-dialog"
                    class="inline-flex items-center justify-center rounded-lg bg-[#2B77C5] px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2 cursor-pointer">
                + Tambah Pengguna
            </button>
        </div>
    </div>

    {{-- 4 Summary KPI Cards --}}
    <section aria-label="Ringkasan Platform" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <p class="text-[11.5px] font-medium text-[#64748B]">{{ $stat['label'] }}</p>
                <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $stat['value'] }}</p>
                <p class="mt-2 text-[11px] text-[#64748B]">{{ $stat['caption'] }}</p>
            </div>
        @endforeach
    </section>

    {{-- Main 2-Column Layout: Users Table + Template Distribution & Storage --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.72fr)_minmax(290px,1fr)] items-start">
        {{-- Left: Manajemen Pengguna Terbaru --}}
        <section id="manajemen-pengguna" class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-[14px] font-bold text-[#132C46]">Manajemen Pengguna Terbaru</h2>
                <a href="{{ route('dashboard.super-admin') }}"
                   class="text-[12px] font-semibold text-[#2B77C5] transition hover:text-[#1D5CA0] hover:underline">
                    Lihat Semua Pengguna
                </a>
            </div>

            <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
                <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                    <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                        <tr>
                            <th scope="col" class="px-4 py-3">Pengguna</th>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">Role</th>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">Portofolio / CV</th>
                            <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                        @forelse ($recentUsers as $account)
                            <tr class="transition hover:bg-[#F8FAFC]">
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-[#132C46] leading-snug">{{ $account['name'] }}</p>
                                    <p class="mt-0.5 text-[11.5px] text-[#64748B]">{{ $account['email'] }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-[#334155] whitespace-nowrap">
                                    {{ $account['role'] }}
                                </td>
                                <td class="px-4 py-3.5 font-medium text-[#132C46] whitespace-nowrap tabular-nums">
                                    {{ $account['portfolio_cv'] }}
                                </td>
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    @if ($account['is_active'])
                                        <span class="inline-flex min-w-[74px] items-center justify-center rounded-md bg-[#E3F5EB] px-3 py-1 text-[11px] font-semibold text-[#15803D]">
                                            {{ $account['status'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex min-w-[74px] items-center justify-center rounded-md bg-[#EEF2F6] px-3 py-1 text-[11px] font-semibold text-[#475569]">
                                            {{ $account['status'] }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-[12px] text-[#64748B]">
                                    Tidak ada akun pengguna yang sesuai dengan pencarian Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Right Column: Stacked Cards --}}
        <div class="space-y-4">
            {{-- Distribusi Template CV --}}
            <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <h2 class="text-[14px] font-bold text-[#132C46]">Distribusi Template CV</h2>

                <div class="mt-4 space-y-2.5" role="list" aria-label="Distribusi penggunaan template CV">
                    @foreach ($templateDistribution as $bar)
                        @php
                            $barPercent = $templateMax > 0 ? round(($bar['count'] / $templateMax) * 100, 1) : 0;
                        @endphp
                        <div role="listitem" class="grid grid-cols-[84px_1fr] items-center gap-2.5">
                            <span class="text-[11.5px] font-medium text-[#334155]">{{ $bar['label'] }}</span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="h-3.5 rounded-full transition-all duration-300"
                                     style="width: calc((100% - 34px) * {{ $barPercent / 100 }}); min-width: 18px; background-color: {{ $bar['color'] }};"
                                     aria-hidden="true"></div>
                                <span class="text-[11.5px] font-bold text-[#132C46] tabular-nums shrink-0">{{ $bar['count'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Penyimpanan & Backup Sistem --}}
            <section id="penyimpanan-backup" class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <h2 class="text-[14px] font-bold text-[#132C46]">Penyimpanan &amp; Backup Sistem</h2>

                <div class="mt-4 flex items-center justify-between gap-2 text-[11.5px]">
                    <span class="text-[#334155]">{{ $storage['label'] }}</span>
                    <span class="font-bold text-[#132C46] tabular-nums">{{ $storage['used_label'] }}</span>
                </div>

                <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-[#E2E8F0]" role="progressbar" aria-valuenow="{{ $storage['percent'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="Penggunaan Object Storage">
                    <div class="h-full rounded-full bg-[#2B77C5]" style="width: {{ $storage['percent'] }}%;"></div>
                </div>

                <p class="mt-3.5 text-[11.5px] leading-relaxed text-[#64748B]">
                    {{ $storage['backup_note'] }}
                </p>
            </section>
        </div>
    </div>

    {{-- Modal Info Tambah Pengguna --}}
    <dialog id="add-user-dialog"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-[#E2E8F0] bg-white p-0 shadow-xl backdrop:bg-[#0F172A]/45">
        <div class="border-b border-[#E5EBF2] px-5 py-4 flex items-center justify-between">
            <h3 class="text-[14px] font-bold text-[#132C46]">Tambah Pengguna Baru</h3>
            <button type="button"
                    data-close-dialog
                    aria-label="Tutup dialog"
                    class="rounded-md p-1 text-[#64748B] hover:bg-slate-100 hover:text-[#132C46] cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="p-5 space-y-3 text-[12.5px] text-[#475569]">
            <p>
                Formulir pembuatan akun pengguna oleh Super Administrator akan terhubung ke modul <strong class="font-semibold text-[#132C46]">Manajemen Pengguna</strong>.
            </p>
            <p class="text-[11.5px] text-[#64748B]">
                Sementara ini, akun baru dapat didaftarkan melalui halaman registrasi pengguna.
            </p>
            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button"
                        data-close-dialog
                        class="rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50 cursor-pointer">
                    Tutup
                </button>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-[#2B77C5] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#2264A8]">
                    Buka Halaman Registrasi
                </a>
            </div>
        </div>
    </dialog>
@endsection

@push('scripts')
    <script>
        (function () {
            const dialog = document.getElementById('add-user-dialog');
            const openBtn = document.getElementById('open-add-user-dialog');

            if (openBtn && dialog && typeof dialog.showModal === 'function') {
                openBtn.addEventListener('click', () => dialog.showModal());
                dialog.querySelectorAll('[data-close-dialog]').forEach((btn) => {
                    btn.addEventListener('click', () => dialog.close());
                });
                dialog.addEventListener('click', (event) => {
                    if (event.target === dialog) {
                        dialog.close();
                    }
                });
            }
        })();
    </script>
@endpush
