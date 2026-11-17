<x-app-layout>
    <x-slot name="title">Browse recipes</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Browse recipes</h2>
            <a href="{{ route('what-can-i-cook') }}" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Got ingredients? See what you can cook →</a>
        </div>
    </x-slot>

    @php
        $selectClass = 'block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500';
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Filters. Changing a dropdown submits the form straight away. --}}
            <form method="GET" action="{{ route('recipes.index') }}" role="search"
                  class="grid gap-3 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-200 sm:grid-cols-2 lg:grid-cols-12">
                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="q" class="sr-only">Search</label>
                    <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search recipes or ingredients…"
                           class="{{ $selectClass }}">
                </div>

                <div class="lg:col-span-2">
                    <label for="category" class="sr-only">Category</label>
                    <select id="category" name="category" class="{{ $selectClass }}" onchange="this.form.submit()">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="difficulty" class="sr-only">Difficulty</label>
                    <select id="difficulty" name="difficulty" class="{{ $selectClass }}" onchange="this.form.submit()">
                        <option value="">Any difficulty</option>
                        @foreach ($difficulties as $difficulty)
                            <option value="{{ $difficulty->value }}" @selected($filters['difficulty'] === $difficulty->value)>{{ $difficulty->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="max_time" class="sr-only">Total time</label>
                    <select id="max_time" name="max_time" class="{{ $selectClass }}" onchange="this.form.submit()">
                        <option value="">Any time</option>
                        @foreach ([15 => '15 min or less', 30 => '30 min or less', 60 => '1 hour or less'] as $minutes => $label)
                            <option value="{{ $minutes }}" @selected($filters['max_time'] === $minutes)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="sort" class="sr-only">Sort by</label>
                    <select id="sort" name="sort" class="{{ $selectClass }}" onchange="this.form.submit()">
                        @foreach ($sorts as $value => $label)
                            <option value="{{ $value }}" @selected($filters['sort'] === $value)>Sort: {{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <noscript><button type="submit" class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white">Apply</button></noscript>
            </form>

            {{-- Result count + clear --}}
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-gray-600" aria-live="polite">
                    @if ($recipes->total() === 0)
                        No recipes found
                    @else
                        Showing {{ $recipes->firstItem() }}–{{ $recipes->lastItem() }} of {{ $recipes->total() }} {{ Str::plural('recipe', $recipes->total()) }}
                    @endif
                    @if ($filters['q'])
                        for “<span class="font-medium text-gray-900">{{ $filters['q'] }}</span>”
                    @endif
                </p>
                @if ($hasFilters)
                    <a href="{{ route('recipes.index', ['sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : null]) }}"
                       class="text-sm font-medium text-brand-700 hover:text-brand-800">Clear filters</a>
                @endif
            </div>

            @if ($recipes->isEmpty())
                <div class="mt-6 rounded-xl border-2 border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <h3 class="text-lg font-semibold text-gray-900">Nothing matches those filters</h3>
                    <p class="mt-2 text-sm text-gray-600">Try a different word or remove a filter.</p>
                    <a href="{{ route('recipes.index') }}" class="mt-6 inline-flex rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">See all recipes</a>
                </div>
            @else
                <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>

                <div class="mt-8">{{ $recipes->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
