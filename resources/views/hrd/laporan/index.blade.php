@extends('layouts.hrd')

@section('title', 'Laporan & Analitik')
@section('page_title', 'Laporan & Analitik')
@section('page_description', 'Ringkasan data karyawan, hasil assessment, dan pengembangan kompetensi.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA STATISTIK
    |--------------------------------------------------------------------------
    */

    $statistikMaster = [
        [
            'label' => 'Karyawan Aktif',
            'nilai' => number_format($totalKaryawan),
            'satuan' => 'orang',
        ],
        [
            'label' => 'Departemen',
            'nilai' => number_format($totalDepartemen),
            'satuan' => 'departemen',
        ],
        [
            'label' => 'Jabatan',
            'nilai' => number_format($totalJabatan),
            'satuan' => 'jabatan',
        ],
        [
            'label' => 'Skill',
            'nilai' => number_format($totalSkill),
            'satuan' => 'skill',
        ],
    ];

    $statistikAssessment = [
        [
            'label' => 'Hasil Assessment',
            'nilai' => number_format($totalHasilAssessment),
            'satuan' => $labelTahun,
        ],
        [
            'label' => 'Lulus',
            'nilai' => number_format($totalLulus),
            'satuan' => 'hasil assessment',
            'warna' => 'hijau',
        ],
        [
            'label' => 'Tidak Lulus',
            'nilai' => number_format($totalTidakLulus),
            'satuan' => 'hasil assessment',
            'warna' => 'merah',
        ],
        [
            'label' => 'Tingkat Kelulusan',
            'nilai' => number_format($tingkatKelulusan, 2) . '%',
            'satuan' => 'Rata-rata nilai: ' . number_format($rataRataNilai, 2),
            'warna' => 'kuning',
        ],
    ];

    $statistikPengembangan = [
        [
            'label' => 'Total Pengembangan',
            'nilai' => number_format($totalPengembangan),
            'satuan' => 'pengajuan',
        ],
        [
            'label' => 'Diajukan',
            'nilai' => number_format($pengembanganDiajukan),
            'satuan' => 'pengajuan',
            'warna' => 'kuning',
        ],
        [
            'label' => 'Diproses',
            'nilai' => number_format($pengembanganDiproses),
            'satuan' => 'pengajuan',
            'warna' => 'biru',
        ],
        [
            'label' => 'Disetujui',
            'nilai' => number_format($pengembanganDisetujui),
            'satuan' => 'pengajuan',
            'warna' => 'hijau',
        ],
        [
            'label' => 'Ditolak',
            'nilai' => number_format($pengembanganDitolak),
            'satuan' => 'pengajuan',
            'warna' => 'merah',
        ],
    ];

    $statistikRealisasi = [
        [
            'label' => 'Perubahan Jabatan',
            'nilai' => number_format($totalPerubahanJabatan),
            'satuan' => 'Perubahan terealisasi',
        ],
        [
            'label' => 'Promosi Struktural',
            'nilai' => number_format($totalPromosiStruktural),
            'satuan' => 'Promosi terealisasi',
        ],
        [
            'label' => 'Pemindahan Jabatan',
            'nilai' => number_format($totalPemindahanAktual),
            'satuan' => 'Pemindahan terealisasi',
        ],
        [
            'label' => 'Peningkatan Skill',
            'nilai' => number_format($totalPeningkatanSkill),
            'satuan' => 'Pengajuan disetujui',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | KELOMPOK CARD STATISTIK
    |--------------------------------------------------------------------------
    */

    $kelompokStatistik = [
        [
            'judul' => 'Ringkasan Data Karyawan',
            'deskripsi' => 'Data master berdasarkan kondisi terakhir pada Data Warehouse.',
            'items' => $statistikMaster,
            'grid' => 'grid-cols-2 xl:grid-cols-4',
        ],
        [
            'judul' => 'Ringkasan Hasil Assessment',
            'deskripsi' => 'Ringkasan hasil assessment ' . $labelTahun . '.',
            'items' => $statistikAssessment,
            'grid' => 'grid-cols-2 xl:grid-cols-4',
        ],
        [
            'judul' => 'Ringkasan Pengembangan Karyawan',
            'deskripsi' => 'Status terakhir pengajuan pengembangan ' . $labelTahun . '.',
            'items' => $statistikPengembangan,
            'grid' => 'grid-cols-2 lg:grid-cols-3 xl:grid-cols-5',
        ],
        [
            'judul' => 'Realisasi Pengembangan',
            'deskripsi' => 'Realisasi perubahan jabatan dan pengembangan ' . $labelTahun . '.',
            'items' => $statistikRealisasi,
            'grid' => 'grid-cols-2 xl:grid-cols-4',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | WARNA STATISTIK
    |--------------------------------------------------------------------------
    */

    $warnaStatistik = [
        'default' => [
            'text' => 'text-[#304c3f]',
            'line' => 'bg-[#4c7b58]',
            'card' => 'border-[#e0e5df] bg-[#fafbf9]',
        ],
        'hijau' => [
            'text' => 'text-[#4c7b58]',
            'line' => 'bg-[#4c7b58]',
            'card' => 'border-[#d3e3d6] bg-[#f4f8f4]',
        ],
        'kuning' => [
            'text' => 'text-[#806719]',
            'line' => 'bg-[#e3b535]',
            'card' => 'border-[#ead79c] bg-[#fdf9eb]',
        ],
        'merah' => [
            'text' => 'text-red-600',
            'line' => 'bg-red-400',
            'card' => 'border-red-100 bg-[#fffafa]',
        ],
        'biru' => [
            'text' => 'text-blue-700',
            'line' => 'bg-blue-400',
            'card' => 'border-blue-100 bg-[#f8faff]',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | STATUS DAN JENIS PENGAJUAN
    |--------------------------------------------------------------------------
    */

    $statusLabels = [
        'diajukan' => 'Diajukan',
        'diproses' => 'Diproses',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];

    $statusClasses = [
        'diajukan' => 'border-[#ead79c] bg-[#fdf6df] text-[#806719]',
        'diproses' => 'border-blue-200 bg-blue-50 text-blue-700',
        'disetujui' => 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',
        'ditolak' => 'border-red-200 bg-red-50 text-red-700',
    ];

    $jenisLabels = [
        'kenaikan_jabatan' => 'Kenaikan Jabatan',
        'pemindahan_jabatan' => 'Pemindahan Jabatan',
        'peningkatan_skill' => 'Peningkatan Skill',
    ];

    $jenisClasses = [
        'kenaikan_jabatan' =>
            'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',

        'pemindahan_jabatan' =>
            'border-blue-200 bg-blue-50 text-blue-700',

        'peningkatan_skill' =>
            'border-[#ead79c] bg-[#fdf6df] text-[#806719]',
    ];

    $formatTanggal = function ($tanggal) {
        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->format('d M Y')
            : '-';
    };

    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI TAMPILAN GRAFIK
    |--------------------------------------------------------------------------
    */

    $daftarGrafik = [
        [
            'id' => 'assessmentStatusChart',
            'judul' => 'Status Hasil Assessment',
            'deskripsi' => 'Perbandingan hasil assessment lulus dan tidak lulus ' . $labelTahun . '.',
            'height' => 'h-[280px]',
            'span' => '',
            'scroll' => false,
        ],
        [
            'id' => 'pengembanganJenisChart',
            'judul' => 'Pengembangan Berdasarkan Jenis',
            'deskripsi' => 'Distribusi pengajuan pengembangan berdasarkan jenis.',
            'height' => 'h-[280px]',
            'span' => '',
            'scroll' => false,
        ],
        [
            'id' => 'jabatanChart',
            'judul' => 'Karyawan Aktif per Jabatan',
            'deskripsi' => 'Distribusi karyawan aktif berdasarkan jabatan pada pembaruan terakhir.',
            'height' => 'h-[350px]',
            'span' => '',
            'scroll' => true,
        ],
        [
            'id' => 'departemenChart',
            'judul' => 'Karyawan Aktif per Departemen',
            'deskripsi' => 'Distribusi karyawan aktif berdasarkan departemen pada pembaruan terakhir.',
            'height' => 'h-[350px]',
            'span' => '',
            'scroll' => true,
        ],
        [
            'id' => 'assessmentTrendChart',
            'judul' => 'Tren Hasil Assessment',
            'deskripsi' => 'Perkembangan hasil assessment dari Januari hingga Desember ' . $labelTahun . '.',
            'height' => 'h-[320px]',
            'span' => 'xl:col-span-2',
            'scroll' => false,
        ],
        [
            'id' => 'promotionSequenceChart',
            'judul' => 'Promosi Struktural per Urutan',
            'deskripsi' => 'Jumlah promosi jabatan struktural terealisasi ' . $labelTahun . '.',
            'height' => 'h-[320px]',
            'span' => '',
            'scroll' => false,
        ],
        [
            'id' => 'developmentDecisionChart',
            'judul' => 'Keputusan Pengajuan per Bulan',
            'deskripsi' => 'Tren pengajuan disetujui dan ditolak berdasarkan tanggal keputusan.',
            'height' => 'h-[320px]',
            'span' => '',
            'scroll' => false,
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | DATA GRAFIK DARI DATA WAREHOUSE
    |--------------------------------------------------------------------------
    |
    | Semua variabel tetap berasal dari controller asli.
    |
    */

    $chartData = [
        'assessment' => [
            'labels' => ['Lulus', 'Tidak Lulus'],
            'values' => [
                $totalLulus,
                $totalTidakLulus,
            ],
        ],

        'pengembangan' => [
            'labels' => $labelPengembanganJenis,
            'values' => $dataPengembanganJenis,
        ],

        'jabatan' => [
            'labels' => $karyawanPerJabatan
                ->pluck('label_jabatan')->values(),

            'values' => $karyawanPerJabatan
                ->pluck('jumlah')->values(),
        ],

        'departemen' => [
            'labels' => $karyawanPerDepartemen
                ->pluck('nama_departemen')->values(),

            'values' => $karyawanPerDepartemen
                ->pluck('jumlah')->values(),
        ],

        'trenAssessment' => [
            'labels' => $labelBulan,
            'lulus' => $dataLulusBulanan,
            'tidakLulus' => $dataTidakLulusBulanan,
        ],

        'promosi' => [
            'labels' => $labelPromosiPerUrutan,
            'values' => $dataPromosiPerUrutan,
        ],

        'keputusan' => [
            'labels' => $labelBulan,
            'disetujui' => $dataDisetujuiBulanan,
            'ditolak' => $dataDitolakBulanan,
        ],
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
        flex-wrap items-center justify-between
        gap-3 rounded-lg bg-[#f4f6f3]
        py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0 cursor-pointer
        items-center justify-center gap-2
        whitespace-nowrap rounded-lg border px-4
        text-sm font-semibold no-underline
        transition-colors duration-200
        focus-visible:outline focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $greenButtonClass = '
        border-[#4c7b58] bg-[#4c7b58] text-white
        hover:border-[#2c4a3e] hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white text-[#304c3f]
        hover:border-[#4c7b58] hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $inputClass = '
        box-border block h-10 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $tableHeaderClass = '
        px-4 py-3.5 text-xs font-bold
        text-[#304c3f] align-middle whitespace-nowrap
    ';

    $tableBodyClass = '
        px-4 py-4 text-sm leading-relaxed
        align-middle text-gray-700
    ';

    $badgeClass = '
        inline-flex items-center justify-center
        rounded-md border px-3 py-1.5
        text-xs font-semibold whitespace-nowrap
    ';
@endphp

<div id="laporanPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         HEADER DAN FILTER TAHUN
    ========================================= --}}

    <section class="rounded-xl border
                    border-[#e0e5df] bg-white p-4 sm:p-5">

        <div class="flex min-w-0 flex-wrap items-center
                    justify-between gap-4">

            <div class="min-w-0 flex-1 basis-[260px]">

                <h2 class="text-base font-bold text-[#304c3f]">
                    Dashboard Analitik
                </h2>

                <p class="mt-1.5 text-xs leading-relaxed text-gray-500">
                    Ringkasan data dan analisis pengembangan karyawan
                    berdasarkan Data Warehouse.
                </p>

            </div>

            {{-- FILTER TAHUN OTOMATIS --}}

            <form id="formFilterTahun"
                  method="GET"
                  action="{{ route('hrd.laporan.index') }}"
                  class="flex min-w-0 flex-wrap items-center gap-2">

                <label for="filter-tahun"
                       class="text-sm font-semibold text-[#304c3f]">
                    Tahun
                </label>

                <select id="filter-tahun"
                        name="tahun"
                        class="{{ $inputClass }}
                               !w-[155px] cursor-pointer">

                    @foreach ($tahunTersedia as $tahunItem)

                        <option value="{{ $tahunItem }}"
                            @selected((string) $tahun === (string) $tahunItem)>

                            {{ $tahunItem === 'semua'
                                ? 'Semua Tahun'
                                : $tahunItem }}

                        </option>

                    @endforeach

                </select>

                {{-- RESET SELALU TERSEDIA --}}

                <a id="resetFilterTahun"
                   href="{{ route('hrd.laporan.index') }}"
                   class="{{ $buttonClass }}
                          {{ $outlineButtonClass }} w-[76px]">
                    Reset
                </a>

                {{-- FALLBACK TANPA JAVASCRIPT --}}

                <button id="submitFilterTahun"
                        type="submit"
                        class="{{ $buttonClass }}
                               {{ $greenButtonClass }}
                               [&[hidden]]:!hidden">
                    Terapkan
                </button>

            </form>

        </div>

        {{-- INFORMASI SUMBER DATA --}}

        <div class="mt-4 flex items-start gap-2.5
                    rounded-lg border border-[#e0e5df]
                    bg-[#f4f6f3] px-4 py-3">

            <svg aria-hidden="true"
                 class="mt-0.5 h-4 w-4 shrink-0 text-[#4c7b58]"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <ellipse cx="12" cy="5" rx="8" ry="3"/>
                <path d="M4 5v7c0 4 16 4 16 0V5"/>
                <path d="M4 12v7c0 4 16 4 16 0v-7"/>
            </svg>

            <div class="min-w-0">

                <p class="text-xs font-semibold text-[#304c3f]">
                    Sumber Data: Data Warehouse
                </p>

                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                    Data master dan distribusi karyawan mengikuti
                    pembaruan terakhir. Filter tahun berlaku untuk
                    aktivitas assessment dan pengembangan.
                </p>

            </div>

        </div>

    </section>

    {{-- STATUS FILTER --}}

    <div id="statusFilterLaporan"
         role="status"
         aria-live="polite"
         class="sr-only">
    </div>

    {{-- LINK FALLBACK JIKA LIVE FILTER GAGAL --}}

    <a id="fallbackFilterLaporan"
       hidden
       href="{{ route('hrd.laporan.index') }}"
       class="inline-flex text-sm font-semibold text-[#4c7b58]
              hover:underline [&[hidden]]:!hidden">

        Muat ulang halaman dengan filter yang dipilih

    </a>

    {{-- =========================================
         SELURUH HASIL LAPORAN
    ========================================= --}}

    <div id="laporanResults"
         aria-busy="false"
         class="min-w-0 space-y-5
                transition-opacity duration-150">

        {{-- DATA UNTUK CHART.JS --}}

        <div id="laporanChartData"
             hidden
             data-chart="{{ json_encode(
                 $chartData,
                 JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
             ) }}">
        </div>

        {{-- INFORMASI PERIODE --}}

        <div class="flex flex-wrap items-center
                    justify-between gap-2 px-1">

            <p class="text-sm font-semibold text-[#304c3f]">
                Ringkasan Laporan
            </p>

            <span class="inline-flex items-center gap-2
                         rounded-md border border-[#d3e3d6]
                         bg-[#edf3ee] px-3 py-1.5
                         text-xs font-semibold text-[#4c7b58]">

                <svg aria-hidden="true"
                     class="h-3.5 w-3.5"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>
                </svg>

                {{ ucfirst($labelTahun) }}

            </span>

        </div>

        {{-- =========================================
             CARD STATISTIK
        ========================================= --}}

        @foreach ($kelompokStatistik as $kelompok)

            <section class="{{ $sectionClass }}">

                {{-- HEADER BAGIAN --}}

                <div class="{{ $sectionTitleClass }}">

                    <span aria-hidden="true"
                          class="{{ $sectionLineClass }}">
                    </span>

                    <h2 class="text-base font-bold text-[#304c3f]">
                        {{ $kelompok['judul'] }}
                    </h2>

                </div>

                <p class="mb-4 mt-3 text-xs
                          leading-relaxed text-gray-500">
                    {{ $kelompok['deskripsi'] }}
                </p>

                {{-- CARD NILAI STATISTIK --}}

                <div class="grid min-w-0 gap-3 {{ $kelompok['grid'] }}">

                    @foreach ($kelompok['items'] as $item)

                        @php
                            $warna = $warnaStatistik[
                                $item['warna'] ?? 'default'
                            ] ?? $warnaStatistik['default'];
                        @endphp

                        <div class="relative flex min-h-[125px]
                                    min-w-0 flex-col rounded-lg border
                                    p-3.5 sm:p-4
                                    {{ $warna['card'] }}">

                            {{-- LABEL --}}

                            <p class="min-h-[32px]
                                      text-xs font-medium
                                      leading-relaxed text-gray-500">

                                {{ $item['label'] }}

                            </p>

                            {{-- NILAI --}}

                            <p class="mt-1.5 text-2xl font-bold
                                      leading-tight tabular-nums
                                      sm:text-3xl
                                      [overflow-wrap:anywhere]
                                      {{ $warna['text'] }}">

                                {{ $item['nilai'] }}

                            </p>

                            {{-- SATUAN --}}

                            <p class="mt-2 text-xs
                                      leading-relaxed text-gray-500">

                                {{ $item['satuan'] }}

                            </p>

                            {{-- GARIS AKSEN --}}

                            <div class="mt-auto pt-4">

                                <div class="h-1 w-8 rounded-full
                                            {{ $warna['line'] }}">
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                @if ($kelompok['judul'] === 'Ringkasan Pengembangan Karyawan')

                    <p class="mt-4 text-xs leading-relaxed text-gray-500">
                        Status mengikuti kondisi terakhir pengajuan.
                        Tren keputusan menggunakan tanggal keputusan.
                    </p>

                @endif

            </section>

        @endforeach

        {{-- =========================================
             GRAFIK LAPORAN DAN ANALITIK
        ========================================= --}}

        <div class="grid min-w-0 grid-cols-1 gap-5 xl:grid-cols-2">

            @foreach ($daftarGrafik as $grafik)

                <section class="{{ $sectionClass }} {{ $grafik['span'] }}">

                    {{-- JUDUL GRAFIK --}}

                    <div class="{{ $sectionTitleClass }}">

                        <span aria-hidden="true"
                              class="{{ $sectionLineClass }}">
                        </span>

                        <h2 class="text-sm font-bold text-[#304c3f]
                                   sm:text-base">

                            {{ $grafik['judul'] }}

                        </h2>

                    </div>

                    <p class="mb-4 mt-3 min-h-[32px]
                              text-xs leading-relaxed text-gray-500">

                        {{ $grafik['deskripsi'] }}

                    </p>

                    {{-- AREA GRAFIK --}}

                    <div class="min-w-0
                                {{ $grafik['scroll']
                                    ? 'max-h-[420px] overflow-y-auto
                                       [scrollbar-width:thin]
                                       [scrollbar-color:#c4d0c7_#f4f6f3]'
                                    : '' }}">

                        <div data-chart-wrapper
                             class="relative min-w-0 w-full
                                    {{ $grafik['height'] }}
                                    [&[hidden]]:!hidden">

                            <canvas id="{{ $grafik['id'] }}"
                                    role="img"
                                    aria-label="{{ $grafik['judul'] }}">
                            </canvas>

                        </div>

                    </div>

                    {{-- KONDISI GRAFIK KOSONG --}}

                    <div id="{{ $grafik['id'] }}Empty"
                         hidden
                         class="flex min-h-[240px]
                                flex-col items-center justify-center
                                gap-2 rounded-lg bg-[#fafbf9]
                                px-4 py-8 text-center
                                [&[hidden]]:!hidden">

                        <svg aria-hidden="true"
                             class="h-10 w-10 text-[#9caf9f]"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="M8 16v-4M13 16V8M18 16V5"/>
                        </svg>

                        <p class="text-sm font-semibold text-gray-700">
                            Belum ada data grafik
                        </p>

                        <p class="text-xs text-gray-500">
                            Data akan ditampilkan apabila tersedia.
                        </p>

                    </div>

                </section>

            @endforeach

        </div>

        {{-- =========================================
             PENGEMBANGAN TERBARU
        ========================================= --}}

        <section id="pengembanganTerbaruSection"
                 class="box-border w-full min-w-0
                        rounded-xl border border-[#e0e5df] bg-white">

            {{-- HEADER DAN LIVE SEARCH --}}

            <div class="flex min-w-0 flex-wrap items-center
                        justify-between gap-3 border-b
                        border-[#e0e5df] px-5 py-4">

                <h2 class="shrink-0 text-base font-bold text-[#304c3f]">
                    Pengembangan Terbaru
                </h2>

                <div class="flex min-w-0 flex-1 basis-[430px]
                            flex-wrap items-center justify-end gap-2">

                    {{-- INPUT PENCARIAN --}}

                    <div class="relative min-w-0 flex-1
                                basis-[180px] max-w-[280px]">

                        <svg aria-hidden="true"
                             class="pointer-events-none absolute
                                    left-3 top-1/2 h-4 w-4
                                    -translate-y-1/2 text-gray-400"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 4 4"/>
                        </svg>

                        <input type="search"
                               id="searchPengembangan"
                               placeholder="Cari pengembangan..."
                               aria-label="Cari pengembangan terbaru"
                               autocomplete="off"
                               class="{{ $inputClass }} !pl-9">

                    </div>

                    {{-- TOMBOL RESET --}}

                    <button type="button"
                            data-reset-pengembangan
                            class="{{ $buttonClass }}
                                   {{ $outlineButtonClass }} w-[76px]">
                        Reset
                    </button>

                    {{-- TOTAL DATA --}}

                    <span role="status"
                          aria-live="polite"
                          class="inline-flex shrink-0 items-center
                                 gap-2 px-2 text-xs text-gray-500">

                        Total Data

                        <strong id="totalPengembanganTampil"
                                class="rounded-md bg-[#e8eee9]
                                       px-3 py-1.5 font-semibold
                                       tabular-nums text-[#304c3f]">

                            {{ $pengembanganTerbaru->count() }}

                        </strong>

                    </span>

                </div>

            </div>

            <div class="border-b border-[#e0e5df] px-5 py-3">

                <p class="text-xs leading-relaxed text-gray-500">
                    Daftar 10 aktivitas pengajuan pengembangan terbaru
                    {{ $labelTahun }}.
                </p>

            </div>

            {{-- =========================================
                 TABEL PENGEMBANGAN TERBARU
            ========================================= --}}

            <div class="w-full min-w-0 overflow-x-auto
                        [scrollbar-width:thin]
                        [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[1150px]
                              table-fixed border-collapse text-sm">

                    <colgroup>
                        <col class="w-[55px]">
                        <col class="w-[18%]">
                        <col class="w-[175px]">
                        <col>
                        <col class="w-[120px]">
                        <col class="w-[145px]">
                        <col class="w-[145px]">
                    </colgroup>

                    {{-- HEADER TABEL --}}

                    <thead class="border-b border-[#e0e5df]
                                  bg-[#f4f6f3]">

                        <tr>

                            @foreach ([
                                'No',
                                'Karyawan',
                                'Jenis',
                                'Detail',
                                'Status',
                                'Tanggal Pengajuan',
                                'Tanggal Keputusan'
                            ] as $judulKolom)

                                <th scope="col"
                                    class="{{ $tableHeaderClass }}
                                    {{ in_array($judulKolom, [
                                        'No',
                                        'Status',
                                        'Tanggal Pengajuan',
                                        'Tanggal Keputusan'
                                    ]) ? 'text-center' : 'text-left' }}">

                                    {{ $judulKolom }}

                                </th>

                            @endforeach

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($pengembanganTerbaru as $pengajuan)

                            @php
                                $jenis = $pengajuan->jenis_pengajuan;
                                $status = $pengajuan->status;

                                $namaJenis = $jenisLabels[$jenis]
                                    ?? ucwords(str_replace(
                                        '_', ' ', $jenis ?? '-'
                                    ));

                                $warnaJenis = $jenisClasses[$jenis]
                                    ?? 'border-gray-200 bg-gray-100 text-gray-600';

                                $namaStatus = $statusLabels[$status]
                                    ?? (ucfirst($status ?? '') ?: '-');

                                $warnaStatus = $statusClasses[$status]
                                    ?? 'border-gray-200 bg-gray-100 text-gray-600';

                                $tanggalPengajuan =
                                    $formatTanggal($pengajuan->tanggal);

                                $tanggalKeputusan =
                                    $formatTanggal($pengajuan->tanggal_keputusan);
                            @endphp

                            <tr data-pengembangan-row
                                class="transition-colors duration-150
                                       hover:bg-[#fafbf9]
                                       [&[hidden]]:!hidden">

                                {{-- NOMOR --}}

                                <td data-pengembangan-number
                                    class="{{ $tableBodyClass }}
                                           text-center tabular-nums">

                                    {{ $loop->iteration }}

                                </td>

                                {{-- KARYAWAN --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    <p class="font-semibold text-[#304c3f]">
                                        {{ $pengajuan->nama_karyawan ?? '-' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        {{ $pengajuan->nik ?? '-' }}
                                    </p>

                                </td>

                                {{-- JENIS PENGAJUAN --}}

                                <td class="{{ $tableBodyClass }}">

                                    <span class="{{ $badgeClass }}
                                                 {{ $warnaJenis }}
                                                 !whitespace-normal">

                                        {{ $namaJenis }}

                                    </span>

                                </td>

                                {{-- =========================================
                                     DETAIL PENGEMBANGAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    @if ($jenis === 'peningkatan_skill')

                                        @if (
                                            isset($pengajuan->skill_progressions) &&
                                            $pengajuan->skill_progressions->isNotEmpty()
                                        )

                                            <div class="space-y-2">

                                                @foreach ($pengajuan->skill_progressions as $skillProgression)

                                                    <div class="text-xs leading-relaxed">

                                                        <p class="font-semibold text-[#304c3f]">
                                                            {{ $skillProgression->nama_skill }}
                                                        </p>

                                                        <div class="mt-1 flex flex-wrap
                                                                    items-center gap-1.5">

                                                            <span class="text-gray-500">
                                                                Level {{ $skillProgression->level_sebelum ?? '-' }}
                                                            </span>

                                                            <span class="text-[#4c7b58]">
                                                                &rarr;
                                                            </span>

                                                            <span class="font-semibold text-[#304c3f]">
                                                                Level {{ $skillProgression->level_sesudah ?? '-' }}
                                                            </span>

                                                        </div>

                                                    </div>

                                                @endforeach

                                            </div>

                                        @else

                                            {{-- PENINGKATAN LEVEL JABATAN --}}

                                            <div class="flex flex-wrap items-center
                                                        gap-1.5 text-sm">

                                                <span class="text-gray-600">

                                                    {{ $pengajuan->jabatan_asal
                                                        ?? $pengajuan->nama_skill
                                                        ?? '-' }}

                                                </span>

                                                <span class="text-[#4c7b58]">
                                                    &rarr;
                                                </span>

                                                <span class="font-semibold text-[#304c3f]">

                                                    {{ $pengajuan->jabatan_tujuan
                                                        ?? $pengajuan->nama_skill
                                                        ?? '-' }}

                                                </span>

                                            </div>

                                            @if (
                                                $pengajuan->level_sebelum !== null ||
                                                $pengajuan->level_sesudah !== null
                                            )

                                                <div class="mt-2 flex flex-wrap
                                                            items-center gap-1.5">

                                                    <span class="rounded-md border
                                                                 border-gray-200
                                                                 bg-gray-100 px-2 py-1
                                                                 text-xs text-gray-600">

                                                        Level {{ $pengajuan->level_sebelum ?? '-' }}

                                                    </span>

                                                    <span class="text-[#4c7b58]">
                                                        &rarr;
                                                    </span>

                                                    <span class="rounded-md border
                                                                 border-[#ead79c]
                                                                 bg-[#fdf6df] px-2 py-1
                                                                 text-xs font-semibold
                                                                 text-[#806719]">

                                                        Level {{ $pengajuan->level_sesudah ?? '-' }}

                                                    </span>

                                                </div>

                                            @endif

                                        @endif

                                    @else

                                        {{-- KENAIKAN DAN PEMINDAHAN JABATAN --}}

                                        <div class="flex min-w-0 flex-wrap
                                                    items-center gap-1.5">

                                            <span class="text-gray-600">

                                                {{ $pengajuan->jabatan_asal ?? '-' }}

                                                @if (
                                                    $pengajuan->tipe_jabatan_asal === 'struktural' &&
                                                    $pengajuan->urutan_asal !== null
                                                )

                                                    <span class="text-xs text-gray-500">
                                                        (Urutan {{ $pengajuan->urutan_asal }})
                                                    </span>

                                                @endif

                                            </span>

                                            <span class="text-[#4c7b58]">
                                                &rarr;
                                            </span>

                                            <span class="font-semibold text-[#304c3f]">

                                                {{ $pengajuan->jabatan_tujuan ?? '-' }}

                                                @if (
                                                    $pengajuan->tipe_jabatan_tujuan === 'struktural' &&
                                                    $pengajuan->urutan_tujuan !== null
                                                )

                                                    <span class="text-xs font-normal text-gray-500">
                                                        (Urutan {{ $pengajuan->urutan_tujuan }})
                                                    </span>

                                                @endif

                                            </span>

                                        </div>

                                    @endif

                                </td>

                                {{-- STATUS --}}

                                <td class="{{ $tableBodyClass }} text-center">

                                    <span class="{{ $badgeClass }}
                                                 {{ $warnaStatus }}">

                                        {{ $namaStatus }}

                                    </span>

                                </td>

                                {{-- TANGGAL PENGAJUAN --}}

                                <td class="{{ $tableBodyClass }}
                                           whitespace-nowrap
                                           text-center tabular-nums">

                                    {{ $tanggalPengajuan }}

                                </td>

                                {{-- TANGGAL KEPUTUSAN --}}

                                <td class="{{ $tableBodyClass }}
                                           whitespace-nowrap
                                           text-center tabular-nums">

                                    {{ $tanggalKeputusan }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="px-5 py-12 text-center">

                                    <p class="text-sm font-semibold text-gray-700">
                                        Belum ada data pengembangan
                                    </p>

                                    <p class="mt-1.5 text-xs text-gray-500">
                                        Data pengembangan {{ $labelTahun }}
                                        akan ditampilkan di sini.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                        {{-- HASIL PENCARIAN KOSONG --}}

                        @if ($pengembanganTerbaru->isNotEmpty())

                            <tr id="emptySearchPengembangan"
                                hidden
                                class="[&[hidden]]:!hidden">

                                <td colspan="7"
                                    class="px-5 py-12 text-center">

                                    <svg aria-hidden="true"
                                         class="mx-auto mb-3 h-10 w-10
                                                text-[#9caf9f]"
                                         viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.5"
                                         stroke-linecap="round">
                                        <circle cx="10" cy="10" r="6"/>
                                        <path d="m15 15 5 5"/>
                                    </svg>

                                    <p class="text-sm font-semibold text-gray-700">
                                        Pengembangan tidak ditemukan
                                    </p>

                                    <p class="mt-1.5 text-xs text-gray-500">
                                        Coba gunakan kata kunci yang berbeda.
                                    </p>

                                    <button type="button"
                                            data-reset-pengembangan
                                            class="mt-4 text-sm font-semibold
                                                   text-[#4c7b58]
                                                   hover:underline">

                                        Reset Pencarian

                                    </button>

                                </td>

                            </tr>

                        @endif

                    </tbody>

                </table>

            </div>

            {{-- INFORMASI JUMLAH DATA --}}

            @if ($pengembanganTerbaru->isNotEmpty())

                <div class="border-t border-[#e0e5df] px-5 py-4">

                    <p class="text-xs text-gray-500">

                        Menampilkan

                        <strong id="jumlahPengembanganTampil"
                                class="font-semibold text-[#304c3f]">

                            {{ $pengembanganTerbaru->count() }}

                        </strong>

                        dari

                        <strong class="font-semibold text-[#304c3f]">

                            {{ $pengembanganTerbaru->count() }}

                        </strong>

                        data pengembangan terbaru

                    </p>

                </div>

            @endif

        </section>

    </div>

</div>

{{-- =========================================
     CHART.JS
========================================= --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    (() => {

        const initLaporan = () => {

            const page = document.getElementById('laporanPage');

            if (!page) return;

            const form = page.querySelector('#formFilterTahun');
            const tahunInput = page.querySelector('#filter-tahun');
            const resetButton = page.querySelector('#resetFilterTahun');
            const submitButton = page.querySelector('#submitFilterTahun');
            const results = page.querySelector('#laporanResults');
            const statusMessage = page.querySelector('#statusFilterLaporan');
            const fallbackLink = page.querySelector('#fallbackFilterLaporan');

            if (
                !form ||
                !tahunInput ||
                !resetButton ||
                !submitButton ||
                !results ||
                !statusMessage ||
                !fallbackLink
            ) return;

            let requestController = null;
            let requestVersion = 0;

            const charts = new Map();

            const originalStatusClass = 'sr-only';

            submitButton.hidden = true;

            /*
            |--------------------------------------------------------------------------
            | PALET WARNA
            |--------------------------------------------------------------------------
            */

            const warna = {
                hijau: '#4c7b58',
                hijauGelap: '#304c3f',
                hijauMuda: '#91b59a',
                kuning: '#e3b535',
                merah: '#d87676',
                grid: '#edf1ed',
                text: '#6b7280',
                putih: '#ffffff'
            };

            const warnaGrafik = [
                warna.hijau,
                warna.kuning,
                warna.hijauMuda,
                warna.hijauGelap,
                '#b8c9b9',
                '#d3a96a',
                '#789b83',
                '#aab8ad'
            ];

            /*
            |--------------------------------------------------------------------------
            | PENGATURAN CHART.JS
            |--------------------------------------------------------------------------
            */

            if (typeof window.Chart !== 'undefined') {

                Chart.defaults.font.family = 'Arial, sans-serif';
                Chart.defaults.font.size = 12;
                Chart.defaults.color = warna.text;

                Chart.defaults.plugins.legend.labels.usePointStyle = true;

            }

            const animasiChart = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches
                ? false
                : {
                    duration: 350
                };

            const numberArray = (data) => {

                return Array.isArray(data)
                    ? data.map(value => Number(value) || 0)
                    : [];

            };

            const labelArray = (data) => {

                return Array.isArray(data)
                    ? data.map(value => String(value))
                    : [];

            };

            /*
            |--------------------------------------------------------------------------
            | HAPUS INSTANCE GRAFIK SEBELUMNYA
            |--------------------------------------------------------------------------
            */

            const destroyCharts = () => {

                charts.forEach(chart => {
                    chart.destroy();
                });

                charts.clear();

            };

            /*
            |--------------------------------------------------------------------------
            | KONDISI GRAFIK KOSONG
            |--------------------------------------------------------------------------
            */

            const setChartEmpty = (
                id,
                empty,
                message = 'Data akan ditampilkan apabila tersedia.'
            ) => {

                const canvas = page.querySelector(`#${id}`);
                const emptyElement = page.querySelector(`#${id}Empty`);

                if (!canvas || !emptyElement) return;

                const wrapper = canvas.closest('[data-chart-wrapper]');

                if (wrapper) {
                    wrapper.hidden = empty;
                }

                emptyElement.hidden = !empty;

                const description = emptyElement.querySelector(
                    'p:last-child'
                );

                if (description) {
                    description.textContent = message;
                }

            };

            /*
            |--------------------------------------------------------------------------
            | MEMBUAT GRAFIK
            |--------------------------------------------------------------------------
            */

            const createChart = (id, config, hasData = true) => {

                const canvas = page.querySelector(`#${id}`);

                if (!canvas) return;

                if (charts.has(id)) {

                    charts.get(id).destroy();
                    charts.delete(id);

                }

                if (!hasData) {

                    setChartEmpty(id, true);
                    return;

                }

                if (typeof window.Chart === 'undefined') {

                    setChartEmpty(
                        id,
                        true,
                        'Chart.js gagal dimuat. Periksa koneksi internet.'
                    );

                    return;

                }

                setChartEmpty(id, false);

                try {

                    const chart = new Chart(canvas, config);

                    charts.set(id, chart);

                } catch (error) {

                    console.error(error);

                    setChartEmpty(
                        id,
                        true,
                        'Terjadi kesalahan saat menampilkan grafik.'
                    );

                }

            };

            /*
            |--------------------------------------------------------------------------
            | OPSI GRAFIK LINGKARAN
            |--------------------------------------------------------------------------
            */

            const circularOptions = () => ({

                responsive: true,
                maintainAspectRatio: false,
                animation: animasiChart,

                layout: {
                    padding: 8
                },

                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {
                            padding: 18,
                            boxWidth: 9,
                            boxHeight: 9,
                            usePointStyle: true
                        }

                    },

                    tooltip: {

                        padding: 12,

                        callbacks: {

                            label: (context) => {

                                const value = Number(
                                    context.raw || 0
                                );

                                const values = numberArray(
                                    context.dataset.data
                                );

                                const total = values.reduce(
                                    (sum, item) => sum + item,
                                    0
                                );

                                const percentage = total > 0
                                    ? ((value / total) * 100).toFixed(1)
                                    : '0.0';

                                return `${context.label}: ${value} (${percentage}%)`;

                            }

                        }

                    }

                }

            });

            /*
            |--------------------------------------------------------------------------
            | OPSI GRAFIK BATANG
            |--------------------------------------------------------------------------
            */

            const barOptions = (horizontal = false) => ({

                responsive: true,
                maintainAspectRatio: false,
                animation: animasiChart,

                indexAxis: horizontal ? 'y' : 'x',

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {
                        padding: 12
                    }

                },

                scales: horizontal
                    ? {

                        x: {

                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            },

                            grid: {
                                color: warna.grid
                            }

                        },

                        y: {

                            grid: {
                                display: false
                            },

                            ticks: {

                                autoSkip: false,

                                font: {
                                    size: 11
                                }

                            }

                        }

                    }
                    : {

                        x: {

                            grid: {
                                display: false
                            },

                            ticks: {
                                maxRotation: 45,
                                minRotation: 0
                            }

                        },

                        y: {

                            beginAtZero: true,

                            ticks: {
                                precision: 0
                            },

                            grid: {
                                color: warna.grid
                            }

                        }

                    }

            });

            /*
            |--------------------------------------------------------------------------
            | OPSI GRAFIK GARIS
            |--------------------------------------------------------------------------
            */

            const lineOptions = () => ({

                responsive: true,
                maintainAspectRatio: false,
                animation: animasiChart,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {

                    legend: {

                        position: 'bottom',

                        labels: {
                            padding: 18,
                            usePointStyle: true,
                            boxWidth: 9,
                            boxHeight: 9
                        }

                    },

                    tooltip: {
                        padding: 12
                    }

                },

                scales: {

                    x: {

                        grid: {
                            display: false
                        }

                    },

                    y: {

                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        },

                        grid: {
                            color: warna.grid
                        }

                    }

                }

            });

            /*
            |--------------------------------------------------------------------------
            | UKURAN GRAFIK DISTRIBUSI
            |--------------------------------------------------------------------------
            |
            | Tinggi menyesuaikan jumlah jabatan/departemen.
            | Card tidak ikut membesar karena area grafik dapat discroll.
            |
            */

            const resizeDistribution = (id, totalLabels) => {

                const canvas = page.querySelector(`#${id}`);

                if (!canvas) return;

                const wrapper = canvas.closest('[data-chart-wrapper]');

                if (!wrapper) return;

                const height = Math.max(
                    350,
                    totalLabels * 34 + 55
                );

                wrapper.style.height = `${height}px`;

            };

            /*
            |--------------------------------------------------------------------------
            | DATASET GRAFIK GARIS
            |--------------------------------------------------------------------------
            */

            const lineDataset = (label, values, color) => ({

                label: label,

                data: numberArray(values),

                borderColor: color,

                backgroundColor: `${color}12`,

                fill: true,

                tension: 0.3,

                borderWidth: 2.3,

                pointRadius: 3,

                pointHoverRadius: 5,

                pointBackgroundColor: color,

                pointBorderColor: warna.putih,

                pointBorderWidth: 1.5

            });

            /*
            |--------------------------------------------------------------------------
            | INISIALISASI SELURUH GRAFIK
            |--------------------------------------------------------------------------
            */

            const renderCharts = () => {

                destroyCharts();

                const dataElement = page.querySelector(
                    '#laporanChartData'
                );

                if (!dataElement) return;

                let data;

                try {

                    data = JSON.parse(
                        dataElement.dataset.chart || '{}'
                    );

                } catch (error) {

                    console.error(error);

                    page.querySelectorAll('canvas[id]').forEach(canvas => {

                        setChartEmpty(
                            canvas.id,
                            true,
                            'Data grafik tidak dapat dibaca.'
                        );

                    });

                    return;

                }

                /*
                 * 1. STATUS HASIL ASSESSMENT
                 */

                const assessmentValues = numberArray(
                    data.assessment.values
                );

                createChart(
                    'assessmentStatusChart',
                    {
                        type: 'doughnut',

                        data: {

                            labels: labelArray(
                                data.assessment.labels
                            ),

                            datasets: [{

                                data: assessmentValues,

                                backgroundColor: [
                                    warna.hijau,
                                    warna.merah
                                ],

                                borderColor: warna.putih,

                                borderWidth: 3,

                                hoverOffset: 5

                            }]

                        },

                        options: {

                            ...circularOptions(),

                            cutout: '70%'

                        }
                    },

                    assessmentValues.some(value => value > 0)
                );

                /*
                 * 2. PENGEMBANGAN BERDASARKAN JENIS
                 */

                const pengembanganValues = numberArray(
                    data.pengembangan.values
                );

                createChart(
                    'pengembanganJenisChart',
                    {
                        type: 'doughnut',

                        data: {

                            labels: labelArray(
                                data.pengembangan.labels
                            ),

                            datasets: [{

                                data: pengembanganValues,

                                backgroundColor: warnaGrafik,

                                borderWidth: 3,

                                borderColor: warna.putih,

                                hoverOffset: 5

                            }]

                        },

                        options: {

                            ...circularOptions(),

                            cutout: '62%'

                        }
                    },

                    pengembanganValues.some(value => value > 0)
                );

                /*
                 * 3. KARYAWAN AKTIF PER JABATAN
                 */

                const jabatanLabels = labelArray(
                    data.jabatan.labels
                );

                resizeDistribution(
                    'jabatanChart',
                    jabatanLabels.length
                );

                createChart(
                    'jabatanChart',
                    {
                        type: 'bar',

                        data: {

                            labels: jabatanLabels,

                            datasets: [{

                                label: 'Karyawan Aktif',

                                data: numberArray(
                                    data.jabatan.values
                                ),

                                backgroundColor: warna.hijau,

                                borderRadius: 5,

                                maxBarThickness: 19

                            }]

                        },

                        options: barOptions(true)
                    },

                    jabatanLabels.length > 0
                );

                /*
                 * 4. KARYAWAN AKTIF PER DEPARTEMEN
                 */

                const departemenLabels = labelArray(
                    data.departemen.labels
                );

                resizeDistribution(
                    'departemenChart',
                    departemenLabels.length
                );

                createChart(
                    'departemenChart',
                    {
                        type: 'bar',

                        data: {

                            labels: departemenLabels,

                            datasets: [{

                                label: 'Karyawan Aktif',

                                data: numberArray(
                                    data.departemen.values
                                ),

                                backgroundColor: warna.hijauMuda,

                                borderRadius: 5,

                                maxBarThickness: 19

                            }]

                        },

                        options: barOptions(true)
                    },

                    departemenLabels.length > 0
                );

                /*
                 * 5. TREN HASIL ASSESSMENT
                 */

                createChart(
                    'assessmentTrendChart',
                    {
                        type: 'line',

                        data: {

                            labels: labelArray(
                                data.trenAssessment.labels
                            ),

                            datasets: [

                                lineDataset(
                                    'Lulus',
                                    data.trenAssessment.lulus,
                                    warna.hijau
                                ),

                                lineDataset(
                                    'Tidak Lulus',
                                    data.trenAssessment.tidakLulus,
                                    warna.merah
                                )

                            ]

                        },

                        options: lineOptions()
                    },

                    labelArray(
                        data.trenAssessment.labels
                    ).length > 0
                );

                /*
                 * 6. PROMOSI STRUKTURAL PER URUTAN
                 */

                createChart(
                    'promotionSequenceChart',
                    {
                        type: 'bar',

                        data: {

                            labels: labelArray(
                                data.promosi.labels
                            ),

                            datasets: [{

                                label: 'Promosi Terealisasi',

                                data: numberArray(
                                    data.promosi.values
                                ),

                                backgroundColor: warna.kuning,

                                borderRadius: 5,

                                maxBarThickness: 34

                            }]

                        },

                        options: barOptions()
                    },

                    labelArray(
                        data.promosi.labels
                    ).length > 0
                );

                /*
                 * 7. KEPUTUSAN PENGAJUAN PER BULAN
                 */

                createChart(
                    'developmentDecisionChart',
                    {
                        type: 'line',

                        data: {

                            labels: labelArray(
                                data.keputusan.labels
                            ),

                            datasets: [

                                lineDataset(
                                    'Disetujui',
                                    data.keputusan.disetujui,
                                    warna.hijau
                                ),

                                lineDataset(
                                    'Ditolak',
                                    data.keputusan.ditolak,
                                    warna.merah
                                )

                            ]

                        },

                        options: lineOptions()
                    },

                    labelArray(
                        data.keputusan.labels
                    ).length > 0
                );

            };

            /*
            |--------------------------------------------------------------------------
            | LIVE SEARCH PENGEMBANGAN TERBARU
            |--------------------------------------------------------------------------
            */

            const normalize = value => {

                return String(value ?? '')
                    .toLowerCase()
                    .trim()
                    .replace(/\s+/g, ' ');

            };

            const filterPengembangan = () => {

                const searchInput = page.querySelector(
                    '#searchPengembangan'
                );

                const totalData = page.querySelector(
                    '#totalPengembanganTampil'
                );

                const jumlahTampil = page.querySelector(
                    '#jumlahPengembanganTampil'
                );

                const emptySearch = page.querySelector(
                    '#emptySearchPengembangan'
                );

                const rows = Array.from(
                    page.querySelectorAll('[data-pengembangan-row]')
                );

                if (!searchInput) return;

                const keywords = normalize(searchInput.value)
                    .split(' ')
                    .filter(Boolean);

                let visibleCount = 0;

                rows.forEach(row => {

                    const cells = Array.from(
                        row.querySelectorAll('td')
                    );

                    // Nomor urut tidak dimasukkan sebagai kata pencarian.
                    const searchData = normalize(
                        cells.slice(1)
                            .map(cell => cell.textContent)
                            .join(' ')
                    );

                    const isMatch = keywords.every(
                        word => searchData.includes(word)
                    );

                    row.hidden = !isMatch;

                    if (isMatch) {

                        visibleCount++;

                        const numberCell = row.querySelector(
                            '[data-pengembangan-number]'
                        );

                        if (numberCell) {

                            numberCell.textContent = visibleCount;

                        }

                    }

                });

                if (totalData) {

                    totalData.textContent = visibleCount;

                }

                if (jumlahTampil) {

                    jumlahTampil.textContent = visibleCount;

                }

                if (emptySearch) {

                    emptySearch.hidden = visibleCount !== 0;

                }

            };

            /*
            |--------------------------------------------------------------------------
            | RESET PENCARIAN TABEL
            |--------------------------------------------------------------------------
            */

            const resetPengembangan = () => {

                const searchInput = page.querySelector(
                    '#searchPengembangan'
                );

                if (!searchInput) return;

                searchInput.value = '';

                filterPengembangan();

                searchInput.focus();

            };

            /*
            |--------------------------------------------------------------------------
            | MEMBUAT URL FILTER TAHUN
            |--------------------------------------------------------------------------
            */

            const buildFilterUrl = () => {

                const url = new URL(
                    form.action,
                    window.location.origin
                );

                url.searchParams.set(
                    'tahun',
                    tahunInput.value
                );

                return url;

            };

            /*
            |--------------------------------------------------------------------------
            | STATUS LOADING
            |--------------------------------------------------------------------------
            */

            const setLoading = loading => {

                results.setAttribute(
                    'aria-busy',
                    loading ? 'true' : 'false'
                );

                results.classList.toggle(
                    'opacity-60',
                    loading
                );

                results.toggleAttribute(
                    'inert',
                    loading
                );

            };

            /*
            |--------------------------------------------------------------------------
            | MEMBATALKAN REQUEST SEBELUMNYA
            |--------------------------------------------------------------------------
            */

            const cancelRequest = () => {

                requestVersion++;

                if (requestController) {

                    requestController.abort();
                    requestController = null;

                }

            };

            /*
            |--------------------------------------------------------------------------
            | LIVE FILTER TAHUN
            |--------------------------------------------------------------------------
            */

            const loadLaporan = async url => {

                cancelRequest();

                const currentVersion = requestVersion;

                const controller = new AbortController();

                requestController = controller;

                setLoading(true);

                fallbackLink.hidden = true;

                statusMessage.className =
                    originalStatusClass;

                statusMessage.textContent =
                    'Memuat laporan dan grafik.';

                try {

                    const response = await fetch(url, {

                        method: 'GET',

                        headers: {
                            'Accept': 'text/html'
                        },

                        credentials: 'same-origin',

                        cache: 'no-store',

                        signal: controller.signal

                    });

                    if (!response.ok) {

                        throw new Error(
                            'Gagal memuat laporan.'
                        );

                    }

                    const html = await response.text();

                    const newDocument = new DOMParser()
                        .parseFromString(html, 'text/html');

                    const newResults = newDocument
                        .getElementById('laporanResults');

                    const newYearInput = newDocument
                        .getElementById('filter-tahun');

                    const newChartData = newDocument
                        .getElementById('laporanChartData');

                    if (
                        !newResults ||
                        !newYearInput ||
                        !newChartData
                    ) {

                        throw new Error(
                            'Data laporan tidak ditemukan.'
                        );

                    }

                    // Pastikan data grafik dapat dibaca sebelum mengganti halaman.
                    JSON.parse(
                        newChartData.dataset.chart
                    );

                    if (
                        currentVersion !== requestVersion ||
                        controller.signal.aborted
                    ) return;

                    /*
                     * Simpan kata kunci pencarian tabel.
                     */

                    const oldSearch = page.querySelector(
                        '#searchPengembangan'
                    )?.value || '';

                    /*
                     * Hapus grafik lama agar tidak terjadi
                     * duplikasi instance Chart.js.
                     */

                    destroyCharts();

                    /*
                     * Perbarui card, grafik, periode dan tabel.
                     */

                    results.innerHTML =
                        newResults.innerHTML;

                    tahunInput.innerHTML =
                        newYearInput.innerHTML;

                    tahunInput.value =
                        newYearInput.value;

                    /*
                     * Kembalikan kata kunci tabel.
                     */

                    const newSearch = page.querySelector(
                        '#searchPengembangan'
                    );

                    if (newSearch) {

                        newSearch.value = oldSearch;

                    }

                    /*
                     * Render grafik berdasarkan periode baru.
                     */

                    renderCharts();

                    filterPengembangan();

                    /*
                     * Perbarui URL.
                     */

                    const responseUrl = new URL(
                        response.url || url,
                        window.location.origin
                    );

                    if (
                        responseUrl.origin ===
                        window.location.origin
                    ) {

                        window.history.replaceState(
                            window.history.state,
                            '',
                            responseUrl.toString()
                        );

                    }

                    statusMessage.className =
                        originalStatusClass;

                    statusMessage.textContent =
                        'Laporan berhasil diperbarui.';

                } catch (error) {

                    if (
                        error.name === 'AbortError' ||
                        currentVersion !== requestVersion
                    ) return;

                    console.error(error);

                    statusMessage.className =
                        'rounded-lg border border-red-200 ' +
                        'bg-red-50 px-4 py-3 text-sm text-red-700';

                    statusMessage.textContent =
                        'Laporan gagal diperbarui. ' +
                        'Silakan ulangi filter atau muat ulang halaman.';

                    fallbackLink.href = url.toString();

                    fallbackLink.hidden = false;

                } finally {

                    if (
                        currentVersion === requestVersion
                    ) {

                        requestController = null;

                        setLoading(false);

                    }

                }

            };

            /*
            |--------------------------------------------------------------------------
            | EVENT FILTER TAHUN
            |--------------------------------------------------------------------------
            */

            tahunInput.addEventListener(
                'change',
                () => {

                    loadLaporan(
                        buildFilterUrl()
                    );

                }
            );

            form.addEventListener(
                'submit',
                event => {

                    event.preventDefault();

                    loadLaporan(
                        buildFilterUrl()
                    );

                }
            );

            /*
            |--------------------------------------------------------------------------
            | RESET FILTER TAHUN
            |--------------------------------------------------------------------------
            */

            resetButton.addEventListener(
                'click',
                event => {

                    event.preventDefault();

                    const url = new URL(
                        resetButton.href,
                        window.location.origin
                    );

                    loadLaporan(url);

                }
            );

            /*
            |--------------------------------------------------------------------------
            | EVENT DELEGATION LIVE SEARCH
            |--------------------------------------------------------------------------
            |
            | Tetap berjalan walaupun isi laporan diganti.
            |
            */

            page.addEventListener(
                'input',
                event => {

                    if (
                        event.target.id === 'searchPengembangan' &&
                        !event.isComposing
                    ) {

                        filterPengembangan();

                    }

                }
            );

            page.addEventListener(
                'compositionend',
                event => {

                    if (
                        event.target.id === 'searchPengembangan'
                    ) {

                        filterPengembangan();

                    }

                }
            );

            page.addEventListener(
                'click',
                event => {

                    if (!(event.target instanceof Element)) {
                        return;
                    }

                    const resetSearch = event.target.closest(
                        '[data-reset-pengembangan]'
                    );

                    if (resetSearch) {

                        resetPengembangan();

                    }

                }
            );

            /*
            |--------------------------------------------------------------------------
            | MEMBERSIHKAN REQUEST
            |--------------------------------------------------------------------------
            */

            window.addEventListener(
                'pagehide',
                () => {

                    cancelRequest();

                    setLoading(false);

                    destroyCharts();

                }
            );

            window.addEventListener(
                'pageshow',
                event => {

                    if (event.persisted) {

                        renderCharts();

                        filterPengembangan();

                    }

                }
            );

            /*
            |--------------------------------------------------------------------------
            | INISIALISASI LAPORAN
            |--------------------------------------------------------------------------
            */

            renderCharts();

            filterPengembangan();

        };

        if (document.readyState === 'loading') {

            document.addEventListener(
                'DOMContentLoaded',
                initLaporan
            );

        } else {

            initLaporan();

        }

    })();
</script>

@endsection