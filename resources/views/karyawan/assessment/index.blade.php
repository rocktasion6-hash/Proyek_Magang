
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Assessment Karyawan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    id="dkAssessmentIndexPage"
    class="m-0 box-border min-h-screen w-full bg-[#F4F6F4] p-0 font-sans text-[#1F2937]"
>

    @php
        $user = auth()->user();

        $namaAkun = $user?->karyawan?->nama
            ?? ($user?->name ?? 'Karyawan');

        $jabatanAkun = $user?->karyawan?->jabatan?->nama_jabatan
            ?? ($user?->role ?? 'Karyawan');
    @endphp

    {{-- ======================================
         NAVBAR
    ====================================== --}}
    <header class="flex w-full flex-wrap items-center justify-between gap-4 border-b-2 border-[#2C4A3E] bg-white px-4 py-3.5 min-[641px]:px-9">

        {{-- BRAND --}}
        <div class="flex items-center gap-[11px]">

            <span
                class="h-[34px] w-[6px] shrink-0 rounded-[3px] bg-[#E3B535]"
                aria-hidden="true"
            ></span>

            <div>

                <h1 class="m-0 text-lg font-bold leading-[1.2] text-[#2C4A3E]">
                    Sistem Penilaian Jabatan
                </h1>

                <p class="mt-0.5 text-[12.5px] font-semibold text-[#4A7C59]">
                    Assessment Karyawan
                </p>

            </div>

        </div>

        {{-- ======================================
             DROPDOWN AKUN
        ====================================== --}}
        <div
            class="relative"
            id="dkAccountDropdown"
        >

            <button
                type="button"
                id="dkAccountTrigger"
                aria-expanded="false"
                aria-controls="dkAccountMenu"
                class="inline-flex cursor-pointer items-center gap-2.5 rounded-lg border border-[#C6D2C9] bg-[#FDFDFC] px-3.5 py-[7px] text-right text-[#111827] transition-colors duration-150 hover:border-[#2C4A3E] hover:bg-[#F4F6F4] aria-expanded:border-[#2C4A3E] aria-expanded:bg-[#F4F6F4]"
            >

                <span class="text-right">

                    <span class="block text-[13.5px] font-bold leading-[1.2] text-[#111827]">
                        {{ $namaAkun }}
                    </span>

                    <span class="mt-0.5 block text-xs leading-[1.2] text-[#4B5563]">
                        {{ $jabatanAkun }}
                    </span>

                </span>

                <span
                    class="ml-0.5 text-[11px] font-bold text-[#2C4A3E]"
                    aria-hidden="true"
                >
                    &#9662;
                </span>

            </button>

            {{-- MENU DROPDOWN --}}
            <div
                id="dkAccountMenu"
                role="menu"
                class="absolute right-0 top-[calc(100%+6px)] z-50 hidden min-w-[150px] rounded-lg border border-[#C6D2C9] bg-white p-1.5 shadow-[0_6px_16px_rgba(44,74,62,0.08)]"
            >

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >
                    @csrf

                    <button
                        type="submit"
                        class="flex w-full cursor-pointer items-center justify-center whitespace-nowrap rounded-md border-[1.5px] border-[#991B1B] bg-white px-3.5 py-2 text-[13px] font-bold leading-[1.2] text-[#991B1B] transition-colors duration-150 hover:border-[#991B1B] hover:bg-[#991B1B] hover:text-white active:border-[#991B1B] active:bg-[#991B1B] active:text-white"
                    >
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </header>

    {{-- ======================================
         KONTEN UTAMA
    ====================================== --}}
    <main class="w-full max-w-none px-4 pb-12 pt-6 min-[641px]:px-9">

        {{-- ======================================
             HEADER ASSESSMENT
        ====================================== --}}
        <section class="flex h-[116px] w-full flex-col justify-center rounded-t-[10px] border border-[#2C4A3E] border-b-[3px] border-b-[#E3B535] bg-[#2C4A3E] px-5 py-[18px] text-[#FDFDFC] min-[641px]:px-[30px]">

            <h2 class="mb-[5px] text-[22px] font-bold leading-[1.25] text-[#FDFDFC]">
                Assessment Saya
            </h2>

            <p class="m-0 text-[13.5px] text-[#DCE5DF]">
                Daftar assessment yang diberikan oleh HRD.
            </p>

        </section>

        {{-- ======================================
             PESAN ERROR
        ====================================== --}}
        @if (session('error'))

            <div class="w-full border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-5 py-[13px] text-[13.5px] font-semibold text-[#991B1B]">

                {{ session('error') }}

            </div>

        @endif

        {{-- ======================================
             DAFTAR ASSESSMENT
        ====================================== --}}
        <section class="flex w-full flex-col gap-0">

            @forelse ($assessmentPeserta as $peserta)

                {{-- ======================================
                     KARTU ASSESSMENT
                ====================================== --}}
                <article class="flex w-full flex-col gap-6 border border-t-0 border-l-[5px] border-[#D8E0DA] border-l-[#4A7C59] bg-white px-5 py-7 even:bg-[#FDFDFC] last:rounded-b-[10px] min-[641px]:px-[34px]">

                    {{-- ======================================
                         INFORMASI DAN STATUS
                    ====================================== --}}
                    <div class="flex flex-col items-start justify-between gap-5 min-[641px]:flex-row">

                        {{-- INFORMASI ASSESSMENT --}}
                        <div class="min-w-0 flex-1">

                            <h3 class="mb-2 text-[19px] font-bold leading-[1.3] text-[#111827]">
                                {{ $peserta->assessment->nama_assessment }}
                            </h3>

                            <p class="mt-1.5 text-sm leading-[1.45] text-[#4B5563]">

                                Jabatan:

                                <strong>
                                    {{ $peserta->assessment->jabatan?->nama_jabatan ?? '-' }}
                                </strong>

                            </p>

                            <p class="mt-1.5 text-sm leading-[1.45] text-[#4B5563]">

                                Bank Soal:

                                <strong>
                                    {{ $peserta->assessment->soalUpload?->nama_file_tampilan ?? '-' }}
                                </strong>

                            </p>

                        </div>

                        {{-- ======================================
                             BADGE STATUS
                        ====================================== --}}
                        <div class="flex shrink-0 flex-wrap items-center gap-2">

                            @if ($peserta->status === 'ditugaskan')

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#E3B535] bg-[#FDF6DF] px-[13px] py-[5px] text-[12.5px] font-bold leading-[1.2] text-[#2C4A3E]">
                                    Ditugaskan
                                </span>

                            @elseif ($peserta->status === 'sedang_mengerjakan')

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#4A7C59] bg-[#F4F6F4] px-[13px] py-[5px] text-[12.5px] font-bold leading-[1.2] text-[#2C4A3E]">
                                    Sedang Mengerjakan
                                </span>

                            @elseif ($peserta->status === 'selesai')

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#2C4A3E] bg-[#2C4A3E] px-[13px] py-[5px] text-[12.5px] font-bold leading-[1.2] text-[#FDFDFC]">
                                    Selesai
                                </span>

                            @else

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#D1DBD4] bg-[#F4F6F4] px-[13px] py-[5px] text-[12.5px] font-bold leading-[1.2] text-[#374151]">
                                    {{ ucfirst($peserta->status) }}
                                </span>

                            @endif

                            {{-- STATUS ASSESSMENT --}}
                            @if ($peserta->assessment->status !== 'aktif')

                                <span class="inline-block whitespace-nowrap rounded-md border border-[#D1DBD4] bg-[#F4F6F4] px-[13px] py-[5px] text-[12.5px] font-bold leading-[1.2] text-[#374151]">
                                    Assessment Tidak Aktif
                                </span>

                            @endif

                        </div>

                    </div>

                    {{-- ======================================
                         STATISTIK ASSESSMENT
                    ====================================== --}}
                    <div class="grid w-full grid-cols-1 gap-[18px] min-[641px]:grid-cols-3">

                        {{-- DURASI --}}
                        <div class="rounded-lg border border-[#DFE6E1] border-t-[3px] border-t-[#E3B535] bg-white px-5 py-4">

                            <p class="m-0 text-[12.5px] font-semibold text-[#6B7280]">
                                Durasi
                            </p>

                            <p class="mt-1.5 text-[16.5px] font-bold text-[#111827]">
                                {{ $peserta->assessment->durasi }} menit
                            </p>

                        </div>

                        {{-- STANDAR NILAI --}}
                        <div class="rounded-lg border border-[#DFE6E1] border-t-[3px] border-t-[#2C4A3E] bg-white px-5 py-4">

                            <p class="m-0 text-[12.5px] font-semibold text-[#6B7280]">
                                Standar
                            </p>

                            <p class="mt-1.5 text-[16.5px] font-bold text-[#111827]">
                                {{ number_format($peserta->assessment->standar_nilai, 0) }}
                            </p>

                        </div>

                        {{-- JUMLAH SOAL --}}
                        <div class="rounded-lg border border-[#DFE6E1] border-t-[3px] border-t-[#4A7C59] bg-white px-5 py-4">

                            <p class="m-0 text-[12.5px] font-semibold text-[#6B7280]">
                                Soal
                            </p>

                            <p class="mt-1.5 text-[16.5px] font-bold text-[#111827]">
                                {{ $peserta->assessment->soals->count() }}
                            </p>

                        </div>

                    </div>

                    {{-- ======================================
                         TOMBOL AKSI
                    ====================================== --}}
                    <div class="flex w-full flex-col gap-3">

                        {{-- LIHAT ASSESSMENT --}}
                        <a
                            href="{{ route('karyawan.assessment.show', $peserta) }}"
                            class="inline-flex w-full items-center justify-center rounded-lg border-[1.5px] border-[#2C4A3E] bg-[#2C4A3E] px-5 py-[13px] text-[14.5px] font-bold text-[#FDFDFC] no-underline transition-colors duration-150 hover:border-[#1B3027] hover:bg-[#1B3027] hover:text-[#FDFDFC] active:border-[#1B3027] active:bg-[#1B3027] active:text-[#FDFDFC]"
                        >
                            Lihat Assessment
                        </a>

                        {{-- KEMBALI KE DASHBOARD --}}
                        <a
                            href="{{ route('karyawan.dashboard') }}"
                            class="inline-block self-center px-2.5 py-[5px] text-[13.5px] font-semibold text-[#4B5563] no-underline transition-colors duration-150 hover:text-[#2C4A3E] hover:underline active:text-[#2C4A3E] active:underline"
                        >
                            &larr; Kembali ke dashboard
                        </a>

                    </div>

                </article>

            @empty

                {{-- ======================================
                     JIKA BELUM ADA ASSESSMENT
                ====================================== --}}
                <div class="w-full rounded-b-[10px] border border-t-0 border-[#D8E0DA] bg-white px-7 py-9 text-center text-sm font-medium text-[#4B5563]">

                    <p class="mb-3">
                        Belum ada assessment yang diberikan kepada Anda.
                    </p>

                    <a
                        href="{{ route('karyawan.dashboard') }}"
                        class="inline-block px-2.5 py-[5px] text-[13.5px] font-semibold text-[#4B5563] no-underline transition-colors duration-150 hover:text-[#2C4A3E] hover:underline active:text-[#2C4A3E] active:underline"
                    >
                        &larr; Kembali ke dashboard
                    </a>

                </div>

            @endforelse

        </section>

    </main>

    {{-- ======================================
         JAVASCRIPT DROPDOWN AKUN
    ====================================== --}}
    <script>
        (function () {
            const wrap = document.getElementById('dkAccountDropdown');
            const trigger = document.getElementById('dkAccountTrigger');
            const menu = document.getElementById('dkAccountMenu');

            if (!wrap || !trigger || !menu) return;

            function closeMenu() {
                menu.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            }

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();

                const isOpen = !menu.classList.contains('hidden');

                if (isOpen) {
                    closeMenu();
                } else {
                    menu.classList.remove('hidden');
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });

            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeMenu();
                }
            });
        })();
    </script>

</body>

</html>
