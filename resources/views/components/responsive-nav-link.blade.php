@props(['active'])

@php
$classes = ($active ?? false)
            ? 'focus-ring block w-full ps-3 pe-4 py-2 border-l-4 border-brand-500 text-start text-body font-medium text-brand-700 bg-brand-50 transition duration-250 ease-apple dark:bg-brand-500/10 dark:text-brand-300'
            : 'focus-ring block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-body font-medium text-ink-secondary transition duration-250 ease-apple hover:text-ink hover:bg-black/5 hover:border-hairline dark:text-ink-dark-secondary dark:hover:text-ink-dark dark:hover:bg-white/5 dark:hover:border-hairline-dark';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
