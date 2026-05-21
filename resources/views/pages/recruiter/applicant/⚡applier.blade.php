<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Applier;

new class extends Component
{
    #[Computed]
    public function appliers()
    {
        return Applier::paginate(10);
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
                                Nama Pelamar
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Loker Dilamar
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Dilamar Pada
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
                        @forelse ($this->appliers as $applier)
                            <tr class="bg-neutral-primary border-b border-default">
                                <th scope="row" class="px-6 py-2 font-medium text-heading whitespace-nowrap">
                                    {{ $applier->fullname }}
                                </th>
                                <td class="px-6 py-2">
                                    {{ $applier->job_title }}
                                </td>
                                <td class="px-6 py-2">
                                    {{ $applier->applied_at }}
                                </td>
                                <td class="px-6 py-2">
                                    {{ $applier->recruitment_step_status }}
                                </td>
                                <td class="px-6 py-2">
                                    <div class="flex flex-col gap-0.5">
                                        <button
                                            type="button"
                                            data-modal-target="applicant-data-modal-{{ $applier->applicant_id }}"
                                            data-modal-toggle="applicant-data-modal-{{ $applier->applicant_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-gray-600 rounded-lg hover:bg-gray-700 w-17">
                                            <i class="ri-eye-fill"></i> Profil
                                        </button>
                                        <livewire:recruiter.applicant.applicant-data-modal :applicantId="$applier->applicant_id" :key="$applier->applicant_id"/>
                                        <button
                                            type="button"
                                            data-modal-target="applicant-progress-modal-{{ $applier->applicant_job_applied_id }}"
                                            data-modal-toggle="applicant-progress-modal-{{ $applier->applicant_job_applied_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-blue-600 rounded-lg hover:bg-blue-700 w-17">
                                            <i class="ri-swap-2-fill"></i> Proses
                                        </button>
                                        <livewire:recruiter.applicant.applicant-progress-modal :applicantJobAppliedId="$applier->applicant_job_applied_id" :key="$applier->applicant_job_applied_id"/>
                                        <button
                                            type="button"
                                            data-modal-target="applicant-action-modal-{{ $applier->applicant_job_applied_step_id }}"
                                            data-modal-toggle="applicant-action-modal-{{ $applier->applicant_job_applied_step_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-green-600 rounded-lg hover:bg-green-700 w-17">
                                            <i class="ri-ball-pen-fill"></i> Tindak
                                        </button>
                                        <livewire:recruiter.applicant.applicant-action-modal :applicantJobAppliedStepId="$applier->applicant_job_applied_step_id" :key="$applier->applicant_job_applied_step_id"/>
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
                                Pelamar
                            </th>
                            <th scope="col" class="px-6 py-1 font-medium">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->appliers as $applier)
                            <tr class="bg-neutral-primary border-b border-default">
                                <td scope="row" class="px-2 py-2 flex flex-col">
                                    <span class="font-semibold text-md">{{ $applier->fullname }}</span> 
                                    <span class="text-sm">
                                        {{ $applier->job_title }}
                                        @if ($applier->recruitment_step_status == 'passed')
                                            <span class="rounded-full border border-green-200 bg-green-50 px-3 py-0.5 text-xs font-semibold text-green-700">
                                                Lolos
                                            </span>

                                        @elseif ($applier->recruitment_step_status == 'failed')
                                            <span class="rounded-full border border-red-200 bg-red-50 px-3 py-0.5 text-xs font-semibold text-red-700">
                                                Gagal
                                            </span>

                                        @elseif ($applier->recruitment_step_status == 'on_progress')
                                            <span class="rounded-full border border-yellow-200 bg-yellow-50 px-3 py-0.5 text-xs font-semibold text-yellow-700">
                                                Diproses
                                            </span>
                                        @endif
                                    </span>
                                    <span class="text-sm mt-2">Dilamar pada: {{ \Carbon\Carbon::parse($applier->applied_at)->translatedFormat('d F Y • H:i') }}</span>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="flex flex-col gap-0.5">
                                        <button
                                            type="button"
                                            data-modal-target="applicant-data-modal-{{ $applier->applicant_id }}"
                                            data-modal-toggle="applicant-data-modal-{{ $applier->applicant_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-gray-600 rounded-lg hover:bg-gray-700 w-17">
                                            <i class="ri-eye-fill"></i> Profil
                                        </button>
                                        <livewire:recruiter.applicant.applicant-data-modal :applicantId="$applier->applicant_id" :key="$applier->applicant_id"/>
                                        <button
                                            type="button"
                                            data-modal-target="applicant-progress-modal-{{ $applier->applicant_job_applied_id }}"
                                            data-modal-toggle="applicant-progress-modal-{{ $applier->applicant_job_applied_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-blue-600 rounded-lg hover:bg-blue-700 w-17">
                                            <i class="ri-swap-2-fill"></i> Proses
                                        </button>
                                        <livewire:recruiter.applicant.applicant-progress-modal :applicantJobAppliedId="$applier->applicant_job_applied_id" :key="$applier->applicant_job_applied_id"/>
                                        <button
                                            type="button"
                                            data-modal-target="applicant-action-modal-{{ $applier->applicant_job_applied_step_id }}"
                                            data-modal-toggle="applicant-action-modal-{{ $applier->applicant_job_applied_step_id }}"
                                            class="px-1 py-0.5 text-xs text-white bg-green-600 rounded-lg hover:bg-green-700 w-17">
                                            <i class="ri-ball-pen-fill"></i> Tindak
                                        </button>
                                        <livewire:recruiter.applicant.applicant-action-modal :applicantJobAppliedStepId="$applier->applicant_job_applied_step_id" :key="$applier->applicant_job_applied_step_id"/>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <div>Data tidak ada</div>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>