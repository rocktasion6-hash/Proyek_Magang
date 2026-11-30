
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>{{ $peserta->assessment->nama_assessment }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="m-0 min-h-screen w-full scroll-smooth bg-[#F4F6F4] p-0 font-sans text-[#1F2937]">

    @php
        $labelTipeSoal = [
            'pilihan_ganda' => 'Pilihan Ganda / Pilihan Tunggal',
            'pilihan_tunggal' => 'Pilihan Ganda / Pilihan Tunggal',
            'multi_jawaban' => 'Multi Jawaban',
            'benar_salah' => 'Benar / Salah',
        ];

        $getTipeClass = function ($tipe) {
            if (in_array($tipe, ['pilihan_ganda', 'pilihan_tunggal'], true)) {
                return 'type-pg';
            }

            if ($tipe === 'multi_jawaban') {
                return 'type-multi';
            }

            return 'type-bs';
        };

        $totalSemuaSoal = 0;

        foreach ($soalsPerTipe as $listSoal) {
            $totalSemuaSoal += count($listSoal);
        }

        $karyawanData = $peserta->karyawan
            ?? ($karyawan ?? auth()->user()?->karyawan ?? auth()->user());

        $namaPeserta = $karyawanData?->nama
            ?? $karyawanData?->name
            ?? '-';

        $idPeserta = $karyawanData?->nik
            ?? $karyawanData?->nip
            ?? $karyawanData?->id
            ?? '-';

        $ptPeserta = $karyawanData?->pt ?: '-';

        $deptPeserta = $karyawanData?->departemen?->nama_departemen
            ?? $karyawanData?->departemen
            ?? '-';

        $namaBankSoal = $peserta->assessment->soalUpload?->nama_file_tampilan
            ?? $peserta->assessment->soalUpload?->nama_file
            ?? $peserta->assessment->nama_assessment;
    @endphp

    {{-- =====================================================
         HEADER UJIAN
         FIXED PADA DESKTOP
    ===================================================== --}}
    <header
        class="ex-fixed-header relative z-[80] w-full border-b border-[#D5DFD8] border-t-4 border-t-[#2C4A3E] bg-white px-4 py-3 shadow-[0_4px_14px_rgba(31,41,55,0.08)] min-[641px]:px-7 min-[1025px]:fixed min-[1025px]:inset-x-0 min-[1025px]:top-0"
    >

        <div class="mx-auto w-full max-w-[1680px]">

            {{-- HEADER BAGIAN ATAS --}}
            <div class="flex flex-wrap items-center justify-between gap-4">

                {{-- INFORMASI ASSESSMENT --}}
                <div class="min-w-0 flex-1">

                    <h1 class="m-0 text-[18.5px] font-bold leading-[1.25] text-[#1F2937]">
                        {{ $peserta->assessment->nama_assessment }}
                    </h1>

                    <p class="mt-[3px] text-[12.5px] text-[#4B5563]">

                        Bank Soal:

                        <strong class="font-bold text-[#2C4A3E]">
                            {{ $namaBankSoal }}
                        </strong>

                    </p>

                </div>

                {{-- TOMBOL KIRIM DAN TIMER --}}
                <div class="flex w-full shrink-0 items-center justify-between gap-3 min-[641px]:w-auto">

                    {{-- TOMBOL KIRIM --}}
                    <button
                        type="submit"
                        form="examForm"
                        id="submitButton"
                        class="cursor-pointer whitespace-nowrap rounded-[9px] border-0 bg-[#2C4A3E] px-[22px] py-[11px] text-sm font-bold leading-[1.2] text-white transition-colors duration-150 hover:bg-[#3D6454]"
                    >
                        Kirim
                    </button>

                    {{-- TIMER --}}
                    <div class="rounded-[9px] border-[1.5px] border-[#DC2626] bg-[#FEF2F2] px-[15px] py-1.5 text-center">

                        <p class="m-0 text-[10px] font-bold uppercase tracking-[0.06em] text-[#B91C1C]">
                            Sisa Waktu
                        </p>

                        <p
                            id="timer"
                            class="mt-px text-xl font-extrabold tabular-nums leading-[1.1] text-[#991B1B]"
                        >
                            --:--
                        </p>

                    </div>

                </div>

            </div>

            {{-- ======================================
                 IDENTITAS PESERTA
            ====================================== --}}
            <div class="mt-[9px] flex flex-wrap items-center gap-x-6 gap-y-1.5 border-t border-[#E7ECE8] pt-[9px] text-[12.5px]">

                {{-- NAMA --}}
                <div class="inline-flex items-baseline gap-1.5">

                    <span class="text-[10.5px] font-bold uppercase tracking-[0.04em] text-[#6B7280]">
                        Nama
                    </span>

                    <span class="font-bold text-[#111827]">
                        {{ $namaPeserta }}
                    </span>

                </div>

                {{-- ID --}}
                <div class="inline-flex items-baseline gap-1.5">

                    <span class="text-[10.5px] font-bold uppercase tracking-[0.04em] text-[#6B7280]">
                        ID
                    </span>

                    <span class="font-bold text-[#111827]">
                        {{ $idPeserta }}
                    </span>

                </div>

                {{-- PT --}}
                <div class="inline-flex items-baseline gap-1.5">

                    <span class="text-[10.5px] font-bold uppercase tracking-[0.04em] text-[#6B7280]">
                        PT
                    </span>

                    <span class="font-bold text-[#111827]">
                        {{ $ptPeserta }}
                    </span>

                </div>

                {{-- DEPARTEMEN --}}
                <div class="inline-flex items-baseline gap-1.5">

                    <span class="text-[10.5px] font-bold uppercase tracking-[0.04em] text-[#6B7280]">
                        Departemen
                    </span>

                    <span class="font-bold text-[#111827]">
                        {{ $deptPeserta }}
                    </span>

                </div>

            </div>

        </div>

    </header>

    {{-- =====================================================
         AREA UTAMA UJIAN
    ===================================================== --}}
    <div
        class="ex-shell mx-auto w-full max-w-[1680px] px-4 pb-9 pt-3.5 min-[641px]:px-7 min-[1025px]:pb-12 min-[1025px]:pt-[122px]"
    >

        <div class="grid grid-cols-1 items-start gap-6 min-[1025px]:grid-cols-[320px_minmax(0,1fr)]">

            {{-- =====================================================
                 PANEL NAVIGASI SOAL
            ===================================================== --}}
            <aside
                aria-label="Daftar Soal"
                class="ex-nav-fixed relative z-50 mb-[18px] flex w-full flex-col rounded-xl border border-[#D5DFD8] bg-white px-4 py-3.5 shadow-[0_2px_8px_rgba(31,41,55,0.05)] min-[1025px]:fixed min-[1025px]:top-[122px] min-[1025px]:mb-0 min-[1025px]:max-h-[calc(100vh-138px)] min-[1025px]:w-[320px] min-[1025px]:px-4 min-[1025px]:py-[15px]"
            >

                {{-- ======================================
                     HEADER NAVIGASI
                ====================================== --}}
                <div class="mb-2.5 flex shrink-0 items-center justify-between gap-2 border-b border-[#E7ECE8] pb-2.5">

                    <h2 class="m-0 text-[15px] font-bold text-[#1F2937]">
                        Daftar Soal
                    </h2>

                    <span
                        id="answeredCounter"
                        class="whitespace-nowrap rounded-full bg-[#EDF3EE] px-2.5 py-[3px] text-xs font-bold text-[#2C4A3E]"
                    >
                        0 / {{ $totalSemuaSoal }} Terjawab
                    </span>

                </div>

                {{-- ======================================
                     LEGENDA WARNA SOAL
                ====================================== --}}
                <div class="mb-2.5 grid shrink-0 grid-cols-2 gap-x-2 gap-y-1.5 border-b border-[#E7ECE8] pb-2.5 text-[11px] text-[#4B5563]">

                    {{-- POSISI KINI --}}
                    <div class="flex items-center gap-1.5">

                        <span class="h-3 w-3 shrink-0 rounded-[3px] border-2 border-[#111827] bg-white"></span>

                        <span>
                            Posisi kini
                        </span>

                    </div>

                    {{-- BELUM DIJAWAB --}}
                    <div class="flex items-center gap-1.5">

                        <span class="h-3 w-3 shrink-0 rounded-[3px] border border-[#CBD5E1] bg-[#FAFBFA]"></span>

                        <span>
                            Belum dijawab
                        </span>

                    </div>

                    {{-- PILIHAN GANDA --}}
                    <div class="flex items-center gap-1.5">

                        <span class="h-3 w-3 shrink-0 rounded-[3px] border border-[#4A7C59] bg-[#4A7C59]"></span>

                        <span>
                            PG / Tunggal
                        </span>

                    </div>

                    {{-- MULTI JAWABAN --}}
                    <div class="flex items-center gap-1.5">

                        <span class="h-3 w-3 shrink-0 rounded-[3px] border border-[#C89B1E] bg-[#E3B535]"></span>

                        <span>
                            Multi Jawaban
                        </span>

                    </div>

                    {{-- BENAR SALAH --}}
                    <div class="flex items-center gap-1.5">

                        <span class="h-3 w-3 shrink-0 rounded-[3px] border border-[#2C4A3E] bg-[#2C4A3E]"></span>

                        <span>
                            Benar / Salah
                        </span>

                    </div>

                </div>

                {{-- ======================================
                     KOTAK NOMOR SOAL
                ====================================== --}}
                @php
                    $nomorNav = 1;
                @endphp

                <div class="min-h-0 flex-1 overflow-y-auto pr-1">

                    <div class="flex flex-col gap-3">

                        @foreach ($soalsPerTipe as $tipeSoal => $soals)

                            @php
                                $tipeClass = $getTipeClass($tipeSoal);

                                $borderTipe = match ($tipeClass) {
                                    'type-pg' => 'border-l-[#4A7C59]',
                                    'type-multi' => 'border-l-[#D9A71C]',
                                    default => 'border-l-[#2C4A3E]',
                                };
                            @endphp

                            {{-- GRUP TIPE SOAL --}}
                            <div class="border-l-[3px] pl-2.5 {{ $borderTipe }}">

                                <p class="mb-[7px] text-[11.5px] font-bold text-[#374151]">

                                    {{ $labelTipeSoal[$tipeSoal] ?? $tipeSoal }}

                                    ({{ count($soals) }})

                                </p>

                                <div class="grid grid-cols-5 gap-1.5">

                                    @foreach ($soals as $soal)

                                        @php
                                            $noBox = $nomorNav++;
                                        @endphp

                                        <button
                                            type="button"
                                            class="ex-box {{ $tipeClass }} {{ $noBox === 1 ? 'is-current' : '' }} inline-flex h-8 cursor-pointer items-center justify-center rounded-[7px] border border-[#D1D9D3] bg-[#FAFBFA] text-xs font-bold text-[#374151] transition-all duration-150 hover:border-[#2C4A3E] hover:bg-[#F0F5F1] [&.is-current]:border-[#111827] [&.is-current]:shadow-[0_0_0_2.5px_#111827] [&.type-pg.is-answered]:border-[#4A7C59] [&.type-pg.is-answered]:bg-[#4A7C59] [&.type-pg.is-answered]:text-white [&.type-multi.is-answered]:border-[#C89B1E] [&.type-multi.is-answered]:bg-[#E3B535] [&.type-multi.is-answered]:text-[#111827] [&.type-bs.is-answered]:border-[#2C4A3E] [&.type-bs.is-answered]:bg-[#2C4A3E] [&.type-bs.is-answered]:text-white"
                                            data-target-soal="{{ $soal->id }}"
                                            title="Soal nomor {{ $noBox }}"
                                        >
                                            {{ $noBox }}
                                        </button>

                                    @endforeach

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </aside>

            {{-- =====================================================
                 KOLOM KANAN
                 SELURUH SOAL ASSESSMENT
            ===================================================== --}}
            <div class="min-w-0 min-[1025px]:col-start-2">

                <form
                    id="examForm"
                    method="POST"
                    action="{{ route('karyawan.assessment.submit', $peserta) }}"
                >
                    @csrf

                    @php
                        $nomorSoal = 1;
                    @endphp

                    @foreach ($soalsPerTipe as $tipeSoal => $soals)

                        @php
                            $tipeClass = $getTipeClass($tipeSoal);
                        @endphp

                        {{-- ======================================
                             JUDUL KELOMPOK SOAL
                        ====================================== --}}
                        <div class="mb-3 mt-[26px] flex items-center justify-between gap-3 border-b-2 border-[#DCE4DE] pb-2 first:mt-0">

                            <h2 class="m-0 text-[17px] font-bold text-[#1F2937]">

                                {{ $labelTipeSoal[$tipeSoal] ?? $tipeSoal }}

                            </h2>

                            <span class="text-xs font-semibold text-[#4B5563]">

                                {{ count($soals) }} soal

                            </span>

                        </div>

                        @foreach ($soals as $soal)

                            @php
                                $noUrut = $nomorSoal++;

                                $tipeWarna = match ($tipeClass) {
                                    'type-pg' => 'bg-[#EAF2EC] text-[#2C4A3E]',
                                    'type-multi' => 'bg-[#FDF6DF] text-[#785506]',
                                    default => 'bg-[#2C4A3E] text-white',
                                };
                            @endphp

                            {{-- ======================================
                                 KARTU SOAL
                            ====================================== --}}
                            <div
                                id="soal-card-{{ $soal->id }}"
                                class="ex-card mb-4 scroll-mt-6 rounded-xl border border-[#D5DFD8] bg-white px-4 py-3.5 shadow-[0_2px_6px_rgba(31,41,55,0.04)] transition-colors duration-150 min-[641px]:px-[26px] min-[641px]:py-[22px] min-[1025px]:scroll-mt-[126px] [&.is-current]:border-[#2C4A3E]"
                                data-soal-id="{{ $soal->id }}"
                            >

                                <div class="flex items-start gap-4">

                                    {{-- NOMOR SOAL --}}
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] text-sm font-bold {{ $tipeWarna }}">
                                        {{ $noUrut }}
                                    </span>

                                    {{-- ISI SOAL --}}
                                    <div class="min-w-0 flex-1">

                                        {{-- LABEL TIPE DAN POIN --}}
                                        <div class="mb-2.5 flex flex-wrap items-center gap-2">

                                            <span class="rounded-full px-2.5 py-[3px] text-[11.5px] font-bold {{ $tipeWarna }}">

                                                {{ $labelTipeSoal[$soal->tipe_soal] ?? $soal->tipe_soal }}

                                            </span>

                                            <span class="rounded-full bg-[#F3F4F6] px-2.5 py-[3px] text-[11.5px] font-bold text-[#4B5563]">

                                                Poin {{ number_format($soal->nilai_point, 2) }}

                                            </span>

                                        </div>

                                        {{-- PERTANYAAN --}}
                                        <p class="m-0 text-[16.5px] font-semibold leading-[1.55] text-[#111827]">

                                            {{ $soal->pertanyaan }}

                                        </p>

                                        {{-- ======================================
                                             PILIHAN JAWABAN
                                        ====================================== --}}
                                        <div class="mt-4 flex flex-col gap-2.5">

                                            @foreach ($soal->pilihanJawabans as $pilihan)

                                                {{-- MULTI JAWABAN --}}
                                                @if ($soal->tipe_soal === 'multi_jawaban')

                                                    <label class="ex-choice flex cursor-pointer items-start gap-3 rounded-[9px] border border-[#DCE4DE] bg-white px-4 py-3 transition-colors duration-150 hover:border-[#4A7C59] hover:bg-[#F5F8F6] [&.is-selected]:border-[#2C4A3E] [&.is-selected]:bg-[#EEF5F0]">

                                                        <input
                                                            type="checkbox"
                                                            name="jawaban[{{ $soal->id }}][]"
                                                            value="{{ $pilihan->id }}"
                                                            class="ex-answer-input mt-[3px] h-4 w-4 shrink-0 cursor-pointer accent-[#2C4A3E]"
                                                            data-soal-id="{{ $soal->id }}"
                                                        >

                                                        <span class="text-[14.5px] leading-[1.45] text-[#1F2937]">

                                                            <span class="mr-1 font-bold text-[#2C4A3E]">
                                                                {{ $pilihan->kode }}.
                                                            </span>

                                                            {{ $pilihan->teks_jawaban }}

                                                        </span>

                                                    </label>

                                                @else

                                                    {{-- PILIHAN GANDA / BENAR SALAH --}}
                                                    <label class="ex-choice flex cursor-pointer items-start gap-3 rounded-[9px] border border-[#DCE4DE] bg-white px-4 py-3 transition-colors duration-150 hover:border-[#4A7C59] hover:bg-[#F5F8F6] [&.is-selected]:border-[#2C4A3E] [&.is-selected]:bg-[#EEF5F0]">

                                                        <input
                                                            type="radio"
                                                            name="jawaban[{{ $soal->id }}]"
                                                            value="{{ $pilihan->id }}"
                                                            class="ex-answer-input mt-[3px] h-4 w-4 shrink-0 cursor-pointer accent-[#2C4A3E]"
                                                            data-soal-id="{{ $soal->id }}"
                                                        >

                                                        <span class="text-[14.5px] leading-[1.45] text-[#1F2937]">

                                                            @if ($soal->tipe_soal !== 'benar_salah')

                                                                <span class="mr-1 font-bold text-[#2C4A3E]">
                                                                    {{ $pilihan->kode }}.
                                                                </span>

                                                            @endif

                                                            {{ $soal->tipe_soal === 'benar_salah'
                                                                ? mb_strtoupper($pilihan->teks_jawaban)
                                                                : $pilihan->teks_jawaban }}

                                                        </span>

                                                    </label>

                                                @endif

                                            @endforeach

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    @endforeach

                    {{-- ======================================
                         INFORMASI SEBELUM MENGIRIM
                    ====================================== --}}
                    <div class="mt-[22px] flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[#D5DFD8] bg-white px-4 py-3.5 shadow-[0_2px_6px_rgba(31,41,55,0.04)] min-[641px]:px-6 min-[641px]:py-[18px]">

                        <p class="m-0 text-[13.5px] text-[#374151]">

                            Pastikan seluruh jawaban sudah diperiksa sebelum
                            menekan tombol

                            <strong>
                                Kirim
                            </strong>

                            di bagian atas.

                        </p>

                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- =====================================================
         JAVASCRIPT UJIAN
         FUNGSI ASLI DIPERTAHANKAN
    ===================================================== --}}
    <script>

        // ======================================
        // TIMER UJIAN
        // ======================================

        const durasiMenit = {{ $peserta->assessment->durasi }};

        const waktuMulai = new Date(
            "{{ $peserta->waktu_mulai->toIso8601String() }}"
        ).getTime();

        const waktuSelesai = waktuMulai + (durasiMenit * 60 * 1000);

        const timerElement = document.getElementById('timer');
        const examForm = document.getElementById('examForm');

        let sudahSubmit = false;

        function updateTimer() {

            const sekarang = new Date().getTime();
            const sisa = waktuSelesai - sekarang;

            if (sisa <= 0) {

                timerElement.textContent = '00:00';

                if (!sudahSubmit) {

                    sudahSubmit = true;

                    alert(
                        'Waktu ujian telah habis. Jawaban akan dikirim otomatis.'
                    );

                    examForm.submit();

                }

                return;
            }

            const totalDetik = Math.floor(sisa / 1000);

            const menit = Math.floor(totalDetik / 60);
            const detik = totalDetik % 60;

            timerElement.textContent =
                String(menit).padStart(2, '0') +
                ':' +
                String(detik).padStart(2, '0');

        }

        updateTimer();

        setInterval(updateTimer, 1000);

        // ======================================
        // NAVIGASI DAN STATUS SOAL
        // ======================================

        (function () {

            const questionCards = Array.from(
                document.querySelectorAll('.ex-card')
            );

            const navBoxes = Array.from(
                document.querySelectorAll('.ex-box')
            );

            const answerInputs = Array.from(
                document.querySelectorAll('.ex-answer-input')
            );

            const counterEl = document.getElementById('answeredCounter');

            const totalSoal = questionCards.length;

            let currentSoalId = questionCards.length
                ? questionCards[0].dataset.soalId
                : null;

            // ======================================
            // TANDA SOAL AKTIF
            // ======================================

            function setCurrentSoal(soalId) {

                if (!soalId) return;

                currentSoalId = String(soalId);

                navBoxes.forEach(function (box) {

                    box.classList.toggle(
                        'is-current',
                        box.dataset.targetSoal === currentSoalId
                    );

                });

                questionCards.forEach(function (card) {

                    card.classList.toggle(
                        'is-current',
                        card.dataset.soalId === currentSoalId
                    );

                });

            }

            // ======================================
            // HITUNG SOAL TERJAWAB
            // ======================================

            function refreshAnsweredStates() {

                let answeredCount = 0;

                questionCards.forEach(function (card) {

                    const soalId = card.dataset.soalId;

                    const inputs = card.querySelectorAll(
                        '.ex-answer-input'
                    );

                    let isAnswered = false;

                    inputs.forEach(function (input) {

                        const label = input.closest('.ex-choice');

                        if (label) {

                            label.classList.toggle(
                                'is-selected',
                                input.checked
                            );

                        }

                        if (input.checked) {
                            isAnswered = true;
                        }

                    });

                    if (isAnswered) {
                        answeredCount++;
                    }

                    navBoxes.forEach(function (box) {

                        if (box.dataset.targetSoal === soalId) {

                            box.classList.toggle(
                                'is-answered',
                                isAnswered
                            );

                        }

                    });

                });

                if (counterEl) {

                    counterEl.textContent =
                        answeredCount +
                        ' / ' +
                        totalSoal +
                        ' Terjawab';

                }

            }

            // ======================================
            // KLIK NOMOR SOAL
            // ======================================

            navBoxes.forEach(function (box) {

                box.addEventListener('click', function () {

                    const targetId = box.dataset.targetSoal;

                    const targetCard = document.getElementById(
                        'soal-card-' + targetId
                    );

                    setCurrentSoal(targetId);

                    if (targetCard) {

                        targetCard.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });

                    }

                });

            });

            // ======================================
            // KLIK KARTU SOAL
            // ======================================

            questionCards.forEach(function (card) {

                card.addEventListener('click', function () {

                    setCurrentSoal(
                        card.dataset.soalId
                    );

                });

            });

            // ======================================
            // PERUBAHAN JAWABAN
            // ======================================

            answerInputs.forEach(function (input) {

                input.addEventListener('change', function () {

                    setCurrentSoal(
                        input.dataset.soalId
                    );

                    refreshAnsweredStates();

                });

            });

            // ======================================
            // DETEKSI SOAL SAAT SCROLL
            // ======================================

            if ('IntersectionObserver' in window) {

                const observer = new IntersectionObserver(

                    function (entries) {

                        const visible = entries
                            .filter(function (entry) {
                                return entry.isIntersecting;
                            })
                            .sort(function (a, b) {

                                return (
                                    a.boundingClientRect.top -
                                    b.boundingClientRect.top
                                );

                            });

                        if (visible.length > 0) {

                            setCurrentSoal(
                                visible[0].target.dataset.soalId
                            );

                        }

                    },

                    {
                        rootMargin: '-20% 0px -65% 0px',
                        threshold: 0.1
                    }

                );

                questionCards.forEach(function (card) {

                    observer.observe(card);

                });

            }

            refreshAnsweredStates();

            setCurrentSoal(currentSoalId);

        })();

        // ======================================
        // KONFIRMASI KIRIM JAWABAN
        // ======================================

        examForm.addEventListener('submit', function (event) {

            if (sudahSubmit) {
                return;
            }

            const yakin = confirm(
                'Apakah Anda yakin ingin mengirim jawaban?'
            );

            if (!yakin) {

                event.preventDefault();

                return;
            }

            sudahSubmit = true;

        });

    </script>

</body>

</html>
