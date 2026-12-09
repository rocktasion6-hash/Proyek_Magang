@extends('layouts.hrd')

@section('title', 'Manajemen Skill')
@section('page_title')
    <h1 class="leading-tight">Manajemen Skill</h1>
    <p class="mt-1 text-xs font-normal leading-snug text-gray-600">
        Jalur peningkatan skill karyawan operasional (Level 2 – Level 5).
    </p>
@endsection

@section('content')

<div id="msSkillPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         INFORMASI ALUR SKILL
    ====================================== --}}
    <div class="mb-5 rounded-[10px] border border-[#D8E0DA] border-l-4 border-l-[#E3B535] bg-[#F4F6F4] px-5 py-[15px] text-sm leading-[1.65] text-[#1F2937]">

        <strong class="text-[#2C4A3E]">
            Alur Peningkatan Skill:
        </strong>
        <br>

        Crew &rarr;
        <em>Pemindahan Jabatan</em>
        &rarr;
        Operator Loader
        <strong class="text-[#2C4A3E]">Level 1</strong>

        &rarr;
        <em>Lulus Assessment</em>
        &rarr;
        Operator Loader
        <strong class="text-[#2C4A3E]">Level 2</strong>

        &rarr;
        <em>Lulus Assessment</em>
        &rarr;
        ...
        &rarr;
        <strong class="text-[#2C4A3E]">Level 5</strong>
        (Maks)

        <small class="mt-1 block text-[13px] text-[#4B5563]">
            Setiap kenaikan level harus lulus assessment jabatan tujuan terlebih dahulu.
        </small>

    </div>

    {{-- ======================================
         FILTER PENCARIAN
    ====================================== --}}
    <section class="overflow-hidden rounded-xl border border-[#e2e8e4] bg-white">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#e2e8e4] px-5 py-4">
            <h2 class="text-base font-semibold text-[#304c3f]">Daftar Skill</h2>

        <form
            method="GET"
            action="{{ route('hrd.skill.index') }}"
            class="flex min-w-0 flex-wrap items-center gap-2 max-sm:w-full"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search" aria-label="Cari nama jabatan"
                value="{{ request('search') }}"
                placeholder="Cari nama jabatan..."
                autocomplete="off"
                class="box-border h-11 w-64 min-w-0 max-sm:w-full rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
            >

            {{-- TOMBOL CARI --}}
            <button
                type="submit"
                class="inline-flex box-border cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border-[1.5px] border-[#4A7C59] bg-[#4A7C59] px-[18px] py-[11px] text-[14.5px] font-semibold leading-[1.2] text-[#FDFDFC] no-underline transition-[background-color,border-color,color] duration-200 ease-in-out hover:border-[#3B6649] hover:bg-[#3B6649] hover:text-[#FDFDFC] active:border-[#3B6649] active:bg-[#3B6649] active:text-[#FDFDFC]"
            >
                Cari
            </button>

            {{-- TOMBOL RESET --}}
            @if(request()->filled('search'))

                <a
                    href="{{ route('hrd.skill.index') }}"
                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[18px] py-[11px] text-[14.5px] font-semibold leading-[1.2] text-[#374151] no-underline transition-[background-color,border-color,color] duration-200 ease-in-out hover:border-[#4A7C59] hover:bg-[#F4F6F4] hover:text-[#111827] active:border-[#4A7C59] active:bg-[#F4F6F4] active:text-[#111827]"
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
         TABEL MANAJEMEN SKILL
    ====================================== --}}
    <div class="w-full overflow-x-auto">

        <table class="w-full min-w-[860px] border-collapse text-left">

            <thead>
                <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                    <th class="w-16 whitespace-nowrap px-4 py-3.5 text-left text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        No
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-left text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Nama Jabatan
                    </th>

                    <th class="w-[150px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Level Skill
                    </th>

                    <th class="w-[160px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Standar Nilai
                    </th>

                    <th class="w-[150px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Karyawan
                    </th>

                    <th class="w-[160px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-[#E5E7EB]">

                @forelse($jabatans as $jabatan)

                    <tr class="transition-colors duration-200 hover:bg-[#FDFDFC]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-[#1F2937]">
                            {{ $jabatans->firstItem() + $loop->index }}
                        </td>

                        {{-- NAMA JABATAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-[#1F2937]">

                            <strong>
                                {{ $jabatan->nama_jabatan }}
                            </strong>

                        </td>

                        {{-- LEVEL SKILL --}}
                        <td class="px-4 py-3.5 text-center">

                            <span class="inline-block whitespace-nowrap rounded-md border border-[#4A7C59] bg-[#F4F6F4] px-3 py-1 text-[13px] font-bold leading-[1.2] text-[#2C4A3E]">
                                Level {{ $jabatan->level_jabatan }}
                            </span>

                        </td>

                        {{-- STANDAR NILAI --}}
                        <td class="px-4 py-3.5 text-center text-[14.5px] text-[#1F2937]">

                            <strong>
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

                            <button type="button" popovertarget="aksi-skill-{{ $jabatan->id }}"
                                    aria-label="Kelola {{ $jabatan->nama_jabatan }}"
                                    class="kelola-skill inline-flex h-10 items-center gap-2 rounded-lg bg-[#4c7b58] px-3.5 text-sm font-semibold text-white hover:bg-[#3b6649]">
                                Kelola
                                <svg aria-hidden="true" width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="m3 6 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div popover="auto" id="aksi-skill-{{ $jabatan->id }}" class="menu-skill text-left">
                                <a class="block rounded-md bg-[#edf3ee] px-3 py-2.5 text-sm font-semibold text-[#304c3f] hover:bg-[#e2ebe4]" href="{{ route('hrd.jabatan.create') }}">Tambah Jabatan</a>
                                <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.jabatan.show', $jabatan) }}">Detail Jabatan</a>
                                <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.jabatan.edit', $jabatan) }}">Edit Jabatan</a>
                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="6"
                            class="px-4 py-[34px] text-center text-[14.5px] text-[#6B7280]"
                        >
                            Belum ada jabatan operasional level 2–5.
                            Tambahkan melalui

                            <a
                                href="{{ route('hrd.jabatan.create') }}"
                                class="font-bold text-[#2C4A3E] underline"
                            >
                                Manajemen Jabatan
                            </a>.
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
    body:has(#msSkillPage) .topbar { height: auto; min-height: 68px; padding-block: .5rem; }
    body:has(#msSkillPage) .hamburger-btn { flex-shrink: 0; }
    .menu-skill {
        position: fixed; inset: auto; margin: 0; width: min(13rem, calc(100vw - 16px));
        padding: .3rem; border: 1px solid #d9e2db; border-radius: .625rem;
        background: white; box-shadow: 0 6px 18px rgb(25 49 36 / 13%); overflow-y: auto;
    }
    .kelola-skill:has(+ :popover-open) svg { transform: rotate(180deg); }
    @media (prefers-reduced-motion: no-preference) {
        .kelola-skill svg { transition: transform 150ms ease; }
        .menu-skill:popover-open { animation: buka-menu-skill 150ms ease-out; }
        @keyframes buka-menu-skill { from { opacity: 0; transform: translateY(-4px); } }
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
        document.querySelectorAll('.kelola-skill').forEach(button => {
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