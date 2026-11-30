
@extends('layouts.hrd')

@section('title', 'Manajemen Assessment')
@section('page_title', 'Manajemen Assessment')

@section('content')

@php
    $kategoriAssessment = [
        'semua' => 'Semua Assessment',
        'pemindahan_jabatan' => 'Pemindahan Jabatan',
        'peningkatan_skill' => 'Peningkatan Skill',
        'kenaikan_jabatan' => 'Kenaikan Jabatan',
    ];
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#304c3f]">
                Manajemen Assessment
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Mengelola data assessment dan peserta ujian karyawan.
            </p>
        </div>

        <a href="{{ route('hrd.assessment.create') }}"
           class="inline-flex h-11 items-center justify-center
                  rounded-lg bg-[#4c7b58] px-5
                  text-sm font-semibold text-white
                  transition-colors hover:bg-[#3e6749]">
            Buat Assessment
        </a>
    </div>

    {{-- FILTER KATEGORI --}}
    <section class="w-full min-w-0 rounded-xl border
                    border-[#e0e5df] bg-white p-5">

        <div class="flex flex-col gap-3 lg:flex-row lg:items-center
                    lg:justify-between">

            <label class="text-sm font-semibold text-[#304c3f]">
                Kategori Assessment
            </label>

            <nav aria-label="Kategori Assessment"
                 class="flex flex-wrap items-center gap-2">

                @foreach ($kategoriAssessment as $nilaiKategori => $labelKategori)
                    <a href="{{ route('hrd.assessment.index', [
                            'kategori' => $nilaiKategori
                        ]) }}"
                       @if ($kategori === $nilaiKategori)
                           aria-current="page"
                       @endif
                       class="inline-flex h-10 items-center justify-center
                              rounded-lg border px-4 text-sm font-semibold
                              transition-colors
                              {{ $kategori === $nilaiKategori
                                  ? 'border-[#4c7b58] bg-[#4c7b58] text-white'
                                  : 'border-[#e0e5df] bg-white text-gray-600 hover:bg-[#f4f6f3] hover:text-[#304c3f]' }}">
                        {{ $labelKategori }}
                    </a>
                @endforeach

            </nav>
        </div>
    </section>

    {{-- TABEL ASSESSMENT --}}
    <section class="w-full min-w-0 overflow-hidden
                    rounded-xl border border-[#e0e5df] bg-white">

        <div class="w-full min-w-0 overflow-x-auto">

            <table class="w-full min-w-[1120px] border-collapse text-sm">

                <thead class="bg-[#f4f6f3] text-xs uppercase
                              tracking-wide text-[#304c3f]">

                    <tr>
                        <th class="px-4 py-4 text-left font-bold">No</th>
                        <th class="px-4 py-4 text-left font-bold">Assessment</th>
                        <th class="px-4 py-4 text-left font-bold">Jabatan</th>
                        <th class="px-4 py-4 text-left font-bold">Departemen</th>
                        <th class="px-4 py-4 text-center font-bold">Standar</th>
                        <th class="px-4 py-4 text-center font-bold">Durasi</th>
                        <th class="px-4 py-4 text-center font-bold">Peserta</th>
                        <th class="px-4 py-4 text-center font-bold">Status</th>
                        <th class="px-4 py-4 text-center font-bold">Aksi</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($assessments as $index => $assessment)

                        <tr class="transition-colors hover:bg-[#fafbf9]">

                            <td class="px-4 py-4 text-gray-600">
                                {{ $assessments->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $assessment->nama_assessment }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Bank Soal:
                                    {{ $assessment->soalUpload?->nama_file_tampilan ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-4 text-gray-700">
                                {{ $assessment->jabatan?->nama_jabatan ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-gray-700">
                                {{ $assessment->departemen?->nama_departemen ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-center font-semibold text-gray-800">
                                {{ number_format($assessment->standar_nilai, 0) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-center text-gray-700">
                                {{ $assessment->durasi }} menit
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-center text-gray-700">
                                {{ $assessment->peserta_count }} orang
                            </td>

                            {{-- STATUS --}}
                            <td class="px-4 py-4 text-center">

                                @if (in_array($assessment->status, ['aktif', 'draft'], true))

                                    @php
                                        $isAssessmentActive = $assessment->status === 'aktif';
                                    @endphp

                                    <form method="POST"
                                          action="{{ route('hrd.assessment.toggle-status', $assessment) }}">
                                        @csrf

                                        <button type="submit"
                                                aria-label="{{ $isAssessmentActive ? 'Nonaktifkan' : 'Aktifkan' }} {{ $assessment->nama_assessment }}"
                                                title="Klik untuk {{ $isAssessmentActive ? 'menonaktifkan' : 'mengaktifkan' }} assessment"
                                                class="inline-flex h-10 min-w-[100px]
                                                       items-center justify-center rounded-lg
                                                       px-4 text-sm font-semibold
                                                       transition-colors duration-200
                                                       {{ $isAssessmentActive
                                                           ? 'bg-[#4c7b58] text-white hover:bg-[#3e6749]'
                                                           : 'border border-[#dfe5df] bg-white text-[#304c3f] hover:bg-[#edf3ee]' }}">
                                            {{ $isAssessmentActive ? 'Aktif' : 'Tidak Aktif' }}
                                        </button>
                                    </form>

                                @elseif ($assessment->status === 'selesai')

                                    <span class="inline-flex rounded-md bg-[#e9eeea]
                                                 px-3 py-1.5 text-xs font-semibold text-[#304c3f]">
                                        Selesai
                                    </span>

                                @else

                                    <span class="inline-flex rounded-md bg-red-50
                                                 px-3 py-1.5 text-xs font-semibold text-red-700">
                                        Dibatalkan
                                    </span>

                                @endif

                            </td>

                            {{-- AKSI --}}
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('hrd.assessment.show', $assessment) }}"
                                       class="inline-flex h-10 min-w-[92px] items-center
                                              justify-center rounded-lg border border-[#c9d4df]
                                              bg-white px-4 text-sm font-semibold text-[#304c3f]
                                              transition-colors duration-200
                                              hover:border-[#4c7b58] hover:bg-[#4c7b58] hover:text-white">
                                        Detail
                                    </a>

                                    <a href="{{ route('hrd.assessment.edit', $assessment) }}"
                                       class="inline-flex h-10 min-w-[76px] items-center
                                              justify-center rounded-lg border border-[#e3b535]
                                              bg-[#e3b535] px-4 text-sm font-semibold text-gray-900
                                              transition-colors duration-200
                                              hover:border-[#c99b25] hover:bg-[#c99b25]">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('hrd.assessment.destroy', $assessment) }}"
                                          onsubmit="return confirm('Hapus assessment ini? Assessment yang sudah mulai dikerjakan atau memiliki hasil tidak dapat dihapus.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex h-10 min-w-[92px]
                                                       items-center justify-center rounded-lg
                                                       border border-red-300 bg-white px-4
                                                       text-sm font-semibold text-red-700
                                                       transition-colors duration-200
                                                       hover:border-red-700 hover:bg-red-700 hover:text-white">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <p class="text-sm font-semibold text-gray-600">
                                    Belum ada assessment.
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Data assessment akan ditampilkan di sini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($assessments->hasPages())
            <div class="border-t border-[#e0e5df] px-5 py-4">
                {{ $assessments->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
