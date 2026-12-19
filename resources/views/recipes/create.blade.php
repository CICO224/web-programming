<x-app-layout>
    <x-slot name="title">{{ __('New recipe') }}</x-slot>

    <x-slot name="header">
        <h1 class="page-title">{{ __('New recipe') }}</h1>
        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Share a dish with the community.') }}</p>
    </x-slot>

    <div>
        <div class="mx-auto max-w-5xl px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
            @include('recipes.partials.form', ['action' => route('recipes.store')])
        </div>
    </div>
</x-app-layout>
