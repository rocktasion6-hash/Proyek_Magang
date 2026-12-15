@extends('layouts.hrd')
@section('title','Preview Import Karyawan')
@section('page_title','Preview Import Karyawan')
@section('page_description', 'Periksa data dan atur jabatan peserta assessment.')
@section('content')
@php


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

    $labelClass = '
        mb-2 block text-sm
        font-semibold text-gray-700
    ';

    $inputClass = '
        box-border block h-11 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $textareaClass = '
        box-border block min-h-[130px]
        w-full min-w-0 resize-y
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 py-3
        text-sm leading-relaxed text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        cursor-pointer items-center justify-center
        gap-2 whitespace-nowrap rounded-lg
        border px-4 text-sm font-semibold
        no-underline transition-colors duration-200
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
        border-[#dce3dc] bg-white
        text-[#304c3f]
        hover:border-[#4c7b58]
        hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $redButtonClass = '
        border-red-300 bg-white
        text-red-600
        hover:border-red-600
        hover:bg-red-50
        focus-visible:outline-red-600
    ';

@endphp
<div class="box-border w-full min-w-0 max-w-full space-y-5">@include('hrd.karyawan.exam-errors')
<p class="text-sm text-gray-600">Centang peserta dan terapkan pengaturan massal. Periksa kategori asli dan jabatan aktual. Semua baris disimpan dalam satu transaksi.</p>
<form id="importForm" method="POST" action="{{ route('hrd.karyawan.import.commit') }}" class="space-y-4">@csrf<input type="hidden" name="payload" id="payload">
<div class="{{ $sectionClass }} space-y-4"><div class="{{ $sectionTitleClass }}">
        <span aria-hidden="true" class="{{ $sectionLineClass }}"></span>
        <h2 class="text-base font-bold text-[#304c3f]">Pengaturan Massal — {{ count($rows) }} Data</h2>
        <a href="{{ route('hrd.karyawan.import') }}" class="{{ $buttonClass }} {{ $outlineButtonClass }}">Kembali</a>
    </div><div id="bulk" class="grid gap-2 md:grid-cols-3 lg:grid-cols-4">
<label class="text-sm">Departemen<select data-dep class="{{ $inputClass }} mt-2"></select></label><label class="text-sm">Jabatan Asal<select data-origin class="{{ $inputClass }} mt-2"></select></label><label class="text-sm">Jenis<select data-kind class="{{ $inputClass }} mt-2"><option value="tanpa_assessment">Tanpa Assessment</option><option value="pemindahan_jabatan">Pemindahan Jabatan</option><option value="peningkatan_skill">Peningkatan Skill</option></select></label><label class="text-sm">Jabatan Tujuan<select data-target class="{{ $inputClass }} mt-2"></select></label></div><button type="button" id="applyBulk" class="{{ $buttonClass }} {{ $greenButtonClass }}">Terapkan ke Baris Terpilih</button></div>
<div class="overflow-x-auto rounded-xl border border-[#e0e5df] bg-white"><table class="w-full text-sm"><thead class="bg-[#f4f6f3] text-left text-[#304c3f]"><tr><th class="p-3"><input type="checkbox" id="checkAll"></th><th class="p-3">ID Card / Nama</th><th class="p-3">Departemen</th><th class="p-3">Jabatan Asal</th><th class="p-3">Jenis</th><th class="p-3">Jabatan Tujuan</th></tr></thead><tbody>
@foreach($rows as $i=>$row)<tr data-row class="border-t align-top"><td class="p-2"><input type="checkbox" data-check></td><td class="p-2 min-w-40"><strong>{{ $row['nik'] }}</strong><br>{{ $row['nama'] }}<br><small>{{ $row['kategori'] }} · {{ $row['existing'] ? 'Akun lama' : 'Akun baru' }}</small></td><td class="p-2"><select data-dep class="{{ $inputClass }} !min-w-[145px]" required></select></td><td class="p-2"><select data-origin class="{{ $inputClass }} !min-w-[145px]" required></select></td><td class="p-2"><select data-kind class="{{ $inputClass }} !min-w-[145px]"><option value="tanpa_assessment">Tanpa Assessment</option><option value="pemindahan_jabatan">Pemindahan Jabatan</option><option value="peningkatan_skill">Peningkatan Skill</option></select></td><td class="p-2"><select data-target class="{{ $inputClass }} !min-w-[145px]"></select></td></tr>@endforeach
</tbody></table></div><div class="flex justify-end gap-3"><a href="{{ route('hrd.karyawan.import') }}" class="{{ $buttonClass }} {{ $redButtonClass }} min-w-[100px]">Batal</a><button class="{{ $buttonClass }} {{ $greenButtonClass }}">Simpan Semua Karyawan</button></div></form></div>
@include('hrd.karyawan.exam-script')
<script>
const rows={{ \Illuminate\Support\Js::from($rows) }}, oldPayload={{ \Illuminate\Support\Js::from(old('payload')) }};let oldRows=[];try{oldRows=JSON.parse(oldPayload)||[]}catch(e){}
const bulk=setupExamFields(document.getElementById('bulk'));const fields=[...document.querySelectorAll('[data-row]')].map((el,i)=>{const initial=oldRows[i]||{...rows[i].existing,jenis_assessment:rows[i].jenis_assessment};const api=setupExamFields(el,initial);return {el,api};});
document.getElementById('checkAll').onchange=e=>fields.forEach(f=>f.el.querySelector('[data-check]').checked=e.target.checked);
document.getElementById('applyBulk').onclick=()=>{let d=bulk.read();fields.filter(f=>f.el.querySelector('[data-check]').checked).forEach(f=>{f.api.apply(d);});};
document.getElementById('importForm').onsubmit=()=>document.getElementById('payload').value=JSON.stringify(fields.map(f=>f.api.read()));
</script>
@endsection
