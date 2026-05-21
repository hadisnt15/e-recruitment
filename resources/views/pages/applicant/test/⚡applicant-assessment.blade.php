<?php

use Livewire\Component;
use App\Models\ApplicantJobApplied;

new class extends Component
{
    public int $applicantJobAppliedId;

    public function mount(int $applicantJobAppliedId)
    {
        $this->applicantJobApplied = ApplicantJobApplied::query()
            ->where('id', $applicantJobAppliedId)
            ->whereHas('applicant', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->firstOrFail();
    }
};

?>

<div>
    <section class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl px-4 py-8 mx-auto lg:py-12">
            {{-- HEADER --}}
            <div class="mb-4">
                <h1 class="text-2xl font-bold text-gray-900">Tahap Assessment</h1>
                <p class="mt-1 text-sm text-gray-500">Jawab seluruh pertanyaan dengan jelas dan sesuai dengan pengalaman serta pandangan diri Anda sendiri.</p>
            </div>
            <div>
                <livewire:applicant.test.applicant-assessment-form :applicantJobAppliedId="$this->applicantJobAppliedId" :key="$this->applicantJobAppliedId"/>
            </div>
            
        </div>
    </section>
</div>