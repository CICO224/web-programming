<x-app-layout>
    <x-slot name="title">New recipe</x-slot>

    <x-slot name="header">
        <p class="eyebrow">Share with the community</p>
        <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">New recipe</h1>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @include('recipes.partials.form', ['action' => route('recipes.store')])
        </div>
    </div>
</x-app-layout>
