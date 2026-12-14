<x-app-layout>
    <x-slot name="title">My recipes</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="page-title">My recipes</h1>
                <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Recipes you have shared with the community.</p>
            </div>
            @if ($recipes->isNotEmpty())
                <a href="{{ route('recipes.create') }}" class="btn-primary">New recipe</a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($recipes->isEmpty())
                <div class="card flex flex-col items-center px-6 py-16 text-center">
                    <span class="text-3xl" aria-hidden="true">🍳</span>
                    <h2 class="mt-4 text-headline text-ink dark:text-ink-dark">You haven't shared any recipes yet</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Post your first one and other cooks can rate it and add it to their meal plans.</p>
                    <a href="{{ route('recipes.create') }}" class="btn-primary mt-6">Share a recipe</a>
                </div>
            @else
                <h2 class="sr-only">Your recipes</h2>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe">
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn-ink min-h-[36px] px-3 text-footnote">Edit</a>
                            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                  @submit="if (!confirm(@js('Delete "'.$recipe->title.'" for good?'))) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-ghost min-h-[36px] px-3 text-footnote text-red-600 dark:text-red-400">Delete</button>
                            </form>
                        </x-recipe-card>
                    @endforeach
                </div>

                <div class="mt-10">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
