@extends('layouts.hrd')

@section('title', 'Edit Karyawan')
@section('page_title', 'Edit Karyawan')
@section('page_description', 'Memperbarui informasi identitas dan data pekerjaan karyawan.')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

    $jabatanSaatIni = $jabatans->first(
        fn ($jabatan) => (string) $jabatan->id === (string) $karyawan->jabatan_id
    ) ?? $karyawan->jabatan;

    $namaJabatan = $jabatanSaatIni?->nama_jabatan ?? '-';

    $isCrew = mb_strtolower(trim($namaJabatan)) === 'crew';

    $tampilanJabatan = $namaJabatan;

    if (
        !$isCrew &&
        $jabatanSaatIni &&
        $jabatanSaatIni->level_jabatan !== null
    ) {
        $tampilanJabatan .= ' — Level ' . $jabatanSaatIni->level_jabatan;
    }

    $tanggalMasuk = $karyawan->tanggal_masuk
        ? \Carbon\Carbon::parse($karyawan->tanggal_masuk)->format('Y-m-d')
        : '';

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

    $labelClass = '
        mb-2 block text-sm
        font-semibold text-gray-700
    ';

    $inputClass = '
        box-border block h-11 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $selectClass = $inputClass . ' cursor-pointer';

    $lockedInputClass = '
        box-border block h-11 w-full min-w-0
        cursor-not-allowed rounded-lg
        border border-[#e0e5df]
        bg-[#f4f6f3] px-3.5 pr-11
        text-sm font-medium text-[#304c3f]
        outline-none
    ';

    $errorInputClass = '
        !border-red-400
        focus:!border-red-500
        focus:!ring-red-100
    ';

    $errorTextClass = '
        mt-1.5 text-xs font-medium
        leading-relaxed text-red-600
    ';

    $helpTextClass = '
        mt-1.5 block text-xs
        leading-relaxed text-gray-500
    ';

    $lockIconClass = '
        pointer-events-none absolute right-3.5
        top-1/2 h-4 w-4 -translate-y-1/2
        text-[#9caf9f]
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

    $redButtonClass = '
        border-red-300 bg-white
        text-red-600
        hover:border-red-600
        hover:bg-red-50
        focus-visible:outline-red-600
    ';

    $gridClass = '
        grid min-w-0 grid-cols-1
        gap-x-6 gap-y-5
        md:grid-cols-2
    ';

@endphp

<div id="editKaryawanPage"
     class="box-border w-full min-w-0
            max-w-full space-y-5">

    {{-- =========================================
         PESAN ERROR VALIDASI
    ========================================= --}}

    @if ($errors->any())

        <div role="alert"
             class="rounded-lg border border-red-200
                    border-l-4 border-l-red-600
                    bg-red-50 px-4 py-3.5">

            <div class="flex items-start gap-3">

                <svg
                    aria-hidden="true"
                    class="mt-0.5 h-5 w-5 shrink-0
                           text-red-600"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4"/>
                    <path d="M12 16h.01"/>

                </svg>

                <div class="min-w-0">

                    <p class="text-sm font-semibold
                              text-red-700">

                        Terjadi kesalahan

                    </p>

                    <ul class="mt-2 list-disc
                               space-y-1 pl-5
                               text-sm leading-relaxed
                               text-red-700">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif

    {{-- =========================================
         FORM EDIT KARYAWAN
    ========================================= --}}

    <form
        id="formEditKaryawan"

        method="POST"

        action="{{ route('hrd.karyawan.update', $karyawan) }}"

        class="space-y-5">

        @csrf
        @method('PUT')

        {{-- =========================================
             DATA KARYAWAN
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            {{-- JUDUL BAGIAN --}}

            <div class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold
                           text-[#304c3f]">

                    Data Karyawan

                </h2>

                {{-- TOMBOL KEMBALI --}}

                <a
                    href="{{ route('hrd.karyawan.show', $karyawan) }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}">

                    Kembali

                </a>

            </div>

            {{-- DESKRIPSI BAGIAN --}}

            <p class="mb-5 mt-4 text-sm
                      leading-relaxed text-gray-500">

                Perbarui informasi identitas karyawan
                sesuai dengan data terbaru.

            </p>

            <div class="{{ $gridClass }}">

                {{-- =========================================
                     NIK
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="nik"
                        class="{{ $labelClass }}">

                        NIK

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="text"

                        id="nik"

                        name="nik"

                        value="{{ old('nik', $karyawan->nik) }}"

                        placeholder="Masukkan NIK karyawan"

                        autocomplete="off"

                        required

                        @error('nik')
                            aria-invalid="true"
                            aria-describedby="errorNik"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('nik')
                                    ? $errorInputClass
                                    : '' }}">

                    @error('nik')

                        <p id="errorNik"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     NAMA KARYAWAN
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="nama"
                        class="{{ $labelClass }}">

                        Nama Karyawan

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="text"

                        id="nama"

                        name="nama"

                        value="{{ old('nama', $karyawan->nama) }}"

                        placeholder="Masukkan nama lengkap karyawan"

                        required

                        @error('nama')
                            aria-invalid="true"
                            aria-describedby="errorNama"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('nama')
                                    ? $errorInputClass
                                    : '' }}">

                    @error('nama')

                        <p id="errorNama"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     PT / PERUSAHAAN
                ========================================= --}}

                <div class="min-w-0 md:col-span-2">

                    <label
                        for="pt"
                        class="{{ $labelClass }}">

                        PT/Perusahaan

                        <span class="ml-1 text-xs
                                     font-normal text-gray-400">

                            (Opsional)

                        </span>

                    </label>

                    <input
                        type="text"

                        id="pt"

                        name="pt"

                        value="{{ old('pt', $karyawan->pt) }}"

                        maxlength="255"

                        placeholder="Contoh: OSMI atau GCNS"

                        @error('pt')
                            aria-invalid="true"
                            aria-describedby="errorPt"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('pt')
                                    ? $errorInputClass
                                    : '' }}">

                    @error('pt')

                        <p id="errorPt"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

            </div>

        </section>

        {{-- =========================================
             AKUN LOGIN
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            {{-- JUDUL BAGIAN --}}

            <div class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold
                           text-[#304c3f]">

                    Akun Login

                </h2>

            </div>

            {{-- DESKRIPSI BAGIAN --}}

            <p class="mb-5 mt-4 text-sm
                      leading-relaxed text-gray-500">

                Informasi akun yang digunakan karyawan
                untuk mengakses sistem.

            </p>

            <div class="{{ $gridClass }}">

                {{-- =========================================
                     USERNAME
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="username"
                        class="{{ $labelClass }}">

                        Username

                    </label>

                    <div class="relative">

                        <input
                            type="text"

                            id="username"

                            value="{{ $karyawan->user?->username ?? '-' }}"

                            readonly

                            aria-describedby="helpUsername"

                            class="{{ $lockedInputClass }}">

                        {{-- IKON TERKUNCI --}}

                        <svg
                            aria-hidden="true"

                            class="{{ $lockIconClass }}"

                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect
                                x="5"
                                y="11"
                                width="14"
                                height="10"
                                rx="2"/>

                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>

                        </svg>

                    </div>

                    <small
                        id="helpUsername"
                        class="{{ $helpTextClass }}">

                        Username tidak dapat diubah
                        melalui halaman ini.

                    </small>

                </div>

                {{-- =========================================
                     EMAIL
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="email"
                        class="{{ $labelClass }}">

                        Email

                    </label>

                    <div class="relative">

                        <input
                            type="email"

                            id="email"

                            value="{{ $karyawan->user?->email ?? '-' }}"

                            readonly

                            aria-describedby="helpEmail"

                            class="{{ $lockedInputClass }}">

                        {{-- IKON TERKUNCI --}}

                        <svg
                            aria-hidden="true"

                            class="{{ $lockIconClass }}"

                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect
                                x="5"
                                y="11"
                                width="14"
                                height="10"
                                rx="2"/>

                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>

                        </svg>

                    </div>

                    <small
                        id="helpEmail"
                        class="{{ $helpTextClass }}">

                        Email login tidak dapat diubah
                        melalui halaman ini.

                    </small>

                </div>

            </div>

        </section>

        {{-- =========================================
             DATA PEKERJAAN
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            {{-- JUDUL BAGIAN --}}

            <div class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold
                           text-[#304c3f]">

                    Data Pekerjaan

                </h2>

            </div>

            {{-- DESKRIPSI BAGIAN --}}

            <p class="mb-5 mt-4 text-sm
                      leading-relaxed text-gray-500">

                Perbarui informasi departemen, status,
                dan tanggal masuk karyawan.

            </p>

            <div class="{{ $gridClass }}">

                {{-- =========================================
                     DEPARTEMEN
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="departemen_id"
                        class="{{ $labelClass }}">

                        Departemen

                        <span class="text-red-600">*</span>

                    </label>

                    <select
                        id="departemen_id"

                        name="departemen_id"

                        required

                        @error('departemen_id')
                            aria-invalid="true"
                            aria-describedby="errorDepartemen"
                        @enderror

                        class="{{ $selectClass }}
                               {{ $errors->has('departemen_id')
                                    ? $errorInputClass
                                    : '' }}">

                        <option value="">

                            Pilih Departemen

                        </option>

                        @foreach ($departemens as $departemen)

                            <option
                                value="{{ $departemen->id }}"

                                @selected(
                                    old(
                                        'departemen_id',
                                        $karyawan->departemen_id
                                    ) == $departemen->id
                                )>

                                {{ $departemen->nama_departemen }}

                            </option>

                        @endforeach

                    </select>

                    @error('departemen_id')

                        <p id="errorDepartemen"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     STATUS KARYAWAN
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="status"
                        class="{{ $labelClass }}">

                        Status Karyawan

                        <span class="text-red-600">*</span>

                    </label>

                    <select
                        id="status"

                        name="status"

                        required

                        @error('status')
                            aria-invalid="true"
                            aria-describedby="errorStatus"
                        @enderror

                        class="{{ $selectClass }}
                               {{ $errors->has('status')
                                    ? $errorInputClass
                                    : '' }}">

                        <option
                            value="aktif"

                            @selected(
                                old('status', $karyawan->status) === 'aktif'
                            )>

                            Aktif

                        </option>

                        <option
                            value="nonaktif"

                            @selected(
                                old('status', $karyawan->status) === 'nonaktif'
                            )>

                            Nonaktif

                        </option>

                    </select>

                    @error('status')

                        <p id="errorStatus"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     TANGGAL MASUK
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="tanggal_masuk"
                        class="{{ $labelClass }}">

                        Tanggal Masuk

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="date"

                        id="tanggal_masuk"

                        name="tanggal_masuk"

                        value="{{ old('tanggal_masuk', $tanggalMasuk) }}"

                        required

                        @error('tanggal_masuk')
                            aria-invalid="true"
                            aria-describedby="errorTanggalMasuk"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('tanggal_masuk')
                                    ? $errorInputClass
                                    : '' }}">

                    @error('tanggal_masuk')

                        <p id="errorTanggalMasuk"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     JABATAN SAAT INI
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="jabatan_saat_ini"
                        class="{{ $labelClass }}">

                        Jabatan Saat Ini

                    </label>

                    <div class="relative">

                        <input
                            type="text"

                            id="jabatan_saat_ini"

                            value="{{ $tampilanJabatan }}"

                            readonly

                            aria-describedby="helpJabatan"

                            class="{{ $lockedInputClass }}">

                        {{-- IKON TERKUNCI --}}

                        <svg
                            aria-hidden="true"

                            class="{{ $lockIconClass }}"

                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <rect
                                x="5"
                                y="11"
                                width="14"
                                height="10"
                                rx="2"/>

                            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>

                        </svg>

                    </div>

                    <small
                        id="helpJabatan"

                        class="{{ $helpTextClass }}">

                        Jabatan tidak dapat diubah melalui Edit Karyawan.
                        Gunakan modul Kenaikan Jabatan, Pemindahan Jabatan,
                        atau Peningkatan Skill sesuai jenis perubahan.

                    </small>

                </div>

            </div>

            {{-- =========================================
                 INFORMASI FORM
            ========================================= --}}

            <div class="mt-5 flex items-start
                        gap-2.5 rounded-lg
                        border border-[#e0e5df]
                        bg-[#f4f6f3]
                        px-4 py-3">

                <svg
                    aria-hidden="true"

                    class="mt-0.5 h-4 w-4
                           shrink-0 text-[#4c7b58]"

                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5"/>
                    <path d="M12 8h.01"/>

                </svg>

                <p class="text-xs leading-relaxed
                          text-gray-600">

                    Pastikan informasi karyawan sudah benar
                    sebelum menyimpan perubahan.

                    Kolom bertanda
                    <span class="font-semibold text-red-600">*</span>
                    wajib diisi.

                    Kolom dengan ikon gembok tidak dapat
                    diubah melalui halaman ini.

                </p>

            </div>

            {{-- =========================================
                 TOMBOL AKSI
            ========================================= --}}

            <div class="mt-6 flex flex-wrap
                        items-center justify-end
                        gap-2.5 border-t
                        border-[#e8ece8] pt-5">

                {{-- TOMBOL BATAL --}}

                <a
                    href="{{ route('hrd.karyawan.show', $karyawan) }}"

                    class="{{ $buttonClass }}
                           {{ $redButtonClass }}
                           min-w-[90px]">

                    Batal

                </a>

                {{-- TOMBOL SIMPAN PERUBAHAN --}}

                <button
                    type="submit"

                    class="{{ $buttonClass }}
                           {{ $greenButtonClass }}
                           min-w-[160px]">

                    Simpan Perubahan

                </button>

            </div>

        </section>

    </form>

</div>

{{-- =========================================
     JAVASCRIPT WARNA STATUS KARYAWAN
========================================= --}}

<script>
    (() => {

        const page = document.getElementById(
            'editKaryawanPage'
        );

        if (!page) return;

        const statusInput = page.querySelector(
            '#status'
        );

        if (!statusInput) return;

        /*
        |--------------------------------------------------------------------------
        | WARNA FILTER STATUS
        |--------------------------------------------------------------------------
        */

        const syncStatusClass = () => {

            statusInput.classList.remove(
                '!border-[#d3e3d6]',
                '!bg-[#edf3ee]',
                '!text-[#304c3f]',
                '!border-red-200',
                '!bg-red-50',
                '!text-red-700',
                'font-semibold'
            );

            /*
             * Pertahankan tampilan error validasi.
             */

            if (
                statusInput.getAttribute('aria-invalid')
                    === 'true'
            ) {
                return;
            }

            /*
             * Status aktif.
             */

            if (statusInput.value === 'aktif') {

                statusInput.classList.add(
                    '!border-[#d3e3d6]',
                    '!bg-[#edf3ee]',
                    '!text-[#304c3f]',
                    'font-semibold'
                );

            } else if (
                statusInput.value === 'nonaktif'
            ) {

                /*
                 * Status nonaktif.
                 */

                statusInput.classList.add(
                    '!border-red-200',
                    '!bg-red-50',
                    '!text-red-700',
                    'font-semibold'
                );

            }

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT PERUBAHAN STATUS
        |--------------------------------------------------------------------------
        */

        statusInput.addEventListener(
            'change',
            syncStatusClass
        );

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI
        |--------------------------------------------------------------------------
        */

        syncStatusClass();

    })();
</script>

@endsection