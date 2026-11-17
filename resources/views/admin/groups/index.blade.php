<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Kelompok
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
                <a href="{{ route('admin.groups.create') }}"
                   class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded-md">
                    + Tambah Kelompok
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Divisi</th>
                            <th class="px-4 py-3">Nama Kelompok</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($groups as $group)
                            <tr>
                                <td class="px-4 py-3">{{ $group->division->name }}</td>
                                <td class="px-4 py-3">{{ $group->name }}</td>
                                <td class="px-4 py-3">
                                    @if ($group->is_active)
                                        <span class="text-green-700">Aktif</span>
                                    @else
                                        <span class="text-red-700">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <a href="{{ route('admin.groups.edit', $group) }}" class="text-blue-700 underline">Edit</a>

                                        <form method="POST" action="{{ route('admin.groups.toggle', $group) }}"
                                            onsubmit="return confirm('{{ $group->is_active ? 'Nonaktifkan' : 'Aktifkan' }} kelompok {{ $group->name }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="underline {{ $group->is_active ? 'text-red-700' : 'text-green-700' }}">
                                                {{ $group->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada kelompok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>