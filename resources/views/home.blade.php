<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-8 px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
        {{-- Intro: title, one-sentence subtitle, 3-row grouped list, one primary CTA --}}
        <section class="max-w-2xl" aria-labelledby="hero-heading">
            <div>
                <h1 id="hero-heading" class="page-title">MealMate</h1>
                <p class="mt-2 text-body text-ink-secondary dark:text-ink-dark-secondary">
                    {{ __('Find a recipe you like, drop it into your weekly lunch and dinner plan, and let MealMate build one combined shopping list for you.') }}
                </p>
            </div>

            <ol class="group-inset mt-6" aria-label="{{ __('How MealMate works') }}">
                <li class="group-row gap-3">
                    <x-icon-tile name="search" />
                    <div class="min-w-0 flex-1">
                        <p class="text-callout font-semibold text-ink dark:text-ink-dark">{{ __('Find a recipe') }}</p>
                        <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ __('Search dishes by name or category, scale servings, and save your favorites.') }}</p>
                    </div>
                </li>
                <li class="group-row gap-3">
                    <x-icon-tile name="calendar" />
                    <div class="min-w-0 flex-1">
                        <p class="text-callout font-semibold text-ink dark:text-ink-dark">{{ __('Plan your week') }}</p>
                        <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ __('Drop recipes into lunch and dinner slots across all 7 days of your week.') }}</p>
                    </div>
                </li>
                <li class="group-row gap-3">
                    <x-icon-tile name="basket" />
                    <div class="min-w-0 flex-1">
                        <p class="text-callout font-semibold text-ink dark:text-ink-dark">{{ __('Shopping list builds itself') }}</p>
                        <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ __('Every ingredient is combined and scaled automatically—just tick items off as you shop.') }}</p>
                    </div>
                </li>
            </ol>

            <div class="mt-5">
                @auth
                    <a href="{{ route('planner.index') }}" class="btn-primary">{{ __('Start planning') }}</a>
                @else
                    <a href="{{ route('recipes.index') }}" class="btn-primary">{{ __('Browse recipes') }}</a>
                @endauth
            </div>
        </section>

        {{-- Categories --}}
        @if ($categories->isNotEmpty())
            <section aria-labelledby="categories-heading">
                <h2 id="categories-heading" class="section-title">{{ __('Browse by category') }}</h2>
                <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0">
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
                <div class="mb-3 flex items-center justify-between gap-4">
                    <h2 id="top-heading" class="section-title !mb-0">{{ __('Top rated') }}</h2>
                    <a href="{{ route('recipes.index') }}" class="text-link text-callout">{{ __('See all') }}</a>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @foreach ($topRated as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Latest recipes --}}
        <section aria-labelledby="latest-heading">
            <div class="mb-3 flex items-center justify-between gap-4">
                <h2 id="latest-heading" class="section-title !mb-0">{{ __('Latest recipes') }}</h2>
                <a href="{{ route('recipes.index') }}" class="text-link text-callout">{{ __('See all') }}</a>
            </div>
            @if ($latest->isEmpty())
                <div class="card flex flex-col items-center px-6 py-12 text-center">
                    <x-icon-tile name="soup-bowl" class="h-14 w-14" icon="h-7 w-7" />
                    <p class="mt-4 text-headline text-ink dark:text-ink-dark">{{ __('No recipes yet') }}</p>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Be the first to share a recipe with the community.') }}</p>
                    <a href="{{ auth()->check() ? route('recipes.create') : route('register') }}" class="btn-ink mt-5">
                        {{ auth()->check() ? __('Share a recipe') : __('Create an account') }}
                    </a>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @foreach ($latest as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- The top bar has no room for this on phones. --}}
        <div class="flex justify-center lg:hidden"><x-language-switcher /></div>
    </div>
</x-app-layout>
