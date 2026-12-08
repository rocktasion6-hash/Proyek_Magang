@extends('layouts.hrd')

@section('title', 'Tambah Soal')
@section('page_title', 'Tambah Soal')
@section('page_description', 'Menambahkan soal dan menentukan kunci jawaban secara manual.')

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
        items-center rounded-lg
        bg-[#f4f6f3]
        py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $labelClass = '
        mb-2 block text-sm
        font-semibold text-[#304c3f]
    ';

    $inputClass = '
        box-border block w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 py-2.5
        text-sm leading-5 text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        cursor-pointer items-center justify-center
        whitespace-nowrap rounded-lg
        border px-5 text-sm font-semibold
        transition-colors duration-200
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $selectorClass = '
        h-[18px] w-[18px] shrink-0
        cursor-pointer accent-[#4c7b58]
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
        focus-visible:outline-[#4c7b58]
    ';

    $pilihanRowClass = '
        min-w-0 rounded-lg border p-3
        transition-colors duration-200
        hover:border-[#c3d3c6]
    ';

    /*
    |--------------------------------------------------------------------------
    | DATA FORM
    |--------------------------------------------------------------------------
    |
    | Mempertahankan data apabila validasi gagal.
    |
    */

    $tipeSoal = old('tipe_soal', '');

    $isBenarSalah = $tipeSoal === 'benar_salah';

    $isMultiJawaban = $tipeSoal === 'multi_jawaban';

    $isPilihan = in_array(
        $tipeSoal,
        ['pilihan_ganda', 'multi_jawaban'],
        true
    );

    $kodes = ['A', 'B', 'C', 'D', 'E'];

    $kunciLama = array_map(
        'strval',
        (array) old('jawaban_benar', [])
    );

@endphp

<div class="box-border mx-auto w-full min-w-0
            max-w-[1100px] space-y-5">

    {{-- =========================================
         NOTIFIKASI VALIDASI ERROR
    ========================================= --}}

    @if ($errors->any())

        <div
            role="alert"
            class="rounded-lg border border-red-200
                   bg-red-50 px-4 py-3
                   text-sm text-red-700">

            <p class="mb-2 font-semibold">

                Periksa kembali data yang dimasukkan.

            </p>

            <ul class="list-disc space-y-1 pl-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- =========================================
         FORM TAMBAH SOAL
    ========================================= --}}

    <form
        id="formTambahSoal"
        method="POST"
        action="{{ route('hrd.soal.store') }}"
        class="w-full min-w-0 space-y-5">

        @csrf

        {{-- =========================================
             INFORMASI SOAL
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            {{-- JUDUL BAGIAN --}}

            <div class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold text-[#304c3f]">

                    Informasi Soal

                </h2>

            </div>

            <div class="mt-5 space-y-5">

                {{-- =========================================
                     JABATAN
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="jabatan_id"
                        class="{{ $labelClass }}">

                        Jabatan

                        <span class="text-red-600">*</span>

                    </label>

                    <select
                        name="jabatan_id"
                        id="jabatan_id"
                        required

                        class="{{ $inputClass }}
                               h-11 cursor-pointer">

                        <option value="">

                            -- Pilih Jabatan --

                        </option>

                        @foreach ($jabatans as $j)

                            <option
                                value="{{ $j->id }}"

                                @selected(old('jabatan_id') == $j->id)>

                                {{ $j->nama_jabatan }}

                                {{ $j->tipe_jabatan === 'struktural'
                                    ? ' (Jabatan Struktural)'
                                    : ' (Level '.$j->level_jabatan.')' }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- =========================================
                     NAMA PROSEDUR
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="nama_prosedur"
                        class="{{ $labelClass }}">

                        Nama Prosedur

                    </label>

                    <input
                        type="text"
                        name="nama_prosedur"
                        id="nama_prosedur"

                        value="{{ old('nama_prosedur') }}"

                        placeholder="Contoh: Prosedur Pengoperasian Excavator"

                        class="{{ $inputClass }} h-11">

                </div>

                {{-- =========================================
                     TIPE SOAL DAN NILAI POIN
                ========================================= --}}

                <div class="grid min-w-0
                            grid-cols-[repeat(auto-fit,minmax(min(100%,240px),1fr))]
                            gap-5">

                    {{-- TIPE SOAL --}}

                    <div class="min-w-0">

                        <label
                            for="tipe_soal"
                            class="{{ $labelClass }}">

                            Tipe Soal

                            <span class="text-red-600">*</span>

                        </label>

                        <select
                            name="tipe_soal"
                            id="tipe_soal"
                            required

                            class="{{ $inputClass }}
                                   h-11 cursor-pointer">

                            <option value="">

                                -- Pilih Tipe Soal --

                            </option>

                            <option
                                value="pilihan_ganda"
                                @selected($tipeSoal === 'pilihan_ganda')>

                                Pilihan Ganda

                            </option>

                            <option
                                value="multi_jawaban"
                                @selected($tipeSoal === 'multi_jawaban')>

                                Multi Jawaban

                            </option>

                            <option
                                value="benar_salah"
                                @selected($tipeSoal === 'benar_salah')>

                                Benar / Salah

                            </option>

                        </select>

                    </div>

                    {{-- NILAI POIN --}}

                    <div class="min-w-0">

                        <label
                            for="nilai_point"
                            class="{{ $labelClass }}">

                            Nilai Poin

                        </label>

                        <input
                            type="number"
                            name="nilai_point"
                            id="nilai_point"

                            value="{{ old('nilai_point') }}"

                            step="0.01"
                            min="0"

                            placeholder="Contoh: 1"

                            class="{{ $inputClass }} h-11">

                    </div>

                </div>

                {{-- =========================================
                     PERTANYAAN
                ========================================= --}}

                <div class="min-w-0">

                    <label
                        for="pertanyaan"
                        class="{{ $labelClass }}">

                        Pertanyaan

                        <span class="text-red-600">*</span>

                    </label>

                    <textarea
                        name="pertanyaan"
                        id="pertanyaan"
                        rows="4"
                        required

                        placeholder="Masukkan pertanyaan soal..."

                        class="{{ $inputClass }}
                               min-h-[110px]
                               resize-y leading-6">{{ old('pertanyaan') }}</textarea>

                </div>

            </div>

        </section>

        {{-- =========================================
             PILIHAN JAWABAN
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            {{-- JUDUL BAGIAN --}}

            <div class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold text-[#304c3f]">

                    Pilihan Jawaban

                </h2>

            </div>

            {{-- KETERANGAN TIPE SOAL --}}

            <p
                id="pilihanDescription"

                class="mt-4 text-sm
                       leading-relaxed text-gray-500">

                @if ($isBenarSalah)

                    Pilih Benar atau Salah sebagai kunci jawaban.

                @elseif ($isMultiJawaban)

                    Pilih jawaban yang benar sebagai kunci jawaban.

                @elseif ($isPilihan)

                    Pilih satu jawaban yang benar sebagai kunci jawaban.

                @else

                    Silakan pilih tipe soal terlebih dahulu.

                @endif

            </p>

            {{-- =========================================
                 TIPE SOAL BELUM DIPILIH
            ========================================= --}}

            <div
                id="pilihanEmptyState"

                @if ($isPilihan || $isBenarSalah) hidden @endif

                class="mt-4 rounded-lg border
                       border-dashed border-[#dce3dc]
                       bg-[#fafbf9] px-5 py-10
                       text-center
                       [&[hidden]]:!hidden">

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

                    <rect
                        x="4"
                        y="3"
                        width="16"
                        height="18"
                        rx="2"/>

                    <path d="m8 8 1 1 2-2"/>
                    <path d="M13 8h3"/>
                    <path d="m8 13 1 1 2-2"/>
                    <path d="M13 13h3"/>
                    <path d="M8 17h8"/>

                </svg>

                <p class="text-sm font-semibold text-gray-600">

                    Belum ada pilihan jawaban.

                </p>

                <p class="mt-1 text-xs text-gray-500">

                    Pilihan jawaban akan muncul setelah
                    tipe soal dipilih.

                </p>

            </div>

            {{-- =========================================
                 PILIHAN GANDA DAN MULTI JAWABAN
            ========================================= --}}

            <fieldset
                id="pilihanContainer"

                class="mt-4 min-w-0 space-y-3
                       [&[hidden]]:!hidden"

                @if (!$isPilihan) hidden @endif
                @disabled(!$isPilihan)>

                @foreach ($kodes as $index => $kode)

                    @php
                        $checked = $isPilihan
                            && in_array(
                                (string) ($index + 1),
                                $kunciLama,
                                true
                            );
                    @endphp

                    <div
                        data-pilihan-row

                        class="{{ $pilihanRowClass }}
                               flex min-h-[62px] flex-wrap
                               items-center gap-3

                               {{ $checked
                                    ? 'border-[#bfd7c3] bg-[#edf3ee]'
                                    : 'border-[#e0e5df] bg-white' }}">

                        {{-- RADIO / CHECKBOX --}}

                        <div class="flex shrink-0
                                    items-center gap-3">

                            <input
                                type="{{ $isMultiJawaban ? 'checkbox' : 'radio' }}"

                                id="jawaban_benar_{{ $index }}"

                                name="jawaban_benar[]"

                                value="{{ $index + 1 }}"

                                data-jawaban-benar

                                aria-label="Tandai pilihan {{ $kode }} sebagai jawaban benar"

                                @checked($checked)

                                class="{{ $selectorClass }}">

                            {{-- KODE JAWABAN --}}

                            <label
                                for="jawaban_benar_{{ $index }}"

                                data-kode-jawaban

                                class="w-5 cursor-pointer
                                       text-sm font-bold

                                       {{ $checked
                                            ? 'text-[#304c3f]'
                                            : 'text-gray-600' }}">

                                {{ $kode }}.

                            </label>

                        </div>

                        {{-- INPUT TEKS JAWABAN --}}

                        <div class="min-w-0 flex-1
                                    basis-[160px]">

                            <input
                                type="text"

                                name="pilihan[{{ $index }}][teks_jawaban]"

                                value="{{ $isPilihan
                                    ? old('pilihan.'.$index.'.teks_jawaban', '')
                                    : '' }}"

                                placeholder="Pilihan {{ $kode }}{{ $index >= 2 ? ' (opsional)' : '' }}"

                                aria-label="Teks pilihan {{ $kode }}"

                                data-teks-jawaban

                                @if ($index < 2) required @endif

                                class="{{ $inputClass }}">

                        </div>

                        {{-- LABEL JAWABAN BENAR --}}

                        <div class="flex min-w-[64px]
                                    items-center justify-end">

                            <span
                                data-benar-badge

                                class="h-6 shrink-0
                                       items-center justify-center
                                       whitespace-nowrap rounded-md
                                       bg-[#4c7b58] px-2.5
                                       text-xs font-semibold text-white

                                       {{ $checked
                                            ? 'inline-flex'
                                            : 'hidden' }}">

                                Benar

                            </span>

                        </div>

                    </div>

                @endforeach

            </fieldset>

            {{-- =========================================
                 PILIHAN BENAR / SALAH
            ========================================= --}}

            <fieldset
                id="benarSalahContainer"

                class="mt-4 min-w-0
                       [&[hidden]]:!hidden"

                @if (!$isBenarSalah) hidden @endif
                @disabled(!$isBenarSalah)>

                <input
                    type="hidden"
                    name="pilihan[0][teks_jawaban]"
                    value="Benar">

                <input
                    type="hidden"
                    name="pilihan[1][teks_jawaban]"
                    value="Salah">

                <div class="grid min-w-0
                            grid-cols-[repeat(auto-fit,minmax(min(100%,220px),1fr))]
                            gap-3">

                    @foreach (['Benar', 'Salah'] as $index => $jawaban)

                        @php
                            $checked = $isBenarSalah
                                && in_array(
                                    (string) ($index + 1),
                                    $kunciLama,
                                    true
                                );
                        @endphp

                        <label
                            data-pilihan-row

                            class="{{ $pilihanRowClass }}
                                   flex min-h-[60px]
                                   cursor-pointer
                                   items-center gap-3

                                   {{ $checked
                                        ? 'border-[#bfd7c3] bg-[#edf3ee]'
                                        : 'border-[#e0e5df] bg-white' }}">

                            <input
                                type="radio"

                                name="jawaban_benar[]"

                                value="{{ $index + 1 }}"

                                data-jawaban-benar

                                @checked($checked)

                                required

                                class="{{ $selectorClass }}">

                            <span
                                data-kode-jawaban

                                class="flex-1 text-sm
                                       font-semibold

                                       {{ $checked
                                            ? 'text-[#304c3f]'
                                            : 'text-gray-600' }}">

                                {{ $jawaban }}

                            </span>

                            <span
                                data-benar-badge

                                class="h-6 shrink-0
                                       items-center justify-center
                                       whitespace-nowrap rounded-md
                                       bg-[#4c7b58] px-2.5
                                       text-xs font-semibold text-white

                                       {{ $checked
                                            ? 'inline-flex'
                                            : 'hidden' }}">

                                Kunci Jawaban

                            </span>

                        </label>

                    @endforeach

                </div>

            </fieldset>

            {{-- =========================================
                 KETERANGAN PILIHAN OPSIONAL
            ========================================= --}}

            <p
                id="pilihanOptionalInfo"

                @if (!$isPilihan) hidden @endif

                class="mt-3 text-xs
                       leading-relaxed text-gray-500
                       [&[hidden]]:!hidden">

                Pilihan A dan B wajib diisi.
                Pilihan C, D, dan E dapat dikosongkan
                jika tidak diperlukan.

            </p>

            {{-- =========================================
                 PESAN VALIDASI JAVASCRIPT
            ========================================= --}}

            <div
                id="pilihanError"

                hidden
                role="alert"

                class="mt-4 rounded-lg
                       border border-red-200
                       bg-red-50 px-4 py-3
                       text-sm text-red-700
                       [&[hidden]]:!hidden">
            </div>

        </section>

        {{-- =========================================
             TOMBOL AKSI
        ========================================= --}}

        <div class="flex w-full flex-wrap
                    items-center justify-end gap-3">

            {{-- TOMBOL BATAL --}}

            <a
                href="{{ route('hrd.soal.index') }}"

                class="{{ $buttonClass }}
                       min-w-[100px]
                       border-[#f0b4b4]
                       bg-white text-[#b91c1c]

                       hover:border-[#b91c1c]
                       hover:bg-[#b91c1c]
                       hover:text-white

                       focus-visible:outline-red-600">

                Batal

            </a>

            {{-- TOMBOL SIMPAN --}}

            <button
                type="submit"
                id="submitSoal"

                class="{{ $buttonClass }}
                       min-w-[130px]
                       border-[#4c7b58]
                       bg-[#4c7b58] text-white

                       hover:border-[#2c4a3e]
                       hover:bg-[#2c4a3e]

                       focus-visible:outline-[#4c7b58]">

                Simpan Soal

            </button>

        </div>

    </form>

</div>

{{-- =========================================
     JAVASCRIPT INTERAKSI PILIHAN JAWABAN
========================================= --}}

<script>
    (() => {

        const form = document.getElementById(
            'formTambahSoal'
        );

        const tipeSoal = document.getElementById(
            'tipe_soal'
        );

        const pilihanContainer = document.getElementById(
            'pilihanContainer'
        );

        const benarSalahContainer = document.getElementById(
            'benarSalahContainer'
        );

        const emptyState = document.getElementById(
            'pilihanEmptyState'
        );

        const description = document.getElementById(
            'pilihanDescription'
        );

        const optionalInfo = document.getElementById(
            'pilihanOptionalInfo'
        );

        const pilihanError = document.getElementById(
            'pilihanError'
        );

        if (
            !form ||
            !tipeSoal ||
            !pilihanContainer ||
            !benarSalahContainer ||
            !emptyState ||
            !description ||
            !optionalInfo ||
            !pilihanError
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | PESAN VALIDASI
        |--------------------------------------------------------------------------
        */

        function showError(message) {

            pilihanError.textContent = message;

            pilihanError.hidden = false;

        }

        function clearError() {

            pilihanError.textContent = '';

            pilihanError.hidden = true;

        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE WARNA JAWABAN BENAR
        |--------------------------------------------------------------------------
        */

        function updatePilihanStyle() {

            const rows = form.querySelectorAll(
                '[data-pilihan-row]'
            );

            rows.forEach((row) => {

                const selector = row.querySelector(
                    '[data-jawaban-benar]'
                );

                const badge = row.querySelector(
                    '[data-benar-badge]'
                );

                const kode = row.querySelector(
                    '[data-kode-jawaban]'
                );

                const isBenar = Boolean(
                    selector?.checked
                );

                /*
                 * Background dan border jawaban.
                 */

                row.classList.toggle(
                    'bg-white',
                    !isBenar
                );

                row.classList.toggle(
                    'border-[#e0e5df]',
                    !isBenar
                );

                row.classList.toggle(
                    'bg-[#edf3ee]',
                    isBenar
                );

                row.classList.toggle(
                    'border-[#bfd7c3]',
                    isBenar
                );

                /*
                 * Label jawaban benar.
                 */

                if (badge) {

                    badge.classList.toggle(
                        'hidden',
                        !isBenar
                    );

                    badge.classList.toggle(
                        'inline-flex',
                        isBenar
                    );

                }

                /*
                 * Warna kode jawaban.
                 */

                if (kode) {

                    kode.classList.toggle(
                        'text-gray-600',
                        !isBenar
                    );

                    kode.classList.toggle(
                        'text-[#304c3f]',
                        isBenar
                    );

                }

            });

        }

        /*
        |--------------------------------------------------------------------------
        | MENONAKTIFKAN INPUT TIPE SOAL LAIN
        |--------------------------------------------------------------------------
        |
        | Mencegah pilihan jawaban yang tersembunyi
        | ikut dikirim ke controller.
        |
        */

        function disableContainer(container) {

            container.disabled = true;

            container.querySelectorAll(
                '[data-jawaban-benar]'
            ).forEach((input) => {

                input.removeAttribute('name');

            });

        }

        function enableContainer(container) {

            container.querySelectorAll(
                '[data-jawaban-benar]'
            ).forEach((input) => {

                input.name = 'jawaban_benar[]';

            });

            container.disabled = false;

        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE TIPE SOAL
        |--------------------------------------------------------------------------
        */

        function updateTipeSoal() {

            clearError();

            const tipe = tipeSoal.value;

            const isBenarSalah =
                tipe === 'benar_salah';

            const isMultiJawaban =
                tipe === 'multi_jawaban';

            const isPilihan =
                tipe === 'pilihan_ganda' ||
                tipe === 'multi_jawaban';

            /*
             * Nonaktifkan kedua kelompok terlebih dahulu.
             */

            disableContainer(pilihanContainer);

            disableContainer(benarSalahContainer);

            /*
             * Mengatur bagian yang ditampilkan.
             */

            pilihanContainer.hidden = !isPilihan;

            benarSalahContainer.hidden = !isBenarSalah;

            emptyState.hidden =
                isPilihan || isBenarSalah;

            optionalInfo.hidden = !isPilihan;

            /*
             * Jika tipe soal belum dipilih.
             */

            if (!isPilihan && !isBenarSalah) {

                description.textContent =
                    'Silakan pilih tipe soal terlebih dahulu.';

                return;

            }

            /*
            |--------------------------------------------------------------------------
            | TIPE BENAR / SALAH
            |--------------------------------------------------------------------------
            */

            if (isBenarSalah) {

                enableContainer(benarSalahContainer);

                description.textContent =
                    'Pilih Benar atau Salah sebagai kunci jawaban.';

                updatePilihanStyle();

                return;

            }

            /*
            |--------------------------------------------------------------------------
            | PILIHAN GANDA DAN MULTI JAWABAN
            |--------------------------------------------------------------------------
            */

            const selectors =
                pilihanContainer.querySelectorAll(
                    '[data-jawaban-benar]'
                );

            const checkedSelectors =
                Array.from(selectors).filter(
                    (input) => input.checked
                );

            /*
             * Jika multi jawaban diubah menjadi
             * pilihan ganda, kosongkan pilihan
             * apabila terdapat beberapa kunci.
             */

            if (
                !isMultiJawaban &&
                checkedSelectors.length > 1
            ) {

                selectors.forEach((input) => {

                    input.checked = false;

                });

            }

            /*
             * Mengatur radio atau checkbox.
             */

            selectors.forEach((input) => {

                input.type = isMultiJawaban
                    ? 'checkbox'
                    : 'radio';

            });

            enableContainer(pilihanContainer);

            /*
             * Keterangan tipe soal.
             */

            if (isMultiJawaban) {

                description.textContent =
                    'Pilih jawaban yang benar sebagai kunci jawaban.';

            } else {

                description.textContent =
                    'Pilih satu jawaban yang benar sebagai kunci jawaban.';

            }

            updatePilihanStyle();

        }

        /*
        |--------------------------------------------------------------------------
        | EVENT PERUBAHAN TIPE SOAL
        |--------------------------------------------------------------------------
        */

        tipeSoal.addEventListener(
            'change',
            updateTipeSoal
        );

        /*
        |--------------------------------------------------------------------------
        | EVENT PERUBAHAN KUNCI JAWABAN
        |--------------------------------------------------------------------------
        */

        form.addEventListener('change', (event) => {

            if (
                event.target.matches(
                    '[data-jawaban-benar]'
                )
            ) {

                clearError();

                updatePilihanStyle();

            }

        });

        /*
         * Hapus pesan error ketika teks diperbaiki.
         */

        form.addEventListener('input', (event) => {

            if (
                event.target.matches(
                    '[data-teks-jawaban]'
                )
            ) {

                clearError();

            }

        });

        /*
        |--------------------------------------------------------------------------
        | VALIDASI SEBELUM MENYIMPAN
        |--------------------------------------------------------------------------
        */

        form.addEventListener('submit', (event) => {

            clearError();

            const tipe = tipeSoal.value;

            /*
             * Pastikan tipe soal sudah dipilih.
             */

            if (
                ![
                    'pilihan_ganda',
                    'multi_jawaban',
                    'benar_salah'
                ].includes(tipe)
            ) {

                event.preventDefault();

                showError(
                    'Silakan pilih tipe soal terlebih dahulu.'
                );

                tipeSoal.focus();

                return;

            }

            /*
             * Ambil kelompok jawaban yang aktif.
             */

            const container =
                tipe === 'benar_salah'

                    ? benarSalahContainer

                    : pilihanContainer;

            const jawabanBenar =
                container.querySelectorAll(
                    '[data-jawaban-benar]:checked'
                );

            /*
             * Pastikan terdapat kunci jawaban.
             */

            if (jawabanBenar.length === 0) {

                event.preventDefault();

                showError(
                    'Silakan pilih kunci jawaban terlebih dahulu.'
                );

                container.querySelector(
                    '[data-jawaban-benar]'
                )?.focus();

                return;

            }

            /*
             * Pilihan ganda dan Benar/Salah
             * hanya boleh memiliki satu kunci.
             */

            if (
                tipe !== 'multi_jawaban' &&
                jawabanBenar.length !== 1
            ) {

                event.preventDefault();

                showError(
                    'Tipe soal ini hanya boleh memiliki satu jawaban benar.'
                );

                return;

            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI TEKS PILIHAN JAWABAN
            |--------------------------------------------------------------------------
            */

            if (tipe !== 'benar_salah') {

                const rows =
                    pilihanContainer.querySelectorAll(
                        '[data-pilihan-row]'
                    );

                for (const row of rows) {

                    const input = row.querySelector(
                        '[data-teks-jawaban]'
                    );

                    const selector = row.querySelector(
                        '[data-jawaban-benar]'
                    );

                    if (!input || !selector) {
                        continue;
                    }

                    const teks = input.value.trim();

                    /*
                     * Pilihan wajib tidak boleh kosong.
                     */

                    if (
                        input.required &&
                        teks === ''
                    ) {

                        event.preventDefault();

                        showError(
                            'Pilihan A dan B wajib diisi.'
                        );

                        input.focus();

                        return;

                    }

                    /*
                     * Kunci jawaban tidak boleh
                     * menunjuk pilihan yang kosong.
                     */

                    if (
                        selector.checked &&
                        teks === ''
                    ) {

                        event.preventDefault();

                        showError(
                            'Pilihan yang ditandai benar tidak boleh kosong.'
                        );

                        input.focus();

                        return;

                    }

                }

                /*
                 * Pilihan opsional yang kosong
                 * tidak dikirim ke controller.
                 *
                 * Indeks asli A sampai E tetap
                 * dipertahankan.
                 */

                const optionalInputs =
                    pilihanContainer.querySelectorAll(
                        '[data-teks-jawaban]:not([required])'
                    );

                optionalInputs.forEach((input) => {

                    if (input.value.trim() === '') {

                        input.disabled = true;

                    }

                });

            }

        });

        /*
         * Aktifkan kembali input opsional apabila
         * halaman dipulihkan melalui browser.
         */

        window.addEventListener('pageshow', () => {

            pilihanContainer.querySelectorAll(
                '[data-teks-jawaban]'
            ).forEach((input) => {

                input.disabled = false;

            });

            updateTipeSoal();

        });

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI HALAMAN
        |--------------------------------------------------------------------------
        */

        updateTipeSoal();

    })();
</script>

@endsection