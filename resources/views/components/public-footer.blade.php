<!-- Komponen Footer Pengunjung (Public Footer) -->
<footer class="bg-brand-navy text-slate-300 border-t-4 border-brand-sky mt-auto">
    
    <!-- Bagian Konten Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
            
            <!-- Kolom 1: Profil Singkat & Logo -->
            <div class="space-y-4">
                <div class="bg-white rounded-lg p-2.5 inline-block shadow-xs">
                    <img src="{{ asset('images/logo-indoparts.png') }}" 
                         alt="PT Indoparts" 
                         class="h-9 w-auto object-contain">
                </div>
                <p class="text-sm leading-relaxed text-slate-300">
                    INDOPARTS adalah merek suku cadang otomotif terpercaya di bawah naungan PT Central Sole Agency (Indomobil Group), menyediakan 2.300+ item komponen berkualitas untuk kendaraan Roda 2, Roda 4, dan Roda 6.
                </p>
                <div class="pt-1 flex flex-wrap gap-2">
                    <span class="inline-block bg-brand-navy-light text-brand-sky text-xs font-semibold px-2.5 py-1 rounded border border-brand-sky/30">
                        Quality Parts for Smart People
                    </span>
                    <span class="inline-block bg-white/10 text-slate-200 text-xs font-medium px-2.5 py-1 rounded">
                        Indomobil Group
                    </span>
                </div>
            </div>

            <!-- Kolom 2: Navigasi Cepat -->
            <div>
                <h3 class="text-sm font-bold tracking-wider uppercase text-white mb-4 border-l-2 border-brand-red pl-2.5">
                    Navigasi
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-white hover:underline transition-colors inline-flex items-center gap-1.5">
                            <span class="text-brand-sky">&rsaquo;</span>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="hover:text-white hover:underline transition-colors inline-flex items-center gap-1.5">
                            <span class="text-brand-sky">&rsaquo;</span>
                            <span>Tentang Perusahaan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}" class="hover:text-white hover:underline transition-colors inline-flex items-center gap-1.5">
                            <span class="text-brand-sky">&rsaquo;</span>
                            <span>Login Portal Staf</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.indoparts.id" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline transition-colors inline-flex items-center gap-1.5">
                            <span class="text-brand-sky">&rsaquo;</span>
                            <span>Website Resmi (indoparts.id) &nearr;</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 3: Kontak Resmi Wisma Indoparts -->
            <div>
                <h3 class="text-sm font-bold tracking-wider uppercase text-white mb-4 border-l-2 border-brand-sky pl-2.5">
                    Kantor Pusat
                </h3>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-brand-sky shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Wisma Indoparts, Jl. Gatot Subroto Km. 8 Kav. 8 No. 18, Manis Jaya, Jatiuwung, Jatake, Tangerang 15136, Banten</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-brand-sky shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>Telepon: +62 21 5565 0101</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-brand-sky shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>custcare@indoparts.indomobil.co.id</span>
                    </li>
                </ul>
            </div>

            <!-- Kolom 4: Sistem Internal Gudang & Jam Operasional -->
            <div>
                <h3 class="text-sm font-bold tracking-wider uppercase text-white mb-4 border-l-2 border-brand-red pl-2.5">
                    Sistem Internal
                </h3>
                <div class="bg-brand-navy-light/60 p-4 rounded-xl border border-brand-navy-light text-xs text-slate-300 space-y-2">
                    <p class="font-semibold text-white">Sistem Pencatatan Kesalahan Barang</p>
                    <p>Aplikasi operasional internal staf gudang & kendali mutu suku cadang PT Central Sole Agency.</p>
                    <div class="pt-2 text-slate-400">
                        <span class="block text-slate-200 font-medium">Jam Operasional:</span>
                        <span>Senin - Jumat: 08.00 - 17.00 WIB</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Bar Hak Cipta -->
    <div class="bg-brand-navy-dark py-4 px-4 sm:px-6 lg:px-8 text-xs text-slate-400 border-t border-brand-navy-light/30">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <div>
                &copy; {{ date('Y') }} PT Central Sole Agency (INDOPARTS) &bull; Indomobil Group. Seluruh Hak Cipta Dilindungi.
            </div>
            <div class="text-slate-500">
                Aplikasi Internal Gudang &bull; Versi Operasional Web
            </div>
        </div>
    </div>
</footer>
