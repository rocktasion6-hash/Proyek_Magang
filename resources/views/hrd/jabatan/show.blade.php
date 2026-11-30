
@extends('layouts.hrd')

@section('title', 'Detail Jabatan')
@section('page_title', 'Detail Jabatan')

@section('content')

<div id="djJabatanPage" class="m-0 box-border w-full max-w-none">

    {{-- =====================================================
         INFORMASI JABATAN
    ===================================================== --}}
    <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 md:px-9 md:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-4">

            <div>
                <h1 class="mb-1 text-2xl font-bold leading-tight text-[#2C4A3E]">
                    Detail Jabatan
                </h1>

                <p class="text-sm leading-[1.45] text-gray-600">
                    Informasi lengkap tipe, hierarki, standar nilai, dan kebutuhan jabatan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">

                {{-- KEMBALI --}}
                <a
                    href="{{ route('hrd.jabatan.index') }}"
                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border border-[#C6D2C9] bg-[#F4F6F4] px-[18px] py-2.5 text-sm font-semibold leading-[1.2] text-[#2C4A3E] no-underline hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59] active:text-[#FDFDFC]"
                >
                    Kembali
                </a>

                {{-- EDIT --}}
                <a
                    href="{{ route('hrd.jabatan.edit', $jabatan) }}"
                    class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-lg border border-[#E3B535] bg-[#E3B535] px-[18px] py-2.5 text-sm font-bold leading-[1.2] text-gray-900 no-underline hover:border-[#CCA024] hover:bg-[#CCA024] hover:text-gray-900 active:border-[#CCA024] active:bg-[#CCA024] active:text-gray-900"
                >
                    Edit
                </a>

            </div>

        </div>

        {{-- INFORMASI JABATAN --}}
        <div class="grid grid-cols-1 md:grid-cols-[220px_minmax(0,1fr)] md:border-t md:border-[#EDF0EE]">

            {{-- NAMA JABATAN --}}
            <div class="pt-3 pb-1 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Nama Jabatan
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-gray-900 md:py-[13px]">
                {{ $jabatan->nama_jabatan }}
            </div>

            {{-- TIPE JABATAN --}}
            <div class="pt-3 pb-1 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Tipe Jabatan
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 md:py-[13px]">

                @if($jabatan->tipe_jabatan === 'struktural')

                    <span class="inline-block whitespace-nowrap rounded-md border border-[#E3B535] bg-[#FDF6DF] px-[11px] py-1 text-[13px] font-bold leading-[1.2] text-[#2C4A3E]">
                        Struktural
                    </span>

                @else

                    <span class="inline-block whitespace-nowrap rounded-md border border-[#4A7C59] bg-[#F4F6F4] px-[11px] py-1 text-[13px] font-bold leading-[1.2] text-[#2C4A3E]">
                        Operasional
                    </span>

                @endif

            </div>

            {{-- URUTAN STRUKTURAL --}}
            @if($jabatan->tipe_jabatan === 'struktural')

                <div class="pt-3 pb-1 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                    Urutan Struktural
                </div>

                <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-gray-900 md:py-[13px]">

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

                    {{ $jabatan->urutan_struktural }}
                    &mdash;
                    {{ $labelUrutan[$jabatan->urutan_struktural] ?? '-' }}

                </div>

            @endif

            {{-- LEVEL JABATAN --}}
            @if($jabatan->tipe_jabatan !== 'struktural')

                <div class="pt-3 pb-1 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                    Level Jabatan
                </div>

                <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-gray-900 md:py-[13px]">

                    @if(mb_strtolower(trim($jabatan->nama_jabatan)) === 'crew')

                        Crew (Jabatan Awal)

                    @else

                        Level {{ $jabatan->level_jabatan }}

                    @endif

                </div>

            @endif

            {{-- STANDAR NILAI --}}
            <div class="pt-3 pb-1 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Standar Nilai
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-gray-900 md:py-[13px]">
                {{ number_format($jabatan->standar_nilai, 2) }}
            </div>

            {{-- JUMLAH KARYAWAN --}}
            <div class="pt-3 pb-1 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Jumlah Karyawan
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 md:py-[13px]">

                <span class="inline-block whitespace-nowrap rounded-md border border-[#D1DBD4] bg-[#F4F6F4] px-3 py-1 text-[13px] font-bold text-[#2C4A3E]">
                    {{ $jabatan->karyawans->count() }} orang
                </span>

            </div>

            {{-- DESKRIPSI --}}
            <div class="pt-3 pb-1 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Deskripsi
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-gray-900 md:py-[13px]">
                {{ $jabatan->deskripsi ?: '-' }}
            </div>

        </div>

    </div>

    {{-- =====================================================
         SKILL YANG DIBUTUHKAN
    ===================================================== --}}
    @unless(mb_strtolower(trim($jabatan->nama_jabatan)) === 'crew')

        <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 md:px-9 md:py-7">

            {{-- HEADER --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-4">

                <div>
                    <h2 class="mb-1 text-lg font-bold leading-[1.3] text-[#2C4A3E]">
                        Skill yang Dibutuhkan
                    </h2>

                    <p class="text-sm leading-[1.45] text-gray-600">
                        Tentukan skill dan level minimum yang dibutuhkan untuk jabatan ini.
                    </p>
                </div>

            </div>

            {{-- FORM TAMBAH SKILL --}}
            @if($availableSkills->count() > 0)

                <form
                    method="POST"
                    action="{{ route('hrd.jabatan.skill.store', $jabatan) }}"
                    class="mb-5 rounded-lg border border-[#E2E8E4] bg-[#F4F6F4] px-5 py-[18px]"
                >
                    @csrf

                    <div class="grid grid-cols-1 items-end gap-3.5 min-[821px]:grid-cols-[minmax(0,1fr)_220px_auto]">

                        {{-- PILIH SKILL --}}
                        <div>

                            <label
                                for="skill_id"
                                class="mb-[7px] block text-[13.5px] font-bold text-gray-900"
                            >
                                Skill
                            </label>

                            <select
                                id="skill_id"
                                name="skill_id"
                                required
                                class="box-border h-[42px] w-full rounded-lg border border-[#CBD5E1] bg-white px-3 text-sm text-gray-900 outline-none focus:border-[#4A7C59]"
                            >
                                <option value="">
                                    -- Pilih Skill --
                                </option>

                                @foreach($availableSkills as $skill)

                                    <option value="{{ $skill->id }}">
                                        {{ $skill->nama_skill }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- LEVEL DIBUTUHKAN --}}
                        <div>

                            <label
                                for="level_dibutuhkan"
                                class="mb-[7px] block text-[13.5px] font-bold text-gray-900"
                            >
                                Level Dibutuhkan
                            </label>

                            <select
                                id="level_dibutuhkan"
                                name="level_dibutuhkan"
                                required
                                class="box-border h-[42px] w-full rounded-lg border border-[#CBD5E1] bg-white px-3 text-sm text-gray-900 outline-none focus:border-[#4A7C59]"
                            >

                                @for($level = 1; $level <= 5; $level++)

                                    <option value="{{ $level }}">
                                        Level {{ $level }}
                                    </option>

                                @endfor

                            </select>

                        </div>

                        {{-- TOMBOL TAMBAH SKILL --}}
                        <button
                            type="submit"
                            class="inline-flex box-border h-[42px] w-full cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-[#4A7C59] bg-[#4A7C59] px-[18px] text-sm font-bold leading-[1.2] text-[#FDFDFC] hover:border-[#3B6649] hover:bg-[#3B6649] hover:text-[#FDFDFC] active:border-[#3B6649] active:bg-[#3B6649] min-[821px]:w-auto"
                        >
                            + Tambah
                        </button>

                    </div>

                </form>

            @endif

            {{-- TABEL SKILL --}}
            <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

                <table class="w-full min-w-[640px] border-collapse text-left">

                    <thead>
                        <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                            <th class="w-16 whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                                No
                            </th>

                            <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                                Skill
                            </th>

                            <th class="w-[190px] whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                                Level Dibutuhkan
                            </th>

                            <th class="w-[130px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                                Aksi
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse($jabatan->jabatanSkills as $jabatanSkill)

                            <tr class="hover:bg-[#FDFDFC]">

                                <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 py-[13px] text-[14.5px] font-bold text-gray-800">
                                    {{ $jabatanSkill->skill->nama_skill }}
                                </td>

                                <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                    Level {{ $jabatanSkill->level_dibutuhkan }}
                                </td>

                                <td class="px-4 py-[13px] text-center">

                                    <form
                                        method="POST"
                                        action="{{ route('hrd.jabatan.skill.destroy', [
                                            'jabatan' => $jabatan,
                                            'jabatanSkill' => $jabatanSkill
                                        ]) }}"
                                        class="inline"
                                        onsubmit="return confirm('Hapus skill ini dari jabatan?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex box-border cursor-pointer items-center justify-center whitespace-nowrap rounded-[7px] border border-red-200 bg-white px-[13px] py-[7px] text-[13px] font-bold leading-[1.2] text-red-800 hover:border-red-800 hover:bg-red-800 hover:text-white active:border-red-800 active:bg-red-800"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="4"
                                    class="px-4 py-[26px] text-center text-sm text-gray-500"
                                >
                                    Belum ada skill yang dibutuhkan untuk jabatan ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    @endunless

    {{-- =====================================================
         KARYAWAN PADA JABATAN INI
    ===================================================== --}}
    <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 md:px-9 md:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-4">

            <div>
                <h2 class="mb-1 text-lg font-bold leading-[1.3] text-[#2C4A3E]">
                    Karyawan pada Jabatan Ini
                </h2>

                <p class="text-sm leading-[1.45] text-gray-600">
                    Daftar karyawan yang saat ini menempati jabatan ini.
                </p>
            </div>

        </div>

        {{-- TABEL KARYAWAN --}}
        <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

            <table class="w-full min-w-[640px] border-collapse text-left">

                <thead>
                    <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                        <th class="w-16 whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            No
                        </th>

                        <th class="w-[160px] whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            NIK
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Nama
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Departemen
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($jabatan->karyawans as $karyawan)

                        <tr class="hover:bg-[#FDFDFC]">

                            <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                {{ $karyawan->nik }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] font-bold text-gray-800">
                                {{ $karyawan->nama }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                {{ $karyawan->departemen->nama_departemen }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                class="px-4 py-[26px] text-center text-sm text-gray-500"
                            >
                                Belum ada karyawan pada jabatan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- =====================================================
         ASSESSMENT YANG MENGGUNAKAN JABATAN INI
    ===================================================== --}}
    <div class="mb-5 box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 md:px-9 md:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-4">

            <div>
                <h2 class="mb-1 text-lg font-bold leading-[1.3] text-[#2C4A3E]">
                    Assessment yang Menggunakan Jabatan Ini
                </h2>

                <p class="text-sm leading-[1.45] text-gray-600">
                    Daftar assessment yang mengacu pada jabatan ini.
                </p>
            </div>

        </div>

        {{-- TABEL ASSESSMENT --}}
        <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

            <table class="w-full min-w-[640px] border-collapse text-left">

                <thead>
                    <tr class="border-b border-[#D8E0DA] bg-[#F4F6F4]">

                        <th class="w-16 whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            No
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Nama Assessment
                        </th>

                        <th class="w-[150px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Standar
                        </th>

                        <th class="w-[150px] whitespace-nowrap px-4 py-[13px] text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#2C4A3E]">
                            Status
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($jabatan->assessments as $assessment)

                        @php
                            $stLower = mb_strtolower(trim($assessment->status));

                            $stClass = in_array(
                                $stLower,
                                ['nonaktif', 'non-aktif', 'tidak aktif', 'inactive']
                            ) ? 'nonaktif' : 'aktif';
                        @endphp

                        <tr class="hover:bg-[#FDFDFC]">

                            <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-[13px] text-[14.5px] font-bold text-gray-800">
                                {{ $assessment->nama_assessment }}
                            </td>

                            <td class="px-4 py-[13px] text-center text-[14.5px] text-gray-800">
                                {{ number_format($assessment->standar_nilai, 2) }}
                            </td>

                            <td class="px-4 py-[13px] text-center">

                                <span class="inline-block whitespace-nowrap rounded-md px-[11px] py-1 text-[12.5px] font-bold leading-[1.2]
                                    {{ $stClass === 'nonaktif'
                                        ? 'bg-[#991B1B] text-white'
                                        : 'bg-[#4A7C59] text-[#FDFDFC]' }}"
                                >
                                    {{ ucfirst($assessment->status) }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                class="px-4 py-[26px] text-center text-sm text-gray-500"
                            >
                                Belum ada assessment untuk jabatan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
