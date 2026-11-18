{{--
    Recipe summary card for grids (Home, Browse, Favorites, My Recipes...).
    Load recipes with ->with('category')->withStats($user) to avoid extra queries.
    Anything put between the tags shows at the bottom, e.g. Edit/Delete buttons.
--}}
@props(['recipe'])

<article {{ $attributes->merge(['class' => 'card group relative flex flex-col p-2 transition duration-250 ease-apple lg:hover:-translate-y-1 lg:hover:shadow-sheet']) }}>
    <a href="{{ route('recipes.show', $recipe) }}" class="block aspect-[4/3] overflow-hidden rounded-[12px]" tabindex="-1" aria-hidden="true">
        <x-recipe-image :recipe="$recipe" class="h-full w-full transition duration-500 ease-apple group-hover:scale-105" />
    </a>

    @if ($recipe->category)
        <span class="pointer-events-none absolute left-4 top-4 rounded-full bg-black/55 px-3 py-1 text-footnote font-medium text-white backdrop-blur-md">{{ $recipe->category->name }}</span>
    @endif

    <x-favorite-button :recipe="$recipe" :favorited="$recipe->is_favorited ?? false" class="absolute right-4 top-4 z-10" />

    <div class="flex flex-1 flex-col gap-2 px-2 pb-2 pt-3">
        <h3 class="text-headline tracking-tight text-ink dark:text-ink-dark">
            <a href="{{ route('recipes.show', $recipe) }}" class="focus-ring rounded-control after:absolute after:inset-0 after:content-[''] hover:underline">{{ $recipe->title }}</a>
        </h3>

        <x-star-rating :rating="$recipe->reviews_avg_rating" :count="$recipe->reviews_count ?? 0" />

        <div class="mt-auto flex flex-wrap items-center gap-1.5 pt-1 text-footnote text-ink-secondary dark:text-ink-dark-secondary">
            <span class="inline-flex items-center gap-1 rounded-full bg-black/[.04] px-2.5 py-1 dark:bg-white/[.08]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .41.34.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd"/></svg>
                {{ $recipe->total_time }} min
            </span>
            <span class="rounded-full bg-black/[.04] px-2.5 py-1 dark:bg-white/[.08]">{{ $recipe->difficulty->label() }}</span>
            <span class="rounded-full bg-black/[.04] px-2.5 py-1 dark:bg-white/[.08]">{{ $recipe->servings }} {{ Str::plural('serving', $recipe->servings) }}</span>
        </div>

        @if ($slot->isNotEmpty())
            <div class="relative z-10 flex items-center gap-2 border-t border-hairline pt-3 dark:border-hairline-dark">{{ $slot }}</div>
        @endif
    </div>
</article>
