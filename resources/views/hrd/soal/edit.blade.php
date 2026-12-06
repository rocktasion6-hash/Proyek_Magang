
@extends('layouts.hrd')

@section('title', 'Edit Soal')
@section('page_title', 'Edit Soal')

@section('content')

@php
    $kodePilihan = ['A', 'B', 'C', 'D', 'E'];

    // Urutkan sesuai kode agar pilihan dan kunci tidak tertukar.
    $pilihanTersimpan = $soal->pilihanJawabans->keyBy('kode');

    // Jika validasi gagal, gunakan kembali input sebelumnya.
    $pilihanAwal = collect($kodePilihan)
        ->map(function ($kode, $index) use ($pilihanTersimpan) {
            return [
                'teks_jawaban' => old(
                    "pilihan.{$index}.teks_jawaban",
                    $pilihanTersimpan->get($kode)?->teks_jawaban ?? ''
                ),
            ];
        })
        ->all();

    $kunciTersimpan = collect($kodePilihan)
        ->filter(function ($kode) use ($pilihanTersimpan) {
            return (bool) (
                $pilihanTersimpan->get($kode)?->is_benar ?? false
            );
        })
        ->map(function ($kode) use ($kodePilihan) {
            return (string) (array_search($kode, $kodePilihan, true) + 1);
        })
        ->values()
        ->all();

    $kunciAwal = array_map(
        'strval',
        (array) old('jawaban_benar', $kunciTersimpan)
    );

    $tipeAwal = old('tipe_soal', $soal->tipe_soal);
@endphp

