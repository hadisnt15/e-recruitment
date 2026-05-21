<?php

use Livewire\Component;
use App\Models\ApplicantJobAppliedStep;
use App\Models\ApplicantPsychotest;

new class extends Component
{
    public $applicantJobAppliedId;
    public $total;
    public $responses;
    public $correct;

    public function mount()
    {
        $applicant = ApplicantJobAppliedStep::with([
                'applicantJobApplied.applicant','applicantJobApplied.jobVacancy'
            ])
            ->where('applicant_job_applied_id', $this->applicantJobAppliedId)
            ->first();

        $this->total =  ApplicantPsychotest::where('applicant_job_applied_id', $this->applicantJobAppliedId)->count();
        $this->responses = ApplicantPsychotest::with('psychotest')->where('applicant_job_applied_id', $this->applicantJobAppliedId)->where('response', '!=', '')->count();
        $this->correct = ApplicantPsychotest::where('applicant_job_applied_id', $this->applicantJobAppliedId)
                            ->whereHas('psychotest', function ($query) {
                                $query->whereColumn('psychotests.answer','applicant_psychotests.response');
                            })
                            ->count();
    }
};
?>

<div>
    <div id="applicant-psychotest-result-modal-{{ $applicantJobAppliedId }}" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-50 hidden bg-black/50">
        <div class="flex items-center justify-center w-full h-full p-4">
            <div class="w-full max-w-4xl bg-white shadow-xl rounded-2xl h-[25vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200 shrink-0">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Hasil Psychotest</h2>
                        <p class="mt-1 text-sm text-gray-500">Informasi hasil pengerjaan psychotest</p>
                    </div>
                    <button type="button" data-modal-hide="applicant-psychotest-result-modal-{{ $applicantJobAppliedId }}" class="flex items-center justify-center w-10 h-10 text-gray-400 transition rounded-lg hover:bg-gray-100 hover:text-gray-700">
                        ✕
                    </button>
                </div>
                <div class="p-6">
                    <p class="relative mx-auto mt-5 text-lg leading-relaxed text-primary-950 md:text-xl">
                        Anda telah menjawab <span class="font-bold text-primary-950"> {{ $this->responses }} dari {{ $this->total }} </span> pertanyaan psychotest.
                        {{ $this->correct }} dari {{ $this->responses }} jawaban anda benar.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>