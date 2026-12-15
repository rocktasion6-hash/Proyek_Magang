<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RencanaAssessment extends Model {
    protected $fillable = ['karyawan_id','jenis_assessment','departemen_tujuan_id','jabatan_asal_id','jabatan_tujuan_id','assessment_peserta_id','dibatalkan_at','catatan'];
    protected function casts(): array { return ['dibatalkan_at'=>'datetime']; }
    public function karyawan() { return $this->belongsTo(Karyawan::class); }
    public function jabatanAsal() { return $this->belongsTo(Jabatan::class,'jabatan_asal_id'); }
    public function jabatanTujuan() { return $this->belongsTo(Jabatan::class,'jabatan_tujuan_id'); }
    public function departemenTujuan() { return $this->belongsTo(Departemen::class,'departemen_tujuan_id'); }
    public function assessmentPeserta() { return $this->belongsTo(AssessmentPeserta::class); }
    public function scopeMenunggu($q) { return $q->whereNull('assessment_peserta_id')->whereNull('dibatalkan_at'); }
    public function scopeSiap($q) { return $q->menunggu()->whereHas('karyawan',fn($q)=>$q->where('status','aktif')->whereColumn('karyawans.jabatan_id','rencana_assessments.jabatan_asal_id')->whereColumn('karyawans.departemen_id','rencana_assessments.departemen_tujuan_id')); }
}
