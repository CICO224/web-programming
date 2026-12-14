<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-10 px-4 py-6 sm:px-6 lg:px-8">
        {{-- Intro: title, one-sentence subtitle, 3-row grouped list, one primary CTA --}}
        <section class="max-w-2xl space-y-5" aria-labelledby="hero-heading">
            <div>
                <h1 id="hero-heading" class="page-title">MealMate</h1>
                <p class="mt-2 text-body text-ink-secondary dark:text-ink-dark-secondary">
                    Find a recipe you like, drop it into your weekly lunch and dinner plan, and let MealMate build one combined shopping list for you.
                </p>
            </div>

            <ol class="group-inset" aria-label="How MealMate works">
                <li class="group-row items-start gap-3">
                    <span class="mt-0.5 text-lg leading-none" aria-hidden="true">🔍</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-callout font-semibold text-ink dark:text-ink-dark">Find a recipe</p>
                        <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary">Search dishes by name or category, scale servings, and save your favorites.</p>
                    </div>
                </li>
                <li class="group-row items-start gap-3">
                    <span class="mt-0.5 text-lg leading-none" aria-hidden="true">📅</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-callout font-semibold text-ink dark:text-ink-dark">Plan your week</p>
                        <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary">Drop recipes into lunch and dinner slots across all 7 days of your week.</p>
                    </div>
                </li>
                <li class="group-row items-start gap-3">
                    <span class="mt-0.5 text-lg leading-none" aria-hidden="true">🛒</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-callout font-semibold text-ink dark:text-ink-dark">Shopping list builds itself</p>
                        <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary">Every ingredient is combined and scaled automatically—just tick items off as you shop.</p>
                    </div>
                </li>
            </ol>

            <div>
                @auth
                    <a href="{{ route('planner.index') }}" class="btn-primary">Start planning</a>
                @else
                    <a href="{{ route('recipes.index') }}" class="btn-primary">Browse recipes</a>
                @endauth
            </div>
        </section>

        {{-- Categories --}}
        @if ($categories->isNotEmpty())
            <section aria-labelledby="categories-heading">
                <h2 id="categories-heading" class="section-title">Browse by category</h2>
                <div class="-mx-4 mt-2 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
                    @foreach ($categories as $category)
                        <a href="{{ route('recipes.index', ['category' => $category->slug]) }}" class="chip min-h-[44px]">
                            {{ $category->name }}
                            <span class="chip-count">{{ $category->recipes_count }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Top rated --}}
        @if ($topRated->isNotEmpty())
            <section aria-labelledby="top-heading">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="top-heading" class="section-title">Top rated</h2>
                    <a href="{{ route('recipes.index') }}" class="text-link text-callout">See all</a>
                </div>
                <div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($topRated as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Latest recipes --}}
        <section aria-labelledby="latest-heading">
            <div class="flex items-center justify-between gap-4">
                <h2 id="latest-heading" class="section-title">Latest recipes</h2>
                <a href="{{ route('recipes.index') }}" class="text-link text-callout">See all</a>
            </div>
            @if ($latest->isEmpty())
                <div class="card mt-3 flex flex-col items-center px-6 py-12 text-center">
                    <span class="text-3xl" aria-hidden="true">🍲</span>
                    <p class="mt-3 text-headline text-ink dark:text-ink-dark">No recipes yet</p>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Be the first to share a recipe with the community.</p>
                    <a href="{{ auth()->check() ? route('recipes.create') : route('register') }}" class="btn-ink mt-5">
                        {{ auth()->check() ? 'Share a recipe' : 'Create an account' }}
                    </a>
                </div>
            @else
                <div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($latest as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
