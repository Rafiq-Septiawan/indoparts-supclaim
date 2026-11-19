<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Kelola User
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
                    <a href="{{ route('admin.users.create') }}"
                    class="inline-block px-4 py-2 bg-gray-800 text-white text-sm rounded-md">
                        + Tambah User
                    </a>
                </div>
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">ID Karyawan</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Penempatan</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th> 
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3">{{ $user->employee_id }}</td>
                                <td class="px-4 py-3">{{ $user->name }}</td>
                                <td class="px-4 py-3">{{ ucfirst($user->role) }}</td>
                                <td class="px-4 py-3">
                                    @if ($user->activePlacement)
                                        {{ $user->activePlacement->division->name }}
                                        <span class="text-gray-500">/ {{ $user->activePlacement->group?->name ?? '-' }}</span>
                                        @if ($user->activePlacement->position === 'kapok')
                                            <span class="ml-1 text-xs px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-800">Kapok</span>
                                        @endif
                                    @else
                                        <span class="text-gray-400">Belum ditempatkan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($user->is_active)
                                        <span class="text-green-700">Aktif</span>
                                    @else
                                        <span class="text-red-700">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-700 underline">Edit</a>
                                        <a href="{{ route('admin.users.placements.index', $user) }}" class="text-indigo-700 underline">Penempatan</a>

                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                                onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} user {{ $user->employee_id }}?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="underline {{ $user->is_active ? 'text-red-700' : 'text-green-700' }}">
                                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.users.reset-password', $user) }}"
                                                onsubmit="return confirm('Reset password user {{ $user->employee_id }} ke 123?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="underline text-amber-700">Reset Password</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada user.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>