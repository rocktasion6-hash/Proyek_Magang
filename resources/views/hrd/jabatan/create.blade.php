@extends('layouts.hrd')

@section('title', 'Tambah Jabatan')
@section('page_title', 'Tambah Jabatan')
@section('page_description', 'Menambahkan jabatan baru beserta tipe dan level jabatan.')

@section('content')

@php

    $tipeJabatan = old('tipe_jabatan', 'operasional');
    $isStruktural = $tipeJabatan === 'struktural';

    $urutanStruktural = [
        1 => 'Wakil Foreman',
        2 => 'Foreman',
        3 => 'Wakil Supervisor',
        4 => 'Supervisor',
        5 => 'Wakil General Manager',
        6 => 'Manager',
    ];

    $labelClass = 'mb-2 block text-sm font-semibold text-gray-700';

    $inputClass = '
        box-border block h-11 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 text-sm text-gray-800
        outline-none transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $errorClass = 'mt-1.5 text-xs font-medium text-red-600';

    $helpClass = 'mt-1.5 block text-xs leading-relaxed text-gray-500';

    $buttonClass = '
        inline-flex h-10 shrink-0 cursor-pointer
        items-center justify-center whitespace-nowrap
        rounded-lg border px-4 text-sm font-semibold
        transition-colors duration-200
    ';

@endphp

<div
    id="tjJabatanPage"
    class="box-border w-full min-w-0 max-w-full space-y-5"
