<x-app-layout>
    <x-slot name="title">{{ __('Discover recipes') }}</x-slot>

    <x-slot name="header">
        <h1 class="page-title">{{ __('Find a recipe') }}</h1>
        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Search dishes by name or ingredient, or filter by category.') }}</p>
    </x-slot>

    @php
        $query = $filters['q'] ?? '';
        $selectedCategory = $filters['category'] ?? null;
        $hasActiveFilters = filled($query) || filled($selectedCategory);
    @endphp

    <div x-data="{ loading: false }" @pageshow.window="loading = false">
        <div class="mx-auto max-w-5xl px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
            {{-- Search bar --}}
            <form method="GET" action="{{ route('recipes.index') }}" role="search" class="flex items-center gap-2" @submit="loading = true">
                @if ($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif

                <div class="relative flex-1">
                    <label for="q" class="sr-only">{{ __('Search recipes') }}</label>
                    <x-icon name="search" class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-tertiary dark:text-ink-dark-tertiary" />
                    <input id="q" type="search" name="q" value="{{ $query }}" placeholder="{{ __('Search recipes or ingredients…') }}"
                           class="field ps-10 {{ $query !== '' ? 'pe-10' : '' }}">
                    @if ($query !== '')
                        <a href="{{ route('recipes.index', array_filter(['category' => $selectedCategory])) }}"
                           class="absolute end-1.5 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-ink-tertiary hover:text-ink dark:text-ink-dark-tertiary dark:hover:text-ink-dark"
                           aria-label="{{ __('Clear search') }}">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </a>
                    @endif
                </div>
                <button type="submit" class="btn-primary shrink-0">{{ __('Search') }}</button>
            </form>

            {{-- Category segmented filter --}}
            @if ($categories->isNotEmpty())
                <div class="-mx-4 mt-5 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0">
                    <nav class="segmented inline-flex" aria-label="{{ __('Filter by category') }}">
                        <a href="{{ route('recipes.index', array_filter(['q' => $query])) }}"
                           @click="loading = true"
                           @if (! $selectedCategory) aria-current="page" @endif
                           @class([
                               'segment whitespace-nowrap',
                               'segment-active' => ! $selectedCategory,
                           ])>
                            {{ __('All categories') }}
                        </a>
                        @foreach ($categories as $category)
                            @php($isSelected = $selectedCategory === $category->slug)
                            <a href="{{ route('recipes.index', array_filter(['q' => $query, 'category' => $category->slug])) }}"
                               @click="loading = true"
                               @if ($isSelected) aria-current="page" @endif
                               @class([
                                   'segment whitespace-nowrap',
                                   'segment-active' => $isSelected,
                               ])>
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </nav>
                </div>
            @endif

            {{-- Result count + clear --}}
            <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
                <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary" aria-live="polite">
                    @if ($recipes->total() === 0)
                        {{ __('No recipes found') }}
                    @else
                        {{ trans_choice('Showing :from–:to of :count recipe|Showing :from–:to of :count recipes', $recipes->total(), ['from' => $recipes->firstItem(), 'to' => $recipes->lastItem()]) }}
                    @endif
                    @if ($query !== '')
                        {{ __('for') }} “<span class="font-medium text-ink dark:text-ink-dark">{{ $query }}</span>”
                    @endif
                </p>
                @if ($hasActiveFilters)
                    <a href="{{ route('recipes.index') }}" class="text-link text-callout">{{ __('Clear filters') }}</a>
                @endif
            </div>

            @if ($recipes->isEmpty())
                <div class="card mt-5 flex flex-col items-center px-6 py-16 text-center">
                    <x-icon-tile name="search" class="h-14 w-14" icon="h-7 w-7" />
                    <h2 class="mt-4 text-headline text-ink dark:text-ink-dark">{{ __('No recipes match that search') }}</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Try another dish name or browse every category.') }}</p>
                    <a href="{{ route('recipes.index') }}" class="btn-ink mt-6">{{ __('See all recipes') }}</a>
                </div>
            @else
                <h2 class="sr-only">{{ __('Recipes') }}</h2>

                {{-- Static placeholder cards while loading --}}
                <div class="mt-4 grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3" x-show="loading" x-cloak aria-hidden="true">
                    @for ($i = 0; $i < min(8, $recipes->count()); $i++)
                        <div class="card !p-2">
                            <div class="aspect-[4/3] rounded-xl bg-black/[.06] dark:bg-white/[.08]"></div>
                            <div class="space-y-2.5 px-2 pb-2 pt-3">
                                <div class="h-4 w-3/4 rounded-full bg-black/[.06] dark:bg-white/[.08]"></div>
                                <div class="h-3 w-1/3 rounded-full bg-black/[.06] dark:bg-white/[.08]"></div>
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3" x-show="!loading" :aria-busy="loading.toString()">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>

                <div class="mt-8" @click="if ($event.target.closest('a[href]')) loading = true">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
