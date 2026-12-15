@extends('layouts.hrd')

@section('title', 'Tambah Assessment')
@section('page_title', 'Tambah Assessment')
@section('page_description', 'Membuat assessment baru, mengatur komposisi soal, standar nilai, jadwal, dan peserta ujian karyawan.')

@section('content')

@php
    $inputClass = 'box-border w-full min-w-0 rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-3 text-[14.5px] text-[#111827] outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:ring-0';

    $labelClass = 'mb-2 block text-[14px] font-semibold text-[#374151]';

    $sectionClass = 'relative mb-5 rounded-lg bg-[#EDF2EE] py-3.5 pl-5 pr-4 text-[16px] font-bold text-[#2C4A3E]';
@endphp

<div id="createAssessmentPage" class="box-border w-full min-w-0 max-w-none">

    {{-- ==========================================
         INFORMASI SUMBER ASSESSMENT
    ========================================== --}}

    @if ($sumber?->exists)

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-[#D8E0DA] bg-[#F4F6F4] px-5 py-4">

            <p class="text-sm leading-relaxed text-[#4B5563]">
                Data awal diambil dari assessment
                <strong class="text-[#2C4A3E]">
                    {{ $sumber->nama_assessment }}
                </strong>.
                Sesuaikan informasi dan jadwal sebelum menyimpan.
            </p>

            <a
                href="{{ route('hrd.assessment.create') }}"
                class="text-sm font-semibold text-[#2C4A3E] underline hover:text-[#4A7C59]"
            >
                Mulai dari formulir kosong
            </a>

        </div>

    @endif

    {{-- ==========================================
         PESAN VALIDASI
    ========================================== --}}

    @if ($errors->any())

        <div class="mb-5 rounded-lg border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-5 py-4 text-sm text-[#991B1B]">

            <strong>Terjadi kesalahan:</strong>

            <ul class="ml-5 mt-2 list-disc space-y-1">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    {{-- ==========================================
         FORM TAMBAH ASSESSMENT
    ========================================== --}}

    <form
        method="POST"
        action="{{ route('hrd.assessment.store') }}"
        class="w-full min-w-0 space-y-5"
    >

        @csrf

        @if ($sumber?->exists)

            <input
                type="hidden"
                name="sumber_id"
                value="{{ $sumber->id }}"
            >

        @endif

        {{-- ==========================================
             INFORMASI ASSESSMENT
        ========================================== --}}

        <div class="w-full rounded-xl border border-[#D8E0DA] bg-white p-5 lg:p-6">

            <h2 class="{{ $sectionClass }}">

                <span class="absolute bottom-2 left-0 top-2 w-1 rounded-full bg-[#4A7C59]"></span>

                Informasi Assessment

            </h2>

            <div class="grid grid-cols-1 gap-x-5 gap-y-5 md:grid-cols-2 xl:grid-cols-3">

                {{-- NAMA ASSESSMENT --}}

                <div>

                    <label
                        for="nama_assessment"
                        class="{{ $labelClass }}"
                    >
                        Nama Assessment
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_assessment"
                        name="nama_assessment"
                        value="{{ old('nama_assessment', $sumber?->nama_assessment) }}"
                        placeholder="Masukkan nama assessment"
                        required
                        class="{{ $inputClass }}"
                    >

                </div>

                {{-- DEPARTEMEN --}}

                <div>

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
                        required
                        class="{{ $inputClass }}"
                    >

                        <option value="">
                            Pilih Departemen
                        </option>

                        @foreach ($departemens as $departemen)

                            <option
                                value="{{ $departemen->id }}"
                                @selected(old('departemen_id', $sumber?->departemen_id) == $departemen->id)
                            >
                                {{ $departemen->nama_departemen }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- JENIS ASSESSMENT --}}

                <div>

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
                        required
                        class="{{ $inputClass }}"
                    >

                        <option value="">
                            Pilih Jenis Assessment
                        </option>

                        @foreach ($jenisAssessments ?? \App\Models\Assessment::jenisAssessmentOptions() as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected(old('jenis_assessment', $sumber?->jenis_assessment) === $value)
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- JABATAN TUJUAN --}}

                <div>

                    <label
                        for="jabatan_id"
                        class="{{ $labelClass }}"
                    >
                        Jabatan Tujuan
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="jabatan_id"
                        name="jabatan_id"
                        required
                        class="{{ $inputClass }}"
                    >

                        <option value="">
                            Pilih Jabatan
                        </option>

                        @foreach ($jabatans as $jabatan)

                            <option
                                value="{{ $jabatan->id }}"
                                @selected(old('jabatan_id', $sumber?->jabatan_id) == $jabatan->id)
                            >

                                {{ $jabatan->nama_jabatan }}

                                @if ($jabatan->tipe_jabatan === 'struktural')
                                    (Kenaikan Jabatan)
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- STANDAR NILAI --}}

                <div>

                    <label
                        for="standar_nilai"
                        class="{{ $labelClass }}"
                    >
                        Standar Nilai Kelulusan
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="standar_nilai"
                        name="standar_nilai"
                        value="{{ old('standar_nilai', $sumber?->standar_nilai) }}"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                        placeholder="Contoh: 80"
                        class="{{ $inputClass }}"
                    >

                </div>

                {{-- DURASI --}}

                <div>

                    <label
                        for="durasi"
                        class="{{ $labelClass }}"
                    >
                        Durasi Ujian (Menit)
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="durasi"
                        name="durasi"
                        value="{{ old('durasi', $sumber?->durasi ?? 60) }}"
                        min="1"
                        required
                        class="{{ $inputClass }}"
                    >

                </div>

                {{-- TANGGAL MULAI --}}

                <div>

                    <label
                        for="tanggal_mulai"
                        class="{{ $labelClass }}"
                    >
                        Tanggal Mulai
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ old('tanggal_mulai', $sumber?->tanggal_mulai?->format('Y-m-d\TH:i')) }}"
                        required
                        class="{{ $inputClass }}"
                    >

                </div>

                {{-- TANGGAL SELESAI --}}

                <div>

                    <label
                        for="tanggal_selesai"
                        class="{{ $labelClass }}"
                    >
                        Tanggal Selesai
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        value="{{ old('tanggal_selesai', $sumber?->tanggal_selesai?->format('Y-m-d\TH:i')) }}"
                        required
                        class="{{ $inputClass }}"
                    >

                </div>

            </div>

        </div>

        {{-- ==========================================
             KONFIGURASI SOAL
        ========================================== --}}

        <div class="w-full rounded-xl border border-[#D8E0DA] bg-white p-5 lg:p-6">

            <h2 class="{{ $sectionClass }}">

                <span class="absolute bottom-2 left-0 top-2 w-1 rounded-full bg-[#4A7C59]"></span>

                Konfigurasi Soal

            </h2>

            <p class="mb-5 text-sm leading-relaxed text-[#6B7280]">

                Pilih kategori soal dan bank soal, kemudian tentukan
                jumlah soal berdasarkan tipe jawaban yang akan digunakan
                dalam assessment.

            </p>

            {{-- PILIH KATEGORI SOAL --}}

            <div class="flex flex-col items-end gap-3 sm:flex-row">

                <div class="w-full flex-1">

                    <label
                        for="pilihan-soal"
                        class="{{ $labelClass }}"
                    >
                        Kategori Soal
                    </label>

                    <select
                        id="pilihan-soal"
                        class="{{ $inputClass }}"
                    >

                        <option value="">
                            Pilih Peraturan Perusahaan, K3, atau SOP
                        </option>

                    </select>

                </div>

                <button
                    type="button"
                    id="tambah-soal"
                    disabled
                    class="inline-flex w-full shrink-0 items-center justify-center rounded-lg border border-[#4A7C59] bg-[#4A7C59] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#3B6649] disabled:cursor-not-allowed disabled:border-gray-300 disabled:bg-gray-300 sm:w-auto"
                >
                    Tambahkan
                </button>

            </div>

            {{-- INFORMASI BANK SOAL --}}

            <p
                id="bank-soal-info"
                class="mt-3 text-sm text-[#6B7280]"
            ></p>

            {{-- PILIH BANK SOAL --}}

            <div
                id="bank-soal-container"
                class="mt-5 grid w-full grid-cols-1 gap-4 md:grid-cols-2"
            ></div>

            {{-- KONFIGURASI SETIAP KATEGORI --}}

            <div
                id="konfigurasi-soal-container"
                class="mt-5 grid w-full grid-cols-1 gap-5"
            >

                <p class="text-sm text-[#6B7280]">
                    Belum ada kategori soal yang ditambahkan.
                </p>

            </div>

            {{-- ==========================================
                 RINGKASAN JUMLAH SOAL
            ========================================== --}}

            <div class="mt-6 rounded-xl border border-[#D8E0DA] bg-white p-5">

                <h3 class="{{ $sectionClass }}">

                    <span class="absolute bottom-2 left-0 top-2 w-1 rounded-full bg-[#4A7C59]"></span>

                    Ringkasan Jumlah Soal

                </h3>

                <div
                    aria-live="polite"
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4"
                >

                    {{-- TOTAL PILIHAN GANDA --}}

                    <div class="rounded-lg border border-[#D8E0DA] bg-[#F7F9F7] p-5">

                        <p class="mb-3 text-sm font-medium text-[#4B5563]">
                            Pilihan Ganda / Pilihan Tunggal
                        </p>

                        <div class="flex items-baseline gap-2">

                            <span
                                id="total_pilihan_ganda"
                                class="text-3xl font-bold text-[#2C4A3E]"
                            >
                                0
                            </span>

                            <span class="text-sm text-[#6B7280]">
                                Soal
                            </span>

                        </div>

                    </div>

                    {{-- TOTAL MULTI JAWABAN --}}

                    <div class="rounded-lg border border-[#D8E0DA] bg-[#F7F9F7] p-5">

                        <p class="mb-3 text-sm font-medium text-[#4B5563]">
                            Multi Jawaban
                        </p>

                        <div class="flex items-baseline gap-2">

                            <span
                                id="total_multi_jawaban"
                                class="text-3xl font-bold text-[#2C4A3E]"
                            >
                                0
                            </span>

                            <span class="text-sm text-[#6B7280]">
                                Soal
                            </span>

                        </div>

                    </div>

                    {{-- TOTAL BENAR SALAH --}}

                    <div class="rounded-lg border border-[#D8E0DA] bg-[#F7F9F7] p-5">

                        <p class="mb-3 text-sm font-medium text-[#4B5563]">
                            Benar / Salah
                        </p>

                        <div class="flex items-baseline gap-2">

                            <span
                                id="total_benar_salah"
                                class="text-3xl font-bold text-[#2C4A3E]"
                            >
                                0
                            </span>

                            <span class="text-sm text-[#6B7280]">
                                Soal
                            </span>

                        </div>

                    </div>

                    {{-- TOTAL KESELURUHAN --}}

                    <div class="rounded-lg border border-[#2C4A3E] bg-[#2C4A3E] p-5">

                        <p class="mb-3 text-sm font-semibold text-white">
                            Total Keseluruhan Soal
                        </p>

                        <div class="flex items-baseline gap-2">

                            <span
                                id="total_keseluruhan_soal"
                                class="text-3xl font-bold text-white"
                            >
                                0
                            </span>

                            <span class="text-sm text-[#D8E0DA]">
                                Soal
                            </span>

                        </div>

                    </div>

                </div>

                <p class="mt-4 text-sm text-[#6B7280]">
                    Jumlah soal dihitung secara otomatis dari seluruh
                    kategori soal yang dikonfigurasi.
                </p>

            </div>

        </div>

        {{-- ==========================================
             PESERTA ASSESSMENT
        ========================================== --}}

        <div class="w-full rounded-xl border border-[#D8E0DA] bg-white p-5 lg:p-6">

            <h2 class="{{ $sectionClass }}">

                <span class="absolute bottom-2 left-0 top-2 w-1 rounded-full bg-[#4A7C59]"></span>

                Peserta Assessment

            </h2>

            <p
                id="peserta-info"
                class="mb-5 text-sm leading-relaxed text-[#6B7280]"
            >
                Pilih departemen, jenis assessment, dan jabatan tujuan
                untuk melihat peserta yang sesuai.
            </p>

            <div class="w-full overflow-x-auto rounded-lg border border-[#D8E0DA]">

                <table class="w-full min-w-[700px] border-collapse text-sm">

                    <thead class="bg-[#EDF2EE] text-[#2C4A3E]">

                        <tr>

                            <th class="px-5 py-4 text-left font-bold">
                                ID Card
                            </th>

                            <th class="px-5 py-4 text-left font-bold">
                                Nama Karyawan
                            </th>

                            <th class="px-5 py-4 text-left font-bold">
                                Departemen
                            </th>

                            <th class="px-5 py-4 text-left font-bold">
                                Jabatan Saat Ini
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#E5E7EB]">

                        @foreach ($karyawans as $karyawan)

                            <tr
                                data-karyawan-row
                                data-rencana="{{ $karyawan->rencanaAssessments->map(fn ($r) => $r->departemen_tujuan_id . '|' . $r->jabatan_tujuan_id . '|' . $r->jenis_assessment)->implode(',') }}"
                                data-jabatan-id="{{ $karyawan->jabatan_id }}"
                                data-crew="{{ $karyawan->jabatan?->isCrew() ? '1' : '0' }}"
                                data-jabatan-base="{{ $karyawan->jabatan?->namaDasar() ?? '' }}"
                                data-departemen-id="{{ $karyawan->departemen_id }}"
                                data-jabatan-nama="{{ $karyawan->jabatan?->nama_jabatan ?? '' }}"
                                data-jabatan-level="{{ $karyawan->jabatan?->level_jabatan ?? '' }}"
                                data-jabatan-jenis="{{ $karyawan->jabatan?->tipe_jabatan ?? '' }}"
                                data-jabatan-urutan-struktural="{{ $karyawan->jabatan?->urutan_struktural ?? '' }}"
                                class="text-[#374151] hover:bg-[#F7F9F7]"
                                hidden
                            >

                                <td class="px-5 py-4">
                                    {{ $karyawan->nik }}
                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    {{ $karyawan->nama }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $karyawan->departemen?->nama_departemen ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $karyawan->jabatan?->nama_jabatan ?? '-' }}
                                </td>

                            </tr>

                        @endforeach

                        <tr id="peserta-kosong">

                            <td
                                colspan="4"
                                class="px-5 py-8 text-center text-[#6B7280]"
                            >
                                Belum ada peserta yang sesuai.
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        {{-- ==========================================
             TOMBOL AKSI
        ========================================== --}}

        <div class="flex w-full flex-col-reverse items-stretch justify-end gap-3 rounded-xl border border-[#D8E0DA] bg-white px-5 py-4 sm:flex-row sm:items-center">

            <a
                href="{{ route('hrd.assessment.index') }}"
                class="inline-flex min-w-[110px] items-center justify-center rounded-lg border border-[#DC2626] bg-white px-6 py-3 text-sm font-semibold text-[#DC2626] no-underline transition-colors hover:bg-[#DC2626] hover:text-white"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex min-w-[180px] items-center justify-center rounded-lg border border-[#4A7C59] bg-[#4A7C59] px-6 py-3 text-sm font-semibold text-white transition-colors hover:border-[#3B6649] hover:bg-[#3B6649]"
            >
                Simpan Assessment
            </button>

        </div>

    </form>

</div>

{{-- ==========================================
     JAVASCRIPT ASSESSMENT
========================================== --}}

<script>

(function () {

    // ==========================================
    // DATA DARI CONTROLLER
    // ==========================================

    const bankSoals = {{ \Illuminate\Support\Js::from($bankSoals) }};

    const jabatanBankSoals = {{ \Illuminate\Support\Js::from($jabatanBankSoals) }};

    const tipeSoals = {{ \Illuminate\Support\Js::from($tipeSoals) }};

    const konfigurasiLama = {{ \Illuminate\Support\Js::from(old('konfigurasi', session()->hasOldInput() ? [] : $konfigurasiAwal)) }};

    const bankLama = {{ \Illuminate\Support\Js::from(old('bank_uploads', session()->hasOldInput() ? [] : $bankAwal)) }};

    const departmentJobs = {{ \Illuminate\Support\Js::from($departemens->mapWithKeys(fn ($d) => [$d->id => $d->jabatans->modelKeys()])) }};

    // ==========================================
    // ELEMENT FORM
    // ==========================================

    const departemenSelect = document.getElementById('departemen_id');

    const jabatanSelect = document.getElementById('jabatan_id');

    const jenisSelect = document.getElementById('jenis_assessment');

    const pilihanSoalSelect = document.getElementById('pilihan-soal');

    const tambahSoalButton = document.getElementById('tambah-soal');

    const bankContainer = document.getElementById('bank-soal-container');

    const konfigurasiContainer = document.getElementById('konfigurasi-soal-container');

    const bankSoalInfo = document.getElementById('bank-soal-info');

    const pesertaInfo = document.getElementById('peserta-info');

    const pesertaKosong = document.getElementById('peserta-kosong');

    // ==========================================
    // DATA KONFIGURASI
    // ==========================================

    const bankSumberTerpilih = new Map(

        Object.entries(bankLama ?? {}).map(

            ([level, bankId]) => [
                String(level),
                String(bankId)
            ]

        )

    );

    const pilihanDitambahkan = [];

    // ==========================================
    // MEMUAT KONFIGURASI ASSESSMENT LAMA
    // ==========================================

    (Array.isArray(konfigurasiLama) ? konfigurasiLama : [])
        .forEach((konfigurasi) => {

            const level = Number(konfigurasi.level_soal);

            const tipeProsedur = konfigurasi.tipe_prosedur;

            const key = `${level}|${tipeProsedur}`;

            let pilihan = pilihanDitambahkan.find(

                (item) => item.key === key

            );

            if (!pilihan) {

                pilihan = {

                    level,

                    tipeProsedur,

                    key,

                    jumlahSoal: {}

                };

                pilihanDitambahkan.push(pilihan);

            }

            pilihan.jumlahSoal[konfigurasi.tipe_soal] =
                Number(konfigurasi.jumlah_soal);

        });

    // ==========================================
    // MENGHITUNG TOTAL JUMLAH SOAL
    // ==========================================

    function hitungTotalSoal() {

        let totalPilihanGanda = 0;

        let totalMultiJawaban = 0;

        let totalBenarSalah = 0;

        function jumlahValid(value) {

            const jumlah = Number(value);

            return Number.isInteger(jumlah) && jumlah >= 0
                ? jumlah
                : 0;

        }

        pilihanDitambahkan.forEach((item) => {

            totalPilihanGanda +=
                jumlahValid(item.jumlahSoal.pilihan_ganda) +
                jumlahValid(item.jumlahSoal.pilihan_tunggal);

            totalMultiJawaban +=
                jumlahValid(item.jumlahSoal.multi_jawaban);

            totalBenarSalah +=
                jumlahValid(item.jumlahSoal.benar_salah);

        });

        const totalKeseluruhan =
            totalPilihanGanda +
            totalMultiJawaban +
            totalBenarSalah;

        document.getElementById(
            'total_pilihan_ganda'
        ).textContent = totalPilihanGanda;

        document.getElementById(
            'total_multi_jawaban'
        ).textContent = totalMultiJawaban;

        document.getElementById(
            'total_benar_salah'
        ).textContent = totalBenarSalah;

        document.getElementById(
            'total_keseluruhan_soal'
        ).textContent = totalKeseluruhan;

    }

    // ==========================================
    // VALIDASI JABATAN TUJUAN
    // ==========================================

    function targetAllowed(job) {

        if (!job) {
            return false;
        }

        const kind = jenisSelect.value;

        if (kind === 'kenaikan_jabatan') {

            return job.jenis === 'struktural'
                && job.urutan_struktural >= 1
                && job.urutan_struktural <= 6;

        }

        if (job.jenis !== 'operasional' || job.level > 5) {

            return false;

        }

        if (kind === 'pemindahan_jabatan') {

            return job.level >= 1;

        }

        if (kind === 'peningkatan_skill') {

            return job.level >= 2;

        }

        return false;

    }

    // ==========================================
    // FILTER JABATAN BERDASARKAN DEPARTEMEN
    // ==========================================

    function filterDepartmentJobs() {

        const allowed = (
            departmentJobs[departemenSelect.value] || []
        ).map(String);

        Array.from(jabatanSelect.options).forEach((option) => {

            if (!option.value) {
                return;
            }

            const job = jabatanBankSoals.find(

                (item) => String(item.id) === option.value

            );

            option.disabled =
                !allowed.includes(option.value)
                || !targetAllowed(job);

            option.hidden = option.disabled;

        });

        if (jabatanSelect.selectedOptions[0]?.disabled) {

            jabatanSelect.value = '';

        }

        jabatanSelect.disabled =
            !departemenSelect.value ||
            !jenisSelect.value;

    }

    // ==========================================
    // NORMALISASI NAMA JABATAN
    // ==========================================

    function normalizeBase(value) {

        return String(value ?? '')
            .trim()
            .replace(/\s+/g, ' ')
            .toLowerCase();

    }

    // ==========================================
    // VALIDASI JABATAN AWAL KARYAWAN
    // ==========================================

    function validOrigin(row, target) {

        const kind = jenisSelect.value;

        const crew = row.dataset.crew === '1';

        const level = Number(row.dataset.jabatanLevel);

        const type = row.dataset.jabatanJenis;

        const operational =
            !crew &&
            type === 'operasional' &&
            level >= 1 &&
            level <= 5;

        const sameBase =
            normalizeBase(row.dataset.jabatanBase) ===
            normalizeBase(target.nama_dasar);

        if (row.dataset.jabatanId === String(target.id)) {

            return false;

        }

        // PEMINDAHAN JABATAN

        if (kind === 'pemindahan_jabatan') {

            return crew

                ? target.level === 1

                : operational
                    && !sameBase
                    && (
                        target.level === level ||
                        target.level === 1
                    );

        }

        // PENINGKATAN SKILL

        if (kind === 'peningkatan_skill') {

            return operational
                && sameBase
                && target.level === level + 1;

        }

        // KENAIKAN JABATAN

        if (kind === 'kenaikan_jabatan') {

            const order = Number(
                row.dataset.jabatanUrutanStruktural
            );

            return !crew && (

                (
                    type === 'operasional'
                    && target.urutan_struktural === 1
                )

                ||

                (
                    type === 'struktural'
                    && order >= 1
                    && order < 6
                    && target.urutan_struktural === order + 1
                )

            );

        }

        return false;

    }

    // ==========================================
    // FILTER PESERTA ASSESSMENT
    // ==========================================

    function updateDepartmentParticipants() {

        filterDepartmentJobs();

        const dep = departemenSelect.value;

        const target = jabatanBankSoals.find(

            (job) => String(job.id) === jabatanSelect.value

        );

        const allowed = (
            departmentJobs[dep] || []
        ).map(String);

        const key =
            `${dep}|${jabatanSelect.value}|${jenisSelect.value}`;

        let count = 0;

        document.querySelectorAll('[data-karyawan-row]')
            .forEach((row) => {

                const eligible = Boolean(

                    dep &&
                    target &&
                    jenisSelect.value &&
                    row.dataset.departemenId === dep &&
                    allowed.includes(row.dataset.jabatanId) &&
                    row.dataset.rencana.split(',').includes(key) &&
                    validOrigin(row, target)

                );

                row.hidden = !eligible;

                if (eligible) {

                    count++;

                }

            });

        pesertaKosong.hidden = count > 0;

        if (!target || !dep || !jenisSelect.value) {

            pesertaInfo.textContent =
                'Pilih departemen, jenis assessment, dan jabatan tujuan untuk melihat peserta yang sesuai.';

        } else if (count > 0) {

            pesertaInfo.textContent =
                `${count} karyawan memiliki rencana assessment yang sesuai. Penugasan diverifikasi saat disimpan.`;

        } else {

            pesertaInfo.textContent =
                'Belum ada rencana peserta yang sesuai. Assessment tetap dapat dibuat tanpa peserta.';

        }

    }

    // ==========================================
    // LABEL KATEGORI SOAL
    // ==========================================

    function labelPilihanSoal(level, tipeProsedur) {

        const jabatanTujuan = jabatanBankSoals.find(

            (jabatan) =>
                String(jabatan.id) === jabatanSelect.value

        );

        if (jabatanTujuan?.jenis === 'struktural') {

            return {

                peraturan_perusahaan:
                    'Peraturan Perusahaan',

                keselamatan_kerja:
                    'K3 / Keselamatan Kerja',

                pengoperasian_jabatan:
                    'Prosedur Jabatan'

            }[tipeProsedur];

        }

        if (tipeProsedur === 'peraturan_perusahaan') {

            return 'Peraturan Perusahaan / SOP Level 1';

        }

        if (tipeProsedur === 'keselamatan_kerja') {

            return 'K3 / Keselamatan Kerja / SOP Level 1';

        }

        return `Prosedur Pengoperasian Jabatan / SOP Level ${level}`;

    }

    // ==========================================
    // MENCARI JABATAN BERDASARKAN LEVEL
    // ==========================================

    function jabatanPadaLevel(jabatanTujuan, level) {

        if (jabatanTujuan.jenis === 'struktural') {

            return level === 1 ? jabatanTujuan : null;

        }

        const allowed = (
            departmentJobs[departemenSelect.value] || []
        ).map(String);

        return jabatanBankSoals.find((jabatan) =>

            jabatan.jenis === 'operasional' &&

            allowed.includes(String(jabatan.id)) &&

            jabatan.nama_dasar === jabatanTujuan.nama_dasar &&

            jabatan.level === level

        );

    }

    function levelDitambahkan(level) {

        return pilihanDitambahkan.some(

            (item) => item.level === level

        );

    }

    // ==========================================
    // MENAMPILKAN PILIHAN KATEGORI
    // ==========================================

    function renderPilihanSoal() {

        pilihanSoalSelect.replaceChildren();

        const placeholder = document.createElement('option');

        placeholder.value = '';

        placeholder.textContent =
            'Pilih Peraturan Perusahaan, K3, atau SOP';

        pilihanSoalSelect.append(placeholder);

        const jabatanTujuan = jabatanBankSoals.find(

            (jabatan) =>
                String(jabatan.id) === jabatanSelect.value

        );

        const siapPilih = Boolean(

            jabatanTujuan && departemenSelect.value

        );

        if (siapPilih) {

            for (
                let level = 1;
                level <= jabatanTujuan.level;
                level++
            ) {

                if (!jabatanPadaLevel(jabatanTujuan, level)) {

                    continue;

                }

                const tipeProsedurLevel = level === 1

                    ? [

                        'peraturan_perusahaan',

                        'keselamatan_kerja',

                        'pengoperasian_jabatan'

                    ]

                    : ['pengoperasian_jabatan'];

                tipeProsedurLevel.forEach((tipeProsedur) => {

                    const key = `${level}|${tipeProsedur}`;

                    if (pilihanDitambahkan.some(

                        (item) => item.key === key

                    )) {

                        return;

                    }

                    const option = document.createElement('option');

                    option.value = key;

                    option.textContent = labelPilihanSoal(
                        level,
                        tipeProsedur
                    );

                    pilihanSoalSelect.append(option);

                });

            }

        }

        pilihanSoalSelect.disabled =
            !siapPilih ||
            pilihanSoalSelect.options.length === 1;

        tambahSoalButton.disabled =
            pilihanSoalSelect.disabled ||
            !pilihanSoalSelect.value;

    }

    // ==========================================
    // MENAMPILKAN BANK SOAL
    // ==========================================

    function renderBankSoal() {

        bankContainer.replaceChildren();

        const levels = [

            ...new Set(

                pilihanDitambahkan.map((item) => item.level)

            )

        ].sort((a, b) => a - b);

        const jabatanTujuan = jabatanBankSoals.find(

            (jabatan) =>
                String(jabatan.id) === jabatanSelect.value

        );

        if (levels.length === 0) {

            bankSoalInfo.textContent = '';

            renderKonfigurasiSoal();

            return;

        }

        const bankPerLevel = new Map();

        levels.forEach((level) => {

            const jabatanLevel = jabatanTujuan

                ? jabatanPadaLevel(jabatanTujuan, level)

                : null;

            const bankTersedia = bankSoals.filter((bank) =>

                jabatanLevel &&

                bank.jabatan_id === jabatanLevel.id &&

                String(bank.departemen_id) ===
                    departemenSelect.value

            );

            const field = document.createElement('div');

            field.className =
                'min-w-0 rounded-lg border border-[#D8E0DA] bg-[#F7F9F7] p-4';

            const label = document.createElement('label');

            label.htmlFor = `bank-upload-${level}`;

            label.className =
                'mb-2 block text-sm font-semibold text-[#374151]';

            label.textContent =
                jabatanTujuan?.jenis === 'struktural'

                    ? `Bank Soal Jabatan — ${jabatanLevel ? jabatanLevel.nama : ''}`

                    : `Bank Soal Level ${level}${jabatanLevel ? ` — ${jabatanLevel.nama}` : ''}`;

            const select = document.createElement('select');

            select.id = `bank-upload-${level}`;

            select.name = `bank_uploads[${level}]`;

            select.required = true;

            select.className =
                'w-full min-w-0 rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-3 text-sm outline-none focus:border-[#4A7C59]';

            const placeholder = document.createElement('option');

            placeholder.value = '';

            placeholder.textContent = bankTersedia.length > 0

                ? 'Pilih file bank soal'

                : 'Belum ada bank soal di departemen ini';

            select.append(placeholder);

            bankTersedia.forEach((bank) => {

                const option = document.createElement('option');

                option.value = bank.id;

                option.textContent =
                    `${bank.nama_file} (${bank.jumlah_soal} soal aktif)`;

                option.selected =
                    bankSumberTerpilih.get(String(level)) ===
                    String(bank.id);

                select.append(option);

            });

            field.append(label, select);

            bankContainer.append(field);

            if (select.value) {

                bankPerLevel.set(

                    level,

                    bankSoals.find(
                        (bank) => String(bank.id) === select.value
                    )

                );

            }

            select.addEventListener('change', () => {

                if (select.value) {

                    bankSumberTerpilih.set(
                        String(level),
                        select.value
                    );

                } else {

                    bankSumberTerpilih.delete(String(level));

                }

                renderKonfigurasiSoal();

            });

        });

        const levelTanpaBank = levels.filter(

            (level) => !bankPerLevel.has(level)

        );

        if (jabatanTujuan?.jenis === 'struktural') {

            bankSoalInfo.textContent =
                levelTanpaBank.length === 0

                    ? 'Bank soal jabatan struktural sudah dipilih.'

                    : 'Pilih file bank soal untuk jabatan struktural ini.';

        } else {

            bankSoalInfo.textContent =
                levelTanpaBank.length === 0

                    ? `Bank soal dipilih untuk Level/SOP ${levels.join(', ')}.`

                    : `Pilih file bank soal untuk Level/SOP ${levelTanpaBank.join(', ')}.`;

        }

        renderKonfigurasiSoal();

    }

    // ==========================================
    // MENAMPILKAN KONFIGURASI SOAL
    // ==========================================

    function renderKonfigurasiSoal() {

        konfigurasiContainer.replaceChildren();

        const bankPerLevel = new Map(

            Array.from(

                bankContainer.querySelectorAll(
                    'select[name^="bank_uploads["]'
                )

            ).map((select) => [

                Number(select.name.match(/\[(\d+)\]/)?.[1]),

                bankSoals.find(
                    (bank) => String(bank.id) === select.value
                )

            ]).filter(([, bank]) => Boolean(bank))

        );

        // JIKA BELUM ADA KATEGORI

        if (pilihanDitambahkan.length === 0) {

            const message = document.createElement('p');

            message.className =
                'rounded-lg border border-dashed border-gray-300 p-5 text-center text-sm text-gray-500';

            message.textContent =
                'Belum ada kategori soal yang ditambahkan.';

            konfigurasiContainer.append(message);

            hitungTotalSoal();

            return;

        }

        // INPUT LEVEL SOAL

        const levels = [

            ...new Set(

                pilihanDitambahkan.map((item) => item.level)

            )

        ];

        levels.forEach((level) => {

            const levelInput = document.createElement('input');

            levelInput.type = 'hidden';

            levelInput.name = 'soal_levels[]';

            levelInput.value = String(level);

            konfigurasiContainer.append(levelInput);

        });

        let index = 0;

        pilihanDitambahkan.forEach((item, pilihanIndex) => {

            // CARD KATEGORI

            const card = document.createElement('section');

            card.className =
                'w-full rounded-lg border border-[#D8E0DA] bg-white p-5';

            const header = document.createElement('div');

            header.className =
                'mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 pb-3';

            const heading = document.createElement('h3');

            heading.className =
                'text-[15px] font-bold text-[#2C4A3E]';

            heading.textContent =
                `${pilihanIndex + 1}. ${labelPilihanSoal(item.level, item.tipeProsedur)}`;

            // TOMBOL HAPUS KATEGORI

            const removeButton = document.createElement('button');

            removeButton.type = 'button';

            removeButton.className =
                'rounded-lg border border-[#DC2626] px-4 py-2 text-sm font-semibold text-[#DC2626] transition-colors hover:bg-[#DC2626] hover:text-white';

            removeButton.textContent = 'Hapus';

            removeButton.addEventListener('click', () => {

                pilihanDitambahkan.splice(pilihanIndex, 1);

                if (!levelDitambahkan(item.level)) {

                    bankSumberTerpilih.delete(
                        String(item.level)
                    );

                }

                renderPilihanSoal();

                renderBankSoal();

            });

            header.append(heading, removeButton);

            card.append(header);

            // INPUT PROSEDUR

            const prosedurLevelInput =
                document.createElement('input');

            prosedurLevelInput.type = 'hidden';

            prosedurLevelInput.name =
                `prosedur_levels[${item.level}][]`;

            prosedurLevelInput.value = item.tipeProsedur;

            card.append(prosedurLevelInput);

            // GRID TIPE SOAL

            const jumlahContainer =
                document.createElement('div');

            jumlahContainer.className =
                'grid w-full grid-cols-1 gap-5 md:grid-cols-3';

            Object.entries(tipeSoals).forEach(

                ([tipeSoal, labelSoal]) => {

                    const tersedia =
                        bankPerLevel.get(item.level)
                            ?.jumlah_tersedia
                            ?.[item.tipeProsedur]
                            ?.[tipeSoal] ?? 0;

                    const field = document.createElement('div');

                    field.className = 'min-w-0';

                    // LEVEL SOAL

                    const levelInput =
                        document.createElement('input');

                    levelInput.type = 'hidden';

                    levelInput.name =
                        `konfigurasi[${index}][level_soal]`;

                    levelInput.value = item.level;

                    // TIPE PROSEDUR

                    const tipeProsedurInput =
                        document.createElement('input');

                    tipeProsedurInput.type = 'hidden';

                    tipeProsedurInput.name =
                        `konfigurasi[${index}][tipe_prosedur]`;

                    tipeProsedurInput.value = item.tipeProsedur;

                    // TIPE SOAL

                    const tipeSoalInput =
                        document.createElement('input');

                    tipeSoalInput.type = 'hidden';

                    tipeSoalInput.name =
                        `konfigurasi[${index}][tipe_soal]`;

                    tipeSoalInput.value = tipeSoal;

                    // LABEL JUMLAH SOAL

                    const label =
                        document.createElement('label');

                    label.htmlFor = `jumlah-soal-${index}`;

                    label.className =
                        'mb-2 block text-sm font-medium text-[#374151]';

                    label.textContent =
                        `${labelSoal} (tersedia ${tersedia})`;

                    // INPUT JUMLAH SOAL

                    const jumlahInput =
                        document.createElement('input');

                    jumlahInput.id = `jumlah-soal-${index}`;

                    jumlahInput.type = 'number';

                    jumlahInput.name =
                        `konfigurasi[${index}][jumlah_soal]`;

                    jumlahInput.min = '0';

                    jumlahInput.max = String(tersedia);

                    jumlahInput.step = '1';

                    jumlahInput.required = true;

                    jumlahInput.value =
                        item.jumlahSoal[tipeSoal] ?? 0;

                    jumlahInput.className =
                        'w-full rounded-lg border border-[#D1D5DB] bg-white px-3.5 py-3 text-[15px] text-[#111827] outline-none focus:border-[#4A7C59]';

                    jumlahInput.addEventListener('input', () => {

                        item.jumlahSoal[tipeSoal] =
                            Number(jumlahInput.value);

                        hitungTotalSoal();

                    });

                    field.append(

                        levelInput,

                        tipeProsedurInput,

                        tipeSoalInput,

                        label,

                        jumlahInput

                    );

                    jumlahContainer.append(field);

                    index++;

                }

            );

            card.append(jumlahContainer);

            konfigurasiContainer.append(card);

        });

        // PERBARUI TOTAL SOAL

        hitungTotalSoal();

    }

    // ==========================================
    // MENAMBAHKAN KATEGORI SOAL
    // ==========================================

    function tambahPilihanSoal() {

        const [levelValue, tipeProsedur] =
            pilihanSoalSelect.value.split('|');

        const level = Number(levelValue);

        const key = `${level}|${tipeProsedur}`;

        if (

            !level ||

            !tipeProsedur ||

            pilihanDitambahkan.some(
                (item) => item.key === key
            )

        ) {

            return;

        }

        const nilaiLama = (

            Array.isArray(konfigurasiLama)

                ? konfigurasiLama

                : []

        ).filter((konfigurasi) =>

            Number(konfigurasi.level_soal) === level &&

            konfigurasi.tipe_prosedur === tipeProsedur

        );

        pilihanDitambahkan.push({

            level,

            tipeProsedur,

            key,

            jumlahSoal: Object.fromEntries(

                nilaiLama.map((konfigurasi) => [

                    konfigurasi.tipe_soal,

                    Number(konfigurasi.jumlah_soal)

                ])

            )

        });

        pilihanSoalSelect.value = '';

        renderPilihanSoal();

        renderBankSoal();

    }

    // ==========================================
    // EVENT DEPARTEMEN
    // ==========================================

    departemenSelect.addEventListener('change', () => {

        const before = jabatanSelect.value;

        updateDepartmentParticipants();

        if (before !== jabatanSelect.value) {

            pilihanDitambahkan.splice(
                0,
                pilihanDitambahkan.length
            );

        }

        bankSumberTerpilih.clear();

        renderPilihanSoal();

        renderBankSoal();

    });

    // ==========================================
    // EVENT JENIS ASSESSMENT
    // ==========================================

    jenisSelect.addEventListener('change', () => {

        const before = jabatanSelect.value;

        updateDepartmentParticipants();

        if (before !== jabatanSelect.value) {

            bankSumberTerpilih.clear();

            pilihanDitambahkan.splice(
                0,
                pilihanDitambahkan.length
            );

        }

        renderPilihanSoal();

        renderBankSoal();

    });

    // ==========================================
    // EVENT JABATAN
    // ==========================================

    jabatanSelect.addEventListener('change', () => {

        updateDepartmentParticipants();

        bankSumberTerpilih.clear();

        pilihanDitambahkan.splice(
            0,
            pilihanDitambahkan.length
        );

        renderPilihanSoal();

        renderBankSoal();

    });

    // ==========================================
    // EVENT KATEGORI SOAL
    // ==========================================

    pilihanSoalSelect.addEventListener('change', () => {

        tambahSoalButton.disabled =
            !pilihanSoalSelect.value;

    });

    tambahSoalButton.addEventListener(
        'click',
        tambahPilihanSoal
    );

    // ==========================================
    // INITIALISASI HALAMAN
    // ==========================================

    updateDepartmentParticipants();

    renderPilihanSoal();

    renderBankSoal();

    hitungTotalSoal();

})();

</script>

@endsection