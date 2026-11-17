<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola Supplier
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
                <a href="{{ route('admin.suppliers.create') }}"
                   class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded-md">
                    + Tambah Supplier
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama PT</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($suppliers as $supplier)
                            <tr>
                                <td class="px-4 py-3">{{ $supplier->name }}</td>
                                <td class="px-4 py-3">{{ ucfirst($supplier->type) }}</td>
                                <td class="px-4 py-3">
                                    @if ($supplier->is_active)
                                        <span class="text-green-700">Aktif</span>
                                    @else
                                        <span class="text-red-700">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="text-blue-700 underline">Edit</a>

                                        <form method="POST" action="{{ route('admin.suppliers.toggle', $supplier) }}"
                                            onsubmit="return confirm('{{ $supplier->is_active ? 'Nonaktifkan' : 'Aktifkan' }} supplier {{ $supplier->name }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="underline {{ $supplier->is_active ? 'text-red-700' : 'text-green-700' }}">
                                                {{ $supplier->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada supplier.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $suppliers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>