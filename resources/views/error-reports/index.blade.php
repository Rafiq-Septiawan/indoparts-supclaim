<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-brand-navy">
                    {{ $title }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $reports->total() }} laporan
                </p>
            </div>

            @if (auth()->user()->role !== 'admin')
                <a href="{{ route('error-reports.create') }}"
                   class="shrink-0 px-4 py-2 bg-brand-red hover:bg-brand-red-dark text-white text-sm font-bold rounded-lg shadow-xs transition">
                    + Laporan
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
                        @if ($canExport)
                <form method="GET"
                      action="{{ route('error-reports.export') }}"
                      x-data="{ dari: '{{ $rentang['bulan'][0] }}', sampai: '{{ $rentang['bulan'][1] }}' }"
                      class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4 space-y-3">

                    <div>
                        <p class="text-sm font-semibold text-gray-800">Unduh Rekap Excel</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Pilih rentang tanggal, atau pakai tombol cepat.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button"
                                @click="dari = '{{ $rentang['minggu'][0] }}'; sampai = '{{ $rentang['minggu'][1] }}'"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-gray-700 hover:bg-slate-50 transition">
                            Minggu Ini
                        </button>
                        <button type="button"
                                @click="dari = '{{ $rentang['bulan'][0] }}'; sampai = '{{ $rentang['bulan'][1] }}'"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-gray-700 hover:bg-slate-50 transition">
                            Bulan Ini
                        </button>
                        <button type="button"
                                @click="dari = '{{ $rentang['tahun'][0] }}'; sampai = '{{ $rentang['tahun'][1] }}'"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-gray-700 hover:bg-slate-50 transition">
                            Tahun Ini
                        </button>
                    </div>

                    <div class="flex flex-wrap items-end gap-3">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Dari</label>
                            <input type="date" name="dari" x-model="dari" required
                                   class="rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Sampai</label>
                            <input type="date" name="sampai" x-model="sampai" required
                                   class="rounded-lg border-slate-300 text-sm">
                        </div>
                        <button type="submit"
                                class="px-4 py-2 bg-brand-navy text-white text-sm font-bold rounded-lg shadow-xs hover:opacity-90 transition">
                            Unduh Excel
                        </button>
                    </div>
                </form>
            @endif
            
            @if (session('success'))
                <div class="rounded-lg bg-green-100 border border-green-300 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @forelse ($reports as $report)
                <div class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4">

                    {{-- Baris atas: supplier dan jumlah --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold text-gray-800 truncate">
                                    {{ $report->supplier->name }}
                                </p>

                                <span class="shrink-0 rounded px-1.5 py-0.5 text-xs font-medium
                                    {{ $report->supplier->type === 'impor' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ ucfirst($report->supplier->type) }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ \Illuminate\Support\Carbon::parse($report->report_date)->format('d/m/Y') }}
                                &middot; {{ $report->group->name }}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <p class="text-lg font-semibold text-gray-800 leading-none">
                                {{ $report->quantity }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ ucfirst($report->unit) }}
                            </p>
                        </div>
                    </div>

                    {{-- Penanda: pelapor membantu dari divisi lain --}}
                    @if ($report->division_id !== $report->group->division_id)
                        <p class="mt-2 inline-block rounded bg-amber-100 px-2 py-0.5 text-xs text-amber-800">
                            Bantuan dari divisi {{ $report->division->name }}
                        </p>
                    @endif

                    {{-- Keterangan --}}
                    @if ($report->notes)
                        <p class="mt-2 text-sm text-gray-600">
                            {{ \Illuminate\Support\Str::limit($report->notes, 120) }}
                        </p>
                    @endif

                    {{-- Baris bawah: pelapor, kontainer, foto, edit --}}
                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-t pt-3 text-xs text-gray-500">
                        @if ($showReporter)
                            <span>Pelapor: <span class="font-medium text-gray-700">{{ $report->user->name }}</span></span>
                        @endif

                        @if ($report->container_number)
                            <span>Kontainer: <span class="font-medium text-gray-700">{{ $report->container_number }}</span></span>
                        @endif

                        @if ($report->photos_count > 0)
                            <span>{{ $report->photos_count }} foto</span>
                        @endif

                        @if ($editAll || ($editGroupId && (int) $report->group_id === $editGroupId))
                            <a href="{{ route('error-reports.edit', $report) }}"
                               class="ms-auto font-semibold text-brand-navy hover:text-brand-red transition">
                                Edit
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-xl p-8 text-center text-gray-500">
                    Belum ada laporan.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</x-app-layout>