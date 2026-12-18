<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentPeserta;
use App\Models\HasilAssessment;
use App\Models\Karyawan;
use App\Models\PengajuanPengembangan;
use App\Models\RencanaAssessment;
use App\Models\RiwayatJabatan;

class AutomaticExamDevelopmentService
{
    public function apply(
        HasilAssessment $hasil,
        AssessmentPeserta $peserta,
        Karyawan $karyawan
    ): bool {
        $exam = $peserta->assessment;
        $kind = $exam?->jenis_assessment;

        /*
        |--------------------------------------------------------------------------
        | VALIDASI HASIL ASSESSMENT
        |--------------------------------------------------------------------------
        */

        if (
            !$exam
            || !array_key_exists(
                $kind ?? '',
                Assessment::jenisAssessmentOptions()
            )
            || $hasil->status !== 'lulus'
            || (float) $hasil->nilai_akhir < (float) $hasil->standar_nilai
            || (int) $hasil->assessment_peserta_id !== (int) $peserta->id
            || (int) $peserta->karyawan_id !== (int) $karyawan->id
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | CEGAH PERUBAHAN GANDA
        |--------------------------------------------------------------------------
        */

        if (
            PengajuanPengembangan::where(
                'hasil_assessment_id',
                $hasil->id
            )
                ->where('status', 'disetujui')
                ->exists()

            || RiwayatJabatan::where(
                'hasil_assessment_id',
                $hasil->id
            )->exists()
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JENIS UJIAN DAN JALUR JABATAN
        |--------------------------------------------------------------------------
        */

        $peserta->setRelation('karyawan', $karyawan);

        if (
            !app(ExamResultEligibilityService::class)
                ->matches($peserta, $kind)
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL RENCANA ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $plan = RencanaAssessment::where(
            'assessment_peserta_id',
            $peserta->id
        )->first();

        /*
        |--------------------------------------------------------------------------
        | PERCOBAAN ULANG ASSESSMENT
        |--------------------------------------------------------------------------
        */

        if (!$plan && (int) $peserta->percobaan_ke > 1) {

            $plan = RencanaAssessment::where(
                'karyawan_id',
                $karyawan->id
            )
                ->whereHas(
                    'assessmentPeserta',
                    fn ($query) => $query
                        ->where('assessment_id', $exam->id)
                        ->where(
                            'percobaan_ke',
                            '<',
                            $peserta->percobaan_ke
                        )
                )
                ->orderByDesc('assessment_peserta_id')
                ->first();
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KESESUAIAN RENCANA
        |--------------------------------------------------------------------------
        */

        if (
            $plan && (
                $plan->dibatalkan_at !== null
                || (int) $plan->karyawan_id !== (int) $karyawan->id
                || (int) $plan->jabatan_asal_id !== (int) $karyawan->jabatan_id
                || (int) $plan->jabatan_tujuan_id !== (int) $exam->jabatan_id
                || (int) $plan->departemen_tujuan_id !== (int) $exam->departemen_id
                || $plan->jenis_assessment !== $kind
            )
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | CEGAH PERUBAHAN BERDASARKAN DATA LAMA
        |--------------------------------------------------------------------------
        */

        if (
            !$peserta->waktu_mulai
            || RiwayatJabatan::where(
                'karyawan_id',
                $karyawan->id
            )
                ->where(
                    'created_at',
                    '>',
                    $peserta->waktu_mulai
                )
                ->exists()
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PESERTA LAMA TANPA RENCANA
        |--------------------------------------------------------------------------
        */

        if (
            !$plan
            && !RiwayatJabatan::where(
                'karyawan_id',
                $karyawan->id
            )
                ->where(
                    'jabatan_id',
                    $karyawan->jabatan_id
                )
                ->whereNull('tanggal_selesai')
                ->where(
                    'created_at',
                    '<=',
                    $peserta->waktu_mulai
                )
                ->exists()
        ) {
            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | DATA JABATAN AWAL DAN TUJUAN
        |--------------------------------------------------------------------------
        */

        $asal = $karyawan->jabatan;

        $tujuan = $exam->jabatan;

        $tanggal = $hasil->waktu_selesai->toDateString();

        $label = Assessment::jenisAssessmentOptions()[$kind];

        $catatan = $label
            . ' otomatis berdasarkan assessment lulus; '
            . 'tanpa persetujuan manual HRD.';

        /*
        |--------------------------------------------------------------------------
        | CATAT PENGEMBANGAN SECARA OTOMATIS
        |--------------------------------------------------------------------------
        */

        $pengajuan = PengajuanPengembangan::create([

            'karyawan_id' => $karyawan->id,

            'hasil_assessment_id' => $hasil->id,

            'jenis_pengajuan' => $kind,

            'jabatan_asal_id' => $asal->id,

            'jabatan_tujuan_id' => $tujuan->id,

            'skill_id' => null,

            'level_sebelum' =>
                $asal->tipe_jabatan === 'operasional'
                && !$asal->isCrew()
                    ? (int) $asal->level_jabatan
                    : null,

            'level_sesudah' =>
                $tujuan->tipe_jabatan === 'operasional'
                    ? (int) $tujuan->level_jabatan
                    : null,

            'status' => 'disetujui',

            'tanggal_pengajuan' => $tanggal,

            'tanggal_keputusan' => $tanggal,

            'catatan' => $catatan,
        ]);

        /*
        |--------------------------------------------------------------------------
        | TUTUP RIWAYAT JABATAN SEBELUMNYA
        |--------------------------------------------------------------------------
        */

        RiwayatJabatan::where(
            'karyawan_id',
            $karyawan->id
        )
            ->whereNull('tanggal_selesai')
            ->update([
                'tanggal_selesai' => $tanggal,
            ]);

        /*
        |--------------------------------------------------------------------------
        | PERBARUI JABATAN KARYAWAN OTOMATIS
        |--------------------------------------------------------------------------
        */

        $karyawan->update([

            'jabatan_id' => $tujuan->id,

            'level' =>
                $tujuan->tipe_jabatan === 'operasional'
                    ? (string) $tujuan->level_jabatan
                    : null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SIMPAN RIWAYAT JABATAN BARU
        |--------------------------------------------------------------------------
        */

        RiwayatJabatan::create([

            'karyawan_id' => $karyawan->id,

            'jabatan_id' => $tujuan->id,

            'jenis_perubahan' =>
                $kind === Assessment::PEMINDAHAN_JABATAN
                    ? 'pemindahan'
                    : 'kenaikan',

            'pengajuan_pengembangan_id' => $pengajuan->id,

            'hasil_assessment_id' => $hasil->id,

            'tanggal_mulai' => $tanggal,

            'tanggal_selesai' => null,

            'keterangan' => $catatan,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PENCATATAN BLOCKCHAIN
        |--------------------------------------------------------------------------
        */

        $blockchain = app(BlockchainService::class);

        $blockchain->recordPengembanganEvent(
            'keputusan_' . $kind,
            $pengajuan
        );

        $blockchain->recordKaryawanEvent(
            'karyawan_diubah',
            $karyawan->refresh()
        );

        return true;
    }
}