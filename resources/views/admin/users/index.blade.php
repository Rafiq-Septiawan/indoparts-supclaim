<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Kelola User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-brand-navy hover:bg-brand-navy-light text-white text-sm font-semibold rounded-lg shadow-xs transition">
                    + Tambah User
                </a>
            </div>

            <div class="bg-white border border-slate-200/80 shadow-xs rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-left text-slate-700 font-semibold">
                        <tr>
                            <th class="px-4 py-3">ID Karyawan</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Penempatan</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th> 
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-4 py-3 font-semibold text-slate-800">{{ $user->employee_id }}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold {{ $user->role === 'admin' ? 'bg-red-50 text-brand-red border border-red-200' : 'bg-slate-100 text-slate-700' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    @if ($user->activePlacement)
                                        <span class="font-medium text-slate-700">{{ $user->activePlacement->division->name }}</span>
                                        <span class="text-slate-400">/ {{ $user->activePlacement->group?->name ?? '-' }}</span>
                                        @if ($user->activePlacement->position === 'kapok')
                                            <span class="ml-1 text-[11px] px-1.5 py-0.5 rounded-full bg-brand-sky-light text-brand-navy border border-brand-sky/30 font-semibold">Kapok</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400 text-xs">Belum ditempatkan</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center align-middle whitespace-nowrap">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-brand-red border border-red-200">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center align-middle whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center flex-wrap gap-1.5">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-md bg-brand-sky-light text-brand-navy hover:bg-brand-navy hover:text-white transition shadow-2xs">
                                            Edit
                                        </a>
                                        <a href="{{ route('admin.users.placements.index', $user) }}"
                                           class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-md bg-slate-100 text-slate-700 hover:bg-brand-sky hover:text-white transition shadow-2xs">
                                            Penempatan
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                                onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} user {{ $user->employee_id }}?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-md transition shadow-2xs {{ $user->is_active ? 'bg-red-50 text-brand-red hover:bg-brand-red hover:text-white border border-red-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200' }}">
                                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.users.reset-password', $user) }}"
                                                onsubmit="return confirm('Reset password user {{ $user->employee_id }} ke 123?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-md bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white border border-amber-200 transition shadow-2xs">
                                                    Reset
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-slate-500">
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
