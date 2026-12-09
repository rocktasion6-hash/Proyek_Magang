@extends('layouts.hrd')

@section('title', 'Tambah Jabatan')
@section('page_title', 'Tambah Jabatan')
@section('page_description', 'Menambahkan jabatan baru beserta level dan standar nilai assessment.')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA TIPE JABATAN
    |--------------------------------------------------------------------------
    */

    $isStruktural = old('tipe_jabatan', 'operasional') === 'struktural';

    $urutanStruktural = [
        1 => 'Wakil Foreman',
        2 => 'Foreman',
        3 => 'Wakil Supervisor',
        4 => 'Supervisor',
        5 => 'Wakil General Manager',
        6 => 'Manager',
    ];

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

    $textareaClass = '
        box-border block min-h-[130px]
        w-full min-w-0 resize-y
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 py-3
        text-sm leading-7 text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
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

<div id="tjJabatanPage"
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

                    <ul class="mt-2 list-disc space-y-1
                               pl-5 text-sm leading-relaxed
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
         INFORMASI JABATAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- =========================================
             JUDUL BAGIAN DAN TOMBOL KEMBALI
        ========================================= --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold
                       text-[#304c3f]">

                Informasi Jabatan

            </h2>

            <a
                href="{{ route('hrd.jabatan.index') }}"

                class="{{ $buttonClass }}
                       {{ $outlineButtonClass }}">

                Kembali

            </a>

        </div>

        {{-- DESKRIPSI BAGIAN --}}

        <p class="mb-5 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Lengkapi informasi jabatan, tipe jabatan,
            level, dan standar nilai kelulusan assessment.

        </p>

        {{-- =========================================
             PANDUAN TIPE JABATAN
        ========================================= --}}

        <div class="mb-6 rounded-lg
                    border border-[#e0e5df]
                    bg-[#fafbf9] p-4">

            {{-- JUDUL PANDUAN --}}

            <div class="mb-3 flex items-center gap-2">

                <svg
                    aria-hidden="true"

                    class="h-5 w-5 shrink-0
                           text-[#4c7b58]"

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

                <h3 class="text-sm font-semibold
                           text-[#304c3f]">

                    Panduan Tipe Jabatan

                </h3>

            </div>

            <div class="grid min-w-0 grid-cols-1
                        gap-3 md:grid-cols-2">

                {{-- =========================================
                     JABATAN OPERASIONAL
                ========================================= --}}

                <div class="min-w-0 rounded-lg
                            border border-[#d3e3d6]
                            bg-white p-4">

                    <span class="inline-flex rounded-md
                                 border border-[#d3e3d6]
                                 bg-[#edf3ee]
                                 px-3 py-1.5 text-xs
                                 font-semibold text-[#4c7b58]">

                        Operasional

                    </span>

                    <p class="mb-3 mt-3 text-sm
                              leading-relaxed text-gray-600">

                        Jabatan berdasarkan tingkat kompetensi
                        dan level pekerjaan karyawan.

                    </p>

                    <dl class="divide-y divide-[#e8ece8]">

                        <div class="flex items-center
                                    justify-between gap-3 py-2.5">

                            <dt class="text-xs text-gray-500">

                                Level 0

                            </dt>

                            <dd class="text-sm font-medium
                                       text-gray-700">

                                Crew

                            </dd>

                        </div>

                        <div class="flex items-center
                                    justify-between gap-3 py-2.5">

                            <dt class="text-xs text-gray-500">

                                Level 1

                            </dt>

                            <dd class="text-right text-sm
                                       font-medium text-gray-700">

                                Operator Loader Level 1

                            </dd>

                        </div>

                        <div class="flex items-center
                                    justify-between gap-3 py-2.5">

                            <dt class="text-xs text-gray-500">

                                Level 2

                            </dt>

                            <dd class="text-right text-sm
                                       font-medium text-gray-700">

                                Operator Loader Level 2

                            </dd>

                        </div>

                        <div class="flex items-center
                                    justify-between gap-3 py-2.5">

                            <dt class="text-xs text-gray-500">

                                Level berikutnya

                            </dt>

                            <dd class="text-sm font-medium
                                       text-gray-700">

                                Dan seterusnya

                            </dd>

                        </div>

                    </dl>

                </div>

                {{-- =========================================
                     JABATAN STRUKTURAL
                ========================================= --}}

                <div class="min-w-0 rounded-lg
                            border border-[#ead79c]
                            bg-white p-4">

                    <span class="inline-flex rounded-md
                                 border border-[#ead79c]
                                 bg-[#fdf6df]
                                 px-3 py-1.5 text-xs
                                 font-semibold text-[#806719]">

                        Struktural

                    </span>

                    <p class="mb-3 mt-3 text-sm
                              leading-relaxed text-gray-600">

                        Jabatan berdasarkan urutan hierarki
                        dalam struktur organisasi perusahaan.

                    </p>

                    <dl class="divide-y divide-[#e8ece8]">

                        @foreach ($urutanStruktural as $urutan => $nama)

                            <div class="flex items-center
                                        justify-between
                                        gap-3 py-2">

                                <dt class="flex h-6 w-6
                                           shrink-0 items-center
                                           justify-center rounded-md
                                           bg-[#fdf6df]
                                           text-xs font-semibold
                                           text-[#806719]">

                                    {{ $urutan }}

                                </dt>

                                <dd class="text-right text-sm
                                           font-medium text-gray-700">

                                    {{ $nama }}

                                </dd>

                            </div>

                        @endforeach

                    </dl>

                </div>

            </div>

        </div>

        {{-- =========================================
             FORM TAMBAH JABATAN
        ========================================= --}}

        <form
            id="formTambahJabatan"

            method="POST"

            action="{{ route('hrd.jabatan.store') }}">

            @csrf

            <div class="{{ $gridClass }}">

                {{-- =========================================
                     NAMA JABATAN
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="nama_jabatan"
                        class="{{ $labelClass }}">

                        Nama Jabatan

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="text"

                        id="nama_jabatan"

                        name="nama_jabatan"

                        value="{{ old('nama_jabatan') }}"

                        placeholder="Contoh: Operator Loader Level 1"

                        autocomplete="off"

                        required

                        @error('nama_jabatan')
                            aria-invalid="true"
                            aria-describedby="errorNamaJabatan"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('nama_jabatan')
                                    ? $errorInputClass
                                    : '' }}">

                    @error('nama_jabatan')

                        <p
                            id="errorNamaJabatan"
                            class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     TIPE JABATAN
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="tipe_jabatan"
                        class="{{ $labelClass }}">

                        Tipe Jabatan

                        <span class="text-red-600">*</span>

                    </label>

                    <select
                        id="tipe_jabatan"

                        name="tipe_jabatan"

                        required

                        @error('tipe_jabatan')
                            aria-invalid="true"
                            aria-describedby="errorTipeJabatan"
                        @enderror

                        class="{{ $selectClass }}
                               {{ $errors->has('tipe_jabatan')
                                    ? $errorInputClass
                                    : '' }}">

                        <option
                            value="operasional"

                            @selected(
                                old('tipe_jabatan', 'operasional')
                                    === 'operasional'
                            )>

                            Operasional

                        </option>

                        <option
                            value="struktural"

                            @selected(
                                old('tipe_jabatan') === 'struktural'
                            )>

                            Struktural

                        </option>

                    </select>

                    <small
                        id="helpTipeJabatan"

                        class="{{ $helpTextClass }}">

                        {{ $isStruktural
                            ? 'Jabatan berdasarkan hierarki struktural.'
                            : 'Jabatan berdasarkan level kompetensi.' }}

                    </small>

                    @error('tipe_jabatan')

                        <p
                            id="errorTipeJabatan"
                            class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     LEVEL JABATAN OPERASIONAL
                ========================================= --}}

                <div
                    id="wrap_level"

                    @if ($isStruktural)
                        hidden
                    @endif

                    class="min-w-0 [&[hidden]]:!hidden">

                    <label
                        for="level_jabatan"
                        class="{{ $labelClass }}">

                        Level Jabatan

                    </label>

                    <input
                        type="number"

                        id="level_jabatan"

                        name="level_jabatan"

                        value="{{ old('level_jabatan', 1) }}"

                        min="0"

                        step="1"

                        placeholder="Contoh: 1"

                        @disabled($isStruktural)

                        @error('level_jabatan')
                            aria-invalid="true"
                            aria-describedby="errorLevelJabatan"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('level_jabatan')
                                    ? $errorInputClass
                                    : '' }}">

                    <small class="{{ $helpTextClass }}">

                        0 = Crew, 1 = Level 1,
                        2 = Level 2, dan seterusnya.

                    </small>

                    @error('level_jabatan')

                        <p
                            id="errorLevelJabatan"
                            class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     URUTAN STRUKTURAL
                ========================================= --}}

                <div
                    id="wrap_urutan"

                    @unless ($isStruktural)
                        hidden
                    @endunless

                    class="min-w-0 [&[hidden]]:!hidden">

                    <label
                        for="urutan_struktural"
                        class="{{ $labelClass }}">

                        Urutan Struktural

                    </label>

                    <select
                        id="urutan_struktural"

                        name="urutan_struktural"

                        @disabled(!$isStruktural)

                        @error('urutan_struktural')
                            aria-invalid="true"
                            aria-describedby="errorUrutanStruktural"
                        @enderror

                        class="{{ $selectClass }}
                               {{ $errors->has('urutan_struktural')
                                    ? $errorInputClass
                                    : '' }}">

                        <option value="">

                            Pilih Urutan Struktural

                        </option>

                        @foreach ($urutanStruktural as $urutan => $nama)

                            <option
                                value="{{ $urutan }}"

                                @selected(
                                    old('urutan_struktural') == $urutan
                                )>

                                {{ $urutan }} — {{ $nama }}

                            </option>

                        @endforeach

                    </select>

                    <small class="{{ $helpTextClass }}">

                        Urutan menentukan hierarki
                        kenaikan jabatan struktural.

                    </small>

                    @error('urutan_struktural')

                        <p
                            id="errorUrutanStruktural"
                            class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     STANDAR NILAI ASSESSMENT
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="standar_nilai"
                        class="{{ $labelClass }}">

                        Standar Nilai Assessment

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="number"

                        id="standar_nilai"

                        name="standar_nilai"

                        value="{{ old('standar_nilai', 80) }}"

                        min="0"

                        max="100"

                        step="0.01"

                        required

                        placeholder="Contoh: 80"

                        @error('standar_nilai')
                            aria-invalid="true"
                            aria-describedby="errorStandarNilai"
                        @enderror

                        class="{{ $inputClass }}
                               {{ $errors->has('standar_nilai')
                                    ? $errorInputClass
                                    : '' }}">

                    <small class="{{ $helpTextClass }}">

                        Nilai minimal kelulusan assessment
                        dengan rentang 0–100.

                    </small>

                    @error('standar_nilai')

                        <p
                            id="errorStandarNilai"
                            class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     DESKRIPSI JABATAN
                ========================================= --}}

                <div class="min-w-0 md:col-span-2">

                    <label
                        for="deskripsi"
                        class="{{ $labelClass }}">

                        Deskripsi

                        <span class="ml-1 text-xs
                                     font-normal text-gray-400">

                            (Opsional)

                        </span>

                    </label>

                    <textarea
                        id="deskripsi"

                        name="deskripsi"

                        rows="5"

                        placeholder="Masukkan deskripsi jabatan..."

                        @error('deskripsi')
                            aria-invalid="true"
                            aria-describedby="errorDeskripsi"
                        @enderror

                        class="{{ $textareaClass }}
                               {{ $errors->has('deskripsi')
                                    ? $errorInputClass
                                    : '' }}">{{ old('deskripsi') }}</textarea>

                    <small class="{{ $helpTextClass }}">

                        Tuliskan informasi mengenai tugas,
                        tanggung jawab, atau ruang lingkup
                        pekerjaan jabatan.

                    </small>

                    @error('deskripsi')

                        <p
                            id="errorDeskripsi"
                            class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

            </div>

            {{-- =========================================
                 INFORMASI FORM
            ========================================= --}}

            <div class="mt-5 flex items-start gap-2.5
                        rounded-lg border
                        border-[#e0e5df]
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

                    Pastikan tipe jabatan, level atau
                    urutan struktural, serta standar nilai
                    sudah sesuai sebelum menyimpan.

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
                    href="{{ route('hrd.jabatan.index') }}"

                    class="{{ $buttonClass }}
                           {{ $redButtonClass }}
                           min-w-[90px]">

                    Batal

                </a>

                {{-- TOMBOL SIMPAN JABATAN --}}

                <button
                    type="submit"

                    class="{{ $buttonClass }}
                           {{ $greenButtonClass }}
                           min-w-[160px]">

                    Simpan Jabatan

                </button>

            </div>

        </form>

    </section>

</div>

{{-- =========================================
     JAVASCRIPT TIPE JABATAN
========================================= --}}

<script>
    (() => {

        /*
        |--------------------------------------------------------------------------
        | ELEMEN HALAMAN
        |--------------------------------------------------------------------------
        */

        const page = document.getElementById(
            'tjJabatanPage'
        );

        if (!page) return;

        const tipeInput = page.querySelector(
            '#tipe_jabatan'
        );

        const wrapLevel = page.querySelector(
            '#wrap_level'
        );

        const wrapUrutan = page.querySelector(
            '#wrap_urutan'
        );

        const levelInput = page.querySelector(
            '#level_jabatan'
        );

        const urutanInput = page.querySelector(
            '#urutan_struktural'
        );

        const helpTipeJabatan = page.querySelector(
            '#helpTipeJabatan'
        );

        if (
            !tipeInput ||
            !wrapLevel ||
            !wrapUrutan ||
            !levelInput ||
            !urutanInput
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | WARNA TIPE JABATAN
        |--------------------------------------------------------------------------
        */

        const syncTipeClass = () => {

            tipeInput.classList.remove(
                '!border-[#d3e3d6]',
                '!bg-[#edf3ee]',
                '!text-[#4c7b58]',
                '!border-[#ead79c]',
                '!bg-[#fdf6df]',
                '!text-[#806719]',
                'font-semibold'
            );

            /*
             * Pertahankan tampilan error validasi.
             */

            if (
                tipeInput.getAttribute('aria-invalid')
                    === 'true'
            ) {
                return;
            }

            if (tipeInput.value === 'struktural') {

                tipeInput.classList.add(
                    '!border-[#ead79c]',
                    '!bg-[#fdf6df]',
                    '!text-[#806719]',
                    'font-semibold'
                );

            } else {

                tipeInput.classList.add(
                    '!border-[#d3e3d6]',
                    '!bg-[#edf3ee]',
                    '!text-[#4c7b58]',
                    'font-semibold'
                );

            }

        };

        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN INPUT SESUAI TIPE JABATAN
        |--------------------------------------------------------------------------
        */

        const toggleUrutan = () => {

            const isStruktural =
                tipeInput.value === 'struktural';

            /*
             * Jabatan struktural.
             */

            wrapUrutan.hidden = !isStruktural;

            urutanInput.disabled = !isStruktural;

            /*
             * Jabatan operasional.
             */

            wrapLevel.hidden = isStruktural;

            levelInput.disabled = isStruktural;

            /*
             * Keterangan tipe jabatan.
             */

            if (helpTipeJabatan) {

                helpTipeJabatan.textContent =
                    isStruktural

                        ? 'Jabatan berdasarkan hierarki struktural.'

                        : 'Jabatan berdasarkan level kompetensi.';

            }

            /*
             * Perbarui warna pilihan.
             */

            syncTipeClass();

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT PERUBAHAN TIPE
        |--------------------------------------------------------------------------
        */

        tipeInput.addEventListener(
            'change',
            toggleUrutan
        );

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI
        |--------------------------------------------------------------------------
        */

        toggleUrutan();

    })();
</script>

@endsection