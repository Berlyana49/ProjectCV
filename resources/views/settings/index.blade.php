@extends('layouts.workspace', [
    'activeNav' => 'settings',
    'displayName' => $displayName,
    'searchAction' => route('settings.index'),
    'searchPlaceholder' => 'Cari pengaturan akun, privasi, atau backup...',
    'searchValue' => $search,
])

@section('title', 'Pengaturan Akun & Preferensi — PortoCV')

@section('content')
    {{-- Page Heading & Save Button --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Pengaturan Akun &amp; Preferensi</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Kelola profil akun, preferensi bahasa, kebijakan privasi default, dan backup data portofolio.
            </p>
        </div>

        <button type="submit"
                form="settings-form"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-5 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2 cursor-pointer">
            Simpan Perubahan
        </button>
    </div>

    @if (session('status'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-medium text-emerald-900">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-medium text-red-900">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 2-Column Settings Layout --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[216px_1fr] items-start">
        {{-- Left Category Sidebar --}}
        <aside class="rounded-xl border border-[#E2E8F0] bg-white p-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="px-3 pb-3 text-[11px] font-bold uppercase tracking-[0.04em] text-[#64748B]">
                Kategori Pengaturan
            </p>
            <nav aria-label="Kategori Pengaturan" class="space-y-1 text-[12.5px]">
                <a href="{{ route('settings.index', ['tab' => 'profile']) }}"
                   class="block rounded-lg px-3 py-2.5 transition {{ $activeCategory === 'profile' ? 'bg-[#EBF2FA] font-bold text-[#1E4B7A]' : 'font-medium text-[#334155] hover:bg-slate-50' }}">
                    Profil &amp; Bahasa
                </a>
                <a href="{{ route('settings.index', ['tab' => 'security']) }}"
                   class="block rounded-lg px-3 py-2.5 transition {{ $activeCategory === 'security' ? 'bg-[#EBF2FA] font-bold text-[#1E4B7A]' : 'font-medium text-[#334155] hover:bg-slate-50' }}">
                    Keamanan &amp; Kata Sandi
                </a>
                <a href="#privasi-publikasi"
                   class="block rounded-lg px-3 py-2.5 transition {{ $activeCategory === 'privacy' ? 'bg-[#EBF2FA] font-bold text-[#1E4B7A]' : 'font-medium text-[#334155] hover:bg-slate-50' }}">
                    Privasi &amp; Publikasi
                </a>
                <a href="#backup-portabilitas"
                   class="block rounded-lg px-3 py-2.5 transition {{ $activeCategory === 'backup' ? 'bg-[#EBF2FA] font-bold text-[#1E4B7A]' : 'font-medium text-[#334155] hover:bg-slate-50' }}">
                    Backup &amp; Portabilitas
                </a>
            </nav>
        </aside>

        {{-- Right Stacked Cards --}}
        <div class="space-y-4">
            @if ($activeCategory === 'security')
                {{-- Security & Password Card --}}
                <section class="rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                    <h2 class="text-[14.5px] font-bold text-[#132C46]">Keamanan &amp; Kata Sandi</h2>
                    <p class="mt-1 text-[12px] text-[#64748B]">
                        Perbarui kata sandi akun secara berkala untuk menjaga keamanan data Master Portfolio Anda.
                    </p>

                    <form method="POST" action="{{ route('settings.password.update') }}" class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 max-w-2xl">
                        @csrf
                        @method('PUT')

                        <div class="sm:col-span-2">
                            <label for="current_password" class="block text-[11.5px] font-semibold text-[#1E293B]">
                                Kata Sandi Saat Ini
                            </label>
                            <input id="current_password"
                                   name="current_password"
                                   type="password"
                                   required
                                   class="mt-1.5 w-full rounded-lg border border-[#DCE3EC] bg-[#F8FAFC] px-3.5 py-2.5 text-[12.5px] text-[#132C46] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </div>

                        <div>
                            <label for="new_password" class="block text-[11.5px] font-semibold text-[#1E293B]">
                                Kata Sandi Baru
                            </label>
                            <input id="new_password"
                                   name="password"
                                   type="password"
                                   required
                                   class="mt-1.5 w-full rounded-lg border border-[#DCE3EC] bg-[#F8FAFC] px-3.5 py-2.5 text-[12.5px] text-[#132C46] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-[11.5px] font-semibold text-[#1E293B]">
                                Konfirmasi Kata Sandi Baru
                            </label>
                            <input id="password_confirmation"
                                   name="password_confirmation"
                                   type="password"
                                   required
                                   class="mt-1.5 w-full rounded-lg border border-[#DCE3EC] bg-[#F8FAFC] px-3.5 py-2.5 text-[12.5px] text-[#132C46] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </div>

                        <div class="sm:col-span-2 pt-1">
                            <button type="submit"
                                    class="inline-flex items-center rounded-lg bg-[#132C46] px-4 py-2 text-[12px] font-semibold text-white transition hover:bg-[#1D4065] cursor-pointer">
                                Perbarui Kata Sandi
                            </button>
                        </div>
                    </form>
                </section>
            @endif

            {{-- Form wrapping Profile & Privacy preference cards --}}
            <form id="settings-form" method="POST" action="{{ route('settings.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Card 1: Profil Akun & Lokalisasi --}}
                <section id="profil-bahasa" class="rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                    <h2 class="text-[14.5px] font-bold text-[#132C46]">Profil Akun &amp; Lokalisasi</h2>

                    <div class="mt-4 grid grid-cols-1 gap-x-5 gap-y-4 sm:grid-cols-2">
                        <div>
                            <label for="full_name" class="block text-[11.5px] font-medium text-[#64748B]">
                                Nama Lengkap &amp; Gelar
                            </label>
                            <input id="full_name"
                                   name="full_name"
                                   type="text"
                                   value="{{ old('full_name', $settings['full_name']) }}"
                                   class="mt-1.5 w-full rounded-lg border border-[#E2E8F0] bg-[#F5F7FA] px-3.5 py-2.5 text-[12.5px] font-medium text-[#132C46] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </div>

                        <div>
                            <label for="email" class="block text-[11.5px] font-medium text-[#64748B]">
                                Email Utama Akun
                            </label>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email', $settings['email']) }}"
                                   class="mt-1.5 w-full rounded-lg border border-[#E2E8F0] bg-[#F5F7FA] px-3.5 py-2.5 text-[12.5px] font-medium text-[#132C46] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        </div>

                        <div>
                            <label for="language" class="block text-[11.5px] font-medium text-[#64748B]">
                                Bahasa Antarmuka &amp; Judul Section
                            </label>
                            <select id="language"
                                    name="language"
                                    class="mt-1.5 w-full rounded-lg border border-[#E2E8F0] bg-[#F5F7FA] px-3.5 py-2.5 text-[12.5px] font-medium text-[#132C46] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                                <option value="id" @selected(old('language', $settings['language']) === 'id')>
                                    Bahasa Indonesia (Tersedia: Indonesia / English)
                                </option>
                                <option value="en" @selected(old('language', $settings['language']) === 'en')>
                                    English (Available: Indonesia / English)
                                </option>
                            </select>
                        </div>

                        <div>
                            <label for="paper_size" class="block text-[11.5px] font-medium text-[#64748B]">
                                Ukuran Kertas Default Ekspor PDF
                            </label>
                            <select id="paper_size"
                                    name="paper_size"
                                    class="mt-1.5 w-full rounded-lg border border-[#E2E8F0] bg-[#F5F7FA] px-3.5 py-2.5 text-[12.5px] font-medium text-[#132C46] focus:border-[#2B77C5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                                <option value="a4" @selected(old('paper_size', $settings['paper_size']) === 'a4')>
                                    A4 (210 × 297 mm) — Tanpa Watermark
                                </option>
                                <option value="letter" @selected(old('paper_size', $settings['paper_size']) === 'letter')>
                                    US Letter (216 × 279 mm) — Tanpa Watermark
                                </option>
                            </select>
                        </div>
                    </div>
                </section>

                {{-- Card 2: Kebijakan Privasi & Snapshot Default --}}
                <section id="privasi-publikasi" class="rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                    <h2 class="text-[14.5px] font-bold text-[#132C46]">Kebijakan Privasi &amp; Snapshot Default</h2>

                    @php
                        $policies = [
                            [
                                'name' => 'private_by_default',
                                'title' => 'Master Portfolio & Lampiran Privat secara Default',
                                'desc' => 'Data master dan file dokumen tidak dapat diakses publik kecuali dipilih secara eksplisit.',
                                'active' => (bool) ($settings['private_by_default'] ?? true),
                            ],
                            [
                                'name' => 'preserve_snapshot',
                                'title' => 'Pertahankan Snapshot CV Publik saat Master Diperbarui',
                                'desc' => 'Versi CV publik hanya berubah setelah Anda menekan republish secara eksplisit.',
                                'active' => (bool) ($settings['preserve_snapshot'] ?? true),
                            ],
                            [
                                'name' => 'allow_public_pdf',
                                'title' => 'Izinkan Unduh PDF pada Halaman Public CV',
                                'desc' => 'Pengunjung dengan tautan publik dapat mencetak atau mengunduh PDF tanpa login.',
                                'active' => (bool) ($settings['allow_public_pdf'] ?? true),
                            ],
                        ];
                    @endphp

                    <div class="mt-3 divide-y divide-[#EEF2F6]">
                        @foreach ($policies as $policy)
                            <div class="flex items-center justify-between gap-4 py-3.5 first:pt-2 last:pb-1">
                                <div>
                                    <p class="text-[12.5px] font-bold text-[#132C46]">{{ $policy['title'] }}</p>
                                    <p class="mt-0.5 text-[11.5px] text-[#64748B]">{{ $policy['desc'] }}</p>
                                </div>

                                <label class="inline-flex shrink-0 cursor-pointer items-center">
                                    <input type="checkbox"
                                           name="{{ $policy['name'] }}"
                                           value="1"
                                           class="sr-only policy-checkbox"
                                           @checked($policy['active'])>
                                    <span class="policy-pill inline-flex min-w-[56px] items-center justify-center rounded-md px-3 py-1 text-[11px] font-semibold transition {{ $policy['active'] ? 'bg-[#E2F5E9] text-[#15803D]' : 'bg-[#F1F5F9] text-[#64748B]' }}">
                                        {{ $policy['active'] ? 'Aktif' : 'Off' }}
                                    </span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </section>
            </form>

            {{-- Card 3: Backup & Portabilitas Data (JSON) --}}
            <section id="backup-portabilitas" class="rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <h2 class="text-[14.5px] font-bold text-[#132C46]">Backup &amp; Portabilitas Data (JSON)</h2>
                <p class="mt-1.5 text-[12px] text-[#64748B]">
                    Cadangkan seluruh {{ $recordCount }} record Master Portfolio dan konfigurasi CV Anda dalam format JSON terstruktur, atau pulihkan dari arsip backup sebelumnya.
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <a href="{{ route('settings.backup.export') }}"
                       class="inline-flex items-center gap-2 rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12px] font-semibold text-[#132C46] transition hover:bg-slate-50">
                        <svg class="h-4 w-4 text-[#475569]" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Ekspor JSON Backup</span>
                    </a>

                    <form method="POST" action="{{ route('settings.backup.restore') }}" enctype="multipart/form-data" id="restore-backup-form">
                        @csrf
                        <input type="file"
                               name="backup_file"
                               id="backup-file-input"
                               accept=".json,application/json"
                               class="hidden">
                        <button type="button"
                                id="trigger-restore-btn"
                                class="inline-flex items-center gap-2 rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12px] font-semibold text-[#132C46] transition hover:bg-slate-50 cursor-pointer">
                            <svg class="h-4 w-4 text-[#475569]" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                            <span>Pulihkan dari Backup</span>
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            document.querySelectorAll('.policy-checkbox').forEach((checkbox) => {
                checkbox.addEventListener('change', () => {
                    const pill = checkbox.nextElementSibling;
                    if (!pill) return;
                    if (checkbox.checked) {
                        pill.textContent = 'Aktif';
                        pill.className = 'policy-pill inline-flex min-w-[56px] items-center justify-center rounded-md px-3 py-1 text-[11px] font-semibold transition bg-[#E2F5E9] text-[#15803D]';
                    } else {
                        pill.textContent = 'Off';
                        pill.className = 'policy-pill inline-flex min-w-[56px] items-center justify-center rounded-md px-3 py-1 text-[11px] font-semibold transition bg-[#F1F5F9] text-[#64748B]';
                    }
                });
            });

            const restoreBtn = document.getElementById('trigger-restore-btn');
            const fileInput = document.getElementById('backup-file-input');
            const restoreForm = document.getElementById('restore-backup-form');

            if (restoreBtn && fileInput && restoreForm) {
                restoreBtn.addEventListener('click', () => fileInput.click());
                fileInput.addEventListener('change', () => {
                    if (fileInput.files && fileInput.files.length > 0) {
                        restoreForm.submit();
                    }
                });
            }
        })();
    </script>
@endpush
