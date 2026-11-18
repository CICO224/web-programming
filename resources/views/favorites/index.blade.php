<x-app-layout>
    <x-slot name="title">My favorites</x-slot>

    <x-slot name="header">
        <div>
            <p class="eyebrow">Saved</p>
            <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">My favorites</h1>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($recipes->isEmpty())
                <div class="glass flex flex-col items-center rounded-sheet px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                    </span>
                    <h2 class="mt-5 text-headline text-ink dark:text-ink-dark">No favorites yet</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Tap the ♡ on any recipe to save it here.</p>
                    <a href="{{ route('recipes.index') }}" class="btn-primary mt-6">Browse recipes</a>
                </div>
            @else
                <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    {{ $recipes->total() }} saved {{ Str::plural('recipe', $recipes->total()) }}.
                    Tap the heart again to remove one. It disappears from this list next time you open it.
                </p>

                <h2 class="sr-only">Saved recipes</h2>
                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>

                <div class="mt-10">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
