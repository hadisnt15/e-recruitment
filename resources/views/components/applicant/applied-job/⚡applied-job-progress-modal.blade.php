<?php

use Livewire\Component;
use App\Models\ApplicantJobAppliedStep;
use App\Models\ApplicantAssessment;
use App\Models\ApplicantPsychotest;

new class extends Component
{
    public $applicantJobAppliedId;
    public $progresses = [];
    public $applicantName;
    public $jobTitle;
    public $assessmentResponse;
    public $psychotestResponse;

    public function mount()
    {
        $applicant = ApplicantJobAppliedStep::with([
                'applicantJobApplied.applicant','applicantJobApplied.jobVacancy'
            ])
            ->where('applicant_job_applied_id', $this->applicantJobAppliedId)
            ->first();

        $this->applicantName = $applicant->applicantJobApplied?->applicant?->fullname;
        $this->jobTitle = $applicant->applicantJobApplied?->jobVacancy?->job_title;
        $this->assessmentResponse = ApplicantAssessment::where('applicant_job_applied_id', $this->applicantJobAppliedId)->where('response', '!=', '')->count();
        $this->psychotestResponse = ApplicantPsychotest::where('applicant_job_applied_id', $this->applicantJobAppliedId)->where('response', '!=', '')->count();

        $progress = ApplicantJobAppliedStep::with([
                'steps',
                'applicantJobApplied.applicant',
                'applicantJobApplied.jobVacancy'
            ])->where('applicant_job_applied_id', $this->applicantJobAppliedId)->get();
        
        $this->progresses = $progress;
    }
};
?>

<div>
    <div id="applied-job-progress-modal-{{ $applicantJobAppliedId }}" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-50 hidden bg-black/50">
        <div class="flex items-center justify-center w-full h-full p-4">
            <div class="w-full max-w-7xl bg-white shadow-xl rounded-2xl h-[90vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200 shrink-0">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Proses Lamaran</h2>
                        <p class="mt-1 text-sm text-gray-500">Informasi alur dan proses lamaran pekerjaan</p>
                    </div>
                    <button type="button" data-modal-hide="applied-job-progress-modal-{{ $applicantJobAppliedId }}" class="flex items-center justify-center w-10 h-10 text-gray-400 transition rounded-lg hover:bg-gray-100 hover:text-gray-700">
                        ✕
                    </button>
                </div>
                <div class="p-6">          
                    <h3 class="text-lg font-semibold">
                        Proses Lamaran {{ $applicantName }} untuk posisi {{ $jobTitle }} {{$this->psychotestResponse}}
                    </h3>
                    <div class="px-6 py-4">
                        <ol class="relative border-s border-default">
                            @forelse ($progresses as $progress)
                                <li class="ms-6 pb-6 last:pb-0">
                                    
                                    {{-- Icon --}}
                                    <span class="absolute -start-3 flex h-6 w-6 items-center justify-center rounded-full bg-brand-softer ring-8 ring-buffer">
                                        <svg class="h-3 w-3 text-fg-brand-strong" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z"/>
                                        </svg>
                                    </span>

                                    {{-- Date --}}
                                    <time class="inline-flex items-center rounded-md border border-default-medium bg-neutral-secondary-medium px-2 py-1 text-xs font-medium">
                                        {{ $progress->created_at->translatedFormat('d F Y • H:i') }}
                                    </time>

                                    {{-- Header --}}
                                    <div class="mt-3 flex flex-wrap items-center gap-2">
                                        <h3 class="text-lg font-semibold text-heading">
                                            {{ $progress->steps->step }}
                                        </h3>

                                        @if ($progress->recruitment_step_status == 'passed')
                                            <span class="rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Lolos
                                            </span>
                                        @elseif ($progress->recruitment_step_status == 'failed')
                                            <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                                Gagal
                                            </span>
                                        @elseif ($progress->recruitment_step_status == 'on_progress')
                                            <span class="rounded-full border border-yellow-200 bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                                Proses
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Content --}}
                                    <div class="mt-3 space-y-3">
                                        @if ($progress->recruiter_note)
                                            <div class="rounded-xl border border-default bg-neutral-secondary-soft p-4">
                                                <p class="text-sm leading-relaxed">
                                                    {{ $progress->recruiter_note }}
                                                </p>
                                            </div>
                                        @endif
                                        @if ($progress->steps->step == 'Assessment')
                                            @if ($this->assessmentResponse > 0)
                                                <button type="button"
                                                    data-modal-target="applicant-assessment-result-modal-{{ $applicantJobAppliedId }}"
                                                    data-modal-toggle="applicant-assessment-result-modal-{{ $applicantJobAppliedId }}"
                                                    class="inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline">
                                                    Lihat Hasil Assessment
                                                </button>
                                                <livewire:applicant.test.applicant-assessment-result-modal :applicantJobAppliedId="$applicantJobAppliedId" :key="$applicantJobAppliedId"/>
                                            @else
                                                <a href="{{ route('applicant.assessment', ['applicantJobAppliedId' => $applicantJobAppliedId]) }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline">
                                                    Kerjakan Assessment
                                                </a>
                                            @endif
                                        @elseif ($progress->steps->step == 'Psychotest')
                                            @if ($this->psychotestResponse > 0)
                                                <button type="button"
                                                    data-modal-target="applicant-psychotest-result-modal-{{ $applicantJobAppliedId }}"
                                                    data-modal-toggle="applicant-psychotest-result-modal-{{ $applicantJobAppliedId }}"
                                                    class="inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline">
                                                    Lihat Hasil Psychotest
                                                </button>
                                                <livewire:applicant.test.applicant-psychotest-result-modal :applicantJobAppliedId="$applicantJobAppliedId" :key="$applicantJobAppliedId"/>
                                            @else
                                                <a href="{{ route('applicant.psychotest', ['applicantJobAppliedId' => $applicantJobAppliedId]) }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand hover:underline">
                                                    Kerjakan Psychotest
                                                </a>
                                            @endif
                                        @endif

                                    </div>
                                </li>
                            @empty
                                <div class="rounded-xl border border-dashed border-default p-8 text-center">
                                    <p class="text-sm text-muted">
                                        Belum ada progres rekrutmen saat ini.
                                    </p>
                                </div>
                            @endforelse
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>