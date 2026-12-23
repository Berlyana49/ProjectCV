@php
    $isEditMode = $drawerMode === 'edit' && $editingItem !== null;
    $formAction = $isEditMode
        ? route('master-portfolio.items.update', $editingItem)
        : route('master-portfolio.items.store');

    $hasOld = session()->hasOldInput();
    $dateMode = $definition['date_mode'] ?? 'range';
    $showOrganization = (bool) ($definition['show_organization'] ?? true);
    $valTitle = $hasOld ? old('title') : ($editingItem?->title ?? '');
    $valOrganization = $hasOld ? old('organization') : ($editingItem?->organization ?? '');
    $valYear = $hasOld ? old('year') : ($editingItem?->start_date?->year ?? '');
    $valStartDate = $hasOld ? old('start_date') : ($editingItem?->start_date?->format('Y-m-d') ?? '');
    $valEndDate = $hasOld ? old('end_date') : ($editingItem?->end_date?->format('Y-m-d') ?? '');
    $valIsCurrent = $hasOld ? (bool) old('is_current') : (bool) ($editingItem?->is_current ?? false);
    $valShortDesc = $hasOld ? old('short_description') : ($editingItem?->short_description ?? '');
    $valFullDesc = $hasOld ? old('full_description') : ($editingItem?->full_description ?? '');
    $valTags = $hasOld
        ? old('tags_input')
        : ($editingItem ? implode(', ', $editingItem->tags) : '');
    $valReferenceUrl = $hasOld ? old('reference_url') : ($editingItem?->referenceUrl ?? '');
    $valIsFeatured = $hasOld ? (bool) old('is_featured') : (bool) ($editingItem?->is_featured ?? false);
    $valIsActive = $hasOld ? (bool) old('is_active', true) : (bool) ($editingItem?->is_active ?? true);

    $extraFields = $definition['extra_fields'] ?? [];
@endphp

<div id="drawer-backdrop"
     class="{{ $drawerOpen ? 'block' : 'hidden' }} fixed inset-0 z-40 bg-[#0F172A]/40 transition-opacity"
     aria-hidden="true"></div>

