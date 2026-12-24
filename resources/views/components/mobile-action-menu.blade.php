@props(['label' => 'Menu aksi'])

<div x-data="{ open: false }"
     @click.outside="open = false"
     @keydown.escape.window="open = false"
     class="relative shrink-0">
    <button type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-label="{{ $label }}"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 hover:text-brand-navy focus:outline-hidden focus:ring-2 focus:ring-brand-sky transition">
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
        </svg>
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         style="display: none;"
         class="absolute right-0 z-30 mt-1 w-44 origin-top-right rounded-xl bg-white py-1.5 shadow-lg ring-1 ring-slate-200">
        {{ $slot }}
    </div>
</div>
