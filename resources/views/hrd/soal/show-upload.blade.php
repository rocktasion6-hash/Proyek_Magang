
@extends('layouts.hrd')

@section('title', 'Detail Bank Soal')
@section('page_title', 'Detail Bank Soal')

@section('content')

@php
    $daftarSoal = $soalUpload->soals
        ->sortBy('id')
        ->values();

    $labelTipe = [
        'pilihan_ganda' => 'Pilihan Ganda',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar / Salah',
    ];

    $jumlahPG = $daftarSoal->where('tipe_soal', 'pilihan_ganda')->count();
    $jumlahMJ = $daftarSoal->where('tipe_soal', 'multi_jawaban')->count();
    $jumlahBS = $daftarSoal->where('tipe_soal', 'benar_salah')->count();
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col gap-4 border-b border-[#dfe5df] pb-5 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#304c3f]">
                Detail Bank Soal
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi file Excel dan daftar soal yang tersimpan.
            </p>
        </div>

        <a
            href="{{ route('hrd.soal.index') }}"
            class="inline-flex h-12 shrink-0 items-center justify-center self-start rounded-lg border border-[#bfcbbf] bg-[#f4f6f3] px-7 text-sm font-semibold text-[#304c3f] transition-colors hover:border-[#4c7b58] hover:bg-[#4c7b58] hover:text-white"
        >
            Kembali
        </a>
    </div>

    {{-- INFORMASI BANK SOAL --}}
    <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

        <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
            <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                <h2 class="text-base font-bold text-[#304c3f]">
                    Informasi Bank Soal
                </h2>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-x-7 sm:grid-cols-2 xl:grid-cols-4">
            <div class="border-b border-[#e8ece8] py-3">
                <p class="text-xs font-medium text-gray-500">Nama File</p>
                <p class="mt-2 break-words text-sm font-semibold text-gray-800">
                    {{ $soalUpload->nama_file_tampilan }}
                </p>
            </div>

            <div class="border-b border-[#e8ece8] py-3">
                <p class="text-xs font-medium text-gray-500">Departemen</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soalUpload->departemen?->nama_departemen ?? '-' }}
                </p>
            </div>

            <div class="border-b border-[#e8ece8] py-3">
                <p class="text-xs font-medium text-gray-500">Jabatan</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soalUpload->jabatan?->nama_jabatan ?? '-' }}
                    @if ($soalUpload->jabatan?->tipe_jabatan === 'operasional')
                        <span class="font-normal text-gray-500">
                            (Level {{ $soalUpload->jabatan->level_jabatan }})
                        </span>
                    @endif
                </p>
            </div>

            <div class="border-b border-[#e8ece8] py-3">
                <p class="text-xs font-medium text-gray-500">Tanggal Upload</p>
                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $soalUpload->created_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>
        </div>

        <div class="mt-5 flex justify-end">
            <form
                method="POST"
                action="{{ route('hrd.soal.upload.destroy', $soalUpload) }}"
                onsubmit="return confirm('Yakin menghapus file ini beserta semua soalnya?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-lg border border-red-300 bg-white px-5 text-sm font-semibold text-red-700 transition-colors hover:border-red-700 hover:bg-red-700 hover:text-white"
                >
                    Hapus File
                </button>
            </form>
        </div>
    </section>

    {{-- RINGKASAN SOAL --}}
    <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

        <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
            <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                <h2 class="text-base font-bold text-[#304c3f]">
                    Ringkasan Soal
                </h2>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['Total Soal', $daftarSoal->count()],
                ['Pilihan Ganda', $jumlahPG],
                ['Multi Jawaban', $jumlahMJ],
                ['Benar / Salah', $jumlahBS],
            ] as [$judul, $jumlah])
                <div class="rounded-lg border border-[#dfe5df] bg-[#fafbf9] p-4">
                    <p class="text-xs font-medium text-gray-500">
                        {{ $judul }}
                    </p>
                    <p class="mt-2 text-2xl font-bold text-[#304c3f]">
                        {{ $jumlah }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- DAFTAR SOAL --}}
    <section class="overflow-hidden rounded-xl border border-[#dfe5df] bg-white">

        <div class="p-5 pb-0 sm:px-6">
            <div class="overflow-hidden rounded-lg bg-[#f4f6f3]">
                <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                    <h2 class="text-base font-bold text-[#304c3f]">
                        Daftar Soal
                    </h2>
                </div>
            </div>

            <p class="mt-3 text-sm text-gray-500">
                Pilih Lihat Jawaban untuk membuka pilihan dan kunci jawaban setiap soal.
            </p>
        </div>

        <div class="space-y-4 p-5 sm:p-6">
            @forelse ($daftarSoal as $index => $soal)
                <details class="group overflow-hidden rounded-lg border border-[#dfe5df] bg-white">

                    <summary class="cursor-pointer list-none p-4 marker:hidden sm:p-5 [&::-webkit-details-marker]:hidden">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">

                            <div class="min-w-0 flex-1">
                                <div class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-2">
                                    <span class="text-sm font-bold text-[#304c3f]">
                                        {{ $index + 1 }}.
                                    </span>

                                    <span class="rounded-md border border-[#dfe5df] bg-[#f4f6f3] px-3 py-1 text-xs font-semibold text-[#304c3f]">
                                        {{ $labelTipe[$soal->tipe_soal] ?? $soal->tipe_soal }}
                                    </span>

                                    @if ($soal->nama_prosedur)
                                        <span class="text-xs text-gray-500">
                                            {{ $soal->nama_prosedur }}
                                        </span>
                                    @endif

                                    @if ($soal->nilai_point !== null)
                                        <span class="text-xs text-gray-500">
                                            {{ $soal->nilai_point }} poin
                                        </span>
                                    @endif
                                </div>

                                <p class="whitespace-pre-line break-words text-sm font-semibold leading-6 text-gray-800">
                                    {{ $soal->pertanyaan }}
                                </p>
                            </div>

                            <span class="shrink-0 text-xs font-semibold text-[#4c7b58]">
                                <span class="group-open:hidden">Lihat Jawaban</span>
                                <span class="hidden group-open:inline">Tutup Jawaban</span>
                            </span>
                        </div>
                    </summary>

                    <div class="border-t border-[#e8ece8] bg-[#fafbf9] p-4 sm:p-5">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h3 class="text-sm font-bold text-[#304c3f]">
                                Pilihan Jawaban
                            </h3>

                            <div class="flex gap-2">
                                <a
                                    href="{{ route('hrd.soal.edit', $soal) }}"
                                    class="inline-flex h-9 items-center justify-center rounded-lg bg-[#e3b535] px-4 text-xs font-semibold text-gray-900 hover:bg-[#c99b25]"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('hrd.soal.destroy', $soal) }}"
                                    onsubmit="return confirm('Yakin menghapus soal ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex h-9 items-center justify-center rounded-lg border border-red-300 bg-white px-4 text-xs font-semibold text-red-700 hover:border-red-700 hover:bg-red-700 hover:text-white"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="space-y-2">
                            @forelse ($soal->pilihanJawabans->sortBy('kode') as $pilihan)
                                <div class="flex items-start justify-between gap-3 rounded-lg border p-3
                                    {{ $pilihan->is_benar
                                        ? 'border-[#c5dac8] bg-[#edf5ee]'
                                        : 'border-[#dfe5df] bg-white' }}">

                                    <div class="flex min-w-0 gap-3">
                                        <span class="shrink-0 text-sm font-bold text-[#304c3f]">
                                            {{ $pilihan->kode }}.
                                        </span>

                                        <p class="whitespace-pre-line break-words text-sm leading-6 text-gray-700">
                                            {{ $pilihan->teks_jawaban }}
                                        </p>
                                    </div>

                                    @if ($pilihan->is_benar)
                                        <span class="shrink-0 text-xs font-semibold text-[#4c7b58]">
                                            Jawaban Benar
                                        </span>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">
                                    Pilihan jawaban belum tersedia.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </details>
            @empty
                <div class="rounded-lg border border-dashed border-[#dfe5df] p-10 text-center">
                    <p class="text-sm font-semibold text-[#304c3f]">
                        Belum ada soal dalam file ini.
                    </p>
                </div>
            @endforelse
        </div>
    </section>
</div>

@endsection
