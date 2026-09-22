<header
    class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur border-b border-[color:var(--color-border)] shadow-[0_1px_0_rgba(14,124,134,0.06)]">

    <!-- 1) Top marquee bar -->
    <div class="text-white text-sm overflow-hidden"
        style="background: linear-gradient(90deg, var(--color-primary-dark), var(--color-primary));">
        <div class="relative overflow-hidden py-2" x-data="marquee()" x-init="init()">
            <div class="marquee-track" x-ref="track" :style="`transform: translateX(${offset}px)`">
                <template x-for="n in 8" :key="n">
                    <div class="marquee-item font-medium tracking-wide">
                        <svg class="w-4 h-4 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span>Welcome to Regent Nursing Home Care — Compassionate, Professional Home Healthcare
                            Services</span>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <div class="max-w-[1600px] mx-auto px-3 sm:px-6 lg:px-10">

        <!-- ============ MOBILE HEADER ROW (below md) ============ -->
        <div class="flex md:hidden items-center justify-between h-[var(--header-h-mobile)] py-2.5 gap-2">

            <!-- Left: Menu Button -->
            <button @click="sidebarOpen = true" type="button"
                class="text-[color:var(--color-ink)] hover:text-[color:var(--color-primary)] focus:outline-none p-1.5 rounded-md shrink-0">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <!-- Center: Logo -->
            <a href="{{ url('/') }}" class="flex items-center justify-center flex-1">
                <img src="{{ asset('assets/img/logo/logo.jpg') }}" alt="Regent Nursing Home Care Logo"
                    class="h-16 w-auto object-contain rounded-md">
            </a>

            <!-- Right: Call & Email Buttons on Mobile Header -->
            <div class="flex items-center gap-1.5 shrink-0">
                <a href="tel:+8801925278118" aria-label="Call Now"
                    class="w-8 h-8 rounded-full bg-red-500 flex items-center justify-center text-white shadow-sm hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                    </svg>
                </a>
                <a href="mailto:respitecarebd@gmail.com" aria-label="Email Us"
                    class="w-8 h-8 rounded-full bg-sky-500 flex items-center justify-center text-white shadow-sm hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </a>
            </div>

        </div>

        <!-- ============ DESKTOP HEADER ROW (md and up) ============ -->
        <div class="hidden md:grid grid-cols-[auto_1fr_auto] items-center h-[var(--header-h)] gap-4">

            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/img/logo/logo.jpg') }}" alt="Regent Nursing Home Care Logo"
                    class="h-20 w-auto object-contain rounded-md">
            </a>

            <!-- 4) Centered nav -->
            <nav class="flex items-center justify-center gap-7 lg:gap-9 text-[15px] font-semibold">
                <a href="{{ url('/') }}" class="nav-link py-2">Home</a>
                <a href="#about" class="nav-link py-2">About Us</a>

                <div class="relative group py-2">
                    <button class="nav-link flex items-center gap-1 focus:outline-none">
                        <span>Service</span>
                        <svg class="chev w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-3 hidden group-hover:block w-80 z-50">
                        <div
                            class="bg-white rounded-xl shadow-xl border border-[color:var(--color-border)] py-2 text-sm font-normal">
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Nursing
                                Service</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Caregiver
                                Service</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Baby
                                & Mother Care</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Home
                                Physiotherapy</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Critical
                                Patient Care</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Home
                                Medical Service</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Injection
                                & Cannula Service</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Catheter
                                & NG Tube Care</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Ambulance
                                Service</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Oxygen
                                Service</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Medical
                                Equipment Sale & Rental</a>
                        </div>
                    </div>
                </div>

                <a href="#pricing" class="nav-link py-2">Pricing Plan</a>

                <div class="relative group py-2">
                    <button class="nav-link flex items-center gap-1 focus:outline-none">
                        <span>Gallery</span>
                        <svg class="chev w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div class="absolute left-1/2 -translate-x-1/2 top-full pt-3 hidden group-hover:block w-48 z-50">
                        <div
                            class="bg-white rounded-xl shadow-xl border border-[color:var(--color-border)] py-2 text-sm font-normal">
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Video</a>
                            <a href="#"
                                class="block px-4 py-2.5 text-[color:var(--color-ink)] hover:bg-[color:var(--color-primary-light)] hover:text-[color:var(--color-primary-dark)]">Photos</a>
                        </div>
                    </div>
                </div>

                <a href="#" class="nav-link py-2">Blog</a>
                <a href="#contact" class="nav-link py-2">Contact Us</a>
            </nav>

            <!-- 3) Our Product — upgraded mega panel (desktop only; on mobile this lives in the sidebar) -->
            <div class="relative group justify-self-end">
                <button
                    class="flex items-center gap-1.5 text-white px-5 py-2.5 rounded-full font-bold text-sm shadow-md transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5"
                    style="background: var(--color-accent);">
                    <span>Our Product</span>
                    <svg class="chev w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div class="absolute right-0 top-full pt-3 hidden group-hover:block w-80 z-50">
                    <div class="product-panel bg-white rounded-xl border border-[color:var(--color-border)] p-3">
                        <a href="#" class="product-card flex items-start gap-3 rounded-lg p-3">
                            <span class="icon-chip flex items-center justify-center w-10 h-10 rounded-lg shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 7h16M4 12h16M4 17h10" />
                                </svg>
                            </span>
                            <span>
                                <span class="block font-semibold text-sm text-[color:var(--color-ink)]">Medical
                                    Equipment Rental</span>
                                <span class="block text-xs text-[color:var(--color-ink-soft)] mt-0.5">Wheelchairs,
                                    hospital beds & oxygen units, by the day or month</span>
                            </span>
                        </a>
                        <a href="#" class="product-card flex items-start gap-3 rounded-lg p-3 mt-1">
                            <span class="icon-chip flex items-center justify-center w-10 h-10 rounded-lg shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16.5 9.4L7.5 4.21M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" />
                                </svg>
                            </span>
                            <span>
                                <span class="block font-semibold text-sm text-[color:var(--color-ink)]">Medical
                                    Equipment Sale</span>
                                <span class="block text-xs text-[color:var(--color-ink-soft)] mt-0.5">Own certified
                                    equipment for long-term home care needs</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

