<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Karyawan;
use App\Models\Skill;
use App\Services\BlockchainService;
use App\Services\ExamRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KaryawanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Karyawan::with([
            'user',
            'departemen',
            'jabatan',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('departemen_id')) {
            $query->where(
                'departemen_id',
                $request->departemen_id
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $karyawans = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $departemens = Departemen::orderBy('nama_departemen')
            ->get();

        return view(
            'hrd.karyawan.index',
            compact('karyawans', 'departemens')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('hrd.karyawan.create');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN KARYAWAN MANUAL
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request,
        ExamRegistrationService $service
    ) {
        return app(ExamRegistrationController::class)
            ->storeManual($request, $service);
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function show(Karyawan $karyawan)
    {
        $karyawan->load([
            'user',
            'departemen',
            'jabatan',
            'skills',
            'riwayatJabatans.jabatan',
            'riwayatSkills.skill',
            'karyawanSkills.skill',
        ]);

        $skillIds = $karyawan->skills->pluck('id');

        $isCrew = $karyawan->jabatan
            && $karyawan->jabatan->isCrew();

        $availableSkills = $isCrew
            ? collect()
            : Skill::whereNotIn('id', $skillIds)
                ->orderBy('nama_skill')
                ->get();

        return view(
            'hrd.karyawan.show',
            compact(
                'karyawan',
                'availableSkills',
                'isCrew'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function edit(Karyawan $karyawan)
    {
        $karyawan->load([
            'user',
            'departemen',
            'jabatan',
        ]);

        return view(
            'hrd.karyawan.edit',
            compact('karyawan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Karyawan $karyawan,
        ExamRegistrationService $service
    ) {
        return app(ExamRegistrationController::class)
            ->updateManual(
                $request,
                $karyawan,
                $service
            );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Karyawan $karyawan
    ): RedirectResponse {

        $user = $karyawan->user;

        DB::transaction(function () use ($karyawan, $user): void {

            $blockchain = app(BlockchainService::class);

            /*
            |--------------------------------------------------------------------------
            | CATAT PENGHAPUSAN PENGEMBANGAN
            |--------------------------------------------------------------------------
            */

            foreach (
                $karyawan->pengajuanPengembangans()
                    ->lockForUpdate()
                    ->get()
                as $application
            ) {
                $blockchain->recordPengembanganEvent(
                    'pengajuan_pengembangan_dihapus',
                    $application,
                    true
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CATAT PENGHAPUSAN ASSESSMENT
            |--------------------------------------------------------------------------
            */

            foreach (
                $karyawan->assessmentPeserta()
                    ->with('hasilAssessment')
                    ->lockForUpdate()
                    ->get()
                as $participant
            ) {
                if ($participant->hasilAssessment) {

                    $blockchain->recordAssessmentResultEvent(
                        $participant->hasilAssessment,
                        'hasil_assessment_dihapus',
                        true
                    );
                }

                $blockchain->recordAssessmentParticipantEvent(
                    'assessment_peserta_dihapus',
                    $participant,
                    true
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CATAT PENGHAPUSAN KARYAWAN
            |--------------------------------------------------------------------------
            */

            $blockchain->recordKaryawanDeletionEvent($karyawan);

            /*
            |--------------------------------------------------------------------------
            | HAPUS DATA KARYAWAN DAN AKUN
            |--------------------------------------------------------------------------
            */

            $karyawan->pengajuanPengembangans()->delete();

            $karyawan->delete();

            $user?->delete();
        });

        return redirect()
            ->route('hrd.karyawan.index')
            ->with(
                'success',
                'Karyawan beserta akun dan data terkait berhasil dihapus.'
            );
    }
}