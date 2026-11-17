<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Divisi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('admin.divisions.create') }}"
                   class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded-md">
                    + Tambah Divisi
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama Divisi</th>
                            <th class="px-4 py-3">Nomor Kontainer</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($divisions as $division)
                            <tr>
                                <td class="px-4 py-3">{{ $division->name }}</td>
                                <td class="px-4 py-3">{{ $division->has_container_number ? 'Ada' : 'Tidak ada' }}</td>
                                <td class="px-4 py-3">
                                    @if ($division->is_active)
                                        <span class="text-green-700">Aktif</span>
                                    @else
                                        <span class="text-red-700">Nonaktif</span>
                                    @endif
                                </td>
                                    </tr>
                                    <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <a href="{{ route('admin.divisions.edit', $division) }}" class="text-blue-700 underline">Edit</a>

                                        <form method="POST" action="{{ route('admin.divisions.toggle', $division) }}"
                                            onsubmit="return confirm('{{ $division->is_active ? 'Nonaktifkan' : 'Aktifkan' }} divisi {{ $division->name }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="underline {{ $division->is_active ? 'text-red-700' : 'text-green-700' }}">
                                                {{ $division->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada divisi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>