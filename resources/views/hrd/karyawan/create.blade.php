@extends('layouts.hrd')
@section('title','Tambah Karyawan')
@section('page_title','Tambah Karyawan')
@section('content')
<div class="mx-auto max-w-5xl space-y-5">
    <div class="flex flex-wrap justify-between items-center gap-3"><h1 class="text-2xl font-bold text-[#2c4a3e]">Tambah Karyawan</h1><a class="rounded-lg border px-4 py-2" href="{{ route('hrd.karyawan.import') }}">Import Excel</a></div>
    @include('hrd.karyawan.exam-errors')
    <form method="POST" action="{{ route('hrd.karyawan.store') }}" class="rounded-xl border border-gray-200 bg-white p-6 space-y-5">
        @csrf
        <h2 class="rounded-md border-l-4 border-[#3b6649] bg-[#edf1ed] p-3 font-bold text-[#2c4a3e]">Informasi Karyawan</h2>
        <div class="grid gap-4 md:grid-cols-2">
            <label class="block text-sm font-medium">ID Card *<input required name="nik" id="nik" maxlength="50" value="{{ old('nik') }}" class="mt-2 w-full rounded-lg border border-gray-300 p-3" /></label>
            <label class="block text-sm font-medium">Nama Karyawan *<input required name="nama" maxlength="255" value="{{ old('nama') }}" class="mt-2 w-full rounded-lg border border-gray-300 p-3" /></label>
            <label class="block text-sm font-medium">PT (opsional)<input name="pt" value="{{ old('pt') }}" class="mt-2 w-full rounded-lg border border-gray-300 p-3" /></label>
        </div>
        <h2 class="rounded-md border-l-4 border-[#3b6649] bg-[#edf1ed] p-3 font-bold text-[#2c4a3e]">Akun Login Otomatis</h2>
        <div class="grid gap-4 md:grid-cols-2"><label class="block text-sm">Username<input id="usernamePreview" readonly class="mt-2 w-full rounded-lg bg-gray-100 p-3" /></label><label class="block text-sm">Password awal<input readonly value="000000" class="mt-2 w-full rounded-lg bg-gray-100 p-3" /></label></div>
        <p class="text-sm text-gray-600">Akun aktif otomatis. Password awal harus diganti pada login pertama.</p>
        <h2 class="rounded-md border-l-4 border-[#3b6649] bg-[#edf1ed] p-3 font-bold text-[#2c4a3e]">Departemen dan Rencana Assessment</h2>
        <div class="grid gap-4 md:grid-cols-2" id="registrationFields">
            <label class="block text-sm font-medium">Departemen *<select name="departemen_id" data-dep required class="mt-2 w-full rounded-lg border border-gray-300 p-3"></select></label>
            <label class="block text-sm font-medium">Jabatan Saat Ini *<select name="jabatan_id" data-origin required class="mt-2 w-full rounded-lg border border-gray-300 p-3"></select></label>
            <label class="block text-sm font-medium">Jenis Assessment *<select name="jenis_assessment" data-kind class="mt-2 w-full rounded-lg border border-gray-300 p-3"><option value="tanpa_assessment">Tanpa Assessment</option><option value="pemindahan_jabatan">Pemindahan Jabatan</option><option value="peningkatan_skill">Peningkatan Skill</option><option value="kenaikan_jabatan">Kenaikan Jabatan</option></select></label>
            <label class="block text-sm font-medium">Jabatan Tujuan<select name="jabatan_tujuan_id" data-target class="mt-2 w-full rounded-lg border border-gray-300 p-3"></select></label>
        </div>
        <p class="rounded-lg bg-[#edf1ed] p-3 text-sm text-[#2c4a3e]">Rencana ujian akan menunggu assessment sesuai departemen, jabatan tujuan dan jenis ujian. Kelola pemetaan jabatan di Manajemen Departemen.</p>
        <div class="flex justify-end gap-3"><a href="{{ route('hrd.karyawan.index') }}" class="rounded-lg border border-red-600 px-5 py-3 text-red-600">Batal</a><button class="rounded-lg bg-[#2c4a3e] px-5 py-3 font-semibold text-white">Simpan Karyawan</button></div>
    </form>
</div>
@include('hrd.karyawan.exam-script')
<script>const ni=document.getElementById('nik');const un=document.getElementById('usernamePreview');ni.addEventListener('input',()=>un.value=ni.value.trim());un.value=ni.value.trim();setupExamFields(document.getElementById('registrationFields'),{{ \Illuminate\Support\Js::from(old()) }});</script>
@endsection
