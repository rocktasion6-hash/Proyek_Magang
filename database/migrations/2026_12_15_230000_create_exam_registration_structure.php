<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function(Blueprint $t) {
            $t->string('email')->nullable()->change();
            if (!Schema::hasColumn('users','must_change_password')) $t->boolean('must_change_password')->default(false);
        });
        if (!Schema::hasTable('departemen_jabatan')) Schema::create('departemen_jabatan', function(Blueprint $t) {
            $t->foreignId('departemen_id')->constrained('departemens')->cascadeOnDelete();
            $t->foreignId('jabatan_id')->constrained('jabatans')->cascadeOnDelete();
            $t->timestamps(); $t->primary(['departemen_id','jabatan_id']);
        });
        // Preserve combinations already in use; HRD configures additional positions.
        foreach (['karyawans','assessments','soal_uploads'] as $source) {
            DB::table($source)->select('departemen_id','jabatan_id')->whereNotNull('departemen_id')->whereNotNull('jabatan_id')->distinct()->get()->each(function($r) {
                DB::table('departemen_jabatan')->insertOrIgnore(['departemen_id'=>$r->departemen_id,'jabatan_id'=>$r->jabatan_id,'created_at'=>now(),'updated_at'=>now()]);
            });
        }
        if (!Schema::hasTable('rencana_assessments')) Schema::create('rencana_assessments', function(Blueprint $t) {
            $t->id(); $t->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $t->string('jenis_assessment',32);
            $t->foreignId('departemen_tujuan_id')->constrained('departemens')->restrictOnDelete();
            $t->foreignId('jabatan_asal_id')->constrained('jabatans')->restrictOnDelete();
            $t->foreignId('jabatan_tujuan_id')->constrained('jabatans')->restrictOnDelete();
            $t->foreignId('assessment_peserta_id')->nullable()->unique()->constrained('assessment_peserta')->nullOnDelete();
            $t->timestamp('dibatalkan_at')->nullable(); $t->text('catatan')->nullable(); $t->timestamps();
            $t->index(['departemen_tujuan_id','jabatan_tujuan_id','jenis_assessment','assessment_peserta_id'],'rencana_target_idx');
        });
        if (!Schema::hasColumn('rencana_assessments','departemen_tujuan_id')) {
            Schema::table('rencana_assessments', fn(Blueprint $t)=>$t->foreignId('departemen_tujuan_id')->nullable()->constrained('departemens')->restrictOnDelete());
            DB::table('rencana_assessments')->whereNull('departemen_tujuan_id')->orderBy('id')->chunkById(100, function($rows) {
                foreach($rows as $r) DB::table('rencana_assessments')->where('id',$r->id)->update(['departemen_tujuan_id'=>DB::table('karyawans')->where('id',$r->karyawan_id)->value('departemen_id')]);
            });
        }
    }
    public function down(): void {
        throw new RuntimeException('Migration registrasi ujian tidak di-rollback otomatis; pulihkan backup database untuk menghindari kehilangan rencana dan pemetaan.');
    }
};
