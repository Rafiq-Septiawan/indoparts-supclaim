<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Penempatan: {{ $user->name }} ({{ $user->employee_id }})
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('admin.users.index') }}" class="font-semibold text-brand-navy hover:text-brand-red text-sm transition">
                    &larr; Kembali ke Kelola User
                </a>
            </div>
            @if ($errors->any())
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">
                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6 bg-white border border-slate-200/80 shadow-xs sm:rounded-xl p-4">
                <h3 class="font-semibold text-gray-800 mb-3">Tempatkan / Pindahkan</h3>

                <form method="POST" action="{{ route('admin.users.placements.store', $user) }}"
                      class="grid grid-cols-1 sm:grid-cols-3 gap-4"
                      onsubmit="return confirm('Simpan penempatan baru untuk {{ $user->employee_id }}?')">
                    @csrf

                    <div>
                        <label for="division_id" class="block text-sm text-gray-600 mb-1">Divisi</label>
                        <select id="division_id" name="division_id" required
                                class="w-full border-gray-300 rounded-md text-sm">
                            <option value="">-- Pilih divisi --</option>
                            @foreach ($divisions as $d)
                                <option value="{{ $d->id }}" @selected(old('division_id') == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="position" class="block text-sm text-gray-600 mb-1">Jabatan</label>
                        <select id="position" name="position" required
                                class="w-full border-gray-300 rounded-md text-sm">
                            @foreach (\App\Models\Placement::POSITIONS as $value => $label)
                                <option value="{{ $value }}" @selected(old('position', 'user') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="start_date" class="block text-sm text-gray-600 mb-1">Tanggal efektif</label>
                        <input id="start_date" type="date" name="start_date" required
                               value="{{ old('start_date', today()->format('Y-m-d')) }}"
                               class="w-full border-gray-300 rounded-md text-sm">
                    </div>

                    <div class="sm:col-span-3 flex items-center gap-3">
                        <button type="submit" class="px-4 py-2 bg-brand-navy hover:bg-brand-navy-light text-white text-sm font-semibold rounded-lg shadow-xs transition">
                            Simpan Penempatan
                        </button>
                        <span class="text-xs text-gray-500">
                            Kelompok otomatis mengikuti divisi. Penempatan lama diberi tanggal berakhir, tidak dihapus.
                        </span>
                    </div>
                </form>
            </div>
            <div class="bg-white border border-slate-200/80 shadow-xs sm:rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Divisi</th>
                            <th class="px-4 py-3">Kelompok</th>
                            <th class="px-4 py-3">Jabatan</th>
                            <th class="px-4 py-3">Mulai</th>
                            <th class="px-4 py-3">Berakhir</th>
                            <th class="px-4 py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($placements as $p)
                            @php
                                if ($p->start_date->isFuture()) {
                                    $status = 'Terjadwal';
                                    $badge = 'bg-amber-50 text-amber-800 border-amber-200';
                                } elseif ($p->end_date === null || $p->end_date->gte(today())) {
                                    $status = 'Berlaku';
                                    $badge = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                } else {
                                    $status = 'Selesai';
                                    $badge = 'bg-slate-100 text-slate-600 border-slate-200';
                                }
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $p->division->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $p->group?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ ucfirst($p->position) }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $p->start_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $p->end_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-center align-middle whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">
                                        {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada penempatan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>