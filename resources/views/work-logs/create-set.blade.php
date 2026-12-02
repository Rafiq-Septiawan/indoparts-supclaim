<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-brand-navy">
                Mulai Set
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Pilih kode SPK yang Picking-nya sudah selesai, lalu timer langsung berjalan.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('error'))
                <div class="mb-6 rounded-lg bg-red-100 border border-red-300 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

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

            {{-- Tidak ada kode yang memenuhi syarat --}}
            @if ($codes->isEmpty())
                <div class="mb-6 rounded-lg bg-amber-100 border border-amber-300 p-4 text-amber-800 text-sm">
                    Belum ada kode SPK yang bisa dipilih. Set baru bisa dimulai setelah
                    semua Picking dengan kode yang sama selesai dan belum ada Set untuk kode itu.
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-xl p-6">
                <form
                    action="{{ route('work-logs.set.store') }}"
                    method="POST"
                    x-data="{
                        selected: @js(old('spk_code', '')),
                        codes: @js($codes->mapWithKeys(fn ($c) => [
                            $c->spk_code => [
                                'item_name' => $c->item_name,
                                'quantity' => (int) $c->quantity,
                                'work_filter' => $c->work_filter,
                            ],
                        ]))
                    }"
                >
                    @csrf

                    <div class="space-y-6">

                        <div>
                            <label for="spk_code" class="block text-sm font-medium text-gray-700 mb-2">
                                Kode SPK
                            </label>
                            <select
                                name="spk_code"
                                id="spk_code"
                                x-model="selected"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-brand-sky focus:ring-brand-sky"
                            >
                                <option value="">Pilih kode SPK</option>
                                @foreach ($codes as $code)
                                    <option value="{{ $code->spk_code }}">
                                        {{ $code->spk_code }} — {{ $code->item_name }} (Qty: {{ $code->quantity }}{{ $code->work_filter ? ' · ' . $code->work_filter : '' }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">
                                Hanya kode yang semua Picking-nya sudah selesai dan belum punya Set.
                            </p>
                        </div>

                        {{-- Pratinjau data dari Picking (hanya tampilan, server mengambil sendiri) --}}
                        <div
                            x-show="selected && codes[selected]"
                            style="display: none;"
                            class="rounded-lg bg-gray-50 border border-gray-200 p-4"
                        >
                            <p class="text-xs text-gray-500 mb-2">Data dari Picking</p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">Nama Item</p>
                                    <p class="font-medium text-gray-800" x-text="codes[selected]?.item_name"></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Quantity</p>
                                    <p class="font-medium text-gray-800" x-text="codes[selected]?.quantity"></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Filter Pekerjaan</p>
                                    <p class="font-medium text-gray-800" x-text="codes[selected]?.work_filter || '-'"></p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t">
                            <button
                                type="submit"
                                @disabled($codes->isEmpty())
                                class="w-full sm:w-auto px-6 py-3 bg-brand-red hover:bg-brand-red-dark text-white font-bold rounded-lg shadow-xs transition disabled:opacity-50 disabled:cursor-not-allowed"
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