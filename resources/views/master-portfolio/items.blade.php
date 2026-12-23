@extends('layouts.master-portfolio')

@section('title', "Master Portfolio · {$definition['name']} | PortoCV")

@section('mp_header_action')
    @if ($drawerMode === 'edit')
        <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'create' => 1] + $filters)) }}"
           class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2">
            + Tambah Record
        </a>
    @else
        <button type="button"
                id="open-create-drawer-btn"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] focus-visible:ring-offset-2 cursor-pointer">
            + Tambah Record
        </button>
    @endif
@endsection

@section('full_workspace')
    @php
        $totalCount = $activeCount + $archivedCount;
        $hasActiveFilters = $filters['q'] !== ''
            || $filters['year'] !== null
            || $filters['tag'] !== ''
            || $filters['featured']
            || $filters['status'] !== 'active'
            || $filters['sort'] !== 'featured_latest';

        $sortLabel = match ($filters['sort']) {
            'newest' => 'Terbaru',
            'oldest' => 'Terlama',
            'title_asc' => 'Judul (A–Z)',
            default => 'Unggulan & Terbaru',
        };
    @endphp

    @if ($isLocalPreviewUser)
        <div class="flex items-start gap-2.5 rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-4 py-2.5 text-[11.5px] text-[#1E3A5F]">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#2B77C5]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
            </svg>
            <p>
                <strong>Mode Pratinjau Lokal:</strong> Menggunakan akun demo <span class="font-semibold">{{ $user->email }}</span> hingga modul Login digabungkan.
            </p>
        </div>
    @endif

    @if (session('status'))
        <div id="status-banner"
             role="status"
             aria-live="polite"
             class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[12px] font-medium text-emerald-900">
            <div class="flex items-center gap-2">
                <svg class="h-4 w-4 shrink-0 text-[#15803D]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
            <button type="button"
                    onclick="this.closest('#status-banner').remove()"
                    aria-label="Tutup notifikasi"
                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-md text-emerald-800 hover:bg-emerald-100 cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    {{-- Top Tag Filter Pill Bar Card --}}
    <section class="rounded-xl border border-[#E2E8F0] bg-white px-4 py-3 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter tag klasifikasi">
                @php
                    $isAllTagActive = $filters['tag'] === '';
                    $allTagUrl = route('master-portfolio.category', array_filter([
                        'category' => $activeSubmoduleSlug,
                        'q' => $filters['q'],
                        'year' => $filters['year'],
                        'status' => $filters['status'] !== 'active' ? $filters['status'] : null,
                        'featured' => $filters['featured'] ? '1' : null,
                        'sort' => $filters['sort'] !== 'featured_latest' ? $filters['sort'] : null,
                    ]));
                @endphp
                <a href="{{ $allTagUrl }}"
                   class="inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition {{ $isAllTagActive ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                    Semua ({{ $totalCount }})
                </a>

                @foreach ($availableTags as $tag)
                    @php
                        $isTagActive = mb_strtolower($filters['tag']) === mb_strtolower($tag);
                        $tagUrl = route('master-portfolio.category', array_filter([
                            'category' => $activeSubmoduleSlug,
                            'q' => $filters['q'],
                            'year' => $filters['year'],
                            'status' => $filters['status'] !== 'active' ? $filters['status'] : null,
                            'featured' => $filters['featured'] ? '1' : null,
                            'sort' => $filters['sort'] !== 'featured_latest' ? $filters['sort'] : null,
                            'tag' => $isTagActive ? null : $tag,
                        ]));
                    @endphp
                    <a href="{{ $tagUrl }}"
                       class="inline-flex items-center rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition whitespace-nowrap {{ $isTagActive ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                        {{ $tag }}
                    </a>
                @endforeach

                @if ($hasActiveFilters)
                    <a href="{{ route('master-portfolio.category', ['category' => $activeSubmoduleSlug]) }}"
                       class="inline-flex items-center rounded-md px-2.5 py-1.5 text-[11.5px] font-semibold text-[#DC2626] hover:bg-red-50 transition whitespace-nowrap">
                        Reset
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-1.5 text-[11.5px] text-[#64748B] whitespace-nowrap tabular-nums">
                <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'status' => 'active', 'tag' => $filters['tag'], 'q' => $filters['q']])) }}"
                   class="transition hover:text-[#132C46] {{ $filters['status'] === 'active' ? 'font-semibold text-[#132C46]' : '' }}">
                    Aktif ({{ $activeCount }})
                </a>
                <span aria-hidden="true">·</span>
                <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'status' => 'archived', 'tag' => $filters['tag'], 'q' => $filters['q']])) }}"
                   class="transition hover:text-[#132C46] {{ $filters['status'] === 'archived' ? 'font-semibold text-[#132C46]' : '' }}">
                    Arsip ({{ $archivedCount }})
                </a>
            </div>
        </div>
    </section>

    {{-- Main Table Card --}}
    <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-[14px] font-bold text-[#132C46]">
                {{ $definition['name'] }} ({{ $totalCount }} Record)
            </h2>

            <div class="flex flex-wrap items-center gap-3 text-[11.5px] text-[#64748B]">
                <span>Diurutkan: {{ $sortLabel }} · Lampiran privat default</span>

                @if ($availableYears !== [] || $totalCount > 0)
                    <details class="relative">
                        <summary class="cursor-pointer list-none font-semibold text-[#2B77C5] hover:underline select-none">
                            Filter
                        </summary>
                        <form method="GET"
                              action="{{ route('master-portfolio.category', ['category' => $activeSubmoduleSlug]) }}"
                              class="absolute right-0 top-6 z-20 w-64 rounded-xl border border-[#E2E8F0] bg-white p-3.5 shadow-lg space-y-2.5 text-left">
                            @if ($filters['q'] !== '')
                                <input type="hidden" name="q" value="{{ $filters['q'] }}">
                            @endif
                            @if ($filters['tag'] !== '')
                                <input type="hidden" name="tag" value="{{ $filters['tag'] }}">
                            @endif

                            <div>
                                <label for="filter-year" class="block text-[11px] font-semibold text-[#334155] mb-1">Tahun</label>
                                <select id="filter-year" name="year" class="w-full rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1.5 text-[12px] text-[#0F172A]">
                                    <option value="">Semua Tahun</option>
                                    @foreach ($availableYears as $yr)
                                        <option value="{{ $yr }}" @selected($filters['year'] === $yr)>{{ $yr }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="filter-status" class="block text-[11px] font-semibold text-[#334155] mb-1">Status</label>
                                <select id="filter-status" name="status" class="w-full rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1.5 text-[12px] text-[#0F172A]">
                                    <option value="active" @selected($filters['status'] === 'active')>Aktif</option>
                                    <option value="archived" @selected($filters['status'] === 'archived')>Arsip</option>
                                    <option value="all" @selected($filters['status'] === 'all')>Semua</option>
                                </select>
                            </div>

                            <div>
                                <label for="filter-sort" class="block text-[11px] font-semibold text-[#334155] mb-1">Urutkan</label>
                                <select id="filter-sort" name="sort" class="w-full rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1.5 text-[12px] text-[#0F172A]">
                                    <option value="featured_latest" @selected($filters['sort'] === 'featured_latest')>Unggulan &amp; Terbaru</option>
                                    <option value="newest" @selected($filters['sort'] === 'newest')>Terbaru</option>
                                    <option value="oldest" @selected($filters['sort'] === 'oldest')>Terlama</option>
                                    <option value="title_asc" @selected($filters['sort'] === 'title_asc')>Judul (A–Z)</option>
                                </select>
                            </div>

                            <label class="flex items-center gap-2 text-[11.5px] font-medium text-[#334155] cursor-pointer">
                                <input type="checkbox" name="featured" value="1" @checked($filters['featured']) class="rounded border-[#CBD5E1] text-[#2B77C5]">
                                <span>Hanya Unggulan</span>
                            </label>

                            <button type="submit" class="w-full rounded-lg bg-[#132C46] px-3 py-1.5 text-[12px] font-semibold text-white hover:bg-[#1D4065] cursor-pointer">
                                Terapkan
                            </button>
                        </form>
                    </details>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
            <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                    <tr>
                        <th scope="col" class="px-4 py-3">Judul &amp; Klien</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Tag Klasifikasi</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Tahun</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Lampiran</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                    @forelse ($items as $item)
                        @php
                            $isEditingThis = $editingItem !== null && (int) $editingItem->id === (int) $item->id;
                            $primaryTag = $item->tags[0] ?? null;
                            $extraTagCount = max(0, count($item->tags) - 1);
                            $subtitleParts = \App\Support\MasterPortfolioCatalog::subtitlePartsFor($item, $activeSubmoduleSlug);
                            $startYear = $item->start_date?->year;
                            $endYear = $item->end_date?->year;
                            if ($startYear && $item->is_current) {
                                $yearDisplay = "{$startYear}–Skrg";
                            } elseif ($startYear && $endYear && $endYear !== $startYear) {
                                $yearDisplay = "{$startYear}–{$endYear}";
                            } else {
                                $yearDisplay = $startYear ?? $endYear ?? '—';
                            }
                            $attachmentCount = $item->attachments->count();
                        @endphp
                        <tr class="group transition hover:bg-[#F8FAFC] {{ $isEditingThis ? 'bg-[#F0F7FF]' : '' }}">
                            <td class="px-4 py-3.5 align-top">
                                <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'edit' => $item->id] + $filters)) }}"
                                   class="font-bold text-[#132C46] hover:text-[#2B77C5] transition leading-snug block">
                                    {{ $item->title }}
                                </a>
                                @if ($subtitleParts !== [])
                                    <p class="mt-0.5 text-[11.5px] text-[#64748B] leading-snug">
                                        {{ implode(' · ', $subtitleParts) }}
                                    </p>
                                @endif
                                <div class="mt-1.5 flex flex-wrap items-center gap-2 text-[11px] font-medium text-[#64748B] opacity-80 group-hover:opacity-100">
                                    <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'edit' => $item->id] + $filters)) }}"
                                       class="hover:text-[#2B77C5]">Edit</a>
                                    <span aria-hidden="true">·</span>
                                    <form method="POST" action="{{ route('master-portfolio.items.featured', $item) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @foreach (['q', 'year', 'status', 'tag', 'featured', 'sort'] as $fk)
                                            @if (filled($filters[$fk] ?? null))
                                                <input type="hidden" name="filter[{{ $fk }}]" value="{{ $filters[$fk] }}">
                                            @endif
                                        @endforeach
                                        <button type="submit" class="hover:text-amber-600 cursor-pointer">
                                            {{ $item->is_featured ? 'Hapus Unggulan' : 'Unggulkan' }}
                                        </button>
                                    </form>
                                    <span aria-hidden="true">·</span>
                                    <form method="POST" action="{{ route('master-portfolio.items.archive', $item) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        @foreach (['q', 'year', 'status', 'tag', 'featured', 'sort'] as $fk)
                                            @if (filled($filters[$fk] ?? null))
                                                <input type="hidden" name="filter[{{ $fk }}]" value="{{ $filters[$fk] }}">
                                            @endif
                                        @endforeach
                                        <button type="submit" class="hover:text-[#132C46] cursor-pointer">
                                            {{ $item->is_active ? 'Arsipkan' : 'Pulihkan' }}
                                        </button>
                                    </form>
                                    <span aria-hidden="true">·</span>
                                    <button type="button"
                                            data-delete-trigger
                                            data-delete-url="{{ route('master-portfolio.items.destroy', $item) }}"
                                            data-delete-title="{{ $item->title }}"
                                            data-cv-count="{{ $item->cv_section_items_count ?? 0 }}"
                                            class="hover:text-[#DC2626] cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-center whitespace-nowrap align-middle">
                                @if ($primaryTag)
                                    <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'tag' => $primaryTag, 'status' => $filters['status']])) }}"
                                       class="inline-flex min-w-[92px] items-center justify-center rounded-md bg-[#EBF2FA] px-3 py-1 text-[11px] font-semibold text-[#1E4B7A] hover:bg-[#DCEAF7] transition">
                                        {{ $primaryTag }}@if ($extraTagCount > 0) +{{ $extraTagCount }}@endif
                                    </a>
                                @else
                                    <span class="text-[11px] text-[#94A3B8]">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center text-[12px] font-medium text-[#334155] whitespace-nowrap tabular-nums align-middle">
                                {{ $yearDisplay }}
                            </td>
                            <td class="px-4 py-3.5 text-center text-[12px] text-[#334155] whitespace-nowrap tabular-nums align-middle">
                                {{ $attachmentCount > 0 ? "{$attachmentCount} file" : '0 file' }}
                            </td>
                            <td class="px-4 py-3.5 text-center whitespace-nowrap align-middle">
                                @if (! $item->is_active)
                                    <span class="inline-flex min-w-[78px] items-center justify-center rounded-md bg-[#EEF2F6] px-3 py-1 text-[11px] font-semibold text-[#475569]">
                                        Arsip
                                    </span>
                                @elseif ($item->is_featured)
                                    <span class="inline-flex min-w-[78px] items-center justify-center rounded-md bg-[#EBF2FA] px-3 py-1 text-[11px] font-semibold text-[#2463A8]">
                                        Unggulan
                                    </span>
                                @else
                                    <span class="inline-flex min-w-[78px] items-center justify-center rounded-md bg-[#E3F5EB] px-3 py-1 text-[11px] font-semibold text-[#15803D]">
                                        Aktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">
                                <p class="text-[13px] font-semibold text-[#132C46]">
                                    {{ $hasActiveFilters ? 'Tidak ada record yang cocok dengan filter' : "Belum ada record pada {$definition['name']}" }}
                                </p>
                                <p class="mt-1 text-[11.5px] text-[#64748B]">
                                    {{ $hasActiveFilters
                                        ? 'Ubah kata kunci pencarian, tag, tahun, atau status untuk melihat record lainnya.'
                                        : 'Klik tombol "+ Tambah Record" untuk menambahkan data pertama ke Master Portfolio.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Data Consistency Info Callout --}}
    <div class="rounded-xl border border-[#DCE6F2] bg-[#EEF4FA] px-5 py-4">
        <p class="border-l-[3px] border-[#132C46] pl-3.5 text-[11.5px] leading-relaxed text-[#1E3A5F]">
            <strong class="font-semibold">Konsistensi Data:</strong>
            Pembaruan atau pengarsipan record Master Portfolio mempertahankan snapshot CV lama dan tidak menimpa override lokal CV.
        </p>
    </div>

    {{-- Slide-Over Dynamic Form Drawer --}}
    @include('master-portfolio.partials.drawer-form')

    {{-- Native Accessible Delete Confirmation Modal --}}
    <dialog id="delete-confirm-dialog"
            aria-labelledby="delete-dialog-title"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#E2E8F0] bg-white p-6 text-[#0F172A] shadow-xl backdrop:bg-slate-900/45">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-50 text-[#DC2626]" aria-hidden="true">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <h2 id="delete-dialog-title" class="text-base font-bold text-[#0F172A]">
                    Hapus Record Master Portfolio?
                </h2>
                <p class="mt-1.5 text-xs leading-relaxed text-[#475569]">
                    Anda akan menghapus permanen <strong id="delete-record-title" class="text-[#0F172A]"></strong> beserta seluruh lampirannya.
                </p>
                <p id="delete-cv-warning" class="mt-2 hidden rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-[11px] leading-relaxed text-amber-950">
                    Record ini terhubung dengan draft CV. Snapshot CV versi tersimpan/publik tetap dipertahankan, namun item akan terlepas dari draft CV yang belum disnapshot. Pertimbangkan <strong>Arsipkan</strong> jika ingin menyimpannya sebagai riwayat.
                </p>
            </div>
        </div>

        <form id="delete-confirm-form" method="POST" action="" class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            @csrf
            @method('DELETE')
            @foreach (['q', 'year', 'status', 'tag', 'featured', 'sort'] as $fk)
                @if (filled($filters[$fk] ?? null))
                    <input type="hidden" name="filter[{{ $fk }}]" value="{{ $filters[$fk] }}">
                @endif
            @endforeach

            <button type="button"
                    id="cancel-delete-btn"
                    class="inline-flex min-h-10 items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-xs font-semibold text-[#334155] hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1E3A5F] cursor-pointer">
                Batal
            </button>
            <button type="submit"
                    class="inline-flex min-h-10 items-center justify-center rounded-lg bg-[#DC2626] px-4 py-2 text-xs font-semibold text-white hover:bg-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 cursor-pointer">
                Ya, Hapus Permanen
            </button>
        </form>
    </dialog>
@endsection

@push('scripts')
<script>
    (function () {
        const drawer = document.getElementById('dynamic-drawer');
        const backdrop = document.getElementById('drawer-backdrop');
        const openCreateBtn = document.getElementById('open-create-drawer-btn');
        const closeDrawerBtn = document.getElementById('close-mobile-drawer-btn');
        const titleInput = document.getElementById('title');
        const drawerErrors = document.getElementById('drawer-error-summary');

        const openDrawer = () => {
            if (!drawer) return;
            drawer.classList.remove('hidden');
            if (backdrop) backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            if (titleInput) titleInput.focus();
        };

        const closeDrawer = () => {
            if (!drawer) return;
            drawer.classList.add('hidden');
            if (backdrop) backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            if (openCreateBtn) openCreateBtn.focus();
        };

        if (drawerErrors) {
            drawerErrors.focus({ preventScroll: false });
        }

        if (openCreateBtn && drawer) {
            openCreateBtn.addEventListener('click', openDrawer);
        }

        if (closeDrawerBtn && drawer) {
            closeDrawerBtn.addEventListener('click', closeDrawer);
        }

        if (backdrop) {
            backdrop.addEventListener('click', closeDrawer);
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && drawer && !drawer.classList.contains('hidden')) {
                const deleteDialog = document.getElementById('delete-confirm-dialog');
                if (!deleteDialog || !deleteDialog.open) {
                    closeDrawer();
                }
            }
        });

        // Category select navigation when creating a new item
        const categorySelect = document.getElementById('category_slug');
        if (categorySelect && categorySelect.dataset.mode === 'create') {
            categorySelect.addEventListener('change', () => {
                const selectedOption = categorySelect.options[categorySelect.selectedIndex];
                const targetUrl = selectedOption?.dataset?.url;
                if (targetUrl) {
                    window.location.href = targetUrl;
                }
            });
        }

        // Toggle end_date input when `is_current` is checked
        const isCurrentCheckbox = document.getElementById('is_current');
        const endDateInput = document.getElementById('end_date');
        const endDateStar = document.getElementById('end-date-required-star');

        if (isCurrentCheckbox && endDateInput) {
            const syncCurrentToggle = () => {
                const checked = isCurrentCheckbox.checked;
                endDateInput.disabled = checked;
                if (checked) {
                    endDateInput.value = '';
                }
                if (endDateStar) {
                    endDateStar.classList.toggle('hidden', checked);
                }
            };
            isCurrentCheckbox.addEventListener('change', syncCurrentToggle);
        }

        // Quick-add classification tag buttons
        const tagsInput = document.getElementById('tags_input');
        document.querySelectorAll('[data-add-tag]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!tagsInput) return;
                const tagToAdd = btn.dataset.addTag;
                const existing = tagsInput.value
                    .split(',')
                    .map((s) => s.trim().replace(/^#/, ''))
                    .filter(Boolean);

                if (!existing.some((t) => t.toLowerCase() === tagToAdd.toLowerCase())) {
                    existing.push(tagToAdd);
                    tagsInput.value = existing.join(', ');
                }
                tagsInput.focus();
            });
        });

        // Attachments file list & drag-and-drop highlight
        const attachmentsInput = document.getElementById('attachments');
        const dropzone = document.getElementById('attachment-dropzone');
        const selectedListEl = document.getElementById('selected-attachments-list');

        const renderSelectedFiles = (files) => {
            if (!selectedListEl) return;
            if (!files || !files.length) {
                selectedListEl.classList.add('hidden');
                selectedListEl.textContent = '';
                return;
            }
            const names = Array.from(files).map((f) => `${f.name} (${(f.size / 1048576).toFixed(1)} MB)`);
            selectedListEl.textContent = `Siap diunggah (${files.length} file): ${names.join(', ')}`;
            selectedListEl.classList.remove('hidden');
        };

        if (attachmentsInput) {
            attachmentsInput.addEventListener('change', () => renderSelectedFiles(attachmentsInput.files));
        }

        if (dropzone && attachmentsInput) {
            ['dragenter', 'dragover'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('border-[#2B77C5]', 'bg-blue-50/50');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('border-[#2B77C5]', 'bg-blue-50/50');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                if (e.dataTransfer?.files?.length) {
                    attachmentsInput.files = e.dataTransfer.files;
                    renderSelectedFiles(attachmentsInput.files);
                }
            });
        }

        // Loading state on form submit
        const form = document.getElementById('dynamic-portfolio-form');
        const saveBtn = document.getElementById('save-item-btn');
        const saveSpinner = document.getElementById('save-item-spinner');
        const saveLabel = document.getElementById('save-item-label');
        if (form) {
            form.addEventListener('submit', () => {
                if (saveBtn) saveBtn.disabled = true;
                if (saveSpinner) saveSpinner.classList.remove('hidden');
                if (saveLabel) saveLabel.textContent = 'Menyimpan...';
            });
        }

        // Native <dialog> delete confirmation with WCAG focus return
        const deleteDialog = document.getElementById('delete-confirm-dialog');
        const deleteForm = document.getElementById('delete-confirm-form');
        const deleteTitleEl = document.getElementById('delete-record-title');
        const deleteCvWarning = document.getElementById('delete-cv-warning');
        const cancelDeleteBtn = document.getElementById('cancel-delete-btn');
        let lastDeleteTrigger = null;

        document.querySelectorAll('[data-delete-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                if (!deleteDialog || !deleteForm) return;
                lastDeleteTrigger = trigger;
                deleteForm.action = trigger.dataset.deleteUrl || '';
                if (deleteTitleEl) deleteTitleEl.textContent = `"${trigger.dataset.deleteTitle || ''}"`;
                if (deleteCvWarning) {
                    const count = Number(trigger.dataset.cvCount || 0);
                    deleteCvWarning.classList.toggle('hidden', count <= 0);
                }
                deleteDialog.showModal();
            });
        });

        if (cancelDeleteBtn && deleteDialog) {
            cancelDeleteBtn.addEventListener('click', () => deleteDialog.close());
        }

        if (deleteDialog) {
            deleteDialog.addEventListener('close', () => {
                if (lastDeleteTrigger) lastDeleteTrigger.focus();
            });
        }
    })();
</script>
@endpush
