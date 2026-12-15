<?php

namespace App\Services;

use App\Models\AssessmentPeserta;
use Illuminate\Validation\ValidationException;

class ExamResultEligibilityService
{
    public function matches(?AssessmentPeserta $participant, string $kind): bool
    {
        $exam = $participant?->assessment;
        $employee = $participant?->karyawan;
        $origin = $employee?->jabatan;
        $target = $exam?->jabatan;

        if (!$participant || $participant->status !== 'selesai' || !$exam || !$employee || !$origin || !$target
            || $employee->status !== 'aktif' || $exam->jenis_assessment !== $kind
            || (int) $employee->departemen_id !== (int) $exam->departemen_id) {
            return false;
        }

        $department = $exam->departemen;
        if (!$department) return false;
        $ids = $department->jabatans()->pluck('jabatans.id')->map(fn ($id) => (int) $id)->all();
        if (!in_array((int) $origin->id, $ids, true) || !in_array((int) $target->id, $ids, true)) return false;

        try {
            app(ExamRegistrationService::class)->validateAssessmentType($kind, $origin, $target);
        } catch (ValidationException $e) {
            return false;
        }

        return true;
    }
}
