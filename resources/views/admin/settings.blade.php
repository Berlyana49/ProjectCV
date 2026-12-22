@extends('layouts.admin', [
    'activeNav' => 'konfigurasi-sistem',
    'searchAction' => route('admin.settings'),
    'searchPlaceholder' => 'Cari pengaturan platform...',
    'searchValue' => $search,
])

@section('title', 'Konfigurasi Sistem — PortoCV Admin')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Konfigurasi Sistem</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Atur identitas platform, batas unggah lampiran, registrasi akun baru, dan standar ekspor PDF global.
            </p>
        </div>

        <button type="submit"
                form="admin-settings-form"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-5 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] cursor-pointer">
            Simpan Konfigurasi
        </button>
    </div>

    <form id="admin-settings-form" method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 gap-5 lg:grid-cols-2 items-start">
        @csrf
        @method('PUT')

        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
            <h2 class="text-[14px] font-bold text-[#132C46]">Identitas &amp; Standar Platform</h2>

            <div>
                <label for="platform_name" class="block text-xs font-semibold text-[#334155]">Nama Platform</label>
                <input id="platform_name" name="platform_name" type="text" required
                       value="{{ old('platform_name', $settings['platform_name']) }}"
                       class="mt-1.5 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] text-[#0F172A] focus:border-[#2B77C5] focus:outline-none">
            </div>

            <div>
                <label for="support_email" class="block text-xs font-semibold text-[#334155]">Email Dukungan</label>
                <input id="support_email" name="support_email" type="email" required
                       value="{{ old('support_email', $settings['support_email']) }}"
                       class="mt-1.5 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] text-[#0F172A] focus:border-[#2B77C5] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="default_paper_size" class="block text-xs font-semibold text-[#334155]">Ukuran Kertas Default</label>
                    <select id="default_paper_size" name="default_paper_size"
                            class="mt-1.5 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12.5px] text-[#0F172A] focus:border-[#2B77C5] focus:outline-none">
                        <option value="A4" @selected(old('default_paper_size', $settings['default_paper_size']) === 'A4')>A4 (210 × 297 mm)</option>
                        <option value="Letter" @selected(old('default_paper_size', $settings['default_paper_size']) === 'Letter')>Letter (8.5 × 11 in)</option>
                    </select>
                </div>

                <div>
                    <label for="max_upload_mb" class="block text-xs font-semibold text-[#334155]">Batas Unggah (MB)</label>
                    <input id="max_upload_mb" name="max_upload_mb" type="number" min="1" max="50" required
                           value="{{ old('max_upload_mb', $settings['max_upload_mb']) }}"
                           class="mt-1.5 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] text-[#0F172A] focus:border-[#2B77C5] focus:outline-none">
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
            <h2 class="text-[14px] font-bold text-[#132C46]">Kebijakan Akses &amp; Publikasi</h2>

            <label class="flex items-start gap-3 rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] p-3.5 cursor-pointer">
                <input type="checkbox" name="allow_registration" value="1"
                       @checked(old('allow_registration', $settings['allow_registration']))
                       class="mt-0.5 rounded border-[#CBD5E1]">
                <span>
                    <span class="block text-[12.5px] font-semibold text-[#132C46]">Izinkan Registrasi Pengguna Baru</span>
                    <span class="mt-0.5 block text-[11.5px] text-[#64748B]">Pengunjung dapat membuat akun Registered User melalui halaman /register.</span>
                </span>
            </label>

            <label class="flex items-start gap-3 rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] p-3.5 cursor-pointer">
                <input type="checkbox" name="allow_public_pdf" value="1"
                       @checked(old('allow_public_pdf', $settings['allow_public_pdf']))
                       class="mt-0.5 rounded border-[#CBD5E1]">
                <span>
                    <span class="block text-[12.5px] font-semibold text-[#132C46]">Izinkan Unduh PDF pada Tautan Publik</span>
                    <span class="mt-0.5 block text-[11.5px] text-[#64748B]">Public Visitor dapat mengunduh snapshot PDF resmi dari /cv/{slug}.</span>
                </span>
            </label>

            <label class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-3.5 cursor-pointer">
                <input type="checkbox" name="maintenance_mode" value="1"
                       @checked(old('maintenance_mode', $settings['maintenance_mode']))
                       class="mt-0.5 rounded border-amber-300">
                <span>
                    <span class="block text-[12.5px] font-semibold text-amber-800">Mode Pemeliharaan Terjadwal</span>
                    <span class="mt-0.5 block text-[11.5px] text-amber-700">Menampilkan pemberitahuan pemeliharaan sementara pada panel pengguna.</span>
                </span>
            </label>
        </section>
    </form>
@endsection
