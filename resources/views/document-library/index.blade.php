@extends('layouts.workspace', [
    'activeNav' => 'document-library',
    'displayName' => $profile?->formatted_name ?: ($isPreviewSample ? 'Ir. Asep Surahmat, M.Kom.' : ($user->name ?? 'Registered User')),
    'searchAction' => route('document-library.index'),
    'searchPlaceholder' => 'Cari sertifikat, ijazah, surat tugas, atau HKI...',
    'searchValue' => $search,
])

@section('title', 'Document Library — PortoCV')

@section('search_hidden_inputs')
    @if ($activeTab !== 'all')
        <input type="hidden" name="type" value="{{ $activeTab }}">
    @endif
@endsection

@section('content')
    {{-- Page Heading & Upload CTA --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Document Library</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Penyimpanan privat untuk sertifikat, ijazah, surat tugas, bukti publikasi, HKI, dan lampiran portofolio.
            </p>
        </div>

        <button type="button"
                id="open-upload-dialog"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-[#2B77C5] px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2 cursor-pointer">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
            </svg>
            <span>Unggah Dokumen</span>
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

    {{-- 4 Summary KPI Cards --}}
    <section aria-label="Ringkasan Dokumen" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Total Dokumen</p>
            <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46]">{{ $stats['total'] }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Terhubung ke record portofolio</p>
        </div>

        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Status Privat (Default)</p>
            <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46]">{{ $stats['private'] }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Hanya dapat diakses pemilik akun</p>
        </div>

        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Dibagikan Eksplisit</p>
            <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46]">{{ $stats['public'] }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Tampil pada Public CV terpilih</p>
        </div>

        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Kapasitas Terpakai</p>
            <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46]">{{ $stats['used_capacity'] }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Dari kuota 2 GB (S3 Storage)</p>
        </div>
    </section>

    {{-- Filter Tabs + Document Table --}}
    <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter kategori dokumen">
                @foreach ($tabs as $slug => $label)
                    @php
                        $isActive = $activeTab === $slug;
                        $tabUrl = route('document-library.index', array_filter([
                            'type' => $slug !== 'all' ? $slug : null,
                            'q' => $search !== '' ? $search : null,
                        ]));
                    @endphp
                    <a href="{{ $tabUrl }}"
                       class="inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition {{ $isActive ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                        {{ $label }}@if ($slug === 'all') ({{ $stats['total'] }})@endif
                    </a>
                @endforeach
            </div>

            <p class="text-[11px] text-[#64748B]">
                Format didukung: PDF, PNG, JPG (maks. 10 MB)
            </p>
        </div>

        <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
            <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                    <tr>
                        <th scope="col" class="px-5 py-3">Nama Dokumen &amp; Relasi Record</th>
                        <th scope="col" class="px-4 py-3">Kategori</th>
                        <th scope="col" class="px-4 py-3">Ukuran</th>
                        <th scope="col" class="px-4 py-3 text-center">Akses Privasi</th>
                        <th scope="col" class="px-4 py-3">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                    @forelse ($documents as $row)
                        @php($attachment = $row['model'])
                        <tr class="transition hover:bg-[#F8FAFC]">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#132C46]">{{ $row['file_name'] }}</p>
                                <p class="mt-0.5 text-[11px] text-[#64748B]">{{ $row['meta_label'] }}</p>
                            </td>
                            <td class="px-4 py-4 text-[#334155]">{{ $row['type_label'] }}</td>
                            <td class="px-4 py-4 text-[#334155] tabular-nums">{{ $row['size_label'] }}</td>
                            <td class="px-4 py-4 text-center">
                                @if ($attachment)
                                    <form method="POST" action="{{ route('master-portfolio.attachments.visibility', $attachment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                title="Klik untuk mengubah status privasi dokumen"
                                                class="inline-flex min-w-[78px] items-center justify-center rounded-md px-2.5 py-1 text-[11px] font-semibold transition cursor-pointer {{ $row['is_public'] ? 'bg-[#E8F1FD] text-[#2B77C5] hover:bg-blue-100' : 'bg-[#F1F5F9] text-[#334155] hover:bg-slate-200' }}">
                                            {{ $row['is_public'] ? 'Dibagikan' : 'Privat' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex min-w-[78px] items-center justify-center rounded-md px-2.5 py-1 text-[11px] font-semibold {{ $row['is_public'] ? 'bg-[#E8F1FD] text-[#2B77C5]' : 'bg-[#F1F5F9] text-[#334155]' }}">
                                        {{ $row['is_public'] ? 'Dibagikan' : 'Privat' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-[12px] font-semibold">
                                @if ($attachment)
                                    <a href="{{ route('master-portfolio.attachments.show', $attachment) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-[#2B77C5] hover:underline">
                                        Lihat
                                    </a>
                                    <span class="mx-1 text-[#94A3B8]">·</span>
                                    <a href="{{ route('master-portfolio.attachments.show', $attachment) }}"
                                       download="{{ $row['file_name'] }}"
                                       class="text-[#2B77C5] hover:underline">
                                        Unduh
                                    </a>
                                @else
                                    <a href="{{ route('cv.public', ['slug' => 'asep-surahmat-trainer']) }}"
                                       class="text-[#2B77C5] hover:underline">
                                        Lihat
                                    </a>
                                    <span class="mx-1 text-[#94A3B8]">·</span>
                                    <button type="button"
                                            data-sample-download="{{ $row['file_name'] }}"
                                            class="text-[#2B77C5] hover:underline cursor-pointer">
                                        Unduh
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-xs text-[#64748B]">
                                Belum ada dokumen yang sesuai filter saat ini. Klik <strong>Unggah Dokumen</strong> untuk menambahkan lampiran portofolio baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Attachment Privacy Policy Notice --}}
    <div class="rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-5 py-3.5">
        <p class="border-l-[3px] border-[#132C46] pl-3 text-[12px] text-[#1E3A5F]">
            <strong class="font-semibold">Kebijakan Lampiran:</strong>
            Seluruh dokumen bersifat privat secara default. Publikasi CV tidak otomatis mempublikasikan lampiran terkait kecuali Anda memilihnya secara eksplisit.
        </p>
    </div>

    {{-- Upload Document Modal --}}
    <dialog id="upload-document-dialog"
            class="m-auto w-full max-w-lg rounded-2xl border border-[#E2E8F0] bg-white p-0 shadow-xl backdrop:bg-slate-900/40">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] px-5 py-4">
            <h2 class="text-sm font-bold text-[#132C46]">Unggah Dokumen ke Document Library</h2>
            <button type="button" id="close-upload-dialog" class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-700 cursor-pointer" aria-label="Tutup">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('document-library.store') }}" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf

            <div>
                <label for="portofolio_item_id" class="block text-xs font-semibold text-[#132C46]">
                    Relasi Record Portofolio
                </label>
                @if ($portfolioItems->isNotEmpty())
                    <select id="portofolio_item_id"
                            name="portofolio_item_id"
                            required
                            class="mt-1.5 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-xs text-[#0F172A] focus:border-[#2B77C5] focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
                        @foreach ($portfolioItems as $item)
                            <option value="{{ $item->id }}">
                                [{{ $item->category?->name ?? 'Portofolio' }}] {{ $item->title }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <p class="mt-1.5 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                        Anda belum memiliki record portofolio. Silakan tambah record terlebih dahulu di
                        <a href="{{ route('master-portfolio.index') }}" class="font-semibold underline">Master Portfolio</a>.
                    </p>
                @endif
            </div>

            <div>
                <label for="doc-title" class="block text-xs font-semibold text-[#132C46]">
                    Judul Dokumen <span class="font-normal text-[#64748B]">(opsional)</span>
                </label>
                <input id="doc-title"
                       name="title"
                       type="text"
                       placeholder="Contoh: Sertifikat COBIT 2019 ISACA"
                       class="mt-1.5 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-xs text-[#0F172A] focus:border-[#2B77C5] focus:outline-none focus:ring-2 focus:ring-[#2B77C5]/20">
            </div>

            <div>
                <label for="doc-file" class="block text-xs font-semibold text-[#132C46]">
                    Pilih File (PDF, PNG, JPG · maks. 10 MB)
                </label>
                <input id="doc-file"
                       name="document"
                       type="file"
                       accept=".pdf,.png,.jpg,.jpeg"
                       required
                       class="mt-1.5 block w-full text-xs text-[#475569] file:mr-3 file:rounded-lg file:border-0 file:bg-[#EBF2FA] file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#1E3A5F] hover:file:bg-blue-100">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button"
                        id="cancel-upload-dialog"
                        class="rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-xs font-semibold text-[#334155] hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        @disabled($portfolioItems->isEmpty())
                        class="rounded-lg bg-[#2B77C5] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2264A8] disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer">
                    Simpan Dokumen
                </button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script>
        (function () {
            const dialog = document.getElementById('upload-document-dialog');
            const openBtn = document.getElementById('open-upload-dialog');
            const closeBtn = document.getElementById('close-upload-dialog');
            const cancelBtn = document.getElementById('cancel-upload-dialog');

            if (dialog && openBtn) {
                openBtn.addEventListener('click', () => dialog.showModal());
            }
            if (dialog && closeBtn) {
                closeBtn.addEventListener('click', () => dialog.close());
            }
            if (dialog && cancelBtn) {
                cancelBtn.addEventListener('click', () => dialog.close());
            }

            document.querySelectorAll('[data-sample-download]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const name = btn.getAttribute('data-sample-download');
                    alert(`Mode pratinjau: dokumen "${name}" akan diunduh setelah file asli diunggah ke Master Portfolio.`);
                });
            });
        })();
    </script>
@endpush
