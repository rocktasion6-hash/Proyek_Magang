@extends('layouts.hrd')

@section('title', 'Tambah Karyawan')
@section('page_title', 'Tambah Karyawan')
@section('page_description', 'Menambahkan data karyawan baru, akun login dan rencana assessment.')

@section('content')

@php

    $sectionTitleClass = '
        relative flex min-h-[46px] items-center
        rounded-lg bg-[#edf1ed]
        py-3 pl-5 pr-4
        text-base font-bold text-[#2c4a3e]
    ';

    $sectionLineClass = '
        absolute bottom-2 left-0 top-2
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $labelClass = '
        mb-2 block text-sm font-semibold text-gray-700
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

    $readonlyClass = '
        box-border block h-11 w-full min-w-0
        rounded-lg border border-transparent
        bg-[#f2f4f3] px-3.5
        text-sm text-gray-700 outline-none
    ';

    $errorClass = '
        mt-1.5 block text-xs font-medium text-red-600
    ';

    $buttonClass = '
        inline-flex h-11 shrink-0 cursor-pointer
        items-center justify-center
        whitespace-nowrap rounded-lg border
        px-5 text-sm font-semibold
        transition-colors duration-200
    ';

@endphp

<div
    id="tkKaryawanPage"
    class="box-border m-0 w-full min-w-0 max-w-none space-y-5"
>

    {{-- =========================================
         PESAN ERROR
    ========================================= --}}

    @include('hrd.karyawan.exam-errors')

    {{-- =========================================
         FORM TAMBAH KARYAWAN
    ========================================= --}}

    <form
        method="POST"
        action="{{ route('hrd.karyawan.store') }}"
        class="box-border w-full min-w-0 max-w-none
               space-y-6 rounded-xl
               border border-[#e0e5df]
               bg-white p-5 sm:p-6"
    >

        @csrf

        {{-- =====================================
             INFORMASI KARYAWAN
        ===================================== --}}

        <section class="w-full min-w-0">

            {{-- HEADER --}}

            <h2 class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}"
                ></span>

                Informasi Karyawan

            </h2>

            {{-- FORM INFORMASI --}}

            <div
                class="mt-5 grid min-w-0 grid-cols-1
                       gap-x-5 gap-y-5 md:grid-cols-2"
            >

                {{-- ID CARD --}}

                <div class="min-w-0">

                    <label
                        for="nik"
                        class="{{ $labelClass }}"
                    >

                        ID Card

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik') }}"
                        maxlength="50"
                        placeholder="Masukkan ID Card"
                        autocomplete="off"
                        required
                        class="{{ $inputClass }}
                               @error('nik')
                                   !border-red-400
                               @enderror"
                    >

                    @error('nik')

                        <span class="{{ $errorClass }}">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

                {{-- NAMA KARYAWAN --}}

                <div class="min-w-0">

                    <label
                        for="nama"
                        class="{{ $labelClass }}"
                    >

                        Nama Karyawan

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        maxlength="255"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="off"
                        required
                        class="{{ $inputClass }}
                               @error('nama')
                                   !border-red-400
                               @enderror"
                    >

                    @error('nama')

                        <span class="{{ $errorClass }}">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

                {{-- PT --}}

                <div class="min-w-0">

                    <label
                        for="pt"
                        class="{{ $labelClass }}"
                    >

                        PT

                        <span class="ml-1 text-xs font-normal text-gray-400">
                            (Opsional)
                        </span>

                    </label>

                    <input
                        type="text"
                        id="pt"
                        name="pt"
                        value="{{ old('pt') }}"
                        placeholder="Masukkan nama perusahaan"
                        autocomplete="off"
                        class="{{ $inputClass }}
                               @error('pt')
                                   !border-red-400
                               @enderror"
                    >

                    @error('pt')

                        <span class="{{ $errorClass }}">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>

        </section>

        {{-- =====================================
             AKUN LOGIN OTOMATIS
        ===================================== --}}

        <section class="w-full min-w-0">

            {{-- HEADER --}}

            <h2 class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}"
                ></span>

                Akun Login Otomatis

            </h2>

            <div
                class="mt-5 grid min-w-0 grid-cols-1
                       gap-x-5 gap-y-5 md:grid-cols-2"
            >

                {{-- USERNAME --}}

                <div class="min-w-0">

                    <label
                        for="usernamePreview"
                        class="{{ $labelClass }}"
                    >
                        Username
                    </label>

                    <input
                        type="text"
                        id="usernamePreview"
                        value="{{ old('nik') }}"
                        placeholder="Otomatis mengikuti ID Card"
                        readonly
                        class="{{ $readonlyClass }}"
                    >

                </div>

                {{-- PASSWORD --}}

                <div class="min-w-0">

                    <label
                        for="passwordPreview"
                        class="{{ $labelClass }}"
                    >
                        Password Awal
                    </label>

                    <input
                        type="text"
                        id="passwordPreview"
                        value="000000"
                        readonly
                        class="{{ $readonlyClass }}"
                    >

                </div>

            </div>

            <p class="mt-4 text-sm leading-relaxed text-gray-500">

                Akun aktif otomatis. Username mengikuti ID Card.
                Password awal harus diganti pada login pertama.

            </p>

        </section>

        {{-- =====================================
             DEPARTEMEN DAN RENCANA ASSESSMENT
        ===================================== --}}

        <section class="w-full min-w-0">

            {{-- HEADER --}}

            <h2 class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}"
                ></span>

                Departemen dan Rencana Assessment

            </h2>

            <div
                id="registrationFields"
                class="mt-5 grid min-w-0 grid-cols-1
                       gap-x-5 gap-y-5 md:grid-cols-2"
            >

                {{-- DEPARTEMEN --}}

                <div class="min-w-0">

                    <label
                        for="departemen_id"
                        class="{{ $labelClass }}"
                    >

                        Departemen

                        <span class="text-red-600">*</span>

                    </label>

                    <select
                        id="departemen_id"
                        name="departemen_id"
                        data-dep
                        required
                        class="{{ $inputClass }} cursor-pointer
                               @error('departemen_id')
                                   !border-red-400
                               @enderror"
                    >

                        <option value="">
                            Pilih Departemen
                        </option>

                    </select>

                    @error('departemen_id')

                        <span class="{{ $errorClass }}">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

                {{-- JABATAN SAAT INI --}}

                <div class="min-w-0">

                    <label
                        for="jabatan_id"
                        class="{{ $labelClass }}"
                    >

                        Jabatan Saat Ini

                        <span class="text-red-600">*</span>

                    </label>

                    <select
                        id="jabatan_id"
                        name="jabatan_id"
                        data-origin
                        required
                        class="{{ $inputClass }} cursor-pointer
                               @error('jabatan_id')
                                   !border-red-400
                               @enderror"
                    >

                        <option value="">
                            Pilih Jabatan
                        </option>

                    </select>

                    @error('jabatan_id')

                        <span class="{{ $errorClass }}">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

                {{-- JENIS ASSESSMENT --}}

                <div class="min-w-0">

                    <label
                        for="jenis_assessment"
                        class="{{ $labelClass }}"
                    >

                        Jenis Assessment

                        <span class="text-red-600">*</span>

                    </label>

                    <select
                        id="jenis_assessment"
                        name="jenis_assessment"
                        data-kind
                        required
                        class="{{ $inputClass }} cursor-pointer
                               @error('jenis_assessment')
                                   !border-red-400
                               @enderror"
                    >

                        <option
                            value="tanpa_assessment"
                            @selected(
                                old('jenis_assessment', 'tanpa_assessment')
                                    === 'tanpa_assessment'
                            )
                        >

                            Tanpa Assessment

                        </option>

                        <option
                            value="pemindahan_jabatan"
                            @selected(
                                old('jenis_assessment')
                                    === 'pemindahan_jabatan'
                            )
                        >

                            Pemindahan Jabatan

                        </option>

                        <option
                            value="peningkatan_skill"
                            @selected(
                                old('jenis_assessment')
                                    === 'peningkatan_skill'
                            )
                        >

                            Peningkatan Skill

                        </option>

                        <option
                            value="kenaikan_jabatan"
                            @selected(
                                old('jenis_assessment')
                                    === 'kenaikan_jabatan'
                            )
                        >

                            Kenaikan Jabatan

                        </option>

                    </select>

                    @error('jenis_assessment')

                        <span class="{{ $errorClass }}">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

                {{-- JABATAN TUJUAN --}}

                <div class="min-w-0">

                    <label
                        for="jabatan_tujuan_id"
                        class="{{ $labelClass }}"
                    >

                        Jabatan Tujuan

                    </label>

                    <select
                        id="jabatan_tujuan_id"
                        name="jabatan_tujuan_id"
                        data-target
                        class="{{ $inputClass }} cursor-pointer
                               disabled:cursor-not-allowed
                               disabled:bg-[#f2f4f3]
                               disabled:text-gray-400
                               @error('jabatan_tujuan_id')
                                   !border-red-400
                               @enderror"
                    >

                        <option value="">
                            Pilih Jabatan Tujuan
                        </option>

                    </select>

                    @error('jabatan_tujuan_id')

                        <span class="{{ $errorClass }}">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>

            {{-- =====================================
                 INFORMASI RENCANA ASSESSMENT
            ===================================== --}}

            <div
                class="mt-5 flex items-start gap-3 rounded-lg
                       border border-[#dce3dc]
                       bg-[#f4f6f3] px-4 py-3.5"
            >

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                    class="mt-0.5 h-5 w-5 shrink-0
                           text-[#4c7b58]"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                >

                    <circle cx="12" cy="12" r="9"/>

                    <path d="M12 11v5"/>

                    <path d="M12 8h.01"/>

                </svg>

                <p class="text-sm leading-relaxed text-[#304c3f]">

                    Rencana ujian akan menunggu assessment sesuai
                    departemen, jabatan tujuan, dan jenis ujian.
                    Kelola pemetaan jabatan melalui Manajemen Departemen.

                </p>

            </div>

        </section>

        {{-- =====================================
             TOMBOL AKSI
        ===================================== --}}

        <div
            class="flex flex-wrap items-center justify-end
                   gap-3 border-t border-[#e0e5df] pt-5"
        >

            {{-- BATAL --}}

            <a
                href="{{ route('hrd.karyawan.index') }}"
                class="{{ $buttonClass }}
                       min-w-[100px]
                       border-red-300 bg-white text-red-600
                       hover:border-red-600 hover:bg-red-50"
            >

                Batal

            </a>

            {{-- SIMPAN --}}

            <button
                type="submit"
                class="{{ $buttonClass }}
                       min-w-[160px]
                       border-[#4c7b58] bg-[#4c7b58]
                       text-white
                       hover:border-[#2c4a3e]
                       hover:bg-[#2c4a3e]"
            >

                Simpan Karyawan

            </button>

        </div>

    </form>

</div>

{{-- =========================================
     JAVASCRIPT RENCANA ASSESSMENT
========================================= --}}

@include('hrd.karyawan.exam-script')

<script>

    (() => {

        const nikInput = document.getElementById('nik');

        const usernamePreview =
            document.getElementById('usernamePreview');

        const registrationFields =
            document.getElementById('registrationFields');

        /*
        |--------------------------------------------------------------------------
        | USERNAME OTOMATIS MENGIKUTI ID CARD
        |--------------------------------------------------------------------------
        */

        const updateUsername = () => {

            if (!nikInput || !usernamePreview) return;

            usernamePreview.value =
                nikInput.value.trim();

        };

        if (nikInput && usernamePreview) {

            nikInput.addEventListener(
                'input',
                updateUsername
            );

            updateUsername();

        }

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI FORM ASSESSMENT
        |--------------------------------------------------------------------------
        */

        if (
            registrationFields &&
            typeof setupExamFields === 'function'
        ) {

            setupExamFields(

                registrationFields,

                {{ \Illuminate\Support\Js::from(old()) }}

            );

        }

    })();

</script>

@endsection