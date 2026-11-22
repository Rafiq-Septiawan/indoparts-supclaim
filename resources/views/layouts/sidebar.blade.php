@php
    $base = 'flex items-center px-4 py-2.5 text-sm rounded-r-md border-l-4 transition';
    $on   = 'border-amber-400 bg-slate-800 text-white font-medium';
    $off  = 'border-transparent text-slate-400 hover:bg-slate-800/60 hover:text-white';

    $isAdmin = auth()->user()->role === 'admin';
@endphp

<div x-show="sidebarOpen"
     x-transition.opacity
     @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden"
     style="display: none;"></div>

<aside
    :class="sidebarOpen ? '' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-slate-900 transition-transform duration-200
           lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0">

    <div class="flex items-center justify-between px-4 h-16 border-b border-slate-800">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-amber-400 text-slate-900 font-bold">I</span>
            <span class="leading-tight">
                <span class="block text-sm font-semibold tracking-wide text-white">INDOPARTS</span>
                <span class="block text-xs text-slate-500">Catatan Kesalahan Barang</span>
            </span>
        </a>

        <button @click="sidebarOpen = false" aria-label="Tutup menu" class="lg:hidden p-1 text-slate-400 hover:text-white">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto py-4 pe-3">

        <a href="{{ route('dashboard') }}"
           class="{{ $base }} {{ request()->routeIs('dashboard') ? $on : $off }}">
            Dashboard
        </a>

        <p class="px-4 pt-6 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-600">Laporan</p>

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

        <p class="px-4 pt-6 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-600">Produksi</p>

        <a href="{{ route('work-logs.index') }}"
           class="{{ $base }} {{ request()->routeIs('work-logs.*') ? $on : $off }}">
            {{ $isAdmin ? 'Semua Pekerjaan' : 'Pekerjaan' }}
        </a>

        @if ($isAdmin)
            <p class="px-4 pt-6 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-600">Kelola</p>

            <a href="{{ route('admin.users.index') }}"
               class="{{ $base }} {{ request()->routeIs('admin.users.*') ? $on : $off }}">
                User
            </a>

            <a href="{{ route('admin.divisions.index') }}"
               class="{{ $base }} {{ request()->routeIs('admin.divisions.*') ? $on : $off }}">
                Divisi
            </a>

            <a href="{{ route('admin.groups.index') }}"
               class="{{ $base }} {{ request()->routeIs('admin.groups.*') ? $on : $off }}">
                Kelompok
            </a>

            <a href="{{ route('admin.suppliers.index') }}"
               class="{{ $base }} {{ request()->routeIs('admin.suppliers.*') ? $on : $off }}">
                Supplier
            </a>
        @endif
    </nav>

    <div class="border-t border-slate-800 p-4">
        <div class="flex items-center gap-3 mb-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-700 text-sm font-semibold text-white">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500">{{ $isAdmin ? 'Admin' : auth()->user()->employee_id }}</p>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('profile.edit') }}"
               class="flex-1 rounded-md bg-slate-800 px-3 py-2 text-center text-xs text-slate-300 hover:text-white">
                Profil
            </a>

            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button type="submit"
                        class="w-full rounded-md bg-slate-800 px-3 py-2 text-xs text-slate-300 hover:text-white">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>