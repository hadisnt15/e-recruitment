<?php

use Livewire\Component;
use App\Models\ApplicantPsychotest;

new class extends Component
{

    public int $applicantJobAppliedId;
    public $psychotests = [];
    
    public function mount(int $applicantJobAppliedId)
    {
        $this->psychotests = ApplicantPsychotest::with('psychotest.choices')  
            ->where('applicant_job_applied_id', $applicantJobAppliedId)
            ->get()
            ->toArray();
    }
    
    public function save()
    {
        foreach ($this->psychotests as $item) {

            ApplicantPsychotest::where('id', $item['id'])
                ->update([
                    'response' => $item['response'] ?? null,
                ]);
        }

        $this->dispatch(
            'toast',
            type: 'success',
            message: 'Jawaban psychotest berhasil disimpan.'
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
        @forelse ($this->psychotests as $index => $item)
            <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-2xl">
                {{-- QUESTION --}}
                <div class="mb-5">
                    <div class="flex items-start gap-3">
                        <div class="flex items-center justify-center w-8 h-8 text-sm font-semibold border-r border-primary-700 rounded-full shrink-0">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900">
                                {{ $item['psychotest']['question'] }}
                            </h2>
                        </div>
                    </div>
                </div>
                {{-- CHOICES --}}
                <div class="space-y-1">
                    {{ $item['response'] }}
                    @foreach ($item['psychotest']['choices'] as $choice)
                        <label class="flex items-start gap-2 p-1 transition border border-gray-200 cursor-pointer rounded-xl hover:border-primary-400 hover:bg-primary-50">
                            <input type="radio" wire:model="psychotests.{{ $index }}.response" value="{{ $choice['choice'] }}" @checked($item['response'] == $choice['choice']) class="w-4 h-4 mt-1 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <div>
                                <div class="font-medium text-sm text-gray-900 uppercase">
                                    {{ $choice['choice'] }} <span class="ms-2 text-md text-gray-600">{{ $choice['description'] }}</span>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="p-10 text-center bg-white border border-gray-200 rounded-2xl">
                <p class="text-gray-500">
                    Data psychotest tidak tersedia.
                </p>
            </div>
        @endforelse
    </div>
    {{-- ACTION --}}
    @if (count($this->psychotests) > 0)
        <div class="mt-4">
            <button wire:click="save" type="button" class="px-6 py-3 font-medium transition rounded-xl text-white bg-primary-500 hover:bg-primary-700">
                Simpan Jawaban
            </button>
        </div>
    @endif
</div>