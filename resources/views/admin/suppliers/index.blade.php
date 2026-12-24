<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Kelola Supplier
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <a href="{{ route('admin.suppliers.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-brand-navy hover:bg-brand-navy-light text-white text-sm font-semibold rounded-lg shadow-xs transition">
                    + Tambah Supplier
                </a>
            </div>

            {{-- Tampilan Ponsel (Tanpa scroll samping, aksi di menu titik 3) --}}
            <div class="md:hidden bg-white border border-slate-200/80 shadow-xs rounded-xl divide-y divide-slate-100">
                @forelse ($suppliers as $supplier)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-800 break-words">{{ $supplier->name }}</p>
                            <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium {{ $supplier->type === 'impor' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ ucfirst($supplier->type) }}
                                </span>
                                @if ($supplier->is_active)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-brand-red border border-red-200">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <x-mobile-action-menu :label="'Aksi untuk ' . $supplier->name">
                            <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                               class="block w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-brand-navy transition">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('admin.suppliers.toggle', $supplier) }}"
                                  onsubmit="return confirm('{{ $supplier->is_active ? 'Nonaktifkan' : 'Aktifkan' }} supplier {{ $supplier->name }}?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="block w-full px-3.5 py-2 text-left text-xs font-semibold transition {{ $supplier->is_active ? 'text-brand-red hover:bg-red-50' : 'text-emerald-700 hover:bg-emerald-50' }}">
                                    {{ $supplier->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </x-mobile-action-menu>
                    </div>
                @empty
                    <div class="px-4 py-6 text-center text-sm text-slate-500">
                        Belum ada supplier.
                    </div>
                @endforelse
            </div>

            {{-- Tampilan Tablet & Desktop --}}
            <div class="hidden md:block bg-white border border-slate-200/80 shadow-xs rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-left text-slate-700 font-semibold">
                        <tr>
                            <th class="px-4 py-3">Nama PT</th>
                            <th class="px-4 py-3">Tipe</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($suppliers as $supplier)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $supplier->name }}</td>
                                <td class="px-4 py-3 text-slate-600">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $supplier->type === 'impor' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ ucfirst($supplier->type) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center align-middle whitespace-nowrap">
                                    @if ($supplier->is_active)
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
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                                           class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-md bg-brand-sky-light text-brand-navy hover:bg-brand-navy hover:text-white transition shadow-2xs">
                                            Edit
                                        </a>

                                        <form method="POST" action="{{ route('admin.suppliers.toggle', $supplier) }}"
                                            onsubmit="return confirm('{{ $supplier->is_active ? 'Nonaktifkan' : 'Aktifkan' }} supplier {{ $supplier->name }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-md transition shadow-2xs {{ $supplier->is_active ? 'bg-red-50 text-brand-red hover:bg-brand-red hover:text-white border border-red-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200' }}">
                                                {{ $supplier->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-slate-500">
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
