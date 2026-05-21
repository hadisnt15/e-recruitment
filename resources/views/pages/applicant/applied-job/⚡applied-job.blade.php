<?php

use Livewire\Component;
use App\Models\Applier;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

new class extends Component
{
    use WithPagination;

    #[Computed]
    public function appliedJobs ()
    {
        $applicant = Auth::user()->applicant;
        return Applier::with([
                'applicantJobApplied.applicant','applicantJobApplied.jobVacancy','applicantJobAppliedStep.steps'
            ])
            ->where('applicant_id',$applicant->id)->paginate(10);
        
    }
};
?>

<div>
    <section class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl px-4 py-8 mx-auto lg:py-12">
            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default hidden md:block">
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                        <tr>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Lowongan Kerja
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Dilamar Pada
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Tahap Lamaran
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Status Lamaran
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->appliedJobs as $item)
                            <tr class="bg-neutral-primary border-b border-default">
                                <th scope="row" class="px-6 py-2 font-medium text-heading whitespace-nowrap">
                                    {{ $item->job_title }}
                                </th>
                                <td class="px-6 py-2">
                                    {{ \Carbon\Carbon::parse($item->applied_at)->translatedFormat('d F Y • H:i') }}
                                </td>
                                <td class="px-6 py-2">
                                    {{ $item->applicantJobAppliedStep?->steps?->step }}
                                </td>
                                <td class="px-6 py-2">
                                    @if ($item->recruitment_step_status == 'passed')
                                        <span class="rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            Lolos
                                        </span>

                                    @elseif ($item->recruitment_step_status == 'failed')
                                        <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                            Gagal
                                        </span>

                                    @elseif ($item->recruitment_step_status == 'on_progress')
                                        <span class="rounded-full border border-yellow-200 bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            Diproses
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-2">
                                    <div class="flex flex-col gap-0.5">
                                        <button
                                            type="button"
                                            data-modal-target="job-vacancy-data-modal-{{ $item->applicantJobApplied?->jobVacancy?->id }}"
                                            data-modal-toggle="job-vacancy-data-modal-{{ $item->applicantJobApplied?->jobVacancy?->id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-gray-600 rounded-lg hover:bg-gray-700 w-17">
                                            <i class="ri-eye-fill"></i> Loker
                                        </button>
                                        <livewire:applicant.applied-job.job-vacancy-data-modal :appliedJobId="$item->applicantJobApplied?->jobVacancy?->id" :key="$item->applicantJobApplied?->jobVacancy?->id"/>
                                        <button
                                            type="button"
                                            data-modal-target="applied-job-progress-modal-{{ $item->applicant_job_applied_id }}"
                                            data-modal-toggle="applied-job-progress-modal-{{ $item->applicant_job_applied_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-blue-600 rounded-lg hover:bg-blue-700 w-17">
                                            <i class="ri-swap-2-fill"></i> Proses
                                        </button>
                                        <livewire:applicant.applied-job.applied-job-progress-modal :applicantJobAppliedId="$item->applicant_job_applied_id" :key="$item->applicant_job_applied_id"/>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <div>Data tidak ada</div>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default md:hidden mt-4">
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                        <tr>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Lowongan Kerja
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->appliedJobs as $item)
                            <tr class="bg-neutral-primary border-b border-default">
                                <td scope="row" class="px-2 py-2 flex flex-col">
                                    <span class="font-semibold text-md">{{ $item->job_title }}</span> 
                                    <span class="text-sm">
                                        Tahap: {{ $item->applicantJobAppliedStep?->steps?->step }}
                                        @if ($item->recruitment_step_status == 'passed')
                                            <span class="rounded-full border border-green-200 bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Lolos
                                            </span>

                                        @elseif ($item->recruitment_step_status == 'failed')
                                            <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                                Gagal
                                            </span>

                                        @elseif ($item->recruitment_step_status == 'on_progress')
                                            <span class="rounded-full border border-yellow-200 bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                                Diproses
                                            </span>
                                        @endif
                                    </span>
                                    <span class="text-sm mt-2">Dilamar pada: {{ \Carbon\Carbon::parse($item->applied_at)->translatedFormat('d F Y • H:i') }}</span>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="flex flex-col gap-0.5">
                                        <button
                                            type="button"
                                            data-modal-target="job-vacancy-data-modal-{{ $item->applicantJobApplied?->jobVacancy?->id }}"
                                            data-modal-toggle="job-vacancy-data-modal-{{ $item->applicantJobApplied?->jobVacancy?->id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-gray-600 rounded-lg hover:bg-gray-700 w-17">
                                            <i class="ri-eye-fill"></i> Loker
                                        </button>
                                        <livewire:applicant.applied-job.job-vacancy-data-modal :appliedJobId="$item->applicantJobApplied?->jobVacancy?->id" :key="$item->applicantJobApplied?->jobVacancy?->id"/>
                                        <button
                                            type="button"
                                            data-modal-target="applied-job-progress-modal-{{ $item->applicant_job_applied_id }}"
                                            data-modal-toggle="applied-job-progress-modal-{{ $item->applicant_job_applied_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-blue-600 rounded-lg hover:bg-blue-700 w-17">
                                            <i class="ri-swap-2-fill"></i> Proses
                                        </button>
                                        <livewire:applicant.applied-job.applied-job-progress-modal :applicantJobAppliedId="$item->applicant_job_applied_id" :key="$item->applicant_job_applied_id"/>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <div>Data tidak ada</div>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $this->appliedJobs->links() }}
            </div>
        </div>
    </section>
</div>