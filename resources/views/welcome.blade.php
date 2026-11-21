<x-public-layout>
    <x-slot:title>Beranda - PT Indoparts | Quality Parts for Smart People</x-slot:title>

    <!-- =========================================================================
         1. HERO SECTION (Gradasi Navy ke Biru Muda + Pola Geometris CSS/SVG Murni)
         ========================================================================= -->
    <section class="relative bg-gradient-to-br from-brand-navy via-brand-navy-light to-[#1B70A6] text-white overflow-hidden py-16 sm:py-24 lg:py-28">
        <!-- Pola Geometris Halus SVG Murni Latar Belakang -->
        <div class="absolute inset-0 pointer-events-none opacity-15 overflow-hidden" aria-hidden="true">
            <svg class="absolute -right-20 -top-20 w-[600px] h-[600px] text-white" viewBox="0 0 400 400" fill="none">
                <circle cx="200" cy="200" r="180" stroke="currentColor" stroke-width="2" stroke-dasharray="8 8" />
                <circle cx="200" cy="200" r="130" stroke="currentColor" stroke-width="1.5" />
                <circle cx="200" cy="200" r="70" stroke="currentColor" stroke-width="2" />
                <path d="M200 0 V400 M0 200 H400" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4" />
            </svg>
            <svg class="absolute -left-28 -bottom-28 w-[500px] h-[500px] text-brand-sky" viewBox="0 0 300 300" fill="none">
                <polygon points="150,20 280,260 20,260" stroke="currentColor" stroke-width="2" fill="none"/>
                <polygon points="150,60 250,240 50,240" stroke="currentColor" stroke-width="1" fill="none" opacity="0.6"/>
            </svg>
            <div class="absolute inset-0 bg-[radial-gradient(#29A8E0_1px,transparent_1px)] [background-size:24px_24px] opacity-25"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                
                <!-- Tagline & Indomobil Group Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs sm:text-sm font-medium mb-6">
                    <span class="w-2 h-2 rounded-full bg-brand-red animate-pulse"></span>
                    <span>An Indomobil Group Company &bull; Quality Parts for Smart People</span>
                </div>

                <!-- Judul Besar -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white mb-6 leading-tight">
                    PT INDOPARTS
                </h1>

                <!-- Satu Kalimat Pengantar Sesuai Visi Misi Asli -->
                <p class="text-base sm:text-lg lg:text-xl text-slate-200 leading-relaxed mb-8 max-w-2xl font-normal">
                    Penyedia suku cadang otomotif terdepan di Indonesia sejak 1994 dengan lebih dari 2.300 item komponen berkualitas tinggi dan harga terjangkau untuk kendaraan roda 2, roda 4, dan roda 6.
                </p>

                <!-- Tombol CTA -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                    <!-- Tombol Utama: Login (Aksen Merah) -->
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-xl text-base font-bold text-white bg-brand-red hover:bg-brand-red-dark active:scale-98 transition-all duration-150 shadow-xl shadow-brand-red/30 min-h-[48px] text-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Masuk ke Sistem</span>
                    </a>

                    <!-- Tombol Sekunder: Tentang Perusahaan -->
                    <a href="{{ route('about') }}" 
                       class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-base font-semibold text-white bg-white/15 hover:bg-white/25 active:scale-98 backdrop-blur-sm border border-white/30 transition-all duration-150 min-h-[48px] text-center">
                        <span>Tentang Perusahaan</span>
                        <svg class="w-4 h-4 text-brand-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <!-- Info Khusus Staf Gudang -->
                <div class="mt-8 pt-6 border-t border-white/15 flex items-center gap-3 text-xs sm:text-sm text-slate-300">
                    <svg class="w-5 h-5 text-brand-sky shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Staf gudang/produksi dapat langsung login menggunakan ID Karyawan terdaftar.</span>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================================
         2. RINGKASAN PERUSAHAAN (Data Asli indoparts.id)
         ========================================================================= -->
    <section class="py-14 sm:py-20 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-sky bg-brand-sky-light px-3 py-1 rounded-full border border-brand-sky/30">
                    Ringkasan Perusahaan
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy mt-3 mb-4 leading-tight">
                    Dedikasi Pelayanan & Mutu Sejak September 1994
                </h2>
                <p class="text-base text-slate-600 leading-relaxed">
                    Dikelola oleh PT Central Sole Agency (Indomobil Group), INDOPARTS berawal dari 1 jenis produk kanvas rem sepeda motor pada September 1994. Kini kami telah bertransformasi menjadi salah satu penyedia suku cadang otomotif paling kompeten di Indonesia dengan jangkauan distribusi nasional yang luas.
                </p>
            </div>

            <!-- 3 Kartu Angka / Metrik Resmi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 lg:gap-8">
                
                <div class="p-6 sm:p-8 rounded-2xl bg-brand-gray border border-slate-200 hover:border-brand-sky/50 transition-all duration-200 shadow-xs relative overflow-hidden group">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-red to-brand-sky"></div>
                    <div class="text-3xl sm:text-4xl font-black text-brand-navy tracking-tight mb-2 group-hover:text-brand-sky transition-colors">
                        1994
                    </div>
                    <div class="text-base font-bold text-slate-800 mb-1">
                        Sejak September 1994
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500">
                        Lebih dari 3 dekade pengalaman melayani pasar suku cadang Indonesia.
                    </div>
                </div>

                <div class="p-6 sm:p-8 rounded-2xl bg-brand-gray border border-slate-200 hover:border-brand-sky/50 transition-all duration-200 shadow-xs relative overflow-hidden group">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-navy to-brand-sky"></div>
                    <div class="text-3xl sm:text-4xl font-black text-brand-navy tracking-tight mb-2 group-hover:text-brand-sky transition-colors">
                        2.300+
                    </div>
                    <div class="text-base font-bold text-slate-800 mb-1">
                        Item Suku Cadang
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500">
                        Komponen lengkap untuk kendaraan roda 2, roda 4, dan roda 6.
                    </div>
                </div>

                <div class="p-6 sm:p-8 rounded-2xl bg-brand-gray border border-slate-200 hover:border-brand-sky/50 transition-all duration-200 shadow-xs relative overflow-hidden group">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-sky to-brand-navy"></div>
                    <div class="text-3xl sm:text-4xl font-black text-brand-navy tracking-tight mb-2 group-hover:text-brand-sky transition-colors">
                        3 Brand
                    </div>
                    <div class="text-base font-bold text-slate-800 mb-1">
                        Lini Merek Unggulan
                    </div>
                    <div class="text-xs sm:text-sm text-slate-500">
                        INDOPARTS, INDOBATTERY, dan INDOTIRE untuk konsumen cerdas.
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================================
         3. LAYANAN & KEUNGGULAN (Sesuai Karakter Produk indoparts.id)
         ========================================================================= -->
    <section class="py-14 sm:py-20 bg-brand-gray border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-16">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-sky bg-white px-3 py-1 rounded-full border border-brand-sky/30 shadow-2xs">
                    Layanan & Keunggulan
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy mt-3 mb-3">
                    Mengapa Memilih Produk INDOPARTS
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    Menjawab kebutuhan spareparts berkualitas dengan harga terjangkau bagi para Smart People.
                </p>
            </div>

            <!-- 4 Kartu Keunggulan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Kartu 1: Mutu Teruji & Presisi -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-brand-sky-light text-brand-sky flex items-center justify-center mb-5 border border-brand-sky/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-brand-navy mb-2">
                            Kualitas Setara Standar Asli
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Diproduksi dengan spesifikasi dan toleransi presisi agar performa berkendara tetap prima, aman, dan tahan lama.
                        </p>
                    </div>
                </div>

                <!-- Kartu 2: Harga Terjangkau & Rasional -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-brand-sky-light text-brand-sky flex items-center justify-center mb-5 border border-brand-sky/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-brand-navy mb-2">
                            Solusi Cerdas & Ekonomis
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Melindungi pelanggan dari risiko pembelian suku cadang imitasi dengan menghadirkan spareparts bermutu pada rentang harga bersahabat.
                        </p>
                    </div>
                </div>

                <!-- Kartu 3: Dukungan Indomobil Group -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-brand-sky-light text-brand-sky flex items-center justify-center mb-5 border border-brand-sky/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-brand-navy mb-2">
                            Jaringan Logistik Nasional
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Didukung rantai pasok dan depo distribusi modern Indomobil Group untuk ketersediaan stok yang cepat di seluruh daerah Indonesia.
                        </p>
                    </div>
                </div>

                <!-- Kartu 4: Varian Lengkap R2, R4, R6 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md hover:-translate-y-1 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-brand-sky-light text-brand-sky flex items-center justify-center mb-5 border border-brand-sky/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-brand-navy mb-2">
                            Portofolio Lengkap
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Tersedia kanvas rem, piringan rem, filter, timing belt, busi, aki INDOBATTERY, dan ban INDOTIRE untuk beragam jenis kendaraan.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- =========================================================================
         4. PENJELASAN SINGKAT SISTEM (Lapor, Tinjau, Rekap)
         ========================================================================= -->
    <section class="py-14 sm:py-20 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="max-w-3xl mb-12">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-red bg-brand-red-light px-3 py-1 rounded-full border border-brand-red/20">
                    Sistem Internal Gudang & Produksi
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy mt-3 mb-3">
                    Sistem Pencatatan Kesalahan Barang
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Aplikasi internal bagi 50-100 staf gudang dan pengawas mutu untuk mendata ketidaksesuaian barang, claim supplier, dan histori verifikasi barang secara mobile.
                </p>
            </div>

            <!-- 3 Langkah Alur Kerja Sistem -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 relative">
                
                <div class="relative bg-brand-gray p-6 sm:p-7 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-3xl font-black text-brand-sky font-mono">01</span>
                            <span class="text-xs font-bold text-brand-navy bg-white px-2.5 py-1 rounded-md border border-slate-200 shadow-2xs">
                                Input Cepat
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-brand-navy mb-2">
                            Langkah 1: Lapor
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Staf gudang memasukkan nomor part, kelompok kerusakan, supplier, serta melampirkan foto bukti kesalahan langsung melalui smartphone.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200/80 flex items-center text-xs font-semibold text-brand-sky">
                        <span>Alur Terintegrasi</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </div>

                <div class="relative bg-brand-gray p-6 sm:p-7 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-3xl font-black text-brand-sky font-mono">02</span>
                            <span class="text-xs font-bold text-brand-navy bg-white px-2.5 py-1 rounded-md border border-slate-200 shadow-2xs">
                                Verifikasi
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-brand-navy mb-2">
                            Langkah 2: Tinjau
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Supervisor dan tim kendali mutu memeriksa temuan fisik suku cadang cacat dan menentukan tindak lanjut pengembalian/klaim supplier.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200/80 flex items-center text-xs font-semibold text-brand-sky">
                        <span>Alur Terintegrasi</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </div>

                <div class="relative bg-brand-gray p-6 sm:p-7 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-3xl font-black text-brand-sky font-mono">03</span>
                            <span class="text-xs font-bold text-brand-navy bg-white px-2.5 py-1 rounded-md border border-slate-200 shadow-2xs">
                                Monitoring
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-brand-navy mb-2">
                            Langkah 3: Rekap
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Data terarsip otomatis menjadi laporan statistik komprehensif untuk evaluasi performa mutu supplier dan tindak lanjut perbaikan stok.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200/80 flex items-center text-xs font-semibold text-brand-sky">
                        <span>Alur Terintegrasi</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </div>

            </div>

            <!-- Kartu Call to Action Khusus Staf Gudang -->
            <div class="mt-12 bg-gradient-to-r from-brand-navy to-brand-navy-light rounded-2xl p-6 sm:p-8 text-white flex flex-col sm:flex-row items-center justify-between gap-6 shadow-lg">
                <div class="space-y-1 text-center sm:text-left">
                    <h3 class="text-lg sm:text-xl font-bold text-white">
                        Apakah Anda staf gudang atau tim pemeriksa?
                    </h3>
                    <p class="text-sm text-slate-300">
                        Masuk untuk mencatat laporan kesalahan barang baru atau meninjau claim supplier yang sedang berjalan.
                    </p>
                </div>
                <a href="{{ route('login') }}" 
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-white bg-brand-red hover:bg-brand-red-dark active:scale-98 transition-colors shrink-0 shadow-md min-h-[44px]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    <span>Masuk ke Akun Staf</span>
                </a>
            </div>

        </div>
    </section>

</x-public-layout>
