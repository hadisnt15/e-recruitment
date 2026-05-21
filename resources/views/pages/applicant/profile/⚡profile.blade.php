<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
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
        $applicant = Auth::user()->applicant;

        $this->fullname = $applicant->fullname;
        $this->nickname = $applicant->nickname;
        $this->national_id = $applicant->national_id;
        $this->birth_place = $applicant->birth_place;
        $this->birth_date = $applicant->birth_date;
        $this->gender = $applicant->gender;
        $this->address = $applicant->address;
        $this->phone = $applicant->phone;
        $this->file = $applicant->file;

        $this->email = Auth::user()->email;
    }
};
?>

<div>

    <section class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl px-4 py-8 mx-auto lg:py-12">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Profil Saya
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Informasi profil applicant dan dokumen CV
                    </p>
                </div>

                <a
                    href="{{ route('applicant.profile.edit') }}"
                    class="px-4 py-2 text-sm font-medium bg-primary-600 rounded-lg hover:bg-primary-700"
                >
                    Edit Profil
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                {{-- LEFT --}}
                <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm">

                    <h3 class="pb-4 mb-6 text-lg font-semibold text-gray-900 border-b">
                        Data Profil
                    </h3>

                    <div class="space-y-5">

                        <div>
                            <label class="text-sm font-medium text-gray-500">
                                Email
                            </label>

                            <p class="mt-1 text-gray-900">
                                {{ $email ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">
                                Nama Lengkap
                            </label>

                            <p class="mt-1 text-gray-900">
                                {{ $fullname ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">
                                Nama Panggilan
                            </label>

                            <p class="mt-1 text-gray-900">
                                {{ $nickname ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">
                                NIK
                            </label>

                            <p class="mt-1 text-gray-900">
                                {{ $national_id ?: '-' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">

                            <div>
                                <label class="text-sm font-medium text-gray-500">
                                    Tempat Lahir
                                </label>

                                <p class="mt-1 text-gray-900">
                                    {{ $birth_place ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <label class="text-sm font-medium text-gray-500">
                                    Tanggal Lahir
                                </label>

                                <p class="mt-1 text-gray-900">
                                    {{ $birth_date ?: '-' }}
                                </p>
                            </div>

                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">
                                Jenis Kelamin
                            </label>

                            <p class="mt-1 text-gray-900">
                                {{ $gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">
                                Telepon
                            </label>

                            <p class="mt-1 text-gray-900">
                                {{ $phone ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-500">
                                Alamat
                            </label>

                            <p class="mt-1 leading-relaxed text-gray-900">
                                {{ $address ?: '-' }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- RIGHT --}}
                <div class="p-6 bg-white border border-gray-200 rounded-2xl shadow-sm">

                    <div class="flex items-center justify-between pb-4 mb-6 border-b">

                        <h3 class="text-lg font-semibold text-gray-900">
                            Dokumen CV
                        </h3>

                        @if ($file)
                            <a
                                href="{{ asset('storage/' . $file) }}"
                                target="_blank"
                                class="text-sm font-medium text-primary-600 hover:underline"
                            >
                                Download CV
                            </a>
                        @endif

                    </div>

                    @if ($file)

                        <div class="overflow-hidden border rounded-xl">

                            <embed
                                src="{{ asset('storage/' . $file) }}"
                                type="application/pdf"
                                class="w-full h-[800px]"
                            >

                        </div>

                    @else

                        <div class="flex flex-col items-center justify-center h-[400px] border-2 border-dashed rounded-xl">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="w-14 h-14 text-gray-300"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M12 16v-8m0 0l-3 3m3-3l3 3m6 5a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h4l2-2h2l2 2h4a2 2 0 012 2v10z"
                                />
                            </svg>

                            <p class="mt-4 text-sm text-gray-500">
                                Belum ada dokumen CV diupload
                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>
    </section>

</div>