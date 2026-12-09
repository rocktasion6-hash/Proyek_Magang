@extends('layouts.hrd')

@section('title', 'Tambah Karyawan')
@section('page_title', 'Tambah Karyawan')
@section('page_description', 'Menambahkan data karyawan baru beserta akun login dan informasi pekerjaan.')

@section('content')

@php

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

<div id="tambahKaryawanPage"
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
         FORM TAMBAH KARYAWAN
    ========================================= --}}

    <form
        id="formTambahKaryawan"

        method="POST"

        action="{{ route('hrd.karyawan.store') }}"

        class="space-y-5">

        @csrf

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
                    href="{{ route('hrd.karyawan.index') }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}">

                    Kembali

                </a>

            </div>

            {{-- DESKRIPSI BAGIAN --}}

            <p class="mb-5 mt-4 text-sm
                      leading-relaxed text-gray-500">

                Lengkapi informasi identitas
                karyawan yang akan didaftarkan.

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

                        value="{{ old('nik') }}"

                        placeholder="Contoh: KRY003"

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

                        value="{{ old('nama') }}"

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

                        value="{{ old('pt') }}"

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

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"

                        value="{{ old('username') }}"

                        autocomplete="username"

                        placeholder="Contoh: karyawan003"

                        required

                        @error('username')
                            aria-invalid="true"
                            aria-describedby="errorUsername"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('username')
                                    ? $errorInputClass
                                    : '' }}">

                    <small class="{{ $helpTextClass }}">

                        Username digunakan saat login.

                    </small>

                    @error('username')

                        <p id="errorUsername"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     EMAIL
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="email"
                        class="{{ $labelClass }}">

                        Email

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"

                        value="{{ old('email') }}"

                        autocomplete="email"

                        placeholder="Contoh: karyawan@gmail.com"

                        required

                        @error('email')
                            aria-invalid="true"
                            aria-describedby="errorEmail"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('email')
                                    ? $errorInputClass
                                    : '' }}">

                    @error('email')

                        <p id="errorEmail"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     PASSWORD
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="password"
                        class="{{ $labelClass }}">

                        Password

                        <span class="text-red-600">*</span>

                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            id="password"
                            name="password"

                            minlength="8"

                            autocomplete="new-password"

                            placeholder="Minimal 8 karakter"

                            required

                            @error('password')
                                aria-invalid="true"
                                aria-describedby="errorPassword"
                            @enderror

                            class="{{ $inputClass }}
                                   !pr-12
                                   {{ $errors->has('password')
                                        ? $errorInputClass
                                        : '' }}">

                        {{-- TOMBOL LIHAT PASSWORD --}}

                        <button
                            type="button"

                            data-toggle-password="password"

                            aria-label="Tampilkan password"

                            aria-controls="password"

                            aria-pressed="false"

                            class="absolute right-1.5
                                   top-1/2 flex h-8 w-9
                                   -translate-y-1/2
                                   cursor-pointer
                                   items-center justify-center
                                   rounded-md text-gray-400
                                   transition-colors
                                   hover:bg-[#f4f6f3]
                                   hover:text-[#4c7b58]
                                   focus-visible:outline
                                   focus-visible:outline-[#4c7b58]">

                            {{-- IKON MATA TERBUKA --}}

                            <svg
                                data-eye-open
                                aria-hidden="true"
                                class="h-5 w-5
                                       [&[hidden]]:!hidden"

                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>

                                <circle cx="12" cy="12" r="3"/>

                            </svg>

                            {{-- IKON MATA TERTUTUP --}}

                            <svg
                                data-eye-closed
                                aria-hidden="true"
                                hidden

                                class="h-5 w-5
                                       [&[hidden]]:!hidden"

                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="m3 3 18 18"/>

                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>

                                <path d="M6.5 6.5C3.5 8.4 2 12 2 12s3.6 7 10 7c1.7 0 3.2-.5 4.5-1.3"/>

                                <path d="M10 5.2c.6-.1 1.3-.2 2-.2 6.4 0 10 7 10 7s-.9 1.8-2.7 3.5"/>

                            </svg>

                        </button>

                    </div>

                    <small class="{{ $helpTextClass }}">

                        Password minimal terdiri dari 8 karakter.

                    </small>

                    @error('password')

                        <p id="errorPassword"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     KONFIRMASI PASSWORD
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="password_confirmation"
                        class="{{ $labelClass }}">

                        Konfirmasi Password

                        <span class="text-red-600">*</span>

                    </label>

                    <div class="relative">

                        <input
                            type="password"

                            id="password_confirmation"

                            name="password_confirmation"

                            minlength="8"

                            autocomplete="new-password"

                            placeholder="Ulangi password"

                            required

                            @error('password_confirmation')
                                aria-invalid="true"
                                aria-describedby="errorPasswordConfirmation"
                            @enderror

                            class="{{ $inputClass }}
                                   !pr-12
                                   {{ $errors->has('password_confirmation')
                                        ? $errorInputClass
                                        : '' }}">

                        {{-- TOMBOL LIHAT PASSWORD --}}

                        <button
                            type="button"

                            data-toggle-password="password_confirmation"

                            aria-label="Tampilkan konfirmasi password"

                            aria-controls="password_confirmation"

                            aria-pressed="false"

                            class="absolute right-1.5
                                   top-1/2 flex h-8 w-9
                                   -translate-y-1/2
                                   cursor-pointer
                                   items-center justify-center
                                   rounded-md text-gray-400
                                   transition-colors
                                   hover:bg-[#f4f6f3]
                                   hover:text-[#4c7b58]
                                   focus-visible:outline
                                   focus-visible:outline-[#4c7b58]">

                            {{-- IKON MATA TERBUKA --}}

                            <svg
                                data-eye-open
                                aria-hidden="true"

                                class="h-5 w-5
                                       [&[hidden]]:!hidden"

                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>

                                <circle cx="12" cy="12" r="3"/>

                            </svg>

                            {{-- IKON MATA TERTUTUP --}}

                            <svg
                                data-eye-closed
                                aria-hidden="true"
                                hidden

                                class="h-5 w-5
                                       [&[hidden]]:!hidden"

                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="m3 3 18 18"/>

                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>

                                <path d="M6.5 6.5C3.5 8.4 2 12 2 12s3.6 7 10 7c1.7 0 3.2-.5 4.5-1.3"/>

                                <path d="M10 5.2c.6-.1 1.3-.2 2-.2 6.4 0 10 7 10 7s-.9 1.8-2.7 3.5"/>

                            </svg>

                        </button>

                    </div>

                    <small
                        id="passwordMatchMessage"

                        aria-live="polite"

                        class="{{ $helpTextClass }}">

                        Masukkan kembali password yang sama.

                    </small>

                    @error('password_confirmation')

                        <p id="errorPasswordConfirmation"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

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

                Tentukan departemen, status,
                dan informasi awal pekerjaan karyawan.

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

                                @selected(old('departemen_id') == $departemen->id)>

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

                            @selected(old('status', 'aktif') === 'aktif')>

                            Aktif

                        </option>

                        <option
                            value="nonaktif"

                            @selected(old('status') === 'nonaktif')>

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

                        value="{{ old('tanggal_masuk', now()->toDateString()) }}"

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
                     JABATAN AWAL
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="jabatan_awal"
                        class="{{ $labelClass }}">

                        Jabatan Awal

                    </label>

                    <div class="relative">

                        <input
                            type="text"
                            id="jabatan_awal"

                            value="Crew"

                            disabled

                            class="box-border block h-11
                                   w-full min-w-0
                                   cursor-not-allowed
                                   rounded-lg border
                                   border-[#e0e5df]
                                   bg-[#f4f6f3]
                                   px-3.5 pr-11
                                   text-sm font-semibold
                                   text-[#304c3f]">

                        {{-- IKON TERKUNCI --}}

                        <svg
                            aria-hidden="true"

                            class="pointer-events-none
                                   absolute right-3.5
                                   top-1/2 h-4 w-4
                                   -translate-y-1/2
                                   text-[#9caf9f]"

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

                    <small class="{{ $helpTextClass }}">

                        Jabatan awal karyawan baru selalu Crew.
                        Perubahan jabatan dilakukan melalui ujian
                        pemindahan jabatan.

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

                    Pastikan seluruh informasi karyawan
                    dan akun login sudah benar sebelum
                    menyimpan data.

                    Kolom bertanda
                    <span class="font-semibold text-red-600">*</span>
                    wajib diisi.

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
                    href="{{ route('hrd.karyawan.index') }}"

                    class="{{ $buttonClass }}
                           {{ $redButtonClass }}
                           min-w-[90px]">

                    Batal

                </a>

                {{-- TOMBOL SIMPAN --}}

                <button
                    type="submit"

                    class="{{ $buttonClass }}
                           {{ $greenButtonClass }}
                           min-w-[160px]">

                    Simpan Karyawan

                </button>

            </div>

        </section>

    </form>

</div>

{{-- =========================================
     JAVASCRIPT TAMBAH KARYAWAN
========================================= --}}

<script>
    (() => {

        /*
        |--------------------------------------------------------------------------
        | ELEMEN HALAMAN
        |--------------------------------------------------------------------------
        */

        const page = document.getElementById(
            'tambahKaryawanPage'
        );

        if (!page) return;

        const password = document.getElementById(
            'password'
        );

        const passwordConfirmation = document.getElementById(
            'password_confirmation'
        );

        const passwordMatchMessage = document.getElementById(
            'passwordMatchMessage'
        );

        const statusInput = document.getElementById(
            'status'
        );

        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN / SEMBUNYIKAN PASSWORD
        |--------------------------------------------------------------------------
        */

        page.querySelectorAll(
            '[data-toggle-password]'
        ).forEach((button) => {

            button.addEventListener('click', () => {

                const input = document.getElementById(
                    button.dataset.togglePassword
                );

                if (!input) return;

                const isVisible =
                    input.type === 'text';

                input.type = isVisible
                    ? 'password'
                    : 'text';

                const eyeOpen = button.querySelector(
                    '[data-eye-open]'
                );

                const eyeClosed = button.querySelector(
                    '[data-eye-closed]'
                );

                if (eyeOpen) {

                    eyeOpen.hidden = !isVisible;

                }

                if (eyeClosed) {

                    eyeClosed.hidden = isVisible;

                }

                const label =
                    input.id === 'password_confirmation'
                        ? 'konfirmasi password'
                        : 'password';

                button.setAttribute(
                    'aria-label',

                    isVisible
                        ? `Tampilkan ${label}`
                        : `Sembunyikan ${label}`
                );

                button.setAttribute(
                    'aria-pressed',
                    isVisible ? 'false' : 'true'
                );

            });

        });

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KESESUAIAN PASSWORD OTOMATIS
        |--------------------------------------------------------------------------
        */

        const syncPasswordMatch = () => {

            if (
                !password ||
                !passwordConfirmation ||
                !passwordMatchMessage
            ) {
                return;
            }

            const passwordValue = password.value;

            const confirmationValue =
                passwordConfirmation.value;

            passwordMatchMessage.classList.remove(
                'text-gray-500',
                'text-red-600',
                'text-[#4c7b58]',
                'font-medium'
            );

            /*
             * Jika konfirmasi password masih kosong.
             */

            if (confirmationValue === '') {

                passwordMatchMessage.textContent =
                    'Masukkan kembali password yang sama.';

                passwordMatchMessage.classList.add(
                    'text-gray-500'
                );

                passwordConfirmation.setCustomValidity('');

                return;

            }

            /*
             * Jika password dan konfirmasi sama.
             */

            if (passwordValue === confirmationValue) {

                passwordMatchMessage.textContent =
                    'Konfirmasi password sesuai.';

                passwordMatchMessage.classList.add(
                    'text-[#4c7b58]',
                    'font-medium'
                );

                passwordConfirmation.setCustomValidity('');

            } else {

                /*
                 * Jika password dan konfirmasi berbeda.
                 */

                passwordMatchMessage.textContent =
                    'Konfirmasi password belum sesuai.';

                passwordMatchMessage.classList.add(
                    'text-red-600',
                    'font-medium'
                );

                passwordConfirmation.setCustomValidity(
                    'Konfirmasi password harus sama dengan password.'
                );

            }

        };

        if (password && passwordConfirmation) {

            password.addEventListener(
                'input',
                syncPasswordMatch
            );

            passwordConfirmation.addEventListener(
                'input',
                syncPasswordMatch
            );

            syncPasswordMatch();

        }

        /*
        |--------------------------------------------------------------------------
        | WARNA STATUS KARYAWAN
        |--------------------------------------------------------------------------
        */

        const syncStatusClass = () => {

            if (!statusInput) return;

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

        if (statusInput) {

            statusInput.addEventListener(
                'change',
                syncStatusClass
            );

            syncStatusClass();

        }

    })();
</script>

@endsection