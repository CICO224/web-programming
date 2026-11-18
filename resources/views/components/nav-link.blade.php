@props(['active'])

@php
// Active page: solid black pill (white in dark mode). Others: quiet text that gains a soft pill on hover.
$classes = ($active ?? false)
            ? 'focus-ring inline-flex min-h-[40px] items-center rounded-full bg-ink px-4 text-callout font-medium text-white transition duration-250 ease-apple dark:bg-ink-dark dark:text-ink'
            : 'focus-ring inline-flex min-h-[40px] items-center rounded-full px-4 text-callout font-medium text-ink-secondary transition duration-250 ease-apple hover:bg-black/5 hover:text-ink dark:text-ink-dark-secondary dark:hover:bg-white/10 dark:hover:text-ink-dark';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }} @if ($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>
