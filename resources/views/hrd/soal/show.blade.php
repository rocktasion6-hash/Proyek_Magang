
@extends('layouts.hrd')

@section('title', 'Detail Soal')
@section('page_title', 'Detail Soal')

@section('content')

@php
    $labelTipe = [
        'pilihan_ganda' => 'Pilihan Ganda',
        'pilihan_tunggal' => 'Pilihan Ganda',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar / Salah',
    ];

    $labelProsedur = [
        'peraturan_perusahaan' => 'Peraturan Perusahaan',
        'keselamatan_kerja' => 'K3 / Keselamatan Kerja',
        'pengoperasian_jabatan' => 'SOP / Pengoperasian Jabatan',
    ];

    $daftarPilihan = $soal->pilihanJawabans
        ->sortBy('kode')
        ->values();

    $jumlahKunci = $daftarPilihan
        ->where('is_benar', true)
        ->count();

    $digunakanAssessment = $soal->assessments()->exists()
        || $soal->jawabans()->exists();
@endphp

<div class="mx-auto w-full max-w-6xl space-y-5">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 border-b border-[#dfe5df] pb-5 sm:flex-row sm:items-start sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#304c3f]">
                Detail Soal
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Informasi pertanyaan, prosedur, dan pilihan jawaban.
            </p>
        </div>

        <a
            href="{{ route('hrd.soal.index') }}"
            class="inline-flex h-12 shrink-0 items-center justify-center self-start rounded-lg border border-[#bfcbbf] bg-[#f4f6f3] px-7 text-sm font-semibold text-[#304c3f] transition-colors duration-200 hover:border-[#4c7b58] hover:bg-[#4c7b58] hover:text-white"
        >
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- INFORMASI SOAL --}}
    <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

        <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
            <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                <h2 class="text-base font-bold text-[#304c3f]">
                    Informasi Soal
                </h2>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-8 sm:grid-cols-2 xl:grid-cols-3">

            {{-- ID SOAL --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    ID Soal
                </p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soal->id }}
                </p>
            </div>

            {{-- JABATAN --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Jabatan
                </p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soal->jabatan?->nama_jabatan ?? '-' }}
                </p>
            </div>

            {{-- TIPE SOAL --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Tipe Soal
                </p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $labelTipe[$soal->tipe_soal] ?? ucfirst(str_replace('_', ' ', $soal->tipe_soal ?? '-')) }}
                </p>
            </div>

            {{-- KATEGORI PROSEDUR --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Kategori Prosedur
                </p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $labelProsedur[$soal->tipe_prosedur] ?? '-' }}
                </p>
            </div>

            {{-- NAMA PROSEDUR --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Nama Prosedur
                </p>
                <p class="mt-2 break-words text-sm font-semibold text-gray-800">
                    {{ $soal->nama_prosedur ?: '-' }}
                </p>
            </div>

            {{-- NILAI POIN --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Nilai Poin
                </p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soal->nilai_point !== null ? $soal->nilai_point : '-' }}
                </p>
            </div>

            {{-- STATUS --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Status
                </p>

                <div class="mt-2">
                    @if ($soal->status)
                        <span class="inline-flex rounded-md bg-[#edf5ee] px-3 py-1 text-xs font-semibold text-[#304c3f]">
                            Aktif
                        </span>
                    @else
                        <span class="inline-flex rounded-md bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                            Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>

            {{-- TANGGAL DIBUAT --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Tanggal Dibuat
                </p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soal->created_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>

            {{-- TERAKHIR DIPERBARUI --}}
            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Terakhir Diperbarui
                </p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soal->updated_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>

        </div>
    </section>

    {{-- PERTANYAAN --}}
    <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

        <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
            <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                <h2 class="text-base font-bold text-[#304c3f]">
                    Pertanyaan
                </h2>
            </div>
        </div>

        <p class="whitespace-pre-line break-words text-sm font-medium leading-7 text-gray-800">
            {{ $soal->pertanyaan }}
        </p>

    </section>

    {{-- PILIHAN DAN KUNCI JAWABAN --}}
    <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

        <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
            <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                <h2 class="text-base font-bold text-[#304c3f]">
                    Pilihan dan Kunci Jawaban
                </h2>
            </div>
        </div>

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

            <p class="text-sm text-gray-500">
                Jawaban yang benar diberi penanda hijau.
            </p>

            <span class="text-xs font-semibold text-[#304c3f]">
                {{ $jumlahKunci }} Kunci Jawaban
            </span>
        </div>

        <div class="space-y-3">

            @forelse ($daftarPilihan as $pilihan)

                <div class="flex flex-col gap-3 rounded-lg border p-4 sm:flex-row sm:items-start sm:justify-between
                    {{ $pilihan->is_benar
                        ? 'border-[#c5dac8] bg-[#edf5ee]'
                        : 'border-[#dfe5df] bg-white' }}">

                    <div class="flex min-w-0 flex-1 items-start gap-3">

                        {{-- KODE PILIHAN --}}
                        <span class="w-6 shrink-0 text-sm font-bold text-[#304c3f]">
                            {{ $pilihan->kode }}.
                        </span>

                        {{-- TEKS --}}
                        <p class="min-w-0 flex-1 whitespace-pre-line break-words text-sm leading-6
                            {{ $pilihan->is_benar
                                ? 'font-semibold text-[#304c3f]'
                                : 'text-gray-700' }}">
                            {{ $pilihan->teks_jawaban }}
                        </p>

                    </div>

                    @if ($pilihan->is_benar)
                        <span class="shrink-0 self-start rounded-md bg-[#4c7b58] px-3 py-1.5 text-xs font-semibold text-white">
                            Jawaban Benar
                        </span>
                    @endif

                </div>

            @empty

                <div class="rounded-lg border border-dashed border-[#dfe5df] px-5 py-8 text-center">
                    <p class="text-sm text-gray-500">
                        Belum ada pilihan jawaban untuk soal ini.
                    </p>
                </div>

            @endforelse

        </div>

    </section>

    {{-- AKSI SOAL --}}
    <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

        <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
            <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                <h2 class="text-base font-bold text-[#304c3f]">
                    Kelola Soal
                </h2>
            </div>
        </div>

        @if ($digunakanAssessment)
            <p class="mb-4 rounded-lg border border-[#e3d7a6] bg-[#fff9e7] px-4 py-3 text-sm leading-6 text-[#71591e]">
                Soal ini sudah digunakan dalam assessment atau memiliki jawaban peserta.
                Perubahan pilihan jawaban dan penghapusan perlu dibatasi agar riwayat penilaian tetap aman.
            </p>
        @endif

        <div class="flex flex-wrap items-center gap-3">

            {{-- EDIT --}}
            @if (!$digunakanAssessment)
                <a
                    href="{{ route('hrd.soal.edit', $soal) }}"
                    class="inline-flex h-11 min-w-[120px] items-center justify-center rounded-lg bg-[#e3b535] px-5 text-sm font-semibold text-gray-900 transition-colors hover:bg-[#c99b25]"
                >
                    Edit Soal
                </a>
            @else
                <span class="inline-flex h-11 min-w-[120px] cursor-not-allowed items-center justify-center rounded-lg border border-gray-200 bg-gray-100 px-5 text-sm font-semibold text-gray-400">
                    Edit Soal
                </span>
            @endif

            {{-- HAPUS --}}
            @if (!$digunakanAssessment)
                <form
                    method="POST"
                    action="{{ route('hrd.soal.destroy', $soal) }}"
                    onsubmit="return confirm('Yakin ingin menghapus soal ini?')"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex h-11 min-w-[120px] items-center justify-center rounded-lg border border-red-300 bg-white px-5 text-sm font-semibold text-red-700 transition-colors hover:border-red-700 hover:bg-red-700 hover:text-white"
                    >
                        Hapus Soal
                    </button>
                </form>
            @else
                <span class="inline-flex h-11 min-w-[120px] cursor-not-allowed items-center justify-center rounded-lg border border-gray-200 bg-gray-100 px-5 text-sm font-semibold text-gray-400">
                    Hapus Soal
                </span>
            @endif

        </div>

    </section>

</div>

@endsection
