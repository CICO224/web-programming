@props(['active'])

@php
$classes = ($active ?? false)
            ? 'focus-ring flex min-h-[44px] w-full items-center rounded-control bg-ink px-3 text-start text-body font-medium text-white transition duration-250 ease-apple dark:bg-ink-dark dark:text-ink'
            : 'focus-ring flex min-h-[44px] w-full items-center rounded-control px-3 text-start text-body font-medium text-ink transition duration-250 ease-apple hover:bg-black/5 dark:text-ink-dark dark:hover:bg-white/10';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
