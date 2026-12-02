@php
    $typeLabels = ['picking' => 'Picking', 'set' => 'Set'];
    $typeColors = [
        'picking' => 'bg-sky-100 text-sky-700',
        'set'     => 'bg-emerald-100 text-emerald-700',
    ];

    $statusLabels = ['running' => 'Berjalan', 'on_hold' => 'Ditahan', 'done' => 'Selesai'];
    $statusColors = [
        'running' => 'bg-green-100 text-green-800',
        'on_hold' => 'bg-amber-100 text-amber-800',
        'done'    => 'bg-gray-100 text-gray-700',
    ];
@endphp

<x-app-layout>
        <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-brand-navy">
                    {{ $title }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $workLogs->total() }} pekerjaan
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap gap-2">
                @if ($canStartPicking)
                    <a
                        href="{{ route('work-logs.picking.create') }}"
                        class="px-4 py-2 bg-brand-navy hover:bg-brand-navy-light text-white text-sm font-bold rounded-lg shadow-xs transition"
                    >
                        Mulai Picking
                    </a>
                @endif

                @if ($canStartSet)
                    <a
                        href="{{ route('work-logs.set.create') }}"
                        class="px-4 py-2 bg-brand-red hover:bg-brand-red-dark text-white text-sm font-bold rounded-lg shadow-xs transition"
                    >
                        Mulai Set
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">

            @if ($isAdmin)
                @php
                    $namaBulan = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                    ];
                    $hasActiveFilter = $filters['division_id'] || $filters['bulan'] || $filters['tahun'];
                @endphp

                <form method="GET"
                      action="{{ route('work-logs.index') }}"
                      class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        <div>
                            <label for="division_id" class="block text-xs font-medium text-gray-600 mb-1">Divisi</label>
                            <select name="division_id" id="division_id" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="">Semua Divisi</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}" @selected((int) $filters['division_id'] === $division->id)>
                                        {{ $division->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="bulan" class="block text-xs font-medium text-gray-600 mb-1">Bulan</label>
                            <select name="bulan" id="bulan" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="">Semua Bulan</option>
                                @foreach ($namaBulan as $num => $label)
                                    <option value="{{ $num }}" @selected((int) $filters['bulan'] === $num)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="tahun" class="block text-xs font-medium text-gray-600 mb-1">Tahun</label>
                            <select name="tahun" id="tahun" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="">Semua Tahun</option>
                                @foreach ($years as $year)
                                    <option value="{{ $year }}" @selected((int) $filters['tahun'] === (int) $year)>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit"
                                    class="flex-1 px-4 py-2 bg-brand-navy hover:bg-brand-navy-light text-white text-sm font-semibold rounded-lg shadow-xs transition">
                                Filter
                            </button>
                            @if ($hasActiveFilter)
                                <a href="{{ route('work-logs.index') }}"
                                   class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
                                    Reset
                                </a>
                            @else
                                <a href="{{ route('work-logs.index') }}"
                                   class="px-3 py-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-600 text-sm font-semibold rounded-lg transition">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            @else
                <form method="GET"
                      action="{{ route('work-logs.index') }}"
                      class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4">
                    <label for="q" class="block text-xs font-medium text-gray-600 mb-1.5">
                        Cari Kode SPK (ketik belakang kode SPK)
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="search"
                               name="q"
                               id="q"
                               value="{{ $search }}"
                               placeholder="Contoh: 001 atau SPK-001"
                               class="flex-1 rounded-lg border-slate-300 text-sm uppercase focus:border-brand-sky focus:ring-brand-sky">
                        <div class="flex items-center gap-2">
                            <button type="submit"
                                    class="flex-1 sm:flex-none px-4 py-2 bg-brand-navy hover:bg-brand-navy-light text-white text-sm font-semibold rounded-lg shadow-xs transition">
                                Cari
                            </button>
                            @if ($search !== '')
                                <a href="{{ route('work-logs.index') }}"
                                   class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            @endif

            @if (session('success'))
            
                <div class="rounded-lg bg-green-100 border border-green-300 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg bg-red-100 border border-red-300 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @forelse ($workLogs as $log)
             @php
                    $closedSeconds = $log->segments
                        ->whereNotNull('ended_at')
                        ->sum(fn ($s) => $s->ended_at->timestamp - $s->started_at->timestamp);

                    $openSince = $log->segments->whereNull('ended_at')->first()?->started_at->timestamp;
                @endphp
                <div class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4">

                    {{-- Baris atas: nama item dan jumlah --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold text-gray-800 truncate">
                                    {{ $log->item_name }}
                                </p>

                                <span class="shrink-0 rounded px-1.5 py-0.5 text-xs font-medium {{ $typeColors[$log->type] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $typeLabels[$log->type] ?? $log->type }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 mt-0.5">
                                Kode: <span class="font-medium text-gray-700">{{ $log->spk_code }}</span>
                                &middot; {{ $log->division?->name }}
                                @if ($log->work_filter)
                                    &middot; <span class="font-medium text-brand-navy">{{ $log->work_filter }}</span>
                                @endif
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <p class="text-lg font-semibold text-gray-800 leading-none">
                                {{ $log->quantity }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">pcs</p>
                        </div>
                    </div>

                    {{-- Baris bawah: pekerja, status, waktu --}}
                    <div
                        class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-t pt-3 text-xs text-gray-500"
                        x-data="{
                            base: {{ $closedSeconds }},
                            since: {{ $openSince ?? 'null' }},
                            offset: {{ now()->timestamp }} * 1000 - Date.now(),
                            tick: Date.now(),
                            get seconds() {
                                if (!this.since) return this.base;
                                const nowSec = Math.floor((this.tick + this.offset) / 1000);
                                return this.base + Math.max(0, nowSec - this.since);
                            },
                            get label() {
                                const s = this.seconds;
                                return [Math.floor(s / 3600), Math.floor((s % 3600) / 60), s % 60]
                                    .map(n => String(n).padStart(2, '0'))
                                    .join(':');
                            }
                        }"
                        x-init="if (since) setInterval(() => tick = Date.now(), 1000)">
                        <span>Pekerja: <span class="font-medium text-gray-700">{{ $log->user->name }}</span></span>

                        <span>Mulai: <span class="font-medium text-gray-700">{{ $log->started_at->format('d/m/Y H:i') }}</span></span>
                        <span>Waktu kerja: <span class="font-semibold text-gray-800 tabular-nums" x-text="label">00:00:00</span></span>

                        @if ($log->finished_at)
                            <span>Selesai: <span class="font-medium text-gray-700">{{ $log->finished_at->format('d/m/Y H:i') }}</span></span>
                        @endif

                        <span class="ms-auto rounded px-1.5 py-0.5 font-medium {{ $statusColors[$log->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusLabels[$log->status] ?? $log->status }}
                        </span>
                    </div>
                    
                    {{-- Tombol aksi: hanya pemilik, hanya jika belum selesai --}}
                    @if ($log->user_id === auth()->id() && $log->status !== 'done')
                        <div class="mt-3 flex flex-col sm:flex-row gap-2 border-t pt-3">
                            @if ($log->status === 'running')
                                <form action="{{ route('work-logs.hold', $log) }}" method="POST" class="w-full sm:w-auto">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-lg shadow-xs transition">
                                        Hold
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('work-logs.resume', $log) }}" method="POST" class="w-full sm:w-auto">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-brand-sky hover:bg-brand-sky-dark text-white text-sm font-bold rounded-lg shadow-xs transition">
                                        Lanjutkan
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('work-logs.confirm', $log) }}" method="POST"
                                onsubmit="return confirm('Konfirmasi pekerjaan ini selesai?')" class="w-full sm:w-auto">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-lg shadow-xs transition">
                                    Konfirmasi
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-xl p-8 text-center text-gray-500">
                    Belum ada pekerjaan.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $workLogs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>