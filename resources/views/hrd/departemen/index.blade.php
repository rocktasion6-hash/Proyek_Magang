
@extends('layouts.hrd')

@section('title', 'Manajemen Departemen')
@section('page_title', 'Manajemen Departemen')

@section('content')

@php
    $isPaginator = method_exists($departemens, 'firstItem');
    $totalData = $isPaginator ? $departemens->total() : $departemens->count();

    $firstNum = $isPaginator
        ? ($departemens->firstItem() ?? 0)
        : ($totalData > 0 ? 1 : 0);

    $lastNum = $isPaginator
        ? ($departemens->lastItem() ?? 0)
        : $totalData;
@endphp

<div class="w-full max-w-none">

    {{-- ======================================
         HEADER
    ====================================== --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="mb-1 text-2xl font-bold text-[#214B38]">
                Manajemen Departemen
            </h1>

            <p class="text-[14.5px] text-gray-600">
                Mengelola data departemen perusahaan.
            </p>
        </div>

        {{-- TAMBAH DEPARTEMEN - HIJAU --}}
        <a
            href="{{ route('hrd.departemen.create') }}"
            class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#438452] px-[18px] py-[11px] text-[14.5px] font-semibold leading-tight text-white no-underline transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] hover:text-white"
        >
            + Tambah Departemen
        </a>

    </div>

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
         FILTER PENCARIAN
    ====================================== --}}
    <div class="mb-5 rounded-xl border border-[#E2E8E4] bg-white px-4 py-[18px] sm:px-[22px]">

        <form
            method="GET"
            action="{{ route('hrd.departemen.index') }}"
            class="flex flex-wrap items-center gap-3"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau deskripsi departemen..."
                class="h-11 min-w-0 flex-[1_1_320px] rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors duration-200 placeholder:text-gray-400 focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20"
            >

            {{-- CARI - HIJAU --}}
            <button
                type="submit"
                class="inline-flex h-11 cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-[18px] text-[14.5px] font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
            >
                Cari
            </button>

            {{-- RESET - AKSEN HIJAU --}}
            @if(request()->filled('search'))

                <a
                    href="{{ route('hrd.departemen.index') }}"
                    class="inline-flex h-11 items-center justify-center rounded-lg border border-[#438452] bg-white px-[18px] text-[14.5px] font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:bg-[#F5F6EF] hover:text-[#214B38]"
                >
                    Reset
                </a>

            @endif

        </form>

    </div>

    {{-- ======================================
         TABEL DEPARTEMEN
    ====================================== --}}
    <div class="w-full overflow-x-auto rounded-xl border border-[#E2E8E4] bg-white">

        <table class="w-full min-w-[900px] border-collapse text-left">

            <thead>
                <tr class="border-b border-[#D8E0DA] bg-[#F5F6EF]">

                    <th class="w-16 whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        No
                    </th>

                    <th class="w-[220px] whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Nama Departemen
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Deskripsi
                    </th>

                    <th class="w-[195px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Jumlah Karyawan
                    </th>

                    <th class="w-[240px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($departemens as $departemen)

                    <tr class="transition-colors duration-150 hover:bg-[#F5F6EF]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $isPaginator
                                ? ($departemens->firstItem() + $loop->index)
                                : $loop->iteration }}
                        </td>

                        {{-- NAMA DEPARTEMEN --}}
                        <td class="px-4 py-3.5 text-[14.5px] font-bold text-[#214B38]">
                            {{ $departemen->nama_departemen }}
                        </td>

                        {{-- DESKRIPSI --}}
                        <td class="px-4 py-3.5 text-[14.5px] leading-relaxed text-gray-800">
                            {{ $departemen->deskripsi ?: '-' }}
                        </td>

                        {{-- JUMLAH KARYAWAN - HIJAU --}}
                        <td class="px-4 py-3.5 text-center">

                            <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#438452] bg-[#438452] px-3 py-1 text-[13px] font-semibold text-white">
                                {{ $departemen->karyawans_count }} orang
                            </span>

                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3.5 text-center">

                            <div class="inline-flex items-center justify-center gap-2">

                                {{-- DETAIL - AKSEN HIJAU --}}
                                <a
                                    href="{{ route('hrd.departemen.show', $departemen) }}"
                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#F5F6EF] px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-[#214B38] no-underline transition-colors duration-200 hover:bg-[#438452] hover:text-white"
                                >
                                    Detail
                                </a>

                                {{-- EDIT - KUNING --}}
                                <a
                                    href="{{ route('hrd.departemen.edit', $departemen) }}"
                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#E8C94E] bg-[#E8C94E] px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-[#214B38] no-underline transition-colors duration-200 hover:border-[#D4B83B] hover:bg-[#D4B83B] hover:text-[#214B38]"
                                >
                                    Edit
                                </a>

                                {{-- HAPUS - TETAP MERAH --}}
                                <form
                                    method="POST"
                                    action="{{ route('hrd.departemen.destroy', $departemen) }}"
                                    class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus departemen ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-200 bg-white px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-red-800 transition-colors duration-200 hover:border-red-800 hover:bg-red-800 hover:text-white"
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
                            colspan="5"
                            class="px-4 py-9 text-center text-[14.5px] text-gray-500"
                        >
                            Belum ada data departemen.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- ======================================
         INFORMASI DATA & PAGINATION
    ====================================== --}}
    @if($totalData > 0)

        <div class="mt-[18px] flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#E2E8E4] bg-white px-[18px] py-3.5">

            {{-- INFORMASI DATA --}}
            <div class="text-[13.5px] text-gray-600">

                Menampilkan

                <strong class="font-bold text-[#214B38]">
                    {{ $firstNum }}
                </strong>

                –

                <strong class="font-bold text-[#214B38]">
                    {{ $lastNum }}
                </strong>

                dari

                <strong class="font-bold text-[#214B38]">
                    {{ $totalData }}
                </strong>

                data departemen

            </div>

            {{-- PAGINATION --}}
            @if($isPaginator && $departemens->hasPages())

                <div class="w-full sm:w-auto">
                    {{ method_exists($departemens, 'withQueryString')
                        ? $departemens->withQueryString()->links()
                        : $departemens->links() }}
                </div>

            @endif

        </div>

    @endif

</div>

@endsection