<div class="mx-auto w-full max-w-5xl space-y-5">

    {{-- ========================================== --}}
    {{-- HEADER --}}
    {{-- ========================================== --}}
    <div class="flex flex-col gap-4 border-b border-[#dfe5df] pb-5
                sm:flex-row sm:items-start sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#304c3f]">
                Edit Soal
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi pertanyaan dan kunci jawaban soal.
            </p>
        </div>

        <a
            href="{{ route('hrd.soal.index') }}"
            class="inline-flex h-12 shrink-0 items-center
                   justify-center self-start rounded-lg
                   border border-[#bfcbbf] bg-[#f4f6f3]
                   px-7 text-sm font-semibold text-[#304c3f]
                   transition-colors duration-200
                   hover:border-[#4c7b58]
                   hover:bg-[#4c7b58]
                   hover:text-white"
        >
            Kembali
        </a>
    </div>

    {{-- ========================================== --}}
    {{-- PESAN VALIDASI --}}
    {{-- ========================================== --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200
                    bg-red-50 p-4 text-red-700">

            <p class="mb-2 text-sm font-semibold">
                Periksa kembali data soal.
            </p>

            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- ========================================== --}}
    {{-- FORM EDIT SOAL --}}
    {{-- ========================================== --}}
    <form
        id="form-edit-soal"
        method="POST"
        action="{{ route('hrd.soal.update', $soal) }}"
        class="space-y-5"
    >

        @csrf
        @method('PUT')

        {{-- ====================================== --}}
        {{-- INFORMASI SOAL --}}
        {{-- ====================================== --}}
        <section class="rounded-xl border border-[#dfe5df]
                        bg-white p-5 sm:p-6">

            <div class="mb-5 overflow-hidden rounded-lg
                        bg-[#f4f6f3]">

                <div class="rounded-l-md border-l-[5px]
                            border-[#4c7b58] px-5 py-3">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Informasi Soal
                    </h2>

                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- JABATAN --}}
                <div>
                    <label
                        for="jabatan_id"
                        class="mb-2 block text-sm font-semibold
                               text-[#304c3f]"
                    >
                        Jabatan
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="jabatan_id"
                        name="jabatan_id"
                        required
                        class="h-11 w-full rounded-lg border
                               border-[#dfe5df] bg-white px-4
                               text-sm text-gray-800 outline-none
                               focus:border-[#4c7b58]
                               focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                        <option value="">
                            Pilih Jabatan
                        </option>

                        @foreach ($jabatans as $jabatan)
                            <option
                                value="{{ $jabatan->id }}"
                                @selected(
                                    old(
                                        'jabatan_id',
                                        $soal->jabatan_id
                                    ) == $jabatan->id
                                )
                            >
                                {{ $jabatan->nama_jabatan }}

                                {{ $jabatan->tipe_jabatan === 'struktural'
                                    ? '(Struktural)'
                                    : '(Level ' . $jabatan->level_jabatan . ')' }}
                            </option>
                        @endforeach
                    </select>

                    @error('jabatan_id')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- NAMA PROSEDUR --}}
                <div>
                    <label
                        for="nama_prosedur"
                        class="mb-2 block text-sm font-semibold
                               text-[#304c3f]"
                    >
                        Nama Prosedur
                    </label>

                    <input
                        id="nama_prosedur"
                        type="text"
                        name="nama_prosedur"
                        value="{{ old('nama_prosedur', $soal->nama_prosedur) }}"
                        placeholder="Contoh: Prosedur Pengoperasian Conveyor"
                        class="h-11 w-full rounded-lg border
                               border-[#dfe5df] bg-white px-4
                               text-sm text-gray-800 outline-none
                               placeholder:text-gray-400
                               focus:border-[#4c7b58]
                               focus:ring-2 focus:ring-[#4c7b58]/10"
                    >

                    @error('nama_prosedur')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- TIPE SOAL --}}
                <div>
                    <label
                        for="tipe_soal"
                        class="mb-2 block text-sm font-semibold
                               text-[#304c3f]"
                    >
                        Tipe Soal
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="tipe_soal"
                        name="tipe_soal"
                        required
                        class="h-11 w-full rounded-lg border
                               border-[#dfe5df] bg-white px-4
                               text-sm text-gray-800 outline-none
                               focus:border-[#4c7b58]
                               focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                        <option
                            value="pilihan_ganda"
                            @selected($tipeAwal === 'pilihan_ganda')
                        >
                            Pilihan Ganda
                        </option>

                        <option
                            value="multi_jawaban"
                            @selected($tipeAwal === 'multi_jawaban')
                        >
                            Multi Jawaban
                        </option>

                        <option
                            value="benar_salah"
                            @selected($tipeAwal === 'benar_salah')
                        >
                            Benar / Salah
                        </option>
                    </select>

                    @error('tipe_soal')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- NILAI POIN --}}
                <div>
                    <label
                        for="nilai_point"
                        class="mb-2 block text-sm font-semibold
                               text-[#304c3f]"
                    >
                        Nilai Poin
                    </label>

                    <input
                        id="nilai_point"
                        type="number"
                        name="nilai_point"
                        value="{{ old('nilai_point', $soal->nilai_point) }}"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 1"
                        class="h-11 w-full rounded-lg border
                               border-[#dfe5df] bg-white px-4
                               text-sm text-gray-800 outline-none
                               focus:border-[#4c7b58]
                               focus:ring-2 focus:ring-[#4c7b58]/10"
                    >

                    @error('nilai_point')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- PERTANYAAN --}}
                <div class="md:col-span-2">
                    <label
                        for="pertanyaan"
                        class="mb-2 block text-sm font-semibold
                               text-[#304c3f]"
                    >
                        Pertanyaan
                        <span class="text-red-600">*</span>
                    </label>

                    <textarea
                        id="pertanyaan"
                        name="pertanyaan"
                        rows="5"
                        minlength="5"
                        required
                        placeholder="Tuliskan pertanyaan..."
                        class="w-full resize-y rounded-lg border
                               border-[#dfe5df] bg-white px-4
                               py-3 text-sm leading-6 text-gray-800
                               outline-none
                               placeholder:text-gray-400
                               focus:border-[#4c7b58]
                               focus:ring-2 focus:ring-[#4c7b58]/10"
                    >{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>

                    @error('pertanyaan')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>
        </section>

        {{-- ====================================== --}}
        {{-- PILIHAN DAN KUNCI JAWABAN --}}
        {{-- ====================================== --}}
        <section class="rounded-xl border border-[#dfe5df]
                        bg-white p-5 sm:p-6">

            <div class="mb-5 overflow-hidden rounded-lg
                        bg-[#f4f6f3]">

                <div class="rounded-l-md border-l-[5px]
                            border-[#4c7b58] px-5 py-3">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Pilihan dan Kunci Jawaban
                    </h2>

                </div>
            </div>

            <p
                id="petunjuk-jawaban"
                class="mb-5 text-sm leading-6 text-gray-500"
            >
                Semua pilihan wajib diisi dan pilih jawaban yang benar.
            </p>

            {{-- PILIHAN DIBUAT OLEH JAVASCRIPT --}}
            <div
                id="pilihanContainer"
                class="space-y-3"
            ></div>

            {{-- CATATAN --}}
            <div class="mt-5 rounded-lg border border-[#dfe5df]
                        bg-[#f4f6f3] px-4 py-3">

                <p class="text-sm leading-6 text-[#526458]">
                    <span class="font-semibold text-[#304c3f]">
                        Ketentuan:
                    </span>

                    Pilihan Ganda wajib mengisi pilihan A–E
                    dan memilih satu jawaban benar.

                    Multi Jawaban wajib mengisi pilihan A–E
                    dan memilih minimal dua jawaban benar.

                    Benar / Salah menggunakan dua pilihan
                    otomatis dengan satu jawaban benar.
                </p>
            </div>

        </section>

        {{-- ====================================== --}}
        {{-- TOMBOL AKSI --}}
        {{-- ====================================== --}}
        <div class="flex flex-col-reverse gap-3
                    rounded-xl border border-[#dfe5df]
                    bg-white p-5
                    sm:flex-row sm:items-center
                    sm:justify-end">

            <a
                href="{{ route('hrd.soal.index') }}"
                class="inline-flex h-11 min-w-[140px]
                       items-center justify-center rounded-lg
                       border border-red-300 bg-white
                       px-6 text-sm font-semibold text-red-700
                       transition-colors duration-200
                       hover:border-red-700
                       hover:bg-red-700
                       hover:text-white"
            >
                Batal
            </a>

            <button
                type="submit"
                id="btn-simpan-soal"
                class="inline-flex h-11 min-w-[180px]
                       items-center justify-center rounded-lg
                       bg-[#4c7b58] px-6
                       text-sm font-semibold text-white
                       transition-colors duration-200
                       hover:bg-[#304c3f]"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

{{-- ============================================== --}}
{{-- JAVASCRIPT EDIT SOAL --}}
{{-- ============================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tipeSelect = document.getElementById('tipe_soal');
    const container = document.getElementById('pilihanContainer');
    const petunjuk = document.getElementById('petunjuk-jawaban');
    const form = document.getElementById('form-edit-soal');

    // Data soal yang sudah tersimpan.
    const pilihanAwal = {{ \Illuminate\Support\Js::from($pilihanAwal) }};
    const kunciAwal = {{ \Illuminate\Support\Js::from($kunciAwal) }};

    const kodePilihan = ['A', 'B', 'C', 'D', 'E'];

    // ==========================================
    // AMBIL DATA DARI FORM SEBELUM DIRERENDER
    // ==========================================
    function ambilDataForm() {
        const teksPilihan = [];
        const kunci = [];

        container.querySelectorAll(
            '[data-teks-pilihan]'
        ).forEach(input => {
            teksPilihan[Number(input.dataset.index)] =
                input.value;
        });

        container.querySelectorAll(
            'input[name="jawaban_benar[]"]:checked'
        ).forEach(input => {
            kunci.push(String(input.value));
        });

        return {
            pilihan: teksPilihan,
            kunci: kunci
        };
    }

    // ==========================================
    // BUAT SATU BARIS PILIHAN JAWABAN
    // ==========================================
    function buatBarisPilihan(
        index,
        tipe,
        teks,
        checked
    ) {
        const kode = kodePilihan[index];

        const baris = document.createElement('div');

        baris.className =
            'flex flex-col gap-3 rounded-lg ' +
            'border border-[#dfe5df] bg-[#fafbf9] ' +
            'p-4 sm:flex-row sm:items-center';

        // Kode A, B, C, D, E.
        const kodeLabel = document.createElement('span');

        kodeLabel.className =
            'w-6 shrink-0 text-sm font-bold text-[#304c3f]';

        kodeLabel.textContent = `${kode}.`;

        // Wrapper isi pilihan.
        const isi = document.createElement('div');

        isi.className =
            'flex min-w-0 flex-1 items-center gap-3';

        isi.append(kodeLabel);

        // Input nilai pilihan.
        const teksInput = document.createElement('input');

        teksInput.name =
            `pilihan[${index}][teks_jawaban]`;

        teksInput.value = teks;

        teksInput.dataset.teksPilihan = 'true';
        teksInput.dataset.index = String(index);

        // Semua pilihan yang dikirim wajib terisi.
        teksInput.required = true;

        if (tipe === 'benar_salah') {

            // Benar / Salah otomatis, tanpa input teks.
            teksInput.type = 'hidden';

            const labelJawaban = document.createElement('span');

            labelJawaban.className =
                'text-sm font-medium text-gray-800';

            labelJawaban.textContent = teks;

            isi.append(labelJawaban, teksInput);

        } else {

            teksInput.type = 'text';

            teksInput.placeholder =
                `Masukkan jawaban ${kode}`;

            teksInput.className =
                'h-11 min-w-0 flex-1 rounded-lg ' +
                'border border-[#dfe5df] bg-white ' +
                'px-4 text-sm text-gray-800 ' +
                'outline-none placeholder:text-gray-400 ' +
                'focus:border-[#4c7b58]';

            isi.append(teksInput);
        }

        // Kunci jawaban.
        const labelKunci = document.createElement('label');

        labelKunci.className =
            'flex shrink-0 cursor-pointer items-center ' +
            'gap-2 text-xs font-semibold text-[#304c3f]';

        const inputKunci = document.createElement('input');

        inputKunci.type =
            tipe === 'multi_jawaban'
                ? 'checkbox'
                : 'radio';

        inputKunci.name = 'jawaban_benar[]';
        inputKunci.value = String(index + 1);

        inputKunci.checked = checked;

        inputKunci.className =
            'h-4 w-4 shrink-0 accent-[#4c7b58]';

        labelKunci.append(
            inputKunci,
            document.createTextNode('Jawaban Benar')
        );

        baris.append(isi, labelKunci);

        return baris;
    }

    // ==========================================
    // RENDER PILIHAN JAWABAN
    // ==========================================
    function renderPilihan(
        gunakanDataAwal = false,
        dataSebelumnya = null
    ) {
        const tipe = tipeSelect.value;

        container.replaceChildren();

        const jumlahPilihan =
            tipe === 'benar_salah' ? 2 : 5;

        if (tipe === 'multi_jawaban') {
            petunjuk.textContent =
                'Isi semua pilihan A–E dan centang minimal dua jawaban benar.';
        } else if (tipe === 'benar_salah') {
            petunjuk.textContent =
                'Pilih satu kunci jawaban: Benar atau Salah.';
        } else {
            petunjuk.textContent =
                'Isi semua pilihan A–E dan pilih tepat satu jawaban benar.';
        }

        const sumberPilihan = gunakanDataAwal
            ? pilihanAwal.map(pilihan =>
                pilihan.teks_jawaban ?? ''
            )
            : (dataSebelumnya?.pilihan ?? []);

        const sumberKunci = gunakanDataAwal
            ? kunciAwal
            : (dataSebelumnya?.kunci ?? []);

        for (let i = 0; i < jumlahPilihan; i++) {

            let teksJawaban = '';

            if (tipe === 'benar_salah') {
                teksJawaban = i === 0 ? 'Benar' : 'Salah';
            } else {
                teksJawaban = sumberPilihan[i] ?? '';
            }

            const checked = sumberKunci.includes(
                String(i + 1)
            );

            const baris = buatBarisPilihan(
                i,
                tipe,
                teksJawaban,
                checked
            );

            container.append(baris);
        }
    }

    // ==========================================
    // KETIKA TIPE SOAL DIGANTI
    // ==========================================
    tipeSelect.addEventListener('change', function () {

        const dataSebelumnya = ambilDataForm();

        // Pertahankan teks saat berpindah
        // antara PG dan Multi Jawaban.
        // Untuk Benar/Salah, pilihan otomatis.
        renderPilihan(
            false,
            dataSebelumnya
        );
    });

    // ==========================================
    // VALIDASI SEBELUM SUBMIT
    // ==========================================
    form.addEventListener('submit', function (event) {

        const tipe = tipeSelect.value;

        const pilihan = Array.from(
            container.querySelectorAll(
                '[data-teks-pilihan]'
            )
        );

        const kunci = Array.from(
            container.querySelectorAll(
                'input[name="jawaban_benar[]"]:checked'
            )
        );

        // Semua pilihan yang dikirim wajib diisi.
        const pilihanKosong = pilihan.find(
            input => !input.value.trim()
        );

        if (pilihanKosong) {
            event.preventDefault();

            alert(
                'Semua pilihan jawaban wajib diisi.'
            );

            if (pilihanKosong.type !== 'hidden') {
                pilihanKosong.focus();
            }

            return;
        }

        // Validasi jumlah pilihan.
        if (
            tipe !== 'benar_salah' &&
            pilihan.length !== 5
        ) {
            event.preventDefault();

            alert(
                'Pilihan Ganda dan Multi Jawaban harus memiliki pilihan A sampai E.'
            );

            return;
        }

        if (
            tipe === 'benar_salah' &&
            pilihan.length !== 2
        ) {
            event.preventDefault();

            alert(
                'Tipe Benar/Salah harus memiliki dua pilihan.'
            );

            return;
        }

        // Validasi kunci jawaban.
        if (tipe === 'multi_jawaban') {

            if (kunci.length < 2) {
                event.preventDefault();

                alert(
                    'Multi Jawaban harus memiliki minimal dua jawaban benar.'
                );

                return;
            }

        } else {

            if (kunci.length !== 1) {
                event.preventDefault();

                alert(
                    'Pilih tepat satu jawaban benar.'
                );

                return;
            }
        }
    });

    // ==========================================
    // TAMPILKAN DATA TERSIMPAN
    // ==========================================
    renderPilihan(true);

});
</script>

@endsection
