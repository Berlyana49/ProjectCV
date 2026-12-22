@extends('layouts.workspace', [
    'activeNav' => 'published-cvs',
    'searchAction' => route('published-cvs.index'),
    'searchPlaceholder' => 'Cari CV publik, template, atau tautan...',
    'searchValue' => $search,
])

@section('title', 'Published CVs — PortoCV')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Published CVs</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Daftar versi CV yang secara eksplisit dibagikan melalui tautan publik untuk Public Visitor.
            </p>
        </div>

        <a href="{{ route('cv.my-cvs') }}"
           class="inline-flex shrink-0 items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2.5 text-[12.5px] font-semibold text-[#132C46] transition hover:bg-slate-50">
            Kelola Semua di My CVs
        </a>
    </div>

    <section aria-label="Ringkasan Publikasi" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Total CV Published</p>
            <p id="pub-stat-total" class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ count($publishedCvs) }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Aktif dibagikan</p>
        </div>
        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Tautan Publik Aktif</p>
            <p id="pub-stat-links" class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ count($publishedCvs) }}</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Dapat diakses tanpa login</p>
        </div>
        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Perlu Republish</p>
            <p id="pub-stat-pending" class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">0</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Draft berbeda dari publik</p>
        </div>
        <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <p class="text-[11.5px] font-medium text-[#64748B]">Akses Publik</p>
            <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#15803D]">Read-only</p>
            <p class="mt-2 text-[11px] text-[#64748B]">Terpisah dari draft privat</p>
        </div>
    </section>

    <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-[14px] font-bold text-[#132C46]">Daftar Tautan Publik Aktif</h2>
            <p class="text-[11.5px] text-[#64748B]">Hanya snapshot yang sudah dipublikasikan yang tampil di halaman pengunjung.</p>
        </div>

        <div id="published-cvs-list" class="space-y-3">
            @foreach ($publishedCvs as $cv)
                <article class="flex flex-col gap-3 rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-[13.5px] font-bold text-[#132C46]">{{ $cv['title'] }}</h3>
                            <span class="rounded-md bg-[#E3F5EB] px-2.5 py-0.5 text-[11px] font-semibold text-[#15803D]">Published · {{ $cv['version'] }}</span>
                        </div>
                        <p class="mt-1 text-[12px] text-[#64748B]">{{ $cv['headline'] }} · Template {{ $cv['template_name'] }}</p>
                        <p class="mt-1 text-[11.5px] text-[#2B77C5]">{{ $cv['public_url'] }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('cv.public', ['slug' => $cv['public_slug']]) }}" target="_blank" rel="noopener noreferrer"
                           class="rounded-lg bg-[#2B77C5] px-3.5 py-2 text-[12px] font-semibold text-white hover:bg-[#2264A8]">
                            Buka Publik ↗
                        </a>
                        <a href="{{ route('cv.public.pdf', ['slug' => $cv['public_slug']]) }}"
                           class="rounded-lg border border-[#CBD5E1] bg-white px-3.5 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50">
                            Unduh PDF
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <div id="pub-toast" role="status" class="pointer-events-none fixed bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-lg bg-[#132C46] px-4 py-2.5 text-xs font-medium text-white shadow-lg opacity-0 transition-opacity"></div>
@endsection

