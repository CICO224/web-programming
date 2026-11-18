<x-app-layout>
    <x-slot name="title">New recipe</x-slot>

    <x-slot name="header">
        <h2 class="text-large-title text-ink dark:text-ink-dark">Share a new recipe</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @include('recipes.partials.form', ['action' => route('recipes.store')])
        </div>
    </div>
</x-app-layout>
