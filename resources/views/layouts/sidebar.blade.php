@php
    $base = 'flex items-center px-4 py-2.5 text-sm rounded-r-md border-l-4 transition';
    $on   = 'border-brand-red bg-brand-navy-light text-white font-semibold shadow-xs';
    $off  = 'border-transparent text-slate-300 hover:bg-brand-navy-light/50 hover:text-white';

    $isAdmin = auth()->user()->role === 'admin';
    $isReceiving = auth()->user()->isReceiving();
@endphp

<div x-show="sidebarOpen"
     x-transition.opacity
     @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-brand-navy-dark/70 lg:hidden"
     style="display: none;"></div>

<aside
    :class="sidebarOpen ? '' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-brand-navy transition-transform duration-200 border-r border-brand-navy-light/30
           lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0">

    <!-- Header Sidebar Mobile (Nama & ID di atas + tombol tutup) -->
    <div class="flex items-center justify-between gap-3 px-4 py-3.5 border-b border-brand-navy-light/40 bg-brand-navy-dark/40 lg:hidden">
        <div class="flex items-center gap-3 min-w-0">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-sky text-sm font-bold text-brand-navy shadow-xs">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="truncate text-xs text-slate-300">{{ $isAdmin ? 'Administrator' : auth()->user()->employee_id }}</p>
            </div>
        </div>
        <button @click="sidebarOpen = false" aria-label="Tutup menu" class="shrink-0 p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Header Sidebar Desktop (Sederhana & Bersih) -->
    <div class="hidden lg:flex items-center px-4 h-16 border-b border-brand-navy-light/40 bg-brand-navy-dark/20">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Navigasi Utama</span>
    </div>

    <nav class="flex-1 overflow-y-auto py-4 pe-3">

        <a href="{{ route('dashboard') }}"
           class="{{ $base }} {{ request()->routeIs('dashboard') ? $on : $off }}">
            Dashboard
        </a>

        <p class="px-4 pt-6 pb-2 text-[11px] font-bold uppercase tracking-wider text-brand-sky">Laporan</p>

        @unless ($isAdmin)
            <a href="{{ route('error-reports.create') }}"
            class="{{ $base }} {{ request()->routeIs('error-reports.create') ? $on : $off }}">
                Buat Laporan
            </a>
        @endunless

        <a href="{{ route('error-reports.index') }}"
        class="{{ $base }} {{ request()->routeIs('error-reports.index') ? $on : $off }}">
            {{ $isAdmin ? 'Semua Laporan' : 'Daftar Laporan' }}
        </a>

        @unless ($isReceiving)
            <p class="px-4 pt-6 pb-2 text-[11px] font-bold uppercase tracking-wider text-brand-sky">Produksi</p>

            <a href="{{ route('work-logs.index') }}"
               class="{{ $base }} {{ request()->routeIs('work-logs.*') ? $on : $off }}">
                {{ $isAdmin ? 'Semua Pekerjaan' : 'Pekerjaan' }}
            </a>
        @endunless

        @if ($isAdmin)
            <p class="px-4 pt-6 pb-2 text-[11px] font-bold uppercase tracking-wider text-brand-sky">Kelola</p>

            <a href="{{ route('admin.users.index') }}"
               class="{{ $base }} {{ request()->routeIs('admin.users.*') ? $on : $off }}">
                User
            </a>

            <a href="{{ route('admin.divisions.index') }}"
               class="{{ $base }} {{ request()->routeIs('admin.divisions.*') ? $on : $off }}">
                Divisi
            </a>

            <a href="{{ route('admin.suppliers.index') }}"
               class="{{ $base }} {{ request()->routeIs('admin.suppliers.*') ? $on : $off }}">
                Supplier
            </a>
        @endif
    </nav>

    <div class="border-t border-brand-navy-light/40 p-4 bg-brand-navy-dark/30">
        <div class="hidden lg:flex items-center gap-3 mb-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-sky text-sm font-bold text-brand-navy shadow-xs">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-300">{{ $isAdmin ? 'Administrator' : auth()->user()->employee_id }}</p>
            </div>
        </div>

        <div class="flex gap-2">
            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button type="submit"
                        class="w-full rounded-md bg-brand-red/20 hover:bg-brand-red px-3 py-2 text-xs font-semibold text-red-200 hover:text-white transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>
