<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Edit Divisi
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200/80 shadow-xs sm:rounded-xl p-6">
                <form method="POST" action="{{ route('admin.divisions.update', $division) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Nama Divisi" />
                        <x-text-input id="name" name="name" type="text"
                            class="mt-1 block w-full" :value="old('name', $division->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="has_container_number" value="1"
                               class="rounded border-gray-300"
                               @checked(old('has_container_number', $division->has_container_number))>
                        Form laporan divisi ini memakai nomor kontainer
                    </label>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                        <a href="{{ route('admin.divisions.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>