<!-- Mobile Sidebar Drawer (No Call/Email buttons inside) -->
<div x-show="sidebarOpen" class="fixed inset-0 z-50 overflow-hidden md:hidden" style="display: none;">
    <div x-show="sidebarOpen" x-transition:enter="ease-in-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="ease-in-out duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/50 transition-opacity"></div>

    <aside
        class="fixed inset-y-0 left-0 max-w-xs w-full bg-white shadow-2xl flex flex-col z-50 transform transition-transform duration-300"
        x-show="sidebarOpen" x-transition:enter="transform transition ease-in-out duration-300"
        x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transform transition ease-in-out duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full">

        <!-- Sidebar Header -->
        <div class="p-4 flex items-center justify-between border-b border-[color:var(--color-border)]">
            <img src="{{ asset('assets/img/logo/logo.jpg') }}" alt="Logo" class="h-16 w-auto">
            <button @click="sidebarOpen = false"
                class="text-[color:var(--color-ink-soft)] hover:text-[color:var(--color-accent)] p-2 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Menu Links -->
        <div class="flex-1 overflow-y-auto no-scrollbar px-4 py-6 space-y-4 text-base font-semibold">
            <a href="{{ url('/') }}" class="block hover:text-[color:var(--color-primary)] py-1.5">Home</a>
            <a href="#about" class="block hover:text-[color:var(--color-primary)] py-1.5">About Us</a>

            <div x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center justify-between w-full py-1.5 hover:text-[color:var(--color-primary)]">
                    <span>Service</span>
                    <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div x-show="open"
                    class="pl-4 space-y-2 py-2 text-sm text-[color:var(--color-ink-soft)] font-normal">
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Nursing Service</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Caregiver Service</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Baby & Mother
                        Care</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Home
                        Physiotherapy</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Critical Patient
                        Care</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Home Medical
                        Service</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Injection & Cannula
                        Service</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Catheter & NG Tube
                        Care</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Ambulance Service</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Oxygen Service</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Medical Equipment
                        Sale &
                        Rental</a>
                </div>
            </div>

            <a href="#pricing" class="block hover:text-[color:var(--color-primary)] py-1.5">Pricing Plan</a>

            <div x-data="{ open: false }">
                <button @click="open = !open"
                    class="flex items-center justify-between w-full py-1.5 hover:text-[color:var(--color-primary)]">
                    <span>Gallery</span>
                    <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div x-show="open"
                    class="pl-4 space-y-2 py-2 text-sm text-[color:var(--color-ink-soft)] font-normal">
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Video</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Photos</a>
                </div>
            </div>

            <a href="#" class="block hover:text-[color:var(--color-primary)] py-1.5">Blog</a>
            <a href="#contact" class="block hover:text-[color:var(--color-primary)] py-1.5">Contact Us</a>

            <div x-data="{ open: false }" class="pt-2 border-t border-[color:var(--color-border)]">
                <button @click="open = !open" class="flex items-center justify-between w-full py-1.5"
                    style="color: var(--color-accent, #0E7C86);">
                    <span>Our Product</span>
                    <svg class="w-4 h-4 transform transition-transform" :class="open ? 'rotate-180' : ''"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div x-show="open"
                    class="pl-4 space-y-2 py-2 text-sm text-[color:var(--color-ink-soft)] font-normal">
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Medical Equipment
                        Rental</a>
                    <a href="#" class="block py-1 hover:text-[color:var(--color-primary)]">Medical Equipment
                        Sale</a>
                </div>
            </div>
        </div>

    </aside>
</div>
