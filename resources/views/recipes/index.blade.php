<x-app-layout>
    <x-slot name="title">Browse recipes</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Discover</p>
                <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">Browse recipes</h1>
            </div>
            <a href="{{ route('what-can-i-cook') }}" class="btn-ghost"><span class="sm:hidden">What can I cook?</span><span class="hidden sm:inline">Got ingredients? See what you can cook</span></a>
        </div>
    </x-slot>

    @php
        $selectClass = 'field-pill w-auto cursor-pointer pe-10';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Filters. Changing a dropdown or the sort submits the form straight away. --}}
            <form method="GET" action="{{ route('recipes.index') }}" role="search" class="space-y-4">
                <div class="glass flex items-center gap-2 rounded-full p-1.5 shadow-card focus-within:ring-2 focus-within:ring-brand-500">
                    <button type="submit" class="icon-btn bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-label="Search">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                    </button>
                    <label for="q" class="sr-only">Search</label>
                    <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search recipes or ingredients…"
                           class="min-w-0 flex-1 border-0 bg-transparent px-2 text-body text-ink placeholder:text-ink-tertiary focus:ring-0 dark:text-ink-dark dark:placeholder:text-ink-dark-tertiary">
                </div>

                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    {{-- Filter pills: one swipeable row on phones. --}}
                    <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
                        <label for="category" class="sr-only">Category</label>
                        <select id="category" name="category" class="{{ $selectClass }}" @change="$el.form.submit()">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                            @endforeach
                        </select>

                        <label for="difficulty" class="sr-only">Difficulty</label>
                        <select id="difficulty" name="difficulty" class="{{ $selectClass }}" @change="$el.form.submit()">
                            <option value="">Any difficulty</option>
                            @foreach ($difficulties as $difficulty)
                                <option value="{{ $difficulty->value }}" @selected($filters['difficulty'] === $difficulty->value)>{{ $difficulty->label() }}</option>
                            @endforeach
                        </select>

                        <label for="max_time" class="sr-only">Total time</label>
                        <select id="max_time" name="max_time" class="{{ $selectClass }}" @change="$el.form.submit()">
                            <option value="">Any time</option>
                            @foreach ([15 => '15 min or less', 30 => '30 min or less', 60 => '1 hour or less'] as $minutes => $label)
                                <option value="{{ $minutes }}" @selected($filters['max_time'] === $minutes)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Sort: segmented control (radio buttons underneath, so it works with the keyboard). --}}
                    <fieldset class="-mx-4 min-w-0 overflow-x-auto px-4 sm:mx-0 sm:px-0">
                        <legend class="sr-only">Sort by</legend>
                        <div class="segmented">
                            @foreach ($sorts as $value => $label)
                                <label class="relative">
                                    <input type="radio" name="sort" value="{{ $value }}" class="peer sr-only"
                                           @checked($filters['sort'] === $value) @change="$el.form.submit()">
                                    <span class="segment peer-checked:bg-surface-card peer-checked:text-ink peer-checked:shadow-card peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 dark:peer-checked:bg-surface-raised-dark dark:peer-checked:text-ink-dark">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                </div>

                <noscript><button type="submit" class="btn-primary">Apply</button></noscript>
            </form>

            {{-- Result count + clear --}}
            <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
                <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary" aria-live="polite">
                    @if ($recipes->total() === 0)
                        No recipes found
                    @else
                        Showing {{ $recipes->firstItem() }}–{{ $recipes->lastItem() }} of {{ $recipes->total() }} {{ Str::plural('recipe', $recipes->total()) }}
                    @endif
                    @if ($filters['q'])
                        for “<span class="font-medium text-ink dark:text-ink-dark">{{ $filters['q'] }}</span>”
                    @endif
                </p>
                @if ($hasFilters)
                    <a href="{{ route('recipes.index', ['sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null]) }}"
                       class="btn-ghost min-h-[36px] px-4">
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
                    <h2 class="mt-5 text-headline text-ink dark:text-ink-dark">Nothing matches those filters</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Try a different word or remove a filter.</p>
                    <a href="{{ route('recipes.index') }}" class="btn-primary mt-6">See all recipes</a>
                </div>
            @else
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
