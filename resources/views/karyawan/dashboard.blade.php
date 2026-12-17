<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Karyawan - Sistem Penilaian Jabatan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen w-full bg-[#f4f6f4] font-sans text-[#1f2937] antialiased">

    @php

        $card = 'overflow-hidden rounded-[9px] border border-[#d8e0da] bg-white shadow-[0_2px_6px_rgba(44,74,62,0.04)]';

        $cardHead = 'border-b border-[#e2e8e4] bg-[#fdfdfc] px-5 py-3.5 border-l-4';

        $metricCard = 'rounded-[9px] border border-[#d8e0da] border-l-4 bg-white px-5 py-4 shadow-[0_2px_6px_rgba(44,74,62,0.04)]';

        $metricLabel = 'text-xs font-bold uppercase tracking-wide text-[#4b5563]';

        $th = 'whitespace-nowrap bg-[#f4f6f4] px-4 py-[11px] text-xs font-bold uppercase tracking-wide text-[#2c4a3e]';

        $td = 'px-4 py-3 text-[13.5px] text-[#1f2937] align-middle';

        $empty = 'rounded-[7px] border border-dashed border-[#c6d2c9] bg-[#fdfdfc] px-4 py-3 text-center text-[13px] text-[#4b5563]';

        $badge = 'inline-block whitespace-nowrap rounded-md border px-[11px] py-1 text-xs font-bold leading-tight';

        $badgeMenunggu = $badge . ' border-[#e3b535] bg-[#fdf6df] text-[#2c4a3e]';

        $badgeProses = $badge . ' border-[#4a7c59] bg-[#f4f6f4] text-[#2c4a3e]';

        $badgeLulus = $badge . ' border-[#2c4a3e] bg-[#2c4a3e] text-[#fdfdfc]';

        $badgeGagal = $badge . ' border-[#991b1b] bg-[#991b1b] text-white';

        $lastBox = 'rounded-[7px] border border-[#dfe6e1] bg-[#f4f6f4] px-4 py-3';

        $lastLabel = 'mb-1 text-[11.5px] font-semibold text-[#6b7280]';

    @endphp

    {{-- ========================================
         NAVBAR
    ======================================== --}}

    <header class="flex w-full flex-wrap items-center justify-between gap-4 border-b-2 border-[#2c4a3e] bg-white px-4 py-[15px] md:px-8">

        <div class="flex items-center gap-3">

            <span
                class="h-9 w-1.5 shrink-0 rounded-[3px] bg-[#e3b535]"
                aria-hidden="true"
            ></span>

            <div>

                <h1 class="text-[18.5px] font-bold leading-tight text-[#2c4a3e]">

                    Sistem Penilaian Jabatan

                </h1>

                <p class="mt-[3px] text-[12.5px] font-semibold text-[#4a7c59]">

                    Dashboard Karyawan

                </p>

            </div>

        </div>

        {{-- ACCOUNT DROPDOWN --}}

        <div class="relative inline-block" id="dkAccountDropdown">

            <button
                type="button"
                id="dkAccountTrigger"
                aria-expanded="false"
                aria-controls="dkAccountMenu"
                class="inline-flex cursor-pointer items-center gap-2.5
                       rounded-lg border border-[#c6d2c9]
                       bg-[#fdfdfc] px-3.5 py-2 text-right
                       transition-colors
                       hover:border-[#2c4a3e]
                       hover:bg-[#f4f6f4]
                       aria-expanded:border-[#2c4a3e]
                       aria-expanded:bg-[#f4f6f4]"
            >

                <span class="text-right">

                    <span class="block whitespace-nowrap text-[13.5px] font-bold leading-tight text-[#111827]">

                        {{ $karyawan->nama }}

                    </span>

                    <span class="mt-0.5 block whitespace-nowrap text-xs leading-tight text-[#4b5563]">

                        {{ $karyawan->jabatan->nama_jabatan }}

                    </span>

                </span>

                <span
                    class="ml-0.5 shrink-0 text-[11px] font-bold text-[#2c4a3e]"
                    aria-hidden="true"
                >

                    &#9662;

                </span>

            </button>

            {{-- MENU LOGOUT --}}

            <div
                id="dkAccountMenu"
                class="absolute inset-x-0 top-[calc(100%+6px)] z-50
                       hidden w-full rounded-lg border border-[#c6d2c9]
                       bg-white p-1.5
                       shadow-[0_6px_16px_rgba(44,74,62,0.08)]"
            >

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="flex w-full cursor-pointer items-center
                               justify-center whitespace-nowrap
                               rounded-md border border-[#991b1b]
                               bg-white px-3 py-2
                               text-[13px] font-bold leading-tight
                               text-[#991b1b] transition-colors
                               hover:bg-[#991b1b] hover:text-white"
                    >

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </header>

    {{-- ========================================
         MAIN CONTENT
    ======================================== --}}

    <main class="w-full space-y-[18px] px-4 pb-[34px] pt-[22px] md:px-8">

        {{-- ========================================
             WELCOME BANNER
        ======================================== --}}

        <section class="flex flex-wrap items-center justify-between
                        gap-4 rounded-[10px] border border-[#2c4a3e]
                        border-b-[3px] border-b-[#e3b535]
                        bg-[#2c4a3e] px-6 py-[18px] text-[#fdfdfc]">

            <div>

                <h2 class="mb-1 text-[21px] font-bold leading-tight">

                    Selamat Datang, {{ $karyawan->nama }}

                </h2>

                <p class="text-[13.5px] text-[#dce5df]">

                    Berikut informasi penilaian dan pengembangan jabatan Anda.

                </p>

            </div>

            <div class="flex flex-wrap items-center gap-2.5">

                {{-- DEPARTEMEN --}}

                <span class="rounded-md bg-[#4a7c59]
                             px-3 py-1.5 text-[12.5px]
                             font-semibold text-[#fdfdfc]">

                    {{ $karyawan->departemen->nama_departemen }}

                </span>

                {{-- PT --}}

                <span class="rounded-md bg-[#e3b535]
                             px-3 py-1.5 text-[12.5px]
                             font-bold text-[#111827]">

                    PT: {{ $karyawan->pt ?: '-' }}

                </span>

                {{-- TOMBOL ASSESSMENT --}}

                <a
                    href="{{ route('karyawan.assessment.index') }}"
                    class="inline-flex items-center justify-center gap-2
                           whitespace-nowrap rounded-md
                           bg-[#fdfdfc] px-[18px] py-2
                           text-[13.5px] font-bold text-[#2c4a3e]
                           no-underline transition-colors duration-200
                           hover:bg-[#4a7c59] hover:text-white
                           focus-visible:bg-[#4a7c59]
                           focus-visible:text-white
                           focus-visible:outline-2
                           focus-visible:outline-offset-2
                           focus-visible:outline-[#e3b535]"
                >

                    Assessment

                    <span aria-hidden="true">

                        &rarr;

                    </span>

                </a>

            </div>

        </section>

        {{-- ========================================
             RINGKASAN DATA KARYAWAN
        ======================================== --}}

        <section class="grid grid-cols-1 gap-[18px] min-[901px]:grid-cols-3">

            {{-- JABATAN SAAT INI --}}

            <div class="{{ $metricCard }} border-l-[#2c4a3e]">

                <p class="{{ $metricLabel }}">

                    Jabatan Saat Ini

                </p>

                <p class="mb-[3px] mt-2 text-lg font-bold leading-tight text-[#2c4a3e]">

                    {{ $karyawan->jabatan->nama_jabatan }}

                </p>

                <p class="mt-0.5 text-[13px] text-[#4b5563]">

                    {{ $karyawan->departemen->nama_departemen }}

                </p>

                <p class="mt-0.5 text-[13px] text-[#4b5563]">

                    PT: {{ $karyawan->pt ?: '-' }}

                </p>

            </div>

            {{-- TOTAL ASSESSMENT --}}

            <div class="{{ $metricCard }} border-l-[#e3b535]">

                <p class="{{ $metricLabel }}">

                    Total Assessment

                </p>

                <p class="mt-2 text-[28px] font-bold leading-[1.15] text-[#2c4a3e]">

                    {{ $totalAssessment }}

                </p>

            </div>

            {{-- ASSESSMENT LULUS --}}

            <div class="{{ $metricCard }} border-l-[#4a7c59]">

                <p class="{{ $metricLabel }}">

                    Assessment Lulus

                </p>

                <p class="mt-2 text-[28px] font-bold leading-[1.15] text-[#4a7c59]">

                    {{ $totalLulus }}

                </p>

            </div>

        </section>

        {{-- ========================================
             ASSESSMENT YANG HARUS DIKERJAKAN
        ======================================== --}}

        <section class="{{ $card }}">

            <div class="{{ $cardHead }} border-l-[#2c4a3e]">

                <h3 class="text-base font-bold text-[#2c4a3e]">

                    Assessment yang Harus Dikerjakan

                </h3>

                <p class="mt-[3px] text-[13px] text-[#6b7280]">

                    Selesaikan assessment yang telah diberikan oleh HRD.

                </p>

            </div>

            <div class="w-full overflow-x-auto">

                <table class="w-full min-w-[600px] border-collapse text-left">

                    <thead class="border-b border-[#d8e0da]">

                        <tr>

                            <th class="{{ $th }}">

                                Assessment

                            </th>

                            <th class="{{ $th }}">

                                Jabatan

                            </th>

                            <th class="{{ $th }}">

                                Skill

                            </th>

                            <th class="{{ $th }} w-[115px] text-center">

                                Standar

                            </th>

                            <th class="{{ $th }} w-[175px] text-center">

                                Status

                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#e5e7eb]">

                        @forelse ($assessmentAktif as $peserta)

                            <tr class="transition-colors hover:bg-[#f4f6f4]">

                                {{-- NAMA ASSESSMENT --}}

                                <td class="{{ $td }} font-bold">

                                    {{ $peserta->assessment->nama_assessment }}

                                </td>

                                {{-- JABATAN --}}

                                <td class="{{ $td }}">

                                    {{ $peserta->assessment->jabatan?->nama_jabatan ?? '-' }}

                                </td>

                                {{-- SKILL --}}

                                <td class="{{ $td }}">

                                    {{ $peserta->assessment->soalUpload?->nama_file_tampilan ?? '-' }}

                                </td>

                                {{-- STANDAR NILAI --}}

                                <td class="{{ $td }} text-center font-bold">

                                    {{ number_format($peserta->assessment->standar_nilai, 0) }}

                                </td>

                                {{-- STATUS --}}

                                <td class="{{ $td }} text-center">

                                    @if ($peserta->status === 'ditugaskan')

                                        <span class="{{ $badgeMenunggu }}">

                                            Ditugaskan

                                        </span>

                                    @elseif ($peserta->status === 'sedang_mengerjakan')

                                        <span class="{{ $badgeProses }}">

                                            Sedang Mengerjakan

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="px-4 py-3.5">

                                    <div class="{{ $empty }}">

                                        Tidak ada assessment yang harus dikerjakan.

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        {{-- ========================================
             HASIL ASSESSMENT TERAKHIR
        ======================================== --}}

        <section class="{{ $card }}">

            <div class="{{ $cardHead }} border-l-[#e3b535]">

                <h3 class="text-base font-bold text-[#2c4a3e]">

                    Hasil Assessment Terakhir

                </h3>

            </div>

            <div class="px-5 py-4">

                @if ($hasilAssessmentTerakhir)

                    <div class="grid grid-cols-1 items-center gap-3.5 min-[901px]:grid-cols-[2fr_1fr_1fr_1fr]">

                        {{-- NAMA ASSESSMENT --}}

                        <div class="{{ $lastBox }}">

                            <p class="{{ $lastLabel }}">

                                Assessment

                            </p>

                            <p class="text-sm font-bold text-[#2c4a3e]">

                                {{ $hasilAssessmentTerakhir->assessmentPeserta->assessment->nama_assessment }}

                            </p>

                        </div>

                        {{-- NILAI ASSESSMENT --}}

                        <div class="{{ $lastBox }} text-center">

                            <p class="{{ $lastLabel }}">

                                Nilai

                            </p>

                            <p class="text-[21px] font-bold text-[#2c4a3e]">

                                {{ number_format($hasilAssessmentTerakhir->nilai_akhir, 2) }}

                            </p>

                        </div>

                        {{-- STANDAR NILAI --}}

                        <div class="{{ $lastBox }} text-center">

                            <p class="{{ $lastLabel }}">

                                Standar

                            </p>

                            <p class="text-[21px] font-bold text-[#2c4a3e]">

                                {{ number_format($hasilAssessmentTerakhir->standar_nilai, 2) }}

                            </p>

                        </div>

                        {{-- STATUS KELULUSAN --}}

                        <div class="{{ $lastBox }} text-center">

                            <p class="{{ $lastLabel }}">

                                Status

                            </p>

                            <div class="mt-1">

                                @if ($hasilAssessmentTerakhir->status === 'lulus')

                                    <span class="{{ $badgeLulus }}">

                                        Lulus

                                    </span>

                                @else

                                    <span class="{{ $badgeGagal }}">

                                        Tidak Lulus

                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                @else

                    <div class="{{ $empty }}">

                        Belum ada hasil assessment.

                    </div>

                @endif

            </div>

        </section>

        {{-- ========================================
             STATUS PENGEMBANGAN
        ======================================== --}}

        <section class="{{ $card }}">

            <div class="{{ $cardHead }} border-l-[#4a7c59]">

                <h3 class="text-base font-bold text-[#2c4a3e]">

                    Status Pengembangan

                </h3>

            </div>

            <div class="w-full overflow-x-auto">

                <table class="w-full min-w-[600px] border-collapse text-left">

                    <thead class="border-b border-[#d8e0da]">

                        <tr>

                            <th class="{{ $th }}">

                                Jenis

                            </th>

                            <th class="{{ $th }}">

                                Tujuan

                            </th>

                            <th class="{{ $th }} w-[125px] text-center">

                                Nilai

                            </th>

                            <th class="{{ $th }} w-[155px] text-center">

                                Status

                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#e5e7eb]">

                        @forelse ($pengajuanTerbaru as $pengajuan)

                            <tr class="transition-colors hover:bg-[#f4f6f4]">

                                {{-- JENIS PENGEMBANGAN --}}

                                <td class="{{ $td }} font-bold">

                                    {{ ucwords(str_replace('_', ' ', $pengajuan->jenis_pengajuan)) }}

                                </td>

                                {{-- TUJUAN PENGEMBANGAN --}}

                                <td class="{{ $td }}">

                                    @if ($pengajuan->jenis_pengajuan === 'peningkatan_skill')

                                        {{ $pengajuan->skill?->nama_skill ?? '-' }}

                                    @else

                                        {{ $pengajuan->jabatanTujuan?->nama_jabatan ?? '-' }}

                                    @endif

                                </td>

                                {{-- NILAI ASSESSMENT --}}

                                <td class="{{ $td }} text-center font-bold">

                                    {{ number_format($pengajuan->hasilAssessment?->nilai_akhir ?? 0, 2) }}

                                </td>

                                {{-- STATUS PENGAJUAN --}}

                                <td class="{{ $td }} text-center">

                                    @if ($pengajuan->status === 'disetujui')

                                        <span class="{{ $badgeLulus }}">

                                            Disetujui

                                        </span>

                                    @elseif ($pengajuan->status === 'ditolak')

                                        <span class="{{ $badgeGagal }}">

                                            Ditolak

                                        </span>

                                    @elseif ($pengajuan->status === 'diproses')

                                        <span class="{{ $badgeProses }}">

                                            Diproses

                                        </span>

                                    @else

                                        <span class="{{ $badgeMenunggu }}">

                                            Diajukan

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="px-4 py-3.5">

                                    <div class="{{ $empty }}">

                                        Belum ada pengajuan pengembangan.

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    {{-- ========================================
         SCRIPT ACCOUNT DROPDOWN
    ======================================== --}}

    <script>

        (function () {

            const wrap = document.getElementById('dkAccountDropdown');

            const trigger = document.getElementById('dkAccountTrigger');

            const menu = document.getElementById('dkAccountMenu');

            if (!wrap || !trigger || !menu) return;

            function closeMenu() {

                menu.classList.add('hidden');

                trigger.setAttribute('aria-expanded', 'false');

            }

            trigger.addEventListener('click', function (event) {

                event.stopPropagation();

                if (menu.classList.contains('hidden')) {

                    menu.classList.remove('hidden');

                    trigger.setAttribute('aria-expanded', 'true');

                } else {

                    closeMenu();

                }

            });

            document.addEventListener('click', function (event) {

                if (!wrap.contains(event.target)) {

                    closeMenu();

                }

            });

            document.addEventListener('keydown', function (event) {

                if (event.key === 'Escape') {

                    const wasOpen = !menu.classList.contains('hidden');

                    closeMenu();

                    if (wasOpen) {

                        trigger.focus();

                    }

                }

            });

        })();

    </script>

</body>

</html>