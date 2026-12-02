<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-brand-navy">
                Mulai Picking
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Isi data pekerjaan, lalu timer langsung berjalan.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-100 border border-red-300 p-4 text-red-800">
                    <p class="font-semibold mb-2">
                        Terdapat kesalahan pada pengisian form:
                    </p>

                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Informasi pekerja (diambil dari penempatan, tidak bisa diubah) --}}
            <div class="bg-white shadow-sm rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-gray-800 mb-4">
                    Informasi Pekerja
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Nama</p>
                        <p class="font-medium text-gray-800">{{ auth()->user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Divisi</p>
                        <p class="font-medium text-gray-800">{{ $placement->division->name }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6">
                <form action="{{ route('work-logs.picking.store') }}" method="POST">
                    @csrf

                    <div class="space-y-6">

                        <div>
                            <label for="spk_code" class="block text-sm font-medium text-gray-700 mb-2">
                                Kode SPK
                            </label>
                            <input
                                type="text"
                                name="spk_code"
                                id="spk_code"
                                value="{{ old('spk_code') }}"
                                placeholder="Contoh: SPK-001"
                                required
                                class="w-full rounded-lg border-gray-300 uppercase focus:border-brand-sky focus:ring-brand-sky"
                            >
                            <p class="text-xs text-gray-500 mt-1">
                                Satu kode untuk satu item. Huruf otomatis menjadi kapital.
                            </p>
                        </div>

                        <div>
                            <label for="item_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Item
                            </label>
                            <input
                                type="text"
                                name="item_name"
                                id="item_name"
                                value="{{ old('item_name') }}"
                                placeholder="Masukkan nama item"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                        </div>

                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                Quantity
                            </label>
                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                min="1"
                                value="{{ old('quantity') }}"
                                placeholder="Masukkan jumlah"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                        </div>

                        <div>
                            <label for="work_filter" class="block text-sm font-medium text-gray-700 mb-2">
                                Filter Pekerjaan
                            </label>
                            <select
                                name="work_filter"
                                id="work_filter"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                                <option value="">Pilih filter pekerjaan</option>
                                @foreach (\App\Models\WorkLog::WORK_FILTERS as $filterOption)
                                    <option value="{{ $filterOption }}" @selected(old('work_filter') === $filterOption)>
                                        {{ $filterOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t">
                            <button
                                type="submit"
                                class="w-full sm:w-auto px-6 py-3 bg-brand-navy hover:bg-brand-navy-light text-white font-bold rounded-lg shadow-xs transition"
                            >
                                Start
                            </button>

                            <a
                                href="{{ route('work-logs.index') }}"
                                class="w-full sm:w-auto text-center px-6 py-3 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold rounded-lg shadow-xs transition"
                            >
                                Kembali
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>