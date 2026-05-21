<?php

use Livewire\Component;
use App\Models\JobVacancy;

new class extends Component
{
    public $appliedJobId;
    public $jobTitle;
    public $jobDescription;
    public $validFrom;
    public $validTo;
    public $status;

    public function mount()
    {
        $job = JobVacancy::findOrFail($this->appliedJobId);
        $this->jobTitle = $job->job_title;
        $this->jobDescription = $job->job_description;
        $this->validFrom = $job->valid_from;
        $this->validTo = $job->valid_to;
        $this->status = $job->status;
    }
};
?>

<div>
    <div id="job-vacancy-data-modal-{{ $appliedJobId }}" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-50 hidden bg-black/50">
        <div class="flex items-center justify-center w-full h-full p-4">
            <div class="w-full max-w-7xl bg-white shadow-xl rounded-2xl h-[90vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200 shrink-0">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $this->jobTitle }}</h2>
                        <div class="mt-1 flex items-center gap-2 text-sm text-gray-500">
                            <span>Full Time</span>
                            <span class="h-1 w-1 rounded-full bg-gray-300"></span>
                            <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                {{ $this->status }}
                            </span>
                        </div>
                    </div>
                    <button type="button" data-modal-hide="job-vacancy-data-modal-{{ $appliedJobId }}" class="flex items-center justify-center w-10 h-10 text-gray-400 transition rounded-lg hover:bg-gray-100 hover:text-gray-700">
                        ✕
                    </button>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-6 p-6">
                    <div class="p-3 rounded-xl bg-gray-50">
                        <p class="text-xs text-gray-500">
                            Berlaku Dari
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ \Carbon\Carbon::parse($this->validFrom)->format('d M Y') }}
                        </p>
                    </div>
                    <div class="p-3 rounded-xl bg-gray-50">
                        <p class="text-xs text-gray-500">
                            Berlaku Sampai
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-900">
                            {{ $this->validTo ? \Carbon\Carbon::parse($this->validTo)->format('d M Y') : '-' }}
                        </p>
                    </div>
                </div>
                <div class="mt-4 p-6">
                    <p class="text-sm leading-relaxed text-gray-600 line-clamp-4">
                        {!! $this->jobDescription !!}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>