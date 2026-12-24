<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-brand-navy">
                    {{ $title }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $reports->total() }} laporan
                </p>
            </div>

            @if (auth()->user()->role !== 'admin')
                <a href="{{ route('error-reports.create') }}"
                   class="shrink-0 px-4 py-2 bg-brand-red hover:bg-brand-red-dark text-white text-sm font-bold rounded-lg shadow-xs transition">
                    + Laporan
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8"
         x-data="{
            lightboxOpen: false,
            lightboxPhotos: [],
            lightboxIndex: 0,
            lightboxTitle: '',
            openLightbox(photos, index, title) {
                if (!photos.length) return;
                this.lightboxPhotos = photos;
                this.lightboxIndex = index;
                this.lightboxTitle = title;
                this.lightboxOpen = true;
            },
            closeLightbox() {
                this.lightboxOpen = false;
            },
            prevPhoto() {
                if (this.lightboxPhotos.length < 2) return;
                this.lightboxIndex = (this.lightboxIndex - 1 + this.lightboxPhotos.length) % this.lightboxPhotos.length;
            },
            nextPhoto() {
                if (this.lightboxPhotos.length < 2) return;
                this.lightboxIndex = (this.lightboxIndex + 1) % this.lightboxPhotos.length;
            }
         }"
         @keydown.escape.window="closeLightbox()"
         @keydown.left.window="if (lightboxOpen) prevPhoto()"
         @keydown.right.window="if (lightboxOpen) nextPhoto()">
        <div class="w-full px-4 sm:px-6 lg:px-8 space-y-4">
                        @if ($canExport)
                <form method="GET"
                      action="{{ route('error-reports.export') }}"
                      x-data="{ dari: '{{ $rentang['bulan'][0] }}', sampai: '{{ $rentang['bulan'][1] }}' }"
                      class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4 space-y-3">

                    <div>
                        <p class="text-sm font-semibold text-gray-800">Unduh Rekap Excel</p>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Pilih rentang tanggal, atau pakai tombol cepat.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button"
                                @click="dari = '{{ $rentang['minggu'][0] }}'; sampai = '{{ $rentang['minggu'][1] }}'"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-gray-700 hover:bg-slate-50 transition">
                            Minggu Ini
                        </button>
                        <button type="button"
                                @click="dari = '{{ $rentang['bulan'][0] }}'; sampai = '{{ $rentang['bulan'][1] }}'"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-gray-700 hover:bg-slate-50 transition">
                            Bulan Ini
                        </button>
                        <button type="button"
                                @click="dari = '{{ $rentang['tahun'][0] }}'; sampai = '{{ $rentang['tahun'][1] }}'"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-300 text-gray-700 hover:bg-slate-50 transition">
                            Tahun Ini
                        </button>
                    </div>

                    <div class="flex flex-wrap items-end gap-3">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Dari</label>
                            <input type="date" name="dari" x-model="dari" required
                                   class="rounded-lg border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Sampai</label>
                            <input type="date" name="sampai" x-model="sampai" required
                                   class="rounded-lg border-slate-300 text-sm">
                        </div>
                        <button type="submit"
                                class="px-4 py-2 bg-brand-navy text-white text-sm font-bold rounded-lg shadow-xs hover:opacity-90 transition">
                            Unduh Excel
                        </button>
                    </div>
                </form>
            @endif
            
            @if (session('success'))
                <div class="rounded-lg bg-green-100 border border-green-300 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif
            @forelse ($reports as $report)
                <div class="bg-white border border-slate-200/80 shadow-xs rounded-xl p-4">

                    {{-- Baris atas: supplier dan jumlah --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            @php
                                $supplierName = $report->supplierDisplayName();
                                $supplierType = $report->supplierDisplayType();
                            @endphp
                            <div class="flex items-center gap-2">
                                <p class="font-semibold text-gray-800 truncate">
                                    {{ $supplierName }}
                                </p>

                                <span class="shrink-0 rounded px-1.5 py-0.5 text-xs font-medium
                                    {{ $supplierType === 'impor' ? 'bg-sky-100 text-sky-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ ucfirst($supplierType) }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ \Illuminate\Support\Carbon::parse($report->report_date)->format('d/m/Y') }}
                                &middot; {{ $report->division->name }}
                            </p>
                        </div>

                        <div class="shrink-0 text-right">
                            <p class="text-lg font-semibold text-gray-800 leading-none">
                                {{ $report->quantity }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ ucfirst($report->unit) }}
                            </p>
                        </div>
                    </div>

                    {{-- Nama barang & Keterangan --}}
                    @if ($report->item_name)
                        <p class="mt-2 text-sm font-medium text-gray-800">
                            Barang: {{ $report->item_name }}
                        </p>
                    @endif

                    @if ($report->notes)
                        <p class="mt-1 text-sm text-gray-600">
                            {{ \Illuminate\Support\Str::limit($report->notes, 120) }}
                        </p>
                    @endif

                    {{-- Lampiran foto laporan --}}
                    @php
                        $validPhotos = $report->photos
                            ->filter(fn ($photo) => $photo->fileExists())
                            ->values()
                            ->map(fn ($photo) => [
                                'id' => $photo->id,
                                'full' => route('error-reports.photos.show', $photo),
                                'thumb' => route('error-reports.photos.show', ['photo' => $photo, 'thumb' => 1]),
                            ]);
                    @endphp

                    <div class="mt-3">
                        @if ($report->photos->isEmpty())
                            <div class="inline-flex items-center gap-2 rounded-lg border border-dashed border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-400">
                                <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Tidak ada foto lampiran</span>
                            </div>
                        @else
                            <div class="flex flex-wrap items-center gap-2">
                                @foreach ($report->photos as $photo)
                                    @php
                                        $validIdx = $validPhotos->search(fn ($p) => $p['id'] === $photo->id);
                                    @endphp

                                    @if ($validIdx !== false)
                                        <button type="button"
                                                @click="openLightbox(@js($validPhotos->pluck('full')->values()), {{ $validIdx }}, @js($supplierName . ' (' . \Illuminate\Support\Carbon::parse($report->report_date)->format('d/m/Y') . ')'))"
                                                class="group relative h-16 w-16 overflow-hidden rounded-lg border border-slate-200 bg-slate-100 hover:border-brand-sky focus:outline-hidden focus:ring-2 focus:ring-brand-sky transition"
                                                title="Klik untuk memperbesar">
                                            <img src="{{ route('error-reports.photos.show', ['photo' => $photo, 'thumb' => 1]) }}"
                                                 alt="Foto laporan {{ $supplierName }}"
                                                 loading="lazy"
                                                 decoding="async"
                                                 class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-150"
                                                 x-on:error="$el.closest('button').outerHTML = '<div class=\'flex h-16 w-24 items-center justify-center rounded-lg border border-dashed border-amber-300 bg-amber-50 px-2 text-center text-[11px] text-amber-700\'>File tidak ditemukan</div>'">
                                        </button>
                                    @else
                                        <div class="flex h-16 w-24 items-center justify-center rounded-lg border border-dashed border-amber-300 bg-amber-50 px-2 text-center text-[11px] text-amber-700">
                                            File tidak ditemukan
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Baris bawah: pelapor, kontainer, foto, edit --}}
                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-t pt-3 text-xs text-gray-500">
                        @if ($showReporter)
                            <span>Pelapor: <span class="font-medium text-gray-700">{{ $report->user->name }} ({{ $report->user->employee_id }})</span></span>
                        @endif

                        @if ($report->container_number)
                            <span>Kontainer: <span class="font-medium text-gray-700">{{ $report->container_number }}</span></span>
                        @endif

                        @if ($report->photos_count > 0)
                            <span>{{ $report->photos_count }} foto</span>
                        @endif

                        @if ($editAll || ($editDivisionId && (int) $report->division_id === $editDivisionId))
                            <a href="{{ route('error-reports.edit', $report) }}"
                               class="ms-auto font-semibold text-brand-navy hover:text-brand-red transition">
                                Edit
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white shadow-sm rounded-xl p-8 text-center text-gray-500">
                    Belum ada laporan.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $reports->links() }}
            </div>
        </div>

        {{-- Modal / Lightbox gambar ukuran penuh --}}
        <div x-show="lightboxOpen"
             x-transition.opacity
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4"
             @click.self="closeLightbox()">
            <div class="relative max-w-4xl w-full flex flex-col items-center">
                <div class="w-full flex items-center justify-between text-white mb-3 px-1">
                    <div class="text-sm font-semibold truncate pr-4">
                        <span x-text="lightboxTitle"></span>
                        <span class="text-xs font-normal text-slate-300 ml-2"
                              x-text="lightboxPhotos.length > 0 ? '(' + (lightboxIndex + 1) + ' / ' + lightboxPhotos.length + ')' : ''"></span>
                    </div>
                    <button type="button"
                            @click="closeLightbox()"
                            aria-label="Tutup gambar"
                            class="rounded-lg bg-white/10 hover:bg-white/20 px-3 py-1.5 text-sm font-semibold text-white transition">
                        Tutup &times;
                    </button>
                </div>

                <div class="relative flex items-center justify-center w-full">
                    <button type="button"
                            x-show="lightboxPhotos.length > 1"
                            @click="prevPhoto()"
                            aria-label="Foto sebelumnya"
                            class="absolute left-2 z-10 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white p-2.5 transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <img :src="lightboxPhotos[lightboxIndex]"
                         alt="Foto ukuran penuh"
                         class="max-h-[80vh] max-w-full rounded-xl object-contain shadow-2xl bg-slate-900">

                    <button type="button"
                            x-show="lightboxPhotos.length > 1"
                            @click="nextPhoto()"
                            aria-label="Foto berikutnya"
                            class="absolute right-2 z-10 rounded-full bg-slate-900/70 hover:bg-slate-900 text-white p-2.5 transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>