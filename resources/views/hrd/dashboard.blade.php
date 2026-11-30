
@extends('layouts.hrd')

@section('title', 'Dashboard HRD')
@section('page_title', 'Dashboard')

@section('content')

@php
    $totalKaryawanAman = max((int) $totalKaryawan, 0);
    $jumlahLulusAman = max((int) $karyawanLulus, 0);

    $persentaseLulus = $totalKaryawanAman > 0
        ? min(
            round(($jumlahLulusAman / $totalKaryawanAman) * 100, 1),
            100
        )
        : 0;
@endphp

<div id="hrdDashboard" class="w-full max-w-none space-y-6 text-[#26352C]">

    {{-- ======================================
         HEADER DASHBOARD
    ====================================== --}}
    <div class="flex flex-col gap-4 rounded-xl border border-[#D5E2D4] border-l-[5px] border-l-[#438452] bg-[#EDF3EB] px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7 sm:py-6">

        <div>
            <h1 class="mb-1.5 text-2xl font-bold leading-tight text-[#214B38]">
                Dashboard HRD
            </h1>

            <p class="text-sm leading-relaxed text-[#526557]">
                Ringkasan data karyawan, jabatan, skill,
                dan aktivitas penilaian.
            </p>
        </div>

        <div class="self-start whitespace-nowrap rounded-lg border border-[#CEDDCC] bg-white px-4 py-2.5 text-[13px] font-semibold text-[#214B38]">
            {{ now()->translatedFormat('d F Y') }}
        </div>

    </div>

    {{-- ======================================
         RINGKASAN DATA
    ====================================== --}}
    <section>

        <div class="mb-4 border-l-4 border-[#438452] pl-3.5">
            <h2 class="text-[17px] font-bold text-[#214B38]">
                Ringkasan Data
            </h2>

            <p class="mt-1 text-[13px] text-[#6B756D]">
                Informasi utama yang tercatat dalam sistem HRD.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL KARYAWAN --}}
            <div class="relative min-w-0 overflow-hidden rounded-xl border border-[#CCE0CB] bg-[#EAF3E9] px-6 py-5">

                <div class="absolute inset-x-0 top-0 h-1 bg-[#438452]"></div>

                <p class="mb-4 text-[13px] font-bold text-[#455B49]">
                    Total Karyawan
                </p>

                <h3 class="mb-2 text-[34px] font-extrabold leading-tight tracking-tight text-[#214B38]">
                    {{ number_format($totalKaryawan, 0, ',', '.') }}
                </h3>

                <p class="text-xs leading-relaxed text-[#66766A]">
                    Karyawan terdaftar dalam sistem
                </p>

            </div>

            {{-- TOTAL JABATAN --}}
            <div class="relative min-w-0 overflow-hidden rounded-xl border border-[#D9E3D4] bg-[#F0F4ED] px-6 py-5">

                <div class="absolute inset-x-0 top-0 h-1 bg-[#214B38]"></div>

                <p class="mb-4 text-[13px] font-bold text-[#455B49]">
                    Total Jabatan
                </p>

                <h3 class="mb-2 text-[34px] font-extrabold leading-tight tracking-tight text-[#214B38]">
                    {{ number_format($totalJabatan, 0, ',', '.') }}
                </h3>

                <p class="text-xs leading-relaxed text-[#66766A]">
                    Jabatan yang tersedia
                </p>

            </div>

            {{-- TOTAL SKILL --}}
            <div class="relative min-w-0 overflow-hidden rounded-xl border border-[#F0E4AF] bg-[#FDF7DF] px-6 py-5">

                <div class="absolute inset-x-0 top-0 h-1 bg-[#E8C94E]"></div>

                <p class="mb-4 text-[13px] font-bold text-[#455B49]">
                    Total Skill
                </p>

                <h3 class="mb-2 text-[34px] font-extrabold leading-tight tracking-tight text-[#214B38]">
                    {{ number_format($totalSkill, 0, ',', '.') }}
                </h3>

                <p class="text-xs leading-relaxed text-[#66766A]">
                    Kompetensi yang tercatat
                </p>

            </div>

            {{-- ASSESSMENT AKTIF --}}
            <div class="relative min-w-0 overflow-hidden rounded-xl border border-[#DFE4D7] bg-[#F5F6EF] px-6 py-5">

                <div class="absolute inset-x-0 top-0 h-1 bg-[#438452]"></div>

                <p class="mb-4 text-[13px] font-bold text-[#455B49]">
                    Assessment Aktif
                </p>

                <h3 class="mb-2 text-[34px] font-extrabold leading-tight tracking-tight text-[#214B38]">
                    {{ number_format($assessmentAktif, 0, ',', '.') }}
                </h3>

                <p class="text-xs leading-relaxed text-[#66766A]">
                    Assessment berstatus aktif
                </p>

            </div>

        </div>

    </section>

    {{-- ======================================
         MONITORING DAN EVALUASI
    ====================================== --}}
    <section>

        <div class="mb-4 border-l-4 border-[#438452] pl-3.5">
            <h2 class="text-[17px] font-bold text-[#214B38]">
                Monitoring & Evaluasi
            </h2>

            <p class="mt-1 text-[13px] text-[#6B756D]">
                Ringkasan hasil assessment dan pengajuan karyawan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[1.3fr_1fr]">

            {{-- HASIL ASSESSMENT --}}
            <div class="min-w-0 overflow-hidden rounded-xl border border-[#DDE5DC] bg-white">

                <div class="border-b border-[#DDE5DC] bg-[#F5F6EF] px-5 py-4 sm:px-6">

                    <h3 class="text-[15px] font-bold text-[#214B38]">
                        Hasil Assessment Karyawan
                    </h3>

                    <p class="mt-1 text-[12.5px] leading-relaxed text-[#657367]">
                        Perbandingan karyawan lulus dengan total karyawan terdaftar.
                    </p>

                </div>

                <div class="p-5 sm:p-6">

                    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

                        <div>
                            <p class="mb-2 text-[13px] text-[#6B756D]">
                                Karyawan Lulus Assessment
                            </p>

                            <h4 class="text-[32px] font-extrabold leading-tight text-[#214B38]">
                                {{ number_format($persentaseLulus, 1, ',', '.') }}%
                            </h4>
                        </div>

                        <p class="text-[13px] font-bold text-[#438452] sm:text-right">
                            {{ number_format($karyawanLulus, 0, ',', '.') }}
                            dari
                            {{ number_format($totalKaryawan, 0, ',', '.') }}
                            karyawan
                        </p>

                    </div>

                    {{-- PROGRESS --}}
                    <div
                        class="h-[11px] w-full overflow-hidden rounded-full bg-[#E6EDE4]"
                        role="progressbar"
                        aria-label="Persentase karyawan lulus assessment"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ $persentaseLulus }}"
                    >
                        <div
                            class="h-full rounded-full bg-[#438452]"
                            style="width: {{ $persentaseLulus }}%;"
                        ></div>
                    </div>

                    <p class="mt-3 text-xs leading-relaxed text-[#6B756D]">
                        Persentase berdasarkan jumlah karyawan yang tercatat lulus assessment.
                    </p>

                    {{-- RINGKASAN TAMBAHAN --}}
                    <div class="mt-6 grid grid-cols-2 gap-3 border-t border-[#E5E9E3] pt-5 sm:gap-4">

                        <div class="rounded-lg border border-[#D5E4D3] bg-[#EDF5EC] p-4">

                            <p class="mb-2 text-xs text-[#607165]">
                                Karyawan Lulus
                            </p>

                            <h4 class="text-[23px] font-extrabold text-[#214B38]">
                                {{ number_format($karyawanLulus, 0, ',', '.') }}
                            </h4>

                        </div>

                        <div class="rounded-lg border border-[#E1E4D8] bg-[#F5F6EF] p-4">

                            <p class="mb-2 text-xs text-[#607165]">
                                Total Departemen
                            </p>

                            <h4 class="text-[23px] font-extrabold text-[#214B38]">
                                {{ number_format($totalDepartemen, 0, ',', '.') }}
                            </h4>

                        </div>

                    </div>

                </div>
            </div>

            {{-- PENGAJUAN MENUNGGU --}}
            <div class="flex min-w-0 flex-col overflow-hidden rounded-xl border border-[#EADB99] bg-[#FFFDF4]">

                <div class="border-b border-[#EADB99] bg-[#F9EFC4] px-5 py-4 sm:px-6">

                    <h3 class="text-[15px] font-bold text-[#635018]">
                        Pengajuan Menunggu Verifikasi
                    </h3>

                    <p class="mt-1 text-[12.5px] text-[#78692E]">
                        Pengajuan yang memerlukan tindak lanjut HRD.
                    </p>

                </div>

                <div class="flex flex-1 flex-col p-5 sm:p-6">

                    <div>
                        <p class="mb-3 text-[13px] font-semibold text-[#7D703B]">
                            Jumlah Pengajuan Menunggu
                        </p>

                        <div class="flex flex-wrap items-baseline gap-2">

                            <h4 class="text-[40px] font-extrabold leading-tight text-[#8B7026]">
                                {{ number_format($pengajuanMenunggu, 0, ',', '.') }}
                            </h4>

                            <span class="text-[13px] text-[#857A53]">
                                pengajuan
                            </span>

                        </div>

                        <p class="mt-4 text-[13px] leading-7 text-[#76705D]">
                            Pengajuan yang masih memerlukan pemeriksaan
                            atau keputusan lebih lanjut dari tim HRD.
                        </p>
                    </div>

                    <div class="mt-auto border-t border-[#E9DFBA] pt-5">

                        <a
                            href="{{ route('hrd.peningkatan-skill.index') }}"
                            class="inline-flex items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-5 py-2.5 text-[13px] font-bold text-white no-underline transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] hover:text-white"
                        >
                            Lihat Pengajuan
                        </a>

                    </div>

                </div>
            </div>

        </div>

    </section>

    {{-- ======================================
         AKSES CEPAT
    ====================================== --}}
    <section>

        <div class="mb-4 border-l-4 border-[#438452] pl-3.5">

            <h2 class="text-[17px] font-bold text-[#214B38]">
                Akses Cepat
            </h2>

            <p class="mt-1 text-[13px] text-[#6B756D]">
                Navigasi ke fitur manajemen utama.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- JABATAN --}}
            <a
                href="{{ route('hrd.jabatan.index') }}"
                class="flex min-w-0 items-center justify-between gap-4 rounded-lg border border-[#DDE5DC] border-l-4 border-l-[#438452] bg-white px-5 py-[19px] no-underline transition-colors duration-200 hover:border-[#BDD3BD] hover:bg-[#F5F6EF]"
            >

                <div class="min-w-0">
                    <h3 class="mb-1.5 text-sm font-bold text-[#214B38]">
                        Manajemen Jabatan
                    </h3>

                    <p class="text-xs leading-relaxed text-[#6B756D]">
                        Kelola struktur dan level jabatan.
                    </p>
                </div>

                <span class="shrink-0 text-xl font-bold text-[#438452]">
                    &rarr;
                </span>

            </a>

            {{-- SKILL --}}
            <a
                href="{{ route('hrd.skill.index') }}"
                class="flex min-w-0 items-center justify-between gap-4 rounded-lg border border-[#DDE5DC] border-l-4 border-l-[#214B38] bg-white px-5 py-[19px] no-underline transition-colors duration-200 hover:border-[#BDD3BD] hover:bg-[#F5F6EF]"
            >

                <div class="min-w-0">
                    <h3 class="mb-1.5 text-sm font-bold text-[#214B38]">
                        Manajemen Skill
                    </h3>

                    <p class="text-xs leading-relaxed text-[#6B756D]">
                        Kelola kompetensi karyawan.
                    </p>
                </div>

                <span class="shrink-0 text-xl font-bold text-[#438452]">
                    &rarr;
                </span>

            </a>

            {{-- PENINGKATAN SKILL --}}
            <a
                href="{{ route('hrd.peningkatan-skill.index') }}"
                class="flex min-w-0 items-center justify-between gap-4 rounded-lg border border-[#DDE5DC] border-l-4 border-l-[#E8C94E] bg-white px-5 py-[19px] no-underline transition-colors duration-200 hover:border-[#BDD3BD] hover:bg-[#F5F6EF]"
            >

                <div class="min-w-0">
                    <h3 class="mb-1.5 text-sm font-bold text-[#214B38]">
                        Peningkatan Skill
                    </h3>

                    <p class="text-xs leading-relaxed text-[#6B756D]">
                        Kelola pengajuan peningkatan skill.
                    </p>
                </div>

                <span class="shrink-0 text-xl font-bold text-[#438452]">
                    &rarr;
                </span>

            </a>

        </div>

    </section>

    {{-- ======================================
         ASSESSMENT TERBARU
    ====================================== --}}
    <section>

        <div class="overflow-hidden rounded-xl border border-[#DDE5DC] bg-white">

            <div class="border-b border-[#DDE5DC] bg-[#F5F6EF] px-5 py-4 sm:px-6">

                <h3 class="text-[15px] font-bold text-[#214B38]">
                    Assessment Terbaru
                </h3>

                <p class="mt-1 text-[12.5px] text-[#657367]">
                    Daftar assessment terbaru yang tercatat dalam sistem.
                </p>

            </div>

            <div class="w-full overflow-x-auto">

                <table class="w-full min-w-[830px] border-collapse text-left">

                    <thead>
                        <tr class="border-b border-[#DDE5DC] bg-[#F5F8F3]">

                            <th class="whitespace-nowrap px-[18px] py-3.5 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Nama Assessment
                            </th>

                            <th class="whitespace-nowrap px-[18px] py-3.5 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Jabatan
                            </th>

                            <th class="whitespace-nowrap px-[18px] py-3.5 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Bank Soal
                            </th>

                            <th class="whitespace-nowrap px-[18px] py-3.5 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Standar Nilai
                            </th>

                            <th class="whitespace-nowrap px-[18px] py-3.5 text-[12.5px] font-bold uppercase tracking-wide text-[#214B38]">
                                Status
                            </th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E7ECE6]">

                        @forelse($assessmentTerbaru as $assessment)

                            <tr class="even:bg-[#FCFDFB] transition-colors hover:bg-[#F0F6EF]">

                                <td class="px-[18px] py-4 text-[13.5px] leading-relaxed">
                                    <span class="font-bold text-[#214B38]">
                                        {{ $assessment->nama_assessment }}
                                    </span>
                                </td>

                                <td class="px-[18px] py-4 text-[13.5px] leading-relaxed text-[#374151]">
                                    {{ $assessment->jabatan?->nama_jabatan ?? '-' }}
                                </td>

                                <td class="px-[18px] py-4 text-[13.5px] leading-relaxed text-[#374151]">
                                    {{ $assessment->soalUpload?->nama_file_tampilan ?? '-' }}
                                </td>

                                <td class="px-[18px] py-4 text-[13.5px] font-semibold text-[#374151]">
                                    {{ number_format($assessment->standar_nilai, 0) }}
                                </td>

                                <td class="px-[18px] py-4">

                                    @if($assessment->status === 'aktif')

                                        <span class="inline-flex whitespace-nowrap rounded-md border border-[#C7DEC9] bg-[#E9F3E7] px-3 py-1 text-xs font-bold text-[#214B38]">
                                            Aktif
                                        </span>

                                    @elseif($assessment->status === 'draft')

                                        <span class="inline-flex whitespace-nowrap rounded-md border border-[#DFE4DB] bg-[#F1F2ED] px-3 py-1 text-xs font-bold text-[#606A61]">
                                            Draft
                                        </span>

                                    @elseif($assessment->status === 'selesai')

                                        <span class="inline-flex whitespace-nowrap rounded-md border border-[#E9DA94] bg-[#FBF3CF] px-3 py-1 text-xs font-bold text-[#82671F]">
                                            Selesai
                                        </span>

                                    @else

                                        <span class="inline-flex whitespace-nowrap rounded-md border border-[#FECACA] bg-[#FEF2F2] px-3 py-1 text-xs font-bold text-[#991B1B]">
                                            Dibatalkan
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="5"
                                    class="px-5 py-10 text-center text-sm text-[#6B756D]"
                                >
                                    Belum ada data assessment.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</div>

@endsection
