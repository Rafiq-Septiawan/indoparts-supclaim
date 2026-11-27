<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-brand-navy hover:bg-brand-navy-light active:bg-brand-navy-dark border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-brand-sky focus:ring-offset-2 transition ease-in-out duration-150 shadow-xs']) }}>
    {{ $slot }}
</button>
