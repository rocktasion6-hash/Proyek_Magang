
@extends('layouts.hrd')

@section('title', 'Detail Peningkatan Skill')
@section('page_title', 'Detail Peningkatan Skill')

@section('content')

<div id="dpsPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         INFORMASI PENINGKATAN SKILL
    ====================================== --}}
    <div class="mb-5 box-border w-full rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-9 min-[769px]:py-7">

        {{-- ======================================
             HEADER HALAMAN
        ====================================== --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-4">

            <div>
                <h1 class="mb-1 text-2xl font-bold leading-[1.25] text-[#214B38]">
                    Detail Peningkatan Skill
                </h1>

                <p class="text-sm leading-[1.45] text-[#4B5563]">
                    Informasi pengajuan, hasil assessment, dan keputusan peningkatan skill karyawan.
                </p>
            </div>

            {{-- TOMBOL KEMBALI --}}
            <a
                href="{{ route('hrd.peningkatan-skill.index') }}"
                class="inline-flex box-border items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-[#C6D2C9] bg-[#F5F6EF] px-[18px] py-2.5 text-sm font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#438452] hover:text-white active:border-[#438452] active:bg-[#438452] active:text-white"
            >
                <span aria-hidden="true">&larr;</span>
                Kembali
            </a>

        </div>

        {{-- ======================================
             PESAN BERHASIL
        ====================================== --}}
        @if(session('success'))

            <div
                role="status"
                class="mb-5 rounded-lg border border-[#D1DBD4] border-l-4 border-l-[#438452] bg-[#F5F6EF] px-4 py-[13px] text-[14.5px] font-medium text-[#214B38]"
            >
                {{ session('success') }}
            </div>

        @endif

        {{-- ======================================
             PESAN ERROR
        ====================================== --}}
        @if(session('error'))

            <div
                role="alert"
                class="mb-5 rounded-lg border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-4 py-[13px] text-[14.5px] font-medium text-[#991B1B]"
            >
                {{ session('error') }}
            </div>

        @endif

        {{-- ======================================
             DATA DETAIL PENINGKATAN SKILL
        ====================================== --}}
        <div class="grid grid-cols-1 min-[769px]:grid-cols-[220px_minmax(0,1fr)] min-[769px]:border-t min-[769px]:border-[#EDF0EE]">

            {{-- STATUS --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Status
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 min-[769px]:py-[13px]">

                @if($pengajuan->status === 'diajukan')

                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#E8C94E] bg-[#FFF9DF] px-3 py-1 text-[12.5px] font-bold text-[#7A5B12]">
                        Diajukan
                    </span>

                @elseif($pengajuan->status === 'diproses')

                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-blue-200 bg-blue-50 px-3 py-1 text-[12.5px] font-bold text-blue-700">
                        Diproses
                    </span>

                @elseif($pengajuan->status === 'disetujui')

                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#438452] bg-[#438452] px-3 py-1 text-[12.5px] font-bold text-white">
                        Disetujui
                    </span>

                @elseif($pengajuan->status === 'ditolak')

                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-red-200 bg-red-50 px-3 py-1 text-[12.5px] font-bold text-red-800">
                        Ditolak
                    </span>

                @else

                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-gray-100 px-3 py-1 text-[12.5px] font-bold text-gray-700">
                        {{ ucfirst($pengajuan->status) }}
                    </span>

                @endif

            </div>

            {{-- KARYAWAN --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Karyawan
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">
                {{ $pengajuan->karyawan->nama }}
            </div>

            {{-- NIK --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                NIK
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">
                {{ $pengajuan->karyawan->nik }}
            </div>

            {{-- DEPARTEMEN --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Departemen
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">
                {{ $pengajuan->karyawan->departemen->nama_departemen }}
            </div>

            {{-- JABATAN KARYAWAN --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Jabatan
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">
                {{ $pengajuan->karyawan->jabatan->nama_jabatan }}
            </div>

            {{-- JABATAN ASAL --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Jabatan Asal
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">

                {{ $pengajuan->jabatanAsal->nama_jabatan ?? '-' }}
                (Level
                {{ $pengajuan->level_sebelum ?? ($pengajuan->jabatanAsal->level_jabatan ?? '-') }})

            </div>

            {{-- JABATAN TUJUAN --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Jabatan Tujuan
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#214B38] min-[769px]:py-[13px]">

                <strong class="font-bold">
                    {{ $pengajuan->jabatanTujuan->nama_jabatan ?? '-' }}
                    (Level
                    {{ $pengajuan->level_sesudah ?? ($pengajuan->jabatanTujuan->level_jabatan ?? '-') }})
                </strong>

            </div>

            {{-- NILAI ASSESSMENT --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Nilai Assessment
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#214B38] min-[769px]:py-[13px]">

                <strong class="font-bold">
                    {{ number_format(
                        $pengajuan->hasilAssessment->nilai_akhir,
                        2
                    ) }}
                </strong>

            </div>

            {{-- STANDAR NILAI --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Standar Nilai
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">

                {{ number_format(
                    $pengajuan->hasilAssessment->standar_nilai,
                    2
                ) }}

            </div>

            {{-- STATUS ASSESSMENT --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Status Assessment
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">

                {{ ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $pengajuan->hasilAssessment->status
                    )
                ) }}

            </div>

            {{-- TANGGAL UJIAN --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Tanggal Ujian
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">

                {{ \Carbon\Carbon::parse(
                    $pengajuan->hasilAssessment->tanggal_ujian
                )->format('d-m-Y H:i') }}

            </div>

            {{-- TANGGAL PENGAJUAN --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Tanggal Pengajuan
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">

                {{ \Carbon\Carbon::parse(
                    $pengajuan->tanggal_pengajuan
                )->format('d-m-Y') }}

            </div>

            {{-- TANGGAL KEPUTUSAN --}}
            @if($pengajuan->tanggal_keputusan)

                <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                    Tanggal Keputusan
                </div>

                <div class="border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">

                    {{ \Carbon\Carbon::parse(
                        $pengajuan->tanggal_keputusan
                    )->format('d-m-Y') }}

                </div>

            @endif

            {{-- CATATAN --}}
            <div class="pb-1 pt-3 text-sm font-bold text-[#4B5563] min-[769px]:border-b min-[769px]:border-[#EDF0EE] min-[769px]:py-[13px] min-[769px]:pr-4">
                Catatan
            </div>

            <div class="whitespace-pre-line break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-[#111827] min-[769px]:py-[13px]">{{ $pengajuan->catatan ?: '-' }}</div>

        </div>

        {{-- ======================================
             TOMBOL PROSES DAN PERSETUJUAN
        ====================================== --}}
        @if(in_array($pengajuan->status, ['diajukan', 'diproses']))

            <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-[#E5E7EB] pt-[22px]">

                {{-- PROSES PENGAJUAN --}}
                @if($pengajuan->status === 'diajukan')

                    <form
                        method="POST"
                        action="{{ route('hrd.peningkatan-skill.process', $pengajuan) }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="inline-flex box-border cursor-pointer items-center justify-center rounded-lg border border-[#E8C94E] bg-[#E8C94E] px-6 py-3 text-[14.5px] font-bold text-[#214B38] transition-colors duration-200 hover:border-[#D4B83B] hover:bg-[#D4B83B]"
                        >
                            Proses Pengajuan
                        </button>

                    </form>

                @endif

                {{-- SETUJUI PENGAJUAN --}}
                <form
                    method="POST"
                    action="{{ route('hrd.peningkatan-skill.approve', $pengajuan) }}"
                    onsubmit="return confirm('Yakin ingin menyetujui peningkatan skill ini?')"
                >
                    @csrf

                    <button
                        type="submit"
                        class="inline-flex box-border cursor-pointer items-center justify-center gap-2 rounded-lg border border-[#438452] bg-[#438452] px-6 py-3 text-[14.5px] font-bold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
                    >
                        <span aria-hidden="true">&#10003;</span>
                        Setujui
                    </button>

                </form>

            </div>

        @endif

    </div>

    {{-- ======================================
         FORM TOLAK PENGAJUAN
    ====================================== --}}
    @if(in_array($pengajuan->status, ['diajukan', 'diproses']))

        <div class="mb-5 box-border w-full rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-9 min-[769px]:py-7">

            {{-- HEADER PENOLAKAN --}}
            <div class="mb-5 border-b border-[#E5E7EB] pb-4">

                <h2 class="mb-1 text-lg font-bold leading-[1.3] text-[#214B38]">
                    Tolak Pengajuan
                </h2>

                <p class="text-sm leading-[1.45] text-[#4B5563]">
                    Berikan alasan penolakan sebelum menolak pengajuan peningkatan skill.
                </p>

            </div>

            <form
                method="POST"
                action="{{ route('hrd.peningkatan-skill.reject', $pengajuan) }}"
            >
                @csrf

                {{-- ALASAN PENOLAKAN --}}
                <div class="mb-[22px]">

                    <label
                        for="catatan_penolakan"
                        class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                    >
                        Masukkan alasan penolakan:

                        <span class="text-red-700">*</span>
                    </label>

                    <textarea
                        id="catatan_penolakan"
                        name="catatan"
                        required
                        rows="4"
                        placeholder="Contoh: Level skill belum memenuhi kebutuhan."
                        class="box-border min-h-[110px] w-full resize-y rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 placeholder:text-[#9CA3AF] focus:border-[#438452] focus:outline-none focus:ring-0"
                    ></textarea>

                    @error('catatan')

                        <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

                {{-- TOMBOL TOLAK --}}
                <div class="flex flex-wrap items-center gap-3 border-t border-[#E5E7EB] pt-[22px]">

                    <button
                        type="submit"
                        onclick="return confirm('Yakin ingin menolak pengajuan ini?')"
                        class="inline-flex box-border cursor-pointer items-center justify-center gap-2 rounded-lg border border-[#991B1B] bg-[#991B1B] px-6 py-3 text-[14.5px] font-bold text-white transition-colors duration-200 hover:border-[#7F1D1D] hover:bg-[#7F1D1D]"
                    >
                        <span aria-hidden="true">&times;</span>
                        Tolak Pengajuan
                    </button>

                </div>

            </form>

        </div>

    @endif

</div>

@endsection
