<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-brand-navy leading-tight">
                    Dashboard Karyawan
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Sistem Pencatatan Kesalahan Barang & Pekerjaan Gudang
                </p>
            </div>
            <div class="inline-flex items-center gap-2 self-start sm:self-auto px-3 py-1 rounded-full bg-brand-sky-light text-brand-navy text-xs font-semibold border border-brand-sky/30">
                <span class="w-2 h-2 rounded-full bg-brand-red"></span>
                <span>PT Indoparts</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Banner Sambutan Karyawan (Simpel, Bersih, Format Internal Perusahaan) -->
            <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-navy text-lg font-bold text-white shadow-xs">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div>
                        <h3 class="text-base sm:text-lg font-bold text-brand-navy">
                            Selamat Datang, {{ auth()->user()->name }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                            ID Karyawan: <span class="font-semibold text-slate-800">{{ auth()->user()->employee_id }}</span>
                            @if (auth()->user()->role === 'admin')
                                &bull; <span class="text-brand-red font-semibold">Administrator</span>
                            @elseif (auth()->user()->activePlacement)
                                &bull; Divisi: <span class="font-medium text-slate-800">{{ auth()->user()->activePlacement->division?->name ?? '-' }}</span>
                                &bull; Kelompok: <span class="font-medium text-slate-800">{{ auth()->user()->activePlacement->group?->name ?? '-' }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-start md:self-auto">
                    <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Status Akun: Aktif
                    </span>
                </div>
            </div>

            <!-- Kartu Navigasi Cepat Karyawan -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Kartu 1: Laporan Kesalahan Barang -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between hover:border-brand-sky/60 transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-red bg-brand-red-light px-2.5 py-1 rounded border border-brand-red/20">
                                Laporan Kesalahan
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-brand-navy mb-1.5">
                            Pencatatan Masalah Barang
                        </h4>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Catat ketidaksesuaian barang dari supplier (lokal/impor), jumlah salah, nomor kontainer, dan bukti foto dokumentasi.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                        @if (auth()->user()->role !== 'admin')
                            <a href="{{ route('error-reports.create') }}" 
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold text-white bg-brand-red hover:bg-brand-red-dark transition shadow-xs">
                                <span>+ Buat Laporan</span>
                            </a>
                        @endif
                        <a href="{{ route('error-reports.index') }}" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-brand-navy bg-brand-sky-light hover:bg-brand-sky/20 transition">
                            <span>Daftar Laporan</span>
                        </a>
                    </div>
                </div>

                <!-- Kartu 2: Pekerjaan Gudang / Produksi -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between hover:border-brand-sky/60 transition">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-brand-navy bg-brand-sky-light px-2.5 py-1 rounded border border-brand-sky/30">
                                Produksi & Gudang
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-brand-navy mb-1.5">
                            Pekerjaan Picking & Set
                        </h4>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Pencatatan waktu kerja, pelacakan kode SPK, kuantitas item, serta pemantauan durasi pengerjaan harian.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                        <a href="{{ route('work-logs.index') }}" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold text-white bg-brand-navy hover:bg-brand-navy-light transition shadow-xs">
                            <span>Buka Pekerjaan</span>
                        </a>
                    </div>
                </div>

                @if (auth()->user()->role === 'admin')
                    <!-- Kartu 3: Kelola Master Data (Admin) -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between hover:border-brand-sky/60 transition">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-700 bg-slate-100 px-2.5 py-1 rounded border border-slate-200">
                                    Administrasi
                                </span>
                            </div>
                            <h4 class="text-base font-bold text-brand-navy mb-1.5">
                                Manajemen Master Data
                            </h4>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                Pengelolaan akun karyawan, divisi gudang, kelompok kerja operasional, dan data mitra supplier.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                            <a href="{{ route('admin.users.index') }}" 
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                                User
                            </a>
                            <a href="{{ route('admin.divisions.index') }}" 
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                                Divisi
                            </a>
                            <a href="{{ route('admin.suppliers.index') }}" 
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                                Supplier
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Kartu 3: Profil Saya (User) -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-xs flex flex-col justify-between hover:border-brand-sky/60 transition">
                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-xs font-bold uppercase tracking-wider text-brand-sky bg-brand-sky-light px-2.5 py-1 rounded border border-brand-sky/30">
                                    Akun Karyawan
                                </span>
                            </div>
                            <h4 class="text-base font-bold text-brand-navy mb-1.5">
                                Profil & Keamanan
                            </h4>
                            <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                Kelola informasi akun dan perbarui kata sandi akun internal Anda demi keamanan akses sistem.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                            <a href="{{ route('profile.edit') }}" 
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-brand-navy bg-brand-sky-light hover:bg-brand-sky/20 transition">
                                <span>Pengaturan Profil</span>
                            </a>
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
