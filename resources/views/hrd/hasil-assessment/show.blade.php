@extends('layouts.hrd')

@section('title', 'Detail Hasil Penilaian')
@section('page_title', 'Detail Hasil Penilaian')
@section('page_description', 'Informasi nilai, analisis kesalahan, dan detail jawaban assessment karyawan.')

@section('content')

@php
/*
|--------------------------------------------------------------------------
| DATA HASIL ASSESSMENT
|--------------------------------------------------------------------------
*/

$peserta = $hasilAssessment->assessmentPeserta;
$karyawan = $peserta->karyawan;
$assessment = $peserta->assessment;
$jawabans = $peserta->jawabans;
$soals = $assessment->soals;

$isLulus = $hasilAssessment->status === 'lulus';

/*
|--------------------------------------------------------------------------
| INFORMASI JABATAN BERDASARKAN RIWAYAT ASSESSMENT
|--------------------------------------------------------------------------
*/

$jabatanAwal = '-';
$jabatanTujuan = $assessment->jabatan?->nama_jabatan ?? '-';

// Prioritas: pengajuan yang disetujui untuk hasil assessment ini.
// Jabatan asal disimpan sebelum jabatan aktif karyawan diperbarui.
$pengajuanJabatan = $hasilAssessment
    ->pengajuanPengembangans()
    ->with(['jabatanAsal', 'jabatanTujuan'])
    ->where('karyawan_id', $karyawan->id)
    ->whereIn('jenis_pengajuan', [
        'pemindahan_jabatan',
        'peningkatan_skill',
        'kenaikan_jabatan',
    ])
    ->where('status', 'disetujui')
    ->orderBy('id')
    ->first();

if ($pengajuanJabatan) {
    $jabatanAwal = $pengajuanJabatan->jabatanAsal?->nama_jabatan ?? '-';
    $jabatanTujuan = $pengajuanJabatan->jabatanTujuan?->nama_jabatan
        ?? $jabatanTujuan;
} else {
    // Assessment tidak lulus atau belum disetujui:
    // cari jabatan yang ditempati pada saat ujian dimulai.
    $waktuUjian = $peserta->waktu_mulai
        ?? $hasilAssessment->waktu_mulai
        ?? $hasilAssessment->tanggal_ujian;

    if ($waktuUjian) {
        $waktuUjian = \Carbon\Carbon::parse($waktuUjian);
        $tanggalUjian = $waktuUjian->toDateString();

        $riwayatJabatan = $karyawan->riwayatJabatans()
            ->with('jabatan')
            ->whereDate('tanggal_mulai', '<=', $tanggalUjian)
            ->where('created_at', '<=', $waktuUjian)
            ->where(function ($query) use ($tanggalUjian) {
                $query->whereNull('tanggal_selesai')
                    ->orWhereDate('tanggal_selesai', '>=', $tanggalUjian);
            })
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $jabatanAwal = $riwayatJabatan?->jabatan?->nama_jabatan ?? '-';
    }
}

$kategoriLabels = [
'peraturan_perusahaan' => 'PP',
'pengoperasian_jabatan' => 'SOP',
'keselamatan_kerja' => 'K3',
];

$kategoriNama = [
'peraturan_perusahaan' => 'PP - Peraturan Perusahaan',
'pengoperasian_jabatan' => 'SOP - Prosedur Pengoperasian Jabatan',
'keselamatan_kerja' => 'K3 - Keselamatan dan Kesehatan Kerja',
];

$tipeLabels = [
'pilihan_ganda' => 'Pilihan Ganda',
'multi_jawaban' => 'Multi Jawaban',
'benar_salah' => 'Benar/Salah',
];

$normalisasiTipe = function ($tipe) {
return match ($tipe) {
'pilihan_tunggal', 'pg' => 'pilihan_ganda',
'mj' => 'multi_jawaban',
'bs', 'true_false' => 'benar_salah',
default => $tipe,
};
};

$urutanTipe = [
'pilihan_ganda' => 1,
'multi_jawaban' => 2,
'benar_salah' => 3,
];

$urutanKategori = [
'peraturan_perusahaan' => 1,
'pengoperasian_jabatan' => 2,
'keselamatan_kerja' => 3,
];

/*
|--------------------------------------------------------------------------
| CLASS TAILWIND
|--------------------------------------------------------------------------
*/

