<x-app-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-50 via-amber-50 to-white">
        <div class="max-w-7xl mx-auto px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-brand-600">Recipes · Meal plans · Shopping lists</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-5xl">
                    Plan your week, one tasty recipe at a time.
                </h1>
                <p class="mt-4 text-lg text-gray-600">
                    Find recipes shared by home cooks, put them on your weekly meal plan, and get one shopping list for everything.
                </p>

                <form action="{{ route('recipes.index') }}" method="GET" class="mt-8 flex max-w-xl gap-2" role="search">
                    <label for="hero-search" class="sr-only">Search recipes</label>
                    <input id="hero-search" type="search" name="q" placeholder="Search recipes or ingredients, e.g. chicken"
                           class="flex-1 rounded-lg border-gray-300 px-4 py-3 shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    <button type="submit" class="rounded-lg bg-brand-600 px-5 py-3 font-semibold text-white shadow-sm hover:bg-brand-700">Search</button>
                </form>

                <div class="mt-6 flex flex-wrap gap-3 text-sm">
                    <a href="{{ route('recipes.index') }}" class="font-semibold text-brand-700 hover:text-brand-800">Browse all recipes →</a>
                    <span class="text-gray-300" aria-hidden="true">|</span>
                    <a href="{{ route('what-can-i-cook') }}" class="font-semibold text-brand-700 hover:text-brand-800">What can I cook with what I have? →</a>
                    @guest
                        <span class="text-gray-300" aria-hidden="true">|</span>
                        <a href="{{ route('register') }}" class="font-semibold text-gray-700 hover:text-gray-900">Create a free account</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8 space-y-16">
        {{-- Categories --}}
        <section aria-labelledby="categories-heading">
            <h2 id="categories-heading" class="text-xl font-bold text-gray-900">Browse by category</h2>
            <div class="mt-4 flex flex-wrap gap-3">
                @foreach ($categories as $category)
                    <a href="{{ route('recipes.index', ['category' => $category->slug]) }}"
                       class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm ring-1 ring-gray-200 hover:bg-brand-50 hover:text-brand-700 hover:ring-brand-200">
                        {{ $category->name }}
                        <span class="rounded-full bg-gray-100 px-2 text-xs text-gray-500">{{ $category->recipes_count }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Top rated --}}
        @if ($topRated->isNotEmpty())
            <section aria-labelledby="top-heading">
                <div class="flex items-end justify-between gap-4">
                    <h2 id="top-heading" class="text-xl font-bold text-gray-900">Top rated</h2>
                    <a href="{{ route('recipes.index', ['sort' => 'top-rated']) }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">See all →</a>
                </div>
                <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($topRated as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            </section>
        @endif

        {{-- How it works --}}
        <section aria-labelledby="how-heading" class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-gray-200">
            <h2 id="how-heading" class="text-xl font-bold text-gray-900">How MealMate works</h2>
            <ol class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Find recipes', 'Search by name or ingredient, filter by time or difficulty, and save the ones you like.'],
                    ['Plan your week', 'Drop recipes into breakfast, lunch and dinner slots for each day of the week.'],
                    ['Shop once', 'Get one shopping list with every ingredient added up, e.g. 200 g + 300 g chicken = 500 g.'],
                ] as $i => [$heading, $text])
                    <li class="flex gap-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-600 text-lg font-bold text-white">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $heading }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Latest --}}
        <section aria-labelledby="latest-heading">
            <div class="flex items-end justify-between gap-4">
                <h2 id="latest-heading" class="text-xl font-bold text-gray-900">Latest recipes</h2>
                <a href="{{ route('recipes.index') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">See all →</a>
            </div>
            @if ($latest->isEmpty())
                <p class="mt-4 text-gray-600">No recipes yet. Be the first to share one!</p>
            @else
                <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($latest as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Call to action --}}
        <section class="rounded-2xl bg-brand-600 px-8 py-10 text-center text-white">
            <h2 class="text-2xl font-bold">Got a recipe everyone asks you for?</h2>
            <p class="mt-2 text-brand-100">Share it with other cooks and see how they rate it.</p>
            <a href="{{ auth()->check() ? route('recipes.create') : route('register') }}"
               class="mt-6 inline-flex rounded-lg bg-white px-5 py-3 font-semibold text-brand-700 shadow-sm hover:bg-brand-50">
                {{ auth()->check() ? 'Share a recipe' : 'Join MealMate, it’s free' }}
            </a>
        </section>
    </div>
</x-app-layout>
