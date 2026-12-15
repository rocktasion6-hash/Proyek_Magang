<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\RiwayatJabatan;
use App\Models\Skill;
use App\Models\User;
use App\Services\BlockchainService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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

                $q->where(
                    'nama',
                    'like',
                    '%'.$search.'%'
                )->orWhere(
                    'nik',
                    'like',
                    '%'.$search.'%'
                );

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

        $departemens = Departemen::orderBy(
            'nama_departemen'
        )->get();

        return view(
            'hrd.karyawan.index',
            compact(
                'karyawans',
                'departemens'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('hrd.karyawan.create', ['departemens'=>Departemen::with('jabatans')->orderBy('nama_departemen')->get()]);
    }

    public function store(Request $request, \App\Services\ExamRegistrationService $service)
    {
        $data=$request->validate($service::rules());
        $service->register($data);
        return redirect()->route('hrd.karyawan.index')->with('success','Karyawan, akun dan rencana assessment berhasil disimpan.');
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

        $skillIds = $karyawan->skills
            ->pluck('id');

        $isCrew = $karyawan->jabatan
            && mb_strtolower(
                trim(
                    $karyawan->jabatan->nama_jabatan
                )
            ) === 'crew';

        $availableSkills = $isCrew
            ? collect()
            : Skill::whereNotIn(
                'id',
                $skillIds
            )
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

    public function edit(
        Karyawan $karyawan
    ): View {

        $departemens = Departemen::orderBy(
            'nama_departemen'
        )->get();

        $jabatans = Jabatan::orderBy(
            'level_jabatan'
        )
            ->orderBy('nama_jabatan')
            ->get();

        return view(
            'hrd.karyawan.edit',
            compact(
                'karyawan',
                'departemens',
                'jabatans'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Karyawan $karyawan
    ) {

        $validated = $request->validate([

            'nik' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'karyawans',
                    'nik'
                )->ignore($karyawan->id),
                Rule::unique('users','username')->ignore($karyawan->user_id),
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'pt' => [
                'nullable',
                'string',
                'max:255',
            ],

            'departemen_id' => [
                'required',
                'exists:departemens,id',
            ],

            'tanggal_masuk' => [
                'nullable',
                'date',
            ],

            'status' => [
                'required',

                Rule::in([
                    'aktif',
                    'nonaktif',
                ]),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE KARYAWAN DAN BLOCKCHAIN
        |--------------------------------------------------------------------------
        */

        if ((int)$validated['departemen_id'] !== (int)$karyawan->departemen_id && !Departemen::findOrFail($validated['departemen_id'])->jabatans()->where('jabatans.id',$karyawan->jabatan_id)->exists()) return back()->withInput()->withErrors(['departemen_id'=>'Jabatan karyawan belum terdaftar di departemen tersebut.']);
        $changed = DB::transaction(
            function () use (
                $validated,
                $karyawan
            ): bool {

                /*
                |--------------------------------------------------------------------------
                | LOCK CURRENT EMPLOYEE
                |--------------------------------------------------------------------------
                */

                $employee = Karyawan::query()
                    ->whereKey($karyawan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | PREPARE UPDATED DATA
                |--------------------------------------------------------------------------
                */

                $employee->fill([

                    'nik' =>
                        $validated['nik'],

                    'nama' =>
                        $validated['nama'],

                    'pt' =>
                        $validated['pt'] ?? null,

                    'departemen_id' =>
                        $validated['departemen_id'],

                    'tanggal_masuk' =>
                        $validated['tanggal_masuk'] ?? $employee->tanggal_masuk,

                    'status' =>
                        $validated['status'],

                ]);

                /*
                |--------------------------------------------------------------------------
                | PREVENT UNNECESSARY BLOCK
                |--------------------------------------------------------------------------
                |
                | Jika data tidak berubah, tidak perlu
                | membuat event Blockchain baru.
                |
                */

                if (! $employee->isDirty()) {
                    return false;
                }

                /*
                |--------------------------------------------------------------------------
                | SAVE EMPLOYEE UPDATE
                |--------------------------------------------------------------------------
                */

                $oldNik = $employee->getOriginal('nik');
                $employee->save();
                $employee->user()->update(array_merge(['name'=>$employee->nama], $oldNik !== $employee->nik ? ['username'=>$employee->nik] : []));

                $employee->refresh();

                /*
                |--------------------------------------------------------------------------
                | RECORD BLOCKCHAIN UPDATE EVENT
                |--------------------------------------------------------------------------
                */

                app(BlockchainService::class)
                    ->recordKaryawanEvent(
                        'karyawan_diubah',
                        $employee
                    );

                return true;

            }
        );

        return redirect()
            ->route(
                'hrd.karyawan.show',
                $karyawan
            )
            ->with(
                'success',
                $changed
                    ? 'Data karyawan berhasil diperbarui.'
                    : 'Tidak ada perubahan pada data karyawan.'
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

        DB::transaction(
            function () use (
                $karyawan,
                $user
            ): void {

                $blockchain = app(
                    BlockchainService::class
                );

                /*
                |--------------------------------------------------------------------------
                | RECORD PENGEMBANGAN DELETION
                |--------------------------------------------------------------------------
                */

                foreach (
                    $karyawan
                        ->pengajuanPengembangans()
                        ->lockForUpdate()
                        ->get()
                    as $application
                ) {

                    $blockchain
                        ->recordPengembanganEvent(
                            'pengajuan_pengembangan_dihapus',
                            $application,
                            true
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | RECORD ASSESSMENT DELETION
                |--------------------------------------------------------------------------
                */

                foreach (
                    $karyawan
                        ->assessmentPeserta()
                        ->with('hasilAssessment')
                        ->lockForUpdate()
                        ->get()
                    as $participant
                ) {

                    if ($participant->hasilAssessment) {

                        $blockchain
                            ->recordAssessmentResultEvent(
                                $participant->hasilAssessment,
                                'hasil_assessment_dihapus',
                                true
                            );
                    }

                    $blockchain
                        ->recordAssessmentParticipantEvent(
                            'assessment_peserta_dihapus',
                            $participant,
                            true
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | RECORD EMPLOYEE DELETION
                |--------------------------------------------------------------------------
                */

                $blockchain
                    ->recordKaryawanDeletionEvent(
                        $karyawan
                    );

                /*
                |--------------------------------------------------------------------------
                | DELETE EMPLOYEE AND ACCOUNT
                |--------------------------------------------------------------------------
                */

                $karyawan
                    ->pengajuanPengembangans()
                    ->delete();

                $karyawan->delete();

                $user?->delete();

            }
        );

        return redirect()
            ->route('hrd.karyawan.index')
            ->with(
                'success',
                'Karyawan beserta seluruh akun dan data terkait berhasil dihapus.'
            );
    }
}
