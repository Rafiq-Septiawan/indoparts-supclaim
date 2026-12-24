@php
    $currentSupplierId = old('supplier_id', $report->supplier_id);
    $currentCustomSupplier = old('custom_supplier_name', $report->custom_supplier_name ?? '');
    $currentType = old('supplier_type', $currentSupplierId
        ? optional($suppliers->firstWhere('id', (int) $currentSupplierId))->type
        : ($report->custom_supplier_type ?? ''));
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-brand-navy">
                Edit Laporan
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Pelapor dan divisi tidak dapat diubah.
            </p>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8">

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

            {{-- Data terkunci --}}
            <div class="bg-white shadow-sm rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-gray-800 mb-4">
                    Data Laporan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">ID Pelapor</p>
                        <p class="font-medium text-gray-800">{{ $report->user->employee_id }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Pelapor</p>
                        <p class="font-medium text-gray-800">{{ $report->user->name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Divisi</p>
                        <p class="font-medium text-gray-800">{{ $report->division->name }}</p>
                    </div>
                </div>
            </div>

            {{-- Form edit --}}
            <div class="bg-white shadow-sm rounded-xl p-6">

                <form
                    action="{{ route('error-reports.update', $report) }}"
                    method="POST"
                    x-data="{
                        supplierType: @js((string) $currentType),
                        supplierId: @js((string) ($currentSupplierId ?? '')),
                        customSupplierName: @js((string) $currentCustomSupplier),
                        suppliers: @js($suppliers->map(fn ($supplier) => [
                            'id' => $supplier->id,
                            'name' => $supplier->name,
                            'type' => $supplier->type
                        ])->values())
                    }"
                >
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">

                        {{-- Tanggal --}}
                        <div>
                            <label for="report_date"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Laporan
                            </label>

                            <input
                                type="date"
                                name="report_date"
                                id="report_date"
                                value="{{ old('report_date', \Illuminate\Support\Carbon::parse($report->report_date)->toDateString()) }}"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                        </div>

                        {{-- Jenis supplier --}}
                        <div>
                            <label for="supplier_type"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Supplier
                            </label>

                            <select
                                name="supplier_type"
                                id="supplier_type"
                                x-model="supplierType"
                                @change="supplierId = ''"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                                <option value="">Pilih jenis supplier</option>
                                <option value="impor">Impor</option>
                                <option value="lokal">Lokal</option>
                            </select>
                        </div>

                        {{-- Nama supplier --}}
                        <div>
                            <label for="supplier_id"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Supplier
                            </label>

                            <select
                                name="supplier_id"
                                id="supplier_id"
                                x-model="supplierId"
                                @change="if (supplierId) customSupplierName = ''"
                                :required="!customSupplierName.trim()"
                                :disabled="!supplierType"
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky disabled:bg-gray-100"
                            >
                                <option value="">Pilih supplier dari daftar</option>

                                <template x-for="supplier in suppliers.filter(item => item.type === supplierType)" :key="supplier.id">
                                    <option
                                        :value="supplier.id"
                                        :selected="String(supplier.id) === String(supplierId)"
                                        x-text="supplier.name"
                                    ></option>
                                </template>
                            </select>

                            <div class="mt-3">
                                <label for="custom_supplier_name"
                                    class="block text-xs font-medium text-gray-600 mb-1.5">
                                    Atau Ketik Nama Supplier Sendiri <span class="font-normal text-gray-400">(jika tidak ada di daftar)</span>
                                </label>
                                <input
                                    type="text"
                                    name="custom_supplier_name"
                                    id="custom_supplier_name"
                                    x-model="customSupplierName"
                                    @input="if (customSupplierName.trim()) supplierId = ''"
                                    :required="!supplierId"
                                    :disabled="!supplierType"
                                    placeholder="Ketik nama supplier secara manual"
                                    class="w-full rounded-lg border-gray-300 text-sm focus:border-brand-sky focus:ring-brand-sky disabled:bg-gray-100"
                                >
                            </div>
                        </div>

                        {{-- Nomor kontainer (opsional) --}}
                        <div>
                            <label for="container_number"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Kontainer <span class="text-xs font-normal text-gray-400">(opsional)</span>
                            </label>

                            <input
                                type="text"
                                name="container_number"
                                id="container_number"
                                value="{{ old('container_number', $report->container_number) }}"
                                placeholder="Masukkan nomor kontainer (jika ada)"
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                        </div>

                        {{-- Nama barang --}}
                        <div>
                            <label for="item_name"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Barang
                            </label>

                            <input
                                type="text"
                                name="item_name"
                                id="item_name"
                                value="{{ old('item_name', $report->item_name) }}"
                                placeholder="Masukkan nama barang"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                        </div>

                        {{-- Jumlah --}}
                        <div>
                            <label for="quantity"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Jumlah Barang Bermasalah
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                id="quantity"
                                min="1"
                                value="{{ old('quantity', $report->quantity) }}"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                        </div>

                        {{-- Satuan --}}
                        <div>
                            <label for="unit"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Satuan Barang
                            </label>

                            <select
                                name="unit"
                                id="unit"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                                <option value="">Pilih satuan</option>
                                <option value="koli" @selected(old('unit', $report->unit) === 'koli')>Koli</option>
                                <option value="pcs" @selected(old('unit', $report->unit) === 'pcs')>Pcs</option>
                            </select>
                        </div>

                        {{-- Keterangan --}}
                        <div>
                            <label for="notes"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan Kesalahan
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="4"
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >{{ old('notes', $report->notes) }}</textarea>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t">
                            <button
                                type="submit"
                                class="w-full sm:w-auto px-6 py-3 bg-brand-red hover:bg-brand-red-dark text-white font-bold rounded-lg shadow-xs transition"
                            >
                                Simpan Perubahan
                            </button>

                            <a
                                href="{{ route('error-reports.index') }}"
                                class="w-full sm:w-auto text-center px-6 py-3 bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold rounded-lg shadow-xs transition"
                            >
                                Batal
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>