@props(['active'])

@php
$classes = ($active ?? false)
            ? 'focus-ring flex min-h-[44px] w-full items-center rounded-control bg-brand-50 px-3 text-start text-body font-semibold text-brand-700 transition duration-150 dark:bg-brand-900 dark:text-brand-400'
            : 'focus-ring flex min-h-[44px] w-full items-center rounded-control px-3 text-start text-body font-medium text-ink transition duration-150 hover:bg-black/5 dark:text-ink-dark dark:hover:bg-white/10';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
