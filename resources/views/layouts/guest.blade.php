<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk Sistem - PT Indoparts' }}</title>
    <meta name="theme-color" content="#1F2A5C">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-800 bg-gradient-to-br from-[#EEF4FB] via-[#F4F8FC] to-[#DFEDF9] min-h-screen flex flex-col justify-between selection:bg-brand-sky selection:text-white">

    <!-- Header Sederhana: Logo & Tautan Kembali ke Beranda -->
    <header class="w-full bg-white/80 backdrop-blur-md border-b border-slate-200/80 py-3 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 focus:outline-hidden focus:ring-2 focus:ring-brand-sky rounded-md p-1" aria-label="Kembali ke Beranda PT Indoparts">
                <img src="{{ asset('images/logo-indoparts.png') }}" 
                     alt="Logo PT Indoparts" 
                     class="h-10 sm:h-12 w-auto object-contain">
            </a>

            <a href="{{ route('home') }}" 
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-brand-navy hover:bg-slate-100 px-3 py-2 rounded-lg transition-colors min-h-[44px]">
                <svg class="w-4 h-4 text-brand-sky" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </header>

    <!-- Konten Utama (Form Login di Tengah) -->
    <main class="flex-grow flex items-center justify-center p-4 sm:p-6 lg:p-8">
        {{ $slot }}
    </main>

    <!-- Footer Tipis -->
    <footer class="py-4 text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} PT Indoparts. Sistem Pencatatan Kesalahan Barang.</p>
    </footer>

</body>
</html>