@push('scripts')
    @include('cv.partials.cv-storage-script')
    <script>
        (function () {
            const store = window.CvStorage;
            const listEl = document.getElementById('published-cvs-list');
            const searchInput = document.getElementById('workspace-search');
            const dummyPublished = {{ \Illuminate\Support\Js::from($publishedCvs) }};
            const basePublicUrl = {{ \Illuminate\Support\Js::from(url('/cv')) }};
            const basePreviewUrl = {{ \Illuminate\Support\Js::from(url('/cv/preview')) }};
            const baseBuilderUrl = {{ \Illuminate\Support\Js::from(url('/cv/builder')) }};
            const basePdfUrl = {{ \Illuminate\Support\Js::from(url('/cv/public')) }};

            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            function toast(msg) {
                const el = document.getElementById('pub-toast');
                if (!el) return;
                el.textContent = msg;
                el.classList.remove('opacity-0');
                clearTimeout(window.__pubToastTimer);
                window.__pubToastTimer = setTimeout(() => el.classList.add('opacity-0'), 2200);
            }

            function render() {
                const hidden = new Set(store.readHiddenDummies());
                const overrides = store.readDummyOverrides();
                const savedPublished = store.readList()
                    .filter((item) => item.status === 'Published')
                    .map((item) => ({
                        id: item.id,
                        is_dummy: false,
                        title: item.title,
                        headline: item.headline,
                        template: item.template,
                        template_name: store.templateLabel(item.template),
                        version: item.version,
                        slug: item.slug || store.slugify(item.title),
                        display_url: `portocv.id/cv/${item.slug || store.slugify(item.title)}`,
                        open_url: `${basePreviewUrl}/${encodeURIComponent(item.template)}?id=${encodeURIComponent(item.id)}&mode=published&previewKey=${encodeURIComponent(store.ACTIVE_DRAFT_KEY)}`,
                        edit_url: `${baseBuilderUrl}?resume=1&id=${encodeURIComponent(item.id)}`,
                        pdf_url: `${basePreviewUrl}/${encodeURIComponent(item.template)}?id=${encodeURIComponent(item.id)}&mode=published&print=1`,
                        unpublished: store.hasUnpublishedChanges(item),
                    }));

                const samplePublished = dummyPublished
                    .filter((cv) => !hidden.has(String(cv.id)))
                    .map((cv) => {
                        const ov = overrides[String(cv.id)] || {};
                        const effectiveStatus = store.normalizeStatus(ov.status || cv.status);
                        return { ...cv, title: ov.title || cv.title, effectiveStatus };
                    })
                    .filter((cv) => cv.effectiveStatus === 'Published')
                    .map((cv) => ({
                        id: String(cv.id),
                        is_dummy: true,
                        title: cv.title,
                        headline: cv.headline,
                        template: cv.template_slug,
                        template_name: cv.template_name,
                        version: cv.version,
                        slug: cv.public_slug,
                        display_url: cv.public_url,
                        open_url: `${basePublicUrl}/${encodeURIComponent(cv.public_slug)}`,
                        edit_url: `${baseBuilderUrl}?cv=${encodeURIComponent(cv.id)}`,
                        pdf_url: `${basePdfUrl}/${encodeURIComponent(cv.public_slug)}/pdf`,
                        unpublished: false,
                    }));

                const all = [...savedPublished, ...samplePublished];
                const pendingCount = all.filter((i) => i.unpublished).length;

                document.getElementById('pub-stat-total').textContent = String(all.length);
                document.getElementById('pub-stat-links').textContent = String(all.length);
                document.getElementById('pub-stat-pending').textContent = String(pendingCount);

                const query = (searchInput?.value || '').trim().toLowerCase();
                const visible = all.filter((item) => {
                    if (!query) return true;
                    return [item.title, item.headline, item.template_name, item.display_url, item.version].join(' ').toLowerCase().includes(query);
                });

                if (visible.length === 0) {
                    listEl.innerHTML = `<div class="rounded-lg border border-dashed border-[#CBD5E1] px-4 py-8 text-center text-[12px] text-[#64748B]">Tidak ada CV yang dipublikasikan untuk kata kunci tersebut.</div>`;
                    return;
                }

                listEl.innerHTML = visible.map((item) => `
                    <article class="flex flex-col gap-3 rounded-lg border border-[#E5EBF2] bg-[#FAFBFD] p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-[13.5px] font-bold text-[#132C46]">${esc(item.title)}</h3>
                                <span class="rounded-md bg-[#E3F5EB] px-2.5 py-0.5 text-[11px] font-semibold text-[#15803D]">Published · ${esc(item.version)}</span>
                                ${item.unpublished ? '<span class="rounded-md border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-800">Ada perubahan belum dipublikasikan</span>' : ''}
                            </div>
                            <p class="mt-1 text-[12px] text-[#64748B]">${esc(item.headline)} · Template ${esc(item.template_name)}</p>
                            <p class="mt-1 text-[11.5px] text-[#2B77C5]">${esc(item.display_url)}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <button type="button" data-copy-url="${esc(window.location.origin + (item.is_dummy ? '/cv/' + item.slug : '/cv/preview/' + item.template + '?id=' + item.id + '&mode=published'))}"
                                    class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50 cursor-pointer">
                                Salin Tautan
                            </button>
                            <a href="${item.open_url}" target="_blank" rel="noopener noreferrer"
                               class="rounded-lg bg-[#2B77C5] px-3 py-2 text-[12px] font-semibold text-white hover:bg-[#2264A8]">
                                Buka Publik ↗
                            </a>
                            <a href="${item.edit_url}"
                               class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50">
                                Edit
                            </a>
                            <a href="${item.pdf_url}"
                               class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50">
                                PDF
                            </a>
                            <button type="button" data-unpublish="${esc(item.id)}" data-dummy="${item.is_dummy ? '1' : '0'}"
                                    class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[12px] font-semibold text-amber-800 hover:bg-amber-100 cursor-pointer">
                                Unpublish
                            </button>
                        </div>
                    </article>`).join('');
            }

            listEl?.addEventListener('click', (event) => {
                const copyBtn = event.target.closest('button[data-copy-url]');
                if (copyBtn) {
                    navigator.clipboard?.writeText(copyBtn.dataset.copyUrl).catch(() => {});
                    toast('Tautan publik CV berhasil disalin.');
                    return;
                }
                const unpubBtn = event.target.closest('button[data-unpublish]');
                if (unpubBtn) {
                    if (unpubBtn.dataset.dummy === '1') {
                        store.writeDummyOverride(unpubBtn.dataset.unpublish, { status: 'Draft', updated_at: new Date().toISOString() });
                    } else {
                        store.unpublishItem(unpubBtn.dataset.unpublish);
                    }
                    toast('CV berhasil di-unpublish dan dikembalikan ke Draft.');
                    render();
                }
            });

            searchInput?.addEventListener('input', render);
            window.addEventListener('storage', (e) => {
                if (e.key === store.LIST_KEY || e.key === store.HIDDEN_DUMMY_KEY || e.key === store.DUMMY_OVERRIDES_KEY) render();
            });
            render();
        })();
    </script>
@endpush
