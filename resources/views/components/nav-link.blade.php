@props(['active'])

@php
// Active page: accent text. Others: quiet grey text.
$classes = ($active ?? false)
            ? 'focus-ring inline-flex min-h-[44px] items-center rounded-control px-3 text-callout font-semibold text-brand-700 transition duration-150 dark:text-brand-400'
            : 'focus-ring inline-flex min-h-[44px] items-center rounded-control px-3 text-callout font-medium text-ink-secondary transition duration-150 hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
