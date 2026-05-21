<header class="antialiased fixed top-0 left-0 w-full z-50">
    <nav class="bg-primary-700 border-b border-gray-200 px-4 py-3 fixed left-0 right-0 top-0 z-50" x-data="{ isOpen: false }">
        <div class="max-w-7xl mx-auto">
            <div class="hidden md:block">
                <div class="flex flex-wrap justify-between items-center">
                    <div class="flex flex-col leading-tight">    
                        <span class="text-xs font-medium tracking-wide text-primary-50">e-Recruitment</span>
                        <span class="text-lg md:text-2xl font-bold text-white -mt-2">Corazon Corp</span>
                    </div>
                    <div class="flex justify-center space-x-1">
                        @auth
                            <a href="{{ route('home') }}" class="{{ Route::is('home', 'home.*') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} px-3 py-2 rounded-md text-sm font-medium">
                                <i class="ri-apps-2-fill"></i> Beranda
                            </a>
                            <a href="{{ route('job') }}" class="{{ Route::is('job', 'job.*') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} px-3 py-2 rounded-md text-sm font-medium">
                                <i class="ri-computer-fill"></i> Lowongan Kerja
                            </a>
                            <a href="" class="text-white hover:bg-primary-900 px-3 py-2 rounded-md text-sm font-medium">
                                <i class="ri-megaphone-fill"></i> Pengumuman
                            </a>
                            <a href="" class="text-white hover:bg-primary-900 px-3 py-2 rounded-md text-sm font-medium">
                                <i class="ri-customer-service-fill"></i> Bantuan
                            </a>
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('applier') }}" class="{{ Route::is('applier', 'applier.*') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} px-3 py-2 rounded-md text-sm font-medium">
                                    <i class="ri-user-2-fill"></i> Pelamar
                                </a>
                            @endif
                        @endauth
                    </div>
                    <div class="flex justify-end items-center space-x-3">
                        @auth
                            <span class="text-sm text-white">{{ auth()->user()->name }}</span>
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open"
                                    class="flex items-center rounded-full bg-primary-500 p-1 focus:outline-none focus:ring-2 focus:ring-white">
                                    <img class="w-8 h-8 rounded-full"
                                        src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : asset('profile-default.png') }}"
                                        alt="Profile" />
                                </button>
                                <div x-show="open" @click.outside="open = false" 
                                    x-transition
                                    class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-50">
                                    <a href="{{ route('applicant.profile') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                                    <a href="{{ route('applicant.profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profil</a>
                                    <a href="{{ route('applicant.appliedJob') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Lamaran Saya</a>
                                    <livewire:logout.logout-form />
                                    {{-- <a href="{{ route('password.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Ubah Kata Sandi</a> --}}
                                </div>
                            </div>
                        @else
                            <span class="text-sm text-white">Anda Belum Login</span>
                        @endauth
                    </div>
                </div>
            </div>
            <!-- Mobile Navbar -->
            <div class="md:hidden flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <div class="flex flex-col leading-tight">    
                        <span class="text-xs font-medium tracking-wide text-primary-50">e-Recruitment</span>
                        <span class="text-lg md:text-2xl font-bold text-white -mt-2">Corazon Corp</span>
                    </div>
                </div>
                <button @click="isOpen = !isOpen" class="p-2 bg-primary-500 rounded-md text-white focus:ring-2 focus:ring-white">
                    <svg x-show="!isOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="isOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <!-- Mobile Dropdown -->
            <div x-show="isOpen" x-transition class="md:hidden bg-primary-600 space-y-1 p-2 rounded-b-lg">
                @auth
                    <a href="{{ route('home') }}" class="{{ Route::is('home', 'home.*') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} block px-4 py-2 text-sm font-medium">
                        <i class="ri-apps-2-fill"></i> Beranda
                    </a>
                    <a href="{{ route('job') }}" class="{{ Route::is('job', 'job.*') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} block px-4 py-2 text-sm font-medium">
                        <i class="ri-computer-fill"></i> Lowongan Kerja
                    </a>
                    <a href="" class=" text-white hover:bg-primary-900 block px-4 py-2 text-sm font-medium">
                        <i class="ri-megaphone-fill"></i> Pengumuman
                    </a>
                    <a href="" class=" text-white hover:bg-primary-900 block px-4 py-2 text-sm font-medium">
                        <i class="ri-customer-service-fill"></i> Bantuan
                    </a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('applier') }}" class="{{ Route::is('applier', 'applier.*') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} block px-4 py-2 text-sm font-medium">
                            <i class="ri-user-2-fill"></i> Pelamar
                        </a>
                    @endif
                    <hr class="border-primary-950 my-2">
                    <div class="text-sm text-primary-50 px-2">
                        <div class="flex items-center space-x-2">
                            <img src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : asset('profile-default.png') }}" class="w-8 h-8 rounded-full" alt="Profile">
                            <span>{{ auth()->user()->name }}</span>
                        </div>
                        <div class="mt-2 space-y-1">
                            <a href="{{ route('applicant.profile') }}" class="{{ Route::is('applicant.profile') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} block px-4 py-2 text-sm">Profil Saya</a>
                            <a href="{{ route('applicant.profile.edit') }}" class="{{ Route::is('applicant.profile.edit') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} block px-4 py-2 text-sm">Edit Profil</a>
                            <a href="" class="{{ Route::is('applicant.profile') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} block px-4 py-2 text-sm">Perbarui Password</a>
                            <a href="{{ route('applicant.appliedJob') }}" class="{{ Route::is('applicant.appliedJob') ? 'bg-primary-500 text-primary-50' : 'text-white hover:bg-primary-900' }} block px-4 py-2 text-sm">Lamaran Saya</a>
                            <livewire:logout.logout-form />
                        </div>
                    </div>
                @else
                    <div class="px-3 py-2 text-sm">Anda Belum Login</div>
                @endauth
            </div>
        </div>
    </nav>
</header>