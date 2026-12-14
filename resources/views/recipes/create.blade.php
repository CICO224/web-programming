<x-app-layout>
    <x-slot name="title">New recipe</x-slot>

    <x-slot name="header">
        <h1 class="page-title">New recipe</h1>
        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Share a dish with the community.</p>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('recipes.partials.form', ['action' => route('recipes.store')])
        </div>
    </div>
</x-app-layout>
