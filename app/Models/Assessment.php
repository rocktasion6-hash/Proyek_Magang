<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | KONSTANTA JENIS ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public const PEMINDAHAN_JABATAN = 'pemindahan_jabatan';

    public const PENINGKATAN_SKILL = 'peningkatan_skill';

    public const KENAIKAN_JABATAN = 'kenaikan_jabatan';

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'nama_assessment',

        'jabatan_id',

        'departemen_id',

        'jenis_assessment',

        'soal_upload_id',

        'standar_nilai',

        'durasi',

        'tanggal_mulai',

        'tanggal_selesai',

        'status',

    ];

    /*
    |--------------------------------------------------------------------------
    | CASTING DATA
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [

            'standar_nilai' => 'decimal:2',

            'tanggal_mulai' => 'datetime',

            'tanggal_selesai' => 'datetime',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR JENIS ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public static function jenisAssessmentOptions(): array
    {
        return [

            self::PEMINDAHAN_JABATAN =>
                'Pemindahan Jabatan',

            self::PENINGKATAN_SKILL =>
                'Peningkatan Skill',

            self::KENAIKAN_JABATAN =>
                'Kenaikan Jabatan',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL JENIS ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function getJenisAssessmentLabelAttribute(): string
    {
        return self::jenisAssessmentOptions()[
            $this->jenis_assessment
        ] ?? 'Belum Ditentukan';
    }

    /*
    |--------------------------------------------------------------------------
    | PERIKSA PEMINDAHAN JABATAN
    |--------------------------------------------------------------------------
    */

    public function isPemindahanJabatan(): bool
    {
        return $this->jenis_assessment
            === self::PEMINDAHAN_JABATAN;
    }

    /*
    |--------------------------------------------------------------------------
    | PERIKSA PENINGKATAN SKILL
    |--------------------------------------------------------------------------
    */

    public function isPeningkatanSkill(): bool
    {
        return $this->jenis_assessment
            === self::PENINGKATAN_SKILL;
    }

    /*
    |--------------------------------------------------------------------------
    | PERIKSA KENAIKAN JABATAN
    |--------------------------------------------------------------------------
    */

    public function isKenaikanJabatan(): bool
    {
        return $this->jenis_assessment
            === self::KENAIKAN_JABATAN;
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER JENIS ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function scopeJenis(
        $query,
        string $jenis
    ) {

        return $query->where(
            'jenis_assessment',
            $jenis
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER ASSESSMENT BERDASARKAN TUJUAN
    |--------------------------------------------------------------------------
    */

    public function scopeUntukTujuan(
        $query,
        int $departemenId,
        int $jabatanId,
        string $jenisAssessment
    ) {

        return $query

            ->where(
                'departemen_id',
                $departemenId
            )

            ->where(
                'jabatan_id',
                $jabatanId
            )

            ->where(
                'jenis_assessment',
                $jenisAssessment
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI JABATAN TUJUAN
    |--------------------------------------------------------------------------
    */

    public function jabatan()
    {
        return $this->belongsTo(
            Jabatan::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI BANK SOAL
    |--------------------------------------------------------------------------
    */

    public function soalUpload()
    {
        return $this->belongsTo(
            SoalUpload::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    public function departemen()
    {
        return $this->belongsTo(
            Departemen::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KONFIGURASI SOAL
    |--------------------------------------------------------------------------
    */

    public function konfigurasiSoals()
    {
        return $this->hasMany(
            AssessmentKonfigurasiSoal::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI ASSESSMENT SOAL
    |--------------------------------------------------------------------------
    */

    public function assessmentSoals()
    {
        return $this->hasMany(
            AssessmentSoal::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI LANGSUNG KE SOAL
    |--------------------------------------------------------------------------
    */

    public function soals()
    {
        return $this->belongsToMany(

            Soal::class,

            'assessment_soal',

            'assessment_id',

            'soal_id'

        )
            ->withPivot(
                'nomor_soal'
            )
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI JAWABAN KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function jawabans()
    {
        return $this->hasMany(
            Jawaban::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI HASIL ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function hasilAssessments()
    {
        return $this->hasMany(
            HasilAssessment::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI PESERTA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function peserta()
    {
        return $this->hasMany(
            AssessmentPeserta::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN NILAI POINT SOAL
    |--------------------------------------------------------------------------
    |
    | Logika penilaian asli tetap dipertahankan.
    |
    */

    public function nilaiPointUntukSoal(
        Soal $soal
    ): float {

        $jabatan = $this->jabatan;

        if (

            $jabatan?->tipe_jabatan !== 'operasional'

            || (int) $jabatan->level_jabatan < 1

            || (int) $jabatan->level_jabatan > 5

        ) {

            return (float) $soal->nilai_point;
        }

        if ($soal->tipe_soal !== 'multi_jawaban') {

            return 1.0;
        }

        return match ((int) $jabatan->level_jabatan) {

            1 => 3.0,

            2, 3 => 2.0,

            4, 5 => 1.0,

        };
    }
}