@extends('layouts.master-portfolio')

@section('title', "Master Portfolio · {$definition['name']} | PortoCV")

@section('full_workspace')
    @php
        $hasActiveFilters = $filters['q'] !== ''
            || $filters['year'] !== null
            || $filters['tag'] !== ''
            || $filters['featured']
            || $filters['status'] !== 'active'
            || $filters['sort'] !== 'featured_latest';
    @endphp

    <div class="flex flex-1 flex-col xl:flex-row min-w-0">
        {{-- Center Workspace (Column 3 in Pict 2) --}}
        <section class="flex-1 min-w-0 px-4 py-5 sm:px-6 lg:px-7 lg:py-6 space-y-5">
            {{-- Workspace Header --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#0F172A]">
                        Master Portfolio · {{ $definition['name'] }}
                    </h1>
                    <p class="mt-0.5 text-xs sm:text-sm text-[#475569]">
                        <span role="status" aria-atomic="true">
                            {{ $activeCount }} record aktif
                            @if ($archivedCount > 0)
                                · {{ $archivedCount }} arsip
                            @endif
                        </span>
                        · Unggulan ditandai bintang emas untuk prioritas CV Builder
                    </p>
                </div>

                @if ($drawerMode === 'edit')
                    <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'create' => 1] + $filters)) }}"
                       class="inline-flex min-h-11 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#1D4ED8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] focus-visible:ring-offset-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>+ Tambah Record</span>
                    </a>
                @else
                    <button type="button"
                            id="open-create-drawer-btn"
                            class="inline-flex min-h-11 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#1D4ED8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] focus-visible:ring-offset-2 cursor-pointer">
                        <span>+ Tambah Record</span>
                    </button>
                @endif
            </div>

            @if ($isLocalPreviewUser)
                <div class="flex items-start gap-2.5 rounded-xl border border-blue-200 bg-blue-50/85 px-4 py-2.5 text-xs text-[#1E3A5F]">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                    <p>
                        <strong>Mode Pratinjau Lokal:</strong> Menggunakan akun demo <span class="font-semibold">{{ $user->email }}</span> hingga modul Login digabungkan.
                    </p>
                </div>
            @endif

            {{-- Success Banner --}}
            @if (session('status'))
                <div id="status-banner"
                     role="status"
                     aria-live="polite"
                     class="flex items-center justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-900 shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-5 w-5 shrink-0 text-[#16A34A]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                    <button type="button"
                            onclick="this.closest('#status-banner').remove()"
                            aria-label="Tutup notifikasi"
                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-emerald-800 hover:bg-emerald-100 cursor-pointer">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Search & Filter Bar (Pict 2 + PDF Page 5) --}}
            <form method="GET"
                  action="{{ route('master-portfolio.category', ['category' => $activeSubmoduleSlug]) }}"
                  class="rounded-xl border border-[#E2E8F0] bg-white p-3.5 shadow-2xs space-y-3">
                @if ($filters['tag'] !== '')
                    <input type="hidden" name="tag" value="{{ $filters['tag'] }}">
                @endif

                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-12">
                    <div class="sm:col-span-5 relative">
                        <label for="filter-q" class="sr-only">Cari judul, institusi, atau tag</label>
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#64748B]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input id="filter-q"
                               name="q"
                               type="search"
                               value="{{ $filters['q'] }}"
                               placeholder="Cari judul, institusi, atau tag (#AI, #CyberSecurity)..."
                               class="w-full min-h-10 rounded-lg border border-[#CBD5E1] bg-slate-50/70 pl-9 pr-3 py-2 text-base sm:text-xs text-[#0F172A] placeholder:text-slate-400 focus:border-[#2563EB] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2563EB]/25">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="filter-year" class="sr-only">Filter Tahun</label>
                        <select id="filter-year"
                                name="year"
                                onchange="this.form.submit()"
                                class="w-full min-h-10 rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-2 text-base sm:text-xs font-medium text-[#334155] focus:border-[#2563EB] focus:outline-none focus:ring-2 focus:ring-[#2563EB]/25">
                            <option value="">Tahun: Semua</option>
                            @foreach ($availableYears as $yr)
                                <option value="{{ $yr }}" @selected($filters['year'] === $yr)>Tahun: {{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="filter-status" class="sr-only">Filter Status</label>
                        <select id="filter-status"
                                name="status"
                                onchange="this.form.submit()"
                                class="w-full min-h-10 rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-2 text-base sm:text-xs font-medium text-[#334155] focus:border-[#2563EB] focus:outline-none focus:ring-2 focus:ring-[#2563EB]/25">
                            <option value="active" @selected($filters['status'] === 'active')>Status: Aktif</option>
                            <option value="archived" @selected($filters['status'] === 'archived')>Status: Arsip</option>
                            <option value="all" @selected($filters['status'] === 'all')>Status: Semua</option>
                        </select>
                    </div>

                    <div class="sm:col-span-3 flex items-center gap-2">
                        <label for="filter-sort" class="sr-only">Urutkan</label>
                        <select id="filter-sort"
                                name="sort"
                                onchange="this.form.submit()"
                                class="flex-1 min-w-0 min-h-10 rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-2 text-base sm:text-xs font-medium text-[#334155] focus:border-[#2563EB] focus:outline-none focus:ring-2 focus:ring-[#2563EB]/25">
                            <option value="featured_latest" @selected($filters['sort'] === 'featured_latest')>Urut: Unggulan &amp; Terbaru</option>
                            <option value="newest" @selected($filters['sort'] === 'newest')>Urut: Terbaru</option>
                            <option value="oldest" @selected($filters['sort'] === 'oldest')>Urut: Terlama</option>
                            <option value="title_asc" @selected($filters['sort'] === 'title_asc')>Urut: Judul (A–Z)</option>
                        </select>

                        <button type="submit"
                                class="inline-flex min-h-10 shrink-0 items-center rounded-lg border border-[#CBD5E1] bg-slate-50 px-3 py-2 text-xs font-semibold text-[#1E3A5F] hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] cursor-pointer">
                            Cari
                        </button>
                    </div>
                </div>

                {{-- Secondary Filter Row: Featured Toggle + Active Tag Chips --}}
                @if ($availableTags !== [] || $hasActiveFilters)
                    <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-slate-100">
                        <label class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold cursor-pointer transition whitespace-nowrap {{ $filters['featured'] ? 'border-amber-300 bg-amber-50 text-amber-900' : 'border-slate-200 bg-slate-50 text-[#475569] hover:bg-slate-100' }}">
                            <input type="checkbox"
                                   name="featured"
                                   value="1"
                                   onchange="this.form.submit()"
                                   @checked($filters['featured'])
                                   class="sr-only">
                            <svg class="h-3.5 w-3.5 {{ $filters['featured'] ? 'text-amber-500' : 'text-slate-400' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                            </svg>
                            <span>Hanya Unggulan</span>
                        </label>

                        @foreach ($availableTags as $tag)
                            @php
                                $isTagActive = mb_strtolower($filters['tag']) === mb_strtolower($tag);
                                $tagQuery = array_filter([
                                    'category' => $activeSubmoduleSlug,
                                    'q' => $filters['q'],
                                    'year' => $filters['year'],
                                    'status' => $filters['status'],
                                    'featured' => $filters['featured'] ? '1' : null,
                                    'sort' => $filters['sort'],
                                    'tag' => $isTagActive ? null : $tag,
                                ]);
                            @endphp
                            <a href="{{ route('master-portfolio.category', $tagQuery) }}"
                               class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-medium whitespace-nowrap transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] {{ $isTagActive ? 'border-[#2563EB] bg-[#2563EB] text-white' : 'border-blue-200 bg-blue-50/70 text-[#2563EB] hover:bg-blue-100' }}">
                                #{{ $tag }}
                            </a>
                        @endforeach

                        @if ($hasActiveFilters)
                            <a href="{{ route('master-portfolio.category', ['category' => $activeSubmoduleSlug]) }}"
                               class="ml-auto text-[11px] font-semibold text-[#DC2626] hover:underline whitespace-nowrap">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                @endif
            </form>

            {{-- Portfolio Record Cards List --}}
            @if ($items->isEmpty())
                <div class="rounded-xl border border-dashed border-[#CBD5E1] bg-white p-8 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#EFF6FF] text-[#2563EB]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <h2 class="mt-3 text-base font-bold text-[#0F172A]">
                        {{ $hasActiveFilters ? 'Tidak ada record yang cocok dengan filter' : "Belum ada data {$definition['name']}" }}
                    </h2>
                    <p class="mx-auto mt-1 max-w-md text-xs leading-relaxed text-[#475569]">
                        {{ $hasActiveFilters
                            ? 'Ubah kata kunci pencarian, tahun, atau status untuk melihat record lain di Master Portfolio.'
                            : 'Masukkan riwayat sekali ke Master Portfolio agar dapat dipilih dan diatur ulang pada berbagai versi CV.' }}
                    </p>
                    <div class="mt-4 flex justify-center gap-3">
                        @if ($hasActiveFilters)
                            <a href="{{ route('master-portfolio.category', ['category' => $activeSubmoduleSlug]) }}"
                               class="inline-flex min-h-10 items-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-xs font-semibold text-[#0F172A] hover:bg-slate-50">
                                Reset Filter
                            </a>
                        @else
                            <button type="button"
                                    onclick="document.getElementById('open-create-drawer-btn')?.click()"
                                    class="xl:hidden inline-flex min-h-10 items-center rounded-lg bg-[#2563EB] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1D4ED8] cursor-pointer">
                                + Tambah Record Pertama
                            </button>
                        @endif
                    </div>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($items as $item)
                        @php
                            $isEditingThis = $editingItem !== null && (int) $editingItem->id === (int) $item->id;

                            $subHighlights = array_filter([
                                $item->organization,
                                $item->extra('degree_level'),
                                $item->extra('gpa') ? 'IPK '.$item->extra('gpa') : null,
                                $item->extra('employment_type'),
                                $item->extra('study_program'),
                                $item->extra('teaching_role'),
                                $item->extra('credits'),
                                $item->extra('role'),
                                $item->extra('location'),
                                $item->period_label,
                            ]);

                            $extraNarrative = $item->extra('achievements')
                                ?? $item->extra('materials')
                                ?? $item->extra('outcomes');

                            $extraNarrativeLabel = match ($activeSubmoduleSlug) {
                                'work-experience' => 'Pencapaian',
                                'training-speaking' => 'Materi',
                                'project-experience' => 'Hasil',
                                default => 'Detail',
                            };
                        @endphp

                        <article class="rounded-xl border bg-white p-4 sm:p-5 transition shadow-2xs {{ $isEditingThis ? 'border-[#3B82F6] ring-2 ring-[#2563EB]/15' : 'border-[#E2E8F0] hover:border-[#94A3B8]' }}">
                            {{-- Top Meta & Actions --}}
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center rounded-full bg-[#EFF6FF] px-2.5 py-0.5 text-[11px] font-semibold text-[#2563EB] whitespace-nowrap">
                                        {{ $definition['name'] }}
                                    </span>

                                    @if ($item->is_featured)
                                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800 whitespace-nowrap">
                                            <svg class="h-3 w-3 text-amber-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                                            </svg>
                                            <span>Unggulan</span>
                                        </span>
                                    @endif

                                    @if (! $item->is_active)
                                        <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-[#475569] whitespace-nowrap">
                                            Arsip
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2.5 text-xs font-medium text-[#475569]">
                                    <form method="POST" action="{{ route('master-portfolio.items.featured', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        @foreach (['q', 'year', 'status', 'tag', 'featured', 'sort'] as $fk)
                                            @if (filled($filters[$fk] ?? null))
                                                <input type="hidden" name="{{ $fk }}" value="{{ $filters[$fk] }}">
                                            @endif
                                        @endforeach
                                        <button type="submit"
                                                aria-label="{{ $item->is_featured ? 'Hapus status unggulan' : 'Tandai sebagai unggulan' }}"
                                                title="{{ $item->is_featured ? 'Hapus dari Unggulan' : 'Tandai Unggulan' }}"
                                                class="inline-flex h-7 w-7 items-center justify-center rounded-md transition hover:bg-amber-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 cursor-pointer {{ $item->is_featured ? 'text-amber-500' : 'text-slate-400 hover:text-amber-500' }}">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                    </form>

                                    <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'edit' => $item->id] + $filters)) }}"
                                       class="hover:text-[#2563EB] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] rounded px-1 py-0.5">
                                        Edit
                                    </a>

                                    <span aria-hidden="true" class="text-slate-300">·</span>

                                    <form method="POST" action="{{ route('master-portfolio.items.archive', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        @foreach (['q', 'year', 'status', 'tag', 'featured', 'sort'] as $fk)
                                            @if (filled($filters[$fk] ?? null))
                                                <input type="hidden" name="{{ $fk }}" value="{{ $filters[$fk] }}">
                                            @endif
                                        @endforeach
                                        <button type="submit"
                                                class="hover:text-[#0F172A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] rounded px-1 py-0.5 cursor-pointer">
                                            {{ $item->is_active ? 'Arsipkan' : 'Pulihkan' }}
                                        </button>
                                    </form>

                                    <span aria-hidden="true" class="text-slate-300">·</span>

                                    <button type="button"
                                            data-delete-trigger
                                            data-delete-url="{{ route('master-portfolio.items.destroy', $item) }}"
                                            data-delete-title="{{ $item->title }}"
                                            data-cv-count="{{ $item->cv_section_items_count ?? 0 }}"
                                            class="hover:text-[#DC2626] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] rounded px-1 py-0.5 cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            {{-- Card Title & Sub-metadata --}}
                            <h2 class="mt-2.5 text-[15px] font-bold leading-snug text-[#0F172A]">
                                {{ $item->title }}
                            </h2>

                            @if ($subHighlights !== [])
                                <p class="mt-1 text-xs font-medium text-[#475569]">
                                    {{ implode(' · ', $subHighlights) }}
                                </p>
                            @endif

                            @if (filled($item->extra('technologies')))
                                <p class="mt-1.5 text-xs text-[#334155]">
                                    <span class="font-semibold text-[#0F172A]">Teknologi:</span>
                                    {{ $item->extra('technologies') }}
                                </p>
                            @endif

                            @if (filled($item->short_description))
                                <p class="mt-2 text-xs leading-relaxed text-[#475569] line-clamp-2">
                                    {{ $item->short_description }}
                                </p>
                            @endif

                            @if (filled($extraNarrative))
                                <p class="mt-1.5 text-xs leading-relaxed text-[#334155]">
                                    <span class="font-semibold text-[#0F172A]">{{ $extraNarrativeLabel }}:</span>
                                    {{ \Illuminate\Support\Str::limit($extraNarrative, 180) }}
                                </p>
                            @endif

                            @if ($item->reference_url)
                                <p class="mt-1.5 text-xs">
                                    <a href="{{ $item->reference_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 font-medium text-[#2563EB] hover:underline [overflow-wrap:anywhere]">
                                        <span>{{ $item->reference_url }}</span>
                                        <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                        </svg>
                                    </a>
                                </p>
                            @endif

                            {{-- Bottom Footer: Tags (Left) + Attachments Summary (Right) --}}
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 pt-2.5 border-t border-slate-100">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @forelse ($item->tags as $tag)
                                        <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'tag' => $tag, 'status' => $filters['status']])) }}"
                                           class="text-xs font-medium text-[#2563EB] hover:underline whitespace-nowrap">
                                            #{{ $tag }}
                                        </a>
                                    @empty
                                        <span class="text-[11px] text-[#94A3B8]">Tanpa tag</span>
                                    @endforelse
                                </div>

                                <div class="text-xs font-semibold">
                                    @if ($item->attachments->isNotEmpty())
                                        <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug, 'edit' => $item->id] + $filters)) }}"
                                           class="text-[#16A34A] hover:underline whitespace-nowrap">
                                            Lampiran: {{ $item->attachments->count() }} File ({{ $item->attachments->pluck('title')->take(2)->implode(', ') }}{{ $item->attachments->count() > 2 ? ', ...' : '' }})
                                        </a>
                                    @else
                                        <span class="text-[11px] font-medium text-[#94A3B8]">Belum ada lampiran</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Column 4: Right Drawer Form Dinamis --}}
        @include('master-portfolio.partials.drawer-form')
    </div>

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
                    <input type="hidden" name="{{ $fk }}" value="{{ $filters[$fk] }}">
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
        const openCreateBtn = document.getElementById('open-create-drawer-btn');
        const closeMobileDrawerBtn = document.getElementById('close-mobile-drawer-btn');
        const titleInput = document.getElementById('title');
        const drawerErrors = document.getElementById('drawer-error-summary');

        if (drawerErrors) {
            drawerErrors.focus({ preventScroll: false });
        }

        if (openCreateBtn && drawer) {
            openCreateBtn.addEventListener('click', () => {
                drawer.classList.remove('hidden');
                drawer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                if (titleInput) titleInput.focus();
            });
        }

        if (closeMobileDrawerBtn && drawer) {
            closeMobileDrawerBtn.addEventListener('click', () => {
                drawer.classList.add('hidden');
                if (openCreateBtn) openCreateBtn.focus();
            });
        }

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
                    dropzone.classList.add('border-[#0284C7]', 'bg-blue-50/50');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('border-[#0284C7]', 'bg-blue-50/50');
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
