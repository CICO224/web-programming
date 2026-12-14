<x-app-layout>
    <div class="mx-auto max-w-7xl space-y-16 px-4 pt-6 sm:px-6 lg:space-y-20 lg:px-8">
        {{-- Hero: explains the 3-step loop in one sentence with a single primary CTA. --}}
        <section class="panel-dark px-6 py-12 sm:px-12 sm:py-16 lg:py-20" aria-labelledby="hero-heading">
            <x-wave-art class="opacity-90 max-sm:opacity-50" />

            <div class="max-w-2xl">
                <p class="text-footnote font-semibold uppercase tracking-[.18em] text-white/60">Find · Plan · Shop</p>
                <h1 id="hero-heading" class="mt-4 text-[2.25rem] font-semibold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Plan your week, get your shopping list.
                </h1>
                <p class="mt-5 max-w-xl text-body text-white/75">
                    Find a recipe you like, drop it into your weekly lunch and dinner plan, and let MealMate build one combined shopping list for you.
                </p>

                <div class="mt-8">
                    @auth
                        <a href="{{ route('planner.index') }}" class="btn-primary px-7">
                            Start planning
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
                        </a>
                    @else
                        <a href="{{ route('recipes.index') }}" class="btn-primary px-7">
                            Browse recipes
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Three illustrated step cards showing the core loop --}}
            <ol class="mt-10 grid gap-4 md:grid-cols-3" aria-label="How MealMate works">
                <li class="flex flex-col gap-4 rounded-sheet bg-white/[.07] p-5 ring-1 ring-white/15 backdrop-blur-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-500/20 text-brand-400" aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                        </span>
                        <span class="text-footnote font-semibold text-white/50">Step 1</span>
                    </div>
                    <div>
                        <h2 class="text-headline text-white">Find a recipe</h2>
                        <p class="mt-1 text-callout text-white/70">Search dishes by name or category, scale servings, and save your favorites.</p>
                    </div>
                </li>

                <li class="flex flex-col gap-4 rounded-sheet bg-white/[.07] p-5 ring-1 ring-white/15 backdrop-blur-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-500/20 text-brand-400" aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 5.25h15a.75.75 0 0 1 .75.75v13.5a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V6a.75.75 0 0 1 .75-.75Z"/></svg>
                        </span>
                        <span class="text-footnote font-semibold text-white/50">Step 2</span>
                    </div>
                    <div>
                        <h2 class="text-headline text-white">Plan your week</h2>
                        <p class="mt-1 text-callout text-white/70">Drop recipes into lunch and dinner slots across all 7 days of your week.</p>
                    </div>
                </li>

                <li class="flex flex-col gap-4 rounded-sheet bg-white/[.07] p-5 ring-1 ring-white/15 backdrop-blur-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-500/20 text-brand-400" aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.436M7.5 14.25h9.085c.75 0 1.4-.504 1.598-1.228l1.615-5.922A.75.75 0 0 0 19.085 6H5.106M7.5 14.25 5.106 6M7.5 14.25l-1.144 4.064A1.125 1.125 0 0 0 7.44 19.5h9.86M17.25 19.5a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Zm-9 0a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z"/></svg>
                        </span>
                        <span class="text-footnote font-semibold text-white/50">Step 3</span>
                    </div>
                    <div>
                        <h2 class="text-headline text-white">Get your shopping list</h2>
                        <p class="mt-1 text-callout text-white/70">Every ingredient is combined and scaled automatically—just tick items off as you shop.</p>
                    </div>
                </li>
            </ol>
        </section>

        {{-- Categories --}}
        @if ($categories->isNotEmpty())
            <section aria-labelledby="categories-heading">
                <p class="eyebrow">Explore</p>
                <h2 id="categories-heading" class="section-title mt-1">Browse by category</h2>
                <div class="-mx-4 mt-5 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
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
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Loved by cooks</p>
                        <h2 id="top-heading" class="section-title mt-1">Top rated</h2>
                    </div>
                    <a href="{{ route('recipes.index') }}" class="btn-ghost">See all</a>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($topRated as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Latest recipes --}}
        <section aria-labelledby="latest-heading">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Fresh from the kitchen</p>
                    <h2 id="latest-heading" class="section-title mt-1">Latest recipes</h2>
                </div>
                <a href="{{ route('recipes.index') }}" class="btn-ghost">See all</a>
            </div>
            @if ($latest->isEmpty())
                <div class="glass mt-6 flex flex-col items-center rounded-sheet px-6 py-12 text-center">
                    <p class="text-headline text-ink dark:text-ink-dark">No recipes yet</p>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Be the first to share a recipe with the community.</p>
                    <a href="{{ auth()->check() ? route('recipes.create') : route('register') }}" class="btn-primary mt-5">
                        {{ auth()->check() ? 'Share a recipe' : 'Create an account' }}
                    </a>
                </div>
            @else
                <div class="-mx-4 mt-6 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-px-4 px-4 pb-4 sm:mx-0 sm:grid sm:snap-none sm:grid-cols-2 sm:gap-5 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-4">
                    @foreach ($latest as $recipe)
                        <x-recipe-card :recipe="$recipe" class="w-[78%] shrink-0 snap-start sm:w-auto" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
