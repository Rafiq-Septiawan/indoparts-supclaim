<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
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
                <a href="{{ route('admin.users.index') }}" class="text-blue-700 underline text-sm">
                    &larr; Kembali ke Kelola User
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Divisi</th>
                            <th class="px-4 py-3">Kelompok</th>
                            <th class="px-4 py-3">Jabatan</th>
                            <th class="px-4 py-3">Mulai</th>
                            <th class="px-4 py-3">Berakhir</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($placements as $p)
                            @php
                                if ($p->start_date->isFuture()) {
                                    $status = 'Terjadwal';
                                    $warna = 'text-amber-700';
                                } elseif ($p->end_date === null || $p->end_date->gte(today())) {
                                    $status = 'Berlaku';
                                    $warna = 'text-green-700';
                                } else {
                                    $status = 'Selesai';
                                    $warna = 'text-gray-500';
                                }
                            @endphp
                            <tr>
                                <td class="px-4 py-3">{{ $p->division->name }}</td>
                                <td class="px-4 py-3">{{ $p->group?->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ ucfirst($p->position) }}</td>
                                <td class="px-4 py-3">{{ $p->start_date->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ $p->end_date?->format('d/m/Y') ?? '-' }}</td>
                                <td class="px-4 py-3 {{ $warna }}">{{ $status }}</td>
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