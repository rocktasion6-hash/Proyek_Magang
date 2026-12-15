@extends('layouts.hrd')

@section('title', 'Detail Karyawan')
@section('page_title', 'Detail Karyawan')
@section('page_description', 'Informasi profil, akun login, pekerjaan, skill, dan riwayat jabatan karyawan.')

@section('content')
<a class="mb-4 inline-block rounded-lg bg-[#2c4a3e] px-4 py-2 font-semibold text-white" href="{{ route('hrd.karyawan.plan',$karyawan) }}">Kelola Rencana Assessment</a>

@php

    /*
    |--------------------------------------------------------------------------
    | DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

    $jabatan = $karyawan->jabatan;

    $aktif = $karyawan->status === 'aktif';

    $totalSkill = $karyawan->karyawanSkills->count();

    $totalRiwayat = $karyawan->riwayatJabatans->count();

    /*
    |--------------------------------------------------------------------------
    | CLASS TAILWIND
    |--------------------------------------------------------------------------
    */

    $sectionClass = '
        box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df]
        bg-white p-4 sm:p-5
    ';

    $sectionTitleClass = '
        relative flex min-h-[46px]
        flex-wrap items-center justify-between
        gap-3 rounded-lg bg-[#f4f6f3]
        py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        cursor-pointer items-center justify-center
        gap-2 whitespace-nowrap rounded-lg
        border px-4 text-sm font-semibold
        no-underline transition-colors duration-200
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $greenButtonClass = '
        border-[#4c7b58] bg-[#4c7b58]
        text-white
        hover:border-[#2c4a3e]
        hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white
        text-[#304c3f]
        hover:border-[#4c7b58]
        hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $yellowButtonClass = '
        border-[#e3b535] bg-[#e3b535]
        text-[#304c3f]
        hover:border-[#d2a52d]
        hover:bg-[#d2a52d]
        focus-visible:outline-[#e3b535]
    ';

    $redButtonClass = '
        border-red-300 bg-white
        text-red-600
        hover:border-red-600
        hover:bg-red-50
        focus-visible:outline-red-600
    ';

    $inputClass = '
        box-border block h-10 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $labelClass = '
        mb-2 block text-sm
        font-semibold text-gray-700
    ';

    $fieldRowClass = '
        grid min-w-0 grid-cols-1
        items-start gap-1.5 py-3.5
        sm:grid-cols-[135px_minmax(0,1fr)]
        sm:gap-4
    ';

    $fieldLabelClass = '
        text-sm font-medium text-gray-500
    ';

    $fieldValueClass = '
        min-w-0 text-sm font-semibold
        leading-relaxed text-gray-800
        [overflow-wrap:anywhere]
    ';

    $tableHeaderClass = '
        px-4 py-3.5 text-xs
        font-bold text-[#304c3f]
        align-middle whitespace-nowrap
    ';

    $tableBodyClass = '
        px-4 py-4 text-sm
        leading-relaxed align-middle
        text-gray-700
    ';

    $tableWrapperClass = '
        w-full min-w-0 overflow-x-auto
        rounded-lg border border-[#e0e5df]
        [scrollbar-width:thin]
        [scrollbar-color:#c4d0c7_#f4f6f3]
    ';

    /*
    |--------------------------------------------------------------------------
    | FORMAT INFORMASI
    |--------------------------------------------------------------------------
    */

    $formatTanggal = function ($tanggal) {

        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->format('d-m-Y')
            : '-';

    };

    $profilKaryawan = [
        'Nama Karyawan' => $karyawan->nama,
        'NIK' => $karyawan->nik,
        'Username' => $karyawan->user?->username ?? '-',
        'Email' => $karyawan->user?->email ?? '-',
    ];

    $jenisPerubahanClass = [
        'awal' => 'border-gray-200 bg-gray-100 text-gray-600',
        'kenaikan' => 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',
        'pemindahan' => 'border-blue-200 bg-blue-50 text-blue-700',
        'peningkatan_skill' => 'border-yellow-200 bg-yellow-50 text-yellow-800',
    ];

@endphp

<div id="detailKaryawanPage"
     class="box-border w-full min-w-0
            max-w-full space-y-5">

    {{-- =========================================
         PESAN BERHASIL
    ========================================= --}}

    @if (session('success'))

        <div role="status"
             class="flex items-center gap-3
                    rounded-lg border
                    border-[#d3e3d6]
                    border-l-4 border-l-[#4c7b58]
                    bg-[#edf3ee] px-4 py-3.5
                    text-sm font-medium
                    text-[#304c3f]">

            <svg
                aria-hidden="true"
                class="h-5 w-5 shrink-0 text-[#4c7b58]"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">

                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>

            </svg>

            {{ session('success') }}

        </div>

    @endif

    {{-- =========================================
         PESAN ERROR
    ========================================= --}}

    @if ($errors->any())

        <div role="alert"
             class="rounded-lg border border-red-200
                    border-l-4 border-l-red-600
                    bg-red-50 px-4 py-3.5">

            <p class="text-sm font-semibold text-red-700">

                Terjadi kesalahan

            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5
                       text-sm leading-relaxed text-red-700">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- =========================================
         INFORMASI KARYAWAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- JUDUL DAN TOMBOL AKSI --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Informasi Karyawan

            </h2>

            <div class="flex flex-wrap items-center gap-2">

                {{-- TOMBOL KEMBALI --}}

                <a
                    href="{{ route('hrd.karyawan.index') }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}">

                    Kembali

                </a>

                {{-- TOMBOL EDIT DATA --}}

                <a
                    href="{{ route('hrd.karyawan.edit', $karyawan) }}"

                    class="{{ $buttonClass }}
                           {{ $yellowButtonClass }}">

                    Edit Karyawan

                </a>

                {{-- TOMBOL RIWAYAT LENGKAP --}}

                <a
                    href="{{ route('hrd.riwayat.show', $karyawan) }}"

                    class="{{ $buttonClass }}
                           {{ $greenButtonClass }}">

                    Riwayat Lengkap

                </a>

            </div>

        </div>

        {{-- DESKRIPSI BAGIAN --}}

        <p class="mb-5 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Informasi identitas, akun login,
            dan posisi pekerjaan karyawan saat ini.

        </p>

        {{-- =========================================
             PROFIL DAN DATA PEKERJAAN
        ========================================= --}}

        <div class="grid min-w-0 grid-cols-1
                    items-stretch gap-4
                    xl:grid-cols-2">

            {{-- =========================================
                 PROFIL & AKUN
            ========================================= --}}

            <div class="min-w-0 rounded-xl
                        border border-[#e0e5df]
                        bg-white p-4">

                <div class="{{ $sectionTitleClass }}">

                    <span
                        aria-hidden="true"
                        class="{{ $sectionLineClass }}">
                    </span>

                    <h3 class="text-sm font-bold
                               text-[#304c3f]">

                        Profil &amp; Akun

                    </h3>

                </div>

                <dl class="mt-2 divide-y divide-[#e8ece8]">

                    @foreach ($profilKaryawan as $label => $value)

                        <div class="{{ $fieldRowClass }}">

                            <dt class="{{ $fieldLabelClass }}">

                                {{ $label }}

                            </dt>

                            <dd class="{{ $fieldValueClass }}">

                                {{ $value ?: '-' }}

                            </dd>

                        </div>

                    @endforeach

                </dl>

            </div>

            {{-- =========================================
                 DATA PEKERJAAN
            ========================================= --}}

            <div class="min-w-0 rounded-xl
                        border border-[#e0e5df]
                        bg-white p-4">

                <div class="{{ $sectionTitleClass }}">

                    <span
                        aria-hidden="true"
                        class="{{ $sectionLineClass }}">
                    </span>

                    <h3 class="text-sm font-bold
                               text-[#304c3f]">

                        Data Pekerjaan

                    </h3>

                </div>

                <dl class="mt-2 divide-y divide-[#e8ece8]">

                    {{-- PT / PERUSAHAAN --}}

                    <div class="{{ $fieldRowClass }}">

                        <dt class="{{ $fieldLabelClass }}">

                            PT/Perusahaan

                        </dt>

                        <dd class="{{ $fieldValueClass }}">

                            {{ $karyawan->pt ?: '-' }}

                        </dd>

                    </div>

                    {{-- DEPARTEMEN --}}

                    <div class="{{ $fieldRowClass }}">

                        <dt class="{{ $fieldLabelClass }}">

                            Departemen

                        </dt>

                        <dd class="{{ $fieldValueClass }}">

                            {{ $karyawan->departemen?->nama_departemen ?? '-' }}

                        </dd>

                    </div>

                    {{-- JABATAN --}}

                    <div class="{{ $fieldRowClass }}">

                        <dt class="{{ $fieldLabelClass }}">

                            Jabatan

                        </dt>

                        <dd class="{{ $fieldValueClass }}">

                            <span class="block">

                                {{ $jabatan?->nama_jabatan ?? '-' }}

                            </span>

                            @if ($jabatan)

                                <div class="mt-1.5">

                                    @if (
                                        mb_strtolower(
                                            trim($jabatan->nama_jabatan)
                                        ) === 'crew'
                                    )

                                        <span class="inline-flex
                                                     rounded-md
                                                     border border-gray-200
                                                     bg-gray-100
                                                     px-2.5 py-1
                                                     text-xs font-medium
                                                     text-gray-600">

                                            Jabatan Awal

                                        </span>

                                    @elseif ($jabatan->level_jabatan !== null)

                                        <span class="inline-flex
                                                     rounded-md
                                                     border border-yellow-200
                                                     bg-yellow-50
                                                     px-2.5 py-1
                                                     text-xs font-semibold
                                                     text-yellow-800">

                                            Level {{ $jabatan->level_jabatan }}

                                        </span>

                                    @endif

                                </div>

                            @endif

                        </dd>

                    </div>

                    {{-- TANGGAL MASUK --}}

                    <div class="{{ $fieldRowClass }}">

                        <dt class="{{ $fieldLabelClass }}">

                            Tanggal Masuk

                        </dt>

                        <dd class="{{ $fieldValueClass }}
                                   tabular-nums">

                            {{ $formatTanggal($karyawan->tanggal_masuk) }}

                        </dd>

                    </div>

                    {{-- STATUS KARYAWAN --}}

                    <div class="{{ $fieldRowClass }}">

                        <dt class="{{ $fieldLabelClass }}">

                            Status Karyawan

                        </dt>

                        <dd class="min-w-0">

                            <span class="inline-flex
                                         items-center gap-2
                                         whitespace-nowrap
                                         text-sm font-medium

                                         {{ $aktif
                                            ? 'text-[#4c7b58]'
                                            : 'text-gray-500' }}">

                                {{-- INDIKATOR STATUS --}}

                                <span
                                    aria-hidden="true"

                                    class="inline-flex
                                           h-[24px] w-[44px]
                                           shrink-0 items-center
                                           rounded-full p-[3px]

                                           {{ $aktif
                                                ? 'justify-end bg-[#4c7b58]'
                                                : 'justify-start bg-gray-400' }}">

                                    <span class="block h-[18px]
                                                 w-[18px]
                                                 rounded-full
                                                 bg-white shadow-sm">
                                    </span>

                                </span>

                                {{ ucfirst($karyawan->status ?? '') ?: '-' }}

                            </span>

                        </dd>

                    </div>

                </dl>

            </div>

        </div>

    </section>

    {{-- =========================================
         SKILL SAAT INI

         Tidak ditampilkan untuk jabatan Crew.
    ========================================= --}}

    @unless ($isCrew)

        <section class="{{ $sectionClass }}"
                 data-live-filter-section>

            {{-- JUDUL BAGIAN DAN LIVE SEARCH --}}

            <div class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="shrink-0 text-base
                           font-bold text-[#304c3f]">

                    Skill Saat Ini

                </h2>

                {{-- FILTER SKILL --}}

                <div class="flex min-w-0 flex-1
                            basis-[260px] flex-wrap
                            items-center justify-end gap-2">

                    <div class="relative min-w-0
                                flex-1 basis-[150px]
                                max-w-[240px]">

                        <svg
                            aria-hidden="true"
                            class="pointer-events-none
                                   absolute left-3 top-1/2
                                   h-4 w-4 -translate-y-1/2
                                   text-gray-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 4 4"/>

                        </svg>

                        <input
                            type="search"

                            data-filter-input

                            aria-label="Cari skill karyawan"

                            placeholder="Cari skill..."

                            autocomplete="off"

                            class="{{ $inputClass }} !pl-9">

                    </div>

                    <button
                        type="button"

                        data-filter-reset

                        class="{{ $buttonClass }}
                               {{ $outlineButtonClass }}
                               w-[76px]">

                        Reset

                    </button>

                </div>

            </div>

            {{-- DESKRIPSI DAN TOTAL SKILL --}}

            <div class="mb-4 mt-4 flex flex-wrap
                        items-center justify-between gap-3">

                <p class="text-sm leading-relaxed
                          text-gray-500">

                    Kelola skill yang dimiliki karyawan
                    beserta level kompetensinya.

                </p>

                <span
                    data-filter-count
                    data-item-label="Skill"

                    role="status"
                    aria-live="polite"

                    class="rounded-md bg-[#e8eee9]
                           px-3 py-1.5 text-xs
                           font-semibold tabular-nums
                           text-[#304c3f]">

                    {{ $totalSkill }} Skill

                </span>

            </div>

            {{-- =========================================
                 FORM TAMBAH SKILL
            ========================================= --}}

            <form
                id="formTambahSkill"

                method="POST"

                action="{{ route('hrd.karyawan.skill.store', $karyawan) }}"

                class="mb-5 rounded-lg
                       border border-[#e0e5df]
                       bg-[#fafbf9] p-4">

                @csrf

                <div class="mb-4 flex items-center gap-2">

                    <svg
                        aria-hidden="true"
                        class="h-4 w-4 shrink-0 text-[#4c7b58]"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v8M8 12h8"/>

                    </svg>

                    <h3 class="text-sm font-semibold
                               text-[#304c3f]">

                        Tambah Skill Karyawan

                    </h3>

                </div>

                <div class="grid min-w-0 grid-cols-1
                            items-start gap-3
                            sm:grid-cols-2
                            xl:grid-cols-[minmax(0,1fr)_150px_180px_auto]">

                    {{-- =========================================
                         PILIH SKILL
                    ========================================= --}}

                    <div class="min-w-0">

                        <label
                            for="skill_id"
                            class="{{ $labelClass }}">

                            Skill

                            <span class="text-red-600">*</span>

                        </label>

                        <select
                            id="skill_id"

                            name="skill_id"

                            required

                            class="{{ $inputClass }}
                                   cursor-pointer

                                   @error('skill_id')
                                       !border-red-400
                                   @enderror">

                            <option value="">

                                Pilih Skill

                            </option>

                            @foreach ($availableSkills as $skill)

                                <option
                                    value="{{ $skill->id }}"

                                    @selected(old('skill_id') == $skill->id)>

                                    {{ $skill->nama_skill }}

                                </option>

                            @endforeach

                        </select>

                        @error('skill_id')

                            <p class="mt-1.5 text-xs
                                      font-medium text-red-600">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    {{-- =========================================
                         LEVEL SKILL
                    ========================================= --}}

                    <div class="min-w-0">

                        <label
                            for="level_skill"
                            class="{{ $labelClass }}">

                            Level Skill

                            <span class="text-red-600">*</span>

                        </label>

                        <select
                            id="level_skill"

                            name="level_skill"

                            required

                            class="{{ $inputClass }}
                                   cursor-pointer

                                   @error('level_skill')
                                       !border-red-400
                                   @enderror">

                            @for ($level = 1; $level <= 5; $level++)

                                <option
                                    value="{{ $level }}"

                                    @selected(old('level_skill', 1) == $level)>

                                    Level {{ $level }}

                                </option>

                            @endfor

                        </select>

                        @error('level_skill')

                            <p class="mt-1.5 text-xs
                                      font-medium text-red-600">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    {{-- =========================================
                         TANGGAL PENILAIAN
                    ========================================= --}}

                    <div class="min-w-0">

                        <label
                            for="tanggal_penilaian"
                            class="{{ $labelClass }}">

                            Tanggal Penilaian

                            <span class="text-red-600">*</span>

                        </label>

                        <input
                            type="date"

                            id="tanggal_penilaian"

                            name="tanggal_penilaian"

                            value="{{ old('tanggal_penilaian', now()->toDateString()) }}"

                            required

                            class="{{ $inputClass }}

                                   @error('tanggal_penilaian')
                                       !border-red-400
                                   @enderror">

                        @error('tanggal_penilaian')

                            <p class="mt-1.5 text-xs
                                      font-medium text-red-600">

                                {{ $message }}

                            </p>

                        @enderror

                    </div>

                    {{-- =========================================
                         TOMBOL SIMPAN
                    ========================================= --}}

                    <div class="min-w-0 sm:pt-7">

                        <button
                            type="submit"

                            class="{{ $buttonClass }}
                                   {{ $greenButtonClass }}
                                   w-full xl:w-auto">

                            <svg
                                aria-hidden="true"
                                class="h-4 w-4 shrink-0"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="M12 5v14M5 12h14"/>

                            </svg>

                            Simpan Skill

                        </button>

                    </div>

                </div>

            </form>

            {{-- =========================================
                 TABEL SKILL
            ========================================= --}}

            <div class="{{ $tableWrapperClass }}">

                <table class="w-full min-w-[640px]
                              table-fixed border-collapse
                              text-sm">

                    <colgroup>

                        <col class="w-[60px]">
                        <col>
                        <col class="w-[130px]">
                        <col class="w-[170px]">
                        <col class="w-[120px]">

                    </colgroup>

                    <thead class="border-b
                                  border-[#e0e5df]
                                  bg-[#f4f6f3]">

                        <tr>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">

                                No

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">

                                Skill

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">

                                Level

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">

                                Tanggal Penilaian

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($karyawan->karyawanSkills as $karyawanSkill)

                            <tr
                                data-filter-row

                                data-search="{{ ($karyawanSkill->skill?->nama_skill ?? '') . ' Level ' . $karyawanSkill->level_skill . ' ' . $formatTanggal($karyawanSkill->tanggal_penilaian) }}"

                                class="transition-colors
                                       duration-150
                                       hover:bg-[#fafbf9]
                                       [&[hidden]]:!hidden">

                                {{-- NOMOR --}}

                                <td
                                    data-row-number

                                    class="{{ $tableBodyClass }}
                                           text-center tabular-nums">

                                    {{ $loop->iteration }}

                                </td>

                                {{-- NAMA SKILL --}}

                                <td class="{{ $tableBodyClass }}
                                           font-semibold
                                           text-[#304c3f]
                                           [overflow-wrap:anywhere]">

                                    {{ $karyawanSkill->skill?->nama_skill ?? '-' }}

                                </td>

                                {{-- LEVEL SKILL --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <span class="inline-flex
                                                 items-center
                                                 justify-center
                                                 whitespace-nowrap
                                                 rounded-md border
                                                 border-yellow-200
                                                 bg-yellow-50
                                                 px-3 py-1.5
                                                 text-xs font-semibold
                                                 text-yellow-800">

                                        Level {{ $karyawanSkill->level_skill }}

                                    </span>

                                </td>

                                {{-- TANGGAL PENILAIAN --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center tabular-nums">

                                    {{ $formatTanggal($karyawanSkill->tanggal_penilaian) }}

                                </td>

                                {{-- HAPUS SKILL --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <form
                                        method="POST"

                                        action="{{ route('hrd.karyawan.skill.destroy', [
                                            'karyawan' => $karyawan,
                                            'karyawanSkill' => $karyawanSkill
                                        ]) }}"

                                        class="inline"

                                        onsubmit="return confirm('Hapus skill ini dari karyawan?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"

                                            class="{{ $buttonClass }}
                                                   {{ $redButtonClass }}
                                                   min-w-[78px]">

                                            Hapus

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="px-5 py-10 text-center">

                                    <svg
                                        aria-hidden="true"
                                        class="mx-auto mb-3 h-10 w-10
                                               text-[#9caf9f]"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">

                                        <circle cx="12" cy="8" r="5"/>
                                        <path d="m8 12-2 9 6-3 6 3-2-9"/>

                                    </svg>

                                    <p class="text-sm
                                              font-semibold text-gray-700">

                                        Belum ada skill

                                    </p>

                                    <p class="mt-1.5 text-xs
                                              text-gray-500">

                                        Karyawan belum memiliki
                                        skill yang terdaftar.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                        {{-- HASIL PENCARIAN KOSONG --}}

                        <tr
                            data-filter-empty

                            hidden

                            class="[&[hidden]]:!hidden">

                            <td colspan="5"
                                class="px-5 py-10 text-center">

                                <svg
                                    aria-hidden="true"
                                    class="mx-auto mb-3 h-10 w-10
                                           text-[#9caf9f]"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <circle cx="10" cy="10" r="6"/>
                                    <path d="m15 15 5 5"/>

                                </svg>

                                <p class="text-sm
                                          font-semibold text-gray-700">

                                    Skill tidak ditemukan

                                </p>

                                <p class="mt-1.5 text-xs
                                          text-gray-500">

                                    Tidak ada skill yang sesuai
                                    dengan pencarian.

                                </p>

                                <button
                                    type="button"

                                    data-filter-reset

                                    class="mt-4 text-sm font-semibold
                                           text-[#4c7b58]
                                           hover:text-[#2c4a3e]
                                           hover:underline">

                                    Reset Pencarian

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    @endunless

    {{-- =========================================
         RIWAYAT JABATAN
    ========================================= --}}

    <section class="{{ $sectionClass }}"
             data-live-filter-section>

        {{-- JUDUL BAGIAN DAN LIVE SEARCH --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="shrink-0 text-base
                       font-bold text-[#304c3f]">

                Riwayat Jabatan

            </h2>

            {{-- FILTER RIWAYAT JABATAN --}}

            <div class="flex min-w-0 flex-1
                        basis-[260px] flex-wrap
                        items-center justify-end gap-2">

                <div class="relative min-w-0
                            flex-1 basis-[150px]
                            max-w-[260px]">

                    <svg
                        aria-hidden="true"
                        class="pointer-events-none
                               absolute left-3 top-1/2
                               h-4 w-4 -translate-y-1/2
                               text-gray-400"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>

                    </svg>

                    <input
                        type="search"

                        data-filter-input

                        aria-label="Cari riwayat jabatan"

                        placeholder="Cari jabatan..."

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                <button
                    type="button"

                    data-filter-reset

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </button>

            </div>

        </div>

        {{-- DESKRIPSI DAN JUMLAH RIWAYAT --}}

        <div class="mb-4 mt-4 flex min-w-0
                    flex-wrap items-center
                    justify-between gap-3">

            <p class="text-sm leading-relaxed
                      text-gray-500">

                Catatan perubahan jabatan yang
                pernah dijalani oleh karyawan.

            </p>

            <span
                data-filter-count
                data-item-label="Riwayat"

                role="status"
                aria-live="polite"

                class="rounded-md bg-[#e8eee9]
                       px-3 py-1.5 text-xs
                       font-semibold tabular-nums
                       text-[#304c3f]">

                {{ $totalRiwayat }} Riwayat

            </span>

        </div>

        {{-- =========================================
             TABEL RIWAYAT JABATAN
        ========================================= --}}

        <div class="{{ $tableWrapperClass }}">

            <table class="w-full min-w-[680px]
                          table-fixed border-collapse
                          text-sm">

                <colgroup>

                    <col class="w-[60px]">
                    <col>
                    <col class="w-[160px]">
                    <col class="w-[145px]">
                    <col class="w-[145px]">

                </colgroup>

                <thead class="border-b
                              border-[#e0e5df]
                              bg-[#f4f6f3]">

                    <tr>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">

                            No

                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-left">

                            Jabatan

                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">

                            Jenis Perubahan

                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">

                            Tanggal Mulai

                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">

                            Tanggal Selesai

                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($karyawan->riwayatJabatans as $riwayat)

                        @php

                            $jenis = $riwayat->jenis_perubahan ?? '';

                            $jenisLabel = ucfirst(
                                str_replace('_', ' ', $jenis)
                            );

                            $warnaJenis = $jenisPerubahanClass[$jenis]
                                ?? 'border-gray-200 bg-gray-100 text-gray-600';

                        @endphp

                        <tr
                            data-filter-row

                            data-search="{{ ($riwayat->jabatan?->nama_jabatan ?? '') . ' ' . $jenisLabel . ' ' . $formatTanggal($riwayat->tanggal_mulai) . ' ' . ($riwayat->tanggal_selesai ? $formatTanggal($riwayat->tanggal_selesai) : 'Masih aktif') }}"

                            class="transition-colors
                                   duration-150
                                   hover:bg-[#fafbf9]
                                   [&[hidden]]:!hidden">

                            {{-- NOMOR --}}

                            <td
                                data-row-number

                                class="{{ $tableBodyClass }}
                                       text-center tabular-nums">

                                {{ $loop->iteration }}

                            </td>

                            {{-- JABATAN --}}

                            <td class="{{ $tableBodyClass }}
                                       [overflow-wrap:anywhere]">

                                <span class="block font-semibold
                                             text-[#304c3f]">

                                    {{ $riwayat->jabatan?->nama_jabatan ?? '-' }}

                                </span>

                                @if ($riwayat->jabatan)

                                    @if (
                                        mb_strtolower(
                                            trim($riwayat->jabatan->nama_jabatan)
                                        ) === 'crew'
                                    )

                                        <span class="mt-1 block
                                                     text-xs text-gray-500">

                                            Jabatan Awal

                                        </span>

                                    @elseif ($riwayat->jabatan->level_jabatan !== null)

                                        <span class="mt-1 block
                                                     text-xs text-gray-500">

                                            Level {{ $riwayat->jabatan->level_jabatan }}

                                        </span>

                                    @endif

                                @endif

                            </td>

                            {{-- JENIS PERUBAHAN --}}

                            <td class="{{ $tableBodyClass }}
                                       text-center">

                                <span class="inline-flex
                                             items-center
                                             justify-center
                                             rounded-md border
                                             px-2.5 py-1.5
                                             text-xs font-semibold
                                             {{ $warnaJenis }}">

                                    {{ $jenisLabel ?: '-' }}

                                </span>

                            </td>

                            {{-- TANGGAL MULAI --}}

                            <td class="{{ $tableBodyClass }}
                                       text-center tabular-nums">

                                {{ $formatTanggal($riwayat->tanggal_mulai) }}

                            </td>

                            {{-- TANGGAL SELESAI --}}

                            <td class="{{ $tableBodyClass }}
                                       text-center tabular-nums">

                                @if ($riwayat->tanggal_selesai)

                                    {{ $formatTanggal($riwayat->tanggal_selesai) }}

                                @else

                                    <span class="inline-flex
                                                 items-center gap-1.5
                                                 whitespace-nowrap
                                                 rounded-md border
                                                 border-[#d3e3d6]
                                                 bg-[#edf3ee]
                                                 px-2.5 py-1.5
                                                 text-xs font-semibold
                                                 text-[#4c7b58]">

                                        <span
                                            aria-hidden="true"
                                            class="h-1.5 w-1.5
                                                   rounded-full
                                                   bg-[#4c7b58]">
                                        </span>

                                        Masih aktif

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="px-5 py-10 text-center">

                                <svg
                                    aria-hidden="true"
                                    class="mx-auto mb-3
                                           h-10 w-10
                                           text-[#9caf9f]"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>

                                </svg>

                                <p class="text-sm
                                          font-semibold text-gray-700">

                                    Belum ada riwayat jabatan

                                </p>

                                <p class="mt-1.5 text-xs
                                          text-gray-500">

                                    Riwayat perubahan jabatan
                                    belum tersedia.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                    {{-- HASIL PENCARIAN KOSONG --}}

                    <tr
                        data-filter-empty

                        hidden

                        class="[&[hidden]]:!hidden">

                        <td colspan="5"
                            class="px-5 py-10 text-center">

                            <svg
                                aria-hidden="true"
                                class="mx-auto mb-3 h-10 w-10
                                       text-[#9caf9f]"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <circle cx="10" cy="10" r="6"/>
                                <path d="m15 15 5 5"/>

                            </svg>

                            <p class="text-sm
                                      font-semibold text-gray-700">

                                Riwayat tidak ditemukan

                            </p>

                            <p class="mt-1.5 text-xs
                                      text-gray-500">

                                Tidak ada riwayat jabatan
                                yang sesuai dengan pencarian.

                            </p>

                            <button
                                type="button"

                                data-filter-reset

                                class="mt-4 text-sm
                                       font-semibold text-[#4c7b58]
                                       hover:text-[#2c4a3e]
                                       hover:underline">

                                Reset Pencarian

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</div>

{{-- =========================================
     JAVASCRIPT LIVE FILTER

     Digunakan untuk tabel Skill dan Riwayat Jabatan.
========================================= --}}

<script>
    (() => {

        const page = document.getElementById(
            'detailKaryawanPage'
        );

        if (!page) return;

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI PENCARIAN
        |--------------------------------------------------------------------------
        */

        const normalizeText = (value) => {

            return String(value ?? '')
                .toLowerCase()
                .trim()
                .replace(/\s+/g, ' ');

        };

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI SETIAP BAGIAN FILTER
        |--------------------------------------------------------------------------
        */

        const sections = page.querySelectorAll(
            '[data-live-filter-section]'
        );

        sections.forEach((section) => {

            const searchInput = section.querySelector(
                '[data-filter-input]'
            );

            const resetButtons = section.querySelectorAll(
                '[data-filter-reset]'
            );

            const countElement = section.querySelector(
                '[data-filter-count]'
            );

            const emptyState = section.querySelector(
                '[data-filter-empty]'
            );

            const rows = Array.from(
                section.querySelectorAll(
                    '[data-filter-row]'
                )
            );

            if (
                !searchInput ||
                !countElement ||
                !emptyState
            ) {
                return;
            }

            const totalData = rows.length;

            const itemLabel =
                countElement.dataset.itemLabel || 'Data';

            /*
            |--------------------------------------------------------------------------
            | FILTER OTOMATIS
            |--------------------------------------------------------------------------
            */

            const applyFilter = () => {

                const keyword = normalizeText(
                    searchInput.value
                );

                let visibleCount = 0;

                rows.forEach((row) => {

                    const searchText = normalizeText(
                        row.dataset.search
                    );

                    const isMatch =
                        keyword === '' ||
                        searchText.includes(keyword);

                    row.hidden = !isMatch;

                    if (isMatch) {

                        visibleCount++;

                        const rowNumber = row.querySelector(
                            '[data-row-number]'
                        );

                        if (rowNumber) {

                            rowNumber.textContent =
                                visibleCount;

                        }

                    }

                });

                /*
                |--------------------------------------------------------------------------
                | UPDATE JUMLAH HASIL
                |--------------------------------------------------------------------------
                */

                countElement.textContent = keyword

                    ? `${visibleCount} dari ${totalData} ${itemLabel}`

                    : `${totalData} ${itemLabel}`;

                /*
                |--------------------------------------------------------------------------
                | TAMPILKAN PESAN DATA TIDAK DITEMUKAN
                |--------------------------------------------------------------------------
                */

                emptyState.hidden = !(
                    totalData > 0 &&
                    visibleCount === 0
                );

            };

            /*
            |--------------------------------------------------------------------------
            | RESET PENCARIAN
            |--------------------------------------------------------------------------
            */

            const resetFilter = () => {

                searchInput.value = '';

                applyFilter();

                searchInput.focus();

            };

            /*
            |--------------------------------------------------------------------------
            | EVENT LISTENER
            |--------------------------------------------------------------------------
            */

            searchInput.addEventListener(
                'input',
                applyFilter
            );

            resetButtons.forEach((button) => {

                button.addEventListener(
                    'click',
                    resetFilter
                );

            });

            /*
            |--------------------------------------------------------------------------
            | INISIALISASI
            |--------------------------------------------------------------------------
            */

            applyFilter();

        });

    })();
</script>

@endsection