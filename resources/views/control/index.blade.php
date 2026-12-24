<x-app-layout>
    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Header --}}
            <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-lg sm:text-xl font-bold text-brand-navy">
                        Kontrol User {{ $isProduksi ? 'Produksi 1 & 2' : 'Receiving' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                        Kelola dan kontrol pekerjaan seluruh user pada divisi {{ $isProduksi ? 'Produksi 1 & Produksi 2' : 'Receiving' }}.
                    </p>
                </div>

                @if ($divisions->count() > 1)
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('control.index') }}"
                           class="px-3.5 py-2 rounded-lg text-xs font-semibold border transition {{ $selectedDivisionId === null ? 'bg-brand-navy text-white border-brand-navy' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                            Semua Divisi
                        </a>
                        @foreach ($divisions as $div)
                            <a href="{{ route('control.index', ['division_id' => $div->id]) }}"
                               class="px-3.5 py-2 rounded-lg text-xs font-semibold border transition {{ $selectedDivisionId === $div->id ? 'bg-brand-navy text-white border-brand-navy' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
                                {{ $div->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-brand-red font-medium">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-brand-red">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Panel Kontrol Massal (Mulai Semua, Hold Semua, Lanjutkan Semua, Konfirmasi Semua, Delete Semua) --}}
            <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-xs space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-brand-navy">Aksi Massal Semua User</h2>
                        <p class="text-xs text-slate-500">Berlaku untuk {{ $users->count() }} user aktif yang ditampilkan di bawah.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('control.hold-all') }}">
                            @csrf
                            <input type="hidden" name="division_id" value="{{ $selectedDivisionId }}">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg text-xs font-bold text-amber-900 bg-amber-100 hover:bg-amber-200 border border-amber-300 transition">
                                Hold Semua
                            </button>
                        </form>

                        <form method="POST" action="{{ route('control.resume-all') }}">
                            @csrf
                            <input type="hidden" name="division_id" value="{{ $selectedDivisionId }}">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg text-xs font-bold text-sky-900 bg-sky-100 hover:bg-sky-200 border border-sky-300 transition">
                                Lanjutkan Semua
                            </button>
                        </form>

                        <form method="POST" action="{{ route('control.confirm-all') }}"
                              onsubmit="return confirm('Konfirmasi selesai semua pekerjaan aktif pada daftar user ini?')">
                            @csrf
                            <input type="hidden" name="division_id" value="{{ $selectedDivisionId }}">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition shadow-xs">
                                Konfirmasi Semua
                            </button>
                        </form>

                        <form method="POST" action="{{ route('control.delete-all') }}"
                              onsubmit="return confirm('Hapus semua pekerjaan aktif (running / on hold) pada daftar user ini?')">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="division_id" value="{{ $selectedDivisionId }}">
                            <button type="submit"
                                    class="px-4 py-2 rounded-lg text-xs font-bold text-white bg-brand-red hover:bg-brand-red-dark transition shadow-xs">
                                Delete Semua
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Form Mulai Semua --}}
                <form method="POST" action="{{ route('control.start-all') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                    @csrf
                    <input type="hidden" name="division_id" value="{{ $selectedDivisionId }}">

                    <div>
                        <label for="bulk_type" class="block text-xs font-semibold text-slate-600 mb-1">Tipe</label>
                        <select id="bulk_type" name="type" required class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="picking" @selected(old('type') === 'picking')>Picking</option>
                            <option value="set" @selected(old('type') === 'set')>Set</option>
                        </select>
                    </div>

                    <div>
                        <label for="bulk_spk" class="block text-xs font-semibold text-slate-600 mb-1">Kode SPK</label>
                        <input id="bulk_spk" type="text" name="spk_code" value="{{ old('spk_code') }}" required
                               placeholder="Contoh: SPK-001"
                               class="w-full rounded-lg border-slate-300 text-sm uppercase">
                    </div>

                    <div>
                        <label for="bulk_item" class="block text-xs font-semibold text-slate-600 mb-1">Nama Item</label>
                        <input id="bulk_item" type="text" name="item_name" value="{{ old('item_name') }}" required
                               placeholder="Nama barang"
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    <div>
                        <label for="bulk_qty" class="block text-xs font-semibold text-slate-600 mb-1">Quantity</label>
                        <input id="bulk_qty" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required
                               class="w-full rounded-lg border-slate-300 text-sm">
                    </div>

                    @if ($isProduksi)
                        <div>
                            <label for="bulk_filter" class="block text-xs font-semibold text-slate-600 mb-1">Filter Produksi</label>
                            <select id="bulk_filter" name="work_filter" required class="w-full rounded-lg border-slate-300 text-sm">
                                @foreach (\App\Models\WorkLog::WORK_FILTERS as $wf)
                                    <option value="{{ $wf }}" @selected(old('work_filter') === $wf)>{{ $wf }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="{{ $isProduksi ? '' : 'lg:col-span-2' }}">
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-lg text-xs font-bold text-white bg-brand-navy hover:bg-brand-navy-light transition shadow-xs">
                            Mulai Semua
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar User Per Divisi --}}
            <div class="bg-white border border-slate-200 rounded-xl shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm sm:text-base font-bold text-brand-navy">
                        Daftar User ({{ $users->count() }})
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-slate-200">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                            <tr>
                                <th class="px-4 py-3">ID Karyawan</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Divisi</th>
                                <th class="px-4 py-3">Jabatan</th>
                                <th class="px-4 py-3">Pekerjaan Aktif</th>
                                <th class="px-4 py-3 text-right">Kontrol</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($users as $u)
                                @php
                                    $userLogs = $activeLogsByUser->get($u->id, collect());
                                    $pos = $u->activePlacement?->position ?? 'user';
                                @endphp
                                <tr class="hover:bg-slate-50/60 transition align-top">
                                    <td class="px-4 py-3 font-semibold text-slate-800 whitespace-nowrap">{{ $u->employee_id }}</td>
                                    <td class="px-4 py-3 text-slate-800 font-medium">{{ $u->name }}</td>
                                    <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                        {{ $u->activePlacement?->division?->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ \App\Models\Placement::POSITIONS[$pos] ?? ucfirst($pos) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($userLogs->isEmpty())
                                            <span class="text-xs text-slate-400">Tidak ada pekerjaan aktif</span>
                                        @else
                                            <div class="space-y-2">
                                                @foreach ($userLogs as $log)
                                                    <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                                                        <div class="text-xs">
                                                            <span class="font-bold text-brand-navy">{{ strtoupper($log->type) }}</span>
                                                            <span class="font-semibold text-slate-800">{{ $log->spk_code }}</span>
                                                            <span class="text-slate-600">&bull; {{ $log->item_name }} ({{ number_format($log->quantity) }})</span>
                                                            @if ($log->status === 'running')
                                                                <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Berjalan</span>
                                                            @else
                                                                <span class="ml-1 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Ditahan</span>
                                                            @endif
                                                        </div>

                                                        <div class="flex items-center gap-1.5">
                                                            @if ($log->status === 'running')
                                                                <form method="POST" action="{{ route('control.work-logs.hold', $log) }}">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-amber-100 text-amber-900 hover:bg-amber-200">
                                                                        Hold
                                                                    </button>
                                                                </form>
                                                            @else
                                                                <form method="POST" action="{{ route('control.work-logs.resume', $log) }}">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-sky-100 text-sky-900 hover:bg-sky-200">
                                                                        Lanjut
                                                                    </button>
                                                                </form>
                                                            @endif

                                                            <form method="POST" action="{{ route('control.work-logs.confirm', $log) }}">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-emerald-600 text-white hover:bg-emerald-700">
                                                                    Konfirmasi
                                                                </button>
                                                            </form>

                                                            <form method="POST" action="{{ route('control.work-logs.delete', $log) }}"
                                                                  onsubmit="return confirm('Hapus pekerjaan ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-brand-red text-white hover:bg-brand-red-dark">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <details class="inline-block text-left">
                                            <summary class="cursor-pointer list-none inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-navy text-white hover:bg-brand-navy-light">
                                                + Mulai
                                            </summary>
                                            <form method="POST" action="{{ route('control.users.start', $u) }}"
                                                  class="mt-2 p-3 bg-white border border-slate-200 rounded-lg shadow-md space-y-2 w-64 text-left">
                                                @csrf
                                                <select name="type" required class="w-full rounded border-slate-300 text-xs">
                                                    <option value="picking">Picking</option>
                                                    <option value="set">Set</option>
                                                </select>
                                                <input type="text" name="spk_code" required placeholder="Kode SPK" class="w-full rounded border-slate-300 text-xs uppercase">
                                                <input type="text" name="item_name" required placeholder="Nama Item" class="w-full rounded border-slate-300 text-xs">
                                                <input type="number" name="quantity" value="1" min="1" required class="w-full rounded border-slate-300 text-xs">
                                                @if ($isProduksi)
                                                    <select name="work_filter" required class="w-full rounded border-slate-300 text-xs">
                                                        @foreach (\App\Models\WorkLog::WORK_FILTERS as $wf)
                                                            <option value="{{ $wf }}">{{ $wf }}</option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                                <button type="submit" class="w-full px-3 py-1.5 rounded text-xs font-bold bg-brand-navy text-white hover:bg-brand-navy-light">
                                                    Mulai Pekerjaan
                                                </button>
                                            </form>
                                        </details>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">
                                        Belum ada user aktif di divisi ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
