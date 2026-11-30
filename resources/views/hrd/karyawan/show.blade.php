
@extends('layouts.hrd')

@section('title', 'Detail Karyawan')
@section('page_title', 'Detail Karyawan')

@section('content')

<div class="w-full max-w-none">

    {{-- ======================================
         TOMBOL AKSI ATAS
    ====================================== --}}
    <div class="mb-5 flex flex-wrap items-center justify-end gap-2.5">

        <a
            href="{{ route('hrd.karyawan.edit', $karyawan) }}"
            class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#E8C94E] bg-[#E8C94E] px-4 py-2.5 text-sm font-semibold leading-tight text-gray-900 no-underline transition-colors duration-200 hover:border-[#D4B83B] hover:bg-[#D4B83B]"
        >
            Edit Data
        </a>

        <a
            href="{{ route('hrd.riwayat.show', $karyawan) }}"
            class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#438452] px-4 py-2.5 text-sm font-semibold leading-tight text-white no-underline transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] hover:text-white"
        >
            Lihat Riwayat Lengkap
        </a>

    </div>

    {{-- ======================================
         IDENTITAS KARYAWAN
    ====================================== --}}
    <div class="mb-5 rounded-xl border border-[#E2E8E4] bg-white p-[18px] sm:p-6 lg:px-7">

        {{-- HEADER --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-[18px]">

            <div>
                <h1 class="mb-1.5 text-2xl font-bold leading-tight text-[#214B38]">
                    Detail Karyawan
                </h1>

                <p class="text-[14.5px] leading-relaxed text-gray-500">
                    Informasi profil, akun login, dan posisi kepegawaian karyawan.
                </p>
            </div>

            <a
                href="{{ route('hrd.karyawan.index') }}"
                class="ml-auto inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#C6D2C9] bg-[#F5F6EF] px-[18px] py-2.5 text-sm font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#438452] hover:text-white"
            >
                Kembali
            </a>

        </div>

        {{-- ======================================
             PROFIL DAN DATA PEKERJAAN
        ====================================== --}}
        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">

            {{-- PROFIL & AKUN --}}
            <div class="min-w-0 rounded-lg border border-[#E2E8E4] bg-[#FDFDFC] p-4 sm:p-5">

                <h2 class="mb-3.5 rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-3.5 py-2.5 text-sm font-bold text-[#214B38]">
                    Profil &amp; Akun
                </h2>

                <table class="w-full border-collapse text-left">

                    <tbody class="divide-y divide-[#EDF0EE]">

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                NIK
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">
                                {{ $karyawan->nik }}
                            </td>
                        </tr>

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                Nama Karyawan
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">
                                {{ $karyawan->nama }}
                            </td>
                        </tr>

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                Username
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">
                                {{ $karyawan->user->username ?? '-' }}
                            </td>
                        </tr>

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                Email
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">
                                {{ $karyawan->user->email ?? '-' }}
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            {{-- DATA PEKERJAAN --}}
            <div class="min-w-0 rounded-lg border border-[#E2E8E4] bg-[#FDFDFC] p-4 sm:p-5">

                <h2 class="mb-3.5 rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-3.5 py-2.5 text-sm font-bold text-[#214B38]">
                    Data Pekerjaan
                </h2>

                <table class="w-full border-collapse text-left">

                    <tbody class="divide-y divide-[#EDF0EE]">

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                PT/Perusahaan
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">
                                {{ $karyawan->pt ?: '-' }}
                            </td>
                        </tr>

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                Departemen
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">
                                {{ $karyawan->departemen->nama_departemen }}
                            </td>
                        </tr>

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                Jabatan
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">

                                {{ $karyawan->jabatan->nama_jabatan }}

                                <span class="mt-1 block text-[12.5px] font-medium text-gray-500">

                                    @if(mb_strtolower(trim($karyawan->jabatan->nama_jabatan)) === 'crew')
                                        Jabatan Awal
                                    @else
                                        Level {{ $karyawan->jabatan->level_jabatan }}
                                    @endif

                                </span>

                            </td>
                        </tr>

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                Tanggal Masuk
                            </th>

                            <td class="block break-words py-1 text-sm font-semibold text-gray-900 sm:table-cell sm:py-[11px] sm:align-top">
                                {{ \Carbon\Carbon::parse($karyawan->tanggal_masuk)->format('d-m-Y') }}
                            </td>
                        </tr>

                        <tr class="block py-2 sm:table-row sm:py-0">
                            <th class="block w-full py-1 text-[13.5px] font-bold text-gray-600 sm:table-cell sm:w-[155px] sm:py-[11px] sm:pr-3.5 sm:align-top">
                                Status
                            </th>

                            <td class="block py-1 sm:table-cell sm:py-[11px] sm:align-top">

                                @if($karyawan->status === 'aktif')
                                    <span class="inline-flex rounded-md bg-[#438452] px-3 py-1 text-[12.5px] font-bold leading-tight text-white">
                                        Aktif
                                    </span>
                                @elseif($karyawan->status === 'nonaktif')
                                    <span class="inline-flex rounded-md bg-red-800 px-3 py-1 text-[12.5px] font-bold leading-tight text-white">
                                        Nonaktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-md bg-gray-100 px-3 py-1 text-[12.5px] font-bold leading-tight text-gray-700">
                                        {{ ucfirst($karyawan->status) }}
                                    </span>
                                @endif

                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- ======================================
         SKILL SAAT INI
    ====================================== --}}
    @unless($isCrew)

        <div class="mb-5 rounded-xl border border-[#E2E8E4] bg-white p-[18px] sm:p-6 lg:px-7">

            <div class="mb-6 border-b border-gray-200 pb-[18px]">

                <h2 class="mb-1 text-lg font-bold text-[#214B38]">
                    Skill Saat Ini
                </h2>

                <p class="text-[14.5px] leading-relaxed text-gray-500">
                    Kelola skill yang dimiliki karyawan beserta level kompetensinya.
                </p>

            </div>

            {{-- FORM TAMBAH SKILL --}}
            <form
                method="POST"
                action="{{ route('hrd.karyawan.skill.store', $karyawan) }}"
                class="mb-5 rounded-lg border border-[#E2E8E4] bg-[#F5F6EF] p-4 sm:p-5"
            >
                @csrf

                <div class="grid grid-cols-1 items-end gap-3.5 lg:grid-cols-[minmax(0,1fr)_180px_180px_auto]">

                    {{-- PILIH SKILL --}}
                    <div class="min-w-0">
                        <label
                            for="skill_id"
                            class="mb-2 block text-[13.5px] font-bold text-gray-900"
                        >
                            Skill
                        </label>

                        <select
                            id="skill_id"
                            name="skill_id"
                            required
                            class="h-[42px] w-full rounded-lg border border-[#CBD5E1] bg-white px-3 text-sm text-gray-900 outline-none transition-colors focus:border-[#438452]"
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

                    {{-- LEVEL SKILL --}}
                    <div class="min-w-0">
                        <label
                            for="level_skill"
                            class="mb-2 block text-[13.5px] font-bold text-gray-900"
                        >
                            Level Skill
                        </label>

                        <select
                            id="level_skill"
                            name="level_skill"
                            required
                            class="h-[42px] w-full rounded-lg border border-[#CBD5E1] bg-white px-3 text-sm text-gray-900 outline-none transition-colors focus:border-[#438452]"
                        >
                            @for($level = 1; $level <= 5; $level++)
                                <option value="{{ $level }}">
                                    Level {{ $level }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    {{-- TANGGAL PENILAIAN --}}
                    <div class="min-w-0">
                        <label
                            for="tanggal_penilaian"
                            class="mb-2 block text-[13.5px] font-bold text-gray-900"
                        >
                            Tanggal Penilaian
                        </label>

                        <input
                            type="date"
                            id="tanggal_penilaian"
                            name="tanggal_penilaian"
                            value="{{ now()->toDateString() }}"
                            required
                            class="h-[42px] w-full rounded-lg border border-[#CBD5E1] bg-white px-3 text-sm text-gray-900 outline-none transition-colors focus:border-[#438452]"
                        >
                    </div>

                    {{-- SIMPAN --}}
                    <button
                        type="submit"
                        class="inline-flex h-[42px] w-full cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#438452] px-[18px] text-sm font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] lg:w-auto"
                    >
                        + Simpan
                    </button>

                </div>

            </form>

            {{-- TABEL SKILL --}}
            <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

                <table class="w-full min-w-[640px] border-collapse text-left">

                    <thead>
                        <tr class="border-b border-[#D8E0DA] bg-[#F5F6EF]">

                            <th class="w-[60px] px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                No
                            </th>

                            <th class="px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Skill
                            </th>

                            <th class="px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Level
                            </th>

                            <th class="px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Tanggal Penilaian
                            </th>

                            <th class="w-[110px] px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Aksi
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">

                        @forelse($karyawan->karyawanSkills as $karyawanSkill)

                            <tr class="transition-colors duration-150 hover:bg-[#FDFDFC]">

                                <td class="px-3.5 py-[13px] text-sm text-gray-800">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-3.5 py-[13px] text-sm font-bold text-gray-800">
                                    {{ $karyawanSkill->skill->nama_skill }}
                                </td>

                                <td class="px-3.5 py-[13px] text-sm text-gray-800">
                                    Level {{ $karyawanSkill->level_skill }}
                                </td>

                                <td class="px-3.5 py-[13px] text-sm text-gray-800">
                                    {{ $karyawanSkill->tanggal_penilaian
                                        ? \Carbon\Carbon::parse($karyawanSkill->tanggal_penilaian)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td class="px-3.5 py-[13px]">
                                    <form
                                        method="POST"
                                        action="{{ route('hrd.karyawan.skill.destroy', [
                                            'karyawan' => $karyawan,
                                            'karyawanSkill' => $karyawanSkill
                                        ]) }}"
                                        onsubmit="return confirm('Hapus skill ini dari karyawan?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-800 bg-red-800 px-[13px] py-[7px] text-[13px] font-semibold leading-tight text-white transition-colors duration-200 hover:border-red-900 hover:bg-red-900"
                                        >
                                            Hapus
                                        </button>

                                    </form>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="5"
                                    class="px-4 py-7 text-center text-sm text-gray-500"
                                >
                                    Karyawan belum memiliki skill.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    @endunless

    {{-- ======================================
         RIWAYAT JABATAN
    ====================================== --}}
    <div class="mb-5 rounded-xl border border-[#E2E8E4] bg-white p-[18px] sm:p-6 lg:px-7">

        <div class="mb-6 border-b border-gray-200 pb-[18px]">

            <h2 class="mb-1 text-lg font-bold text-[#214B38]">
                Riwayat Jabatan
            </h2>

            <p class="text-[14.5px] leading-relaxed text-gray-500">
                Catatan perubahan jabatan karyawan.
            </p>

        </div>

        <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

            <table class="w-full min-w-[640px] border-collapse text-left">

                <thead>
                    <tr class="border-b border-[#D8E0DA] bg-[#F5F6EF]">

                        <th class="w-[60px] px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                            No
                        </th>

                        <th class="px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                            Jabatan
                        </th>

                        <th class="px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                            Jenis
                        </th>

                        <th class="px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                            Mulai
                        </th>

                        <th class="px-3.5 py-3 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                            Selesai
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($karyawan->riwayatJabatans as $riwayat)

                        <tr class="transition-colors duration-150 hover:bg-[#FDFDFC]">

                            <td class="px-3.5 py-[13px] text-sm text-gray-800">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-3.5 py-[13px] text-sm font-bold text-gray-800">
                                {{ $riwayat->jabatan->nama_jabatan }}
                            </td>

                            <td class="px-3.5 py-[13px] text-sm text-gray-800">
                                {{ ucfirst($riwayat->jenis_perubahan) }}
                            </td>

                            <td class="px-3.5 py-[13px] text-sm text-gray-800">
                                {{ \Carbon\Carbon::parse($riwayat->tanggal_mulai)->format('d-m-Y') }}
                            </td>

                            <td class="px-3.5 py-[13px] text-sm text-gray-800">

                                @if($riwayat->tanggal_selesai)

                                    {{ \Carbon\Carbon::parse($riwayat->tanggal_selesai)->format('d-m-Y') }}

                                @else

                                    <span class="inline-flex rounded-md bg-[#438452] px-3 py-1 text-[12.5px] font-bold leading-tight text-white">
                                        Masih aktif
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="5"
                                class="px-4 py-7 text-center text-sm text-gray-500"
                            >
                                Belum ada riwayat jabatan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
