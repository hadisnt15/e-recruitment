<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <section class="bg-gray-50 min-h-screen">
        <div class="max-w-7xl px-4 py-8 mx-auto lg:py-12">

            <section class="bg-neutral-primary bg-[url('https://flowbite.s3.amazonaws.com/docs/jumbotron/hero-pattern-dark.svg')]">
                <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16 z-10 relative">
                    <div class="w-auto inline-flex items-center p-1 pe-2 mb-4 text-sm text-fg-brand-strong rounded-full bg-brand-softer border border-brand-subtle" role="alert">
                        {{-- <span class="bg-brand-soft text-fg-brand-strong py-0.5 px-2 rounded-full">New</span> --}}
                        <div data-aos="fade-up" class="ms-2 text-xs md:text-sm">
                            Bersiaplah! <span class="font-bold">TheCorazons Generation</span> starts here.
                        </div>
                        {{-- <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg> --}}
                    </div>
                    <h1 data-aos="fade-up" class="mb-6 text-4xl font-bold tracking-tighter text-heading md:text-5xl lg:text-6xl text-primary-50 md:hidden block">Membangun Masa Depan Bersama Talenta Terbaik</h1>
                    <h1 data-aos="fade-up" class="mb-6 text-4xl font-bold tracking-tighter text-heading md:text-5xl lg:text-6xl text-primary-50 hidden md:block">Membangun Masa Depan <br> Bersama Talenta Terbaik</h1>
                    <p data-aos="fade-up" class="mb-8 text-base font-normal text-primary-50 md:text-xl">Bergabunglah bersama lingkungan kerja kolaboratif yang mendukung pengembangan karier, inovasi, dan pertumbuhan profesional.</p>
                    <div data-aos="fade-up" class="flex flex-wrap items-center justify-center gap-4 mt-8">
                        <a href="#" class="px-8 py-4 text-white transition shadow-lg rounded-2xl bg-primary-500 hover:bg-primary-700 font-semibold">Cari Lowongan</a>
                        <a href="#" class="px-8 py-4 transition border rounded-2xl border-primary-300 text-primary-50 hover:text-primary-600 hover:bg-primary-50 font-semibold">Tentang Kami</a>
                    </div>
                </div>
                <div class="bg-gradient-to-b from-blue-50 to-transparent dark:from-blue-900 w-full h-full absolute top-0 left-0 z-0"></div>
            </section>

            <section>
                <div class="grid grid-cols-2 gap-4 mt-16 md:grid-cols-4 auto-rows-[220px]">
                    {{-- LARGE --}}
                    <div data-aos="zoom-in"class="relative overflow-hidden group rounded-3xl md:col-span-2 md:row-span-2">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1400&auto=format&fit=crop" alt="" class="object-cover w-full h-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-6">
                            <h3 class="text-2xl font-bold text-white">
                                Collaborative
                            </h3>
                        </div>
                    </div>

                    {{-- IMAGE --}}
                    <div data-aos="fade-up" data-aos-delay="100" class="relative overflow-hidden group rounded-3xl">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop" alt="" class="object-cover w-full h-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-6">
                            <h3 class="text-2xl font-bold text-white">
                                Supportive
                            </h3>
                        </div>
                    </div>
                    {{-- IMAGE --}}
                    <div data-aos="fade-up" data-aos-delay="200" class="relative overflow-hidden group rounded-3xl">
                        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1200&auto=format&fit=crop" alt="" class="object-cover w-full h-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-6">
                            <h3 class="text-2xl font-bold text-white">
                                Educative
                            </h3>
                        </div>
                    </div>

                    {{-- WIDE --}}
                    <div data-aos="fade-up" data-aos-delay="300" class="relative overflow-hidden group rounded-3xl md:col-span-2">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1400&auto=format&fit=crop" alt="" class="object-cover w-full h-full transition duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-6">
                            <h3 class="text-2xl font-bold text-white">
                                Adaptive
                            </h3>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white">
                <div class="max-w-7xl px-4 py-20 mx-auto">
                    <div class="grid items-start gap-16 lg:grid-cols-2">
                        {{-- LEFT --}}
                        <div>
                            <span data-aos="fade-left" class="inline-flex items-center px-4 py-1.5 text-sm font-medium rounded-full bg-primary-50 text-primary-600">
                                TheCorazons Generation — New Horizons.
                            </span>
                            <h2 data-aos="fade-left" class="mt-2 text-5xl font-black leading-tight tracking-tight text-gray-900 md:text-6xl">
                                Berkarya dan <br> Bertumbuh <br>Bersama.
                            </h2>
                            <div class="mt-2 space-y-2 text-lg leading-relaxed text-gray-600">
                                <p data-aos="fade-left">
                                    Corazon Corp menghadirkan lingkungan kerja modern yang mendukung kreativitas,
                                    kolaborasi, dan pengembangan profesional untuk setiap individu.
                                </p>
                                <p data-aos="fade-left">
                                    Kami percaya bahwa talenta terbaik tumbuh melalui budaya kerja yang sehat,
                                    kesempatan belajar yang luas, dan tantangan yang mendorong inovasi.
                                </p>
                                <p data-aos="fade-left">
                                    Bersama Corazon Corp, jadilah bagian dari generasi baru yang siap menciptakan
                                    dampak dan membuka peluang tanpa batas.
                                </p>
                            </div>
                        </div>

                        {{-- RIGHT --}}
                        <div class="space-y-10">
                            {{-- ITEM --}}
                            <div data-aos="fade-right" class="flex gap-5">
                                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-primary-50 shrink-0">
                                    <i class="text-2xl ri-lightbulb-flash-line text-primary-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-3xl font-bold text-gray-900">
                                        Belajar dan Berkembang
                                    </h3>
                                    <p class="mt-3 text-lg leading-relaxed text-gray-600">
                                        Dapatkan kesempatan untuk terus berkembang melalui pengalaman,
                                        kolaborasi, dan budaya kerja yang mendukung pertumbuhan karier.
                                    </p>
                                </div>
                            </div>

                            {{-- ITEM --}}
                            <div data-aos="fade-right" class="flex gap-5">
                                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-primary-50 shrink-0">
                                    <i class="text-2xl ri-rocket-2-line text-primary-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-3xl font-bold text-gray-900">
                                        Lingkungan yang Dinamis
                                    </h3>
                                    <p class="mt-3 text-lg leading-relaxed text-gray-600">
                                        Bangun potensi terbaikmu dalam lingkungan kerja yang adaptif,
                                        inovatif, dan penuh semangat kolaborasi.
                                    </p>
                                </div>
                            </div>
                            {{-- ITEM --}}
                            <div data-aos="fade-right" class="flex gap-5">
                                <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-primary-50 shrink-0">
                                    <i class="text-2xl ri-global-line text-primary-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-3xl font-bold text-gray-900">
                                        Memberi Dampak Nyata
                                    </h3>
                                    <p class="mt-3 text-lg leading-relaxed text-gray-600">
                                        Bersama Corazon Corp, setiap kontribusi menjadi bagian dari
                                        perjalanan untuk menciptakan perubahan yang lebih baik.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-gray-50">
                <div class="max-w-7xl px-4 py-20 mx-auto">
                    {{-- HEADER --}}
                    <div data-aos="fade-down" class="max-w-5xl mx-auto text-center">
                        <span class="inline-flex items-center px-4 py-1.5 text-sm font-medium rounded-full bg-primary-50 text-primary-600">
                            TheCorazons Generation — New Horizons.
                        </span>
                        <h2 class="mt-5 text-4xl font-black tracking-tight text-gray-900 md:text-6xl">
                            10 Sikap
                            <span class="text-primary-600">TheCorazons</span>
                        </h2>
                        <p class="mt-6 text-lg leading-relaxed text-gray-600">
                            Kami percaya bahwa lingkungan kerja yang hebat dibangun oleh individu
                            yang bertumbuh bersama, berintegritas, dan mampu memberikan dampak positif
                            melalui kolaborasi serta inovasi.
                        </p>
                    </div>
                    {{-- GRID --}}
                    <div class="grid gap-5 mt-14 md:grid-cols-2">
                        {{-- ITEM --}}
                        <div data-aos="fade-down-right" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-shield-check-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Menjunjung tinggi integritas, kejujuran, dan tanggung jawab.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-left" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-team-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Mengutamakan kolaborasi dan saling menghargai dalam bekerja.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-right" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-lightbulb-flash-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Berani berinovasi dan terbuka terhadap ide baru.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-left" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-line-chart-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Selalu berkembang dan terus belajar untuk menjadi lebih baik.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-right" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-customer-service-2-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Memberikan pelayanan terbaik dengan profesionalisme tinggi.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-left" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-focus-3-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Fokus pada tujuan dan hasil dengan disiplin kerja yang kuat.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-right" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-heart-3-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Peduli terhadap sesama dan menciptakan lingkungan kerja positif.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-left" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-rocket-2-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Adaptif menghadapi perubahan dan tantangan masa depan.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-right" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-global-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Memberikan dampak nyata melalui kontribusi yang bermakna.
                            </p>
                        </div>
                        {{-- ITEM --}}
                        <div data-aos="fade-down-left" class="flex gap-4 p-6 transition bg-white border border-gray-100 shadow-sm rounded-2xl hover:shadow-md">
                            <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-primary-50 shrink-0">
                                <i class="text-2xl ri-award-line text-primary-600"></i>
                            </div>
                            <p class="text-lg font-medium leading-relaxed text-gray-700">
                                Menjadi pribadi yang profesional, inspiratif, dan dapat dipercaya.
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>
</div>