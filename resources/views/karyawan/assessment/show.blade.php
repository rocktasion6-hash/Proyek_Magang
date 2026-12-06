<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Detail Assessment</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="min-h-screen bg-[#F5F6EF] text-gray-800 antialiased">

    <main class="mx-auto w-full max-w-[1200px] px-4 py-8 sm:px-6 lg:px-8">

@php
    $assessment = $peserta->assessment;

    $jumlahSoal = $assessment->soals->count();

    $jumlahPG = $assessment->soals
        ->whereIn('tipe_soal', [
            'pilihan_ganda',
            'pilihan_tunggal'
        ])
        ->count();

    $jumlahMJ = $assessment->soals
        ->where('tipe_soal', 'multi_jawaban')
        ->count();

    $jumlahBS = $assessment->soals
        ->where('tipe_soal', 'benar_salah')
        ->count();
@endphp

<div class="mx-auto w-full max-w-[1200px] space-y-5">

    {{-- HEADER HALAMAN --}}
    <div class="rounded-xl border border-[#D8E0DA] bg-white p-5 md:p-7">

        <div class="flex flex-wrap items-center justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold text-[#214B38]">
                    Detail Assessment
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Informasi dan petunjuk pengerjaan assessment.
                </p>
            </div>

            <a
                href="{{ route('karyawan.assessment.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#C6D2C9] bg-[#F5F6EF] px-5 py-2.5 text-sm font-semibold text-[#214B38] transition hover:bg-[#214B38] hover:text-white"
            >
                <span aria-hidden="true">&larr;</span>
                Kembali
            </a>

        </div>

    </div>

    {{-- NOTIFIKASI BERHASIL --}}
    @if(session('success'))

        <div
            role="status"
            class="rounded-lg border border-green-200 border-l-4 border-l-[#438452] bg-green-50 px-4 py-3 text-sm font-medium text-[#214B38]"
        >
            {{ session('success') }}
        </div>

    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))

        <div
            role="alert"
            class="rounded-lg border border-red-200 border-l-4 border-l-red-700 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"
        >
            {{ session('error') }}
        </div>

    @endif

    {{-- INFORMASI ASSESSMENT --}}
    <div class="overflow-hidden rounded-xl border border-[#D8E0DA] bg-white">

        <div class="bg-[#2C4A3E] px-6 py-6 text-white md:px-8">

            <p class="text-xs font-semibold uppercase tracking-widest text-green-100">
                Assessment Karyawan
            </p>

            <h2 class="mt-2 text-2xl font-bold">
                {{ $assessment->nama_assessment }}
            </h2>

            <div class="mt-4 flex flex-wrap items-center gap-3">

                @if($peserta->status === 'ditugaskan')

                    <span class="rounded-md bg-[#E3B535] px-3 py-1.5 text-xs font-bold text-[#214B38]">
                        Ditugaskan
                    </span>

                @elseif($peserta->status === 'sedang_mengerjakan')

                    <span class="rounded-md bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-800">
                        Sedang Mengerjakan
                    </span>

                @elseif($peserta->status === 'selesai')

                    <span class="rounded-md bg-green-100 px-3 py-1.5 text-xs font-bold text-green-800">
                        Selesai
                    </span>

                @else

                    <span class="rounded-md bg-gray-100 px-3 py-1.5 text-xs font-bold text-gray-700">
                        {{ ucfirst(str_replace('_', ' ', $peserta->status)) }}
                    </span>

                @endif

                <span class="text-sm text-green-100">
                    Percobaan ke-{{ $peserta->percobaan_ke ?? 1 }}
                </span>

            </div>

        </div>

        <div class="p-5 md:p-7">

            {{-- JUDUL BAGIAN --}}
            <div class="relative mb-5 overflow-hidden rounded-lg bg-[#F1F4F1] px-5 py-3">

                <span class="absolute inset-y-2 left-0 w-1.5 rounded-full bg-[#438452]"></span>

                <h3 class="text-base font-bold text-[#214B38]">
                    Informasi Assessment
                </h3>

            </div>

            <div class="grid grid-cols-1 gap-x-8 md:grid-cols-2">

                {{-- NAMA ASSESSMENT --}}
                <div class="border-b border-[#EDF0EE] py-4">

                    <p class="mb-1 text-sm font-medium text-gray-500">
                        Nama Assessment
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $assessment->nama_assessment }}
                    </p>

                </div>

                {{-- JABATAN TUJUAN --}}
                <div class="border-b border-[#EDF0EE] py-4">

                    <p class="mb-1 text-sm font-medium text-gray-500">
                        Jabatan Tujuan
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $assessment->jabatan?->nama_jabatan ?? '-' }}

                        @if($assessment->jabatan?->tipe_jabatan === 'operasional' && $assessment->jabatan?->level_jabatan)

                            (Level {{ $assessment->jabatan->level_jabatan }})

                        @endif
                    </p>

                </div>

                {{-- JUMLAH SOAL --}}
                <div class="border-b border-[#EDF0EE] py-4">

                    <p class="mb-1 text-sm font-medium text-gray-500">
                        Jumlah Soal
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $jumlahSoal }} Soal
                    </p>

                </div>

                {{-- STANDAR NILAI --}}
                <div class="border-b border-[#EDF0EE] py-4">

                    <p class="mb-1 text-sm font-medium text-gray-500">
                        Standar Nilai Kelulusan
                    </p>

                    <p class="font-semibold text-[#214B38]">
                        {{ number_format($assessment->standar_nilai ?? 0, 2) }}
                    </p>

                </div>

                {{-- PERCOBAAN --}}
                <div class="border-b border-[#EDF0EE] py-4">

                    <p class="mb-1 text-sm font-medium text-gray-500">
                        Percobaan Assessment
                    </p>

                    <p class="font-semibold text-gray-800">
                        Percobaan ke-{{ $peserta->percobaan_ke ?? 1 }}
                    </p>

                </div>

                {{-- STATUS ASSESSMENT --}}
                <div class="border-b border-[#EDF0EE] py-4">

                    <p class="mb-1 text-sm font-medium text-gray-500">
                        Ketersediaan Assessment
                    </p>

                    @if($assessment->status === 'aktif')

                        <p class="font-semibold text-green-700">
                            Aktif
                        </p>

                    @else

                        <p class="font-semibold text-red-700">
                            Tidak Aktif
                        </p>

                    @endif

                </div>

                {{-- WAKTU MULAI --}}
                @if($peserta->waktu_mulai)

                    <div class="border-b border-[#EDF0EE] py-4">

                        <p class="mb-1 text-sm font-medium text-gray-500">
                            Waktu Mulai
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($peserta->waktu_mulai)->format('d-m-Y H:i') }}
                        </p>

                    </div>

                @endif

                {{-- WAKTU SELESAI --}}
                @if($peserta->waktu_selesai)

                    <div class="border-b border-[#EDF0EE] py-4">

                        <p class="mb-1 text-sm font-medium text-gray-500">
                            Waktu Selesai
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($peserta->waktu_selesai)->format('d-m-Y H:i') }}
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- KOMPOSISI SOAL --}}
    <div class="rounded-xl border border-[#D8E0DA] bg-white p-5 md:p-7">

        <div class="relative mb-5 overflow-hidden rounded-lg bg-[#F1F4F1] px-5 py-3">

            <span class="absolute inset-y-2 left-0 w-1.5 rounded-full bg-[#438452]"></span>

            <h3 class="text-base font-bold text-[#214B38]">
                Komposisi Soal
            </h3>

        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

            {{-- PILIHAN GANDA --}}
            <div class="rounded-lg border border-[#D8E0DA] bg-[#FDFDFC] p-5">

                <p class="text-sm font-semibold text-gray-500">
                    Pilihan Ganda
                </p>

                <div class="mt-3 text-3xl font-bold text-[#214B38]">
                    {{ $jumlahPG }}
                </div>

                <p class="mt-1 text-xs text-gray-500">
                    Jumlah soal
                </p>

            </div>

            {{-- MULTI JAWABAN --}}
            <div class="rounded-lg border border-[#D8E0DA] bg-[#FDFDFC] p-5">

                <p class="text-sm font-semibold text-gray-500">
                    Multi Jawaban
                </p>

                <div class="mt-3 text-3xl font-bold text-[#214B38]">
                    {{ $jumlahMJ }}
                </div>

                <p class="mt-1 text-xs text-gray-500">
                    Jumlah soal
                </p>

            </div>

            {{-- BENAR SALAH --}}
            <div class="rounded-lg border border-[#D8E0DA] bg-[#FDFDFC] p-5">

                <p class="text-sm font-semibold text-gray-500">
                    Benar / Salah
                </p>

                <div class="mt-3 text-3xl font-bold text-[#214B38]">
                    {{ $jumlahBS }}
                </div>

                <p class="mt-1 text-xs text-gray-500">
                    Jumlah soal
                </p>

            </div>

            {{-- TOTAL SOAL --}}
            <div class="rounded-lg border border-[#2C4A3E] bg-[#2C4A3E] p-5 text-white">

                <p class="text-sm font-semibold text-green-100">
                    Total Soal
                </p>

                <div class="mt-3 text-3xl font-bold">
                    {{ $jumlahSoal }}
                </div>

                <p class="mt-1 text-xs text-green-100">
                    Keseluruhan soal
                </p>

            </div>

        </div>

    </div>

    {{-- PETUNJUK PENGERJAAN --}}
    <div class="rounded-xl border border-[#D8E0DA] bg-white p-5 md:p-7">

        <div class="relative mb-5 overflow-hidden rounded-lg bg-[#F1F4F1] px-5 py-3">

            <span class="absolute inset-y-2 left-0 w-1.5 rounded-full bg-[#438452]"></span>

            <h3 class="text-base font-bold text-[#214B38]">
                Petunjuk Pengerjaan
            </h3>

        </div>

        <ol class="list-decimal space-y-3 pl-5 text-sm leading-relaxed text-gray-700">

            <li>
                Bacalah setiap soal dengan teliti sebelum memilih jawaban.
            </li>

            <li>
                Pada soal pilihan ganda, pilih satu jawaban yang paling tepat.
            </li>

            <li>
                Pada soal multi jawaban, pilih seluruh jawaban yang dianggap benar.
            </li>

            <li>
                Pada soal benar atau salah, pilih jawaban sesuai dengan pernyataan yang diberikan.
            </li>

            <li>
                Pastikan seluruh soal telah dijawab sebelum mengirimkan hasil assessment.
            </li>

            <li>
                Jawaban yang telah dikirimkan sebagai hasil akhir tidak dapat diubah kembali.
            </li>

        </ol>

        @if($peserta->status === 'ditugaskan')

            <div class="mt-5 rounded-lg border border-[#E8C94E] border-l-4 bg-[#FFF9DF] px-4 py-3">

                <p class="text-sm font-semibold text-[#7A5B12]">
                    Perhatian
                </p>

                <p class="mt-1 text-sm leading-relaxed text-[#7A5B12]">
                    Pastikan kamu siap sebelum memulai assessment.
                    Waktu mulai akan tercatat ketika tombol Mulai Assessment ditekan.
                </p>

            </div>

        @endif

        {{-- TOMBOL AKSI --}}
        <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-[#E5E7EB] pt-5">

            <a
                href="{{ route('karyawan.assessment.index') }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#C6D2C9] px-6 py-3 text-sm font-semibold text-[#214B38] transition hover:bg-[#F1F4F1]"
            >
                Kembali
            </a>

            {{-- BELUM DIMULAI --}}
            @if($peserta->status === 'ditugaskan')

                @if($assessment->status === 'aktif' && $jumlahSoal > 0)

                    <form
                        method="POST"
                        action="{{ route('karyawan.assessment.start', $peserta) }}"
                        onsubmit="return confirm('Apakah kamu sudah siap memulai assessment?')"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="inline-flex min-h-[44px] cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#356C42]"
                        >
                            Mulai Assessment
                        </button>

                    </form>

                @else

                    <button
                        type="button"
                        disabled
                        class="inline-flex min-h-[44px] cursor-not-allowed items-center justify-center rounded-lg bg-gray-200 px-6 py-3 text-sm font-semibold text-gray-500"
                    >
                        Assessment Belum Tersedia
                    </button>

                @endif

            {{-- SEDANG DIKERJAKAN --}}
            @elseif($peserta->status === 'sedang_mengerjakan')

                <a
                    href="{{ route('karyawan.assessment.kerjakan', $peserta) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#E3B535] px-6 py-3 text-sm font-bold text-[#214B38] transition hover:bg-[#D4A72C]"
                >
                    Lanjutkan Assessment
                </a>

            {{-- SUDAH SELESAI --}}
            @elseif($peserta->status === 'selesai')

                <a
                    href="{{ route('karyawan.assessment.hasil', $peserta) }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#438452] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#356C42]"
                >
                    Lihat Hasil Assessment
                </a>

            @endif

        </div>

    </div>

</div>

    </main>

</body>

</html>