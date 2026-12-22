@extends('layouts.admin', [
    'activeNav' => 'manajemen-pengguna',
    'searchAction' => route('admin.users'),
    'searchPlaceholder' => 'Cari nama pengguna, email, atau role...',
    'searchValue' => $search,
])

@section('title', 'Manajemen Pengguna — PortoCV Admin')

@section('search_hidden_inputs')
    @if ($roleFilter !== 'all')
        <input type="hidden" name="role" value="{{ $roleFilter }}">
    @endif
@endsection

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[22px] font-bold tracking-tight text-[#132C46]">Manajemen Pengguna</h1>
            <p class="mt-0.5 text-[12.5px] text-[#64748B]">
                Kelola akun Registered User dan Super Administrator yang terdaftar pada platform PortoCV.
            </p>
        </div>

        <button type="button"
                id="open-create-user-modal"
                class="inline-flex shrink-0 items-center justify-center rounded-lg bg-[#2B77C5] px-4 py-2.5 text-[12.5px] font-semibold text-white shadow-xs transition hover:bg-[#2264A8] cursor-pointer">
            + Tambah Pengguna
        </button>
    </div>

    <section aria-label="Ringkasan Pengguna" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <div class="rounded-xl border border-[#E2E8F0] bg-white px-5 py-4 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
                <p class="text-[11.5px] font-medium text-[#64748B]">{{ $stat['label'] }}</p>
                <p class="mt-2 text-[28px] font-bold leading-none tracking-tight text-[#132C46] tabular-nums">{{ $stat['value'] }}</p>
                <p class="mt-2 text-[11px] text-[#64748B]">{{ $stat['caption'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="rounded-xl border border-[#E2E8F0] bg-white p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter role pengguna">
                @foreach (['all' => 'Semua Role', 'user' => 'Registered User', 'super_admin' => 'Super Admin'] as $key => $label)
                    <a href="{{ route('admin.users', array_filter(['role' => $key !== 'all' ? $key : null, 'q' => $search !== '' ? $search : null])) }}"
                       class="rounded-md px-3.5 py-1.5 text-[12px] font-semibold transition {{ $roleFilter === $key ? 'bg-[#132C46] text-white' : 'border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <p class="text-[11.5px] text-[#64748B]">Total tampil: {{ $users->count() }} akun</p>
        </div>

        <div class="overflow-x-auto rounded-lg border border-[#E5EBF2]">
            <table class="min-w-full divide-y divide-[#EEF2F6] text-left">
                <thead class="bg-[#132C46] text-[11.5px] font-semibold text-white">
                    <tr>
                        <th scope="col" class="px-4 py-3">Pengguna</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Role</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Item Portofolio</th>
                        <th scope="col" class="px-4 py-3 text-center whitespace-nowrap">Status</th>
                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF2F6] bg-white text-[12.5px]">
                    @forelse ($users as $account)
                        <tr class="transition hover:bg-[#F8FAFC]">
                            <td class="px-4 py-3.5">
                                <p class="font-bold text-[#132C46] leading-snug">{{ $account->name }}</p>
                                <p class="mt-0.5 text-[11.5px] text-[#64748B]">{{ $account->email }}</p>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if ($account->role === 'super_admin')
                                    <span class="inline-flex rounded-md bg-[#EBF2FA] px-2.5 py-1 text-[11px] font-semibold text-[#1E3A5F]">Super Admin</span>
                                @else
                                    <span class="inline-flex rounded-md bg-[#EEF2F6] px-2.5 py-1 text-[11px] font-semibold text-[#475569]">Registered User</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-medium text-[#132C46] tabular-nums whitespace-nowrap">
                                {{ $account->portofolio_items_count }} record
                            </td>
                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center justify-center rounded-md bg-[#E3F5EB] px-3 py-1 text-[11px] font-semibold text-[#15803D]">
                                    Aktif
                                </span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if (auth()->id() === $account->id)
                                    <span class="text-[11.5px] text-[#64748B]">Akun Anda</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.role', $account) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="text-[12px] font-semibold text-[#2B77C5] hover:underline cursor-pointer">
                                            {{ $account->role === 'super_admin' ? 'Ubah ke User' : 'Jadikan Admin' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-[12px] text-[#64748B]">
                                Tidak ada pengguna yang cocok dengan filter atau pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <dialog id="create-user-modal"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-[#E2E8F0] bg-white p-0 shadow-xl backdrop:bg-[#0F172A]/45">
        <div class="border-b border-[#E5EBF2] px-5 py-4 flex items-center justify-between">
            <h3 class="text-[14px] font-bold text-[#132C46]">Tambah Pengguna Baru</h3>
            <button type="button" data-close-create-user class="rounded-md p-1 text-[#64748B] hover:bg-slate-100 cursor-pointer">Tutup</button>
        </div>
        <form method="POST" action="{{ route('admin.users.store') }}" class="p-5 space-y-3.5 text-[12.5px]">
            @csrf
            <div>
                <label for="new-user-name" class="block text-xs font-semibold text-[#334155]">Nama Lengkap</label>
                <input id="new-user-name" name="name" type="text" required
                       class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none">
            </div>
            <div>
                <label for="new-user-email" class="block text-xs font-semibold text-[#334155]">Email</label>
                <input id="new-user-email" name="email" type="email" required
                       class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none">
            </div>
            <div>
                <label for="new-user-password" class="block text-xs font-semibold text-[#334155]">Password (min. 8 karakter)</label>
                <input id="new-user-password" name="password" type="password" minlength="8" required
                       class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none">
            </div>
            <div>
                <label for="new-user-role" class="block text-xs font-semibold text-[#334155]">Role Akun</label>
                <select id="new-user-role" name="role"
                        class="mt-1 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-[12.5px] focus:border-[#2B77C5] focus:outline-none">
                    <option value="user">Registered User</option>
                    <option value="super_admin">Super Administrator</option>
                </select>
            </div>
            <div class="pt-2 flex items-center justify-end gap-2">
                <button type="button" data-close-create-user
                        class="rounded-lg border border-[#CBD5E1] bg-white px-4 py-2 text-[12px] font-semibold text-[#132C46] hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="rounded-lg bg-[#2B77C5] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#2264A8] cursor-pointer">
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script>
        (function () {
            const modal = document.getElementById('create-user-modal');
            const openBtn = document.getElementById('open-create-user-modal');
            if (openBtn && modal && typeof modal.showModal === 'function') {
                openBtn.addEventListener('click', () => modal.showModal());
                modal.querySelectorAll('[data-close-create-user]').forEach((btn) => {
                    btn.addEventListener('click', () => modal.close());
                });
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) modal.close();
                });
            }
        })();
    </script>
@endpush
