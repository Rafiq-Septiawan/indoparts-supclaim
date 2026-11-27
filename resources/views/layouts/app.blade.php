<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'INDOPARTS') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#F5F7FB]">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-[#F5F7FB] lg:flex">

            @include('layouts.sidebar')

            <div class="flex-1 min-w-0 flex flex-col">

                <!-- Top Navbar: Logo + Teks Portal Karyawan (Tampil di Desktop & HP) -->
                <header class="sticky top-0 z-30 flex items-center justify-between bg-white border-b border-slate-200 px-4 sm:px-6 h-16 shadow-xs">
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = true" aria-label="Buka menu" class="lg:hidden p-2 rounded-lg text-slate-600 hover:text-brand-navy hover:bg-slate-100 transition focus:outline-hidden">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h10M4 17h16" />
                            </svg>
                        </button>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 sm:gap-3">
                            <img src="{{ asset('images/logo-indoparts.png') }}" alt="INDOPARTS" class="h-7 sm:h-8 w-auto object-contain">
                            <span class="hidden sm:inline-block h-5 w-px bg-slate-300"></span>
                            <span class="text-xs sm:text-sm font-bold text-brand-navy tracking-tight">Portal Karyawan</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden sm:flex flex-col text-right">
                            <span class="text-xs font-semibold text-slate-800 truncate max-w-[150px]">{{ auth()->user()->name }}</span>
                            <span class="text-[11px] text-slate-500">{{ auth()->user()->role === 'admin' ? 'Administrator' : auth()->user()->employee_id }}</span>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-navy text-xs font-bold text-white hover:bg-brand-navy-light transition shadow-2xs" title="Profil">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </a>
                    </div>
                </header>

                @isset($header)
                    <div class="bg-white border-b border-slate-200 shadow-xs">
                        <div class="max-w-7xl mx-auto py-4 sm:py-5 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
