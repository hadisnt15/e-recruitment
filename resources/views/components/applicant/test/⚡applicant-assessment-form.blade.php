<?php

use Livewire\Component;
use App\Models\ApplicantAssessment;

new class extends Component
{

    public int $applicantJobAppliedId;
    public $assessments = [];
    
    public function mount(int $applicantJobAppliedId)
    {
        $this->assessments = ApplicantAssessment::with('assessment')
            ->where('applicant_job_applied_id', $applicantJobAppliedId)
            ->get()
            ->toArray();
    }
    
    public function save()
    {
        foreach ($this->assessments as $item) {
            ApplicantAssessment::where('id', $item['id'])
                ->update([
                    'response' => $item['response'] ?? null,
                ]);
        }

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'Jawaban assessment berhasil disimpan.'
        );

        return $this->redirect(
            route('applicant.appliedJob'),
            navigate: true
        );
    }
};
?>

<div>
    {{-- QUESTIONS --}}
    <div class="space-y-2">
        @forelse ($this->assessments as $index => $item)
            <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-2xl">
                {{-- QUESTION --}}
                <div class="mb-5">
                    <div class="flex items-start gap-3">
                        <div class="flex items-center justify-center w-8 h-8 text-sm font-semibold border-r border-primary-700 rounded-full shrink-0">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                {{ $item['assessment']['question'] }}
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="space-y-1">
                    {{-- {{ $item['response'] }} --}}
                    <textarea wire:model="assessments.{{ $index }}.response" rows="2" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full p-3.5 shadow-xs placeholder:text-body" placeholder="Jawaban anda..."></textarea>
                </div>
            </div>
        @empty
            <div class="p-10 text-center bg-white border border-gray-200 rounded-2xl">
                <p class="text-gray-500">
                    Data assessment tidak tersedia.
                </p>
            </div>
        @endforelse
    </div>
    {{-- ACTION --}}
    @if (count($this->assessments) > 0)
        <div class="mt-4">
            <button wire:click="save" type="button" class="px-6 py-3 font-medium transition rounded-xl text-white bg-primary-500 hover:bg-primary-700">
                Simpan Jawaban
            </button>
        </div>
    @endif
</div>