<aside id="dynamic-drawer"
       aria-label="Drawer Form Dinamis"
       class="{{ $drawerOpen ? 'block' : 'hidden' }} fixed inset-y-0 right-0 z-50 w-full max-w-[440px] border-l border-[#E2E8F0] bg-white shadow-2xl overflow-y-auto">
    <div class="p-5">
        {{-- Drawer Header --}}
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-4">
            <div class="min-w-0">
                <h2 class="text-base font-bold text-[#0F172A]">Drawer Form Dinamis</h2>
                <p class="mt-0.5 text-xs font-semibold {{ $isEditMode ? 'text-[#2563EB]' : 'text-[#475569]' }}">
                    {{ $isEditMode ? 'Edit' : 'Tambah' }} · {{ $definition['name'] }}
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @if ($isEditMode)
                    <a href="{{ route('master-portfolio.category', array_filter(['category' => $activeSubmoduleSlug] + $filters)) }}"
                       class="inline-flex min-h-9 items-center rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1 text-xs font-semibold text-[#475569] transition hover:bg-slate-50 hover:text-[#0F172A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB]">
                        Batal Edit
                    </a>
                @endif

                <button type="button"
                        id="close-mobile-drawer-btn"
                        aria-label="Tutup Drawer Form Dinamis"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#CBD5E1] text-[#475569] hover:bg-slate-50 hover:text-[#132C46] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2B77C5] cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Focusable Error Summary --}}
        @if ($errors->any())
            <div id="drawer-error-summary"
                 role="alert"
                 tabindex="-1"
                 class="mt-4 rounded-xl border border-red-300 bg-red-50 p-3.5 text-xs text-red-950 focus:outline-none focus:ring-2 focus:ring-[#DC2626]">
                <p class="font-bold text-[#DC2626]">Periksa isian form ({{ $errors->count() }} kesalahan):</p>
                <ul class="mt-1.5 list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $errorMessage)
                        <li>{{ $errorMessage }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="dynamic-portfolio-form"
              method="POST"
              action="{{ $formAction }}"
              enctype="multipart/form-data"
              novalidate
              class="mt-4 space-y-4">
            @csrf
            @if ($isEditMode)
                @method('PUT')
            @endif

            {{-- Preserve active filter state across update redirects --}}
            @foreach (['q', 'year', 'status', 'tag', 'featured', 'sort'] as $filterKey)
                @if (filled($filters[$filterKey] ?? null))
                    <input type="hidden" name="filter[{{ $filterKey }}]" value="{{ $filters[$filterKey] }}">
                @endif
            @endforeach

            {{-- Submodule Selector --}}
            <div>
                <label for="category_slug" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Kategori Submodul <span class="text-[#DC2626]" aria-hidden="true">*</span>
                </label>
                <select id="category_slug"
                        name="category_slug"
                        data-mode="{{ $isEditMode ? 'edit' : 'create' }}"
                        class="w-full min-h-11 rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-base sm:text-xs font-medium text-[#0F172A] transition focus:border-[#2563EB] focus:outline-none focus:ring-2 focus:ring-[#2563EB]/30">
                    @foreach ($sidebarCategories as $cat)
                        @if ($cat['is_implemented'] && ! $cat['is_profile'])
                            <option value="{{ $cat['slug'] }}"
                                    data-url="{{ route('master-portfolio.category', ['category' => $cat['slug'], 'create' => 1]) }}"
                                    @selected(($hasOld ? old('category_slug') : $activeSubmoduleSlug) === $cat['slug'])>
                                {{ $cat['number'] }}. {{ $cat['name'] }}
                            </option>
                        @endif
                    @endforeach
                </select>
                @error('category_slug')
                    <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Title --}}
            <div>
                <label for="title" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ $definition['title_label'] }} <span class="text-[#DC2626]" aria-hidden="true">*</span>
                </label>
                <input id="title"
                       name="title"
                       type="text"
                       required
                       value="{{ $valTitle }}"
                       maxlength="255"
                       placeholder="{{ $definition['title_placeholder'] }}"
                       @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                       class="w-full min-h-11 rounded-lg border px-3 py-2 text-base sm:text-xs text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 {{ $errors->has('title') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                @error('title')
                    <p id="title-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Organization / Institution / Client --}}
            @if ($showOrganization)
                <div>
                    <label for="organization" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                        {{ $definition['organization_label'] }}
                        @if ($definition['organization_required'] ?? false)
                            <span class="text-[#DC2626]" aria-hidden="true">*</span>
                        @endif
                    </label>
                    <input id="organization"
                           name="organization"
                           type="text"
                           @if ($definition['organization_required'] ?? false) required @endif
                           value="{{ $valOrganization }}"
                           maxlength="255"
                           placeholder="{{ $definition['organization_placeholder'] }}"
                           @error('organization') aria-invalid="true" aria-describedby="organization-error" @enderror
                           class="w-full min-h-11 rounded-lg border px-3 py-2 text-base sm:text-xs text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 {{ $errors->has('organization') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                    @error('organization')
                        <p id="organization-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            {{-- Dynamic Submodule-Specific Fields --}}
            @foreach ($extraFields as $field)
                @php
                    $fKey = $field['key'];
                    $inputName = "extra[{$fKey}]";
                    $inputId = "extra_{$fKey}";
                    $errorKey = "extra.{$fKey}";
                    $fieldVal = $hasOld
                        ? old("extra.{$fKey}")
                        : ($editingItem ? $editingItem->extra($fKey, '') : '');
                    $isRequired = (bool) ($field['required'] ?? false);
                @endphp
                <div>
                    <label for="{{ $inputId }}" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                        {{ $field['label'] }}
                        @if ($isRequired)
                            <span class="text-[#DC2626]" aria-hidden="true">*</span>
                        @endif
                    </label>

                    @if (($field['type'] ?? 'text') === 'select')
                        <select id="{{ $inputId }}"
                                name="{{ $inputName }}"
                                @if ($isRequired) required @endif
                                @error($errorKey) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @enderror
                                class="w-full min-h-11 rounded-lg border bg-white px-3 py-2 text-base sm:text-xs text-[#0F172A] transition focus:outline-none focus:ring-2 {{ $errors->has($errorKey) ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                            <option value="">{{ $field['placeholder'] ?? 'Pilih opsi' }}</option>
                            @foreach ($field['options'] ?? [] as $option)
                                <option value="{{ $option }}" @selected($fieldVal === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    @elseif (($field['type'] ?? 'text') === 'textarea')
                        <textarea id="{{ $inputId }}"
                                  name="{{ $inputName }}"
                                  rows="2"
                                  @if ($isRequired) required @endif
                                  @if (isset($field['max'])) maxlength="{{ $field['max'] }}" @endif
                                  placeholder="{{ $field['placeholder'] ?? '' }}"
                                  @error($errorKey) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @enderror
                                  class="w-full rounded-lg border px-3 py-2 text-base sm:text-xs leading-relaxed text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 {{ $errors->has($errorKey) ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">{{ $fieldVal }}</textarea>
                    @else
                        <input id="{{ $inputId }}"
                               name="{{ $inputName }}"
                               type="text"
                               @if ($isRequired) required @endif
                               @if (isset($field['max'])) maxlength="{{ $field['max'] }}" @endif
                               value="{{ $fieldVal }}"
                               placeholder="{{ $field['placeholder'] ?? '' }}"
                               @error($errorKey) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @enderror
                               class="w-full min-h-11 rounded-lg border px-3 py-2 text-base sm:text-xs text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 {{ $errors->has($errorKey) ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                    @endif

                    @if (! empty($field['hint']))
                        <p class="mt-1 text-[11px] text-[#475569]">{{ $field['hint'] }}</p>
                    @endif
                    @error($errorKey)
                        <p id="{{ $inputId }}-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            {{-- Period Dates / Year + Ongoing Toggle --}}
            @if ($dateMode === 'year')
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5">
                    <label for="year" class="block text-xs font-semibold text-[#0F172A] mb-1">
                        {{ $definition['year_label'] ?? 'Tahun' }} <span class="text-[#DC2626]" aria-hidden="true">*</span>
                    </label>
                    <input id="year"
                           name="year"
                           type="number"
                           min="1900"
                           max="2100"
                           step="1"
                           required
                           value="{{ $valYear }}"
                           placeholder="{{ $definition['year_placeholder'] ?? 'Contoh: 2025' }}"
                           @error('year') aria-invalid="true" aria-describedby="year-error" @enderror
                           class="w-full min-h-10 rounded-lg border bg-white px-3 py-1.5 text-base sm:text-xs text-[#0F172A] tabular-nums transition focus:outline-none focus:ring-2 {{ $errors->has('year') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                    @error('year')
                        <p id="year-error" class="mt-1 text-[11px] font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            @elseif ($dateMode !== 'none')
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="start_date" class="block text-xs font-semibold text-[#0F172A] mb-1">
                                {{ $definition['start_date_label'] ?? 'Tanggal Mulai' }}
                                @if ($dateMode !== 'optional_range')
                                    <span class="text-[#DC2626]" aria-hidden="true">*</span>
                                @endif
                            </label>
                            <input id="start_date"
                                   name="start_date"
                                   type="date"
                                   @if ($dateMode !== 'optional_range') required @endif
                                   value="{{ $valStartDate }}"
                                   @error('start_date') aria-invalid="true" aria-describedby="start_date-error" @enderror
                                   class="w-full min-h-10 rounded-lg border bg-white px-2.5 py-1.5 text-base sm:text-xs text-[#0F172A] transition focus:outline-none focus:ring-2 {{ $errors->has('start_date') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                            @error('start_date')
                                <p id="start_date-error" class="mt-1 text-[11px] font-medium text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-xs font-semibold text-[#0F172A] mb-1">
                                {{ $definition['end_date_label'] ?? 'Tanggal Selesai' }}
                                @if ($definition['end_date_required'] ?? false)
                                    <span id="end-date-required-star" class="{{ $valIsCurrent ? 'hidden' : '' }} text-[#DC2626]" aria-hidden="true">*</span>
                                @endif
                            </label>
                            <input id="end_date"
                                   name="end_date"
                                   type="date"
                                   value="{{ $valIsCurrent ? '' : $valEndDate }}"
                                   @disabled($valIsCurrent)
                                   @error('end_date') aria-invalid="true" aria-describedby="end_date-error" @enderror
                                   class="w-full min-h-10 rounded-lg border bg-white px-2.5 py-1.5 text-base sm:text-xs text-[#0F172A] transition focus:outline-none focus:ring-2 disabled:bg-slate-100 disabled:text-slate-400 disabled:cursor-not-allowed {{ $errors->has('end_date') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                            @error('end_date')
                                <p id="end_date-error" class="mt-1 text-[11px] font-medium text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <label for="is_current" class="flex items-center gap-2.5 text-xs font-medium text-[#334155] cursor-pointer select-none">
                        <input id="is_current"
                               name="is_current"
                               type="checkbox"
                               value="1"
                               @checked($valIsCurrent)
                               class="h-4 w-4 rounded border-[#CBD5E1] text-[#0284C7] focus:ring-[#2563EB] cursor-pointer">
                        <span>{{ $definition['current_label'] ?? 'Masih berlangsung' }}</span>
                    </label>
                </div>
            @endif

            {{-- Tags & Quick Suggestions --}}
            <div>
                <label for="tags_input" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Tag Topik
                </label>
                <input id="tags_input"
                       name="tags_input"
                       type="text"
                       value="{{ $valTags }}"
                       maxlength="300"
                       placeholder="Contoh: Akademik, CyberSecurity, Trainer"
                       aria-describedby="tags_input-hint @error('tags_input') tags_input-error @enderror"
                       @error('tags_input') aria-invalid="true" @enderror
                       class="w-full min-h-11 rounded-lg border px-3 py-2 text-base sm:text-xs text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 {{ $errors->has('tags_input') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                <p id="tags_input-hint" class="mt-1 text-[11px] text-[#475569]">
                    Pisahkan dengan koma untuk filter di CV Builder. Klik saran cepat:
                </p>
                <div class="mt-1.5 flex flex-wrap gap-1.5">
                    @foreach ($suggestedTags as $sTag)
                        <button type="button"
                                data-add-tag="{{ $sTag }}"
                                class="inline-flex items-center rounded-md border border-blue-200 bg-blue-50/70 px-2 py-0.5 text-[11px] font-medium text-[#2563EB] transition hover:bg-blue-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] cursor-pointer whitespace-nowrap">
                            +#{{ $sTag }}
                        </button>
                    @endforeach
                </div>
                @error('tags_input')
                    <p id="tags_input-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Reference URL --}}
            <div>
                <label for="reference_url" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    {{ $definition['reference_url_label'] ?? 'URL Referensi' }}
                </label>
                <input id="reference_url"
                       name="reference_url"
                       type="url"
                       value="{{ $valReferenceUrl }}"
                       maxlength="255"
                       placeholder="https://github.com/... atau https://..."
                       @error('reference_url') aria-invalid="true" aria-describedby="reference_url-error" @enderror
                       class="w-full min-h-11 rounded-lg border px-3 py-2 text-base sm:text-xs text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 {{ $errors->has('reference_url') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">
                @error('reference_url')
                    <p id="reference_url-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Short & Full Description --}}
            <div>
                <label for="short_description" class="block text-xs font-semibold text-[#0F172A] mb-1.5">
                    Deskripsi Singkat
                </label>
                <textarea id="short_description"
                          name="short_description"
                          rows="2"
                          maxlength="1000"
                          placeholder="{{ $definition['short_desc_placeholder'] ?? 'Ringkasan singkat yang dapat disesuaikan per CV...' }}"
                          @error('short_description') aria-invalid="true" aria-describedby="short_description-error" @enderror
                          class="w-full rounded-lg border px-3 py-2 text-base sm:text-xs leading-relaxed text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 {{ $errors->has('short_description') ? 'border-[#DC2626] focus:ring-[#DC2626]/30' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]/30' }}">{{ $valShortDesc }}</textarea>
                @error('short_description')
                    <p id="short_description-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <details @if (filled($valFullDesc) || $errors->has('full_description')) open @endif
                     class="rounded-xl border border-slate-200 bg-slate-50/60 px-3.5 py-2.5">
                <summary class="cursor-pointer text-xs font-semibold text-[#1E3A5F] select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] rounded">
                    Deskripsi Lengkap (Opsional untuk CV detail)
                </summary>
                <div class="mt-2.5">
                    <label for="full_description" class="sr-only">Deskripsi Lengkap</label>
                    <textarea id="full_description"
                              name="full_description"
                              rows="3"
                              maxlength="5000"
                              placeholder="Uraian detail konteks, metodologi, atau kontribusi..."
                              class="w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-base sm:text-xs leading-relaxed text-[#0F172A] placeholder:text-slate-400 focus:border-[#2563EB] focus:outline-none focus:ring-2 focus:ring-[#2563EB]/30">{{ $valFullDesc }}</textarea>
                    @error('full_description')
                        <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            </details>

            {{-- Featured Amber Highlight Box (Pict 2) --}}
            <label for="is_featured"
                   class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50/90 px-3.5 py-3 text-xs font-semibold text-amber-950 transition hover:bg-amber-100/70 cursor-pointer select-none">
                <input id="is_featured"
                       name="is_featured"
                       type="checkbox"
                       value="1"
                       @checked($valIsFeatured)
                       class="h-4 w-4 rounded border-amber-400 text-amber-600 focus:ring-amber-500 cursor-pointer">
                <span class="flex items-center gap-1.5">
                    <svg class="h-4 w-4 text-amber-500 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                    </svg>
                    <span>Tandai sebagai Portofolio Unggulan</span>
                </span>
            </label>

            {{-- Active / Archive Status Checkbox in Edit Mode --}}
            @if ($isEditMode)
                <label for="is_active_checkbox"
                       class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-medium text-[#334155] cursor-pointer select-none">
                    <span>Status Aktif (ditawarkan saat membuat CV)</span>
                    <input name="is_active"
                           type="hidden"
                           value="0">
                    <input id="is_active_checkbox"
                           name="is_active"
                           type="checkbox"
                           value="1"
                           @checked($valIsActive)
                           class="h-4 w-4 rounded border-[#CBD5E1] text-[#2563EB] focus:ring-[#2563EB] cursor-pointer">
                </label>
            @else
                <input type="hidden" name="is_active" value="1">
            @endif

            {{-- Supporting Document Upload Box (Privat Default, Pict 2) --}}
            <div class="space-y-2.5">
                <div id="attachment-dropzone"
                     class="relative rounded-xl border-2 border-dashed border-[#CBD5E1] bg-slate-50/60 p-4 text-center transition hover:border-[#0284C7] hover:bg-blue-50/30 focus-within:border-[#2563EB] focus-within:ring-2 focus-within:ring-[#2563EB]/25">
                    <label for="attachments" class="block cursor-pointer space-y-1">
                        <span class="block text-xs font-bold text-[#0F172A]">
                            Upload Lampiran Bukti (Privat Default)
                        </span>
                        <span class="block text-[11px] text-[#475569]">
                            Tarik file PDF/JPG/PNG/WebP ke sini · Maks 10 MB/file
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-md bg-white px-2.5 py-1 text-[11px] font-semibold text-[#0284C7] ring-1 ring-slate-200 mt-1">
                            Pilih File
                        </span>
                        <input id="attachments"
                               name="attachments[]"
                               type="file"
                               multiple
                               accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                               class="sr-only">
                    </label>
                    <p id="selected-attachments-list" class="mt-2 hidden text-[11px] font-medium text-[#16A34A] [overflow-wrap:anywhere]"></p>
                </div>

                @error('attachments')
                    <p class="text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                @enderror
                @error('attachments.*')
                    <p class="text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                @enderror

                {{-- Existing Saved Attachments (when editing) --}}
                @if ($isEditMode && $editingItem->attachments->isNotEmpty())
                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#475569]">
                            Lampiran Tersimpan ({{ $editingItem->attachments->count() }})
                        </p>
                        <ul class="space-y-2" role="list">
                            @foreach ($editingItem->attachments as $att)
                                <li class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-xs">
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('master-portfolio.attachments.show', $att) }}"
                                           target="_blank"
                                           class="block truncate font-semibold text-[#0F172A] hover:text-[#2563EB] hover:underline">
                                            {{ $att->file_name }}
                                        </a>
                                        <span class="text-[11px] text-[#64748B]">
                                            {{ $att->formatted_size }} ·
                                            <span class="{{ $att->is_public ? 'text-[#16A34A] font-semibold' : 'text-[#475569]' }}">
                                                {{ $att->is_public ? 'Boleh tampil di CV' : 'Privat' }}
                                            </span>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="submit"
                                                form="att-visibility-form-{{ $att->id }}"
                                                title="{{ $att->is_public ? 'Ubah ke Privat' : 'Izinkan tampil saat publikasi' }}"
                                                class="rounded-md border border-slate-200 px-2 py-1 text-[11px] font-medium text-[#334155] hover:bg-slate-100 cursor-pointer">
                                            {{ $att->is_public ? 'Privatkan' : 'Tampilkan' }}
                                        </button>
                                        <button type="submit"
                                                form="att-delete-form-{{ $att->id }}"
                                                aria-label="Hapus lampiran {{ $att->file_name }}"
                                                class="rounded-md border border-red-200 px-2 py-1 text-[11px] font-medium text-[#DC2626] hover:bg-red-50 cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Primary Submit Button (Pict 2 Bright Blue) --}}
            <button type="submit"
                    id="save-item-btn"
                    class="flex w-full min-h-11 items-center justify-center gap-2 rounded-lg bg-[#2563EB] px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#1D4ED8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] focus-visible:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                <svg id="save-item-spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span id="save-item-label">Simpan ke Master Portfolio</span>
            </button>
        </form>

        {{-- External forms for attachment actions (avoids invalid nested forms) --}}
        @if ($isEditMode && $editingItem->attachments->isNotEmpty())
            @foreach ($editingItem->attachments as $att)
                <form id="att-visibility-form-{{ $att->id }}"
                      method="POST"
                      action="{{ route('master-portfolio.attachments.visibility', $att) }}"
                      class="hidden">
                    @csrf
                    @method('PATCH')
                </form>
                <form id="att-delete-form-{{ $att->id }}"
                      method="POST"
                      action="{{ route('master-portfolio.attachments.destroy', $att) }}"
                      class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </div>
</aside>
