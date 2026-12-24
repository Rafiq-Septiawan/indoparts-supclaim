<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-brand-navy">
                Buat Laporan Kesalahan Barang
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Isi informasi barang yang mengalami kesalahan.
            </p>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-100 border border-green-300 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi error --}}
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

            {{-- Informasi penempatan --}}
            <div class="bg-white shadow-sm rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-gray-800 mb-4">
                    Informasi Pelapor
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <div>
                        <p class="text-sm text-gray-500">ID Pelapor</p>
                        <p class="font-medium text-gray-800">
                            {{ auth()->user()->employee_id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Nama Pelapor</p>
                        <p class="font-medium text-gray-800">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Divisi</p>
                        <p class="font-medium text-gray-800">
                            {{ $placement->division->name }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Form laporan --}}
            <div class="bg-white shadow-sm rounded-xl p-6">

                <form
                    action="{{ route('error-reports.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    x-data="{
                        supplierType: @js(old('supplier_type', '')),
                        supplierId: @js((string) old('supplier_id', '')),
                        customSupplierName: @js(old('custom_supplier_name', '')),
                        suppliers: @js($suppliers->map(fn ($supplier) => [
                            'id' => $supplier->id,
                            'name' => $supplier->name,
                            'type' => $supplier->type
                        ])->values())
                    }"
                >
                    @csrf

                    <div class="space-y-6">

                        {{-- Tanggal laporan --}}
                        <div>
                            <label for="report_date"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Laporan
                            </label>

                            <input
                                type="date"
                                name="report_date"
                                id="report_date"
                                value="{{ old('report_date', now()->toDateString()) }}"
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

                            <p class="text-xs text-gray-500 mt-1">
                                Supplier akan menyesuaikan jenis yang dipilih.
                            </p>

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
                                value="{{ old('container_number') }}"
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
                                value="{{ old('item_name') }}"
                                placeholder="Masukkan nama barang"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                        </div>

                        {{-- Quantity --}}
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
                                value="{{ old('quantity') }}"
                                placeholder="Masukkan jumlah barang"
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
                                <option value="koli" @selected(old('unit') === 'koli')>Koli</option>
                                <option value="pcs" @selected(old('unit') === 'pcs')>Pcs</option>
                            </select>
                        </div>

                        {{-- Catatan --}}
                        <div>
                            <label for="notes"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan Kesalahan
                            </label>

                            <textarea
                                name="notes"
                                id="notes"
                                rows="4"
                                placeholder="Jelaskan kesalahan barang..."
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >{{ old('notes') }}</textarea>
                        </div>

                        {{-- Upload foto --}}
                        <div>
                            <label for="photos"
                                class="block text-sm font-medium text-gray-700 mb-2">
                                Foto Bukti
                            </label>

                            <input
                                type="file"
                                name="photos[]"
                                id="photos"
                                accept="image/jpeg,image/png,image/webp"
                                multiple
                                class="w-full rounded-lg border border-gray-300 p-2 text-sm"
                            >

                            <p class="text-xs text-gray-500 mt-2">
                                Maksimal 5 foto. Format JPG, PNG, WEBP.
                                Ukuran maksimal 2 MB per foto.
                            </p>
                        </div>

                        {{-- Tombol --}}
                        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t">
                            <button
                                type="submit"
                                class="w-full sm:w-auto px-6 py-3 bg-brand-red hover:bg-brand-red-dark text-white font-bold rounded-lg shadow-xs transition"
                            >
                                Simpan Laporan
                            </button>

                            <a
                                href="{{ route(auth()->user()->homeRouteName()) }}"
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
