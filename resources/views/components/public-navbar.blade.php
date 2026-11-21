<!-- Komponen Navbar Pengunjung (Public Navbar) -->
<header x-data="{ mobileMenuOpen: false }" 
        @keydown.window.escape="mobileMenuOpen = false" 
        class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
    
    <!-- Top Bar Informasi Kontak Resmi (Desktop & Tablet) -->
    <div class="hidden sm:block bg-brand-navy text-slate-200 text-xs py-2 px-4 border-b border-brand-navy-light/60">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span class="inline-flex items-center gap-1.5 text-slate-300">
                    <svg class="w-3.5 h-3.5 text-brand-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>Telepon: +62 21 5565 0101</span>
                </span>
                <span class="inline-flex items-center gap-1.5 text-slate-300">
                    <svg class="w-3.5 h-3.5 text-brand-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Email: custcare@indoparts.indomobil.co.id</span>
                </span>
                <span class="text-slate-400 hidden lg:inline">
                    &bull; Wisma Indoparts, Tangerang
                </span>
            </div>
            <div class="flex items-center gap-4 text-slate-300">
                <span class="inline-flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>An Indomobil Group Company</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">
            
            <!-- Logo INDOPARTS (Kiri) -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group focus:outline-hidden focus:ring-2 focus:ring-brand-sky rounded-md p-1" aria-label="Beranda PT Indoparts">
                    <img src="{{ asset('images/logo-indoparts.png') }}" 
                         alt="Logo PT Indoparts" 
                         class="h-10 sm:h-12 w-auto object-contain transition-transform group-hover:scale-102"
                         loading="eager">
                </a>
            </div>

            <!-- Menu Horizontal (Desktop & Tablet) -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('home') }}" 
                   class="px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors duration-150 min-h-[44px] inline-flex items-center {{ request()->routeIs('home') ? 'text-brand-navy bg-brand-sky-light/80 border-b-2 border-brand-sky shadow-xs' : 'text-slate-600 hover:text-brand-navy hover:bg-slate-100' }}">
                    Beranda
                </a>

                <a href="{{ route('about') }}" 
                   class="px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors duration-150 min-h-[44px] inline-flex items-center {{ request()->routeIs('about') ? 'text-brand-navy bg-brand-sky-light/80 border-b-2 border-brand-sky shadow-xs' : 'text-slate-600 hover:text-brand-navy hover:bg-slate-100' }}">
                    Tentang Perusahaan
                </a>

                <div class="ml-4 pl-4 border-l border-slate-200">
                    <a href="{{ route('login') }}" 
                       class="px-5 py-2.5 rounded-lg text-sm font-bold text-white bg-brand-red hover:bg-brand-red-dark active:scale-98 transition-all duration-150 shadow-md shadow-brand-red/25 min-h-[44px] inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Login</span>
                    </a>
                </div>
            </nav>

            <!-- Tombol Hamburger Mobile (HP) -->
            <div class="flex items-center md:hidden">
                <button type="button" 
                        @click="mobileMenuOpen = true"
                        class="min-w-[44px] min-h-[44px] p-2.5 rounded-lg text-slate-700 hover:text-brand-navy hover:bg-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-sky transition-colors flex items-center justify-center"
                        aria-controls="mobile-drawer" 
                        :aria-expanded="mobileMenuOpen"
                        aria-label="Buka Menu Navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Drawer & Dark Overlay (Alpine.js) -->
    <div x-cloak 
         x-show="mobileMenuOpen" 
         class="fixed inset-0 z-50 md:hidden" 
         id="mobile-drawer"
         role="dialog" 
         aria-modal="true">
        
        <!-- Overlay Gelap (Backdrop) -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

        <!-- Sidebar Panel dari Kiri -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative flex flex-col justify-between w-full max-w-xs h-full bg-white shadow-2xl overflow-y-auto">
            
            <div>
                <!-- Header Drawer: Logo & Tombol Tutup X -->
                <div class="flex items-center justify-between p-4 border-b border-slate-100">
                    <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="focus:outline-hidden">
                        <img src="{{ asset('images/logo-indoparts.png') }}" alt="PT Indoparts" class="h-10 w-auto object-contain">
                    </a>
                    <button type="button" 
                            @click="mobileMenuOpen = false"
                            class="min-w-[44px] min-h-[44px] p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 focus:outline-hidden focus:ring-2 focus:ring-brand-sky flex items-center justify-center"
                            aria-label="Tutup menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Daftar Link Menu -->
                <nav class="p-4 space-y-2">
                    <a href="{{ route('home') }}" 
                       @click="mobileMenuOpen = false"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-base font-semibold min-h-[44px] transition-colors {{ request()->routeIs('home') ? 'bg-brand-sky-light text-brand-navy border-l-4 border-brand-sky' : 'text-slate-700 hover:bg-slate-50 hover:text-brand-navy' }}">
                        <svg class="w-5 h-5 text-brand-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a href="{{ route('about') }}" 
                       @click="mobileMenuOpen = false"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg text-base font-semibold min-h-[44px] transition-colors {{ request()->routeIs('about') ? 'bg-brand-sky-light text-brand-navy border-l-4 border-brand-sky' : 'text-slate-700 hover:bg-slate-50 hover:text-brand-navy' }}">
                        <svg class="w-5 h-5 text-brand-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Tentang Perusahaan</span>
                    </a>

                    <div class="pt-4 mt-4 border-t border-slate-100">
                        <a href="{{ route('login') }}" 
                           @click="mobileMenuOpen = false"
                           class="flex items-center justify-center gap-2 w-full px-4 py-3.5 rounded-lg text-base font-bold text-white bg-brand-red hover:bg-brand-red-dark active:bg-brand-red-dark min-h-[48px] shadow-md shadow-brand-red/25 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span>Masuk / Login Petugas</span>
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Footer Drawer -->
            <div class="p-4 bg-slate-50 border-t border-slate-200/80 text-xs text-slate-500 space-y-1">
                <p class="font-semibold text-brand-navy">INDOPARTS &bull; Indomobil Group</p>
                <p>Khusus operasional staf gudang & produksi.</p>
            </div>

        </div>
    </div>
</header>
