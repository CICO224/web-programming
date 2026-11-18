<x-app-layout>
    <div class="max-w-7xl mx-auto space-y-16 px-4 pt-6 sm:px-6 lg:space-y-20 lg:px-8">
        {{-- Hero: black wave panel, one primary action (search). --}}
        <section class="panel-dark px-6 py-14 sm:px-12 sm:py-20 lg:py-24" aria-labelledby="hero-heading">
            <x-wave-art class="opacity-90 max-sm:opacity-50" />

            <div class="max-w-xl">
                <p class="text-footnote font-semibold uppercase tracking-[.18em] text-white/60">Recipes · Meal plans · Shopping lists</p>
                <h1 id="hero-heading" class="mt-4 text-[2.5rem] font-semibold leading-[1.05] tracking-tight sm:text-6xl">
                    Plan your week, one tasty recipe at a time.
                </h1>
                <p class="mt-5 max-w-md text-body text-white/70">
                    Find recipes shared by home cooks, put them on your weekly meal plan, and get one shopping list for everything.
                </p>

                <form action="{{ route('recipes.index') }}" method="GET" role="search"
                      class="mt-8 flex max-w-lg items-center gap-2 rounded-full bg-white/10 p-1.5 ring-1 ring-inset ring-white/20 backdrop-blur-xl focus-within:ring-2 focus-within:ring-brand-500">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-ink" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                    </span>
                    <label for="hero-search" class="sr-only">Search recipes</label>
                    <input id="hero-search" type="search" name="q" placeholder="Find a recipe"
                           class="min-w-0 flex-1 border-0 bg-transparent px-1 text-callout text-white placeholder:text-white/50 focus:ring-0">
                    <button type="submit" class="btn-primary">Search</button>
                </form>

                <div class="mt-6 flex flex-wrap gap-2">
                    <a href="{{ route('recipes.index') }}" class="btn-ghost-light">Browse all recipes</a>
                    <a href="{{ route('what-can-i-cook') }}" class="btn-ghost-light">What can I cook?</a>
                    @guest
                        <a href="{{ route('register') }}" class="btn-ghost-light">Create a free account</a>
                    @endguest
                </div>
            </div>
        </section>

        {{-- Categories --}}
        <section aria-labelledby="categories-heading">
            <p class="eyebrow">Explore</p>
            <h2 id="categories-heading" class="section-title mt-1">Browse by category</h2>
            <div class="-mx-4 mt-5 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
                @foreach ($categories as $category)
                    <a href="{{ route('recipes.index', ['category' => $category->slug]) }}" class="chip">
                        {{ $category->name }}
                        <span class="chip-count">{{ $category->recipes_count }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Top rated --}}
        @if ($topRated->isNotEmpty())
            <section aria-labelledby="top-heading">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Loved by cooks</p>
                        <h2 id="top-heading" class="section-title mt-1">Top rated</h2>
                    </div>
                    <a href="{{ route('recipes.index', ['sort' => 'top-rated']) }}" class="btn-ghost">See all</a>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($topRated as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- How it works --}}
        <section aria-labelledby="how-heading">
            <p class="eyebrow">Three steps</p>
            <h2 id="how-heading" class="section-title mt-1">How MealMate works</h2>
            <ol class="mt-6 grid gap-4 md:grid-cols-3">
                @foreach ([
                    ['Find recipes', 'Search by name or ingredient, filter by time or difficulty, and save the ones you like.'],
                    ['Plan your week', 'Drop recipes into breakfast, lunch and dinner slots for each day of the week.'],
                    ['Shop once', 'Get one shopping list with every ingredient added up, e.g. 200 g + 300 g chicken = 500 g.'],
                ] as $i => [$heading, $text])
                    <li class="glass flex flex-col gap-4 rounded-sheet p-6">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-ink text-headline text-white dark:bg-ink-dark dark:text-ink">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="text-headline text-ink dark:text-ink-dark">{{ $heading }}</h3>
                            <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Latest: swipeable row on phones, grid on larger screens. --}}
        <section aria-labelledby="latest-heading">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Fresh from the kitchen</p>
                    <h2 id="latest-heading" class="section-title mt-1">Latest recipes</h2>
                </div>
                <a href="{{ route('recipes.index') }}" class="btn-ghost">See all</a>
            </div>
            @if ($latest->isEmpty())
                <div class="glass mt-6 rounded-sheet px-6 py-12 text-center">
                    <p class="text-ink-secondary dark:text-ink-dark-secondary">No recipes yet. Be the first to share one!</p>
                </div>
            @else
                <div class="-mx-4 mt-6 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-px-4 px-4 pb-4 sm:mx-0 sm:grid sm:snap-none sm:grid-cols-2 sm:gap-5 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-4">
                    @foreach ($latest as $recipe)
                        <x-recipe-card :recipe="$recipe" class="w-[78%] shrink-0 snap-start sm:w-auto" />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Call to action --}}
        <section class="panel-dark px-6 py-12 sm:px-12 sm:py-16" aria-labelledby="cta-heading">
            <x-wave-art :sphere="false" class="opacity-70" />
            <div class="flex flex-col items-start gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-lg">
                    <h2 id="cta-heading" class="text-title tracking-tight">Got a recipe everyone asks you for?</h2>
                    <p class="mt-2 text-body text-white/70">Share it with other cooks and see how they rate it.</p>
                </div>
                <a href="{{ auth()->check() ? route('recipes.create') : route('register') }}"
                   class="btn shrink-0 bg-white text-ink hover:bg-white/90">
                    {{ auth()->check() ? 'Share a recipe' : 'Join MealMate, it’s free' }}
                </a>
            </div>
        </section>
    </div>
</x-app-layout>
