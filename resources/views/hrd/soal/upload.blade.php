
@extends('layouts.hrd')

@section('title', 'Upload Bank Soal')
@section('page_title', 'Upload Bank Soal')

@section('content')

<div class="w-full min-w-0 space-y-5">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#304c3f]">
                Upload Bank Soal
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Unggah file Excel bank soal berdasarkan departemen dan jabatan.
            </p>
        </div>

        <a href="{{ route('hrd.soal.index') }}"
           class="inline-flex h-10 items-center justify-center
                  rounded-lg border border-[#c9d4df] bg-white
                  px-5 text-sm font-semibold text-[#304c3f]
                  transition-colors duration-200
                  hover:border-[#4c7b58] hover:bg-[#4c7b58]
                  hover:text-white">
            Kembali ke Bank Soal
        </a>
    </div>


    {{-- ======================================== --}}
    {{-- PILIH DEPARTEMEN --}}
    {{-- ======================================== --}}

    @if (!$departemen)

        <section class="overflow-hidden rounded-xl border
                        border-[#e0e5df] bg-white p-5">

            <div class="mb-5 rounded-l-md rounded-r-lg
                        border-l-[5px] border-[#4c7b58]
                        bg-[#f4f6f3] px-5 py-3">

                <h2 class="text-base font-bold text-[#304c3f]">
                    Pilih Departemen
                </h2>
            </div>

            <p class="mb-5 text-sm text-gray-500">
                Pilih departemen yang akan digunakan untuk mengunggah bank soal.
            </p>

            <div class="grid grid-cols-1 gap-4
                        sm:grid-cols-2 xl:grid-cols-3">

                @forelse ($departemens as $folderDepartemen)

                    <a href="{{ route('hrd.soal.upload', [
                            'departemen_id' => $folderDepartemen->id
                        ]) }}"
                       class="group flex min-w-0 items-center
                              justify-between gap-4 rounded-xl
                              border border-[#e0e5df] bg-white
                              p-5 transition-colors duration-200
                              hover:border-[#4c7b58]
                              hover:bg-[#f4f6f3]">

                        <div class="min-w-0">
                            <h3 class="break-words text-sm
                                       font-bold text-[#304c3f]">
                                {{ $folderDepartemen->nama_departemen }}
                            </h3>

                            <p class="mt-2 text-xs text-gray-500">
                                Pilih departemen
                            </p>
                        </div>

                        <span class="shrink-0 rounded-lg border
                                     border-[#dfe5df] bg-white
                                     px-3 py-2 text-xs font-semibold
                                     text-[#304c3f]
                                     group-hover:border-[#4c7b58]
                                     group-hover:bg-[#4c7b58]
                                     group-hover:text-white">
                            Pilih
                        </span>
                    </a>

                @empty

                    <div class="col-span-full rounded-lg border
                                border-[#e0e5df] bg-[#fafbf9]
                                px-5 py-10 text-center">

                        <p class="text-sm font-semibold text-gray-700">
                            Belum ada departemen.
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Tambahkan departemen terlebih dahulu.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

    @else

        {{-- ======================================== --}}
        {{-- DEPARTEMEN TERPILIH --}}
        {{-- ======================================== --}}

        <section class="rounded-xl border border-[#e0e5df]
                        bg-white p-5">

            <div class="flex flex-col gap-3
                        sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="text-xs font-semibold text-gray-500">
                        Departemen Terpilih
                    </p>

                    <h2 class="mt-1 text-lg font-bold text-[#304c3f]">
                        {{ $departemen->nama_departemen }}
                    </h2>
                </div>

                <a href="{{ route('hrd.soal.upload') }}"
                   class="inline-flex h-10 items-center
                          justify-center rounded-lg border
                          border-[#c9d4df] bg-white px-4
                          text-sm font-semibold text-[#304c3f]
                          transition-colors duration-200
                          hover:border-[#4c7b58]
                          hover:bg-[#4c7b58]
                          hover:text-white">
                    Ganti Departemen
                </a>

            </div>
        </section>


        {{-- ======================================== --}}
        {{-- PESAN VALIDASI --}}
        {{-- ======================================== --}}

        @if ($errors->any())
            <div class="rounded-lg border border-red-200
                        bg-red-50 p-4 text-sm text-red-700">

                <p class="mb-2 font-bold">
                    Periksa kembali data upload:
                </p>

                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        @if (session('upload_errors'))
            <div class="rounded-lg border border-red-200
                        bg-red-50 p-4 text-sm text-red-700">

                <p class="mb-2 font-bold">
                    Beberapa data Excel tidak berhasil diproses:
                </p>

                <ul class="list-disc space-y-1 pl-5">
                    @foreach (session('upload_errors') as $error)
                        <li>{{ is_array($error) ? implode(' - ', $error) : $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- ======================================== --}}
        {{-- FORM DAN PANDUAN --}}
        {{-- ======================================== --}}

        <div class="grid grid-cols-1 items-start gap-5
                    xl:grid-cols-3">

            {{-- FORM UPLOAD --}}
            <section class="min-w-0 rounded-xl border
                            border-[#e0e5df] bg-white p-5
                            xl:col-span-2">

                <div class="mb-5 rounded-l-md rounded-r-lg
                            border-l-[5px] border-[#4c7b58]
                            bg-[#f4f6f3] px-5 py-3">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Form Upload Bank Soal
                    </h2>
                </div>

                <p class="mb-5 text-sm text-gray-500">
                    Pilih jabatan tujuan, lalu masukkan file Excel
                    berdasarkan level yang diperlukan.
                </p>

                @if ($jabatans->isEmpty())

                    <div class="rounded-lg border border-amber-200
                                bg-amber-50 p-4 text-sm text-amber-800">
                        Belum ada jabatan operasional level 1–5
                        atau jabatan struktural yang valid.
                    </div>

                @else

                    <form method="POST"
                          action="{{ route('hrd.soal.upload.store') }}"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                               name="departemen_id"
                               value="{{ $departemen->id }}">

                        {{-- PILIH JABATAN --}}
                        <div class="mb-5">

                            <label for="jabatan_id"
                                   class="mb-2 block text-sm
                                          font-semibold text-[#304c3f]">
                                Jabatan Tujuan
                                <span class="text-red-600">*</span>
                            </label>

                            <select id="jabatan_id"
                                    name="jabatan_id"
                                    required
                                    class="block h-11 w-full rounded-lg
                                           border border-[#dfe5df]
                                           bg-white px-3 text-sm
                                           text-gray-800 outline-none
                                           focus:border-[#4c7b58]
                                           focus:ring-2 focus:ring-[#dce8df]">

                                <option value="">
                                    -- Pilih Jabatan --
                                </option>

                                @foreach ($jabatans as $jabatan)

                                    <option value="{{ $jabatan->id }}"
                                        @selected(old('jabatan_id') == $jabatan->id)>

                                        {{ $jabatan->nama_jabatan }}
                                        {{ $jabatan->tipe_jabatan === 'struktural'
                                            ? '(Jabatan Struktural)'
                                            : '(Level '.$jabatan->level_jabatan.')' }}

                                    </option>

                                @endforeach

                            </select>
                        </div>


                        {{-- FILE EXCEL --}}
                        <div class="border-t border-[#e0e5df] pt-5">

                            <h3 class="text-sm font-bold text-[#304c3f]">
                                File Excel Bank Soal
                            </h3>

                            <p class="mb-4 mt-1 text-xs text-gray-500">
                                Kolom upload akan muncul otomatis
                                sesuai jabatan dan level yang dipilih.
                            </p>

                            <div id="file-level-container"
                                 aria-live="polite"
                                 class="space-y-3">
                            </div>

                            <div id="file-level-help"
                                 class="mt-3 rounded-lg border
                                        border-[#e0e5df] bg-[#f4f6f3]
                                        px-4 py-3 text-xs leading-5
                                        text-gray-600">

                                Pilih jabatan tujuan untuk menampilkan
                                file Excel yang harus diunggah.

                            </div>

                        </div>


                        {{-- TOMBOL AKSI --}}
                        <div class="mt-6 flex flex-wrap
                                    items-center justify-end gap-3
                                    border-t border-[#e0e5df] pt-5">

                            <a href="{{ route('hrd.soal.index') }}"
                               class="inline-flex h-11 min-w-[110px]
                                      items-center justify-center
                                      rounded-lg border border-red-300
                                      bg-white px-5 text-sm font-semibold
                                      text-red-700 transition-colors
                                      duration-200 hover:border-red-700
                                      hover:bg-red-700 hover:text-white">
                                Batal
                            </a>

                            <button id="submit-upload"
                                    type="submit"
                                    class="inline-flex h-11 min-w-[130px]
                                           items-center justify-center
                                           rounded-lg bg-[#4c7b58]
                                           px-5 text-sm font-semibold
                                           text-white transition-colors
                                           duration-200 hover:bg-[#3e6749]
                                           disabled:cursor-not-allowed
                                           disabled:bg-gray-300">
                                Upload Soal
                            </button>

                        </div>

                    </form>

                @endif

            </section>


            {{-- ======================================== --}}
            {{-- PANDUAN FORMAT EXCEL --}}
            {{-- ======================================== --}}

            <aside class="min-w-0 rounded-xl border
                          border-[#e0e5df] bg-white p-5">

                <div class="mb-5 rounded-l-md rounded-r-lg
                            border-l-[5px] border-[#4c7b58]
                            bg-[#f4f6f3] px-5 py-3">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Panduan Format Excel
                    </h2>
                </div>

                <p class="mb-5 text-xs leading-5 text-gray-500">
                    Pastikan struktur dan isi Excel sudah sesuai
                    sebelum melakukan upload.
                </p>

                {{-- KOLOM --}}
                <div class="mb-5">
                    <h3 class="mb-2 text-xs font-bold
                               uppercase tracking-wide text-[#304c3f]">
                        Kolom Excel
                    </h3>

                    <div class="rounded-lg border border-[#e0e5df]
                                bg-[#fafbf9] p-3">

                        <p class="break-words text-xs
                                  leading-6 text-gray-700">
                            nomor · prosedur pengoperasian ·
                            nilai point · pertanyaan ·
                            a · b · c · d · e · jawaban benar
                        </p>
                    </div>
                </div>

                {{-- KETENTUAN --}}
                <div class="mb-5">
                    <h3 class="mb-3 text-xs font-bold
                               uppercase tracking-wide text-[#304c3f]">
                        Ketentuan Jawaban
                    </h3>

                    <ul class="list-disc space-y-2 pl-5
                               text-xs leading-5 text-gray-600">
                        <li>
                            <strong>Pilihan Ganda:</strong>
                            satu huruf, contoh A.
                        </li>
                        <li>
                            <strong>Multi Jawaban:</strong>
                            beberapa huruf, contoh AB, ACD, ABDE.
                        </li>
                        <li>
                            <strong>Benar/Salah:</strong>
                            1 untuk benar, 0 untuk salah.
                        </li>
                        <li>
                            Kolom <strong>e</strong> bersifat opsional.
                            Pilihan boleh A–D atau A–E.
                        </li>
                        <li>
                            Kolom a–e tidak perlu diisi
                            pada soal Benar/Salah.
                        </li>
                        <li>
                            Nilai point berupa angka, misalnya 1 atau 0.5.
                        </li>
                        <li>
                            Prosedur pengoperasian berupa teks nama prosedur.
                        </li>
                    </ul>
                </div>

                {{-- JUMLAH SOAL --}}
                <div class="border-t border-[#e0e5df] pt-5">

                    <h3 class="mb-3 text-xs font-bold
                               uppercase tracking-wide text-[#304c3f]">
                        SOP Jumlah Soal
                    </h3>

                    <div class="space-y-2">

                        <div class="flex items-center justify-between
                                    gap-3 rounded-lg bg-[#f4f6f3]
                                    px-3 py-3">

                            <span class="text-xs text-gray-600">
                                Level 1
                            </span>

                            <span class="text-xs font-bold text-[#304c3f]">
                                150 Soal
                            </span>
                        </div>

                        <div class="flex items-center justify-between
                                    gap-3 rounded-lg bg-[#f4f6f3]
                                    px-3 py-3">

                            <span class="text-xs text-gray-600">
                                Level 2–5
                            </span>

                            <span class="text-xs font-bold text-[#304c3f]">
                                50 Soal / Level
                            </span>
                        </div>

                    </div>
                </div>

                {{-- INFORMASI TAMBAHAN --}}
                <div class="mt-5 border-t border-[#e0e5df] pt-5
                            text-xs leading-6 text-gray-600">

                    <p>
                        Untuk jabatan operasional, unggah satu file
                        Excel setiap level dari Level 1 sampai
                        level jabatan tujuan.
                    </p>

                    <p class="mt-3">
                        Untuk jabatan struktural, unggah satu file
                        Excel khusus jabatan tersebut.
                    </p>

                    <p class="mt-3 font-semibold text-[#4c7b58]">
                        Bank soal yang sudah diunggah sebelumnya
                        tetap ditambahkan.
                    </p>

                </div>

            </aside>

        </div>

    @endif

</div>


{{-- ======================================== --}}
{{-- JAVASCRIPT UPLOAD FILE DINAMIS --}}
{{-- ======================================== --}}

@if ($departemen && $jabatans->isNotEmpty())

<script>
document.addEventListener('DOMContentLoaded', function () {

    const bankJabatans = {{ \Illuminate\Support\Js::from($bankJabatans) }};

    const jabatanSelect = document.getElementById('jabatan_id');
    const fileLevelContainer = document.getElementById('file-level-container');
    const fileLevelHelp = document.getElementById('file-level-help');
    const submitUpload = document.getElementById('submit-upload');

    function renderFileLevels() {

        fileLevelContainer.replaceChildren();
        submitUpload.disabled = false;

        const jabatanTujuan = bankJabatans.find(
            jabatan => String(jabatan.id) === jabatanSelect.value
        );

        if (!jabatanTujuan) {
            fileLevelHelp.textContent =
                'Pilih jabatan tujuan untuk menampilkan file yang harus diunggah.';

            submitUpload.disabled = true;
            return;
        }

        const isStruktural = jabatanTujuan.tipe === 'struktural';

        fileLevelHelp.textContent = isStruktural
            ? 'Unggah satu file Excel khusus jabatan struktural ini. Maksimal 5 MB.'
            : `Unggah satu file Excel untuk setiap level 1 sampai ${jabatanTujuan.level}. Maksimal 5 MB per file.`;

        for (let level = 1; level <= jabatanTujuan.level; level++) {

            const jabatanLevelMatches = bankJabatans.filter(
                jabatan =>
                    jabatan.nama_dasar === jabatanTujuan.nama_dasar &&
                    jabatan.level === level
            );

            if (jabatanLevelMatches.length !== 1) {

                const error = document.createElement('p');

                error.className =
                    'rounded-lg border border-red-200 bg-red-50 ' +
                    'p-3 text-sm text-red-700';

                error.textContent =
                    `Data jabatan Level ${level} tidak ditemukan atau tidak unik. Periksa data jabatan.`;

                fileLevelContainer.append(error);
                submitUpload.disabled = true;
                continue;
            }

            const jabatanLevel = jabatanLevelMatches[0];

            const wrapper = document.createElement('div');
            wrapper.className =
                'rounded-lg border border-[#e0e5df] ' +
                'bg-[#fafbf9] p-4';

            const label = document.createElement('label');
            label.htmlFor = `file_excel_${level}`;

            label.className =
                'mb-2 block text-sm font-semibold text-[#304c3f]';

            label.textContent = isStruktural
                ? `File Excel Jabatan — ${jabatanLevel.nama}`
                : `File Excel Level ${level} — ${jabatanLevel.nama} (maks. ${level === 1 ? 150 : 50} soal)`;

            const input = document.createElement('input');

            input.id = `file_excel_${level}`;
            input.name = `file_excel[${level}]`;
            input.type = 'file';
            input.accept = '.xlsx,.xls';
            input.required = true;

            input.className =
                'block w-full rounded-lg border border-[#dfe5df] ' +
                'bg-white p-2 text-sm text-gray-700 ' +
                'file:mr-3 file:rounded-md file:border-0 ' +
                'file:bg-[#e8eee9] file:px-4 file:py-2 ' +
                'file:text-xs file:font-semibold file:text-[#304c3f] ' +
                'hover:file:bg-[#dce8df]';

            wrapper.append(label, input);
            fileLevelContainer.append(wrapper);
        }
    }

    jabatanSelect.addEventListener('change', renderFileLevels);

    renderFileLevels();
});
</script>

@endif

@endsection
