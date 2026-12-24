@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 focus:border-brand-sky focus:ring-brand-sky rounded-lg shadow-xs']) }}>
