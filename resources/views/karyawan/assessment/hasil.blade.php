<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Hasil Assessment</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="m-0 min-h-screen bg-[#F4F6F4] font-sans text-[#1F2937] antialiased">

    <div class="flex min-h-screen items-center justify-center px-4 py-8 sm:px-6 sm:py-12">

        <main class="w-full max-w-[680px]">

            {{-- ======================================
                 KARTU HASIL ASSESSMENT
            ====================================== --}}

            <div class="overflow-hidden rounded-2xl border border-[#D8E0DA] bg-white shadow-[0_8px_30px_rgba(44,74,62,0.08)]">

                {{-- ======================================
                     HEADER
                ====================================== --}}

                <div class="relative overflow-hidden border-b-[4px] border-[#E3B535] bg-[#2C4A3E] px-6 py-8 text-center sm:px-10 sm:py-10">

                    {{-- AKSEN DEKORATIF --}}

                    <div class="pointer-events-none absolute -right-16 -top-16 h-44 w-44 rounded-full border-[25px] border-white/5"></div>

                    <div class="pointer-events-none absolute -bottom-20 -left-16 h-44 w-44 rounded-full border-[25px] border-white/5"></div>

                    <div class="relative z-10">

                        <span class="mb-4 inline-flex items-center justify-center rounded-md border border-[#E3B535]/50 bg-[#4A7C59] px-4 py-1.5 text-[11px] font-bold uppercase tracking-[0.12em] text-[#FDFDFC]">

                            Hasil Assessment

                        </span>

                        <h1 class="mx-auto max-w-xl text-[22px] font-bold leading-[1.35] text-[#FDFDFC] sm:text-[27px]">

                            {{ $peserta->assessment->nama_assessment }}

                        </h1>

                        <p class="mt-3 text-[13.5px] leading-[1.6] text-[#DCE5DF]">

                            Ringkasan hasil penilaian kompetensi karyawan

                        </p>

                    </div>

                </div>

                {{-- ======================================
                     KONTEN HASIL ASSESSMENT
                ====================================== --}}

                <div class="px-5 pb-7 pt-7 sm:px-10 sm:pb-10 sm:pt-9">

                    {{-- ======================================
                         INFORMASI KARYAWAN
                    ====================================== --}}

                    <section class="mb-7 overflow-hidden rounded-[10px] border border-[#D8E0DA]">

                        {{-- JUDUL INFORMASI KARYAWAN --}}

                        <h2 class="relative rounded-t-[9px] bg-[#F4F6F4] py-3 pl-5 pr-4 text-[15px] font-bold text-[#2C4A3E]">

                            <span
                                class="absolute bottom-2 left-0 top-2 w-[4px] rounded-full bg-[#4A7C59]"
                                aria-hidden="true"
                            ></span>

                            Informasi Karyawan

                        </h2>

                        <dl class="grid grid-cols-1 gap-4 px-5 py-4 sm:grid-cols-2">

                            {{-- NAMA KARYAWAN --}}

                            <div class="min-w-0">

                                <dt class="text-[12.5px] font-semibold text-[#6B7280]">

                                    Nama Karyawan

                                </dt>

                                <dd class="mt-1 break-words text-[16px] font-bold text-[#2C4A3E]">

                                    {{ $karyawan->nama }}

                                </dd>

                            </div>

                            {{-- ID CARD --}}

                            <div class="min-w-0">

                                <dt class="text-[12.5px] font-semibold text-[#6B7280]">

                                    ID Card

                                </dt>

                                <dd class="mt-1 break-all text-[16px] font-bold tabular-nums text-[#2C4A3E]">

                                    {{ $karyawan->nik }}

                                </dd>

                            </div>

                        </dl>

                    </section>

                    @if ($peserta->hasilAssessment)

                        @php

                            $isLulus = $peserta
                                ->hasilAssessment
                                ->status === 'lulus';

                        @endphp

                        {{-- ======================================
                             NILAI AKHIR ASSESSMENT
                        ====================================== --}}

                        <div class="text-center">

                            <p class="mb-3 text-[12px] font-bold uppercase tracking-[0.14em] text-[#6B7280]">

                                Nilai Akhir Assessment

                            </p>

                            <div
                                class="relative overflow-hidden rounded-xl border px-5 py-8 sm:py-10
                                {{ $isLulus
                                    ? 'border-[#D8E0DA] bg-[#F4F6F4]'
                                    : 'border-[#FECACA] bg-[#FEF2F2]' }}"
                            >

                                {{-- GARIS AKSEN --}}

                                <div
                                    class="absolute inset-x-0 top-0 h-[5px]
                                    {{ $isLulus
                                        ? 'bg-[#E3B535]'
                                        : 'bg-[#B91C1C]' }}"
                                ></div>

                                {{-- NILAI --}}

                                <p
                                    class="text-[54px] font-extrabold tabular-nums tracking-tight leading-none sm:text-[72px]
                                    {{ $isLulus
                                        ? 'text-[#2C4A3E]'
                                        : 'text-[#991B1B]' }}"
                                >

                                    {{ number_format($peserta->hasilAssessment->nilai_akhir, 2) }}

                                </p>

                                <div class="mx-auto mt-5 h-px w-20 bg-[#D8E0DA]"></div>

                                {{-- STATUS KELULUSAN --}}

                                <div class="mt-5">

                                    @if ($isLulus)

                                        <span class="inline-flex items-center justify-center gap-2 rounded-full border border-[#4A7C59] bg-[#EAF2EC] px-5 py-2 text-[13px] font-bold tracking-[0.05em] text-[#2C4A3E]">

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="17"
                                                height="17"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >

                                                <circle cx="12" cy="12" r="10"></circle>

                                                <path d="m8 12 2.5 2.5L16 9"></path>

                                            </svg>

                                            LULUS

                                        </span>

                                    @else

                                        <span class="inline-flex items-center justify-center gap-2 rounded-full border border-[#FECACA] bg-white px-5 py-2 text-[13px] font-bold tracking-[0.05em] text-[#991B1B]">

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="17"
                                                height="17"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true"
                                            >

                                                <circle cx="12" cy="12" r="10"></circle>

                                                <path d="m15 9-6 6"></path>

                                                <path d="m9 9 6 6"></path>

                                            </svg>

                                            TIDAK LULUS

                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>

                        {{-- ======================================
                             INFORMASI PENILAIAN
                        ====================================== --}}

                        <div class="mt-7">

                            <h2 class="mb-3 text-[15px] font-bold text-[#2C4A3E]">

                                Informasi Penilaian

                            </h2>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                                {{-- STANDAR KELULUSAN --}}

                                <div class="rounded-[10px] border border-[#D8E0DA] border-t-[3px] border-t-[#E3B535] bg-[#FDFDFC] px-5 py-5">

                                    <p class="text-[12.5px] font-semibold text-[#6B7280]">

                                        Standar Kelulusan

                                    </p>

                                    <p class="mt-2 text-[27px] font-bold tabular-nums leading-[1.2] text-[#2C4A3E]">

                                        {{ number_format($peserta->hasilAssessment->standar_nilai, 2) }}

                                    </p>

                                    <p class="mt-2 text-[12px] text-[#6B7280]">

                                        Nilai minimum yang ditetapkan

                                    </p>

                                </div>

                                {{-- STATUS KELULUSAN --}}

                                <div
                                    class="rounded-[10px] border border-[#D8E0DA] border-t-[3px] bg-[#FDFDFC] px-5 py-5
                                    {{ $isLulus
                                        ? 'border-t-[#4A7C59]'
                                        : 'border-t-[#B91C1C]' }}"
                                >

                                    <p class="text-[12.5px] font-semibold text-[#6B7280]">

                                        Status Kelulusan

                                    </p>

                                    <p
                                        class="mt-2 text-[19px] font-bold leading-[1.2]
                                        {{ $isLulus
                                            ? 'text-[#2C4A3E]'
                                            : 'text-[#991B1B]' }}"
                                    >

                                        {{ $isLulus
                                            ? 'Memenuhi Standar'
                                            : 'Belum Memenuhi Standar' }}

                                    </p>

                                    <p class="mt-2 text-[12px] text-[#6B7280]">

                                        Berdasarkan hasil assessment

                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- ======================================
                             RINGKASAN KESALAHAN JAWABAN
                        ====================================== --}}

                        <section class="mt-7">

                            {{-- JUDUL BAGIAN --}}

                            <div class="relative mb-3 rounded-lg bg-[#F4F6F4] py-3 pl-5 pr-4">

                                <span
                                    class="absolute bottom-2 left-0 top-2 w-[4px] rounded-full bg-[#4A7C59]"
                                    aria-hidden="true"
                                ></span>

                                <h2 class="text-[15px] font-bold text-[#2C4A3E]">

                                    Ringkasan Kesalahan Jawaban

                                </h2>

                            </div>

                            {{-- CARD PG, MULTI JAWABAN, BENAR SALAH --}}

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                                @foreach ($rekapKesalahan as $rekap)

                                    <div class="rounded-[10px] border border-[#D8E0DA] bg-white px-4 py-4 text-center">

                                        {{-- TIPE SOAL --}}

                                        <p class="text-[12.5px] font-semibold text-[#4B5563]">

                                            {{ $rekap['label'] }}

                                        </p>

                                        {{-- JUMLAH SALAH --}}

                                        <p
                                            class="mt-2 text-[27px] font-bold tabular-nums leading-tight
                                            {{ $rekap['salah'] > 0
                                                ? 'text-[#991B1B]'
                                                : 'text-[#4B5563]' }}"
                                        >

                                            {{ $rekap['salah'] }}

                                            <span class="text-[13px] font-semibold">

                                                salah

                                            </span>

                                        </p>

                                        {{-- TOTAL SOAL --}}

                                        <p class="mt-1 text-[12px] text-[#6B7280]">

                                            dari {{ $rekap['total'] }} soal

                                        </p>

                                    </div>

                                @endforeach

                            </div>

                            <p class="mt-3 text-[12px] leading-relaxed text-[#6B7280]">

                                Soal yang tidak dijawab dihitung sebagai salah.

                            </p>

                        </section>

                    @else

                        {{-- ======================================
                             HASIL BELUM TERSEDIA
                        ====================================== --}}

                        <div class="rounded-xl border border-[#E3B535] bg-[#FDF6DF] px-6 py-8 text-center">

                            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#E3B535]/20 text-[#785506]">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >

                                    <circle cx="12" cy="12" r="10"></circle>

                                    <path d="M12 16v-4"></path>

                                    <path d="M12 8h.01"></path>

                                </svg>

                            </div>

                            <h2 class="text-lg font-bold text-[#2C4A3E]">

                                Hasil Assessment Belum Tersedia

                            </h2>

                            <p class="mt-2 text-sm leading-[1.6] text-[#4B5563]">

                                Hasil assessment belum tersedia.

                            </p>

                        </div>

                    @endif

                    {{-- ======================================
                         TOMBOL KEMBALI
                    ====================================== --}}

                    <div class="mt-8 border-t border-[#E5E7EB] pt-6">

                        <a
                            href="{{ route('karyawan.assessment.index') }}"
                            class="inline-flex w-full items-center justify-center gap-2
                                   rounded-lg border-[1.5px] border-[#2C4A3E]
                                   bg-[#2C4A3E] px-6 py-3.5
                                   text-[14.5px] font-bold text-[#FDFDFC]
                                   no-underline transition-colors duration-200
                                   hover:border-[#1B3027]
                                   hover:bg-[#1B3027]
                                   hover:text-white
                                   active:border-[#1B3027]
                                   active:bg-[#1B3027]"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="17"
                                height="17"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >

                                <path d="m15 18-6-6 6-6"></path>

                            </svg>

                            Kembali ke Assessment

                        </a>

                    </div>

                </div>

            </div>

            {{-- ======================================
                 FOOTER
            ====================================== --}}

            <p class="mt-5 text-center text-[12px] leading-[1.6] text-[#6B7280]">

                Sistem Penilaian Jabatan

            </p>

        </main>

    </div>

</body>

</html>