$sectionClass = '
box-border w-full min-w-0 max-w-full
rounded-xl border border-[#e0e5df]
bg-white p-4 sm:p-5
';

$sectionTitleClass = '
relative flex min-h-[46px]
items-center rounded-lg
bg-[#f4f6f3]
py-3 pl-5 pr-4
';

$sectionLineClass = '
absolute bottom-2 top-2 left-0
w-[5px] rounded-full
bg-[#4c7b58]
';

$buttonClass = '
inline-flex h-10 shrink-0
cursor-pointer items-center justify-center
gap-2 whitespace-nowrap rounded-lg
border px-4 text-sm font-semibold
transition-colors duration-200
focus-visible:outline
focus-visible:outline-2
focus-visible:outline-offset-2
';

$greenButtonClass = '
border-[#4c7b58] bg-[#4c7b58]
text-white
hover:border-[#2c4a3e]
hover:bg-[#2c4a3e]
focus-visible:outline-[#4c7b58]
';

$outlineButtonClass = '
border-[#c9d4df] bg-white
text-[#304c3f]
hover:border-[#4c7b58]
hover:bg-[#f4f6f3]
focus-visible:outline-[#4c7b58]
';

$inputClass = '
box-border block h-10 w-full min-w-0
rounded-lg border border-[#dce3dc]
bg-white px-3
text-sm text-gray-800
outline-none placeholder:text-gray-400
transition-colors duration-200
focus:border-[#4c7b58]
focus:ring-2 focus:ring-[#4c7b58]/15
';

$tableHeaderClass = '
px-4 py-3.5 text-xs
font-bold text-[#304c3f]
align-middle
';

$tableBodyClass = '
px-4 py-4 text-sm
align-middle leading-relaxed
';

/*
|--------------------------------------------------------------------------
| URUTAN SOAL
|--------------------------------------------------------------------------
*/

$soalTerurut = $soals
->sortBy(function ($soal) use (
$normalisasiTipe,
$urutanTipe
) {
$tipe = $normalisasiTipe($soal->tipe_soal);

return sprintf(
'%02d-%08d',
$urutanTipe[$tipe] ?? 99,
$soal->pivot->nomor_soal ?? 9999
);
})
->values();

/*
|--------------------------------------------------------------------------
| REKAP KESALAHAN
|--------------------------------------------------------------------------
*/

$rekapKesalahan = [];

foreach ($kategoriLabels as $kategori => $label) {
foreach ($tipeLabels as $tipe => $namaTipe) {

$rekapKesalahan[$kategori][$tipe] = [
'benar' => 0,
'salah' => 0,
];

}
}

/*
|--------------------------------------------------------------------------
| ANALISIS POIN PENGETAHUAN
|--------------------------------------------------------------------------
*/

$analisisPengetahuan = [];

foreach ($kategoriNama as $kategori => $nama) {

$soalKategori = $soals
->where('tipe_prosedur', $kategori);

$poinMaksimal = 0;
$poinPeserta = 0;

foreach ($soalKategori as $soal) {

$bobot = $assessment->nilaiPointUntukSoal($soal);

$poinMaksimal += $bobot;

$dipilih = $jawabans
->where('soal_id', $soal->id)
->pluck('pilihan_jawaban_id')
->filter(fn ($id) => $id !== null)
->map(fn ($id) => (string) $id)
->unique()
->sort()
->values()
->all();

$kunci = $soal->pilihanJawabans
->where('is_benar', true)
->pluck('id')
->map(fn ($id) => (string) $id)
->unique()
->sort()
->values()
->all();

$benar = count($dipilih) > 0
&& $dipilih === $kunci;

if ($benar) {
$poinPeserta += $bobot;
}

$tipe = $normalisasiTipe($soal->tipe_soal);

if (isset($rekapKesalahan[$kategori][$tipe])) {

$status = $benar ? 'benar' : 'salah';

$rekapKesalahan[$kategori][$tipe][$status]++;

}
}

$analisisPengetahuan[] = [
'nama' => $nama,
'maksimal' => $poinMaksimal,
'peserta' => $poinPeserta,
'persentase' => $poinMaksimal > 0
? ($poinPeserta / $poinMaksimal) * 100
: 0,
];

}

/*
|--------------------------------------------------------------------------
| DETAIL KESALAHAN JAWABAN
|--------------------------------------------------------------------------
*/

$detailKesalahan = [];

foreach ($soalTerurut as $soal) {

$kategori = $soal->tipe_prosedur;
$tipe = $normalisasiTipe($soal->tipe_soal);

if (
!isset($kategoriLabels[$kategori]) ||
!isset($tipeLabels[$tipe])
) {
continue;
}

$dipilih = $jawabans
->where('soal_id', $soal->id)
->pluck('pilihan_jawaban_id')
->filter(fn ($id) => $id !== null)
->map(fn ($id) => (string) $id)
->unique()
->sort()
->values()
->all();

$kunci = $soal->pilihanJawabans
->where('is_benar', true)
->pluck('id')
->map(fn ($id) => (string) $id)
->unique()
->sort()
->values()
->all();

if (count($dipilih) > 0 && $dipilih === $kunci) {
continue;
}

$jawabanPeserta = $soal->pilihanJawabans
->filter(fn ($pilihan) => in_array(
(string) $pilihan->id,
$dipilih,
true
))
->map(fn ($pilihan) =>
$pilihan->kode . '. ' . $pilihan->teks_jawaban
)
->values()
->all();

$jawabanBenar = $soal->pilihanJawabans
->where('is_benar', true)
->map(fn ($pilihan) =>
$pilihan->kode . '. ' . $pilihan->teks_jawaban
)
->values()
->all();

$grup = $tipe . '_' . $kategori;

if (!isset($detailKesalahan[$grup])) {

$detailKesalahan[$grup] = [
'tipe' => $tipe,
'kategori' => $kategori,
'nama' => $tipeLabels[$tipe]
. ' - ' . $kategoriLabels[$kategori],
'soal' => [],
];

}

$detailKesalahan[$grup]['soal'][] = [
'nomor' => $soal->pivot->nomor_soal ?? '-',
'pertanyaan' => $soal->pertanyaan,
'dipilih' => $jawabanPeserta,
'kunci' => $jawabanBenar,
];

}

$detailKesalahan = collect($detailKesalahan)
->sortBy(function ($item) use (
$urutanTipe,
$urutanKategori
) {
return sprintf(
'%02d-%02d',
$urutanTipe[$item['tipe']] ?? 99,
$urutanKategori[$item['kategori']] ?? 99
);
})
->values();

$totalKesalahan = $detailKesalahan->sum(
fn ($grup) => count($grup['soal'])
);

$totalDetailSoal = $soalTerurut
->filter(fn ($soal) =>
isset($tipeLabels[$normalisasiTipe($soal->tipe_soal)])
)
->count();

@endphp

{{-- =========================================
     CSS KHUSUS CETAK A4

     Styling halaman tetap menggunakan Tailwind.
     CSS ini hanya diperlukan untuk pengaturan
     kertas dan layout induk ketika dicetak.
========================================= --}}

<style>
    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    @media print {

        /* ========================================
           SEMBUNYIKAN NAVIGASI DAN DETAIL JAWABAN
        ======================================== */

        #hrd-sidebar,
        .sidebar,
        .topbar,
        .alert,
        .hasil-no-print {
            display: none !important;
        }

        /* ========================================
           RESET LAYOUT HALAMAN
        ======================================== */

        html,
        body,
        #hrd-app,
        #hrd-app .main,
        #hrd-app .content {

            background: white !important;

            width: 100% !important;

            max-width: none !important;

            min-height: 0 !important;

            margin: 0 !important;

            padding: 0 !important;

            overflow: visible !important;

        }

        #detailHasilAssessmentPage {

            width: 100% !important;

            max-width: none !important;

            margin: 0 !important;

            padding: 0 !important;

        }

        /* ========================================
           LAPORAN UTAMA
        ======================================== */

        .hasil-print-area {

            width: 100% !important;

            max-width: none !important;

            margin: 0 !important;

            padding: 0 !important;

            border: 0 !important;

            box-shadow: none !important;

            break-inside: avoid;

        }

        /* ========================================
           BAGIAN ANALISIS
        ======================================== */

        #detailHasilAssessmentPage>.hasil-print-section {

            display: block !important;

            width: 100% !important;

            max-width: none !important;

            margin: 14px 0 0 !important;

            padding: 10px !important;

            box-shadow: none !important;

            page-break-inside: avoid;

            break-inside: avoid;

        }

        /* ========================================
           JUDUL ANALISIS
        ======================================== */

        .hasil-print-section h2 {

            font-size: 12px !important;

            line-height: 1.4 !important;

        }

        .hasil-print-section>p {

            font-size: 9px !important;

            margin-top: 8px !important;

            margin-bottom: 10px !important;

        }

        /* ========================================
           WRAPPER TABEL
        ======================================== */

        .hasil-print-section .overflow-x-auto {

            overflow: visible !important;

            width: 100% !important;

        }

        /* ========================================
           TABEL ANALISIS
        ======================================== */

        .hasil-print-section table {

            width: 100% !important;

            min-width: 0 !important;

            table-layout: fixed !important;

            border-collapse: collapse !important;

            font-size: 10px !important;

        }

        .hasil-print-section table th {

            padding: 8px 6px !important;

            font-size: 10px !important;

            line-height: 1.4 !important;

        }

        .hasil-print-section table td {

            padding: 8px 6px !important;

            font-size: 10px !important;

            line-height: 1.5 !important;

            overflow-wrap: anywhere !important;

        }

        .hasil-print-section table td span {

            font-size: 10px !important;

        }

        .hasil-print-section table tr {

            page-break-inside: avoid;

            break-inside: avoid;

        }

        /* ========================================
           WARNA TETAP TERCETAK
        ======================================== */

        * {

            -webkit-print-color-adjust: exact !important;

            print-color-adjust: exact !important;

        }

    }
</style>

<div id="detailHasilAssessmentPage"
    class="box-border w-full min-w-0
            max-w-full space-y-5 print:space-y-0">

    {{-- =========================================
         LAPORAN HASIL ASSESSMENT

         Hanya bagian ini yang ikut dicetak.
    ========================================= --}}

    <section class="{{ $sectionClass }}
                    hasil-print-area
                    print:!m-0 print:!max-w-none
                    print:!border-0 print:!p-0
                    print:!shadow-none">

        {{-- =========================================
             TOMBOL AKSI
        ========================================= --}}

        <div class="hasil-no-print mb-5 flex
                    flex-wrap items-center
                    justify-end gap-2
                    border-b border-[#e8ece8]
                    pb-4 print:hidden">

            {{-- TOMBOL KEMBALI --}}

            <a
                href="{{ route('hrd.hasil-assessment.index') }}"

                class="{{ $buttonClass }}
                       {{ $outlineButtonClass }}">

                Kembali

            </a>

            {{-- DOWNLOAD PDF --}}

            <a
                href="{{ route('hrd.hasil-assessment.pdf', $hasilAssessment) }}"

                class="{{ $buttonClass }}
                       {{ $greenButtonClass }}">

                <svg
                    aria-hidden="true"
                    class="h-4 w-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M12 3v12" />
                    <path d="m7 10 5 5 5-5" />
                    <path d="M5 17v4h14v-4" />

                </svg>

                Download PDF

            </a>

            {{-- PRINT LAPORAN --}}

            <button
                type="button"
                onclick="window.print()"

                class="{{ $buttonClass }}
                       {{ $outlineButtonClass }}">

                <svg
                    aria-hidden="true"
                    class="h-4 w-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M6 9V3h12v6" />

                    <rect
                        x="3"
                        y="9"
                        width="18"
                        height="10"
                        rx="2" />

                    <path d="M6 15h12v6H6z" />
                    <path d="M17 12h.01" />

                </svg>

                Print

            </button>

        </div>

        {{-- =========================================
             INFORMASI ASSESSMENT DAN NILAI
        ========================================= --}}

        <div class="flex min-w-0 flex-wrap
                    items-start justify-between
                    gap-5 border-b
                    border-[#e8ece8] pb-5

                    print:!flex-nowrap
                    print:!gap-4">

            {{-- INFORMASI ASSESSMENT --}}

            <div class="min-w-0 flex-1
                        basis-[280px] print:!basis-auto">

                <p class="mb-2 text-xs font-semibold
                          uppercase tracking-wide
                          text-[#4c7b58]">

                    Laporan Hasil Assessment

                </p>

                <h2 class="text-xl font-bold
                           leading-relaxed text-[#304c3f]
                           [overflow-wrap:anywhere]
                           sm:text-2xl print:!text-xl">

                    {{ $assessment->nama_assessment }}

                </h2>

                <div class="mt-4 grid min-w-0
                            grid-cols-1 gap-3
                            sm:grid-cols-2
                            print:!grid-cols-2">

                    {{-- TANGGAL UJIAN --}}

                    <div>

                        <p class="text-xs text-gray-500">
                            Tanggal Ujian
                        </p>

                        <p class="mt-1.5 text-sm
                                  font-semibold text-gray-800">

                            {{ $hasilAssessment->tanggal_ujian?->format('d M Y H:i') ?? '-' }}

                        </p>

                    </div>

                    {{-- JUMLAH SOAL --}}

                    <div>

                        <p class="text-xs text-gray-500">
                            Jumlah Soal
                        </p>

                        <p class="mt-1.5 text-sm
                                  font-semibold text-gray-800">

                            {{ $soals->count() }} Soal

                        </p>

                    </div>

                </div>

            </div>

            {{-- =========================================
                 CARD NILAI TES
            ========================================= --}}

            <div class="box-border w-full shrink-0
                        rounded-xl border p-4
                        sm:w-[224px]

                        print:!w-[160px]
                        print:!break-inside-avoid

                        {{ $isLulus
                            ? 'border-[#d3e3d6] bg-[#f0f6f1]'
                            : 'border-red-200 bg-red-50' }}">

                <p class="text-xs font-semibold
                          uppercase tracking-wide text-gray-500">

                    Nilai Tes

                </p>

                <p class="mt-2 text-3xl font-bold
                          tabular-nums print:!text-2xl

                          {{ $isLulus
                                ? 'text-[#4c7b58]'
                                : 'text-red-700' }}">

                    {{ number_format($hasilAssessment->nilai_akhir, 2) }}

                </p>

                <div class="mt-3 flex items-center
                            justify-between gap-2
                            border-t
                            {{ $isLulus
                                ? 'border-[#d3e3d6]'
                                : 'border-red-200' }}
                            pt-3">

                    <span class="text-xs text-gray-500">

                        Standar

                    </span>

                    <span class="text-sm font-semibold
                                 tabular-nums text-gray-700">

                        {{ number_format($hasilAssessment->standar_nilai, 2) }}

                    </span>

                </div>

                <div class="mt-3">

                    <span class="inline-flex items-center
                                 justify-center gap-1.5
                                 rounded-md px-2.5 py-1.5
                                 text-xs font-semibold

                                 {{ $isLulus
                                    ? 'bg-[#4c7b58] text-white'
                                    : 'bg-red-600 text-white' }}">

                        {{ $isLulus ? 'Lulus' : 'Tidak Lulus' }}

                    </span>

                </div>

            </div>

        </div>

        {{-- =========================================
             INFORMASI KARYAWAN DAN JABATAN
        ========================================= --}}

        <div class="mt-5 grid min-w-0
                    grid-cols-[repeat(auto-fit,minmax(min(100%,320px),1fr))]
                    gap-4

                    print:!grid-cols-2
                    print:!gap-3">

            {{-- =========================================
                 INFORMASI KARYAWAN
            ========================================= --}}

            <div class="min-w-0 rounded-xl
                        border border-[#e0e5df]
                        bg-white p-4
                        print:!break-inside-avoid">

                <div class="{{ $sectionTitleClass }}">

                    <span
                        aria-hidden="true"
                        class="{{ $sectionLineClass }}">
                    </span>

                    <h3 class="text-base font-bold text-[#304c3f]">

                        Informasi Karyawan

                    </h3>

                </div>

                <dl class="mt-3 divide-y divide-[#e8ece8]">

                    {{-- NAMA KARYAWAN --}}

                    <div class="grid grid-cols-5
                                items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm
                                   font-medium text-gray-500">

                            Nama Karyawan

                        </dt>

                        <dd class="col-span-3 min-w-0
                                   text-sm font-semibold
                                   text-gray-800
                                   [overflow-wrap:anywhere]">

                            {{ $karyawan->nama }}

                        </dd>

                    </div>

                    {{-- NIK --}}

                    <div class="grid grid-cols-5
                                items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm
                                   font-medium text-gray-500">

                            NIK

                        </dt>

                        <dd class="col-span-3 min-w-0
                                   text-sm font-semibold
                                   text-gray-800
                                   [overflow-wrap:anywhere]">

                            {{ $karyawan->nik }}

                        </dd>

                    </div>

                </dl>

            </div>

            {{-- =========================================
                 INFORMASI JABATAN
            ========================================= --}}

            <div class="min-w-0 rounded-xl
                        border border-[#e0e5df]
                        bg-white p-4
                        print:!break-inside-avoid">

                <div class="{{ $sectionTitleClass }}">

                    <span
                        aria-hidden="true"
                        class="{{ $sectionLineClass }}">
                    </span>

                    <h3 class="text-base font-bold text-[#304c3f]">

                        Informasi Jabatan

                    </h3>

                </div>

                <dl class="mt-3 divide-y divide-[#e8ece8]">

                    {{-- JABATAN AWAL --}}

                    <div class="grid grid-cols-5
                                items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm
                                   font-medium text-gray-500">

                            Jabatan Awal

                        </dt>

                        <dd class="col-span-3 min-w-0
                                   text-sm font-semibold
                                   text-gray-800
                                   [overflow-wrap:anywhere]">

                            {{ $jabatanAwal }}

                        </dd>

                    </div>

                    {{-- JABATAN TUJUAN --}}

                    <div class="grid grid-cols-5
                                items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm
                                   font-medium text-gray-500">

                            Jabatan Tujuan

                        </dt>

                        <dd class="col-span-3 min-w-0
                                   text-sm font-semibold
                                   text-gray-800
                                   [overflow-wrap:anywhere]">

                            {{ $jabatanTujuan }}

                        </dd>

                    </div>

                </dl>

            </div>

        </div>

    </section>

    {{-- =========================================
         ANALISIS KESALAHAN PER TIPE JAWABAN
    ========================================= --}}

    <section class="{{ $sectionClass }}
                hasil-print-section
                print:!p-3
                print:!rounded-lg
                print:!break-inside-avoid">

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Analisis Kesalahan per Tipe Jawaban

            </h2>

        </div>

        <p class="mb-4 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Jumlah jawaban benar dan salah
            berdasarkan kategori PP, SOP, dan K3.

        </p>

        {{-- TABEL ANALISIS KESALAHAN --}}

        <div class="w-full min-w-0 overflow-x-auto
                    rounded-lg border border-[#e0e5df]
                    [scrollbar-width:thin]
                    [scrollbar-color:#c4d0c7_#f4f6f3]">

            <table class="w-full min-w-[650px]
                          table-fixed border-collapse
                          text-sm">

                <thead class="bg-[#f4f6f3]">

                    <tr>

                        <th scope="col"
                            class="{{ $tableHeaderClass }}
                                   w-[18%] text-left">

                            Kategori

                        </th>

                        @foreach ($tipeLabels as $tipe => $label)

                        <th scope="col"
                            class="{{ $tableHeaderClass }}
                                       text-center">

                            {{ $label }}

                        </th>

                        @endforeach

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @foreach ($kategoriLabels as $kategori => $nama)

                    <tr class="transition-colors
                                   duration-150
                                   hover:bg-[#fafbf9]">

                        <td class="{{ $tableBodyClass }}
                                       font-semibold
                                       text-[#304c3f]">

                            {{ $nama }}

                        </td>

                        @foreach ($tipeLabels as $tipe => $label)

                        @php
                        $rekap = $rekapKesalahan[$kategori][$tipe];
                        @endphp

                        <td class="{{ $tableBodyClass }}
                                           text-center">

                            <div class="flex flex-col
                                                items-center
                                                justify-center gap-1">

                                <span class="text-sm
                                                     font-medium
                                                     tabular-nums
                                                     text-[#4c7b58]">

                                    {{ $rekap['benar'] }} Benar

                                </span>

                                <span class="text-sm
                                                     font-medium
                                                     tabular-nums

                                                     {{ $rekap['salah'] > 0
                                                        ? 'text-red-600'
                                                        : 'text-gray-500' }}">

                                    {{ $rekap['salah'] }} Salah

                                </span>

                            </div>

                        </td>

                        @endforeach

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================
         ANALISIS POIN PENGETAHUAN
    ========================================= --}}

    <section class="{{ $sectionClass }}
                    hasil-print-section
                    print:!p-3
                    print:!rounded-lg
                    print:!break-inside-avoid">

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Analisis Poin Pengetahuan

            </h2>

        </div>

        <p class="mb-4 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Rincian pencapaian poin berdasarkan
            kategori pengetahuan.

        </p>

        <div class="w-full min-w-0 overflow-x-auto
                    rounded-lg border border-[#e0e5df]
                    [scrollbar-width:thin]
                    [scrollbar-color:#c4d0c7_#f4f6f3]">

            <table class="w-full min-w-[720px]
                          table-fixed border-collapse
                          text-sm">

                <colgroup>

                    <col class="w-[40%]">
                    <col class="w-[15%]">
                    <col class="w-[15%]">
                    <col class="w-[30%]">

                </colgroup>

                <thead class="bg-[#f4f6f3]">

                    <tr>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-left">

                            Kategori Pengetahuan

                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">

                            Poin Maksimal

                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">

                            Poin Peserta

                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">

                            Persentase

                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @foreach ($analisisPengetahuan as $item)

                    <tr class="transition-colors
                                   hover:bg-[#fafbf9]">

                        {{-- KATEGORI --}}

                        <td class="{{ $tableBodyClass }}
                                       font-medium text-gray-800
                                       [overflow-wrap:anywhere]">

                            {{ $item['nama'] }}

                        </td>

                        {{-- POIN MAKSIMAL --}}

                        <td class="{{ $tableBodyClass }}
                                       text-center tabular-nums
                                       text-gray-700">

                            {{ number_format($item['maksimal'], 2) }}

                        </td>

                        {{-- POIN PESERTA --}}

                        <td class="{{ $tableBodyClass }}
                                       text-center font-semibold
                                       tabular-nums text-[#304c3f]">

                            {{ number_format($item['peserta'], 2) }}

                        </td>

                        {{-- PERSENTASE DAN PROGRESS BAR --}}

                        <td class="{{ $tableBodyClass }}">

                            <div class="mx-auto w-full
                                            max-w-[210px] space-y-2">

                                <div class="flex items-center
                                                justify-end">

                                    <span class="text-xs
                                                     font-semibold
                                                     tabular-nums
                                                     text-[#304c3f]">

                                        {{ number_format($item['persentase'], 2) }}%

                                    </span>

                                </div>

                                <svg
                                    role="img"

                                    aria-label="Pencapaian {{ number_format($item['persentase'], 2) }} persen"

                                    class="block h-2 w-full"

                                    viewBox="0 0 100 8"

                                    preserveAspectRatio="none">

                                    <rect
                                        x="0"
                                        y="0"
                                        width="100"
                                        height="8"
                                        rx="2"
                                        fill="#e8eee9" />

                                    <rect
                                        x="0"
                                        y="0"

                                        width="{{ max(0, min(100, $item['persentase'])) }}"

                                        height="8"
                                        rx="2"
                                        fill="#4c7b58" />

                                </svg>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================
         DETAIL KESALAHAN JAWABAN
    ========================================= --}}

    <section class="{{ $sectionClass }}
                    hasil-no-print print:hidden">

        <div class="{{ $sectionTitleClass }}
                    flex-wrap justify-between gap-3">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Detail Kesalahan Jawaban

            </h2>

            <span class="text-xs font-semibold
                         tabular-nums

                         {{ $totalKesalahan > 0
                            ? 'text-red-600'
                            : 'text-gray-500' }}">

                {{ $totalKesalahan }} Jawaban Salah

            </span>

        </div>

        <p class="mb-4 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Klik kategori untuk melihat
            soal yang dijawab salah.

        </p>

        <div class="space-y-3">

            @forelse ($detailKesalahan as $grup)

            <details class="group/kesalahan min-w-0
                                overflow-hidden rounded-lg
                                border border-[#e0e5df]
                                bg-white">

                {{-- =========================================
                         HEADER ACCORDION
                    ========================================= --}}

                <summary class="cursor-pointer
                                    list-none bg-[#fafbf9]
                                    px-4 py-4
                                    transition-colors duration-200
                                    hover:bg-[#f4f6f3]
                                    group-open/kesalahan:bg-[#f4f6f3]
                                    [&::-webkit-details-marker]:hidden">

                    <div class="flex min-w-0
                                    flex-wrap items-center
                                    justify-between gap-3">

                        <div class="flex min-w-0
                                        flex-wrap
                                        items-center gap-3">

                            <span class="text-sm font-semibold
                                             text-[#304c3f]">

                                {{ $grup['nama'] }}

                            </span>

                            <span class="text-xs font-medium
                                             tabular-nums text-red-600">

                                {{ count($grup['soal']) }} Salah

                            </span>

                        </div>

                        <div class="flex shrink-0
                                        items-center gap-2
                                        text-[#4c7b58]">

                            <span class="text-xs font-semibold
                                             group-open/kesalahan:hidden">

                                Lihat Detail

                            </span>

                            <span class="hidden text-xs font-semibold
                                             group-open/kesalahan:inline">

                                Tutup Detail

                            </span>

                            <svg
                                aria-hidden="true"

                                class="h-4 w-4
                                           transition-transform
                                           duration-200
                                           group-open/kesalahan:rotate-180
                                           motion-reduce:!transition-none"

                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <path d="m6 9 6 6 6-6" />

                            </svg>

                        </div>

                    </div>

                </summary>

                {{-- =========================================
                         ISI ACCORDION
                    ========================================= --}}

                <div class="space-y-3 border-t
                                border-[#e0e5df]
                                bg-[#fafbf9] p-4">

                    @foreach ($grup['soal'] as $item)

                    <article class="min-w-0 rounded-lg
                                            border border-[#e0e5df]
                                            bg-white p-4">

                        {{-- NOMOR SOAL --}}

                        <p class="text-xs font-semibold
                                          text-[#4c7b58]">

                            Soal Nomor {{ $item['nomor'] }}

                        </p>

                        {{-- PERTANYAAN --}}

                        <p class="mt-2 text-sm
                                          font-medium leading-6
                                          text-gray-800
                                          whitespace-pre-line
                                          [overflow-wrap:anywhere]">

                            {{ $item['pertanyaan'] }}

                        </p>

                        <div class="mt-4 grid min-w-0
                                            grid-cols-[repeat(auto-fit,minmax(min(100%,240px),1fr))]
                                            gap-3">

                            {{-- JAWABAN PESERTA --}}

                            <div class="min-w-0 rounded-lg
                                                border border-red-200
                                                bg-red-50 p-4">

                                <p class="mb-3 text-xs
                                                  font-semibold text-red-700">

                                    Jawaban Peserta

                                </p>

                                <div class="space-y-2">

                                    @forelse ($item['dipilih'] as $jawaban)

                                    <p class="text-sm
                                                          leading-relaxed
                                                          text-red-800
                                                          [overflow-wrap:anywhere]">

                                        {{ $jawaban }}

                                    </p>

                                    @empty

                                    <p class="text-sm text-red-700">

                                        Tidak dijawab

                                    </p>

                                    @endforelse

                                </div>

                            </div>

                            {{-- JAWABAN YANG BENAR --}}

                            <div class="min-w-0 rounded-lg
                                                border border-[#d7e6d9]
                                                bg-[#f0f6f1] p-4">

                                <p class="mb-3 text-xs
                                                  font-semibold
                                                  text-[#304c3f]">

                                    Jawaban yang Benar

                                </p>

                                <div class="space-y-2">

                                    @forelse ($item['kunci'] as $jawaban)

                                    <p class="text-sm
                                                          leading-relaxed
                                                          text-[#304c3f]
                                                          [overflow-wrap:anywhere]">

                                        {{ $jawaban }}

                                    </p>

                                    @empty

                                    <p class="text-sm text-gray-500">

                                        Kunci jawaban tidak tersedia.

                                    </p>

                                    @endforelse

                                </div>

                            </div>

                        </div>

                    </article>

                    @endforeach

                </div>

            </details>

            @empty

            <div class="rounded-lg border
                            border-[#e0e5df]
                            bg-[#fafbf9] px-5 py-8
                            text-center">

                <svg
                    aria-hidden="true"

                    class="mx-auto mb-3 h-9 w-9
                               text-[#4c7b58]"

                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9" />

                    <path d="m8 12 3 3 5-6" />

                </svg>

                <p class="text-sm font-semibold text-[#304c3f]">

                    Tidak ditemukan jawaban salah.

                </p>

                <p class="mt-1 text-xs text-gray-500">

                    Tidak ada kesalahan pada soal
                    yang dapat dianalisis.

                </p>

            </div>

            @endforelse

        </div>

    </section>

    {{-- =========================================
         DETAIL SELURUH JAWABAN
    ========================================= --}}

    <section class="{{ $sectionClass }}
                    hasil-no-print print:hidden">

        {{-- =========================================
             HEADER DAN LIVE FILTER
        ========================================= --}}

        <div class="{{ $sectionTitleClass }}
                    flex-wrap justify-between
                    gap-x-4 gap-y-3">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="shrink-0 text-base
                       font-bold text-[#304c3f]">

                Detail Jawaban

            </h2>

            {{-- =========================================
                 FORM FILTER OTOMATIS
            ========================================= --}}

            <div class="flex min-w-0 flex-1
                        basis-[400px] flex-wrap
                        items-center justify-end gap-2">

                {{-- LIVE SEARCH PERTANYAAN --}}

                <div class="relative min-w-0
                            flex-1 basis-[180px]
                            max-w-[260px]">

                    <svg
                        aria-hidden="true"

                        class="pointer-events-none absolute
                               left-3 top-1/2 h-4 w-4
                               -translate-y-1/2
                               text-gray-400"

                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8">

                        <circle cx="11" cy="11" r="7" />

                        <path d="m16 16 4 4"
                            stroke-linecap="round" />

                    </svg>

                    <input
                        type="search"
                        id="searchDetailJawaban"
                        autocomplete="off"

                        aria-label="Cari nomor atau pertanyaan soal"

                        placeholder="Cari soal..."

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- FILTER TIPE SOAL --}}

                <select
                    id="filterTipeSoal"
                    aria-label="Filter tipe soal"

                    class="{{ $inputClass }}
                           !w-[145px] cursor-pointer">

                    <option value="">

                        Semua Tipe

                    </option>

                    @foreach ($tipeLabels as $tipe => $label)

                    <option value="{{ $tipe }}">

                        {{ $label }}

                    </option>

                    @endforeach

                </select>

                {{-- FILTER STATUS JAWABAN --}}

                <select
                    id="filterStatusJawaban"
                    aria-label="Filter status jawaban"

                    class="{{ $inputClass }}
                           !w-[135px] cursor-pointer">

                    <option value="">
                        Semua Status
                    </option>

                    <option value="benar">
                        Benar
                    </option>

                    <option value="salah">
                        Salah
                    </option>

                    <option value="tidak_dijawab">
                        Tidak Dijawab
                    </option>

                </select>

                {{-- TOMBOL RESET --}}

                <button
                    type="button"
                    id="resetDetailJawaban"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </button>

            </div>

        </div>

        {{-- DESKRIPSI DAN JUMLAH HASIL --}}

        <div class="mb-5 mt-4 flex min-w-0
                    flex-wrap items-center
                    justify-between gap-3">

            <p class="text-sm leading-relaxed text-gray-500">

                Seluruh soal dan jawaban peserta
                berdasarkan tipe soal.

            </p>

            <span
                id="jumlahDetailJawaban"
                role="status"
                aria-live="polite"

                class="rounded-md bg-[#e8eee9]
                       px-3 py-1.5 text-xs font-semibold
                       tabular-nums text-[#304c3f]">

                {{ $totalDetailSoal }} Soal

            </span>

        </div>

        {{-- =========================================
             DAFTAR SOAL
        ========================================= --}}

        <div id="detailJawabanContainer"
            class="min-w-0 space-y-6">

            @foreach ($tipeLabels as $kodeTipe => $namaTipe)

            @php
            $soalTipe = $soalTerurut->filter(
            fn ($soal) =>
            $normalisasiTipe($soal->tipe_soal) === $kodeTipe
            );
            @endphp

            @if ($soalTipe->isNotEmpty())

            <section
                data-grup-tipe

                class="min-w-0
                               [&[hidden]]:!hidden">

                {{-- =========================================
                             JUDUL TIPE SOAL
                        ========================================= --}}

                <div class="mb-4 flex min-w-0
                                    items-center justify-between
                                    gap-3 rounded-lg
                                    border border-[#e0e5df]
                                    bg-[#f4f6f3]
                                    px-4 py-3">

                    <h3 class="text-sm font-semibold
                                       text-[#304c3f]">

                        {{ $namaTipe }}

                    </h3>

                    <span
                        data-jumlah-grup

                        class="shrink-0 text-xs
                                       font-medium text-gray-500">

                        {{ $soalTipe->count() }} Soal

                    </span>

                </div>

                <div class="min-w-0 space-y-3">

                    @foreach ($soalTipe as $soal)

                    @php

                    $pilihanDipilih = $jawabans
                    ->where('soal_id', $soal->id)
                    ->pluck('pilihan_jawaban_id')
                    ->filter(fn ($id) => $id !== null)
                    ->map(fn ($id) => (string) $id)
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                    $pilihanBenar = $soal->pilihanJawabans
                    ->where('is_benar', true)
                    ->pluck('id')
                    ->map(fn ($id) => (string) $id)
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                    $jawabanBenar =
                    count($pilihanDipilih) > 0
                    && $pilihanDipilih === $pilihanBenar;

                    $tidakDijawab = empty($pilihanDipilih);

                    $nomorSoal =
                    $soal->pivot->nomor_soal
                    ?? $loop->iteration;

                    $statusJawaban = $tidakDijawab
                    ? 'tidak_dijawab'
                    : ($jawabanBenar ? 'benar' : 'salah');

                    @endphp

                    {{-- =========================================
                                     CARD SOAL
                                ========================================= --}}

                    <article
                        data-detail-soal

                        data-nomor="{{ $nomorSoal }}"

                        data-pertanyaan="{{ $soal->pertanyaan }}"

                        data-tipe="{{ $kodeTipe }}"

                        data-status="{{ $statusJawaban }}"

                        class="min-w-0 overflow-hidden
                                           rounded-lg border
                                           border-[#e0e5df] bg-white
                                           [&[hidden]]:!hidden">

                        {{-- HEADER CARD SOAL --}}

                        <div class="flex min-w-0
                                                flex-wrap items-center
                                                justify-between gap-3
                                                border-b
                                                border-[#e0e5df]
                                                bg-[#fafbf9]
                                                px-4 py-3">

                            <div class="flex min-w-0
                                                    flex-wrap
                                                    items-center gap-3">

                                <span class="text-sm
                                                         font-bold
                                                         text-[#304c3f]">

                                    Soal {{ $nomorSoal }}

                                </span>

                                <span class="text-xs
                                                         text-gray-500">

                                    {{ $kategoriLabels[$soal->tipe_prosedur]
                                                    ?? $soal->tipe_prosedur }}

                                </span>

                            </div>

                            {{-- STATUS JAWABAN --}}

                            <span class="inline-flex
                                                     min-h-[26px]
                                                     items-center
                                                     justify-center
                                                     rounded-md border
                                                     px-3 py-1
                                                     text-xs font-semibold

                                                     {{ $jawabanBenar
                                                        ? 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]'
                                                        : 'border-red-200 bg-red-50 text-red-700' }}">

                                {{ $tidakDijawab
                                                ? 'Tidak Dijawab'
                                                : ($jawabanBenar ? 'Benar' : 'Salah') }}

                            </span>

                        </div>

                        {{-- =========================================
                                         PERTANYAAN DAN PILIHAN
                                    ========================================= --}}

                        <div class="min-w-0 p-4">

                            {{-- PERTANYAAN --}}

                            <p class="mb-4 text-sm
                                                  font-medium
                                                  leading-6
                                                  text-gray-800
                                                  whitespace-pre-line
                                                  [overflow-wrap:anywhere]">

                                {{ $soal->pertanyaan }}

                            </p>

                            {{-- =========================================
                                             PILIHAN JAWABAN
                                        ========================================= --}}

                            <div class="space-y-2">

                                @foreach ($soal->pilihanJawabans as $pilihan)

                                @php

                                $dipilih = in_array(
                                (string) $pilihan->id,
                                $pilihanDipilih,
                                true
                                );

                                @endphp

                                <div class="flex min-w-0
                                                            flex-wrap
                                                            items-start gap-3
                                                            rounded-lg
                                                            border p-3

                                                            {{ $pilihan->is_benar
                                                                ? 'border-[#d3e3d6] bg-[#f0f6f1]'
                                                                : ($dipilih
                                                                    ? 'border-red-200 bg-red-50'
                                                                    : 'border-[#e0e5df] bg-white') }}">

                                    {{-- KODE JAWABAN --}}

                                    <span class="w-5 shrink-0
                                                                 text-sm
                                                                 font-semibold
                                                                 text-[#304c3f]">

                                        {{ $pilihan->kode }}.

                                    </span>

                                    {{-- TEKS JAWABAN --}}

                                    <p class="min-w-0 flex-1
                                                              basis-[160px]
                                                              text-sm
                                                              leading-6
                                                              text-gray-700
                                                              [overflow-wrap:anywhere]">

                                        {{ $pilihan->teks_jawaban }}

                                    </p>

                                    {{-- KETERANGAN JAWABAN --}}

                                    <div class="flex shrink-0
                                                                flex-wrap
                                                                items-center
                                                                justify-end
                                                                gap-2">

                                        @if ($dipilih)

                                        <span class="text-xs
                                                                         font-semibold

                                                                         {{ $pilihan->is_benar
                                                                            ? 'text-[#304c3f]'
                                                                            : 'text-red-700' }}">

                                            Dipilih

                                        </span>

                                        @endif

                                        @if ($pilihan->is_benar)

                                        <span class="rounded-md
                                                                         bg-[#4c7b58]
                                                                         px-2.5 py-1
                                                                         text-xs
                                                                         font-semibold
                                                                         text-white">

                                            Jawaban Benar

                                        </span>

                                        @endif

                                    </div>

                                </div>

                                @endforeach

                            </div>

                            {{-- PESERTA TIDAK MENJAWAB --}}

                            @if ($tidakDijawab)

                            <p class="mt-3 text-xs
                                                      font-medium
                                                      text-red-600">

                                Peserta tidak memberikan jawaban.

                            </p>

                            @endif

                        </div>

                    </article>

                    @endforeach

                </div>

            </section>

            @endif

            @endforeach

        </div>

        {{-- =========================================
             HASIL FILTER KOSONG
        ========================================= --}}

        <div
            id="detailJawabanEmpty"

            @if ($totalDetailSoal> 0) hidden @endif

            class="rounded-lg border border-dashed
            border-[#e0e5df] bg-[#fafbf9]
            px-5 py-12 text-center
            [&[hidden]]:!hidden">

            <svg
                aria-hidden="true"

                class="mx-auto mb-3 h-10 w-10
                       text-[#9caf9f]"

                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round">

                <circle cx="10" cy="10" r="6" />

                <path d="m15 15 5 5" />

                <path d="M7.5 10h5" />

            </svg>

            <p class="text-sm font-semibold text-gray-700">

                Soal tidak ditemukan.

            </p>

            <p class="mt-1.5 text-xs text-gray-500">

                Tidak ada soal yang sesuai dengan
                pencarian atau filter yang dipilih.

            </p>

            <button
                type="button"
                id="resetDetailJawabanEmpty"

                class="mt-4 text-sm font-semibold
                       text-[#4c7b58]
                       transition-colors
                       hover:text-[#2c4a3e]
                       hover:underline">

                Reset Pencarian

            </button>

        </div>

    </section>

</div>

{{-- =========================================
     JAVASCRIPT LIVE FILTER DETAIL JAWABAN
========================================= --}}

<script>
    (() => {

        const container = document.getElementById(
            'detailJawabanContainer'
        );

        const searchInput = document.getElementById(
            'searchDetailJawaban'
        );

        const tipeInput = document.getElementById(
            'filterTipeSoal'
        );

        const statusInput = document.getElementById(
            'filterStatusJawaban'
        );

        const resetButton = document.getElementById(
            'resetDetailJawaban'
        );

        const resetEmptyButton = document.getElementById(
            'resetDetailJawabanEmpty'
        );

        const jumlahSoal = document.getElementById(
            'jumlahDetailJawaban'
        );

        const emptyState = document.getElementById(
            'detailJawabanEmpty'
        );

        if (
            !container ||
            !searchInput ||
            !tipeInput ||
            !statusInput ||
            !resetButton ||
            !jumlahSoal ||
            !emptyState
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | DATA SOAL DAN GRUP
        |--------------------------------------------------------------------------
        */

        const cards = Array.from(
            container.querySelectorAll('[data-detail-soal]')
        );

        const groups = Array.from(
            container.querySelectorAll('[data-grup-tipe]')
        );

        const totalSoal = cards.length;

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI TEKS
        |--------------------------------------------------------------------------
        */

        function normalizeText(value) {

            return String(value ?? '')
                .toLowerCase()
                .trim()
                .replace(/\s+/g, ' ');

        }

        /*
        |--------------------------------------------------------------------------
        | LIVE FILTER
        |--------------------------------------------------------------------------
        */

        function filterDetailJawaban() {

            const keyword = normalizeText(
                searchInput.value
            );

            const tipe = tipeInput.value;

            const status = statusInput.value;

            let jumlahDitampilkan = 0;

            cards.forEach((card) => {

                const nomor = normalizeText(
                    card.dataset.nomor
                );

                const pertanyaan = normalizeText(
                    card.dataset.pertanyaan
                );

                const tipeSoal = card.dataset.tipe;

                const statusJawaban = card.dataset.status;

                /*
                 * Pencarian nomor dan pertanyaan.
                 */

                const cocokSearch =
                    keyword === '' ||
                    nomor.includes(keyword) ||
                    `soal ${nomor}`.includes(keyword) ||
                    pertanyaan.includes(keyword);

                /*
                 * Filter tipe soal.
                 */

                const cocokTipe =
                    tipe === '' ||
                    tipeSoal === tipe;

                /*
                 * Filter status jawaban.
                 *
                 * Tidak dijawab tetap termasuk
                 * jawaban salah dalam penilaian.
                 */

                const cocokStatus =
                    status === '' ||
                    statusJawaban === status ||
                    (
                        status === 'salah' &&
                        statusJawaban === 'tidak_dijawab'
                    );

                const tampilkan =
                    cocokSearch &&
                    cocokTipe &&
                    cocokStatus;

                card.hidden = !tampilkan;

                if (tampilkan) {

                    jumlahDitampilkan++;

                }

            });

            /*
            |--------------------------------------------------------------------------
            | UPDATE JUMLAH SOAL PER GRUP
            |--------------------------------------------------------------------------
            */

            groups.forEach((group) => {

                const soalGrup = Array.from(
                    group.querySelectorAll(
                        '[data-detail-soal]'
                    )
                );

                const jumlahGrup = soalGrup.filter(
                    (card) => !card.hidden
                ).length;

                const jumlahLabel = group.querySelector(
                    '[data-jumlah-grup]'
                );

                if (jumlahLabel) {

                    jumlahLabel.textContent =
                        `${jumlahGrup} Soal`;

                }

                /*
                 * Sembunyikan grup jika
                 * tidak memiliki hasil.
                 */

                group.hidden = jumlahGrup === 0;

            });

            /*
            |--------------------------------------------------------------------------
            | UPDATE TOTAL HASIL
            |--------------------------------------------------------------------------
            */

            const filterAktif =
                keyword !== '' ||
                tipe !== '' ||
                status !== '';

            jumlahSoal.textContent = filterAktif

                ?
                `${jumlahDitampilkan} dari ${totalSoal} Soal`

                :
                `${jumlahDitampilkan} Soal`;

            /*
             * Tampilkan kondisi hasil kosong.
             */

            emptyState.hidden =
                jumlahDitampilkan !== 0;

            container.hidden =
                jumlahDitampilkan === 0;

        }

        /*
        |--------------------------------------------------------------------------
        | PENCARIAN LANGSUNG SAAT MENGETIK
        |--------------------------------------------------------------------------
        */

        searchInput.addEventListener(
            'input',
            filterDetailJawaban
        );

        /*
        |--------------------------------------------------------------------------
        | FILTER TIPE SOAL
        |--------------------------------------------------------------------------
        */

        tipeInput.addEventListener(
            'change',
            filterDetailJawaban
        );

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS JAWABAN
        |--------------------------------------------------------------------------
        */

        statusInput.addEventListener(
            'change',
            filterDetailJawaban
        );

        /*
        |--------------------------------------------------------------------------
        | RESET FILTER
        |--------------------------------------------------------------------------
        */

        function resetFilter() {

            searchInput.value = '';

            tipeInput.value = '';

            statusInput.value = '';

            filterDetailJawaban();

            searchInput.focus();

        }

        resetButton.addEventListener(
            'click',
            resetFilter
        );

        resetEmptyButton?.addEventListener(
            'click',
            resetFilter
        );

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI FILTER
        |--------------------------------------------------------------------------
        */

        filterDetailJawaban();

    })();
</script>

@endsection