<x-app-layout>
    <x-slot name="title">My recipes</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Your kitchen</p>
                <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">My recipes</h1>
            </div>
            <a href="{{ route('recipes.create') }}" class="btn-primary">New recipe</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($recipes->isEmpty())
                <div class="glass flex flex-col items-center rounded-sheet px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </span>
                    <h2 class="mt-5 text-headline text-ink dark:text-ink-dark">You haven't shared any recipes yet</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Post your first one and other cooks can rate it and add it to their meal plans.</p>
                    <a href="{{ route('recipes.create') }}" class="btn-primary mt-6">Share a recipe</a>
                </div>
            @else
                <h2 class="sr-only">Your recipes</h2>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe">
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn-ghost min-h-[36px] px-4">Edit</a>
                            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                  @submit="if (!confirm(@js('Delete "'.$recipe->title.'" for good?'))) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="focus-ring inline-flex min-h-[36px] items-center justify-center rounded-full px-4 text-callout font-semibold text-red-600 ring-1 ring-inset ring-red-600/25 transition duration-250 ease-apple hover:bg-red-50 active:scale-97 dark:text-red-400 dark:ring-red-400/30 dark:hover:bg-red-400/10">Delete</button>
                            </form>
                        </x-recipe-card>
                    @endforeach
                </div>

                <div class="mt-10">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
