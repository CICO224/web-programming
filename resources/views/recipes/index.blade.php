<x-app-layout>
    <x-slot name="title">Discover recipes</x-slot>

    <x-slot name="header">
        <div>
            <p class="eyebrow">Discover</p>
            <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">Find a recipe</h1>
        </div>
    </x-slot>

    @php
        $query = $filters['q'] ?? '';
        $selectedCategory = $filters['category'] ?? null;
        $hasActiveFilters = filled($query) || filled($selectedCategory);
    @endphp

    <div class="py-6" x-data="{ loading: false }" @pageshow.window="loading = false">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Search bar --}}
            <form method="GET" action="{{ route('recipes.index') }}" role="search" class="space-y-4" @submit="loading = true">
                @if ($selectedCategory)
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif

                <div class="glass flex items-center gap-2 rounded-full p-1.5 shadow-card focus-within:ring-2 focus-within:ring-brand-500">
                    <button type="submit" class="icon-btn bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-label="Search">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                    </button>
                    <label for="q" class="sr-only">Search recipes</label>
                    <input id="q" type="search" name="q" value="{{ $query }}" placeholder="Search recipes or ingredients…"
                           class="min-w-0 flex-1 border-0 bg-transparent px-2 text-body text-ink placeholder:text-ink-tertiary focus:ring-0 dark:text-ink-dark dark:placeholder:text-ink-dark-tertiary">
                    @if ($query !== '')
                        <a href="{{ route('recipes.index', array_filter(['category' => $selectedCategory])) }}"
                           class="icon-btn text-ink-secondary hover:bg-black/5 hover:text-ink dark:text-ink-dark-secondary dark:hover:bg-white/10"
                           aria-label="Clear search">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Category pills --}}
            @if ($categories->isNotEmpty())
                <nav class="-mx-4 mt-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0" aria-label="Filter by category">
                    <a href="{{ route('recipes.index', array_filter(['q' => $query])) }}"
                       @click="loading = true"
                       @if (! $selectedCategory) aria-current="page" @endif
                       @class([
                           'focus-ring inline-flex min-h-[44px] shrink-0 items-center rounded-full px-4 text-callout font-medium transition duration-250 ease-apple',
                           'bg-ink text-white dark:bg-ink-dark dark:text-ink' => ! $selectedCategory,
                           'chip' => $selectedCategory,
                       ])>
                        All categories
                    </a>
                    @foreach ($categories as $category)
                        @php($isSelected = $selectedCategory === $category->slug)
                        <a href="{{ route('recipes.index', array_filter(['q' => $query, 'category' => $category->slug])) }}"
                           @click="loading = true"
                           @if ($isSelected) aria-current="page" @endif
                           @class([
                               'focus-ring inline-flex min-h-[44px] shrink-0 items-center rounded-full px-4 text-callout font-medium transition duration-250 ease-apple',
                               'bg-ink text-white dark:bg-ink-dark dark:text-ink' => $isSelected,
                               'chip' => ! $isSelected,
                           ])>
                            {{ $category->name }}
                        </a>
                    @endforeach
                </nav>
            @endif

            {{-- Result count + clear --}}
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary" aria-live="polite">
                    @if ($recipes->total() === 0)
                        No recipes found
                    @else
                        Showing {{ $recipes->firstItem() }}–{{ $recipes->lastItem() }} of {{ $recipes->total() }} {{ Str::plural('recipe', $recipes->total()) }}
                    @endif
                    @if ($query !== '')
                        for “<span class="font-medium text-ink dark:text-ink-dark">{{ $query }}</span>”
                    @endif
                </p>
                @if ($hasActiveFilters)
                    <a href="{{ route('recipes.index') }}" class="btn-ghost min-h-[44px] px-4">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        Clear filters
                    </a>
                @endif
            </div>

            @if ($recipes->isEmpty())
                <div class="glass mt-6 flex flex-col items-center rounded-sheet px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                    </span>
                    <h2 class="mt-5 text-headline text-ink dark:text-ink-dark">No recipes match that search</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Try another dish name or browse every category.</p>
                    <a href="{{ route('recipes.index') }}" class="btn-primary mt-6">See all recipes</a>
                </div>
            @else
                <h2 class="sr-only">Recipes</h2>

                {{-- Skeleton cards while loading --}}
                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" x-show="loading" x-cloak aria-hidden="true">
                    @for ($i = 0; $i < min(8, $recipes->count()); $i++)
                        <div class="card p-2">
                            <div class="aspect-[4/3] animate-pulse rounded-[12px] bg-black/[.06] dark:bg-white/[.08]"></div>
                            <div class="space-y-2.5 px-2 pb-2 pt-3">
                                <div class="h-4 w-3/4 animate-pulse rounded-full bg-black/[.06] dark:bg-white/[.08]"></div>
                                <div class="h-3 w-1/3 animate-pulse rounded-full bg-black/[.06] dark:bg-white/[.08]"></div>
                            </div>
                        </div>
                    @endfor
                </div>

                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" x-show="!loading" :aria-busy="loading.toString()">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>

                <div class="mt-10" @click="if ($event.target.closest('a[href]')) loading = true">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
