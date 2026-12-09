@extends('layouts.hrd')

@section('title', 'Manajemen Karyawan')
@section('page_title')
    <h1 class="leading-tight">Manajemen Karyawan</h1>
    <p class="mt-1 text-xs font-normal leading-snug text-gray-600">Mengelola data karyawan perusahaan.</p>
@endsection

@section('content')

<div id="daftar-karyawan" class="w-full max-w-none">

    {{-- ======================================
         PESAN BERHASIL
    ====================================== --}}
    @if(session('success'))

        <div
            role="status"
            class="mb-5 rounded-lg border border-[#D1DBD4] border-l-4 border-l-[#438452] bg-[#F5F6EF] px-4 py-3 text-[14.5px] font-medium text-[#214B38]"
        >
            {{ session('success') }}
        </div>

    @endif

    {{-- ======================================
         FILTER KARYAWAN
    ====================================== --}}
    <section class="overflow-hidden rounded-xl border border-[#E2E8E4] bg-white">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E2E8E4] px-5 py-4">
        <h2 class="text-base font-bold text-[#304c3f]">Daftar Karyawan</h2>

        <form
            method="GET"
            action="{{ route('hrd.karyawan.index') }}"
            class="flex min-w-0 flex-wrap items-center gap-2 max-sm:w-full"
        >

            {{-- PENCARIAN --}}
            <input
                type="text"
                name="search"
                placeholder="Cari nama atau NIK..."
                value="{{ request('search') }}"
                class="h-11 min-w-0 w-56 max-sm:w-full rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20"
            >

            {{-- FILTER DEPARTEMEN --}}
            <select
                name="departemen_id"
                class="h-11 min-w-[150px] rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20 max-sm:w-full max-sm:min-w-0"
            >
                <option value="">
                    Semua Departemen
                </option>

                @foreach($departemens as $departemen)
                    <option
                        value="{{ $departemen->id }}"
                        {{ request('departemen_id') == $departemen->id ? 'selected' : '' }}
                    >
                        {{ $departemen->nama_departemen }}
                    </option>
                @endforeach
            </select>

            {{-- FILTER STATUS --}}
            <select
                name="status"
                id="filterStatus"
                class="h-11 min-w-[150px] rounded-lg border px-3.5 text-[14.5px] outline-none transition-colors focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20 max-sm:w-full max-sm:min-w-0
                    {{ request('status') === 'aktif'
                        ? 'border-[#438452] bg-[#F5F6EF] font-semibold text-[#214B38]'
                        : (request('status') === 'nonaktif'
                            ? 'border-red-200 bg-red-50 font-semibold text-red-800'
                            : 'border-[#CBD5E1] bg-white text-gray-900') }}"
            >
                <option value="">
                    Semua Status
                </option>

                <option
                    value="aktif"
                    {{ request('status') === 'aktif' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="nonaktif"
                    {{ request('status') === 'nonaktif' ? 'selected' : '' }}
                >
                    Nonaktif
                </option>
            </select>

            {{-- TOMBOL FILTER - HIJAU --}}
            <button
                type="submit"
                class="inline-flex h-11 cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-[18px] text-[14.5px] font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
            >
                Filter
            </button>

            {{-- Reset filter --}}
            @if(
                request()->filled('search') ||
                request()->filled('departemen_id') ||
                request()->filled('status')
            )
                <a
                    href="{{ route('hrd.karyawan.index') }}"
                    class="inline-flex h-11 items-center justify-center rounded-lg border border-[#438452] bg-white px-[18px] text-[14.5px] font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:bg-[#F5F6EF] hover:text-[#214B38]"
                >
                    Reset
                </a>
            @endif

            <span class="inline-flex items-center gap-2 px-2 text-xs text-gray-600">
                Total Karyawan <strong class="rounded-md bg-[#e8ede9] px-3 py-1.5 text-[#304c3f]">{{ $karyawans->total() }}</strong>
            </span>
        </form>
    </div>

    {{-- ======================================
         TABEL KARYAWAN
    ====================================== --}}
    <div class="w-full overflow-x-auto">

        <table class="w-full min-w-[960px] border-collapse text-left">

            <thead>
                <tr class="border-b border-[#D8E0DA] bg-[#f4f6f3]">

                    <th class="w-16 px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        No
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        NIK
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Nama
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        PT/Perusahaan
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Departemen
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Jabatan
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Status
                    </th>

                    <th class="w-[220px] px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($karyawans as $karyawan)

                    <tr class="transition-colors duration-150 hover:bg-[#F5F6EF]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawans->firstItem() + $loop->index }}
                        </td>

                        {{-- NIK --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->nik }}
                        </td>

                        {{-- NAMA --}}
                        <td class="px-4 py-3.5 text-[14.5px] font-bold text-gray-800">
                            {{ $karyawan->nama }}
                        </td>

                        {{-- PT / PERUSAHAAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->pt ?: '-' }}
                        </td>

                        {{-- DEPARTEMEN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->departemen->nama_departemen }}
                        </td>

                        {{-- JABATAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->jabatan->nama_jabatan }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-4 py-3.5">
                            @php
                                $aktif = $karyawan->status === 'aktif';
                            @endphp

                            <span class="inline-flex items-center gap-2 whitespace-nowrap text-[13px] font-medium {{ $aktif ? 'text-[#42674e]' : 'text-gray-600' }}">
                                <span aria-hidden="true"
                                      class="inline-flex h-[26px] w-[48px] shrink-0 items-center rounded-full p-[3px] {{ $aktif ? 'justify-end bg-[#507b5e]' : 'justify-start bg-gray-400' }}">
                                    <span class="block h-5 w-5 rounded-full bg-white shadow-sm"></span>
                                </span>
                                {{ ucfirst($karyawan->status ?? '') ?: '—' }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3.5">

                            <div class="inline-flex items-center gap-2">

                                <button type="button" popovertarget="aksi-karyawan-{{ $karyawan->id }}"
                                        aria-label="Kelola {{ $karyawan->nama }}"
                                        class="kelola-karyawan inline-flex h-10 items-center gap-2 rounded-lg bg-[#4c7b58] px-3.5 text-sm font-semibold text-white hover:bg-[#3b6649]">
                                    Kelola
                                    <svg aria-hidden="true" width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="m3 6 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div popover="auto" id="aksi-karyawan-{{ $karyawan->id }}" class="menu-karyawan">
                                    <a class="block rounded-md bg-[#edf3ee] px-3 py-2.5 text-sm font-semibold text-[#304c3f] hover:bg-[#e2ebe4]" href="{{ route('hrd.karyawan.create') }}">Tambah Karyawan</a>
                                    <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.karyawan.show', $karyawan) }}">Detail Karyawan</a>
                                    <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.karyawan.edit', $karyawan) }}">Edit Karyawan</a>
                                </div>

                                {{-- HAPUS - TETAP MERAH --}}
                                <form
                                    action="{{ route('hrd.karyawan.destroy', $karyawan) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Hapus karyawan ini beserta akun login, hasil assessment, dan seluruh riwayat terkait? Tindakan ini tidak dapat dibatalkan.')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex h-10 cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-200 bg-white px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-red-800 transition-colors duration-200 hover:border-red-800 hover:bg-red-800 hover:text-white"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="8"
                            class="px-4 py-9 text-center text-[14.5px] text-gray-500"
                        >
                            Belum ada data karyawan.
                            <a class="ml-2 font-semibold text-[#3b6649] underline" href="{{ route('hrd.karyawan.create') }}">Tambah Karyawan</a>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>
    </section>

    {{-- ======================================
         PAGINATION
    ====================================== --}}
    <div class="mt-[18px]">
        {{ $karyawans->links() }}
    </div>

</div>

<style>
    body:has(#daftar-karyawan) .topbar { height: auto; min-height: 68px; padding-block: .5rem; }
    body:has(#daftar-karyawan) .hamburger-btn { flex-shrink: 0; }
    .menu-karyawan {
        position: fixed; inset: auto; margin: 0; width: min(13rem, calc(100vw - 16px));
        padding: .3rem; border: 1px solid #d9e2db; border-radius: .625rem;
        background: white; box-shadow: 0 6px 18px rgb(25 49 36 / 13%); overflow-y: auto;
    }
    .kelola-karyawan:has(+ :popover-open) svg { transform: rotate(180deg); }
    @media (prefers-reduced-motion: no-preference) {
        .kelola-karyawan svg { transition: transform 150ms ease; }
        .menu-karyawan:popover-open { animation: buka-menu-karyawan 150ms ease-out; }
        @keyframes buka-menu-karyawan { from { opacity: 0; transform: translateY(-4px); } }
    }
</style>
<script>
    (() => {
        let active = null;
        function positionMenu() {
            if (!active) return;
            const { button, menu } = active;
            const rect = button.getBoundingClientRect();
            const width = document.documentElement.clientWidth;
            const below = window.innerHeight - rect.bottom - 14;
            const above = below < 50 && rect.top > 64;
            menu.style.maxHeight = Math.max(0, above ? rect.top - 14 : below) + 'px';
            menu.style.left = Math.max(8, Math.min(rect.left, width - menu.offsetWidth - 8)) + 'px';
            menu.style.top = (above ? rect.top - menu.offsetHeight - 6 : rect.bottom + 6) + 'px';
        }
        document.querySelectorAll('.kelola-karyawan').forEach(button => {
            const menu = document.getElementById(button.getAttribute('popovertarget'));
            menu.addEventListener('beforetoggle', event => {
                if (event.newState === 'open') {
                    active = { button, menu };
                    requestAnimationFrame(positionMenu);
                } else if (active?.menu === menu) {
                    active = null;
                }
            });
        });
        window.addEventListener('resize', positionMenu);
        window.addEventListener('scroll', positionMenu, true);
    })();
</script>

{{-- ======================================
     SCRIPT FILTER STATUS
====================================== --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const el = document.getElementById('filterStatus');

        if (!el) return;

        const statusClasses = [
            'border-[#438452]',
            'bg-[#F5F6EF]',
            'font-semibold',
            'text-[#214B38]',
            'border-red-200',
            'bg-red-50',
            'text-red-800',
            'border-[#CBD5E1]',
            'bg-white',
            'text-gray-900'
        ];

        function syncStatusClass() {
            el.classList.remove(...statusClasses);

            if (el.value === 'aktif') {
                el.classList.add(
                    'border-[#438452]',
                    'bg-[#F5F6EF]',
                    'font-semibold',
                    'text-[#214B38]'
                );
            } else if (el.value === 'nonaktif') {
                el.classList.add(
                    'border-red-200',
                    'bg-red-50',
                    'font-semibold',
                    'text-red-800'
                );
            } else {
                el.classList.add(
                    'border-[#CBD5E1]',
                    'bg-white',
                    'text-gray-900'
                );
            }
        }

        el.addEventListener('change', syncStatusClass);
        syncStatusClass();
    });
</script>

@endsection