<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Tambah User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200/80 shadow-xs sm:rounded-xl p-6">
                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="employee_id" value="ID Karyawan" />
                        <x-text-input id="employee_id" name="employee_id" type="text"
                            class="mt-1 block w-full" :value="old('employee_id')" required autofocus />
                        <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="name" value="Nama" />
                        <x-text-input id="name" name="name" type="text"
                            class="mt-1 block w-full" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" value="Password" />
                        <x-text-input id="password" name="password" type="text"
                            class="mt-1 block w-full" required autocomplete="off" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="division_id" value="Divisi" />
                        <select id="division_id" name="division_id" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih divisi --</option>
                            @foreach ($divisions as $d)
                                <option value="{{ $d->id }}" @selected(old('division_id') == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                        @if ($divisions->isEmpty())
                            <p class="mt-1 text-xs text-red-600">
                                Belum ada divisi aktif yang punya kelompok aktif. Atur dulu di Kelola Divisi dan Kelola Kelompok.
                            </p>
                        @endif
                        <x-input-error :messages="$errors->get('division_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="position" value="Jabatan" />
                        <select id="position" name="position" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @foreach (\App\Models\Placement::POSITIONS as $value => $label)
                                <option value="{{ $value }}" @selected(old('position', 'user') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('position')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>