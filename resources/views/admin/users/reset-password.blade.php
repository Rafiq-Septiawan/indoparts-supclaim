<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-brand-navy leading-tight">
            Ganti Password
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200/80 shadow-xs sm:rounded-xl p-6">
                <p class="text-sm text-gray-600 mb-5">
                    Akun: <strong>{{ $user->employee_id }}</strong> &mdash; {{ $user->name }}
                </p>

                <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="password" value="Password Baru" />
                        <x-text-input id="password" name="password" type="text"
                            class="mt-1 block w-full" required autofocus autocomplete="off" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <p class="text-sm text-gray-500">
                        Password lama langsung tidak berlaku. Sampaikan password baru ini kepada karyawan yang bersangkutan.
                    </p>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan Password</x-primary-button>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>