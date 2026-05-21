<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    use WithFileUploads;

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
        $this->email = Auth::user()->email;
    }

    protected function rules()
    {
        return [
            'fullname' => 'required',
            'nickname' => 'nullable',
            // 'national_id' => 'required',
            'birth_place' => 'required',
            'birth_date' => 'required|date',
            'gender' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'file' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ];
    }

    public function save()
    {
        $this->validate();

        $applicant = Auth::user()->applicant;

        if ($this->file) {

            $path = $this->file->store('cv', 'public');

            $applicant->file = $path;
        }

        $applicant->update([
            'fullname' => $this->fullname,
            'nickname' => $this->nickname,
            'national_id' => $this->national_id,
            'birth_place' => $this->birth_place,
            'birth_date' => $this->birth_date,
            'gender' => $this->gender,
            'address' => $this->address,
            'phone' => $this->phone,
            'file' => $applicant->file,
        ]);

        // session()->flash('success', 'Profile berhasil diperbarui.');
        $this->dispatch('toast', type: 'success', message: 'Profile berhasil diperbarui.');
    }
};
?>

<div>
    <form wire:submit="save" class="space-y-4 md:space-y-6">
        <div class="grid gap-4 mb-4 sm:grid-cols-2 sm:gap-6 sm:mb-5">
            <div class="sm:col-span-2">
                <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Email</label>
                <input type="email" wire:model="email" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Type product name" disabled>
                @error('email')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="w-full">
                <label for="fullname" class="block mb-2 text-sm font-medium text-gray-900">Nama Lengkap</label>
                <input type="text" wire:model="fullname" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Nama Lengkap" required="">
                @error('fullname')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="w-full">
                <label for="nickname" class="block mb-2 text-sm font-medium text-gray-900">Nama Panggilan</label>
                <input type="text" wire:model="nickname" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Nama Panggilan" required="">
                @error('nickname')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="w-full">
                <label for="phone" class="block mb-2 text-sm font-medium text-gray-900">Telepon</label>
                <input type="text" wire:model="phone" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Telepon" required="">
                @error('phone')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div>
                <label for="gender" class="block mb-2 text-sm font-medium text-gray-900">Jenis Kelamin</label>
                <select wire:model="gender" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
                @error('gender')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="w-full">
                <label for="birth_place" class="block mb-2 text-sm font-medium text-gray-900">Tempat Lahir</label>
                <input type="text" wire:model="birth_place" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="Tempat Lahir" required="">
                @error('birth_place')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="w-full">
                <label for="birth_date" class="block mb-2 text-sm font-medium text-gray-900">Tanggal Lahir</label>
                <input type="date" wire:model="birth_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" required="">
                @error('birth_date')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="address" class="block mb-2 text-sm font-medium text-gray-900">Alamat</label>
                <textarea wire:model="address" rows="8" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-primary-500 focus:border-primary-500" placeholder="Alamat"></textarea>
                @error('address')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block mb-2 text-sm font-medium text-gray-900">
                    Unggah Dokumen / CV
                </label>
                <input
                    type="file"
                    wire:model="file"
                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 cursor-pointer
                    focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                    file:mr-4
                    file:py-2
                    file:px-4
                    file:rounded-lg
                    file:border-0
                    file:text-sm
                    file:font-medium
                    file:bg-blue-50
                    file:text-blue-700
                    hover:file:bg-blue-100"
                >
                @error('file')
                    <span class="text-sm text-red-500">
                        {{ $message }}
                    </span>
                @enderror
                {{-- FILE BARU --}}
                @if ($file)
                    <div class="mt-4 flex items-center gap-4 p-4 border border-blue-200 rounded-lg bg-blue-50">
                        {{-- THUMBNAIL --}}
                        <div class="w-16 h-16 flex items-center justify-center rounded-lg bg-white border">
                            @if (in_array($file->getClientOriginalExtension(), ['jpg', 'jpeg', 'png']))
                                <img src="{{ $file->temporaryUrl() }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7V3h10v4m-9 4h8m-8 4h5m-9 5h14a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v13a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>

                        {{-- INFO FILE --}}
                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                {{ $file->getClientOriginalName() }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ round($file->getSize() / 1024, 2) }} KB
                            </p>
                        </div>
                    </div>
                {{-- FILE LAMA --}}
                @elseif (Auth::user()->applicant?->file)
                    <div class="mt-4 flex items-center gap-4 p-4 border border-gray-200 rounded-lg bg-gray-50">
                        {{-- THUMBNAIL --}}
                        <div class="w-16 h-16 flex items-center justify-center rounded-lg bg-white border">
                            @if (Str::endsWith(Auth::user()->applicant->file, ['jpg', 'jpeg', 'png']))
                                <img src="{{ asset('storage/' . Auth::user()->applicant->file) }}" class="w-full h-full object-cover rounded-lg">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7V3h10v4m-9 4h8m-8 4h5m-9 5h14a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v13a2 2 0 002 2z" />
                                </svg>
                            @endif
                        </div>
                        {{-- INFO --}}
                        <div>
                            <p class="text-sm font-medium text-gray-800">
                                Current Document
                            </p>
                            <a href="{{ asset('storage/' . Auth::user()->applicant->file) }}" target="_blank" class="text-sm text-blue-600 hover:underline">
                                Lihat Dokumen
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <button type="submit" class="bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                Perbarui Profil
            </button>
        </div>
    </form>
</div>