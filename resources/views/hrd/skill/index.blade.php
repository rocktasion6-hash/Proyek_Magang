
@extends('layouts.hrd')

@section('title', 'Manajemen Skill')
@section('page_title', 'Manajemen Skill')

@section('content')

<div id="msSkillPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         HEADER
    ====================================== --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="mb-1 text-2xl font-bold text-[#2C4A3E]">
                Manajemen Skill
            </h1>

            <p class="text-[14.5px] text-[#4B5563]">
                Jalur peningkatan skill karyawan operasional (Level 2 – Level 5).
            </p>
        </div>

    </div>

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
    <div class="mb-5 rounded-[10px] border border-[#E2E8E4] bg-white px-[22px] py-[18px]">

        <form
            method="GET"
            action="{{ route('hrd.skill.index') }}"
            class="flex flex-wrap items-center gap-3"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama jabatan..."
                autocomplete="off"
                class="box-border h-11 min-w-[280px] flex-[1_1_280px] rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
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

        </form>

    </div>

    {{-- ======================================
         TABEL MANAJEMEN SKILL
    ====================================== --}}
    <div class="w-full overflow-x-auto rounded-[10px] border border-[#E2E8E4] bg-white">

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

                            <a
                                href="{{ route('hrd.jabatan.show', $jabatan) }}"
                                class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-[7px] border-[1.5px] border-[#CBD5E1] bg-[#F4F6F4] px-3.5 py-[7px] text-[13.5px] font-bold leading-[1.2] text-[#2C4A3E] no-underline transition-[background-color,border-color,color] duration-200 ease-in-out hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59] active:text-[#FDFDFC]"
                            >
                                Detail Jabatan
                            </a>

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

    {{-- ======================================
         PAGINATION
    ====================================== --}}
    <div class="mt-[18px]">
        {{ $jabatans->links() }}
    </div>

</div>

@endsection
