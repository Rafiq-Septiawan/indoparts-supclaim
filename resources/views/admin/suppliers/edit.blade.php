<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Edit Supplier
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200/80 shadow-xs sm:rounded-xl p-6">
                <form method="POST" action="{{ route('admin.suppliers.update', $supplier) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="type" value="Tipe Supplier" />
                        <select id="type" name="type" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="impor" @selected(old('type', $supplier->type) === 'impor')>Impor</option>
                            <option value="lokal" @selected(old('type', $supplier->type) === 'lokal')>Lokal</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="name" value="Nama PT" />
                        <x-text-input id="name" name="name" type="text"
                            class="mt-1 block w-full" :value="old('name', $supplier->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                        <a href="{{ route('admin.suppliers.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>