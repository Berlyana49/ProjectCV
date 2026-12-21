@extends('layouts.cv-app')

@section('title', 'Dashboard Registered User')
@section('body_class', 'min-h-dvh bg-slate-100 text-slate-800 antialiased')

@section('body')
    <div class="min-h-dvh flex">
        <!-- Sidebar -->
        <div class="shrink-0">
            <div class="sticky top-0 h-dvh">
                @include('cv.partials.projectcv-sidebar', [
                    'activeMenu' => 'dashboard',
                    'panelSubtitle' => 'Panel Registered User',
                ])
            </div>
        </div>

        <!-- Konten Utama -->
        <main class="flex-1 p-8">
            <header class="mb-8">
                <h2 class="text-2xl font-bold text-slate-900">Dashboard Registered User</h2>
                <p class="text-slate-500 mt-1">Mengelola portofolio, versi CV, template, ekspor, dan publikasi miliknya.</p>
            </header>

            <!-- Kartu Fitur Ringkas -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Portofolio Saya</p>
                    <p class="text-xl font-bold text-slate-900 mt-2">Kelola Proyek</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Versi CV Saya</p>
                    <p class="text-xl font-bold text-slate-900 mt-2">Atur &amp; Edit CV</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <p class="text-sm text-slate-500">Template &amp; Ekspor CV</p>
                    <p class="text-xl font-bold text-slate-900 mt-2">Pilih &amp; Unduh</p>
                </div>
            </div>

            <!-- Area Ringkasan -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                <h3 class="text-lg font-semibold text-slate-900 mb-3">Menu Utama</h3>
                <ul class="space-y-2 text-sm text-slate-600 list-disc list-inside">
                    <li>Portofolio Saya</li>
                    <li>Versi CV Saya</li>
                    <li>Pilih Template</li>
                    <li>Ekspor CV</li>
                    <li>Pengaturan Publikasi &amp; Tautan Publik</li>
                </ul>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-4 text-sm">
                    <a href="#" class="text-indigo-600 hover:underline font-medium">Lihat Contoh Tautan Publik CV</a>
                    <span class="text-slate-300">|</span>
                    <a href="/login" class="text-red-600 hover:underline font-medium">Kembali ke Login</a>
                </div>
            </div>
        </main>
    </div>
@endsection
