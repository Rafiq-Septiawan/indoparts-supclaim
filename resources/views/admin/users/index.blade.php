<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Kelola User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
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

            {{-- Tampilan Ponsel (Tanpa scroll samping, aksi di menu titik 3) --}}
            <div class="md:hidden bg-white border border-slate-200/80 shadow-xs rounded-xl divide-y divide-slate-100">
                @forelse ($users as $user)
                    <div class="p-4 flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-slate-800 break-words">{{ $user->name }}</p>
                                @if ($user->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-brand-red border border-red-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-600">
                                <span class="font-semibold text-slate-700">{{ $user->employee_id }}</span>
                                <span class="text-slate-300">&bull;</span>
                                @if ($user->role === 'admin')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-red-50 text-brand-red border border-red-200">
                                        Admin
                                    </span>
                                @elseif ($user->isControlAccount())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        {{ $user->isProduksiControl() ? 'Pusat Produksi' : 'Pusat Receiving' }}
                                    </span>
                                @elseif ($user->activePlacement?->position === 'kapok')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-brand-sky-light text-brand-navy border border-brand-sky/30">
                                        {{ \App\Models\Placement::POSITIONS['kapok'] }}
                                    </span>
                                @elseif ($user->activePlacement?->position === 'supervisor')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                        {{ \App\Models\Placement::POSITIONS['supervisor'] }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700">
                                        {{ \App\Models\Placement::POSITIONS['user'] }}
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-500">
                                Penempatan:
                                @if ($user->role === 'admin' || $user->isControlAccount())
                                    <span class="text-slate-400">Tidak ada penempatan</span>
                                @elseif ($user->activePlacement)
                                    <span class="font-medium text-slate-700">{{ $user->activePlacement->division->name }}</span>
                                @else
                                    <span class="text-slate-400">Belum ditempatkan</span>
                                @endif
                            </p>
                        </div>

                        <x-mobile-action-menu :label="'Aksi untuk ' . $user->name">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="block w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-navy transition">
                                Edit
                            </a>

                            @if ($user->role !== 'admin' && ! $user->isControlAccount())
                                <a href="{{ route('admin.users.placements.index', $user) }}"
                                   class="block w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-navy transition">
                                    Penempatan
                                </a>
                            @endif

                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                      onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} user {{ $user->employee_id }}?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="block w-full px-3.5 py-2 text-left text-xs font-semibold transition {{ $user->is_active ? 'text-brand-red hover:bg-red-50' : 'text-emerald-700 hover:bg-emerald-50' }}">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </x-mobile-action-menu>
                    </div>
                @empty
                    <div class="px-4 py-6 text-center text-sm text-slate-500">
                        Belum ada user.
                    </div>
                @endforelse
            </div>

            {{-- Tampilan Tablet & Desktop --}}
            <div class="hidden md:block bg-white border border-slate-200/80 shadow-xs rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-left text-slate-700 font-semibold">
                        <tr>
                            <th class="px-4 py-3">ID Karyawan</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jabatan</th>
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
                                    @if ($user->role === 'admin')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-50 text-brand-red border border-red-200">
                                            Admin
                                        </span>
                                    @elseif ($user->isControlAccount())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            {{ $user->isProduksiControl() ? 'Pusat Produksi' : 'Pusat Receiving' }}
                                        </span>
                                    @elseif ($user->activePlacement?->position === 'kapok')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-brand-sky-light text-brand-navy border border-brand-sky/30">
                                            {{ \App\Models\Placement::POSITIONS['kapok'] }}
                                        </span>
                                    @elseif ($user->activePlacement?->position === 'supervisor')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-800 border border-indigo-200">
                                            {{ \App\Models\Placement::POSITIONS['supervisor'] }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ \App\Models\Placement::POSITIONS['user'] }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    @if ($user->role === 'admin' || $user->isControlAccount())
                                        <span class="text-slate-400 text-xs">Tidak ada penempatan</span>
                                    @elseif ($user->activePlacement)
                                        <span class="font-medium text-slate-700">{{ $user->activePlacement->division->name }}</span>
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
                                        @if ($user->role !== 'admin')
                                            <a href="{{ route('admin.users.placements.index', $user) }}"
                                               class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-md bg-slate-100 text-slate-700 hover:bg-brand-sky hover:text-white transition shadow-2xs">
                                                Penempatan
                                            </a>
                                        @endif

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
