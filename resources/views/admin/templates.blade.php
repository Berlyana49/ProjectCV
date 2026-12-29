@extends('layouts.admin', [
    'activeNav' => 'master-template-cv',
    'searchAction' => route('admin.templates'),
    'searchPlaceholder' => 'Cari nama template, kode T1–T10, atau layout...',
    'searchValue' => $search,
])

@section('title', 'Master Template CV — PortoCV Admin')

@push('styles')
    @include('cv.partials.live-preview-styles')
    <style>
        .admin-tpl-thumb .pv-sheet {
            font-size: 1.68cqw;
            pointer-events: none;
            user-select: none;
            border: 0;
            box-shadow: none;
        }
    </style>
@endpush

@section('search_hidden_inputs')
    @if ($statusFilter !== 'all')
        <input type="hidden" name="status" value="{{ $statusFilter }}">
    @endif
    @if ($layoutFilter !== 'all')
        <input type="hidden" name="layout" value="{{ $layoutFilter }}">
    @endif
@endsection

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Master Template CV</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Kelola status aktif/nonaktif dan konfigurasi default {{ count($templates) }} master template CV (T1 – T{{ count($templates) }}) di seluruh platform.
            </p>
        </div>

        <a href="{{ route('dashboard.super-admin') }}"
           class="inline-flex shrink-0 items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12.5px] font-semibold text-[#132C46] transition hover:bg-slate-50">
            ← Dashboard Admin
        </a>
    </div>

    <section aria-label="Statistik Template CV" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <p class="text-[11.5px] font-medium text-[#64748B]">{{ $stat['label'] }}</p>
                <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $stat['value'] }}</p>
                <p class="mt-2 text-[11px] text-[#64748B]">{{ $stat['caption'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-3 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                @foreach (['all' => 'Semua Status', 'active' => 'Aktif', 'inactive' => 'Nonaktif'] as $key => $label)
                    <a href="{{ route('admin.templates', array_filter(['status' => $key !== 'all' ? $key : null, 'layout' => $layoutFilter !== 'all' ? $layoutFilter : null, 'q' => $search !== '' ? $search : null])) }}"
                       class="rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition {{ $statusFilter === $key ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach (['all' => 'Semua Layout', '1-kolom' => '1 Kolom', '2-kolom' => '2 Kolom'] as $key => $label)
                    <a href="{{ route('admin.templates', array_filter(['layout' => $key !== 'all' ? $key : null, 'status' => $statusFilter !== 'all' ? $statusFilter : null, 'q' => $search !== '' ? $search : null])) }}"
                       class="rounded-md px-3 py-1.5 text-[11.5px] font-semibold transition {{ $layoutFilter === $key ? 'bg-[#EBF2FA] text-[#1E3A5F]' : 'border border-[#E2E8F0] bg-white text-[#475569] hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($templates as $tpl)
            <article class="flex flex-col overflow-hidden rounded-xl border border-[#E2E8F0] bg-white shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <div class="border-b border-[#E5EBF2] bg-[#F5F7FA] p-4">
                    <div class="admin-tpl-thumb pv-wrap mx-auto max-w-[270px] overflow-hidden rounded-sm border border-[#E2E8F0] bg-white shadow-sm">
                        <div class="pv-sheet pv-t-{{ $tpl['slug'] }}" data-admin-tpl-preview="{{ $tpl['slug'] }}"></div>
                    </div>
                </div>

                <div class="flex flex-1 flex-col justify-between p-4 space-y-3">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <span class="inline-flex rounded-md bg-[#EBF2FA] px-2 py-0.5 text-[11px] font-bold text-[#1E3A5F]">{{ $tpl['code'] }}</span>
                                <span class="rounded-md bg-[#EEF2F6] px-2 py-0.5 text-[11px] font-medium text-[#475569]">{{ $tpl['layout_label'] }}</span>
                            </div>
                            @if ($tpl['is_active'])
                                <span class="inline-flex rounded-md bg-[#E3F5EB] px-2.5 py-0.5 text-[11px] font-semibold text-[#15803D]">Aktif</span>
                            @else
                                <span class="inline-flex rounded-md bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700">Nonaktif</span>
                            @endif
                        </div>

                        <h2 class="mt-2.5 text-[15px] font-bold text-[#132C46]">{{ $tpl['code'] }} - {{ $tpl['name'] }}</h2>
                        <p class="mt-1 text-[12px] leading-relaxed text-[#64748B]">{{ $tpl['description'] }}</p>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] px-3 py-2 text-[11px] text-[#475569]">
                            <span>Pemakaian: <strong class="text-[#132C46] tabular-nums">{{ $tpl['usage_count'] }} CV</strong></span>
                            <span>Kertas: <strong class="text-[#132C46]">{{ $tpl['default_paper'] }}</strong></span>
                            <span class="inline-flex items-center gap-1">
                                Aksen:
                                <span class="inline-block h-3 w-3 rounded-full border border-[#CBD5E1]" style="background-color: {{ $tpl['default_accent'] }};"></span>
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 border-t border-[#E5EBF2] pt-3">
                        <form method="POST" action="{{ route('admin.templates.toggle', ['slug' => $tpl['slug']]) }}" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full rounded-lg px-3 py-2 text-[12px] font-semibold transition cursor-pointer {{ $tpl['is_active'] ? 'border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-[#2B77C5] text-white hover:bg-[#2264A8]' }}">
                                {{ $tpl['is_active'] ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        <button type="button"
                                data-edit-tpl="{{ $tpl['slug'] }}"
                                data-tpl-title="{{ $tpl['code'] }} - {{ $tpl['name'] }}"
                                data-tpl-desc="{{ $tpl['description'] }}"
                                data-tpl-paper="{{ $tpl['default_paper'] }}"
                                data-tpl-accent="{{ $tpl['default_accent'] }}"
                                data-tpl-action="{{ route('admin.templates.update', ['slug' => $tpl['slug']]) }}"
                                class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50 cursor-pointer">
                            Atur
                        </button>

                        <a href="{{ route('admin.templates.preview', ['template' => $tpl['slug']]) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50">
                            Preview A4
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-[#CBD5E1] bg-white p-10 text-center text-[12.5px] text-[#64748B]" style="grid-column: 1 / -1;">
                Tidak ada master template yang cocok dengan filter atau pencarian.
            </div>
        @endforelse
    </div>

    <dialog id="admin-tpl-settings-dialog"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-[#E2E8F0] bg-white p-0 shadow-xl backdrop:bg-[#0F172A]/45">
        <div class="border-b border-[#E5EBF2] px-5 py-4 flex items-center justify-between">
            <h3 id="tpl-dialog-title" class="text-[14px] font-bold text-[#132C46]">Atur Master Template</h3>
            <button type="button" data-close-tpl-dialog class="rounded-md p-1 text-[#64748B] hover:bg-slate-100 cursor-pointer">Tutup</button>
        </div>
        <form id="tpl-dialog-form" method="POST" action="#" class="p-5 space-y-3.5 text-[12.5px]">
            @csrf
            @method('PUT')
            <div>
                <label for="tpl-dialog-desc" class="block text-xs font-semibold text-[#334155]">Deskripsi Template</label>
                <textarea id="tpl-dialog-desc" name="description" rows="3" required maxlength="280"
                          class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="tpl-dialog-paper" class="block text-xs font-semibold text-[#334155]">Kertas Default</label>
                    <select id="tpl-dialog-paper" name="default_paper"
                            class="mt-1 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none">
                        <option value="A4">A4 (210 × 297 mm)</option>
                        <option value="Letter">Letter (8.5 × 11 in)</option>
                    </select>
                </div>
                <div>
                    <label for="tpl-dialog-accent" class="block text-xs font-semibold text-[#334155]">Warna Aksen Default</label>
                    <input id="tpl-dialog-accent" name="default_accent" type="color"
                           class="mt-1 h-10 w-full rounded-lg border border-[#CBD5E1] bg-white px-1 py-1 cursor-pointer">
                </div>
            </div>
            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" data-close-tpl-dialog
                        class="rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-lg bg-[#2B77C5] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#2264A8] cursor-pointer">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script>
        (function () {
            const templates = {{ \Illuminate\Support\Js::from($templates) }};
            templates.forEach(function (tpl) {
                const el = document.querySelector(`[data-admin-tpl-preview="${tpl.slug}"]`);
                if (el && window.CvPreviewRenderer) {
                    const state = JSON.parse(JSON.stringify(tpl.preview_state || {}));
                    state.style = { ...(state.style || {}), accent: tpl.default_accent || '#2B77C5' };
                    window.CvPreviewRenderer.renderInto(el, state);
                }
            });

            const dialog = document.getElementById('admin-tpl-settings-dialog');
            const form = document.getElementById('tpl-dialog-form');
            const titleEl = document.getElementById('tpl-dialog-title');
            const descEl = document.getElementById('tpl-dialog-desc');
            const paperEl = document.getElementById('tpl-dialog-paper');
            const accentEl = document.getElementById('tpl-dialog-accent');

            document.querySelectorAll('[data-edit-tpl]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (!dialog || !form) return;
                    form.action = btn.dataset.tplAction || '#';
                    if (titleEl) titleEl.textContent = `Atur ${btn.dataset.tplTitle || 'Template'}`;
                    if (descEl) descEl.value = btn.dataset.tplDesc || '';
                    if (paperEl) paperEl.value = btn.dataset.tplPaper || 'A4';
                    if (accentEl) accentEl.value = btn.dataset.tplAccent || '#2B77C5';
                    if (typeof dialog.showModal === 'function') dialog.showModal();
                });
            });

            dialog?.querySelectorAll('[data-close-tpl-dialog]').forEach((btn) => {
                btn.addEventListener('click', () => dialog.close());
            });
            dialog?.addEventListener('click', (e) => {
                if (e.target === dialog) dialog.close();
            });
        })();
    </script>
@endpush
