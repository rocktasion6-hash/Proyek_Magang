@extends('layouts.hrd')

@section('title', 'Manajemen Jabatan')
@section('page_title')
    <h1 class="leading-tight">Manajemen Jabatan</h1>
    <p class="mt-1 text-xs font-normal leading-snug text-gray-600">Mengelola jabatan, level, dan standar nilai assessment.</p>
@endsection

@section('content')

<div id="mjJabatanPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         PESAN BERHASIL
    ====================================== --}}
    @if(session('success'))

        <div
            class="mb-5 rounded-lg border border-[#D1DBD4] border-l-4 border-l-[#4A7C59] bg-[#F4F6F4] px-4 py-[13px] text-[14.5px] font-medium text-[#2C4A3E]"
        >
            {{ session('success') }}
        </div>

    @endif

    {{-- ======================================
         FILTER JABATAN
    ====================================== --}}
    <section class="overflow-hidden rounded-xl border border-[#E2E8E4] bg-white">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E2E8E4] px-5 py-4">
        <h2 class="text-base font-bold text-[#304c3f]">Daftar Jabatan</h2>

        <form
            method="GET"
            action="{{ route('hrd.jabatan.index') }}"
            class="flex min-w-0 flex-wrap items-center gap-2 max-sm:w-full"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search" aria-label="Cari jabatan"
                value="{{ request('search') }}"
                placeholder="Cari jabatan..."
                class="box-border h-11 w-64 min-w-0 max-sm:w-full rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59]"
            >

            {{-- FILTER TIPE JABATAN --}}
            <select
                name="tipe_jabatan" aria-label="Filter tipe jabatan"
                class="box-border h-11 min-w-[150px] max-sm:w-full rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59]"
            >
                <option value="">
                    Semua Tipe
                </option>

                <option
                    value="operasional"
                    {{ request('tipe_jabatan') === 'operasional' ? 'selected' : '' }}
                >
                    Operasional
                </option>

                <option
                    value="struktural"
                    {{ request('tipe_jabatan') === 'struktural' ? 'selected' : '' }}
                >
                    Struktural
                </option>
            </select>

            {{-- TOMBOL FILTER --}}
            <button
                type="submit"
                class="inline-flex box-border cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-[#4A7C59] bg-[#4A7C59] px-[18px] py-[11px] text-[14.5px] font-semibold leading-[1.2] text-[#FDFDFC] transition-colors duration-200 hover:border-[#3B6649] hover:bg-[#3B6649] active:border-[#3B6649] active:bg-[#3B6649]"
            >
                Filter
            </button>

            {{-- TOMBOL RESET --}}
            @if(request()->filled('search') || request()->filled('tipe_jabatan'))

                <a
                    href="{{ route('hrd.jabatan.index') }}"
                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border border-[#CBD5E1] bg-white px-[18px] py-[11px] text-[14.5px] font-semibold leading-[1.2] text-gray-700 no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#F4F6F4] hover:text-gray-900 active:border-[#4A7C59] active:bg-[#F4F6F4]"
                >
                    Reset
                </a>

            @endif

            <span class="inline-flex items-center gap-2 px-2 text-xs text-gray-600">
                Total Jabatan <strong class="rounded-md bg-[#e8ede9] px-3 py-1.5 text-[#304c3f]">{{ $jabatans->total() }}</strong>
            </span>
        </form>

    </div>

    {{-- ======================================
         TABEL JABATAN
    ====================================== --}}
    <div class="w-full overflow-x-auto">

        <table class="w-full min-w-[980px] border-collapse text-left">

            <thead>
                <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                    <th class="w-16 whitespace-nowrap px-4 py-3.5 text-left text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        No
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-left text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Jabatan
                    </th>

                    <th class="w-[175px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Tipe
                    </th>

                    <th class="w-[180px] whitespace-nowrap px-4 py-3.5 text-left text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Level
                    </th>

                    <th class="w-[155px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Standar Nilai
                    </th>

                    <th class="w-[150px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Karyawan
                    </th>

                    <th class="w-[240px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($jabatans as $jabatan)

                    <tr class="transition-colors duration-150 hover:bg-[#FDFDFC]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $jabatans->firstItem() + $loop->index }}
                        </td>

                        {{-- NAMA JABATAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">

                            <strong class="font-bold">
                                {{ $jabatan->nama_jabatan }}
                            </strong>

                        </td>

                        {{-- TIPE JABATAN --}}
                        <td class="px-4 py-3.5 text-center">

                            @if($jabatan->tipe_jabatan === 'struktural')

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#E3B535] bg-[#FDF6DF] px-[11px] py-1 text-[13px] font-bold leading-[1.2] text-[#2C4A3E]">

                                    Struktural

                                    @if($jabatan->urutan_struktural)
                                        ({{ $jabatan->urutan_struktural }})
                                    @endif

                                </span>

                            @else

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#4A7C59] bg-[#F4F6F4] px-[11px] py-1 text-[13px] font-bold leading-[1.2] text-[#2C4A3E]">
                                    Operasional
                                </span>

                            @endif

                        </td>

                        {{-- LEVEL JABATAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">

                            @if($jabatan->tipe_jabatan === 'struktural')

                                @php
                                    $labelUrutan = [
                                        1 => 'Wakil Foreman',
                                        2 => 'Foreman',
                                        3 => 'Wakil Supervisor',
                                        4 => 'Supervisor',
                                        5 => 'Wakil General Manager',
                                        6 => 'Manager',
                                    ];
                                @endphp

                                {{ $labelUrutan[$jabatan->urutan_struktural] ?? '-' }}

                            @elseif(mb_strtolower(trim($jabatan->nama_jabatan)) === 'crew')

                                Crew

                            @else

                                Level {{ $jabatan->level_jabatan }}

                            @endif

                        </td>

                        {{-- STANDAR NILAI --}}
                        <td class="px-4 py-3.5 text-center text-[14.5px] text-gray-800">

                            <strong class="font-bold">
                                {{ number_format($jabatan->standar_nilai, 2) }}
                            </strong>

                        </td>

                        {{-- JUMLAH KARYAWAN --}}
                        <td class="px-4 py-3.5 text-center">

                            <span class="inline-block whitespace-nowrap rounded-md border border-[#D1DBD4] bg-[#F4F6F4] px-3 py-1 text-[13px] font-semibold text-[#2C4A3E]">
                                {{ $jabatan->karyawans_count }} orang
                            </span>

                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3.5 text-center">

                            <div class="inline-flex items-center justify-center gap-2">

                                <button type="button" popovertarget="aksi-jabatan-{{ $jabatan->id }}"
                                        aria-label="Kelola {{ $jabatan->nama_jabatan }}"
                                        class="kelola-jabatan inline-flex h-10 items-center gap-2 rounded-lg bg-[#4c7b58] px-3.5 text-sm font-semibold text-white hover:bg-[#3b6649]">
                                    Kelola
                                    <svg aria-hidden="true" width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="m3 6 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div popover="auto" id="aksi-jabatan-{{ $jabatan->id }}" class="menu-jabatan text-left">
                                    <a class="block rounded-md bg-[#edf3ee] px-3 py-2.5 text-sm font-semibold text-[#304c3f] hover:bg-[#e2ebe4]" href="{{ route('hrd.jabatan.create') }}">Tambah Jabatan</a>
                                    <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.jabatan.show', $jabatan) }}">Detail Jabatan</a>
                                    <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.jabatan.edit', $jabatan) }}">Edit Jabatan</a>
                                </div>

                                {{-- HAPUS --}}
                                <form
                                    method="POST"
                                    action="{{ route('hrd.jabatan.destroy', $jabatan) }}"
                                    class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex h-10 box-border cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-200 bg-white px-[13px] py-[7px] text-[13.5px] font-bold leading-[1.2] text-red-800 transition-colors duration-200 hover:border-red-800 hover:bg-red-800 hover:text-white active:border-red-800 active:bg-red-800"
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
                            colspan="7"
                            class="px-4 py-[34px] text-center text-[14.5px] text-gray-500"
                        >
                            Belum ada data jabatan.
                            <a href="{{ route('hrd.jabatan.create') }}" class="ml-2 font-semibold text-[#3b6649] underline">Tambah Jabatan</a>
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
        {{ $jabatans->withQueryString()->links() }}
    </div>

</div>

<style>
    body:has(#mjJabatanPage) .topbar { height: auto; min-height: 68px; padding-block: .5rem; }
    body:has(#mjJabatanPage) .hamburger-btn { flex-shrink: 0; }
    .menu-jabatan {
        position: fixed; inset: auto; margin: 0; width: min(13rem, calc(100vw - 16px));
        padding: .3rem; border: 1px solid #d9e2db; border-radius: .625rem;
        background: white; box-shadow: 0 6px 18px rgb(25 49 36 / 13%); overflow-y: auto;
    }
    .kelola-jabatan:has(+ :popover-open) svg { transform: rotate(180deg); }
    @media (prefers-reduced-motion: no-preference) {
        .kelola-jabatan svg { transition: transform 150ms ease; }
        .menu-jabatan:popover-open { animation: buka-menu-jabatan 150ms ease-out; }
        @keyframes buka-menu-jabatan { from { opacity: 0; transform: translateY(-4px); } }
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
        document.querySelectorAll('.kelola-jabatan').forEach(button => {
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
@endsection