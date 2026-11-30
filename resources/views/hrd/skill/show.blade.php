
@extends('layouts.hrd')

@section('title', 'Detail Skill')
@section('page_title', 'Detail Skill')

@section('content')

<div id="dsSkillPage" class="m-0 box-border w-full max-w-none">

    {{-- =====================================================
         INFORMASI SKILL
    ===================================================== --}}
    <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-9 min-[769px]:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-4">

            <div>
                <h1 class="mb-1 text-2xl font-bold leading-[1.25] text-[#2C4A3E]">
                    Detail Skill
                </h1>

                <p class="text-sm leading-[1.45] text-[#4B5563]">
                    Informasi kompetensi, jabatan terkait, pemegang skill, dan bank soal.
                </p>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="flex flex-wrap items-center gap-2.5">

                {{-- KEMBALI --}}
                <a
                    href="{{ route('hrd.skill.index') }}"
                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border-[1.5px] border-[#C6D2C9] bg-[#F4F6F4] px-[18px] py-2.5 text-sm font-semibold leading-[1.2] text-[#2C4A3E] no-underline transition-[background-color,border-color,color] duration-200 ease-in-out hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59] active:text-[#FDFDFC]"
                >
                    Kembali
                </a>

                {{-- EDIT --}}
                <a
                    href="{{ route('hrd.skill.edit', $skill) }}"
                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border-[1.5px] border-[#E3B535] bg-[#E3B535] px-[18px] py-2.5 text-sm font-bold leading-[1.2] text-[#111827] no-underline transition-[background-color,border-color,color] duration-200 ease-in-out hover:border-[#CCA024] hover:bg-[#CCA024] hover:text-[#111827] active:border-[#CCA024] active:bg-[#CCA024] active:text-[#111827]"
                >
                    Edit
                </a>

            </div>

        </div>

        {{-- ======================================
             INFORMASI SKILL
        ====================================== --}}
        <div class="grid grid-cols-1 min-[769px]:grid-cols-[220px_minmax(0,1fr)] min-[769px]:border-t min-[769px]:border-[#EDF0EE]">

            {{-- NAMA SKILL --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Nama Skill
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">
                {{ $skill->nama_skill }}
            </div>

            {{-- DESKRIPSI --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Deskripsi
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">
                {{ $skill->deskripsi ?: '-' }}
            </div>

        </div>

    </div>

    {{-- =====================================================
         JABATAN YANG MEMBUTUHKAN SKILL
    ===================================================== --}}
    <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-9 min-[769px]:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-4">

            <div>
                <h2 class="mb-1 text-lg font-bold leading-[1.3] text-[#2C4A3E]">
                    Jabatan yang Membutuhkan Skill
                </h2>

                <p class="text-sm leading-[1.45] text-[#4B5563]">
                    Daftar jabatan beserta level minimum skill yang dipersyaratkan.
                </p>
            </div>

        </div>

        {{-- TABEL JABATAN --}}
        <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

            <table class="w-full min-w-[720px] border-collapse text-left">

                <thead>
                    <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                        <th class="w-16 whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            No
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Jabatan
                        </th>

                        <th class="w-[220px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Level Skill Dibutuhkan
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E5E7EB]">

                    @forelse($skill->jabatans as $jabatan)

                        <tr class="hover:bg-[#FDFDFC]">

                            {{-- NOMOR --}}
                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                {{ $loop->iteration }}
                            </td>

                            {{-- JABATAN --}}
                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                <strong>
                                    {{ $jabatan->nama_jabatan }}
                                </strong>
                            </td>

                            {{-- LEVEL SKILL DIBUTUHKAN --}}
                            <td class="px-4 py-[13px] text-center">

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#4A7C59] bg-[#F4F6F4] px-3 py-1 text-[13px] font-bold leading-[1.2] text-[#2C4A3E]">
                                    Level {{ $jabatan->pivot->level_dibutuhkan }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="3"
                                class="px-4 py-[26px] text-center text-sm text-[#6B7280]"
                            >
                                Belum ada jabatan yang membutuhkan skill ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- INFORMASI TAMBAHAN --}}
        <div class="mt-4 rounded-lg border border-[#D8E0DA] border-l-4 border-l-[#E3B535] bg-[#F4F6F4] px-4 py-[13px] text-sm leading-[1.55] text-[#1F2937]">

            Skill ini dibutuhkan oleh jabatan-jabatan di atas.
            Karyawan harus berada di jabatan tersebut untuk dapat memiliki skill ini.

            Contoh alur:
            <strong class="text-[#2C4A3E]">
                Crew &rarr; Operator Loader Level 1
            </strong>
            (pemindahan jabatan)
            &rarr; peningkatan skill &rarr;
            <strong class="text-[#2C4A3E]">
                Operator Loader Level 2
            </strong>.

        </div>

    </div>

    {{-- =====================================================
         KARYAWAN YANG MEMILIKI SKILL
    ===================================================== --}}
    <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-9 min-[769px]:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-4">

            <div>
                <h2 class="mb-1 text-lg font-bold leading-[1.3] text-[#2C4A3E]">
                    Karyawan yang Memiliki Skill
                </h2>

                <p class="text-sm leading-[1.45] text-[#4B5563]">
                    Daftar karyawan yang tercatat memiliki skill ini beserta levelnya.
                </p>
            </div>

        </div>

        {{-- TABEL KARYAWAN --}}
        <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

            <table class="w-full min-w-[720px] border-collapse text-left">

                <thead>
                    <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                        <th class="w-16 whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            No
                        </th>

                        <th class="w-[150px] whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            NIK
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Nama
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Departemen
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Jabatan
                        </th>

                        <th class="w-[140px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Level Skill
                        </th>

                        <th class="w-[170px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Tanggal Penilaian
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E5E7EB]">

                    @forelse($skill->karyawans as $karyawan)

                        <tr class="hover:bg-[#FDFDFC]">

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                {{ $karyawan->nik }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                <strong>
                                    {{ $karyawan->nama }}
                                </strong>
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                {{ $karyawan->departemen->nama_departemen }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                {{ $karyawan->jabatan->nama_jabatan }}
                            </td>

                            {{-- LEVEL SKILL --}}
                            <td class="px-4 py-[13px] text-center">

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#4A7C59] bg-[#F4F6F4] px-3 py-1 text-[13px] font-bold leading-[1.2] text-[#2C4A3E]">
                                    Level {{ $karyawan->pivot->level_skill }}
                                </span>

                            </td>

                            {{-- TANGGAL PENILAIAN --}}
                            <td class="px-4 py-[13px] text-center text-[14.5px] text-[#1F2937]">

                                @if($karyawan->pivot->tanggal_penilaian)
                                    {{ \Carbon\Carbon::parse($karyawan->pivot->tanggal_penilaian)->format('d-m-Y') }}
                                @else
                                    -
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="7"
                                class="px-4 py-[26px] text-center text-sm text-[#6B7280]"
                            >
                                Belum ada karyawan yang memiliki skill ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- =====================================================
         BANK SOAL
    ===================================================== --}}
    <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-9 min-[769px]:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-4">

            <div>
                <h2 class="mb-1 text-lg font-bold leading-[1.3] text-[#2C4A3E]">
                    Bank Soal Menggunakan Skill Ini
                </h2>

                <p class="text-sm leading-[1.45] text-[#4B5563]">
                    Daftar soal assessment yang menguji skill ini.
                </p>
            </div>

        </div>

        {{-- TABEL BANK SOAL --}}
        <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

            <table class="w-full min-w-[720px] border-collapse text-left">

                <thead>
                    <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                        <th class="w-16 whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            No
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Pertanyaan
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Jabatan
                        </th>

                        <th class="w-[160px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Tipe
                        </th>

                        <th class="w-[150px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Tingkat
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E5E7EB]">

                    @forelse($skill->soals as $soal)

                        <tr class="hover:bg-[#FDFDFC]">

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                {{ $soal->pertanyaan }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-[#1F2937]">
                                <strong>
                                    {{ $soal->jabatan->nama_jabatan }}
                                </strong>
                            </td>

                            <td class="px-4 py-[13px] text-center text-[14.5px] text-[#1F2937]">
                                {{ str_replace('_', ' ', ucfirst($soal->tipe_soal)) }}
                            </td>

                            <td class="px-4 py-[13px] text-center text-[14.5px] text-[#1F2937]">
                                {{ ucfirst($soal->tingkat_kesulitan) }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="px-4 py-[26px] text-center text-sm text-[#6B7280]"
                            >
                                Belum ada soal untuk skill ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
