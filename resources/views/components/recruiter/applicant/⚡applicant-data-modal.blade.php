<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Applicant;

new class extends Component
{
    public $applicantId;

    public $fullname;
    public $nickname;
    public $national_id;
    public $birth_place;
    public $birth_date;
    public $gender;
    public $address;
    public $phone;
    public $file;
    public $email;

    public function mount()
    {
        $applicant = Applicant::with('user')->find($this->applicantId);

        $this->fullname = $applicant->fullname;
        $this->nickname = $applicant->nickname;
        $this->national_id = $applicant->national_id;
        $this->birth_place = $applicant->birth_place;
        $this->birth_date = $applicant->birth_date;
        $this->gender = $applicant->gender;
        $this->address = $applicant->address;
        $this->phone = $applicant->phone;
        $this->file = $applicant->file;
        $this->email = $applicant->user->email;
    }
};
?>

<div>
    <div id="applicant-data-modal-{{ $applicantId }}" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-50 hidden bg-black/50">
        <div class="flex items-center justify-center w-full h-full p-4">
            <div class="w-full max-w-7xl bg-white shadow-xl rounded-2xl h-[90vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200 shrink-0">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Data Pelamar</h2>
                        <p class="mt-1 text-sm text-gray-500">Informasi profil pelamar dan dokumen CV</p>
                    </div>
                    <button type="button" data-modal-hide="applicant-data-modal-{{ $applicantId }}" class="flex items-center justify-center w-10 h-10 text-gray-400 transition rounded-lg hover:bg-gray-100 hover:text-gray-700">
                        ✕
                    </button>
                </div>
                <div class="grid grid-cols-1 gap-6 p-4 overflow-y-auto lg:grid-cols-2 md:p-6 lg:flex-1 lg:overflow-hidden">
                    <div class="md:p-6 p-4 border border-gray-200 rounded-2xl bg-gray-50 lg:overflow-y-auto">
                        <h3 class="pb-4 mb-6 text-lg font-semibold text-gray-900 border-b">Data Profil</h3>
                        <div class="space-y-5">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Email</label>
                                <p class="mt-1 text-gray-900 break-words">{{ $email ?: '-' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Nama Lengkap</label>
                                <p class="mt-1 text-gray-900">{{ $fullname ?: '-' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Nama Panggilan</label>
                                <p class="mt-1 text-gray-900">{{ $nickname ?: '-' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">NIK</label>
                                <p class="mt-1 text-gray-900">{{ $national_id ?: '-' }}</p>
                            </div>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Tempat Lahir</label>
                                    <p class="mt-1 text-gray-900">{{ $birth_place ?: '-' }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Tanggal Lahir</label>
                                    <p class="mt-1 text-gray-900">{{ $birth_date ?: '-' }}</p>
                                </div>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Jenis Kelamin</label>
                                <p class="mt-1 text-gray-900">{{ $gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Telepon</label>
                                <p class="mt-1 text-gray-900">{{ $phone ?: '-' }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Alamat</label>
                                <p class="mt-1 leading-relaxed text-gray-900 break-words">{{ $address ?: '-' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="md:p-6 p-4 border border-gray-200 rounded-2xl bg-gray-50 lg:overflow-y-auto">
                        <div class="flex items-center justify-between pb-4 mb-6 border-b">
                            <h3 class="text-lg font-semibold text-gray-900">
                                Dokumen CV
                            </h3>
                            @if ($file)
                                <a href="{{ asset('storage/' . $file) }}" target="_blank" class="text-sm font-medium text-primary-600 hover:underline">
                                    Download CV
                                </a>
                            @endif
                        </div>
                        @if ($file)
                            <div class="overflow-hidden bg-white border rounded-xl h-full">
                                <embed src="{{ asset('storage/' . $file) }}" type="application/pdf" class="w-full h-full">
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center bg-white border-2 border-dashed border-gray-300 rounded-xl h-[400px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-14 h-14 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 16v-8m0 0l-3 3m3-3l3 3m6 5a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h4l2-2h2l2 2h4a2 2 0 012 2v10z"/>
                                </svg>
                                <p class="mt-4 text-sm text-gray-500">
                                    Belum ada dokumen CV diupload
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>