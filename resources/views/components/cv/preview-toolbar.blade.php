@props([
    'code' => 'T1',
    'title' => 'CV Template',
])

<div class="cv-toolbar no-print w-full max-w-[210mm] flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="cv-badge inline-flex items-center gap-2 rounded-full bg-[#0f172a] text-white px-4 py-1.5 text-xs font-medium shadow-xs">
        <span class="cv-badge-code font-bold text-[#93c5fd]">{{ $code }}</span>
        <span>{{ $title }}</span>
    </div>

    <button
        type="button"
        onclick="window.print()"
        class="cv-print-btn inline-flex items-center gap-1.5 rounded-full border border-[#cbd5e1] bg-white hover:bg-slate-50 text-[#111827] px-3.5 py-1.5 text-xs font-semibold shadow-xs cursor-pointer transition"
    >
        <svg class="cv-print-icon w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 9V2h12v7" />
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
            <rect x="6" y="14" width="12" height="8" />
        </svg>
        <span>Cetak / Export PDF</span>
    </button>
</div>
