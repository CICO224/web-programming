{{--
    Recipe summary card for grids (Home, Browse, Favorites, My Recipes...).
    Load recipes with ->with('category')->withStats($user) to avoid extra queries.
    Anything put between the tags shows at the bottom, e.g. Edit/Delete buttons.
--}}
@props(['recipe'])

<article class="group relative flex flex-col overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 transition hover:shadow-md">
    <a href="{{ route('recipes.show', $recipe) }}" class="block aspect-[4/3] overflow-hidden" tabindex="-1" aria-hidden="true">
        <x-recipe-image :recipe="$recipe" class="h-full w-full transition duration-300 group-hover:scale-105" />
    </a>

    <x-favorite-button :recipe="$recipe" :favorited="$recipe->is_favorited ?? false" class="absolute right-3 top-3" />

    <div class="flex flex-1 flex-col gap-2 p-4">
        @if ($recipe->category)
            <span class="text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $recipe->category->name }}</span>
        @endif

        <h3 class="text-base font-semibold leading-snug text-gray-900">
            <a href="{{ route('recipes.show', $recipe) }}" class="hover:text-brand-700">{{ $recipe->title }}</a>
        </h3>

        <x-star-rating :rating="$recipe->reviews_avg_rating" :count="$recipe->reviews_count ?? 0" />

        <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-2 text-xs text-gray-500">
            <span class="inline-flex items-center gap-1">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .41.34.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd"/></svg>
                {{ $recipe->total_time }} min
            </span>
            <span aria-hidden="true">&middot;</span>
            <span>{{ $recipe->difficulty->label() }}</span>
            <span aria-hidden="true">&middot;</span>
            <span>{{ $recipe->servings }} {{ Str::plural('serving', $recipe->servings) }}</span>
        </div>

        @if ($slot->isNotEmpty())
            <div class="flex items-center gap-2 border-t border-gray-100 pt-3">{{ $slot }}</div>
        @endif
    </div>
</article>
