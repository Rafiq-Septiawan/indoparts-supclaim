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
                    Pekerjaan Saya
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $workLogs->total() }} pekerjaan selesai
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-4">

            <form method="GET"
                  action="{{ route('work-logs.mine') }}"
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
                            <a href="{{ route('work-logs.mine') }}"
                               class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            @forelse ($workLogs as $log)
                @php
                    $totalSeconds = $log->segments
                        ->whereNotNull('ended_at')
                        ->sum(fn ($s) => $s->ended_at->timestamp - $s->started_at->timestamp);

                    $durationLabel = sprintf(
                        '%02d:%02d:%02d',
                        intdiv($totalSeconds, 3600),
                        intdiv($totalSeconds % 3600, 60),
                        $totalSeconds % 60
                    );
                @endphp
                <div class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4 sm:p-5 hover:border-slate-300/80 transition">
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
                                @if ($log->division?->name)
                                    <span class="text-slate-300">&bull;</span>
                                    <span>Dikerjakan oleh: <span class="font-semibold text-slate-700">{{ $log->division->name }}</span></span>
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

                    <div class="mt-3.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 border-t border-slate-100 pt-3 text-xs text-slate-500">
                        <span>Pekerja: <span class="font-semibold text-slate-700">{{ $log->user->name }} ({{ $log->user->employee_id }})</span></span>
                        <span>Mulai: <span class="font-medium text-slate-700">{{ $log->started_at->format('d/m/Y H:i') }}</span></span>
                        <span>Waktu kerja: <span class="font-bold text-slate-800 tabular-nums">{{ $durationLabel }}</span></span>

                        @if ($log->finished_at)
                            <span>Selesai: <span class="font-medium text-slate-700">{{ $log->finished_at->format('d/m/Y H:i') }}</span></span>
                        @endif

                        <span class="ms-auto rounded-md px-2 py-0.5 font-semibold {{ $statusColors[$log->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $statusLabels[$log->status] ?? $log->status }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-xl p-8 text-center text-gray-500">
                    Belum ada pekerjaan yang selesai.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $workLogs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
