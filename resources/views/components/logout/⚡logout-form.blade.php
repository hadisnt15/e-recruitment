<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect('/');
    }
};
?>

<div>
    <button wire:click="logout" type="button" class="w-full text-left px-4 py-2 text-sm md:text-gray-700 md:hover:bg-gray-100 text-white hover:bg-primary-900">
        Keluar
    </button>
</div>