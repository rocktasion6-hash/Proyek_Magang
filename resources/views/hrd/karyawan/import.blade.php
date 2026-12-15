@extends('layouts.hrd')
@section('title','Import Excel Karyawan')
@section('page_title','Import Excel Karyawan')
@section('content')
<div class="w-full min-w-0 space-y-5">
    <div><h1 class="text-2xl font-bold text-[#2c4a3e]">Import Excel Karyawan</h1><p class="mt-1 text-sm text-gray-600">Registrasi akun dan rencana ujian langsung tanpa preview.</p></div>
    @include('hrd.karyawan.exam-errors')
    <section class="rounded-xl border border-[#e0e5df] bg-white p-5">
        <h2 class="relative rounded-lg bg-[#f4f6f3] py-3 pl-5 pr-4 font-bold text-[#304c3f]"><span class="absolute bottom-2 left-0 top-2 w-[5px] rounded-full bg-[#4c7b58]"></span>Format Excel Mandarin</h2>
        <div class="my-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-[#dce3dc] bg-[#fafbf9] p-4">
            <div><p class="font-semibold text-[#304c3f]">FORMAT_KARYAWAN.xlsx</p><p class="text-sm text-gray-500">7 kolom · header baris 3 · data mulai baris 4</p></div>
            <a href="{{ route('hrd.karyawan.template') }}" class="rounded-lg border border-[#4c7b58] px-4 py-2.5 text-sm font-semibold text-[#2c4a3e] hover:bg-[#edf3ee]">Unduh Template Excel</a>
        </div>
        <div class="overflow-x-auto rounded-lg border border-[#e0e5df]"><table class="w-full text-left text-sm"><thead class="bg-[#f4f6f3] text-[#304c3f]"><tr><th class="p-3">Kolom</th><th class="p-3">Mandarin</th><th class="p-3">Data</th><th class="p-3">Ketentuan</th></tr></thead><tbody class="divide-y divide-[#e0e5df]">
            @foreach ([['A','公司','PT','Opsional'],['B','部门','Departemen','Wajib'],['C','姓名','Nama','Wajib'],['D','用户名','ID Card','Wajib'],['E','原岗位','Jabatan Awal','Wajib'],['F','目标岗位','Jabatan Tujuan','Wajib'],['G','考试类型','Jenis Ujian','Wajib']] as $row)
                <tr>@foreach ($row as $value)<td class="p-3 text-gray-700">{{ $value }}</td>@endforeach</tr>
            @endforeach
        </tbody></table></div>
        <div class="mt-4 space-y-2 rounded-lg bg-[#edf1ed] p-4 text-sm text-[#304c3f]">
            <p><strong>Pemindahan Jabatan:</strong> Crew ke Level 1; antarjabatan operasional berbeda dengan level sama atau turun langsung ke Level 1.</p>
            <p><strong>Peningkatan Skill:</strong> jabatan sama, naik satu level hingga Level 5.</p>
            <p><strong>Kenaikan Jabatan:</strong> mengikuti urutan jabatan struktural.</p>
            <p>Gunakan nama departemen dan jabatan sesuai master, serta format teks untuk ID Card. Username = ID Card, password awal 000000 (wajib diganti saat login pertama). Akun lama tidak direset.</p>
        </div>
    </section>
    <section class="rounded-xl border border-[#e0e5df] bg-white p-5">
        <h2 class="relative rounded-lg bg-[#f4f6f3] py-3 pl-5 pr-4 font-bold text-[#304c3f]"><span class="absolute bottom-2 left-0 top-2 w-[5px] rounded-full bg-[#4c7b58]"></span>Upload File Excel</h2>
        <form action="{{ route('hrd.karyawan.import.read') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <label class="block rounded-lg border-2 border-dashed border-[#dce3dc] p-5 text-sm font-semibold text-gray-700">Pilih File Excel <span class="text-red-600">*</span>
                <input type="file" name="file" accept=".xls,.xlsx" required class="mt-3 block w-full rounded-lg border border-[#dce3dc] bg-white text-sm file:mr-3 file:border-0 file:bg-[#edf1ed] file:px-4 file:py-3 file:text-[#304c3f]" />
                <span class="mt-2 block text-xs font-normal text-gray-500">Maksimal 10 MB dan 500 karyawan.</span>
            </label>
            <p class="text-sm text-gray-600">Data valid langsung disimpan. Jika satu baris tidak valid, transaksi database dibatalkan dan pesan kesalahan ditampilkan.</p>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#e0e5df] pt-4"><a href="{{ route('hrd.karyawan.index') }}" class="rounded-lg border border-red-600 px-5 py-2.5 text-sm font-semibold text-red-600">Batal</a><button type="submit" class="rounded-lg bg-[#3b6649] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#2c4a3e]">Import Karyawan</button></div>
        </form>
    </section>
</div>
@endsection
