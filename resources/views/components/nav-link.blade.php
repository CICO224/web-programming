@props(['active'])

@php
$classes = ($active ?? false)
            ? 'focus-ring inline-flex items-center px-1 pt-1 border-b-2 border-brand-500 text-callout font-medium text-ink transition duration-250 ease-apple dark:text-ink-dark'
            : 'focus-ring inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-callout font-medium text-ink-secondary transition duration-250 ease-apple hover:text-ink hover:border-hairline dark:text-ink-dark-secondary dark:hover:text-ink-dark dark:hover:border-hairline-dark';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
