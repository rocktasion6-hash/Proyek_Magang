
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

            
{{-- PENCARIAN DEPARTEMEN --}}
<div class="mb-5">
    <label
        for="cari-departemen-upload"
        class="mb-2 block text-sm font-semibold text-[#304c3f]"
    >
        Cari Departemen
    </label>

    <input
        type="search"
        id="cari-departemen-upload"
        placeholder="Cari nama departemen..."
        autocomplete="off"
        class="h-11 w-full rounded-lg border border-[#dfe5df]
               bg-white px-4 text-sm text-gray-700
               outline-none transition-colors
               placeholder:text-gray-400
               focus:border-[#4c7b58]
               focus:ring-2 focus:ring-[#4c7b58]/10"
    >

    <p
        id="jumlah-departemen-upload"
        class="mt-2 text-xs text-gray-500"
        aria-live="polite"
    >
        Tersedia {{ $departemens->count() }} departemen.
    </p>
</div>


            
<div
    id="daftar-departemen-upload"
    class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3"
>

                
@forelse ($departemens as $folderDepartemen)

    <a
        href="{{ route('hrd.soal.upload', [
            'departemen_id' => $folderDepartemen->id
        ]) }}"
        data-nama-departemen="{{ $folderDepartemen->nama_departemen }}"
        class="kartu-departemen-upload group flex min-w-0
               items-center justify-between gap-4 rounded-xl
               border border-[#e0e5df] bg-white p-5
               transition-colors duration-200
               hover:border-[#4c7b58] hover:bg-[#f4f6f3]"
    >

                        <div class="min-w-0">
                            <h3 class="break-words text-sm
                                       font-bold text-[#304c3f]">
                                {{ $folderDepartemen->nama_departemen }}
                            </h3>

                            <p class="mt-2 text-xs text-gray-500">
                                Pilih departemen
                            </p>
                        </div>

{{-- KONDISI PENCARIAN TIDAK DITEMUKAN --}}
<div
    id="departemen-upload-tidak-ditemukan"
    class="hidden rounded-lg border border-[#e0e5df]
           bg-[#fafbf9] px-5 py-10 text-center"
>
    <p class="text-sm font-semibold text-[#304c3f]">
        Departemen tidak ditemukan
    </p>

    <p class="mt-2 text-xs text-gray-500">
        Periksa kembali kata kunci pencarian.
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
                    Unggah Excel asli perusahaan (.xls atau .xlsx) tanpa mengubah judul,
                    petunjuk, header Mandarin, maupun posisi kolom.
                    Header berada pada baris 3 dan soal dimulai pada baris 4.
                </p>

                <div class="mb-5 overflow-x-auto rounded-lg border border-[#e0e5df]">
                    <table class="w-full text-left text-xs leading-5">
                        <thead class="bg-[#f4f6f3] text-[#304c3f]">
                            <tr><th class="px-3 py-2">Kolom</th><th class="px-3 py-2">Header asli</th></tr>
                        </thead>
                        <tbody class="divide-y divide-[#e0e5df] text-gray-700">
                            @foreach (['A' => 'Nomor (tanpa header)', 'B' => '知识点', 'C' => '题型', 'D' => '难度', 'E' => '分数', 'F' => '题目内容', 'G' => '可选项A', 'H' => '可选项B', 'I' => '可选项C', 'J' => '可选项D', 'K' => '可选项E', 'L–U' => '可选项F – 可选项O', 'V' => '正确答案', 'W' => '说明', 'X' => '大题行号', 'Y' => '试卷题型说明', 'Z' => '有效期'] as $kolom => $header)
                                <tr><td class="px-3 py-1.5 font-medium">{{ $kolom }}</td><td class="px-3 py-1.5">{{ $header }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mb-5">
                    <h3 class="mb-3 text-xs font-bold uppercase tracking-wide text-[#304c3f]">Ketentuan Jawaban</h3>
                    <ul class="list-disc space-y-2 pl-5 text-xs leading-5 text-gray-600">
                        <li><strong>单选题 — Pilihan Ganda:</strong> satu huruf, contoh A.</li>
                        <li><strong>多选题 — Multi Jawaban:</strong> beberapa huruf tanpa pemisah, contoh ABC.</li>
                        <li><strong>判断题 — Benar/Salah:</strong> 1 untuk benar, 0 untuk salah; kolom pilihan kosong.</li>
                        <li>Kolom pilihan A–E didukung. Kolom F–O tetap pada template dan harus kosong.</li>
                        <li>Nilai poin pada kolom E berupa bilangan bulat nonnegatif.</li>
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

{{-- PENCARIAN DEPARTEMEN UPLOAD BANK SOAL --}}
@if (!$departemen)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputPencarian = document.getElementById(
        'cari-departemen-upload'
    );

    const daftarDepartemen = document.getElementById(
        'daftar-departemen-upload'
    );

    const infoJumlah = document.getElementById(
        'jumlah-departemen-upload'
    );

    const pesanKosong = document.getElementById(
        'departemen-upload-tidak-ditemukan'
    );

    if (
        !inputPencarian ||
        !daftarDepartemen ||
        !infoJumlah ||
        !pesanKosong
    ) {
        return;
    }

    const kartuDepartemen = Array.from(
        daftarDepartemen.querySelectorAll(
            '.kartu-departemen-upload'
        )
    );

    function normalisasiTeks(teks) {
        return String(teks)
            .toLocaleLowerCase('id-ID')
            .trim()
            .replace(/\s+/g, ' ');
    }

    function filterDepartemen() {
        const kataKunci = normalisasiTeks(
            inputPencarian.value
        );

        let jumlahCocok = 0;

        kartuDepartemen.forEach(function (kartu) {
            const nama = normalisasiTeks(
                kartu.dataset.namaDepartemen || ''
            );

            const cocok = nama.includes(kataKunci);

            kartu.classList.toggle('hidden', !cocok);

            if (cocok) {
                jumlahCocok++;
            }
        });

        infoJumlah.textContent =
            jumlahCocok + ' dari ' +
            kartuDepartemen.length +
            ' departemen ditampilkan.';

        pesanKosong.classList.toggle(
            'hidden',
            jumlahCocok !== 0 ||
            kartuDepartemen.length === 0
        );
    }

    inputPencarian.addEventListener(
        'input',
        filterDepartemen
    );

    filterDepartemen();
});
</script>
@endif



@endsection
