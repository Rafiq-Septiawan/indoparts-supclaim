<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Edit Kelompok
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200/80 shadow-xs sm:rounded-xl p-6">
                <form method="POST" action="{{ route('admin.groups.update', $group) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label value="Divisi" />
                        <p class="mt-1 text-sm text-gray-700">
                            {{ $group->division->name }}
                            <span class="text-gray-400">(divisi tidak bisa diubah)</span>
                        </p>
                    </div>

                    <div>
                        <x-input-label for="name" value="Nama Kelompok" />
                        <x-text-input id="name" name="name" type="text"
                            class="mt-1 block w-full" :value="old('name', $group->name)" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan Perubahan</x-primary-button>
                        <a href="{{ route('admin.groups.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>