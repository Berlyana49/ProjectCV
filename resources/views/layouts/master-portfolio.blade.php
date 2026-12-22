@php
    $sidebarCategories = $sidebarCategories ?? [];
    $activeSubmoduleSlug = $activeSubmoduleSlug ?? 'personal-profile';
    $mpSearchAction = $mpSearchAction ?? (
        $activeSubmoduleSlug !== 'personal-profile'
            ? route('master-portfolio.category', ['category' => $activeSubmoduleSlug])
            : route('master-portfolio.category', ['category' => 'education'])
    );
    $mpSearchValue = $mpSearchValue ?? ($filters['q'] ?? '');
@endphp

@extends('layouts.workspace', [
    'activeNav' => 'master-portfolio',
    'profile' => $profile ?? null,
    'user' => $user ?? null,
    'searchAction' => $mpSearchAction,
    'searchPlaceholder' => 'Cari judul, institusi, klien, atau tag...',
    'searchValue' => $mpSearchValue,
])

@section('title', 'Master Portfolio — PortoCV')

@push('styles')
    <style>
        .mp-workspace-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
        @media (min-width: 1024px) {
            .mp-workspace-grid {
                grid-template-columns: 260px minmax(0, 1fr);
                gap: 24px;
            }
        }
        .mp-submodule-active {
            background-color: #E6F1FA;
            color: #132C46;
            font-weight: 700;
        }
    </style>
@endpush

@section('search_hidden_inputs')
    @if (isset($filters))
        @if (($filters['status'] ?? 'active') !== 'active')
            <input type="hidden" name="status" value="{{ $filters['status'] }}">
        @endif
        @if (($filters['tag'] ?? '') !== '')
            <input type="hidden" name="tag" value="{{ $filters['tag'] }}">
        @endif
        @if ($filters['year'] ?? null)
            <input type="hidden" name="year" value="{{ $filters['year'] }}">
        @endif
        @if ($filters['featured'] ?? false)
            <input type="hidden" name="featured" value="1">
        @endif
        @if (($filters['sort'] ?? 'featured_latest') !== 'featured_latest')
            <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
        @endif
    @endif
@endsection

@section('content')
    {{-- Page Heading & Primary Action --}}
    @hasSection('mp_header')
        @yield('mp_header')
    @else
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Master Portfolio</h1>
                <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                    Satu sumber data seluruh riwayat profesional dalam 17 submodul terstruktur.
                </p>
            </div>
            @yield('mp_header_action')
        </div>
    @endif

    {{-- Mobile Horizontal Submodule Strip --}}
    @include('master-portfolio.partials.mobile-submodule-strip', [
        'sidebarCategories' => $sidebarCategories,
        'activeSubmoduleSlug' => $activeSubmoduleSlug,
    ])

    {{-- 2-Column Master Portfolio Workspace: 17 Submodules Card + Main Table/Form --}}
    <div class="mp-workspace-grid">
        {{-- Left Submodule Navigation Card --}}
        <aside class="hidden lg:block rounded-xl border border-[#E2E8F0] bg-white p-3.5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            @include('master-portfolio.partials.sidebar-links', [
                'sidebarCategories' => $sidebarCategories,
                'activeSubmoduleSlug' => $activeSubmoduleSlug,
            ])
        </aside>

        {{-- Right Main Column --}}
        <div class="min-w-0 space-y-4">
            @yield('full_workspace')
        </div>
    </div>
@endsection
