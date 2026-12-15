<?php
use App\Models\{Departemen,Jabatan,Karyawan,Assessment,RencanaAssessment,User};
use App\Services\{ExamRegistrationService,ExamAssignmentService};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
uses(RefreshDatabase::class);
it('assigns only the planned target and department and preserves accounts on repeat import', function () {
    $a=Departemen::create(['nama_departemen'=>'Bijih Nikel']); $b=Departemen::create(['nama_departemen'=>'Transportasi (LAS)']);
    $crew=Jabatan::create(['nama_jabatan'=>'Crew']);
    $exc=Jabatan::create(['nama_jabatan'=>'Operator Excavator Level 1','tipe_jabatan'=>'operasional','level_jabatan'=>1,'standar_nilai'=>75]);
    $loader=Jabatan::create(['nama_jabatan'=>'Operator Loader Level 1','tipe_jabatan'=>'operasional','level_jabatan'=>1,'standar_nilai'=>75]);
    foreach([$a,$b] as $d) $d->jabatans()->attach([$crew->id,$exc->id,$loader->id]);
    $service=app(ExamRegistrationService::class);
    $expected=[];
    for($i=1;$i<=8;$i++) {
        $d=['nik'=>'0001000'.$i,'nama'=>'Testing '.$i,'departemen_id'=>$i===8?$b->id:$a->id,'jabatan_id'=>$crew->id,'jabatan_tujuan_id'=>$i===7?$loader->id:$exc->id,'jenis_assessment'=>$i===6?'tanpa_assessment':'pemindahan_jabatan'];
        if($i===6) unset($d['jabatan_tujuan_id']);
        $k=$service->register($d,true);
        expect($k->tanggal_masuk)->toBeNull();
        $pass=$k->user->password;
        $service->register($d,true);
        expect($k->user->fresh()->password)->toBe($pass);
        expect($k->user->username)->toBe($d['nik']);
        expect(Hash::check('000000',$pass))->toBeTrue();
        if($i<=5) $expected[]=$k->id;
    }
    expect(Karyawan::count())->toBe(8);
    expect(RencanaAssessment::count())->toBe(7);
    $exam=Assessment::create(['nama_assessment'=>'Excavator Bijih Nikel','departemen_id'=>$a->id,'jabatan_id'=>$exc->id,'durasi'=>60,'standar_nilai'=>75,'tanggal_mulai'=>now(),'tanggal_selesai'=>now()->addDay(),'status'=>'aktif']);
    $assign=app(ExamAssignmentService::class);
    expect($assign->assign($exam))->toBe(5);
    expect($exam->peserta()->orderBy('karyawan_id')->pluck('karyawan_id')->all())->toBe($expected);
    expect($assign->assign($exam))->toBe(0);
    expect(RencanaAssessment::menunggu()->count())->toBe(2);
});
