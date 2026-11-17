<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Demi keamanan, kamu wajib mengganti password awal sebelum memakai sistem.
    </div>

    <form method="POST" action="{{ route('password.force.update') }}">
        @csrf
        @method('PUT')

        <!-- Password baru -->
        <div>
            <x-input-label for="password" value="Password Baru" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                name="password" required autofocus autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Ulangi password baru -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Ulangi Password Baru" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                Simpan Password
            </x-primary-button>
        </div>
    </form>

    <!-- Tombol keluar -->
    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-gray-600 underline hover:text-gray-900">
            Keluar
        </button>
    </form>
</x-guest-layout>