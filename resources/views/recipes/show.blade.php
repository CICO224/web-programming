@php use App\Support\Quantity; @endphp

<x-app-layout>
    <x-slot name="title">{{ $recipe->title }}</x-slot>

    <div class="max-w-7xl mx-auto px-4 pb-16 pt-6 sm:px-6 lg:px-8">
        {{-- Hero: big rounded photo. The title sits under it on phones and on top of it (over a dark fade) from sm up. --}}
        <section class="relative" aria-labelledby="recipe-title">
            <div class="relative overflow-hidden rounded-panel bg-surface-card shadow-card dark:bg-surface-card-dark">
                <x-recipe-image :recipe="$recipe" loading="eager" class="aspect-[4/3] w-full sm:aspect-[16/9] lg:aspect-[21/9]" />
                <div class="pointer-events-none absolute inset-0 hidden bg-gradient-to-t from-black/75 via-black/20 to-transparent sm:block" aria-hidden="true"></div>

                @if ($recipe->category)
                    <a href="{{ route('recipes.index', ['category' => $recipe->category->slug]) }}"
                       class="focus-ring absolute left-4 top-4 inline-flex min-h-[36px] items-center rounded-full bg-black/55 px-4 text-footnote font-semibold text-white backdrop-blur-md transition duration-250 ease-apple hover:bg-black/70 sm:left-6 sm:top-6">
                        {{ $recipe->category->name }}
                    </a>
                @endif
            </div>

            <div class="mt-5 sm:pointer-events-none sm:absolute sm:inset-x-0 sm:bottom-0 sm:mt-0 sm:p-8 lg:p-10">
                <h1 id="recipe-title" class="max-w-4xl text-large-title tracking-tight text-ink dark:text-ink-dark sm:text-5xl sm:font-semibold sm:leading-[1.05] sm:text-white lg:text-6xl">
                    {{ $recipe->title }}
                </h1>
            </div>
        </section>

        {{-- Summary: author, meta pills, rating and the actions. --}}
        <div class="mt-5 grid gap-6 sm:mt-8 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-start lg:gap-10">
            <div class="min-w-0 space-y-5">
                @if ($recipe->description)
                    <p class="max-w-3xl text-body text-ink-secondary dark:text-ink-dark-secondary">{{ $recipe->description }}</p>
                @endif

                <div class="flex flex-wrap items-center gap-x-4 gap-y-3">
                    <a href="{{ route('cooks.show', $recipe->user) }}"
                       class="focus-ring flex min-h-[44px] items-center gap-3 rounded-full py-1 pe-4 ps-1 transition duration-250 ease-apple hover:bg-black/[.04] dark:hover:bg-white/[.06]">
                        <x-avatar :user="$recipe->user" size="h-11 w-11 text-callout" />
                        <span class="text-callout leading-tight">
                            <span class="block font-semibold text-ink dark:text-ink-dark">{{ $recipe->user->name }}</span>
                            <span class="block text-footnote text-ink-tertiary dark:text-ink-dark-tertiary">Posted {{ $recipe->created_at->format('j M Y') }}</span>
                        </span>
                    </a>

                    <a href="#reviews" class="glass focus-ring inline-flex min-h-[44px] items-center rounded-full px-4 transition duration-250 ease-apple hover:bg-white dark:hover:bg-white/10">
                        <x-star-rating :rating="$recipe->reviews_avg_rating" :count="$recipe->reviews_count" />
                    </a>
                </div>

                <dl class="flex flex-wrap gap-2 text-footnote">
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-black/[.04] px-3 py-1.5 dark:bg-white/[.08]">
                        <svg class="h-3.5 w-3.5 text-ink-tertiary dark:text-ink-dark-tertiary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .41.34.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd"/></svg>
                        <dt class="text-ink-secondary dark:text-ink-dark-secondary">Prep</dt>
                        <dd class="font-semibold text-ink dark:text-ink-dark">{{ $recipe->prep_time }} min</dd>
                    </div>
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-black/[.04] px-3 py-1.5 dark:bg-white/[.08]">
                        <dt class="text-ink-secondary dark:text-ink-dark-secondary">Cook</dt>
                        <dd class="font-semibold text-ink dark:text-ink-dark">{{ $recipe->cook_time }} min</dd>
                    </div>
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-black/[.04] px-3 py-1.5 dark:bg-white/[.08]">
                        <dt class="text-ink-secondary dark:text-ink-dark-secondary">Level</dt>
                        <dd class="font-semibold text-ink dark:text-ink-dark">{{ $recipe->difficulty->label() }}</dd>
                    </div>
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-black/[.04] px-3 py-1.5 dark:bg-white/[.08]">
                        <dt class="text-ink-secondary dark:text-ink-dark-secondary">Serves</dt>
                        <dd class="font-semibold text-ink dark:text-ink-dark">{{ $recipe->servings }}</dd>
                    </div>
                </dl>
            </div>

            <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                <x-add-to-plan :recipe="$recipe" />
                <x-favorite-button :recipe="$recipe" :favorited="$isFavorited" :count="$recipe->favorited_by_count" variant="full" />

                @can('update', $recipe)
                    <a href="{{ route('recipes.edit', $recipe) }}" class="btn-ghost">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m5.43 13.57.55-2.2a2 2 0 0 1 .53-.93l6.8-6.8a1.5 1.5 0 0 1 2.12 0l.93.93a1.5 1.5 0 0 1 0 2.12l-6.8 6.8a2 2 0 0 1-.93.53l-2.2.55a.75.75 0 0 1-.9-.9ZM3.75 16.5a.75.75 0 0 0 0 1.5h12.5a.75.75 0 0 0 0-1.5H3.75Z"/></svg>
                        Edit recipe
                    </a>
                @endcan
            </div>
        </div>

        {{-- Ingredients (sticky beside the steps on desktop) + steps. --}}
        <div class="mt-10 grid gap-6 lg:mt-14 lg:grid-cols-12 lg:items-start lg:gap-8">
            <section class="min-w-0 lg:sticky lg:top-24 lg:col-span-5 xl:col-span-4"
                     aria-labelledby="ingredients-heading"
                     x-data="servingsScaler({{ $recipe->servings }})">
                <div class="card p-5 sm:p-6 lg:max-h-[calc(100vh-7.5rem)] lg:overflow-y-auto">
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <p class="eyebrow">You'll need</p>
                            <h2 id="ingredients-heading" class="section-title mt-1">Ingredients</h2>
                        </div>
                        <span class="badge mb-1">{{ $recipe->ingredients->count() }} {{ Str::plural('item', $recipe->ingredients->count()) }}</span>
                    </div>

                    {{-- Servings scaler: sticks under the top bar on phones (and to the top of the card on desktop) so it stays in reach while cooking. --}}
                    <div class="sticky top-[5.5rem] z-10 -mx-5 mt-4 bg-surface-card/90 px-5 py-3 backdrop-blur-xl dark:bg-surface-card-dark/90 sm:-mx-6 sm:px-6 lg:top-0">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-callout font-medium text-ink-secondary dark:text-ink-dark-secondary" id="servings-label">Servings</span>
                            <div class="segmented" role="group" aria-labelledby="servings-label">
                                <button type="button" @click="change(-1)" :disabled="servings <= 1"
                                        class="icon-btn segment-active text-ink disabled:opacity-40 dark:text-ink-dark"
                                        aria-label="Fewer servings">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4 10a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H4.75A.75.75 0 0 1 4 10Z" clip-rule="evenodd"/></svg>
                                </button>
                                <span class="min-w-[6.5rem] text-center text-callout font-semibold tabular-nums text-ink dark:text-ink-dark" aria-live="polite">
                                    <span x-text="servings">{{ $recipe->servings }}</span>
                                    <span x-text="servings === 1 ? 'serving' : 'servings'">{{ Str::plural('serving', $recipe->servings) }}</span>
                                </span>
                                <button type="button" @click="change(1)" :disabled="servings >= 50"
                                        class="icon-btn segment-active text-ink disabled:opacity-40 dark:text-ink-dark"
                                        aria-label="More servings">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Checklist to tick off while cooking (in this browser only, nothing is saved). --}}
                    <div x-data="{ ticked: 0, count() { this.ticked = this.$refs.checklist.querySelectorAll('input:checked').length }, reset() { this.$refs.checklist.querySelectorAll('input').forEach(box => box.checked = false); this.ticked = 0 } }">
                        <ul x-ref="checklist" class="divide-y divide-hairline dark:divide-hairline-dark" aria-label="Ingredient checklist">
                            @foreach ($recipe->ingredients as $ingredient)
                                @php($pivot = $ingredient->pivot)
                                <li>
                                    <label class="flex min-h-[48px] cursor-pointer items-start gap-3 py-3">
                                        <input type="checkbox" class="check peer mt-px shrink-0 cursor-pointer" @change="count()">
                                        <span class="flex min-w-0 flex-1 gap-3 text-callout text-ink transition duration-250 ease-apple peer-checked:text-ink-tertiary peer-checked:line-through dark:text-ink-dark dark:peer-checked:text-ink-dark-tertiary">
                                            <span class="w-20 shrink-0 font-semibold tabular-nums"
                                                  x-text="scaled(@js($pivot->quantity), @js($pivot->unit?->value))">{{ Quantity::format($pivot->quantity, $pivot->unit) }}</span>
                                            <span class="min-w-0">{{ $ingredient->name }}@if ($pivot->note)<span class="text-ink-secondary dark:text-ink-dark-secondary">, {{ $pivot->note }}</span>@endif</span>
                                        </span>
                                    </label>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-2 flex min-h-[44px] items-center justify-between gap-3 border-t border-hairline pt-3 dark:border-hairline-dark" x-show="ticked > 0" x-cloak>
                            <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary" aria-live="polite">
                                <span x-text="ticked"></span> of {{ $recipe->ingredients->count() }} ticked off
                            </p>
                            <button type="button" class="btn-ghost min-h-[36px] px-4 text-footnote" @click="reset()">Clear ticks</button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card min-w-0 overflow-hidden p-0 lg:col-span-7 xl:col-span-8" aria-labelledby="steps-heading">
                <div class="flex items-end justify-between gap-3 px-5 pt-5 sm:px-6 sm:pt-6">
                    <div>
                        <p class="eyebrow">Method</p>
                        <h2 id="steps-heading" class="section-title mt-1">Steps</h2>
                    </div>
                    <span class="badge mb-1">{{ $recipe->steps->count() }} {{ Str::plural('step', $recipe->steps->count()) }}</span>
                </div>
                <ol class="mt-3 divide-y divide-hairline dark:divide-hairline-dark">
                    @foreach ($recipe->steps as $step)
                        <li class="flex gap-4 px-5 py-5 sm:gap-5 sm:px-6">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-callout font-semibold text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">{{ $step->position }}</span>
                            <p class="min-w-0 pt-1.5 text-body leading-relaxed text-ink dark:text-ink-dark"><span class="sr-only">Step {{ $step->position }}: </span>{{ $step->instruction }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        @include('recipes.partials.reviews')

        @if ($moreRecipes->isNotEmpty())
            <section class="mt-16 lg:mt-20" aria-labelledby="more-heading">
                <p class="eyebrow">Keep cooking</p>
                <h2 id="more-heading" class="section-title mt-1">
                    More {{ $recipe->category ? Str::lower($recipe->category->name) : '' }} recipes
                </h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($moreRecipes as $other)
                        <x-recipe-card :recipe="$other" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
