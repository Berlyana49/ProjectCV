@extends('layouts.master-portfolio')

@section('title', 'Data Diri — Master Portfolio | PortoCV')

@section('full_workspace')
    @php
        $hasSavedPhoto = filled($profile->photo_path);
        $photoUrl = $hasSavedPhoto ? route('master-portfolio.profile.photo', ['v' => optional($profile->updated_at)->timestamp]) : '';
        $hasOld = session()->hasOldInput();
        $initialPrefix = $hasOld ? old('title_prefix') : $profile->title_prefix;
        $initialName = $hasOld ? old('full_name') : ($profile->full_name ?: $user->name);
        $initialSuffix = $hasOld ? old('title_suffix') : $profile->title_suffix;
        $initialProfession = $hasOld ? old('profession') : $profile->profession;
        $initialEmail = $hasOld ? old('email') : ($profile->email ?: $user->email);
        $initialPhone = $hasOld ? old('phone') : $profile->phone;
        $initialAddress = $hasOld ? old('address') : $profile->address;
        $initialBio = $hasOld ? old('biography') : $profile->biography;
        $initialLinkedin = $hasOld ? old('linkedin_url') : $profile->linkedin_url;
        $initialWebsite = $hasOld ? old('website_url') : $profile->website_url;
        $removePhotoChecked = (bool) old('remove_photo', false);

        $fieldLabels = [
            'photo' => 'Foto Profil',
            'title_prefix' => 'Gelar Depan',
            'full_name' => 'Nama Lengkap',
            'title_suffix' => 'Gelar Belakang',
            'profession' => 'Profesi / Jabatan Utama',
            'biography' => 'Biografi / Ringkasan Profil',
            'email' => 'Email Kontak',
            'phone' => 'Nomor Telepon / WhatsApp',
            'address' => 'Alamat / Domisili',
            'linkedin_url' => 'Tautan LinkedIn',
            'website_url' => 'Tautan Website',
        ];
    @endphp

    {{-- Page Header --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <nav aria-label="Breadcrumb" class="mb-2">
                <ol class="flex items-center gap-2 text-xs font-medium text-[#475569]">
                    <li>Master Portfolio</li>
                    <li aria-hidden="true">/</li>
                    <li class="text-[#1E3A5F] font-semibold">Data Diri</li>
                </ol>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#0F172A]">
                Data Diri (Personal Profile)
            </h1>
            <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-[#475569]">
                Lengkapi informasi identitas profesional Anda sekali di Master Portfolio. Data ini menjadi sumber utama header setiap versi CV Anda.
            </p>
        </div>

        @if ($profile->exists && $profile->updated_at)
            <div class="inline-flex items-center gap-2 self-start rounded-full border border-[#CBD5E1] bg-white px-3.5 py-1.5 text-xs font-medium text-[#475569] shadow-2xs">
                <span class="h-2 w-2 rounded-full bg-[#16A34A]" aria-hidden="true"></span>
                <span>Terakhir diperbarui {{ $profile->updated_at->diffForHumans() }}</span>
            </div>
        @endif
    </div>

    @if ($isLocalPreviewUser)
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50/90 px-4 py-3 text-sm text-[#1E3A5F]">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
            </svg>
            <p class="leading-relaxed">
                <strong class="font-semibold">Mode Pratinjau Lokal:</strong>
                Autentikasi belum aktif di rute ini, sehingga form sementara terhubung ke akun
                <span class="font-semibold">{{ $user->email }}</span>. Saat modul Login digabungkan, form otomatis mengikuti pengguna yang sedang masuk.
            </p>
        </div>
    @endif

    {{-- Success Feedback --}}
    @if (session('status'))
        <div id="status-banner"
             role="status"
             aria-live="polite"
             class="mb-6 flex items-center justify-between gap-4 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-900 shadow-2xs">
            <div class="flex items-center gap-3">
                <svg class="h-5 w-5 shrink-0 text-[#16A34A]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
            <button type="button"
                    onclick="this.closest('#status-banner').remove()"
                    aria-label="Tutup notifikasi"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-emerald-800 hover:bg-emerald-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#16A34A] cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    {{-- Focusable Error Summary --}}
    @if ($errors->any())
        <div id="error-summary"
             role="alert"
             tabindex="-1"
             aria-labelledby="error-summary-title"
             class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 sm:p-5 text-red-950 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#DC2626] focus:ring-offset-2">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#DC2626]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                <div class="min-w-0 flex-1">
                    <h2 id="error-summary-title" class="text-sm font-bold text-[#DC2626]">
                        Terdapat {{ $errors->count() }} kesalahan yang perlu diperbaiki:
                    </h2>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                        @foreach ($errors->messages() as $field => $messages)
                            @foreach ($messages as $message)
                                <li>
                                    <a href="#{{ $field }}"
                                       class="font-medium underline underline-offset-2 hover:text-[#DC2626] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] rounded">
                                        {{ $fieldLabels[$field] ?? ucfirst($field) }}: {{ $message }}
                                    </a>
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12 xl:items-start">
        {{-- Left Column: Personal Profile Form --}}
        <form id="personal-profile-form"
              method="POST"
              action="{{ route('master-portfolio.profile.update') }}"
              enctype="multipart/form-data"
              novalidate
              class="xl:col-span-8 space-y-6">
            @csrf
            @method('PUT')

            <input type="hidden" id="remove_photo" name="remove_photo" value="{{ $removePhotoChecked ? '1' : '0' }}">

            {{-- Section 1: Foto Profil --}}
            <fieldset class="rounded-xl border border-[#CBD5E1] bg-white p-5 sm:p-6 shadow-2xs">
                <legend class="sr-only">Foto Profil</legend>
                <div class="mb-4 flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-base font-bold text-[#0F172A]">Foto Profil</h2>
                        <p class="text-xs text-[#475569]">Opsional. Dapat ditampilkan atau disembunyikan per template di CV Builder.</p>
                    </div>
                </div>

                <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="relative shrink-0">
                        <div id="photo-preview-frame"
                             class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl border border-[#CBD5E1] bg-[#E9EEF5] text-[#1E3A5F] shadow-2xs">
                            <img id="photo-preview-img"
                                 src="{{ ($hasSavedPhoto && ! $removePhotoChecked) ? $photoUrl : '' }}"
                                 alt="Foto profil {{ $initialName }}"
                                 width="96"
                                 height="96"
                                 class="{{ ($hasSavedPhoto && ! $removePhotoChecked) ? 'h-full w-full object-cover' : 'hidden h-full w-full object-cover' }}">
                            <span id="photo-preview-initials"
                                  class="{{ ($hasSavedPhoto && ! $removePhotoChecked) ? 'hidden' : 'text-xl font-bold tracking-tight select-none' }}">
                                {{ $profile->initials ?: 'CV' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex-1 min-w-0 space-y-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <label for="photo"
                                   class="relative inline-flex min-h-11 items-center gap-2 rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-sm font-semibold text-[#0F172A] shadow-2xs transition hover:border-[#1E3A5F] hover:bg-slate-50 focus-within:ring-2 focus-within:ring-[#2563EB] focus-within:ring-offset-2 cursor-pointer">
                                <svg class="h-4 w-4 text-[#1E3A5F]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                </svg>
                                <span id="photo-upload-label">{{ $hasSavedPhoto ? 'Ganti Foto' : 'Unggah Foto' }}</span>
                                <input id="photo"
                                       name="photo"
                                       type="file"
                                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                       aria-describedby="photo-hint @error('photo') photo-error @enderror"
                                       @error('photo') aria-invalid="true" @enderror
                                       class="sr-only">
                            </label>

                            <button type="button"
                                    id="toggle-remove-photo-btn"
                                    data-has-saved="{{ $hasSavedPhoto ? '1' : '0' }}"
                                    class="{{ ($hasSavedPhoto && ! $removePhotoChecked) ? 'inline-flex' : 'hidden' }} min-h-11 items-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-[#DC2626] transition hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626] focus-visible:ring-offset-2 cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                                <span>Hapus Foto</span>
                            </button>

                            <button type="button"
                                    id="undo-remove-photo-btn"
                                    class="{{ ($hasSavedPhoto && $removePhotoChecked) ? 'inline-flex' : 'hidden' }} min-h-11 items-center gap-2 rounded-lg border border-[#CBD5E1] bg-slate-50 px-4 py-2 text-sm font-semibold text-[#1E3A5F] transition hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] focus-visible:ring-offset-2 cursor-pointer">
                                Batalkan Hapus Foto
                            </button>
                        </div>

                        <p id="photo-hint" class="text-xs text-[#475569]">
                            Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB. Foto disimpan secara privat.
                        </p>
                        <p id="photo-client-status" class="hidden text-xs font-medium text-[#1E3A5F]" aria-live="polite"></p>

                        @error('photo')
                            <p id="photo-error" class="text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Section 2: Identitas & Profesi --}}
            <fieldset class="rounded-xl border border-[#CBD5E1] bg-white p-5 sm:p-6 shadow-2xs space-y-5">
                <legend class="sr-only">Identitas dan Profesi</legend>
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-[#0F172A]">Identitas &amp; Profesi</h2>
                    <p class="text-xs text-[#475569]">Bidang bertanda <span class="font-semibold text-[#DC2626]">*</span> wajib diisi.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-12">
                    <div class="sm:col-span-3">
                        <label for="title_prefix" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                            Gelar Depan
                        </label>
                        <input id="title_prefix"
                               name="title_prefix"
                               type="text"
                               value="{{ $initialPrefix }}"
                               autocomplete="honorific-prefix"
                               placeholder="Ir. / Dr."
                               maxlength="50"
                               aria-describedby="title_prefix-hint @error('title_prefix') title_prefix-error @enderror"
                               @error('title_prefix') aria-invalid="true" @enderror
                               class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('title_prefix') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                        <p id="title_prefix-hint" class="mt-1 text-xs text-[#475569]">Opsional</p>
                        @error('title_prefix')
                            <p id="title_prefix-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-6">
                        <label for="full_name" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                            Nama Lengkap <span class="text-[#DC2626]" aria-hidden="true">*</span>
                            <span class="sr-only">(wajib diisi)</span>
                        </label>
                        <input id="full_name"
                               name="full_name"
                               type="text"
                               required
                               value="{{ $initialName }}"
                               autocomplete="name"
                               placeholder="Contoh: Asep Surahmat"
                               maxlength="150"
                               @error('full_name') aria-invalid="true" aria-describedby="full_name-error" @enderror
                               class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('full_name') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                        @error('full_name')
                            <p id="full_name-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-3">
                        <label for="title_suffix" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                            Gelar Belakang
                        </label>
                        <input id="title_suffix"
                               name="title_suffix"
                               type="text"
                               value="{{ $initialSuffix }}"
                               autocomplete="honorific-suffix"
                               placeholder="S.Kom., M.Kom."
                               maxlength="80"
                               aria-describedby="title_suffix-hint @error('title_suffix') title_suffix-error @enderror"
                               @error('title_suffix') aria-invalid="true" @enderror
                               class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('title_suffix') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                        <p id="title_suffix-hint" class="mt-1 text-xs text-[#475569]">Opsional</p>
                        @error('title_suffix')
                            <p id="title_suffix-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="profession" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                        Profesi / Jabatan Utama <span class="text-[#DC2626]" aria-hidden="true">*</span>
                        <span class="sr-only">(wajib diisi)</span>
                    </label>
                    <input id="profession"
                           name="profession"
                           type="text"
                           required
                           value="{{ $initialProfession }}"
                           autocomplete="organization-title"
                           placeholder="Contoh: Dosen & Professional IT Trainer"
                           maxlength="150"
                           aria-describedby="profession-hint @error('profession') profession-error @enderror"
                           @error('profession') aria-invalid="true" @enderror
                           class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('profession') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                    <p id="profession-hint" class="mt-1.5 text-xs text-[#475569]">
                        Digunakan sebagai headline default profil; Anda tetap bisa menyesuaikannya per versi CV di CV Builder.
                    </p>
                    @error('profession')
                        <p id="profession-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label for="biography" class="block text-sm font-semibold text-[#0F172A]">
                            Biografi / Ringkasan Profesional
                        </label>
                        <span class="text-xs font-medium text-[#475569] tabular-nums">
                            <span id="biography-count">{{ mb_strlen((string) $initialBio) }}</span> / 2.000
                        </span>
                    </div>
                    <textarea id="biography"
                              name="biography"
                              rows="4"
                              maxlength="2000"
                              placeholder="Tuliskan ringkasan singkat pengalaman, bidang keahlian utama, dan pencapaian karier Anda..."
                              aria-describedby="biography-hint @error('biography') biography-error @enderror"
                              @error('biography') aria-invalid="true" @enderror
                              class="w-full rounded-lg border px-3.5 py-2.5 text-base sm:text-sm leading-relaxed text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('biography') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">{{ $initialBio }}</textarea>
                    <p id="biography-hint" class="mt-1.5 text-xs text-[#475569]">
                        Idealnya 2–4 kalimat ringkas yang menggambarkan nilai profesional Anda.
                    </p>
                    @error('biography')
                        <p id="biography-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>

            {{-- Section 3: Kontak & Alamat --}}
            <fieldset class="rounded-xl border border-[#CBD5E1] bg-white p-5 sm:p-6 shadow-2xs space-y-5">
                <legend class="sr-only">Kontak dan Alamat</legend>
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-[#0F172A]">Kontak &amp; Domisili</h2>
                    <p class="text-xs text-[#475569]">Informasi kontak yang dicantumkan pada header CV atau surat lamaran.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                            Email Kontak <span class="text-[#DC2626]" aria-hidden="true">*</span>
                            <span class="sr-only">(wajib diisi)</span>
                        </label>
                        <input id="email"
                               name="email"
                               type="email"
                               required
                               value="{{ $initialEmail }}"
                               autocomplete="email"
                               placeholder="nama@domain.com"
                               maxlength="150"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('email') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                        @error('email')
                            <p id="email-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                            Nomor Telepon / WhatsApp
                        </label>
                        <input id="phone"
                               name="phone"
                               type="tel"
                               value="{{ $initialPhone }}"
                               autocomplete="tel"
                               placeholder="+62 812-3456-7890"
                               maxlength="30"
                               aria-describedby="phone-hint @error('phone') phone-error @enderror"
                               @error('phone') aria-invalid="true" @enderror
                               class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('phone') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                        <p id="phone-hint" class="mt-1 text-xs text-[#475569]">Contoh: +62 812-3456-7890</p>
                        @error('phone')
                            <p id="phone-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                        Alamat / Domisili
                    </label>
                    <textarea id="address"
                              name="address"
                              rows="2"
                              maxlength="500"
                              autocomplete="street-address"
                              placeholder="Contoh: Kota Bandung, Jawa Barat, Indonesia"
                              aria-describedby="address-hint @error('address') address-error @enderror"
                              @error('address') aria-invalid="true" @enderror
                              class="w-full rounded-lg border px-3.5 py-2.5 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('address') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">{{ $initialAddress }}</textarea>
                    <p id="address-hint" class="mt-1 text-xs text-[#475569]">
                        Untuk CV modern dan ATS, cukup cantumkan kota dan provinsi atau alamat lengkap sesuai kebutuhan.
                    </p>
                    @error('address')
                        <p id="address-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>

            {{-- Section 4: Tautan Profesional --}}
            <fieldset class="rounded-xl border border-[#CBD5E1] bg-white p-5 sm:p-6 shadow-2xs space-y-5">
                <legend class="sr-only">Tautan Profesional</legend>
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-[#0F172A]">Tautan Profesional</h2>
                    <p class="text-xs text-[#475569]">Tautan dapat diklik pada hasil ekspor PDF dan CV publik.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="linkedin_url" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                            URL LinkedIn
                        </label>
                        <input id="linkedin_url"
                               name="linkedin_url"
                               type="url"
                               value="{{ $initialLinkedin }}"
                               placeholder="https://linkedin.com/in/username"
                               maxlength="255"
                               aria-describedby="linkedin_url-hint @error('linkedin_url') linkedin_url-error @enderror"
                               @error('linkedin_url') aria-invalid="true" @enderror
                               class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('linkedin_url') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                        <p id="linkedin_url-hint" class="mt-1 text-xs text-[#475569]">Contoh: linkedin.com/in/asepsurahmat</p>
                        @error('linkedin_url')
                            <p id="linkedin_url-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="website_url" class="block text-sm font-semibold text-[#0F172A] mb-1.5">
                            URL Website / Portofolio
                        </label>
                        <input id="website_url"
                               name="website_url"
                               type="url"
                               value="{{ $initialWebsite }}"
                               placeholder="https://websiteanda.com"
                               maxlength="255"
                               aria-describedby="website_url-hint @error('website_url') website_url-error @enderror"
                               @error('website_url') aria-invalid="true" @enderror
                               class="w-full min-h-11 rounded-lg border px-3.5 py-2 text-base sm:text-sm text-[#0F172A] placeholder:text-slate-400 transition focus:outline-none focus:ring-2 focus:ring-offset-1 {{ $errors->has('website_url') ? 'border-[#DC2626] focus:ring-[#DC2626]' : 'border-[#CBD5E1] focus:border-[#2563EB] focus:ring-[#2563EB]' }}">
                        <p id="website_url-hint" class="mt-1 text-xs text-[#475569]">Website pribadi, GitHub, Google Scholar, atau blog.</p>
                        @error('website_url')
                            <p id="website_url-error" class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </fieldset>

            {{-- Form Action Footer --}}
            <div class="flex flex-col-reverse gap-3 rounded-xl border border-[#CBD5E1] bg-white p-4 sm:flex-row sm:items-center sm:justify-between shadow-2xs">
                <p id="dirty-state-text" class="text-xs font-medium text-[#475569]" aria-live="polite">
                    Pastikan data diri sudah sesuai sebelum disimpan.
                </p>

                <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                    <a href="{{ route('master-portfolio.profile.edit') }}"
                       class="inline-flex min-h-11 items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-sm font-semibold text-[#475569] transition hover:bg-slate-50 hover:text-[#0F172A] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#1E3A5F] focus-visible:ring-offset-2">
                        Muat Ulang
                    </a>

                    <button type="submit"
                            id="save-profile-btn"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-[#2563EB] px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#1D4ED8] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] focus-visible:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                        <svg id="save-spinner" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <svg id="save-icon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span id="save-label">Simpan Data Diri</span>
                    </button>
                </div>
            </div>
        </form>

        {{-- Right Column: Live Identity Card Preview --}}
        <aside class="xl:col-span-4 xl:sticky xl:top-6" aria-label="Pratinjau Kartu Identitas">
            <div class="rounded-xl border border-[#CBD5E1] bg-white shadow-xs overflow-hidden">
                <div class="border-b border-slate-100 bg-[#E9EEF5]/60 px-5 py-3.5 flex items-center justify-between gap-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#1E3A5F]">
                        Pratinjau Identitas CV
                    </h2>
                    <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-semibold text-[#2563EB] ring-1 ring-blue-200">
                        Live
                    </span>
                </div>

                <div class="p-5 sm:p-6 space-y-5">
                    {{-- Header Identity --}}
                    <div class="flex items-start gap-4">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[#CBD5E1] bg-[#1E3A5F] text-white">
                            <img id="card-preview-img"
                                 src="{{ ($hasSavedPhoto && ! $removePhotoChecked) ? $photoUrl : '' }}"
                                 alt="Pratinjau foto profil"
                                 width="64"
                                 height="64"
                                 class="{{ ($hasSavedPhoto && ! $removePhotoChecked) ? 'h-full w-full object-cover' : 'hidden h-full w-full object-cover' }}">
                            <span id="card-preview-initials"
                                  class="{{ ($hasSavedPhoto && ! $removePhotoChecked) ? 'hidden' : 'text-base font-bold tracking-tight select-none' }}">
                                {{ $profile->initials ?: 'CV' }}
                            </span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 id="card-preview-name" class="text-lg font-bold leading-snug text-[#0F172A] [overflow-wrap:anywhere]">
                                {{ trim(($initialPrefix ? $initialPrefix.' ' : '').($initialName ?: 'Nama Lengkap Anda').($initialSuffix ? ', '.$initialSuffix : '')) }}
                            </h3>
                            <p id="card-preview-profession" class="mt-0.5 text-sm font-semibold text-[#2563EB] [overflow-wrap:anywhere]">
                                {{ $initialProfession ?: 'Profesi / Jabatan Utama' }}
                            </p>
                        </div>
                    </div>

                    {{-- Contact Details --}}
                    <div class="space-y-2.5 border-t border-slate-100 pt-4 text-xs text-[#475569]">
                        <div class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#1E3A5F]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                            <span id="card-preview-email" class="min-w-0 flex-1 [overflow-wrap:anywhere]">
                                {{ $initialEmail ?: 'email@domain.com' }}
                            </span>
                        </div>

                        <div id="card-preview-phone-row" class="{{ filled($initialPhone) ? 'flex' : 'hidden' }} items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#1E3A5F]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            <span id="card-preview-phone" class="min-w-0 flex-1 [overflow-wrap:anywhere]">{{ $initialPhone }}</span>
                        </div>

                        <div id="card-preview-address-row" class="{{ filled($initialAddress) ? 'flex' : 'hidden' }} items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#1E3A5F]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span id="card-preview-address" class="min-w-0 flex-1 [overflow-wrap:anywhere]">{{ $initialAddress }}</span>
                        </div>

                        <div id="card-preview-linkedin-row" class="{{ filled($initialLinkedin) ? 'flex' : 'hidden' }} items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#1E3A5F]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                            </svg>
                            <span id="card-preview-linkedin" class="min-w-0 flex-1 text-[#2563EB] [overflow-wrap:anywhere]">{{ $initialLinkedin }}</span>
                        </div>

                        <div id="card-preview-website-row" class="{{ filled($initialWebsite) ? 'flex' : 'hidden' }} items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#1E3A5F]" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                            <span id="card-preview-website" class="min-w-0 flex-1 text-[#2563EB] [overflow-wrap:anywhere]">{{ $initialWebsite }}</span>
                        </div>
                    </div>

                    {{-- Bio Snippet --}}
                    <div id="card-preview-bio-box" class="{{ filled($initialBio) ? '' : 'hidden' }} border-t border-slate-100 pt-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#1E3A5F] mb-1">
                            Ringkasan Profil
                        </p>
                        <p id="card-preview-bio" class="text-xs leading-relaxed text-[#475569] whitespace-pre-line [overflow-wrap:anywhere]">{{ $initialBio }}</p>
                    </div>
                </div>

                <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 text-[11px] leading-relaxed text-[#475569]">
                    Pratinjau ini mencerminkan data Master Profile Anda. Pemilihan tampil/sembunyi foto dan penyesuaian judul tetap dapat diatur terpisah pada tiap CV.
                </div>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('personal-profile-form');
        if (!form) return;

        const errorSummary = document.getElementById('error-summary');
        if (errorSummary) {
            errorSummary.focus({ preventScroll: false });
        }

        // Track dirty state for unsaved-changes guard
        let isDirty = false;
        let isSubmitting = false;
        const dirtyText = document.getElementById('dirty-state-text');
        const saveBtn = document.getElementById('save-profile-btn');
        const saveSpinner = document.getElementById('save-spinner');
        const saveIcon = document.getElementById('save-icon');
        const saveLabel = document.getElementById('save-label');

        const markDirty = () => {
            if (isDirty) return;
            isDirty = true;
            if (dirtyText) {
                dirtyText.textContent = 'Ada perubahan yang belum disimpan.';
                dirtyText.classList.remove('text-[#475569]');
                dirtyText.classList.add('text-[#1E3A5F]', 'font-semibold');
            }
        };

        window.addEventListener('beforeunload', (event) => {
            if (isDirty && !isSubmitting) {
                event.preventDefault();
                event.returnValue = '';
            }
        });

        form.addEventListener('submit', () => {
            isSubmitting = true;
            if (saveBtn) saveBtn.disabled = true;
            if (saveSpinner) saveSpinner.classList.remove('hidden');
            if (saveIcon) saveIcon.classList.add('hidden');
            if (saveLabel) saveLabel.textContent = 'Menyimpan...';
        });

        // Clear inline field error styling as soon as the user fixes input
        form.querySelectorAll('input, textarea').forEach((input) => {
            input.addEventListener('input', () => {
                markDirty();
                if (input.getAttribute('aria-invalid') === 'true' && input.checkValidity()) {
                    input.removeAttribute('aria-invalid');
                    input.classList.remove('border-[#DC2626]', 'focus:ring-[#DC2626]');
                    input.classList.add('border-[#CBD5E1]', 'focus:border-[#2563EB]', 'focus:ring-[#2563EB]');
                }
            });
        });

        // Live character counter for biography
        const bioInput = document.getElementById('biography');
        const bioCount = document.getElementById('biography-count');
        if (bioInput && bioCount) {
            bioInput.addEventListener('input', () => {
                bioCount.textContent = String([...bioInput.value].length);
            });
        }

        // Live Identity Card preview sync
        const prefixInput = document.getElementById('title_prefix');
        const nameInput = document.getElementById('full_name');
        const suffixInput = document.getElementById('title_suffix');
        const professionInput = document.getElementById('profession');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        const addressInput = document.getElementById('address');
        const linkedinInput = document.getElementById('linkedin_url');
        const websiteInput = document.getElementById('website_url');

        const previewName = document.getElementById('card-preview-name');
        const previewProfession = document.getElementById('card-preview-profession');
        const previewEmail = document.getElementById('card-preview-email');
        const previewPhone = document.getElementById('card-preview-phone');
        const previewPhoneRow = document.getElementById('card-preview-phone-row');
        const previewAddress = document.getElementById('card-preview-address');
        const previewAddressRow = document.getElementById('card-preview-address-row');
        const previewLinkedin = document.getElementById('card-preview-linkedin');
        const previewLinkedinRow = document.getElementById('card-preview-linkedin-row');
        const previewWebsite = document.getElementById('card-preview-website');
        const previewWebsiteRow = document.getElementById('card-preview-website-row');
        const previewBio = document.getElementById('card-preview-bio');
        const previewBioBox = document.getElementById('card-preview-bio-box');
        const formInitials = document.getElementById('photo-preview-initials');
        const cardInitials = document.getElementById('card-preview-initials');

        const computeInitials = (fullName) => {
            const parts = fullName.trim().split(/\s+/).filter(Boolean);
            if (!parts.length) return 'CV';
            let res = [...parts[0]][0].toUpperCase();
            if (parts.length > 1) res += [...parts[parts.length - 1]][0].toUpperCase();
            return res;
        };

        const syncIdentityPreview = () => {
            const prefix = (prefixInput?.value || '').trim();
            const fullName = (nameInput?.value || '').trim() || 'Nama Lengkap Anda';
            const suffix = (suffixInput?.value || '').trim();
            const base = [prefix, fullName].filter(Boolean).join(' ');
            const formatted = suffix ? `${base}, ${suffix}` : base;

            if (previewName) previewName.textContent = formatted;
            const initials = computeInitials(nameInput?.value || '');
            if (formInitials) formInitials.textContent = initials;
            if (cardInitials) cardInitials.textContent = initials;

            if (previewProfession) {
                previewProfession.textContent = (professionInput?.value || '').trim() || 'Profesi / Jabatan Utama';
            }
            if (previewEmail) {
                previewEmail.textContent = (emailInput?.value || '').trim() || 'email@domain.com';
            }

            const toggleRow = (input, textEl, rowEl) => {
                if (!input || !textEl || !rowEl) return;
                const val = input.value.trim();
                textEl.textContent = val;
                rowEl.classList.toggle('hidden', !val);
                rowEl.classList.toggle('flex', Boolean(val));
            };

            toggleRow(phoneInput, previewPhone, previewPhoneRow);
            toggleRow(addressInput, previewAddress, previewAddressRow);
            toggleRow(linkedinInput, previewLinkedin, previewLinkedinRow);
            toggleRow(websiteInput, previewWebsite, previewWebsiteRow);

            if (bioInput && previewBio && previewBioBox) {
                const bioVal = bioInput.value.trim();
                previewBio.textContent = bioVal;
                previewBioBox.classList.toggle('hidden', !bioVal);
            }
        };

        [
            prefixInput,
            nameInput,
            suffixInput,
            professionInput,
            emailInput,
            phoneInput,
            addressInput,
            linkedinInput,
            websiteInput,
            bioInput
        ].forEach((el) => el && el.addEventListener('input', syncIdentityPreview));

        // Photo Upload + Remove Preview Handling
        const photoInput = document.getElementById('photo');
        const removeInput = document.getElementById('remove_photo');
        const formImg = document.getElementById('photo-preview-img');
        const cardImg = document.getElementById('card-preview-img');
        const removeBtn = document.getElementById('toggle-remove-photo-btn');
        const undoRemoveBtn = document.getElementById('undo-remove-photo-btn');
        const photoClientStatus = document.getElementById('photo-client-status');
        const uploadLabel = document.getElementById('photo-upload-label');

        const savedPhotoSrc = @json($photoUrl);
        let activeObjectUrl = null;

        const showPhotoPreview = (src) => {
            [
                [formImg, formInitials],
                [cardImg, cardInitials]
            ].forEach(([imgEl, initEl]) => {
                if (!imgEl || !initEl) return;
                if (src) {
                    imgEl.src = src;
                    imgEl.classList.remove('hidden');
                    initEl.classList.add('hidden');
                } else {
                    imgEl.removeAttribute('src');
                    imgEl.classList.add('hidden');
                    initEl.classList.remove('hidden');
                }
            });
        };

        if (photoInput) {
            photoInput.addEventListener('change', () => {
                markDirty();
                const file = photoInput.files && photoInput.files[0];

                if (activeObjectUrl) {
                    URL.revokeObjectURL(activeObjectUrl);
                    activeObjectUrl = null;
                }

                if (!file) {
                    return;
                }

                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    if (photoClientStatus) {
                        photoClientStatus.textContent = 'Format file tidak didukung. Pilih gambar JPG, PNG, atau WebP.';
                        photoClientStatus.classList.remove('hidden', 'text-[#1E3A5F]');
                        photoClientStatus.classList.add('text-[#DC2626]');
                    }
                    photoInput.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    if (photoClientStatus) {
                        photoClientStatus.textContent = 'Ukuran gambar melebihi 2 MB. Pilih gambar yang lebih kecil.';
                        photoClientStatus.classList.remove('hidden', 'text-[#1E3A5F]');
                        photoClientStatus.classList.add('text-[#DC2626]');
                    }
                    photoInput.value = '';
                    return;
                }

                activeObjectUrl = URL.createObjectURL(file);
                showPhotoPreview(activeObjectUrl);

                if (removeInput) removeInput.value = '0';
                if (undoRemoveBtn) undoRemoveBtn.classList.add('hidden');
                if (removeBtn) {
                    removeBtn.classList.remove('hidden');
                    removeBtn.classList.add('inline-flex');
                }
                if (uploadLabel) uploadLabel.textContent = 'Ganti Foto';
                if (photoClientStatus) {
                    photoClientStatus.textContent = `Foto dipilih: ${file.name} (klik Simpan Data Diri untuk mengunggah).`;
                    photoClientStatus.classList.remove('hidden', 'text-[#DC2626]');
                    photoClientStatus.classList.add('text-[#1E3A5F]');
                }
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                markDirty();
                if (activeObjectUrl) {
                    URL.revokeObjectURL(activeObjectUrl);
                    activeObjectUrl = null;
                }
                if (photoInput) photoInput.value = '';

                const hadSaved = removeBtn.dataset.hasSaved === '1';
                if (removeInput) removeInput.value = hadSaved ? '1' : '0';

                showPhotoPreview('');
                removeBtn.classList.add('hidden');
                removeBtn.classList.remove('inline-flex');

                if (hadSaved && undoRemoveBtn) {
                    undoRemoveBtn.classList.remove('hidden');
                    undoRemoveBtn.classList.add('inline-flex');
                }
                if (uploadLabel) uploadLabel.textContent = 'Unggah Foto';
                if (photoClientStatus) {
                    photoClientStatus.textContent = hadSaved
                        ? 'Foto akan dihapus setelah Anda menekan Simpan Data Diri.'
                        : 'Pilihan foto dibersihkan.';
                    photoClientStatus.classList.remove('hidden', 'text-[#DC2626]');
                    photoClientStatus.classList.add('text-[#1E3A5F]');
                }
            });
        }

        if (undoRemoveBtn) {
            undoRemoveBtn.addEventListener('click', () => {
                markDirty();
                if (removeInput) removeInput.value = '0';
                showPhotoPreview(savedPhotoSrc);
                undoRemoveBtn.classList.add('hidden');
                undoRemoveBtn.classList.remove('inline-flex');
                if (removeBtn) {
                    removeBtn.classList.remove('hidden');
                    removeBtn.classList.add('inline-flex');
                }
                if (uploadLabel) uploadLabel.textContent = 'Ganti Foto';
                if (photoClientStatus) {
                    photoClientStatus.textContent = '';
                    photoClientStatus.classList.add('hidden');
                }
            });
        }
    })();
</script>
@endpush