>

    {{-- PESAN ERROR --}}

    @if ($errors->any())

        <div
            role="alert"
            class="rounded-lg border border-red-200
                   border-l-4 border-l-red-600
                   bg-red-50 px-4 py-3.5 text-red-700"
        >

            <p class="text-sm font-semibold">
                Terjadi kesalahan
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    {{-- CARD UTAMA --}}

    <section
        class="box-border w-full min-w-0 rounded-xl
               border border-[#e0e5df] bg-white p-4 sm:p-5"
    >

        {{-- HEADER --}}

        <div
            class="relative flex min-h-[46px] flex-wrap
                   items-center justify-between gap-3
                   rounded-lg bg-[#f4f6f3] py-3 pl-5 pr-4"
        >

            <span
                class="absolute bottom-2 left-0 top-2
                       w-[5px] rounded-full bg-[#4c7b58]"
            ></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Jabatan
            </h2>

            <a
                href="{{ route('hrd.jabatan.index') }}"
                class="{{ $buttonClass }}
                       border-[#dce3dc] bg-white text-[#304c3f]
                       hover:border-[#4c7b58] hover:bg-[#f4f6f3]"
            >
                Kembali
            </a>

        </div>

        <p class="mb-5 mt-4 text-sm text-gray-500">
            Lengkapi informasi jabatan, tipe jabatan, dan level jabatan.
        </p>

        {{-- PANDUAN TIPE JABATAN --}}

        <div
            class="mb-6 rounded-lg border border-[#e0e5df]
                   bg-[#fafbf9] p-4"
        >

            <h3 class="mb-3 text-sm font-semibold text-[#304c3f]">
                Panduan Tipe Jabatan
            </h3>

            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">

                {{-- OPERASIONAL --}}

                <div class="rounded-lg border border-[#d3e3d6] bg-white p-4">

                    <span
                        class="inline-flex rounded-md
                               border border-[#d3e3d6] bg-[#edf3ee]
                               px-3 py-1.5 text-xs font-semibold text-[#4c7b58]"
                    >
                        Operasional
                    </span>

                    <p class="mb-3 mt-3 text-sm text-gray-600">
                        Jabatan berdasarkan tingkat kompetensi dan level pekerjaan.
                    </p>

                    <dl class="divide-y divide-[#e8ece8]">

                        @foreach ([
                            'Level 0' => 'Crew',
                            'Level 1' => 'Operator Loader Level 1',
                            'Level 2' => 'Operator Loader Level 2',
                            'Level berikutnya' => 'Dan seterusnya',
                        ] as $level => $nama)

                            <div class="flex items-center justify-between gap-3 py-2.5">

                                <dt class="text-xs text-gray-500">
                                    {{ $level }}
                                </dt>

                                <dd class="text-right text-sm font-medium text-gray-700">
                                    {{ $nama }}
                                </dd>

                            </div>

                        @endforeach

                    </dl>

                </div>

                {{-- STRUKTURAL --}}

                <div class="rounded-lg border border-[#ead79c] bg-white p-4">

                    <span
                        class="inline-flex rounded-md
                               border border-[#ead79c] bg-[#fdf6df]
                               px-3 py-1.5 text-xs font-semibold text-[#806719]"
                    >
                        Struktural
                    </span>

                    <p class="mb-3 mt-3 text-sm text-gray-600">
                        Jabatan berdasarkan urutan hierarki organisasi perusahaan.
                    </p>

                    <dl class="divide-y divide-[#e8ece8]">

                        @foreach ($urutanStruktural as $urutan => $nama)

                            <div class="flex items-center justify-between gap-3 py-2">

                                <dt
                                    class="flex h-6 w-6 items-center justify-center
                                           rounded-md bg-[#fdf6df] text-xs
                                           font-semibold text-[#806719]"
                                >
                                    {{ $urutan }}
                                </dt>

                                <dd class="text-right text-sm font-medium text-gray-700">
                                    {{ $nama }}
                                </dd>

                            </div>

                        @endforeach

                    </dl>

                </div>

            </div>

        </div>

        {{-- FORM TAMBAH JABATAN --}}

        <form
            id="formTambahJabatan"
            method="POST"
            action="{{ route('hrd.jabatan.store') }}"
        >

            @csrf

            <div class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">

                {{-- NAMA JABATAN --}}

                <div class="min-w-0">

                    <label for="nama_jabatan" class="{{ $labelClass }}">
                        Nama Jabatan
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_jabatan"
                        name="nama_jabatan"
                        value="{{ old('nama_jabatan') }}"
                        placeholder="Contoh: Operator Loader Level 1"
                        autocomplete="off"
                        maxlength="255"
                        required
                        class="{{ $inputClass }}
                               @error('nama_jabatan') !border-red-400 @enderror"
                    >

                    @error('nama_jabatan')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror

                </div>

                {{-- TIPE JABATAN --}}

                <div class="min-w-0">

                    <label for="tipe_jabatan" class="{{ $labelClass }}">
                        Tipe Jabatan
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="tipe_jabatan"
                        name="tipe_jabatan"
                        required
                        class="{{ $inputClass }} cursor-pointer
                               @error('tipe_jabatan') !border-red-400 @enderror"
                    >

                        <option
                            value="operasional"
                            @selected($tipeJabatan === 'operasional')
                        >
                            Operasional
                        </option>

                        <option
                            value="struktural"
                            @selected($tipeJabatan === 'struktural')
                        >
                            Struktural
                        </option>

                    </select>

                    <small id="helpTipeJabatan" class="{{ $helpClass }}">
                        {{ $isStruktural
                            ? 'Jabatan berdasarkan hierarki struktural.'
                            : 'Jabatan berdasarkan level kompetensi.' }}
                    </small>

                    @error('tipe_jabatan')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror

                </div>

                {{-- LEVEL JABATAN --}}

                <div
                    id="wrap_level"
                    @if ($isStruktural) hidden @endif
                    class="min-w-0 [&[hidden]]:!hidden"
                >

                    <label for="level_jabatan" class="{{ $labelClass }}">
                        Level Jabatan
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="level_jabatan"
                        name="level_jabatan"
                        value="{{ old('level_jabatan', 1) }}"
                        min="0"
                        step="1"
                        placeholder="Contoh: 1"
                        @disabled($isStruktural)
                        @required(!$isStruktural)
                        class="{{ $inputClass }}
                               @error('level_jabatan') !border-red-400 @enderror"
                    >

                    <small class="{{ $helpClass }}">
                        0 = Crew, 1 = Level 1, 2 = Level 2, dan seterusnya.
                    </small>

                    @error('level_jabatan')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror

                </div>

                {{-- URUTAN STRUKTURAL --}}

                <div
                    id="wrap_urutan"
                    @unless ($isStruktural) hidden @endunless
                    class="min-w-0 [&[hidden]]:!hidden"
                >

                    <label for="urutan_struktural" class="{{ $labelClass }}">
                        Urutan Struktural
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="urutan_struktural"
                        name="urutan_struktural"
                        @disabled(!$isStruktural)
                        @required($isStruktural)
                        class="{{ $inputClass }} cursor-pointer
                               @error('urutan_struktural') !border-red-400 @enderror"
                    >

                        <option value="">
                            Pilih Urutan Struktural
                        </option>

                        @foreach ($urutanStruktural as $urutan => $nama)

                            <option
                                value="{{ $urutan }}"
                                @selected(old('urutan_struktural') == $urutan)
                            >
                                {{ $urutan }} — {{ $nama }}
                            </option>

                        @endforeach

                    </select>

                    <small class="{{ $helpClass }}">
                        Urutan menentukan hierarki kenaikan jabatan struktural.
                    </small>

                    @error('urutan_struktural')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror

                </div>

                {{-- DESKRIPSI --}}

                <div class="min-w-0 md:col-span-2">

                    <label for="deskripsi" class="{{ $labelClass }}">
                        Deskripsi

                        <span class="ml-1 text-xs font-normal text-gray-400">
                            (Opsional)
                        </span>
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="5"
                        placeholder="Masukkan deskripsi jabatan..."
                        class="box-border block min-h-[130px] w-full
                               resize-y rounded-lg border border-[#dce3dc]
                               bg-white px-3.5 py-3 text-sm leading-7
                               text-gray-800 outline-none
                               focus:border-[#4c7b58]
                               focus:ring-2 focus:ring-[#4c7b58]/15
                               @error('deskripsi') !border-red-400 @enderror"
                    >{{ old('deskripsi') }}</textarea>

                    <small class="{{ $helpClass }}">
                        Tuliskan tugas, tanggung jawab, atau ruang lingkup pekerjaan.
                    </small>

                    @error('deskripsi')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- INFORMASI --}}

            <div
                class="mt-5 rounded-lg border border-[#e0e5df]
                       bg-[#f4f6f3] px-4 py-3 text-xs text-gray-600"
            >
                Pastikan tipe jabatan, level, atau urutan struktural sudah sesuai
                sebelum menyimpan.
                Kolom bertanda <span class="text-red-600">*</span> wajib diisi.
            </div>

            {{-- TOMBOL AKSI --}}

            <div
                class="mt-6 flex flex-wrap items-center justify-end
                       gap-2.5 border-t border-[#e8ece8] pt-5"
            >

                <a
                    href="{{ route('hrd.jabatan.index') }}"
                    class="{{ $buttonClass }} min-w-[90px]
                           border-red-300 bg-white text-red-600
                           hover:border-red-600 hover:bg-red-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="{{ $buttonClass }} min-w-[160px]
                           border-[#4c7b58] bg-[#4c7b58] text-white
                           hover:border-[#2c4a3e] hover:bg-[#2c4a3e]"
                >
                    Simpan Jabatan
                </button>

            </div>

        </form>

    </section>

</div>

<script>
    (() => {

        const page = document.getElementById('tjJabatanPage');

        if (!page) return;

        const tipe = page.querySelector('#tipe_jabatan');
        const level = page.querySelector('#level_jabatan');
        const urutan = page.querySelector('#urutan_struktural');
        const wrapLevel = page.querySelector('#wrap_level');
        const wrapUrutan = page.querySelector('#wrap_urutan');
        const help = page.querySelector('#helpTipeJabatan');

        const toggleTipe = () => {

            const struktural = tipe.value === 'struktural';

            wrapLevel.hidden = struktural;
            level.disabled = struktural;
            level.required = !struktural;

            wrapUrutan.hidden = !struktural;
            urutan.disabled = !struktural;
            urutan.required = struktural;

            help.textContent = struktural
                ? 'Jabatan berdasarkan hierarki struktural.'
                : 'Jabatan berdasarkan level kompetensi.';

            tipe.classList.remove(
                '!border-[#d3e3d6]',
                '!bg-[#edf3ee]',
                '!text-[#4c7b58]',
                '!border-[#ead79c]',
                '!bg-[#fdf6df]',
                '!text-[#806719]',
                'font-semibold'
            );

            if (
                !tipe.classList.contains('!border-red-400')
            ) {

                tipe.classList.add(
                    ...(struktural
                        ? [
                            '!border-[#ead79c]',
                            '!bg-[#fdf6df]',
                            '!text-[#806719]',
                            'font-semibold'
                        ]
                        : [
                            '!border-[#d3e3d6]',
                            '!bg-[#edf3ee]',
                            '!text-[#4c7b58]',
                            'font-semibold'
                        ])
                );

            }

        };

        tipe.addEventListener('change', toggleTipe);

        toggleTipe();

    })();
</script>

@endsection