@extends('layouts.hrd')

@section('title', 'Edit Soal')
@section('page_title', 'Edit Soal')
@section('page_description', 'Memperbarui informasi soal, pilihan jawaban, dan kunci jawaban.')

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
    | TIPE SOAL
    |--------------------------------------------------------------------------
    */

    $tipeSoal = old('tipe_soal', $soal->tipe_soal);

    $isBenarSalah = $tipeSoal === 'benar_salah';

    $isMultiJawaban = $tipeSoal === 'multi_jawaban';

    /*
    |--------------------------------------------------------------------------
    | DATA PILIHAN JAWABAN
    |--------------------------------------------------------------------------
    |
    | Jawaban diambil berdasarkan kode A, B, C, D, E.
    | Tidak lagi bergantung pada urutan data atau JSON JavaScript.
    |
    */

    $kodes = ['A', 'B', 'C', 'D', 'E'];

    $pilihanDatabase = $soal->pilihanJawabans
        ->keyBy('kode');

    $adaOldInput = session()->hasOldInput('tipe_soal');

    $kunciLama = array_map(
        'strval',
        (array) old('jawaban_benar', [])
    );

    $pilihanLama = [];

    foreach ($kodes as $index => $kode) {

        $data = $pilihanDatabase->get($kode);

        if ($adaOldInput) {

            $teks = old(
                'pilihan.'.$index.'.teks_jawaban',
                ''
            );

            $isBenar = in_array(
                (string) ($index + 1),
                $kunciLama,
                true
            );

        } else {

            $teks = $data?->teks_jawaban ?? '';

            $isBenar = (bool) ($data?->is_benar ?? false);

        }

        $pilihanLama[$index] = [
            'kode' => $kode,
            'teks_jawaban' => $teks,
            'is_benar' => $isBenar,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | NAVIGASI KEMBALI
    |--------------------------------------------------------------------------
    */

    $urlKembali = $soal->upload_id
        ? route('hrd.soal.upload.show', $soal->upload_id)
        : route('hrd.soal.index');

@endphp

<div class="box-border mx-auto w-full min-w-0
            max-w-[1100px] space-y-5">

    {{-- =========================================
         NOTIFIKASI VALIDASI ERROR
    ========================================= --}}

    @if ($errors->any())

        <div class="rounded-lg border border-red-200
                    bg-red-50 px-4 py-3
                    text-sm text-red-700"
             role="alert">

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
         FORM EDIT SOAL
    ========================================= --}}

    <form
        id="formEditSoal"
        method="POST"
        action="{{ route('hrd.soal.update', $soal) }}"
        class="w-full min-w-0 space-y-5">

        @csrf
        @method('PUT')

        {{-- =========================================
             INFORMASI SOAL
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            <div class="{{ $sectionTitleClass }}
                        flex-wrap justify-between gap-2">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold
                           text-[#304c3f]">

                    Informasi Soal

                </h2>

                <span class="text-xs font-medium
                             text-gray-500">

                    ID Soal: #{{ $soal->id }}

                </span>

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
                                @selected(old('jabatan_id', $soal->jabatan_id) == $j->id)>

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
                        value="{{ old('nama_prosedur', $soal->nama_prosedur) }}"
                        placeholder="Masukkan nama prosedur"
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
                            value="{{ old('nilai_point', $soal->nilai_point) }}"
                            step="0.01"
                            min="0"
                            placeholder="Masukkan nilai poin"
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
                        placeholder="Masukkan pertanyaan soal"
                        class="{{ $inputClass }}
                               min-h-[110px]
                               resize-y leading-6">{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>

                </div>

            </div>

        </section>

        {{-- =========================================
             PILIHAN JAWABAN
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            <div class="{{ $sectionTitleClass }}">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold
                           text-[#304c3f]">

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

                    Pilih minimal dua jawaban yang benar sebagai kunci jawaban.

                @else

                    Pilih satu jawaban yang benar sebagai kunci jawaban.

                @endif

            </p>

            {{-- =========================================
                 PILIHAN GANDA DAN MULTI JAWABAN

                 Langsung ditampilkan melalui Blade.
            ========================================= --}}

            <fieldset
                id="pilihanContainer"
                class="mt-4 min-w-0 space-y-3
                       [&[hidden]]:!hidden"
                @if ($isBenarSalah) hidden @endif
                @disabled($isBenarSalah)>

                @foreach ($pilihanLama as $index => $pilihan)

                    @php
                        $checked = !$isBenarSalah
                            && $pilihan['is_benar'];
                    @endphp

                    <div
                        data-pilihan-row

                        class="{{ $pilihanRowClass }}
                               flex min-h-[62px] flex-wrap
                               items-center gap-3

                               {{ $checked
                                    ? 'border-[#bfd7c3] bg-[#edf3ee]'
                                    : 'border-[#e0e5df] bg-white' }}">

                        {{-- RADIO BUTTON / CHECKBOX --}}

                        <div class="flex shrink-0
                                    items-center gap-3">

                            <input
                                type="{{ $isMultiJawaban ? 'checkbox' : 'radio' }}"

                                id="jawaban_benar_{{ $index }}"

                                name="jawaban_benar[]"

                                value="{{ $index + 1 }}"

                                data-jawaban-benar

                                aria-label="Tandai pilihan {{ $pilihan['kode'] }} sebagai jawaban benar"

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

                                {{ $pilihan['kode'] }}.

                            </label>

                        </div>

                        {{-- INPUT TEKS JAWABAN --}}

                        <div class="min-w-0 flex-1
                                    basis-[160px]">

                            <input
                                type="text"

                                name="pilihan[{{ $index }}][teks_jawaban]"

                                value="{{ $isBenarSalah
                                    ? ''
                                    : $pilihan['teks_jawaban'] }}"

                                placeholder="Pilihan {{ $pilihan['kode'] }}{{ $index >= 2 ? ' (opsional)' : '' }}"

                                aria-label="Teks pilihan {{ $pilihan['kode'] }}"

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
                                       text-xs font-semibold
                                       text-white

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
                                && ($pilihanLama[$index]['is_benar'] ?? false);
                        @endphp

                        <label
                            data-pilihan-row

                            class="{{ $pilihanRowClass }}
                                   flex min-h-[60px]
                                   cursor-pointer items-center
                                   gap-3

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
                                       whitespace-nowrap
                                       rounded-md bg-[#4c7b58]
                                       px-2.5 text-xs
                                       font-semibold text-white

                                       {{ $checked
                                            ? 'inline-flex'
                                            : 'hidden' }}">

                                Kunci Jawaban

                            </span>

                        </label>

                    @endforeach

                </div>

            </fieldset>

            {{-- KETERANGAN PILIHAN OPSIONAL --}}

            <p
                id="pilihanOptionalInfo"

                class="mt-3 text-xs
                       leading-relaxed text-gray-500
                       [&[hidden]]:!hidden"

                @if ($isBenarSalah) hidden @endif>

                Pilihan A dan B wajib diisi.
                Pilihan C, D, dan E dapat dikosongkan
                jika tidak diperlukan.

            </p>

        </section>

        {{-- =========================================
             TOMBOL AKSI
        ========================================= --}}

        <div class="flex w-full flex-wrap
                    items-center justify-end gap-3">

            {{-- TOMBOL BATAL --}}

            <a
                href="{{ $urlKembali }}"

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

                class="{{ $buttonClass }}
                       min-w-[160px]
                       border-[#4c7b58]
                       bg-[#4c7b58] text-white
                       hover:border-[#2c4a3e]
                       hover:bg-[#2c4a3e]
                       focus-visible:outline-[#4c7b58]">

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

{{-- =========================================
     JAVASCRIPT INTERAKSI PILIHAN JAWABAN

     Tidak lagi membentuk HTML pilihan jawaban.
     Hanya mengatur tipe dan warna jawaban.
========================================= --}}

<script>

    (() => {

        const form = document.getElementById(
            'formEditSoal'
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

        const description = document.getElementById(
            'pilihanDescription'
        );

        const optionalInfo = document.getElementById(
            'pilihanOptionalInfo'
        );

        if (
            !form ||
            !tipeSoal ||
            !pilihanContainer ||
            !benarSalahContainer
        ) {
            return;
        }

        /* =========================================
           MENGATUR WARNA PILIHAN JAWABAN
        ========================================= */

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
                 * Warna background dan border.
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

        /* =========================================
           MENGATUR TIPE SOAL
        ========================================= */

        function updateTipeSoal() {

            const tipe = tipeSoal.value;

            const isBenarSalah =
                tipe === 'benar_salah';

            const isMultiJawaban =
                tipe === 'multi_jawaban';

            /*
             * Hanya input dari tipe soal aktif
             * yang dikirim ke controller.
             */

            pilihanContainer.disabled = true;

            benarSalahContainer.disabled = true;

            pilihanContainer.hidden = isBenarSalah;

            benarSalahContainer.hidden = !isBenarSalah;

            optionalInfo.hidden = isBenarSalah;

            /* =====================================
               TIPE BENAR / SALAH
            ===================================== */

            if (isBenarSalah) {

                benarSalahContainer.disabled = false;

                description.textContent =
                    'Pilih Benar atau Salah sebagai kunci jawaban.';

                updatePilihanStyle();

                return;

            }

            /* =====================================
               PILIHAN GANDA DAN MULTI JAWABAN
            ===================================== */

            const selectors =
                pilihanContainer.querySelectorAll(
                    '[data-jawaban-benar]'
                );

            /*
             * Simpan status jawaban sebelum
             * jenis input diubah.
             */

            const checkedSelectors =
                Array.from(selectors).filter(
                    (input) => input.checked
                );

            /*
             * Jika Multi Jawaban memiliki beberapa
             * kunci lalu diubah menjadi Pilihan Ganda,
             * kosongkan kunci agar dipilih ulang.
             */

            if (
                !isMultiJawaban &&
                checkedSelectors.length > 1
            ) {

                selectors.forEach((input) => {

                    input.checked = false;

                });

            }

            selectors.forEach((input) => {

                input.type = isMultiJawaban
                    ? 'checkbox'
                    : 'radio';

            });

            pilihanContainer.disabled = false;

            if (isMultiJawaban) {

                description.textContent =
                    'Pilih minimal dua jawaban yang benar sebagai kunci jawaban.';

            } else {

                description.textContent =
                    'Pilih satu jawaban yang benar sebagai kunci jawaban.';

            }

            updatePilihanStyle();

        }

        /* =========================================
           EVENT PERUBAHAN TIPE SOAL
        ========================================= */

        tipeSoal.addEventListener(
            'change',
            updateTipeSoal
        );

        /* =========================================
           EVENT PERUBAHAN KUNCI JAWABAN
        ========================================= */

        form.addEventListener('change', (event) => {

            if (
                event.target.matches(
                    '[data-jawaban-benar]'
                )
            ) {

                updatePilihanStyle();

            }

        });

        /* =========================================
           VALIDASI SEBELUM MENYIMPAN
        ========================================= */

        form.addEventListener('submit', (event) => {

            const tipe = tipeSoal.value;

            const container =
                tipe === 'benar_salah'
                    ? benarSalahContainer
                    : pilihanContainer;

            const jawabanBenar =
                container.querySelectorAll(
                    '[data-jawaban-benar]:checked'
                );

            /*
             * Wajib memilih kunci jawaban.
             */

            if (jawabanBenar.length === 0) {

                event.preventDefault();

                alert(
                    'Silakan pilih kunci jawaban terlebih dahulu.'
                );

                return;

            }

            /*
             * Multi Jawaban minimal dua kunci.
             */

            if (
                tipe === 'multi_jawaban' &&
                jawabanBenar.length < 2
            ) {

                event.preventDefault();

                alert(
                    'Multi Jawaban minimal memiliki dua jawaban benar.'
                );

                return;

            }

            /*
             * Pilihan Ganda dan Multi Jawaban:
             * kunci tidak boleh menunjuk jawaban kosong.
             */

            if (tipe !== 'benar_salah') {

                for (const selector of jawabanBenar) {

                    const row = selector.closest(
                        '[data-pilihan-row]'
                    );

                    const input = row.querySelector(
                        'input[type="text"]'
                    );

                    if (!input || !input.value.trim()) {

                        event.preventDefault();

                        alert(
                            'Pilihan yang ditandai benar tidak boleh kosong.'
                        );

                        input?.focus();

                        return;

                    }

                }

            }

        });

        /* =========================================
           INISIALISASI HALAMAN
        ========================================= */

        updateTipeSoal();

    })();

</script>

@endsection