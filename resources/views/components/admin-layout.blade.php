{{-- Page frame for the admin panel: the normal layout plus a row of admin tabs. --}}
@props(['title'])

@php
    $tabs = [
        'admin.dashboard' => 'Dashboard',
        'admin.users.index' => 'Users',
        'admin.recipes.index' => 'Recipes',
        'admin.categories.index' => 'Categories',
        'admin.ingredients.index' => 'Ingredients',
        'admin.reviews.index' => 'Reviews',
    ];
@endphp

<x-app-layout>
    <x-slot name="title">Admin · {{ $title }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="flex items-center gap-2 font-semibold text-xl text-gray-800 leading-tight">
                <span class="rounded bg-gray-900 px-2 py-0.5 text-xs font-bold uppercase tracking-wide text-white">Admin</span>
                {{ $title }}
            </h2>
        </div>
        <nav class="-mb-6 mt-4 flex gap-1 overflow-x-auto" aria-label="Admin sections">
            @foreach ($tabs as $route => $label)
                <a href="{{ route($route) }}"
                   @class([
                       'whitespace-nowrap border-b-2 px-3 py-2 text-sm font-medium',
                       'border-brand-600 text-brand-700' => request()->routeIs($route),
                       'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700' => ! request()->routeIs($route),
                   ])
                   @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
