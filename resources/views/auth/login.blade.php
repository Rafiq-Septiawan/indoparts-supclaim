<x-guest-layout>
    <x-slot:title>Masuk Sistem - PT Indoparts</x-slot:title>

    <div class="w-full max-w-md mx-auto">
        
        <!-- Logo di Atas Kartu -->
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-block group focus:outline-hidden focus:ring-2 focus:ring-brand-sky rounded-lg p-1" aria-label="Beranda PT Indoparts">
                <img src="{{ asset('images/logo-indoparts.png') }}" 
                     alt="Logo PT Indoparts" 
                     class="h-12 sm:h-14 w-auto mx-auto object-contain transition-transform group-hover:scale-102">
            </a>
            <h1 class="text-xl sm:text-2xl font-black text-brand-navy mt-3 tracking-tight">
                Sistem Pencatatan Kesalahan Barang
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Silakan masuk menggunakan akun ID Karyawan Anda
            </p>
        </div>

        <!-- Kartu Form Login -->
        <div class="bg-white rounded-2xl shadow-xl shadow-brand-navy/5 border border-slate-200/90 p-6 sm:p-8">
            
            <!-- Status Session (jika ada pesan status) -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Kotak Pesan Error Validasi (Merah Muda Jelas di Atas Form) -->
            @if (isset($errors) && $errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 border border-brand-red/30 text-brand-red text-sm flex items-start gap-3 shadow-xs" role="alert">
                    <svg class="w-5 h-5 text-brand-red shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="font-bold text-brand-red text-sm">Gagal Masuk</p>
                        @if ($errors->has('employee_id'))
                            <p class="mt-0.5 text-red-700 leading-snug">{{ $errors->first('employee_id') }}</p>
                        @elseif ($errors->has('password'))
                            <p class="mt-0.5 text-red-700 leading-snug">{{ $errors->first('password') }}</p>
                        @else
                            <p class="mt-0.5 text-red-700 leading-snug">ID karyawan atau password salah.</p>
                        @endif
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- ID Karyawan -->
                <div>
                    <label for="employee_id" class="block text-sm font-bold text-brand-navy mb-1.5">
                        ID Karyawan
                    </label>
                    <div class="relative">
                        <input id="employee_id" 
                               type="text" 
                               name="employee_id" 
                               value="{{ old('employee_id') }}" 
                               required 
                               autofocus 
                               autocomplete="username" 
                               inputmode="text"
                               placeholder="Masukkan ID karyawan Anda"
                               class="w-full h-12 min-h-[48px] px-4 text-base text-slate-800 rounded-xl border {{ isset($errors) && $errors->has('employee_id') ? 'border-red-400 bg-red-50/30' : 'border-slate-300' }} focus:border-brand-sky focus:ring-2 focus:ring-brand-sky/20 transition-colors shadow-2xs placeholder:text-slate-400">
                    </div>
                </div>

                <!-- Password dengan Alpine.js Show/Hide Toggle -->
                <div x-data="{ showPassword: false }">
                    <label for="password" class="block text-sm font-bold text-brand-navy mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input id="password" 
                               :type="showPassword ? 'text' : 'password'" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="Masukkan password Anda"
                               class="w-full h-12 min-h-[48px] pl-4 pr-12 text-base text-slate-800 rounded-xl border {{ isset($errors) && $errors->has('password') ? 'border-red-400 bg-red-50/30' : 'border-slate-300' }} focus:border-brand-sky focus:ring-2 focus:ring-brand-sky/20 transition-colors shadow-2xs placeholder:text-slate-400">
                        
                        <!-- Tombol Tampilkan/Sembunyikan Password -->
                        <button type="button" 
                                @click="showPassword = !showPassword"
                                class="absolute right-1 top-1/2 -translate-y-1/2 min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-400 hover:text-brand-navy focus:outline-hidden focus:text-brand-navy transition-colors"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Lihat password'">
                            <!-- Ikon Mata Terbuka -->
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <!-- Ikon Mata Tertutup / Silang -->
                            <svg x-show="showPassword" x-cloak class="w-5 h-5 text-brand-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me (Ingat Saya) -->
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer min-h-[32px]">
                        <input id="remember_me" 
                               type="checkbox" 
                               name="remember"
                               class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-sky transition-colors cursor-pointer">
                        <span class="ms-2.5 text-sm font-medium text-slate-600 select-none">Ingat saya</span>
                    </label>
                </div>

                <!-- Tombol Masuk Lebar Penuh (Warna Merah) -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full min-h-[48px] h-12 px-6 rounded-xl font-bold text-base text-white bg-brand-red hover:bg-brand-red-dark active:scale-98 transition-all duration-150 shadow-md shadow-brand-red/25 flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>Masuk</span>
                    </button>
                </div>
            </form>

            <!-- Teks Bantuan -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Lupa password? <span class="font-semibold text-slate-700">Hubungi admin.</span>
                </p>
            </div>

        </div>

        <!-- Catatan Keamanan Tambahan -->
        <p class="text-center text-xs text-slate-400 mt-4">
            Akses dibatasi hanya untuk personel berwenang PT Indoparts.
        </p>

    </div>
</x-guest-layout>
