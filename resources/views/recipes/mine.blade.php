<x-app-layout>
    <x-slot name="title">{{ __('My recipes') }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="page-title">{{ __('My recipes') }}</h1>
                <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Recipes you have shared with the community.') }}</p>
            </div>
            @if ($recipes->isNotEmpty())
                <a href="{{ route('recipes.create') }}" class="btn-primary">{{ __('New recipe') }}</a>
            @endif
        </div>
    </x-slot>

    <div>
        <div class="mx-auto max-w-5xl px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
            @if ($recipes->isEmpty())
                <div class="card flex flex-col items-center px-6 py-16 text-center">
                    <x-icon-tile name="chef-hat" class="h-14 w-14" icon="h-7 w-7" />
                    <h2 class="mt-4 text-headline text-ink dark:text-ink-dark">{{ __('You haven\'t shared any recipes yet') }}</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Post your first one and other cooks can rate it and add it to their meal plans.') }}</p>
                    <a href="{{ route('recipes.create') }}" class="btn-primary mt-6">{{ __('Share a recipe') }}</a>
                </div>
            @else
                <h2 class="sr-only">{{ __('Your recipes') }}</h2>
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe">
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn-ink min-h-[36px] px-3 text-footnote">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                  @submit="if (!confirm(@js(__('Delete ":title" for good?', ['title' => $recipe->title])))) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-ghost min-h-[36px] px-3 text-footnote text-red-600 dark:text-red-400">{{ __('Delete') }}</button>
                            </form>
                        </x-recipe-card>
                    @endforeach
                </div>

                <div class="mt-8">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
