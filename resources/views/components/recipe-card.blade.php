{{--
    Recipe summary for grids (Home, Browse, Favorites, My Recipes...): photo, title, one grey meta line.
    Load recipes with ->with('category')->withStats($user) to avoid extra queries.
    Anything put between the tags shows at the bottom, e.g. Edit/Delete buttons.
--}}
@props(['recipe'])

@php
    $meta = [$recipe->total_time.' '.__('min'), trans_choice(':count serving|:count servings', $recipe->servings)];
    $rated = ($recipe->reviews_count ?? 0) > 0;
@endphp

<article {{ $attributes->merge(['class' => 'group relative flex flex-col']) }}>
    <a href="{{ route('recipes.show', $recipe) }}" class="block aspect-[4/3] overflow-hidden rounded-xl ring-1 ring-hairline dark:ring-hairline-dark" tabindex="-1" aria-hidden="true">
        <x-recipe-image :recipe="$recipe" class="h-full w-full" />
    </a>

    <x-favorite-button :recipe="$recipe" :favorited="$recipe->is_favorited ?? false" class="absolute right-2 top-2 z-10" />

    <div class="flex flex-1 flex-col pt-3">
        <h3 class="text-headline text-ink dark:text-ink-dark">
            <a href="{{ route('recipes.show', $recipe) }}" class="focus-ring rounded-control after:absolute after:inset-0 after:content-[''] hover:underline">{{ $recipe->title }}</a>
        </h3>

        <p class="mt-1 flex flex-wrap items-center gap-x-1 text-footnote text-ink-secondary dark:text-ink-dark-secondary">
            <span>{{ implode(' · ', $meta) }}</span>
            @if ($rated)
                <span aria-hidden="true">·</span>
                <span class="inline-flex items-center gap-1 text-brand-700 dark:text-brand-400"><x-icon name="star" :solid="true" class="h-3.5 w-3.5" />{{ number_format($recipe->reviews_avg_rating, 1) }}</span>
            @endif
        </p>

        @if ($slot->isNotEmpty())
            <div class="relative z-10 mt-2 flex items-center gap-2">{{ $slot }}</div>
        @endif
    </div>
</article>
