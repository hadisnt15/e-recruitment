<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <section class="bg-gray-50">
        <div class="flex flex-col items-center justify-center px-6 py-8 mx-auto">
            <div class="w-full bg-white rounded-lg shadow md:mt-0 sm:max-w-md xl:p-0">
                <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
                    <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl">
                        Daftarkan Akun
                    </h1>
                    <livewire:register.register-form />
                </div>
            </div>
        </div>
    </section>
</div>