
@extends('layouts.hrd')

@section('title', 'Peningkatan Skill')
@section('page_title', 'Peningkatan Skill')

@section('content')

<div id="psPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         HEADER HALAMAN
    ====================================== --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="mb-1 text-2xl font-bold leading-[1.25] text-[#214B38]">
                Peningkatan Skill
            </h1>

            <p class="text-[14.5px] leading-[1.45] text-[#4B5563]">
                Manajemen proses peningkatan skill karyawan.
            </p>
        </div>

        {{-- TOMBOL BUAT PENGAJUAN --}}
        <a
            href="{{ route('hrd.peningkatan-skill.create') }}"
            class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#438452] px-[18px] py-[11px] text-[14.5px] font-semibold leading-[1.2] text-white no-underline transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] hover:text-white active:border-[#356C42] active:bg-[#356C42]"
        >
            + Buat Pengajuan
        </a>

    </div>

    {{-- ======================================
         PESAN BERHASIL
    ====================================== --}}
    @if(session('success'))

        <div
            role="status"
            class="mb-5 rounded-lg border border-[#D1DBD4] border-l-4 border-l-[#438452] bg-[#F5F6EF] px-4 py-[13px] text-[14.5px] font-medium text-[#214B38]"
        >
            {{ session('success') }}
        </div>

    @endif

    {{-- ======================================
         PESAN ERROR
    ====================================== --}}
    @if(session('error'))

        <div
            role="alert"
            class="mb-5 rounded-lg border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-4 py-[13px] text-[14.5px] font-medium text-[#991B1B]"
        >
            {{ session('error') }}
        </div>

    @endif

    {{-- ======================================
         FILTER PENGAJUAN
    ====================================== --}}
    <div class="mb-5 rounded-[10px] border border-[#E2E8E4] bg-white px-4 py-[18px] sm:px-[22px]">

        <form
            method="GET"
            class="flex flex-wrap items-center gap-3"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search"
                placeholder="Cari nama / NIK..."
                value="{{ request('search') }}"
                class="box-border h-11 min-w-0 flex-[1_1_280px] rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-[#111827] outline-none transition-colors duration-200 placeholder:text-[#9CA3AF] focus:border-[#438452] focus:ring-0"
            >

            {{-- FILTER STATUS --}}
            <select
                name="status"
                class="box-border h-11 min-w-[200px] rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-[#111827] outline-none transition-colors duration-200 focus:border-[#438452] focus:ring-0 max-sm:w-full max-sm:min-w-0"
            >

                <option value="">
                    Semua Status
                </option>

                <option
                    value="diajukan"
                    {{ request('status') === 'diajukan' ? 'selected' : '' }}
                >
                    Diajukan
                </option>

                <option
                    value="diproses"
                    {{ request('status') === 'diproses' ? 'selected' : '' }}
                >
                    Diproses
                </option>

                <option
                    value="disetujui"
                    {{ request('status') === 'disetujui' ? 'selected' : '' }}
                >
                    Disetujui
                </option>

                <option
                    value="ditolak"
                    {{ request('status') === 'ditolak' ? 'selected' : '' }}
                >
                    Ditolak
                </option>

            </select>

            {{-- TOMBOL FILTER --}}
            <button
                type="submit"
                class="inline-flex box-border h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#438452] px-[18px] text-[14.5px] font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] active:border-[#356C42] active:bg-[#356C42]"
            >
                Filter
            </button>

        </form>

    </div>

    {{-- ======================================
         TABEL PENINGKATAN SKILL
    ====================================== --}}
    <div class="w-full overflow-x-auto rounded-[10px] border border-[#E2E8E4] bg-white">

        <table class="w-full min-w-[1000px] border-collapse text-left">

            <thead>

                <tr class="border-b border-[#D8E0DA] bg-[#F5F6EF]">

                    <th class="w-16 whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        No
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Karyawan
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Peningkatan Jabatan
                    </th>

                    <th class="w-[165px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Nilai Assessment
                    </th>

                    <th class="w-[140px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Status
                    </th>

                    <th class="w-[130px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Tanggal
                    </th>

                    <th class="w-[125px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-[#E5E7EB]">

                @forelse($pengajuans as $pengajuan)

                    <tr class="transition-colors duration-150 hover:bg-[#F5F6EF]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-[#1F2937]">
                            {{ $pengajuans->firstItem() + $loop->index }}
                        </td>

                        {{-- DATA KARYAWAN --}}
                        <td class="px-4 py-3.5">

                            <strong class="block text-[14.5px] font-bold text-[#214B38]">
                                {{ $pengajuan->karyawan->nama }}
                            </strong>

                            <small class="mt-1 block text-[12.5px] text-[#6B7280]">
                                {{ $pengajuan->karyawan->nik }}
                            </small>

                        </td>

                        {{-- PENINGKATAN JABATAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-[#1F2937]">

                            <div class="flex flex-wrap items-center gap-2">

                                <span>
                                    {{ $pengajuan->jabatanAsal->nama_jabatan ?? '-' }}
                                </span>

                                <span class="font-bold text-[#438452]">
                                    &rarr;
                                </span>

                                <span class="font-semibold text-[#214B38]">
                                    {{ $pengajuan->jabatanTujuan->nama_jabatan ?? '-' }}
                                </span>

                            </div>

                        </td>

                        {{-- NILAI ASSESSMENT --}}
                        <td class="px-4 py-3.5 text-center">

                            <strong class="text-[14.5px] font-bold text-[#214B38]">
                                {{ number_format(
                                    $pengajuan->hasilAssessment->nilai_akhir,
                                    2
                                ) }}
                            </strong>

                        </td>

                        {{-- STATUS PENGAJUAN --}}
                        <td class="px-4 py-3.5 text-center">

                            @if($pengajuan->status === 'diajukan')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#E8C94E] bg-[#FFF9DF] px-3 py-1 text-[12.5px] font-bold text-[#7A5B12]">
                                    Diajukan
                                </span>

                            @elseif($pengajuan->status === 'diproses')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-blue-200 bg-blue-50 px-3 py-1 text-[12.5px] font-bold text-blue-700">
                                    Diproses
                                </span>

                            @elseif($pengajuan->status === 'disetujui')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#438452] bg-[#438452] px-3 py-1 text-[12.5px] font-bold text-white">
                                    Disetujui
                                </span>

                            @elseif($pengajuan->status === 'ditolak')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-red-200 bg-red-50 px-3 py-1 text-[12.5px] font-bold text-red-800">
                                    Ditolak
                                </span>

                            @else

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-gray-100 px-3 py-1 text-[12.5px] font-bold text-gray-700">
                                    {{ ucfirst($pengajuan->status) }}
                                </span>

                            @endif

                        </td>

                        {{-- TANGGAL PENGAJUAN --}}
                        <td class="whitespace-nowrap px-4 py-3.5 text-center text-[14.5px] text-[#1F2937]">

                            {{ \Carbon\Carbon::parse(
                                $pengajuan->tanggal_pengajuan
                            )->format('d-m-Y') }}

                        </td>

                        {{-- AKSI DETAIL --}}
                        <td class="px-4 py-3.5 text-center">

                            <a
                                href="{{ route('hrd.peningkatan-skill.show', $pengajuan) }}"
                                class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-[7px] border border-[#438452] bg-[#F5F6EF] px-[13px] py-[7px] text-[13.5px] font-bold leading-[1.2] text-[#214B38] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#438452] hover:text-white active:border-[#438452] active:bg-[#438452] active:text-white"
                            >
                                Detail
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="7"
                            class="px-4 py-9 text-center text-[14.5px] text-[#6B7280]"
                        >
                            Belum ada pengajuan peningkatan skill.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- ======================================
         PAGINATION
    ====================================== --}}
    <div class="mt-5">
        {{ $pengajuans->links() }}
    </div>

</div>

@endsection
