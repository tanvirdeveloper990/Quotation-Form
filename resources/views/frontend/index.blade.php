@extends('layouts.app')

@section('title', 'Regent Nursing Home Care')

@section('content')

    <!-- ============ HERO BANNER SLIDER ============ -->
    <section class="relative w-full overflow-hidden bg-[color:var(--color-bg-alt)]" x-data="bannerSlider()"
        x-init="init()" @mouseenter="pause()" @mouseleave="resume()">

        <div
            class="relative w-full mx-auto max-w-[1920px] h-[210px] xs:h-[300px] sm:h-auto aspect-auto sm:aspect-[1425/650]">

            <!-- Slide track -->
            <div class="flex h-full transition-transform duration-700 ease-out"
                :style="`transform: translateX(-${current * 100}%)`" @touchstart="touchStart($event)"
                @touchend="touchEnd($event)">

                <template x-for="(slide, i) in slides" :key="i">
                    <div class="relative w-full h-full shrink-0">
                        <img :src="slide.image" :alt="slide.alt"
                            class="w-full h-full object-cover object-right sm:object-center"
                            :loading="i === 0 ? 'eager' : 'lazy'">
                    </div>
                </template>
            </div>

            <!-- Prev / Next arrows -->
            <button @click="prev()" aria-label="Previous slide"
                class="hidden sm:flex absolute left-3 lg:left-6 top-1/2 -translate-y-1/2 w-8 h-8 lg:w-12 lg:h-12 items-center justify-center rounded-full bg-white/80 hover:bg-white text-[color:var(--color-primary-dark)] shadow-lg transition-all duration-200 hover:scale-105 z-10">
                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button @click="next()" aria-label="Next slide"
                class="hidden sm:flex absolute right-3 lg:right-6 top-1/2 -translate-y-1/2 w-8 h-8 lg:w-12 lg:h-12 items-center justify-center rounded-full bg-white/80 hover:bg-white text-[color:var(--color-primary-dark)] shadow-lg transition-all duration-200 hover:scale-105 z-10">
                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <!-- Dot indicators -->
            <div class="absolute bottom-2 sm:bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-1.5 sm:gap-2 z-10">
                <template x-for="(slide, i) in slides" :key="i">
                    <button @click="goTo(i)" :aria-label="`Go to slide ${i + 1}`"
                        :class="current === i ? 'w-5 sm:w-8 bg-white' : 'w-2 sm:w-2.5 bg-white/50 hover:bg-white/80'"
                        class="h-1.5 sm:h-2.5 rounded-full transition-all duration-300"></button>
                </template>
            </div>
        </div>
    </section>

    <!-- ============ ABOUT US SECTION ============ -->
    <section id="about" class="py-8 md:py-16 lg:py-16 bg-[color:var(--color-bg)] text-[color:var(--color-ink)]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

                <!-- RIGHT COLUMN ON DESKTOP / FIRST ON MOBILE: Content & Details -->
                <div class="order-1 lg:order-2 lg:col-span-7">
                    <div class="mb-4">
                        <span
                            class="text-xs sm:text-sm font-bold uppercase tracking-widest text-[color:var(--color-accent)]">
                            Welcome To
                        </span>
                        <h2
                            class="text-2xl sm:text-4xl lg:text-5xl font-extrabold font-display text-[color:var(--color-primary)] mt-1 tracking-tight">
                            REGENT NURSING HOME CARE
                        </h2>

                        <div
                            class="mt-2 text-base sm:text-lg font-semibold text-[color:var(--color-ink-soft)] flex items-center gap-2">
                            <span>WE ARE —</span>
                            <span id="typed-text" class="text-[color:var(--color-primary-dark)] font-bold"></span>
                        </div>

                        <div class="flex items-center gap-1 mt-3">
                            <span class="w-8 h-1 rounded-full bg-[color:var(--color-primary)]"></span>
                            <span class="w-2 h-1 rounded-full bg-[color:var(--color-accent)]"></span>
                        </div>
                    </div>

                    <div class="space-y-4 text-sm sm:text-base text-[color:var(--color-ink-soft)] leading-relaxed">
                        <p>
                            <strong class="text-[color:var(--color-ink)]">Regent Nursing Home Care</strong> is a premier
                            healthcare service provider dedicated to offering compassionate, professional home nursing
                            and specialized care services. We bring hospital-quality care right to the comfort of your
                            home.
                        </p>
                        <p>
                            With a highly trained team of registered nurses and certified caregivers, we maintain
                            seamless communication and trust with families across Bangladesh — delivering personalized
                            health solutions tailored to modern medical needs.
                        </p>
                    </div>

                    <!-- What We Do Grid -->
                    <div class="mt-8">
                        <h3
                            class="text-xs font-bold uppercase tracking-widest text-left text-[color:var(--color-ink-soft)] mb-4">
                            What We Do
                        </h3>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                            <!-- Service Item 1 -->
                            <div
                                class="p-3 sm:p-4 rounded-xl bg-[color:var(--color-bg-alt)] border border-[color:var(--color-border)] hover:border-[color:var(--color-primary)] transition-all duration-200 text-center group">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 rounded-full bg-[color:var(--color-primary-light)] flex items-center justify-center text-[color:var(--color-primary)] group-hover:bg-[color:var(--color-primary)] group-hover:text-white transition-colors">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-[color:var(--color-ink)]">Home Care</h4>
                            </div>

                            <!-- Service Item 2 -->
                            <div
                                class="p-3 sm:p-4 rounded-xl bg-[color:var(--color-bg-alt)] border border-[color:var(--color-border)] hover:border-[color:var(--color-primary)] transition-all duration-200 text-center group">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 rounded-full bg-[color:var(--color-primary-light)] flex items-center justify-center text-[color:var(--color-primary)] group-hover:bg-[color:var(--color-primary)] group-hover:text-white transition-colors">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-[color:var(--color-ink)]">Certified Nurses
                                </h4>
                            </div>

                            <!-- Service Item 3 -->
                            <div
                                class="p-3 sm:p-4 rounded-xl bg-[color:var(--color-bg-alt)] border border-[color:var(--color-border)] hover:border-[color:var(--color-primary)] transition-all duration-200 text-center group">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 rounded-full bg-[color:var(--color-primary-light)] flex items-center justify-center text-[color:var(--color-primary)] group-hover:bg-[color:var(--color-primary)] group-hover:text-white transition-colors">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L5.605 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-[color:var(--color-ink)]">Medical Support
                                </h4>
                            </div>

                            <!-- Service Item 4 -->
                            <div
                                class="p-3 sm:p-4 rounded-xl bg-[color:var(--color-bg-alt)] border border-[color:var(--color-border)] hover:border-[color:var(--color-primary)] transition-all duration-200 text-center group">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 mx-auto mb-2 rounded-full bg-[color:var(--color-primary-light)] flex items-center justify-center text-[color:var(--color-primary)] group-hover:bg-[color:var(--color-primary)] group-hover:text-white transition-colors">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h4 class="text-xs sm:text-sm font-bold text-[color:var(--color-ink)]">24/7 Assistance
                                </h4>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div class="mt-8">
                        <a href="#contact"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-[color:var(--color-primary)] hover:bg-[color:var(--color-primary-dark)] text-white text-sm font-bold rounded-xl shadow-lg shadow-[color:var(--color-primary)]/20 transition-all duration-200 hover:-translate-y-0.5">
                            <span>LEARN MORE</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- LEFT COLUMN ON DESKTOP / SECOND ON MOBILE: Image with Badges & Logo -->
                <div
                    class="order-2 lg:order-1 lg:col-span-5 relative w-full max-w-[540px] mx-auto lg:max-w-none pt-4 lg:pt-0">
                    <div
                        class="absolute -bottom-3 -right-3 sm:-bottom-4 sm:-right-4 w-full h-full border-2 border-[color:var(--color-accent)] rounded-2xl pointer-events-none">
                    </div>

                    <div
                        class="relative rounded-2xl overflow-hidden shadow-xl aspect-[4/5] sm:aspect-[4/3] lg:aspect-[5/6] bg-[color:var(--color-bg-alt)]">
                        <img src="{{ asset('assets/img/about/2.avif') }}" alt="Regent Nursing Home Care"
                            class="w-full h-full object-cover">

                        <div
                            class="absolute top-4 right-4 bg-[color:var(--color-primary-dark)] text-white text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded shadow-md z-10">
                            Trusted Partner
                        </div>
                    </div>

                    <div
                        class="absolute -bottom-6 left-4 sm:-bottom-8 sm:left-6 w-28 h-28 sm:w-36 sm:h-36 bg-white p-2.5 sm:p-3 rounded-xl shadow-2xl border-4 border-[color:var(--color-bg-alt)] z-20 flex items-center justify-center">
                        <img src="{{ asset('assets/img/logo/logo.jpg') }}" alt="Regent Nursing Home Care Logo"
                            class="w-full h-full object-contain">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============ SERVICES SECTION ============ -->
    <section id="services" class="py-12 bg-slate-100 font-sans text-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-10">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#11788c] uppercase tracking-wider">
                    Our Services
                </h2>
                <div class="w-16 h-1 bg-[#11788c] mx-auto mt-2 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @php
                    $services = [
                        [
                            'title' => 'Nursing<br> Home Care',
                            'name' => 'Nursing Home Care',
                            'img' => '2.jpg',
                            'desc' =>
                                '<strong>Nursing Home Care:</strong> Advanced medical assistance and post-hospital care are provided by professional nurses at home.',
                            'list' => [
                                'Professional Care',
                                'Day Patient Care',
                                'Night Patient Care',
                                'Hospital Patient Care',
                            ],
                        ],
                        [
                            'title' => 'Caregiver<br> Services',
                            'name' => 'Caregiver Service',
                            'img' => '3.jpg',
                            'desc' =>
                                'Compassionate and trained caregivers providing reliable assistance and daily support for bedridden, disabled, and elderly patients at home.',
                            'list' => [
                                'Professional Care',
                                'Day Patient Care',
                                'Night Patient Care',
                                'Hospital Patient Care',
                            ],
                        ],
                        [
                            'title' => 'Baby Care<br> At Home',
                            'name' => 'Baby Care At Home',
                            'img' => '4.jpg',
                            'desc' =>
                                '<strong>Baby Care At Home:</strong> Experts attend to the care of newborns, also baby taking care with love, hygiene and full safety.',
                            'list' => ['Professional Care', 'Day Care', 'Night Care', 'Hospital Care'],
                        ],
                        [
                            'title' => 'Nursing<br> Home Care',
                            'name' => 'Nursing Home Care',
                            'img' => '2.jpg',
                            'desc' =>
                                '<strong>Nursing Home Care:</strong> Advanced medical assistance and post-hospital care are provided by professional nurses at home.',
                            'list' => [
                                'Professional Care',
                                'Day Patient Care',
                                'Night Patient Care',
                                'Hospital Patient Care',
                            ],
                        ],
                        [
                            'title' => 'Caregiver<br> Services',
                            'name' => 'Caregiver Service',
                            'img' => '3.jpg',
                            'desc' =>
                                'Compassionate and trained caregivers providing reliable assistance and daily support for bedridden, disabled, and elderly patients at home.',
                            'list' => [
                                'Professional Care',
                                'Day Patient Care',
                                'Night Patient Care',
                                'Hospital Patient Care',
                            ],
                        ],
                        [
                            'title' => 'Baby Care<br> At Home',
                            'name' => 'Baby Care At Home',
                            'img' => '4.jpg',
                            'desc' =>
                                '<strong>Baby Care At Home:</strong> Experts attend to the care of newborns, also baby taking care with love, hygiene and full safety.',
                            'list' => ['Professional Care', 'Day Care', 'Night Care', 'Hospital Care'],
                        ],
                    ];
                @endphp

                @foreach ($services as $service)
                    <div
                        class="bg-white rounded-3xl overflow-hidden shadow-lg border border-slate-200 flex flex-col justify-between transition-all duration-300 hover:shadow-2xl hover:-translate-y-1">
                        <div class="p-6 relative bg-white">
                            <div class="flex items-center gap-2 mb-4">
                                <div
                                    class="w-6 h-6 rounded-full bg-[#11788c] text-white flex items-center justify-center text-xs font-bold">
                                    R</div>
                                <span class="text-xs font-black text-[#11788c] tracking-widest uppercase">REGENT NURSING
                                    HOME CARE</span>
                            </div>

                            <h3 class="text-2xl font-extrabold text-[#11788c] leading-tight mb-3">
                                {!! $service['title'] !!}
                            </h3>

                            <span
                                class="inline-block border border-[#11788c] text-[#11788c] text-[10px] font-bold px-2 py-0.5 rounded mb-4">
                                Our Services
                            </span>

                            <ul class="space-y-1.5 text-xs font-medium text-slate-600 mb-6">
                                @foreach ($service['list'] as $item)
                                    <li class="flex items-center gap-2">
                                        <span
                                            class="w-4 h-4 rounded-full bg-[#11788c] text-white flex items-center justify-center text-[10px]">✓</span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>

                            <div
                                class="absolute top-12 right-4 w-32 sm:w-36 h-40 sm:h-44 rounded-2xl overflow-hidden border-4 border-white shadow-xl bg-slate-200">
                                <img src="{{ asset('assets/img/services/' . $service['img']) }}"
                                    alt="{{ $service['name'] }}" class="w-full h-full object-cover">
                            </div>

                            <div
                                class="flex items-center justify-between border border-slate-200 rounded-full p-1 bg-slate-50 mt-4">
                                <a href="#book"
                                    class="px-4 py-1.5 bg-[#11788c] text-white text-xs font-bold rounded-full flex items-center gap-1 hover:bg-[#0e6272] transition-colors">
                                    BOOK NOW <span class="text-[10px]">►</span>
                                </a>
                                <div class="pr-3 text-[10px] text-slate-500 font-semibold flex flex-col items-end">
                                    <span>+880 1833-993100</span>
                                    <span class="text-[9px] text-[#11788c]">www.regentcare.com</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#11788c] p-6 text-white text-center space-y-3">
                            <h4 class="text-lg font-bold">{{ $service['name'] }}</h4>
                            <p class="text-xs text-slate-100 leading-relaxed max-w-xs mx-auto">
                                {!! $service['desc'] !!}
                            </p>
                            <div class="pt-2">
                                <a href="{{ url('single-page.html') }}"
                                    class="inline-block px-8 py-2 border-2 border-white text-white text-xs font-bold uppercase tracking-wider rounded-lg hover:bg-white hover:text-[#11788c] transition-colors">
                                    Button
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <!-- ============ OUR PRODUCTS SECTION (Rental) ============ -->
    <section class="py-6 md:py-10 lg:py-10 bg-[color:var(--color-bg)] text-[color:var(--color-ink)]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-8 md:mb-12">
                <span class="text-xs sm:text-sm font-bold uppercase tracking-widest text-[color:var(--color-accent)]">
                    Featured Collection
                </span>
                <h2
                    class="text-2xl sm:text-4xl lg:text-5xl font-extrabold font-display text-[color:var(--color-primary)] mt-1.5 tracking-tight">
                    Our Products
                </h2>
                <div class="flex items-center justify-center gap-1.5 mt-2.5">
                    <span class="w-2 h-1.5 rounded-full bg-[color:var(--color-accent)]"></span>
                    <span class="w-12 h-1.5 rounded-full bg-[color:var(--color-primary)]"></span>
                    <span class="w-2 h-1.5 rounded-full bg-[color:var(--color-accent)]"></span>
                </div>
            </div>

            <!-- Sub-Header Row -->
            <div
                class="flex flex-row items-center justify-between border-b border-[color:var(--color-border)] pb-4 mb-8 gap-4">
                <h3
                    class="text-base sm:text-2xl lg:text-3xl font-extrabold text-[color:var(--color-primary)] tracking-tight">
                    Medical Equipment Rental
                </h3>
                <a href="{{ url('categories.html') }}"
                    class="inline-flex items-center justify-center px-4 py-2 sm:px-6 sm:py-2.5 bg-[color:var(--color-primary)] hover:bg-[color:var(--color-primary-dark)] text-white font-bold text-xs sm:text-sm rounded-full transition-all duration-300 shadow-sm hover:shadow-md shrink-0">
                    All Category
                </a>
            </div>

            <!-- Product Slider Container -->
            <div class="relative px-1 sm:px-2">
                <div class="swiper productSwiper pb-8">
                    <div class="swiper-wrapper">

                        @php
                            $rentalProducts = [
                                ['img' => '1.avif', 'name' => 'Hospital Bed Manual / Electric'],
                                ['img' => '2.avif', 'name' => 'Wheelchair'],
                                ['img' => '3.webp', 'name' => 'Oxygen Concentrator'],
                                ['img' => '4.webp', 'name' => 'Oxygen Cylinder'],
                                ['img' => '5.avif', 'name' => 'Suction Machine'],
                                ['img' => '6.avif', 'name' => 'Air/Anti-Bedsore Mattress'],
                                ['img' => '1.avif', 'name' => 'Hospital Bed Manual / Electric'],
                                ['img' => '2.avif', 'name' => 'Wheelchair'],
                                ['img' => '3.webp', 'name' => 'Oxygen Concentrator'],
                                ['img' => '4.webp', 'name' => 'Oxygen Cylinder'],
                                ['img' => '5.avif', 'name' => 'Suction Machine'],
                                ['img' => '6.avif', 'name' => 'Air/Anti-Bedsore Mattress'],
                            ];
                        @endphp

                        @foreach ($rentalProducts as $product)
                            <div class="swiper-slide h-auto">
                                <div
                                    class="group bg-[color:var(--color-bg-alt)] border border-[color:var(--color-border)] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col h-full">
                                    <div class="relative aspect-square w-full overflow-hidden bg-gray-50 shrink-0">
                                        <img src="{{ asset('assets/img/category/' . $product['img']) }}"
                                            alt="{{ $product['name'] }}"
                                            class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-[color:var(--color-primary)]/50 via-[color:var(--color-primary)]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        </div>
                                    </div>
                                    <div
                                        class="px-3 py-2.5 sm:px-4 sm:py-3.5 text-center bg-[color:var(--color-bg-alt)] flex-1 flex items-center justify-center">
                                        <h4
                                            class="text-[11px] sm:text-sm lg:text-base font-bold text-[color:var(--color-primary)] group-hover:text-[color:var(--color-primary-dark)] transition-colors leading-snug uppercase tracking-wide line-clamp-2 h-9 sm:h-10 flex items-center justify-center">
                                            {{ $product['name'] }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <!-- Custom Navigation Arrows -->
                <button
                    class="swiper-button-prev-custom absolute left-0 top-1/2 -translate-y-1/2 -translate-x-3 sm:-translate-x-6 z-10 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white text-[color:var(--color-primary)] border border-gray-200 shadow-md flex items-center justify-center hover:bg-[color:var(--color-primary)] hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button
                    class="swiper-button-next-custom absolute right-0 top-1/2 -translate-y-1/2 translate-x-3 sm:translate-x-6 z-10 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white text-[color:var(--color-primary)] border border-gray-200 shadow-md flex items-center justify-center hover:bg-[color:var(--color-primary)] hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

        </div>
    </section>

    <!-- ============ MEDICAL EQUIPMENT SALE SECTION ============ -->
    <section class="py-2 md:py-6 lg:py-6 bg-[color:var(--color-bg)] text-[color:var(--color-ink)]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Sub-Header Row: Category Title & All Category Button -->
            <div
                class="flex flex-row items-center justify-between border-b border-[color:var(--color-border)] pb-4 mb-8 gap-4">
                <h3
                    class="text-base sm:text-2xl lg:text-3xl font-extrabold text-[color:var(--color-primary)] tracking-tight">
                    Medical Equipment Sale
                </h3>
                <a href="{{ url('categories.html') }}"
                    class="inline-flex items-center justify-center px-4 py-2 sm:px-6 sm:py-2.5 bg-[color:var(--color-primary)] hover:bg-[color:var(--color-primary-dark)] text-white font-bold text-xs sm:text-sm rounded-full transition-all duration-300 shadow-sm hover:shadow-md shrink-0">
                    All Category
                </a>
            </div>

            <!-- Product Slider Container -->
            <div class="relative px-1 sm:px-2">
                <div class="swiper productSwiper pb-8">
                    <div class="swiper-wrapper">

                        @php
                            $saleProducts = [
                                ['img' => '7.avif', 'name' => 'Hospital Bed'],
                                ['img' => '2.avif', 'name' => 'Wheelchair'],
                                ['img' => '3.webp', 'name' => 'Oxygen Concentrator'],
                                ['img' => '4.webp', 'name' => 'Oxygen Cylinder'],
                                ['img' => '5.avif', 'name' => 'Suction Machine'],
                                ['img' => '6.avif', 'name' => 'Air/Anti-Bedsore Mattress'],
                                ['img' => '1.avif', 'name' => 'Hospital Bed Manual / Electric'],
                                ['img' => '2.avif', 'name' => 'Wheelchair'],
                            ];
                        @endphp

                        @foreach ($saleProducts as $product)
                            <div class="swiper-slide h-auto">
                                <div
                                    class="group bg-[color:var(--color-bg-alt)] border border-[color:var(--color-border)] rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1.5 flex flex-col h-full">
                                    <div class="relative aspect-square w-full overflow-hidden bg-gray-50 shrink-0">
                                        <img src="{{ asset('assets/img/category/' . $product['img']) }}"
                                            alt="{{ $product['name'] }}"
                                            class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-[color:var(--color-primary)]/50 via-[color:var(--color-primary)]/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        </div>
                                    </div>
                                    <div
                                        class="px-3 py-2.5 sm:px-4 sm:py-3.5 text-center bg-[color:var(--color-bg-alt)] flex-1 flex items-center justify-center">
                                        <h4
                                            class="text-[11px] sm:text-sm lg:text-base font-bold text-[color:var(--color-primary)] group-hover:text-[color:var(--color-primary-dark)] transition-colors leading-snug uppercase tracking-wide line-clamp-2 h-9 sm:h-10 flex items-center justify-center">
                                            {{ $product['name'] }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <!-- Custom Navigation Arrows -->
                <button
                    class="swiper-button-prev-custom absolute left-0 top-1/2 -translate-y-1/2 -translate-x-3 sm:-translate-x-6 z-10 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white text-[color:var(--color-primary)] border border-gray-200 shadow-md flex items-center justify-center hover:bg-[color:var(--color-primary)] hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button
                    class="swiper-button-next-custom absolute right-0 top-1/2 -translate-y-1/2 translate-x-3 sm:translate-x-6 z-10 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white text-[color:var(--color-primary)] border border-gray-200 shadow-md flex items-center justify-center hover:bg-[color:var(--color-primary)] hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

        </div>
    </section>

    <!-- ============ SERVICE PRICING PLAN SECTION ============ -->
    <section id="pricing" class="py-8 md:py-12 lg:py-12 bg-[color:var(--color-bg)] text-[color:var(--color-ink)]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-12 md:mb-16">
                <span class="text-xs sm:text-sm font-bold uppercase tracking-widest text-[color:var(--color-accent)]">
                    Affordable Care Plans
                </span>
                <h2
                    class="text-2xl sm:text-4xl lg:text-5xl font-extrabold font-display text-[color:var(--color-primary)] mt-1.5 tracking-tight">
                    SERVICE PRICING PLAN
                </h2>
                <div class="flex items-center justify-center gap-1.5 mt-2.5">
                    <span class="w-2 h-1.5 rounded-full bg-[color:var(--color-accent)]"></span>
                    <span class="w-12 h-1.5 rounded-full bg-[color:var(--color-primary)]"></span>
                    <span class="w-2 h-1.5 rounded-full bg-[color:var(--color-accent)]"></span>
                </div>
                <p class="mt-3 text-sm sm:text-base text-gray-600">
                    We provide best nursing home care service in Dhaka, Bangladesh
                </p>
            </div>

            <!-- Pricing Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 items-stretch pt-4">

                <!-- Plan 1: Starter / Basic Care -->
                <div
                    class="relative bg-[color:var(--color-bg-alt)] border-2 border-[color:var(--color-border)] hover:border-[color:var(--color-primary)] rounded-2xl p-6 sm:p-7 flex flex-col justify-between shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 group">
                    <div
                        class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-[color:var(--color-primary)] text-white text-[10px] font-bold uppercase tracking-wider px-4 py-1 rounded-full shadow-sm">
                        Basic Care
                    </div>

                    <div>
                        <div class="text-center pt-2 pb-6 border-b border-gray-100">
                            <span
                                class="inline-block px-3 py-1 bg-teal-50 text-[color:var(--color-primary)] text-xs font-bold rounded-full mb-3">
                                STARTER
                            </span>
                            <h3 class="text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-2">12 Hours Day
                                Duty</h3>
                            <div class="flex items-baseline justify-center gap-1">
                                <span
                                    class="text-3xl sm:text-4xl font-extrabold text-[color:var(--color-primary)]">৳18,000</span>
                                <span class="text-xs font-bold text-gray-400">/Month</span>
                            </div>
                        </div>

                        <ul class="py-6 space-y-3.5 text-xs sm:text-sm text-gray-600">
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>12-Hour Attendant Duty</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Daily Vital Signs Check</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Personal Hygiene Support</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Medication Management</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Mobility Assistance</span>
                            </li>
                            <li class="flex items-center gap-2.5 opacity-40">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span class="line-through">24/7 Nurse Supervision</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#contact"
                        class="mt-4 w-full py-3 px-4 rounded-xl border-2 border-[color:var(--color-primary)] text-[color:var(--color-primary)] font-bold text-xs sm:text-sm text-center group-hover:bg-[color:var(--color-primary)] group-hover:text-white transition-all duration-300">
                        Order Now
                    </a>
                </div>

                <!-- Plan 2: Standard Care (Popular Highlight) -->
                <div
                    class="relative bg-[color:var(--color-bg-alt)] border-2 border-[color:var(--color-primary)] rounded-2xl p-6 sm:p-7 flex flex-col justify-between shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 group scale-102 z-10">
                    <div
                        class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-[color:var(--color-accent)] text-white text-[10px] font-extrabold uppercase tracking-wider px-4 py-1 rounded-full shadow-md">
                        Most Popular
                    </div>

                    <div>
                        <div class="text-center pt-2 pb-6 border-b border-gray-100">
                            <span
                                class="inline-block px-3 py-1 bg-teal-50 text-[color:var(--color-primary)] text-xs font-bold rounded-full mb-3">
                                STANDARD
                            </span>
                            <h3 class="text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-2">24 Hours
                                Nursing Care</h3>
                            <div class="flex items-baseline justify-center gap-1">
                                <span
                                    class="text-3xl sm:text-4xl font-extrabold text-[color:var(--color-primary)]">৳30,000</span>
                                <span class="text-xs font-bold text-gray-400">/Month</span>
                            </div>
                        </div>

                        <ul class="py-6 space-y-3.5 text-xs sm:text-sm text-gray-700">
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span class="font-semibold">24-Hour Resident Caregiver</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Regular Health Monitoring</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Feeding & Hygiene Support</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>On-Call Doctor Consultation</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Emergency Response Support</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Weekly Supervisor Visit</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#contact"
                        class="mt-4 w-full py-3 px-4 rounded-xl bg-[color:var(--color-primary)] text-white font-bold text-xs sm:text-sm text-center shadow-md hover:bg-[color:var(--color-primary-dark)] transition-all duration-300">
                        Order Now
                    </a>
                </div>

                <!-- Plan 3: Premium Medical Care -->
                <div
                    class="relative bg-[color:var(--color-bg-alt)] border-2 border-[color:var(--color-border)] hover:border-[color:var(--color-primary)] rounded-2xl p-6 sm:p-7 flex flex-col justify-between shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 group">
                    <div
                        class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-[color:var(--color-primary)] text-white text-[10px] font-bold uppercase tracking-wider px-4 py-1 rounded-full shadow-sm">
                        Medical Care
                    </div>

                    <div>
                        <div class="text-center pt-2 pb-6 border-b border-gray-100">
                            <span
                                class="inline-block px-3 py-1 bg-teal-50 text-[color:var(--color-primary)] text-xs font-bold rounded-full mb-3">
                                PREMIUM
                            </span>
                            <h3 class="text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-2">Diploma Nurse
                                (24 Hours)</h3>
                            <div class="flex items-baseline justify-center gap-1">
                                <span
                                    class="text-3xl sm:text-4xl font-extrabold text-[color:var(--color-primary)]">৳45,000</span>
                                <span class="text-xs font-bold text-gray-400">/Month</span>
                            </div>
                        </div>

                        <ul class="py-6 space-y-3.5 text-xs sm:text-sm text-gray-600">
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span class="font-semibold">24-Hour Certified Nurse</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>ICU / Post-Operative Care</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Catheter & NG Tube Care</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>IV Injection & Saline Admin</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Oxygen Therapy Support</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Regular Doctor Visit</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#contact"
                        class="mt-4 w-full py-3 px-4 rounded-xl border-2 border-[color:var(--color-primary)] text-[color:var(--color-primary)] font-bold text-xs sm:text-sm text-center group-hover:bg-[color:var(--color-primary)] group-hover:text-white transition-all duration-300">
                        Order Now
                    </a>
                </div>

                <!-- Plan 4: VIP Full Care -->
                <div
                    class="relative bg-[color:var(--color-bg-alt)] border-2 border-[color:var(--color-border)] hover:border-[color:var(--color-primary)] rounded-2xl p-6 sm:p-7 flex flex-col justify-between shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 group">
                    <div
                        class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-[color:var(--color-primary)] text-white text-[10px] font-bold uppercase tracking-wider px-4 py-1 rounded-full shadow-sm">
                        VIP Full Package
                    </div>

                    <div>
                        <div class="text-center pt-2 pb-6 border-b border-gray-100">
                            <span
                                class="inline-block px-3 py-1 bg-teal-50 text-[color:var(--color-primary)] text-xs font-bold rounded-full mb-3">
                                VIP CARE
                            </span>
                            <h3 class="text-xs font-extrabold text-gray-500 uppercase tracking-wider mb-2">Comprehensive
                                Home Care</h3>
                            <div class="flex items-baseline justify-center gap-1">
                                <span
                                    class="text-3xl sm:text-4xl font-extrabold text-[color:var(--color-primary)]">৳60,000</span>
                                <span class="text-xs font-bold text-gray-400">/Month</span>
                            </div>
                        </div>

                        <ul class="py-6 space-y-3.5 text-xs sm:text-sm text-gray-600">
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span class="font-semibold">Nurse + Caregiver Dual Duty</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Physiotherapy Support (Weekly)</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Medical Equipment Included</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>24/7 Priority Emergency Ambulance</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Dedicated Senior Doctor Visit</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <svg class="w-4 h-4 text-[color:var(--color-primary)] shrink-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span>Personal Care Coordinator</span>
                            </li>
                        </ul>
                    </div>

                    <a href="#contact"
                        class="mt-4 w-full py-3 px-4 rounded-xl border-2 border-[color:var(--color-primary)] text-[color:var(--color-primary)] font-bold text-xs sm:text-sm text-center group-hover:bg-[color:var(--color-primary)] group-hover:text-white transition-all duration-300">
                        Order Now
                    </a>
                </div>

            </div>

        </div>
    </section>

    <!-- ================= FAQ SECTION ================= -->
    <section class="py-8 md:py-12 bg-[color:var(--color-bg)] text-[color:var(--color-ink)] relative overflow-hidden">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14">
                <h2
                    class="text-2xl sm:text-4xl lg:text-4xl font-extrabold text-[color:var(--color-primary)] tracking-tight">
                    Have Any Question In Mind? — <span class="text-[color:var(--color-accent)]">FAQ</span>
                </h2>
                <p class="mt-3 text-xs sm:text-sm text-gray-500 leading-relaxed">
                    Have questions? We've got answers! Find the most common questions about Regent Nursing Home Care
                    services.
                </p>
            </div>

            <!-- FAQ Accordion List -->
            <div class="space-y-4">

                @php
                    $faqs = [
                        [
                            'q' => 'What services does Regent Nursing Home Care provide?',
                            'a' =>
                                'We offer comprehensive home nursing, elder care, post-operative care, 24/7 caregiver support, patient attendant services, and medical equipment assistance at home.',
                        ],
                        [
                            'q' => 'How can I contact support or book a service?',
                            'a' =>
                                'You can call our hotline directly, reach out via WhatsApp, or fill out the appointment form on our website. Our team is available 24/7 to assist you.',
                        ],
                        [
                            'q' => 'Do you offer custom nursing plans?',
                            'a' =>
                                'Yes, we customize care plans based on patient needs—whether you need 12-hour day duty, 24-hour stay-in care, or specific diploma nurse visits.',
                        ],
                        [
                            'q' => 'Are your caregivers background-checked and trained?',
                            'a' =>
                                'Absolutely. All staff at Regent Nursing Home Care undergo strict background verification, professional training, and routine performance evaluations.',
                        ],
                        [
                            'q' => 'What areas in Dhaka do you cover?',
                            'a' =>
                                'We cover all major locations across Dhaka city, including Gulshan, Banani, Uttara, Dhanmondi, Mirpur, Mohammadpur, and surrounding areas.',
                        ],
                    ];
                @endphp

                @foreach ($faqs as $faq)
                    <details
                        class="group bg-teal-50/60 hover:bg-teal-50 border border-teal-100 rounded-2xl p-4 sm:p-5 transition-all duration-300 [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between cursor-pointer list-none gap-4">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <span
                                    class="w-8 h-8 rounded-full bg-[color:var(--color-primary)] text-white flex items-center justify-center font-bold text-sm shrink-0">
                                    ?
                                </span>
                                <h3
                                    class="text-sm sm:text-base font-semibold text-gray-800 group-open:text-[color:var(--color-primary)] transition-colors">
                                    {{ $faq['q'] }}
                                </h3>
                            </div>
                            <div
                                class="w-8 h-8 rounded-full bg-[color:var(--color-primary)] text-white flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </summary>
                        <div class="mt-3 pl-11 pr-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                            {{ $faq['a'] }}
                        </div>
                    </details>
                @endforeach

            </div>

        </div>
    </section>

    <!-- ================= TESTIMONIAL / REVIEW SECTION ================= -->
    <section class="py-8 md:py-12 bg-[color:var(--color-bg)] text-[color:var(--color-ink)] relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14">
                <span class="text-xs sm:text-sm font-bold uppercase tracking-widest text-[color:var(--color-accent)]">
                    Client Testimonials
                </span>
                <h2
                    class="text-2xl sm:text-4xl lg:text-4xl font-extrabold text-[color:var(--color-primary)] mt-1.5 tracking-tight">
                    WHAT OUR PATIENTS SAY
                </h2>
                <div class="flex items-center justify-center gap-1.5 mt-2.5">
                    <span class="w-2 h-1.5 rounded-full bg-[color:var(--color-accent)]"></span>
                    <span class="w-12 h-1.5 rounded-full bg-[color:var(--color-primary)]"></span>
                    <span class="w-2 h-1.5 rounded-full bg-[color:var(--color-accent)]"></span>
                </div>
            </div>

            <!-- Swiper Container -->
            <div class="swiper reviewSwiper !pb-14">
                <div class="swiper-wrapper">

                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div
                            class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-gray-100 flex flex-col justify-between h-full">
                            <div class="flex items-center gap-3.5 mb-4">
                                <img src="https://i.pravatar.cc/100?img=11" alt="Tanvir Khan"
                                    class="w-12 h-12 rounded-full object-cover border-2 border-teal-100 shrink-0">
                                <div>
                                    <h3 class="text-sm font-bold text-gray-800">Tanvir Khan</h3>
                                    <div class="flex items-center gap-1 text-amber-400 mt-1 text-xs">
                                        ★ ★ ★ ★ ★
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-[color:var(--color-bg-alt)] rounded-xl p-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                Great service! Exceeded my expectations, and the caregiver's care for my elderly parent
                                was excellent. Highly recommend Regent Nursing Home Care!
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div
                            class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-gray-100 flex flex-col justify-between h-full">
                            <div class="flex items-center gap-3.5 mb-4">
                                <div
                                    class="w-12 h-12 rounded-full bg-teal-50 border border-teal-100 flex items-center justify-center font-extrabold text-[color:var(--color-primary)] text-sm shrink-0">
                                    RN
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-gray-800">Anowar Hossain</h3>
                                    <div class="flex items-center gap-1 text-amber-400 mt-1 text-xs">
                                        ★ ★ ★ ★ ★
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-[color:var(--color-bg-alt)] rounded-xl p-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                Very professional diploma nurse service. They handled post-surgery catheter and vital
                                checks seamlessly. Truly reliable service in Dhaka.
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div
                            class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-gray-100 flex flex-col justify-between h-full">
                            <div class="flex items-center gap-3.5 mb-4">
                                <img src="https://i.pravatar.cc/100?img=33" alt="Sultana Razia"
                                    class="w-12 h-12 rounded-full object-cover border-2 border-teal-100 shrink-0">
                                <div>
                                    <h3 class="text-sm font-bold text-gray-800">Sultana Razia</h3>
                                    <div class="flex items-center gap-1 text-amber-400 mt-1 text-xs">
                                        ★ ★ ★ ★ ★
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-[color:var(--color-bg-alt)] rounded-xl p-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                The 24-hour caregiver service was a lifesaver for our family. Supportive staff and
                                prompt response whenever needed.
                            </div>
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="swiper-slide">
                        <div
                            class="bg-white rounded-2xl p-5 sm:p-6 shadow-sm border border-gray-100 flex flex-col justify-between h-full">
                            <div class="flex items-center gap-3.5 mb-4">
                                <img src="https://i.pravatar.cc/100?img=68" alt="Mahmudul Hasan"
                                    class="w-12 h-12 rounded-full object-cover border-2 border-teal-100 shrink-0">
                                <div>
                                    <h3 class="text-sm font-bold text-gray-800">Mahmudul Hasan</h3>
                                    <div class="flex items-center gap-1 text-amber-400 mt-1 text-xs">
                                        ★ ★ ★ ★ ★
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-[color:var(--color-bg-alt)] rounded-xl p-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                Highly satisfied with their home ICU support service. The nurse was very polite, gentle,
                                and well-trained.
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Swiper Pagination (Dots) -->
                <div class="swiper-pagination"></div>
            </div>

        </div>
    </section>

@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.productSwiper').forEach(function(swiperEl) {
                var wrapper = swiperEl.closest('section');

                new Swiper(swiperEl, {
                    slidesPerView: 2,
                    spaceBetween: 12,
                    navigation: {
                        nextEl: wrapper.querySelector('.swiper-button-next-custom'),
                        prevEl: wrapper.querySelector('.swiper-button-prev-custom'),
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 3,
                            spaceBetween: 16
                        },
                        768: {
                            slidesPerView: 4,
                            spaceBetween: 20
                        },
                        1024: {
                            slidesPerView: 5,
                            spaceBetween: 24
                        },
                        1280: {
                            slidesPerView: 6,
                            spaceBetween: 24
                        }
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Typed('#typed-text', {
                strings: [
                    'Home Nursing Care Specialists',
                    '24/7 Senior Care Providers',
                    'Certified Medical Assistants'
                ],
                typeSpeed: 60,
                backSpeed: 40,
                backDelay: 2000,
                loop: true
            });
        });
    </script>

    <script>
        // Infinite marquee via requestAnimationFrame with DOM recycling
        // (no element cloning per-frame — items are laid out once and shifted;
        // the track wraps by resetting offset once a full item-width has scrolled)
        function marquee() {
            return {
                offset: 0,
                speed: 0.6, // px per frame
                init() {
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    const track = this.$refs.track;
                    let itemWidth = 0;

                    const measure = () => {
                        const firstItem = track.children[0];
                        itemWidth = firstItem ? firstItem.getBoundingClientRect().width : 0;
                    };
                    measure();
                    window.addEventListener('resize', measure);

                    const step = () => {
                        this.offset -= this.speed;
                        // once one item's width has scrolled past, recycle it to the end
                        if (itemWidth && Math.abs(this.offset) >= itemWidth) {
                            track.appendChild(track.firstElementChild);
                            this.offset += itemWidth;
                        }
                        requestAnimationFrame(step);
                    };
                    requestAnimationFrame(step);
                }
            }
        }
    </script>

    <script>
        // Hero banner slider — swap slide.image with real banner images (any size/ratio);
        // object-cover in the markup guarantees a perfect, uncropped-looking fill every time.
        function bannerSlider() {
            return {
                current: 0,
                autoplayId: null,
                autoplayDelay: 5000, // ms between auto-slides
                touchStartX: 0,
                touchEndX: 0,
                slides: [{
                        image: '{{ asset('assets/img/banner/2.jpg') }}',
                        alt: 'Regent Nursing Home Care — compassionate home nursing',
                        title: 'Compassionate Care, Right at Home',
                        subtitle: 'Professional nursing & healthcare services for your loved ones.',
                        ctaText: 'Book a Service',
                        ctaLink: '#'
                    },
                    {
                        image: '{{ asset('assets/img/banner/2.jpg') }}',
                        alt: 'Regent Nursing Home Care — certified caregivers',
                        title: 'Certified Caregivers You Can Trust',
                        subtitle: '24/7 support from trained nursing professionals.',
                        ctaText: 'Learn More',
                        ctaLink: '#'
                    },
                    {
                        image: '{{ asset('assets/img/banner/2.jpg') }}',
                        alt: 'Regent Nursing Home Care — medical equipment',
                        title: 'Medical Equipment, Delivered',
                        subtitle: 'Rent or buy certified equipment for home care.',
                        ctaText: 'View Products',
                        ctaLink: '#'
                    }
                ],
                init() {
                    this.play();
                },
                play() {
                    clearInterval(this.autoplayId);
                    this.autoplayId = setInterval(() => this.next(), this.autoplayDelay);
                },
                pause() {
                    clearInterval(this.autoplayId);
                },
                resume() {
                    this.play();
                },
                next() {
                    this.current = (this.current + 1) % this.slides.length;
                },
                prev() {
                    this.current = (this.current - 1 + this.slides.length) % this.slides.length;
                },
                goTo(i) {
                    this.current = i;
                },
                touchStart(e) {
                    this.touchStartX = e.changedTouches[0].screenX;
                },
                touchEnd(e) {
                    this.touchEndX = e.changedTouches[0].screenX;
                    const diff = this.touchStartX - this.touchEndX;
                    if (Math.abs(diff) > 50) {
                        diff > 0 ? this.next() : this.prev();
                    }
                }
            };
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            new Swiper(".reviewSwiper", {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 24,
                    },
                },
            });
        });
    </script>
@endsection
