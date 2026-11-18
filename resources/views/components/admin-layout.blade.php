{{-- Page frame for the admin panel: sidebar on desktop, swipeable segmented tabs on phones. --}}
@props(['title'])

@php
    $tabs = [
        'admin.dashboard' => ['Dashboard', 'M3 12 12 4l9 8M5 10v10h5v-6h4v6h5V10'],
        'admin.users.index' => ['Users', 'M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1M10 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm10 8v-1a4 4 0 0 0-3-3.87M16 5.13a3 3 0 0 1 0 5.74'],
        'admin.recipes.index' => ['Recipes', 'M4 5h16M4 12h16M4 19h10'],
        'admin.categories.index' => ['Categories', 'M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z'],
        'admin.ingredients.index' => ['Ingredients', 'M12 3c4 3 6 6 6 10a6 6 0 0 1-12 0c0-4 2-7 6-10Z'],
        'admin.reviews.index' => ['Reviews', 'm12 3 2.7 5.5 6 .9-4.4 4.2 1 6-5.3-2.8-5.3 2.8 1-6L3.3 9.4l6-.9L12 3Z'],
    ];
    $on = 'bg-ink text-white dark:bg-ink-dark dark:text-ink';
    $off = 'text-ink-secondary hover:bg-black/5 hover:text-ink dark:text-ink-dark-secondary dark:hover:bg-white/10 dark:hover:text-ink-dark';
@endphp

<x-app-layout>
    <x-slot name="title">Admin · {{ $title }}</x-slot>

    <x-slot name="header">
        <div>
            <p class="eyebrow">Admin</p>
            <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">{{ $title }}</h1>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:grid lg:grid-cols-[14rem_minmax(0,1fr)] lg:gap-8 lg:px-8">
            {{-- Phones and tablets: one swipeable segmented row. --}}
            <nav class="-mx-4 mb-6 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0 lg:hidden" aria-label="Admin sections">
                <div class="segmented">
                    @foreach ($tabs as $route => [$label])
                        <a href="{{ route($route) }}"
                           @class(['segment min-h-[44px]', 'segment-active' => request()->routeIs($route)])
                           @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </div>
            </nav>

            {{-- Desktop: sidebar card, active item is a black pill. --}}
            <aside class="hidden lg:block">
                <nav class="card sticky top-24 space-y-1 p-3" aria-label="Admin sections">
                    @foreach ($tabs as $route => [$label, $icon])
                        <a href="{{ route($route) }}"
                           @class(['focus-ring flex min-h-[44px] items-center gap-3 rounded-full px-4 text-callout font-medium transition duration-250 ease-apple', $on => request()->routeIs($route), $off => ! request()->routeIs($route)])
                           @if (request()->routeIs($route)) aria-current="page" @endif>
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="min-w-0">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-app-layout>
