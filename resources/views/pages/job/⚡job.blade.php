<?php

use Livewire\Component;

use App\Models\JobVacancy;
use App\Models\ApplicantJobApplied;
use App\Models\ApplicantJobAppliedStep;
use App\Models\Assessment;
use App\Models\ApplicantAssessment;
use App\Models\Psychotest;
use App\Models\ApplicantPsychotest;
use Livewire\Attributes\Computed;

new class extends Component
{
    public array $appliedJobs = [];

    #[Computed]
    public function jobVacansies()
    {
        return JobVacancy::query()->whereDate('valid_from', '<=', now())->where(function ($query) {
            $query->whereDate('valid_to', '>=', now())
                ->orWhereNull('valid_to');
        })
        ->get();
    }

    public function mount()
    {
        $applicant = Auth::user()->applicant;
        $this->appliedJobs = ApplicantJobApplied::query()->where('applicant_id', $applicant?->id)->pluck('job_vacancy_id')->toArray();
    }

    public function apply($jobId)
    {
        $applicant = Auth::user()->applicant;

        $checkAppliedJobs = ApplicantJobApplied::query()->where('applicant_id', $applicant->id)->where('job_vacancy_id', $jobId)->exists();
        if ($checkAppliedJobs) {
            $this->dispatch(
                'toast',
                type: 'error',
                message: 'Anda sudah melamar pekerjaan ini.'
            );
            return;
        }

        $checkApplieds = ApplicantJobApplied::query()->where('applicant_id', $applicant->id)->whereRelation('applicantJobAppliedSteps', 'recruitment_step_status', 'on_progress')->exists();
        if ($checkApplieds) {
            $this->dispatch(
                'toast',
                type: 'error',
                message: 'Masih ada proses lamaran pekerjaan anda yang belum selesai, anda hanya diperbolehkan mengikuti satu proses lamaran dalam satu waktu.'
            );
            return;
        }

        $applicantJobApplied = ApplicantJobApplied::create([
            'applicant_id' => $applicant->id,
            'job_vacancy_id' => $jobId,
        ]);

        ApplicantJobAppliedStep::create([
            'applicant_job_applied_id' => $applicantJobApplied->id,
            'recruitment_step_id' => 1,
            'recruitment_step_status' => 'on_progress',
            'recruiter_note' => '', 
            'reviewer_user_id' => null
        ]);

        $assessments = Assessment::query()->where('is_active', 1)->get();
        foreach($assessments as $assessment) {
            ApplicantAssessment::create([
                'applicant_job_applied_id' => $applicantJobApplied->id,
                'assessment_id' => $assessment->id,
                'response' => null
            ]);
        }
        
        $psychotests = Psychotest::query()->where('is_active', 1)->get();
        foreach($psychotests as $psychotest) {
            ApplicantPsychotest::create([
                'applicant_job_applied_id' => $applicantJobApplied->id,
                'psychotest_id' => $psychotest->id,
                'response' => null
            ]);
        }

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'Berhasil melamar pekerjaan.'
        );
    }
};
?>

<div>
    <section class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl px-4 py-8 mx-auto lg:py-12">
            <div class="grid gap-3 md:grid-cols-3">
                @forelse ($this->jobVacansies as $job)
                    <div class="mt-4 md:mt-0 flex flex-col justify-between p-6 transition-all duration-300 bg-gradient-to-br from-primary-200 via-primary-100 to-primary-50 border border-gray-200 shadow-sm rounded-2xl hover:shadow-lg hover:-translate-y-1">
                        {{-- HEADER --}}
                        <div>
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h2 class="text-xl font-bold text-primary-900 line-clamp-2">
                                        {{ $job->job_title }}
                                    </h2>
                                    <p class="mt-1 text-sm text-gray-900">
                                        {{ $job->job_type ?? 'Full Time' }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full border border-primary-100">
                                    {{$job->status}}
                                </span>
                            </div>
                            {{-- DESCRIPTION --}}
                            <div x-data="{ expanded: false }" class="mt-2">
                                <div :class="expanded ? '' : 'max-h-10 overflow-hidden relative'" class="transition-all duration-300">
                                    <div class="prose prose-xs max-w-none text-gray-950 prose-p:mb-2 prose-ul:my-2 prose-ul:list-disc prose-ul:pl-5 prose-ol:my-2 prose-ol:list-decimal prose-ol:pl-5 prose-li:mb-1 prose-strong:text-gray-950 prose-headings:text-gray-950">
                                        {!! $job->job_description !!}
                                    </div>
                                    {{-- Fade --}}
                                    <div x-show="!expanded" class="absolute bottom-0 left-0 w-full h-12 bg-gradient-to-t from-primary-50 to-transparent"></div>
                                </div>
                                {{-- Button --}}
                                <button @click="expanded = !expanded" type="button" class="mt-3 text-sm font-medium text-primary-900 hover:text-primary-600">
                                    <span x-show="!expanded">
                                        <i class="ri-arrow-down-circle-fill"></i> Selengkapnya
                                    </span>
                                    <span x-show="expanded">
                                        <i class="ri-arrow-up-circle-fill"></i> Tutup
                                    </span>
                                </button>
                            </div>
                            {{-- INFO --}}
                            <div class="grid grid-cols-2 gap-4 mt-2">
                                <div class="p-3 rounded-xl bg-gray-50">
                                    <p class="text-xs text-gray-500">
                                        Berlaku Dari
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-primary-900">
                                        {{ \Carbon\Carbon::parse($job->valid_from)->format('d M Y') }}
                                    </p>
                                </div>
                                <div class="p-3 rounded-xl bg-gray-50">
                                    <p class="text-xs text-gray-500">
                                        Berlaku Sampai
                                    </p>
                                    <p class="mt-1 text-sm font-semibold text-primary-900">
                                        {{ $job->valid_to ? \Carbon\Carbon::parse($job->valid_to)->format('d M Y') : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        {{-- FOOTER --}}
                        @if(!(auth()->user()->is_admin))
                        <div class="mt-4">
                            <button wire:click="apply({{ $job->id }})" type="submit" class="inline-flex items-center justify-center w-full px-5 py-3 text-sm font-medium transition rounded-xl bg-primary-600 hover:bg-primary-700 text-white">
                                {{ in_array($job->id, $appliedJobs) ? 'Sudah Dilamar' : 'Lamar Pekerjaan' }}
                            </button>
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="flex flex-col items-center justify-center py-20 text-center bg-white border border-dashed border-gray-300 rounded-2xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2a4 4 0 014-4h4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8L10 18"/>
                            </svg>
                            <h3 class="mt-4 text-lg font-semibold text-gray-700">
                                Belum Ada Lowongan
                            </h3>
                            <p class="mt-2 text-sm text-gray-500">
                                Saat ini belum tersedia lowongan pekerjaan aktif.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>