<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\ApplicantJobAppliedStep;
use App\Models\RecruitmentStep;

new class extends Component
{
    public $applicantJobAppliedStepId;
    public $recruitment_step_status;
    public $recruiter_note;

    public function process()
    {
        $step = ApplicantJobAppliedStep::findOrFail($this->applicantJobAppliedStepId);

        // UPDATE STEP SEKARANG
        $step->update([
            'recruitment_step_status' => $this->recruitment_step_status,
            'recruiter_note' => $this->recruiter_note,
            'reviewer_user_id' => Auth::id(),
        ]);

        // JIKA LOLOS
        if ($this->recruitment_step_status === 'passed') {
            $nextStepId = $step->recruitment_step_id + 1;
            $maxStep = RecruitmentStep::max('order');
            // maksimal step 6
            if ($nextStepId <= $maxStep) {
                ApplicantJobAppliedStep::create([
                    'applicant_job_applied_id' => $step->applicant_job_applied_id,
                    'recruitment_step_id' => $nextStepId,
                    'recruitment_step_status' => 'on_progress',
                    'recruiter_note' => null,
                    'reviewer_user_id' => null,
                ]);
            }
        }

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'Lamaran berhasil diproses.'
        );
    }
};
?>

<div>
    <div id="applicant-action-modal-{{ $applicantJobAppliedStepId }}" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-50 hidden bg-black/50">
        <div class="flex items-center justify-center w-full h-full p-4">
            <div class="w-full max-w-7xl bg-white shadow-xl rounded-2xl h-[90vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200 shrink-0">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Tindak Lamaran</h2>
                        <p class="mt-1 text-sm text-gray-500">Rekruter mengulas, menilai, dan menindak proses lamaran</p>
                    </div>
                    <button type="button" data-modal-hide="applicant-action-modal-{{ $applicantJobAppliedStepId }}" class="flex items-center justify-center w-10 h-10 text-gray-400 transition rounded-lg hover:bg-gray-100 hover:text-gray-700">
                        ✕
                    </button>
                </div>
                <div class="p-6">          
                    <form wire:submit="process" class="space-y-4">
                        <div>
                            <label class="block mb-2 text-sm font-medium">
                                Status
                            </label>
                            <select wire:model="recruitment_step_status" class="w-full rounded-xl border-gray-300">
                                <option value="">Pilih Status</option>
                                <option value="passed">Lolos</option>
                                <option value="failed">Gagal</option>
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium">
                                Catatan Rekruter
                            </label>
                            <textarea wire:model="recruiter_note" rows="4" class="w-full rounded-xl border-gray-300"></textarea>
                        </div>
                        <button type="submit" data-modal-hide="applicant-action-modal-{{ $applicantJobAppliedStepId }}" class="px-4 py-2 text-white bg-blue-600 rounded-xl hover:bg-blue-700">
                            Simpan Proses
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>