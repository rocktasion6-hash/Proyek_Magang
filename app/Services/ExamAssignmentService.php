<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentPeserta;
use App\Models\RencanaAssessment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExamAssignmentService
{
    /*
    |--------------------------------------------------------------------------
    | PENUGASAN PESERTA ASSESSMENT OTOMATIS
    |--------------------------------------------------------------------------
    |
    | Pencocokan berdasarkan:
    |
    | 1. Departemen
    | 2. Jabatan tujuan
    | 3. Jenis assessment
    |
    */

    public function assign(Assessment $assessment): int
    {
        return DB::transaction(function () use ($assessment) {

            /*
            |--------------------------------------------------------------------------
            | AMBIL DAN KUNCI DATA ASSESSMENT
            |--------------------------------------------------------------------------
            */

            $exam = Assessment::whereKey($assessment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $job = $exam->jabatan;

            /*
            |--------------------------------------------------------------------------
            | VALIDASI ASSESSMENT
            |--------------------------------------------------------------------------
            */

            if (
                !$job
                || !$exam->departemen_id
                || $job->isCrew()
                || $exam->status !== 'aktif'
            ) {

                return 0;
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI BATAS WAKTU ASSESSMENT
            |--------------------------------------------------------------------------
            */

            if (
                !$exam->tanggal_selesai

                || $exam->tanggal_selesai->isPast()
            ) {

                return 0;
            }

            /*
            |--------------------------------------------------------------------------
            | AMBIL JENIS ASSESSMENT
            |--------------------------------------------------------------------------
            |
            | Jenis ujian tidak lagi ditentukan berdasarkan
            | level jabatan, tetapi berdasarkan jenis assessment
            | yang dipilih HRD saat membuat ujian.
            |
            */

            $kind = $exam->jenis_assessment;

            if (
                !in_array(
                    $kind,
                    [
                        Assessment::PEMINDAHAN_JABATAN,
                        Assessment::PENINGKATAN_SKILL,
                        Assessment::KENAIKAN_JABATAN,
                    ],
                    true
                )
            ) {

                return 0;
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI TIPE JABATAN TUJUAN
            |--------------------------------------------------------------------------
            */

            if (
                in_array(
                    $kind,
                    [
                        Assessment::PEMINDAHAN_JABATAN,
                        Assessment::PENINGKATAN_SKILL,
                    ],
                    true
                )
            ) {

                if (
                    $job->tipe_jabatan !== 'operasional'

                    || (int) $job->level_jabatan < 1

                    || (int) $job->level_jabatan > 5
                ) {

                    return 0;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI KENAIKAN JABATAN
            |--------------------------------------------------------------------------
            */

            if (
                $kind === Assessment::KENAIKAN_JABATAN
            ) {

                if (
                    $job->tipe_jabatan !== 'struktural'

                    || (int) $job->urutan_struktural < 1

                    || (int) $job->urutan_struktural > 6
                ) {

                    return 0;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI PENINGKATAN SKILL
            |--------------------------------------------------------------------------
            |
            | Peningkatan Skill dimulai dari tujuan
            | Level 2 sampai Level 5.
            |
            */

            if (
                $kind === Assessment::PENINGKATAN_SKILL

                && (int) $job->level_jabatan < 2
            ) {

                return 0;
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI RELASI DEPARTEMEN DAN JABATAN
            |--------------------------------------------------------------------------
            */

            $department = $exam->departemen;

            if (!$department) {

                return 0;
            }

            $departmentJobIds = $department->jabatans()
                ->pluck('jabatans.id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (
                !in_array(
                    (int) $job->id,
                    $departmentJobIds,
                    true
                )
            ) {

                return 0;
            }

            /*
            |--------------------------------------------------------------------------
            | CARI RENCANA ASSESSMENT YANG SESUAI
            |--------------------------------------------------------------------------
            |
            | scope siap() memastikan:
            |
            | - Rencana belum ditugaskan.
            | - Rencana tidak dibatalkan.
            | - Karyawan berstatus aktif.
            | - Jabatan saat ini sesuai jabatan awal rencana.
            | - Departemen karyawan sesuai dengan rencana.
            |
            */

            $plans = RencanaAssessment::siap()

                ->where(
                    'departemen_tujuan_id',
                    $exam->departemen_id
                )

                ->where(
                    'jabatan_tujuan_id',
                    $exam->jabatan_id
                )

                ->where(
                    'jenis_assessment',
                    $kind
                )

                ->with('jabatanAsal')

                ->orderBy('id')

                ->lockForUpdate()

                ->get();

            /*
            |--------------------------------------------------------------------------
            | JUMLAH PESERTA BARU
            |--------------------------------------------------------------------------
            */

            $count = 0;

            $registrationService = app(
                ExamRegistrationService::class
            );

            /*
            |--------------------------------------------------------------------------
            | PROSES SETIAP RENCANA ASSESSMENT
            |--------------------------------------------------------------------------
            */

            foreach ($plans as $plan) {

                $origin = $plan->jabatanAsal;

                if (!$origin) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI JABATAN AWAL
                |--------------------------------------------------------------------------
                */

                if (
                    !in_array(
                        (int) $origin->id,
                        $departmentJobIds,
                        true
                    )
                ) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI ULANG ATURAN JENIS UJIAN
                |--------------------------------------------------------------------------
                |
                | Menggunakan aturan dari Registration Service
                | agar tidak terjadi perbedaan validasi.
                |
                */

                try {

                    $registrationService->validateAssessmentType(
                        $kind,
                        $origin,
                        $job
                    );

                } catch (ValidationException $e) {

                    /*
                     * Rencana yang tidak memenuhi aturan terbaru
                     * tidak ditugaskan dan tidak dihapus.
                     */

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | PERIKSA PESERTA YANG SUDAH TERDAFTAR
                |--------------------------------------------------------------------------
                */

                $participant = AssessmentPeserta::where(
                    'assessment_id',
                    $exam->id
                )

                    ->where(
                        'karyawan_id',
                        $plan->karyawan_id
                    )

                    ->orderByDesc('percobaan_ke')

                    ->lockForUpdate()

                    ->first();

                /*
                |--------------------------------------------------------------------------
                | JIKA PESERTA SUDAH ADA
                |--------------------------------------------------------------------------
                */

                if ($participant) {

                    /*
                     * Percobaan yang sudah dimulai, selesai,
                     * atau dibatalkan tidak digunakan ulang
                     * secara otomatis.
                     */

                    if (
                        $participant->status !== 'ditugaskan'
                    ) {

                        continue;
                    }

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | BUAT PESERTA ASSESSMENT BARU
                    |--------------------------------------------------------------------------
                    */

                    $participant = AssessmentPeserta::create([

                        'assessment_id' => $exam->id,

                        'karyawan_id' => $plan->karyawan_id,

                        'percobaan_ke' => 1,

                        'status' => 'ditugaskan',

                        'waktu_mulai' => null,

                        'waktu_selesai' => null,

                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | CATAT PENUGASAN KE BLOCKCHAIN
                    |--------------------------------------------------------------------------
                    */

                    app(BlockchainService::class)
                        ->recordAssessmentParticipantEvent(

                            'assessment_peserta_ditugaskan',

                            $participant

                        );

                    $count++;
                }

                /*
                |--------------------------------------------------------------------------
                | HUBUNGKAN RENCANA DENGAN PESERTA ASSESSMENT
                |--------------------------------------------------------------------------
                */

                $alreadyLinked = RencanaAssessment::where(
                    'assessment_peserta_id',
                    $participant->id
                )->exists();

                if (!$alreadyLinked) {

                    $plan->update([

                        'assessment_peserta_id' =>
                            $participant->id,

                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | KEMBALIKAN JUMLAH PESERTA BARU
            |--------------------------------------------------------------------------
            */

            return $count;
        });
    }
}