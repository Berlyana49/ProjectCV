@extends('layouts.admin', [
    'activeNav' => 'backup-retensi',
    'searchAction' => route('admin.backup'),
    'searchPlaceholder' => 'Cari riwayat backup sistem...',
    'searchValue' => $search,
])

@section('title', 'Backup & Retensi — PortoCV Admin')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Backup &amp; Retensi</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Pantau kapasitas object storage, atur kebijakan retensi otomatis, dan jalankan backup manual.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.backup.run') }}">
            @csrf
            <button type="submit"
                    class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] cursor-pointer">
                Jalankan Backup Sekarang
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 items-start">
        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
            <h2 class="text-[14px] font-bold text-[#132C46]">Penggunaan Penyimpanan</h2>

            <div>
                <div class="flex items-center justify-between gap-2 text-[12px]">
                    <span class="text-[#334155]">{{ $storage['label'] }}</span>
                    <span class="font-bold text-[#132C46] tabular-nums">{{ $storage['used_label'] }}</span>
                </div>
                <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-[#E2E8F0]" role="progressbar" aria-valuenow="{{ $storage['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-full rounded-full bg-[#2B77C5]" style="width: {{ $storage['percent'] }}%;"></div>
                </div>
                <p class="mt-2 text-[11.5px] text-[#64748B]">Basis data aktif: {{ $storage['database_label'] }}</p>
            </div>
        </section>

        <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <h2 class="text-[14px] font-bold text-[#132C46]">Kebijakan Jadwal &amp; Retensi</h2>

            <form method="POST" action="{{ route('admin.backup.policy') }}" class="mt-4 space-y-3.5 text-[12.5px]">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label for="backup-schedule" class="block text-xs font-semibold text-[#334155]">Jadwal Otomatis</label>
                        <select id="backup-schedule" name="schedule"
                                class="mt-1 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none">
                            <option value="daily_02" @selected($policy['schedule'] === 'daily_02')>Harian (02:00 WIB)</option>
                            <option value="weekly_sun" @selected($policy['schedule'] === 'weekly_sun')>Mingguan (Minggu, 02:00 WIB)</option>
                            <option value="monthly_1" @selected($policy['schedule'] === 'monthly_1')>Bulanan (Tanggal 1)</option>
                        </select>
                    </div>
                    <div>
                        <label for="retention-days" class="block text-xs font-semibold text-[#334155]">Retensi (Hari)</label>
                        <input id="retention-days" name="retention_days" type="number" min="7" max="365" required
                               value="{{ old('retention_days', $policy['retention_days']) }}"
                               class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none">
                    </div>
                </div>

                <label class="flex items-center gap-2 text-[12px] text-[#334155] cursor-pointer">
                    <input type="checkbox" name="include_attachments" value="1"
                           @checked($policy['include_attachments'])
                           class="rounded border-[#CBD5E1]">
                    Sertakan file lampiran privat dari Document Library
                </label>

                <button type="submit"
                        class="rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50 cursor-pointer">
                    Simpan Kebijakan
                </button>
            </form>
        </section>
    </div>

    <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
        <h2 class="text-[14px] font-bold text-[#132C46]">Riwayat Backup Tersimpan</h2>

        <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
            <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                    <tr>
                        <th scope="col" class="px-4 py-3">Nama Arsip</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Jenis</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Ukuran</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Waktu</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                    @foreach ($backups as $item)
                        <tr class="transition hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3 font-semibold text-[#132C46]">{{ $item['name'] }}</td>
                            <td class="px-4 py-3 text-[#334155] whitespace-nowrap">{{ $item['type'] }}</td>
                            <td class="px-4 py-3 text-[#334155] tabular-nums whitespace-nowrap">{{ $item['size'] }}</td>
                            <td class="px-4 py-3 text-[11.5px] text-[#64748B] whitespace-nowrap">{{ $item['created_at'] }}</td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <span class="inline-flex rounded-md bg-[#E3F5EB] px-3 py-1 text-[11px] font-semibold text-[#15803D]">{{ $item['status'] }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
