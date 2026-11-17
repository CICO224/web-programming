@php use App\Support\Quantity; @endphp

<x-app-layout>
    <x-slot name="title">{{ $recipe->title }}</x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Title area --}}
            <div class="grid gap-8 lg:grid-cols-5">
                <div class="lg:col-span-3">
                    <x-recipe-image :recipe="$recipe" class="aspect-[4/3] w-full rounded-2xl shadow-sm" />
                </div>

                <div class="flex flex-col gap-4 lg:col-span-2">
                    @if ($recipe->category)
                        <span class="text-sm font-semibold uppercase tracking-wide text-brand-600">{{ $recipe->category->name }}</span>
                    @endif

                    <h1 class="text-3xl font-bold leading-tight text-gray-900 sm:text-4xl">{{ $recipe->title }}</h1>

                    <a href="#reviews" class="self-start">
                        <x-star-rating :rating="$recipe->reviews_avg_rating" :count="$recipe->reviews_count" />
                    </a>

                    <p class="text-gray-700">{{ $recipe->description }}</p>

                    <a href="{{ route('cooks.show', $recipe->user) }}" class="flex items-center gap-3 self-start rounded-lg pr-3 hover:bg-white">
                        <x-avatar :user="$recipe->user" />
                        <span class="text-sm">
                            <span class="block font-medium text-gray-900">{{ $recipe->user->name }}</span>
                            <span class="block text-gray-500">Posted {{ $recipe->created_at->format('j M Y') }}</span>
                        </span>
                    </a>

                    <dl class="grid grid-cols-3 gap-3 rounded-xl bg-white p-4 text-center shadow-sm ring-1 ring-gray-200">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500">Prep</dt>
                            <dd class="mt-1 font-semibold text-gray-900">{{ $recipe->prep_time }} min</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500">Cook</dt>
                            <dd class="mt-1 font-semibold text-gray-900">{{ $recipe->cook_time }} min</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-gray-500">Level</dt>
                            <dd class="mt-1 font-semibold text-gray-900">{{ $recipe->difficulty->label() }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap gap-2">
                        <x-add-to-plan :recipe="$recipe" />
                        <x-favorite-button :recipe="$recipe" :favorited="$isFavorited" :count="$recipe->favorited_by_count" variant="full" />

                        @can('update', $recipe)
                            <a href="{{ route('recipes.edit', $recipe) }}"
                               class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                                Edit recipe
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            {{-- Ingredients + steps --}}
            <div class="mt-10 grid gap-8 lg:grid-cols-5">
                <section class="lg:col-span-2" x-data="servingsScaler({{ $recipe->servings }})">
                    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200 lg:sticky lg:top-6">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="text-xl font-semibold text-gray-900">Ingredients</h2>

                            {{-- Servings scaler: amounts below update as you change this. --}}
                            <div class="flex items-center gap-2" role="group" aria-label="Servings">
                                <button type="button" @click="change(-1)" :disabled="servings <= 1"
                                        class="h-8 w-8 rounded-full border border-gray-300 text-gray-700 hover:bg-gray-50 disabled:opacity-40"
                                        aria-label="Fewer servings">−</button>
                                <span class="min-w-[5.5rem] text-center text-sm font-medium text-gray-800" aria-live="polite">
                                    <span x-text="servings">{{ $recipe->servings }}</span>
                                    <span x-text="servings === 1 ? 'serving' : 'servings'">{{ Str::plural('serving', $recipe->servings) }}</span>
                                </span>
                                <button type="button" @click="change(1)" :disabled="servings >= 50"
                                        class="h-8 w-8 rounded-full border border-gray-300 text-gray-700 hover:bg-gray-50 disabled:opacity-40"
                                        aria-label="More servings">+</button>
                            </div>
                        </div>

                        <ul class="mt-4 divide-y divide-gray-100">
                            @foreach ($recipe->ingredients as $ingredient)
                                @php($pivot = $ingredient->pivot)
                                <li class="flex gap-3 py-2.5 text-sm">
                                    <span class="w-20 shrink-0 font-semibold text-gray-900"
                                          x-text="scaled(@js($pivot->quantity), @js($pivot->unit?->value))">{{ Quantity::format($pivot->quantity, $pivot->unit) }}</span>
                                    <span class="text-gray-700">
                                        {{ $ingredient->name }}@if ($pivot->note)<span class="text-gray-500">, {{ $pivot->note }}</span>@endif
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <section class="lg:col-span-3">
                    <h2 class="text-xl font-semibold text-gray-900">Steps</h2>
                    <ol class="mt-4 space-y-5">
                        @foreach ($recipe->steps as $step)
                            <li class="flex gap-4">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ $step->position }}</span>
                                <p class="pt-1 leading-relaxed text-gray-700">{{ $step->instruction }}</p>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>

            @include('recipes.partials.reviews')

            @if ($moreRecipes->isNotEmpty())
                <section class="mt-16" aria-labelledby="more-heading">
                    <h2 id="more-heading" class="text-xl font-bold text-gray-900">
                        More {{ $recipe->category ? Str::lower($recipe->category->name) : '' }} recipes
                    </h2>
                    <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($moreRecipes as $other)
                            <x-recipe-card :recipe="$other" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
