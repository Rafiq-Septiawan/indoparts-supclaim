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

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-4">

            @if ($showFilters)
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
                    $isSet = $log->type === 'set';
                    $participants = $isSet
                        ? collect([$log])->merge($log->joiners)
                        : collect([$log]);
                    $myLog = $participants->firstWhere('user_id', auth()->id());

                    $overallStatus = $log->status;
                    if ($isSet && $log->status !== 'done') {
                        $overallStatus = $participants->contains('status', 'running') ? 'running' : 'on_hold';
                    }

                    $workedByDivisions = $isSet
                        ? ($participants->pluck('division.name')->filter()->unique()->join(', ') ?: $log->division?->name)
                        : $log->division?->name;

                    $closedSeconds = $log->segments
                        ->whereNotNull('ended_at')
                        ->sum(fn ($s) => $s->ended_at->timestamp - $s->started_at->timestamp);

                    $openSince = $log->segments->whereNull('ended_at')->first()?->started_at->timestamp;
                @endphp
                <div class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4 sm:p-5 hover:border-slate-300/80 transition">

                    {{-- Baris atas: nama item, detail divisi, dan jumlah --}}
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-base font-bold text-slate-800 truncate">
                                    {{ $log->item_name }}
                                </p>

                                <span class="shrink-0 rounded-md px-2 py-0.5 text-xs font-semibold {{ $typeColors[$log->type] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $typeLabels[$log->type] ?? $log->type }}
                                </span>
                            </div>

                            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                <span>Kode: <span class="font-semibold text-slate-700">{{ $log->spk_code }}</span></span>
                                @if ($log->work_filter)
                                    <span class="text-slate-300">&bull;</span>
                                    <span>Pekerjaan: <span class="font-semibold text-brand-navy">{{ $log->work_filter }}</span></span>
                                @endif
                                @if ($workedByDivisions)
                                    <span class="text-slate-300">&bull;</span>
                                    <span>Dikerjakan oleh: <span class="font-semibold text-slate-700">{{ $workedByDivisions }}</span></span>
                                @endif
                            </div>
                        </div>

                        <div class="shrink-0 text-right pl-2">
                            <p class="text-xl font-bold text-slate-800 leading-none tabular-nums">
                                {{ $log->quantity }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1">pcs</p>
                        </div>
                    </div>

                    @if ($isSet)
                        {{-- Ringkasan waktu & status set --}}
                        <div class="mt-3.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 border-t border-slate-100 pt-3 text-xs text-slate-500">
                            <span>Mulai: <span class="font-medium text-slate-700">{{ $log->started_at->format('d/m/Y H:i') }}</span></span>

                            @if ($log->finished_at)
                                <span>Selesai: <span class="font-medium text-slate-700">{{ $log->finished_at->format('d/m/Y H:i') }}</span></span>
                            @endif

                            <span>Pekerja: <span class="font-medium text-slate-700">{{ $participants->count() }} orang</span></span>

                            <span class="ms-auto rounded-md px-2 py-0.5 text-xs font-semibold {{ $statusColors[$overallStatus] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $statusLabels[$overallStatus] ?? $overallStatus }}
                            </span>
                        </div>

                        {{-- Daftar pekerja yang tergabung dalam set ini --}}
                        <div class="mt-3 space-y-2">
                            @foreach ($participants as $participant)
                                @php
                                    $pClosedSeconds = $participant->segments
                                        ->whereNotNull('ended_at')
                                        ->sum(fn ($s) => $s->ended_at->timestamp - $s->started_at->timestamp);

                                    $pOpenSince = $participant->segments->whereNull('ended_at')->first()?->started_at->timestamp;
                                @endphp
                                <div
                                    class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1.5 rounded-lg bg-slate-50 border border-slate-100 px-3.5 py-2.5 text-xs text-slate-600"
                                    x-data="{
                                        base: {{ $pClosedSeconds }},
                                        since: {{ $pOpenSince ?? 'null' }},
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
                                    <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                        <span class="font-semibold text-slate-800">{{ $participant->user->name }}</span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span>ID: <span class="font-medium text-slate-700">{{ $participant->user->employee_id }}</span></span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span class="font-medium text-slate-600">{{ $participant->division?->name }}</span>
                                    </div>
                                    <div class="flex items-center gap-2.5">
                                        <span class="font-bold text-slate-800 tabular-nums" x-text="label">00:00:00</span>
                                        <span class="rounded-md px-2 py-0.5 font-semibold {{ $statusColors[$participant->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $statusLabels[$participant->status] ?? $participant->status }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Tombol aksi set --}}
                        @if (!$isAdmin && $overallStatus !== 'done')
                            @if ($myLog && $myLog->status !== 'done')
                                <div class="mt-3.5 flex flex-wrap items-center gap-2.5 border-t border-slate-100 pt-3">
                                    @if ($myLog->status === 'running')
                                        <form action="{{ route('work-logs.hold', $myLog) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                                Hold
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('work-logs.resume', $myLog) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 bg-brand-sky hover:bg-brand-sky-dark text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                                Lanjutkan
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('work-logs.confirm', $myLog) }}" method="POST"
                                        onsubmit="return confirm('Konfirmasi set ini selesai untuk semua pekerja yang tergabung?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                            Konfirmasi
                                        </button>
                                    </form>

                                    <form action="{{ route('work-logs.leave', $myLog) }}" method="POST"
                                        onsubmit="return confirm('Keluar dari pekerjaan set ini?')" class="ms-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-4 py-2 bg-brand-red hover:bg-brand-red-dark text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @elseif (!$myLog && $canStartSet)
                                <div class="mt-3.5 flex flex-wrap items-center gap-2.5 border-t border-slate-100 pt-3">
                                    <form action="{{ route('work-logs.join', $log) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-4 py-2 bg-brand-navy hover:bg-brand-navy-light text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                            New
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endif
                    @else
                        {{-- Baris bawah minimalis: pekerja tunggal, waktu, status (Picking) --}}
                        <div
                            class="mt-3.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 border-t border-slate-100 pt-3 text-xs text-slate-500"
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
                            <span>Pekerja: <span class="font-semibold text-slate-800">{{ $log->user->name }}</span> <span class="text-slate-400">({{ $log->user->employee_id }})</span></span>

                            <span>Mulai: <span class="font-medium text-slate-700">{{ $log->started_at->format('d/m/Y H:i') }}</span></span>

                            @if ($log->finished_at)
                                <span>Selesai: <span class="font-medium text-slate-700">{{ $log->finished_at->format('d/m/Y H:i') }}</span></span>
                            @endif

                            <div class="ms-auto flex items-center gap-2.5">
                                <span class="font-bold text-slate-800 tabular-nums" x-text="label">00:00:00</span>
                                <span class="rounded-md px-2 py-0.5 font-semibold {{ $statusColors[$log->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$log->status] ?? $log->status }}
                                </span>
                            </div>
                        </div>

                        {{-- Tombol aksi picking: hanya pemilik tunggal, tanpa tombol New --}}
                        @if (!$isAdmin && $log->user_id === auth()->id() && $log->status !== 'done')
                            <div class="mt-3.5 flex flex-wrap items-center gap-2.5 border-t border-slate-100 pt-3">
                                @if ($log->status === 'running')
                                    <form action="{{ route('work-logs.hold', $log) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                            Hold
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('work-logs.resume', $log) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center px-4 py-2 bg-brand-sky hover:bg-brand-sky-dark text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                            Lanjutkan
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('work-logs.confirm', $log) }}" method="POST"
                                    onsubmit="return confirm('Konfirmasi pekerjaan ini selesai?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold rounded-lg shadow-xs transition">
                                        Konfirmasi
                                    </button>
                                </form>
                            </div>
                        @endif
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