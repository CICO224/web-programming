<x-app-layout>
    <x-slot name="title">{{ __('My favorites') }}</x-slot>
    <x-slot name="width">max-w-5xl</x-slot>

    <x-slot name="header">
        <h1 class="page-title">{{ __('My favorites') }}</h1>
        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Recipes you have saved for later.') }}</p>
    </x-slot>

    <div class="py-0">
        <div class="mx-auto max-w-5xl px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
            @if ($recipes->isEmpty())
                <div class="card flex flex-col items-center px-6 py-16 text-center">
                    <x-icon-tile name="heart" class="h-14 w-14" icon="h-7 w-7" />
                    <h2 class="mt-4 text-headline text-ink dark:text-ink-dark">{{ __('No favorites yet') }}</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Tap the heart on any recipe to save it here.') }}</p>
                    <a href="{{ route('recipes.index') }}" class="btn-primary mt-6">{{ __('Browse recipes') }}</a>
                </div>
            @else
                <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    {{ trans_choice(':count saved recipe.|:count saved recipes.', $recipes->total()) }}
                    {{ __('Tap the heart again to remove one. It disappears from this list next time you open it.') }}
                </p>

                <h2 class="sr-only">{{ __('Saved recipes') }}</h2>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>

                <div class="mt-10">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
