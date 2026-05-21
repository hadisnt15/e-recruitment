<?php

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

new class extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected function rules()
    {
        return [
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
                'min:6',
            ],
        ];
    }

    public function login()
    {
        $this->validate();

        if (! Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ], $this->remember)) {

            $this->addError('email', 'Email atau password salah.');

            return;
        }

        session()->regenerate();

        return redirect('/');
    }
};
?>

<div>
    <form wire:submit="login" class="space-y-4 md:space-y-6">
        <div>
            <label for="email" class="block mb-2 text-sm font-medium text-gray-900">Your email</label>
            <input type="email" wire:model="email" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" placeholder="name@company.com" required="">
            @error('email')
                <span class="text-sm text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div>
            <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
            <input type="password" wire:model="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5" required="">
            @error('password')
                <span class="text-sm text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="flex items-center justify-between">
            <div class="flex items-start">
                <div class="flex items-center h-5">
                <input id="remember" aria-describedby="remember" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-primary-300" required="">
                </div>
                <div class="ml-3 text-sm">
                <label for="remember" class="text-gray-500">Ingat Saya</label>
                </div>
            </div>
            <a href="#" class="text-sm font-medium text-primary-600 hover:underline">Lupa Password</a>
        </div>
        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Masuk</button>
        <p class="text-sm font-light text-gray-500">
            Belum Punya Akun? <a href="{{ route('register') }}" class="font-medium text-primary-600 hover:underline">Daftar</a>
        </p>
    </form>
</div>