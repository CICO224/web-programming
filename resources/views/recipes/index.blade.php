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
        $selectClass = 'field-pill cursor-pointer pe-10 sm:w-auto';
        $activeFilters = collect([$filters['category'], $filters['difficulty'], $filters['max_time']])->filter()->count();
    @endphp

    {{-- loading: skeleton cards while the next results load. filtersOpen: the phone filter sheet. --}}
    <div class="py-6" x-data="{ loading: false, filtersOpen: false, wide: window.matchMedia('(min-width: 640px)').matches }"
         @resize.window.debounce.150ms="wide = window.matchMedia('(min-width: 640px)').matches"
         @keydown.escape.window="if (filtersOpen) { filtersOpen = false; $refs.filtersTrigger.focus() }" @pageshow.window="loading = false">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('recipes.index') }}" role="search" class="space-y-4" @submit="loading = true; filtersOpen = false">
                <div class="glass flex items-center gap-2 rounded-full p-1.5 shadow-card focus-within:ring-2 focus-within:ring-brand-500">
                    <button type="submit" class="icon-btn bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-label="Search">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                    </button>
                    <label for="q" class="sr-only">Search</label>
                    <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search recipes or ingredients…"
                           class="min-w-0 flex-1 border-0 bg-transparent px-2 text-body text-ink placeholder:text-ink-tertiary focus:ring-0 dark:text-ink-dark dark:placeholder:text-ink-dark-tertiary">
                </div>

                <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    {{-- Phones: one "Filters" pill that opens a bottom sheet. --}}
                    <button type="button" class="btn-ghost self-start sm:hidden" x-ref="filtersTrigger" @click="filtersOpen = true; $nextTick(() => $refs.filtersClose.focus())"
                            aria-haspopup="dialog" aria-expanded="false" :aria-expanded="filtersOpen.toString()" aria-controls="filter-sheet">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2.5 5.25A.75.75 0 0 1 3.25 4.5h13.5a.75.75 0 0 1 0 1.5H3.25a.75.75 0 0 1-.75-.75Zm2.5 4.75a.75.75 0 0 1 .75-.75h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 10Zm2.75 4a.75.75 0 0 0 0 1.5h4.5a.75.75 0 0 0 0-1.5h-4.5Z"/></svg>
                        Filters
                        @if ($activeFilters > 0)
                            <span class="chip-count">{{ $activeFilters }}</span>
                            <span class="sr-only">active</span>
                        @endif
                    </button>

                    {{-- The same three selects: a bottom sheet on phones, inline pills from sm up
                         (inline ones apply as soon as they change; the sheet waits for "Show results"). --}}
                    <div id="filter-sheet" @keydown.tab="if (filtersOpen) { const f = [...$el.querySelectorAll('button, a[href], select')]; if ($event.shiftKey && document.activeElement === f[0]) { $event.preventDefault(); f[f.length - 1].focus() } else if (! $event.shiftKey && document.activeElement === f[f.length - 1]) { $event.preventDefault(); f[0].focus() } }"
                         class="max-sm:fixed max-sm:inset-0 max-sm:z-50 max-sm:hidden max-sm:items-end"
                         :class="filtersOpen ? 'max-sm:!flex' : ''"
                         :role="wide ? null : 'dialog'" :aria-modal="wide ? null : 'true'" aria-labelledby="filter-sheet-title">
                        <div class="sheet-backdrop absolute inset-0 sm:hidden" @click="filtersOpen = false; $refs.filtersTrigger.focus()" aria-hidden="true"></div>

                        <div class="max-sm:sheet max-sm:relative max-sm:space-y-4 max-sm:p-5 max-sm:pb-[max(1.25rem,env(safe-area-inset-bottom))] sm:flex sm:flex-wrap sm:gap-2">
                            <div class="flex items-center justify-between sm:hidden">
                                <h2 id="filter-sheet-title" class="text-headline text-ink dark:text-ink-dark">Filters</h2>
                                <button type="button" class="icon-btn bg-black/5 text-ink dark:bg-white/10 dark:text-ink-dark" x-ref="filtersClose" @click="filtersOpen = false; $refs.filtersTrigger.focus()" aria-label="Close filters">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                                </button>
                            </div>

                            <div>
                                <label for="category" class="field-label sm:sr-only">Category</label>
                                <select id="category" name="category" class="{{ $selectClass }}" @change="wide && $el.form.requestSubmit()">
                                    <option value="">All categories</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="difficulty" class="field-label sm:sr-only">Difficulty</label>
                                <select id="difficulty" name="difficulty" class="{{ $selectClass }}" @change="wide && $el.form.requestSubmit()">
                                    <option value="">Any difficulty</option>
                                    @foreach ($difficulties as $difficulty)
                                        <option value="{{ $difficulty->value }}" @selected($filters['difficulty'] === $difficulty->value)>{{ $difficulty->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="max_time" class="field-label sm:sr-only">Total time</label>
                                <select id="max_time" name="max_time" class="{{ $selectClass }}" @change="wide && $el.form.requestSubmit()">
                                    <option value="">Any time</option>
                                    @foreach ([15 => '15 min or less', 30 => '30 min or less', 60 => '1 hour or less'] as $minutes => $label)
                                        <option value="{{ $minutes }}" @selected($filters['max_time'] === $minutes)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex gap-2 pt-2 sm:hidden">
                                <a href="{{ route('recipes.index', array_filter(['q' => $filters['q'], 'sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null])) }}"
                                   class="btn-ghost flex-1">Reset</a>
                                <button type="submit" class="btn-primary flex-1">Show results</button>
                            </div>
                        </div>
                    </div>

                    {{-- Sort: segmented control (radio buttons underneath, so it works with the keyboard). --}}
                    <fieldset class="relative -mx-4 min-w-0 overflow-x-auto px-4 sm:mx-0 sm:px-0">
                        <legend class="sr-only">Sort by</legend>
                        <div class="segmented">
                            @foreach ($sorts as $value => $label)
                                <label class="relative">
                                    <input type="radio" name="sort" value="{{ $value }}" class="peer sr-only"
                                           @checked($filters['sort'] === $value) @change="$el.form.requestSubmit()">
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
                <h2 class="sr-only">Recipes</h2>
                {{-- Skeleton cards while the next results load (shown by the form / pagination clicks). --}}
                <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4" x-show="loading" x-cloak aria-hidden="true">
                    @for ($i = 0; $i < min(8, $recipes->count()); $i++)
                        <div class="card p-2">
                            <div class="aspect-[4/3] animate-pulse rounded-[12px] bg-black/[.06] dark:bg-white/[.08]"></div>
                            <div class="space-y-2.5 px-2 pb-2 pt-3">
                                <div class="h-4 w-3/4 animate-pulse rounded-full bg-black/[.06] dark:bg-white/[.08]"></div>
                                <div class="h-3 w-1/3 animate-pulse rounded-full bg-black/[.06] dark:bg-white/[.08]"></div>
                                <div class="flex gap-1.5 pt-1"><div class="h-6 w-16 animate-pulse rounded-full bg-black/[.06] dark:bg-white/[.08]"></div><div class="h-6 w-12 animate-pulse rounded-full bg-black/[.06] dark:bg-white/[.08]"></div></div>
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
