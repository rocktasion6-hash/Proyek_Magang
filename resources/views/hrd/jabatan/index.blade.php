
@extends('layouts.hrd')

@section('title', 'Manajemen Jabatan')
@section('page_title', 'Manajemen Jabatan')

@section('content')

<div id="mjJabatanPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         HEADER
    ====================================== --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="mb-1 text-2xl font-bold text-[#2C4A3E]">
                Manajemen Jabatan
            </h1>

            <p class="text-[14.5px] text-gray-600">
                Mengelola jabatan, level, dan standar nilai assessment.
            </p>
        </div>

        {{-- TOMBOL TAMBAH JABATAN --}}
        <a
            href="{{ route('hrd.jabatan.create') }}"
            class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border border-[#4A7C59] bg-[#4A7C59] px-[18px] py-[11px] text-[14.5px] font-semibold leading-[1.2] text-[#FDFDFC] no-underline transition-colors duration-200 hover:border-[#3B6649] hover:bg-[#3B6649] hover:text-[#FDFDFC] active:border-[#3B6649] active:bg-[#3B6649]"
        >
            + Tambah Jabatan
        </a>

    </div>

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
    <div class="mb-5 rounded-[10px] border border-[#E2E8E4] bg-white px-[22px] py-[18px]">

        <form
            method="GET"
            action="{{ route('hrd.jabatan.index') }}"
            class="flex flex-wrap items-center gap-3"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari jabatan..."
                class="box-border h-11 min-w-[260px] flex-[1_1_280px] rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59]"
            >

            {{-- FILTER TIPE JABATAN --}}
            <select
                name="tipe_jabatan"
                class="box-border h-11 min-w-[200px] rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59]"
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

        </form>

    </div>

    {{-- ======================================
         TABEL JABATAN
    ====================================== --}}
    <div class="w-full overflow-x-auto rounded-[10px] border border-[#E2E8E4] bg-white">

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

                                {{-- DETAIL --}}
                                <a
                                    href="{{ route('hrd.jabatan.show', $jabatan) }}"
                                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-[7px] border border-[#CBD5E1] bg-[#F4F6F4] px-[13px] py-[7px] text-[13.5px] font-bold leading-[1.2] text-[#2C4A3E] no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59]"
                                >
                                    Detail
                                </a>

                                {{-- EDIT --}}
                                <a
                                    href="{{ route('hrd.jabatan.edit', $jabatan) }}"
                                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-[7px] border border-[#E3B535] bg-[#E3B535] px-[13px] py-[7px] text-[13.5px] font-bold leading-[1.2] text-gray-900 no-underline transition-colors duration-200 hover:border-[#CCA024] hover:bg-[#CCA024] hover:text-gray-900 active:border-[#CCA024] active:bg-[#CCA024]"
                                >
                                    Edit
                                </a>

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
                                        class="inline-flex box-border cursor-pointer items-center justify-center whitespace-nowrap rounded-[7px] border border-red-200 bg-white px-[13px] py-[7px] text-[13.5px] font-bold leading-[1.2] text-red-800 transition-colors duration-200 hover:border-red-800 hover:bg-red-800 hover:text-white active:border-red-800 active:bg-red-800"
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
