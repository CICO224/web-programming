{{-- Initials avatar in a colored circle. --}}
@props(['user', 'size' => 'h-10 w-10 text-sm'])

@php
    $initials = collect(explode(' ', trim((string) $user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->join('');
    $colors = [
        'bg-brand-100 text-brand-800 dark:bg-brand-500/20 dark:text-brand-300',
        'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300',
        'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-300',
        'bg-violet-100 text-violet-800 dark:bg-violet-500/20 dark:text-violet-300',
        'bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-300',
    ];
    $color = $colors[($user->id ?? 0) % count($colors)];
@endphp

<span {{ $attributes->merge(['class' => "$size $color inline-flex shrink-0 items-center justify-center rounded-full font-semibold uppercase"]) }}
      aria-hidden="true">{{ $initials ?: '?' }}</span>
