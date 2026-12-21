@extends('layouts.cv-app')

@section('title', 'Dashboard Super Administrator')
@section('body_class', 'min-h-dvh bg-slate-100 text-slate-800 antialiased')

@section('body')
    <div class="min-h-dvh flex">
        <!-- Sidebar -->
        <div class="shrink-0">
            <div class="sticky top-0 h-dvh">
                @include('cv.partials.projectcv-sidebar', [
                    'activeMenu' => 'dashboard',
                    'panelSubtitle' => 'Panel Super Admin',
                ])
            </div>
        </div>

        <!-- Konten Utama -->
        <main class="flex-1 p-8">
            <header class="mb-8">
                <h2 class="text-2xl font-bold text-slate-900">Dashboard Super Administrator</h2>
                <p class="text-slate-500 mt-1">Mengelola sistem, pengguna, template, dan konfigurasi.</p>
            </header>

            <!-- Kartu Statistik Ringkas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Manajemen Sistem</p>
                    <p class="text-xl font-bold text-slate-900 mt-2">Aktif</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Manajemen Pengguna</p>
                    <p class="text-xl font-bold text-slate-900 mt-2">Kelola Akun</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Template Global</p>
                    <p class="text-xl font-bold text-slate-900 mt-2">Atur Template CV</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Konfigurasi Aplikasi</p>
                    <p class="text-xl font-bold text-slate-900 mt-2">Pengaturan Inti</p>
                </div>
            </div>

            <!-- Area Ringkasan -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="text-lg font-semibold text-slate-900 mb-3">Menu Utama</h3>
                <ul class="space-y-2 text-sm text-slate-600 list-disc list-inside">
                    <li>Manajemen Sistem</li>
                    <li>Manajemen Pengguna</li>
                    <li>Manajemen Template Global</li>
                    <li>Konfigurasi Aplikasi</li>
                </ul>
            </div>
        </main>
    </div>
@endsection
