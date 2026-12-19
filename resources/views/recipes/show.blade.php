@php use App\Support\Quantity; @endphp

<x-app-layout>
    <x-slot name="title">{{ $recipe->title }}</x-slot>

    <div class="mx-auto max-w-5xl px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
        {{-- Photo --}}
        <div class="overflow-hidden rounded-xl bg-surface-card ring-1 ring-hairline dark:bg-surface-card-dark dark:ring-hairline-dark">
            <x-recipe-image :recipe="$recipe" loading="eager" class="aspect-[4/3] w-full sm:aspect-[16/9]" />
        </div>

        {{-- Title, meta line, actions --}}
        <section class="mt-6 space-y-4" aria-labelledby="recipe-title">
            <div class="space-y-2">
                @if ($recipe->category)
                    <a href="{{ route('recipes.index', ['category' => $recipe->category->slug]) }}" class="chip">
                        {{ $recipe->category->name }}
                    </a>
                @endif

                <h1 id="recipe-title" class="page-title">{{ $recipe->title }}</h1>

                {{-- One meta line --}}
                <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" />{{ __('Prep :minutes min', ['minutes' => $recipe->prep_time]) }}</span>
                    <span aria-hidden="true">·</span>
                    <span>{{ __('Cook :minutes min', ['minutes' => $recipe->cook_time]) }}</span>
                    <span aria-hidden="true">·</span>
                    <span>{{ $recipe->difficulty->label() }}</span>
                    <span aria-hidden="true">·</span>
                    <span class="inline-flex items-center gap-1.5"><x-icon name="users" class="h-4 w-4" />{{ trans_choice(':count serving|:count servings', $recipe->servings) }}</span>
                    @if ($recipe->reviews_count > 0)
                        <span aria-hidden="true">·</span>
                        <a href="#reviews" class="text-link inline-flex items-center gap-1">
                            <x-icon name="star" :solid="true" class="h-4 w-4" /> {{ number_format($recipe->reviews_avg_rating, 1) }} ({{ $recipe->reviews_count }})
                        </a>
                    @endif
                </p>

                <p class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary">
                    {{ __('By :name · Posted :date', ['name' => $recipe->user->name, 'date' => $recipe->created_at->translatedFormat('j M Y')]) }}
                </p>
            </div>

            @if ($recipe->description)
                <p class="max-w-3xl text-body text-ink-secondary dark:text-ink-dark-secondary">{{ $recipe->description }}</p>
            @endif

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <x-add-to-plan :recipe="$recipe" />
                <x-favorite-button :recipe="$recipe" :favorited="$isFavorited" :count="$recipe->favorited_by_count" variant="full" />

                @can('update', $recipe)
                    <a href="{{ route('recipes.edit', $recipe) }}" class="btn-ink">{{ __('Edit recipe') }}</a>
                @endcan
            </div>
        </section>

        {{-- Ingredients & Steps as grouped lists --}}
        <div class="mt-8 grid gap-8 lg:grid-cols-12 lg:items-start">
            <section class="min-w-0 lg:col-span-5"
                     aria-labelledby="ingredients-heading"
                     x-data="servingsScaler({{ $recipe->servings }})">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 id="ingredients-heading" class="section-title !mb-0">{{ __('Ingredients') }}</h2>
                    <span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary">{{ trans_choice(':count item|:count items', $recipe->ingredients->count()) }}</span>
                </div>

                {{-- Servings stepper --}}
                <div class="group-inset">
                    <div class="group-row justify-between gap-3">
                        <span class="text-callout font-medium text-ink dark:text-ink-dark" id="servings-label">{{ __('Servings') }}</span>
                        <div class="segmented" role="group" aria-labelledby="servings-label">
                            <button type="button" @click="change(-1)" :disabled="servings <= 1"
                                    class="segment min-w-[36px] justify-center disabled:opacity-40"
                                    aria-label="{{ __('Fewer servings') }}">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4 10a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H4.75A.75.75 0 0 1 4 10Z" clip-rule="evenodd"/></svg>
                            </button>
                            <span class="flex min-w-[6rem] items-center justify-center px-2 text-callout font-semibold tabular-nums text-ink dark:text-ink-dark" aria-live="polite">
                                <span x-text="servings">{{ $recipe->servings }}</span>&nbsp;<span x-text="servings === 1 ? @js(__('serving')) : @js(__('servings'))">{{ $recipe->servings === 1 ? __('serving') : __('servings') }}</span>
                            </span>
                            <button type="button" @click="change(1)" :disabled="servings >= 50"
                                    class="segment min-w-[36px] justify-center disabled:opacity-40"
                                    aria-label="{{ __('More servings') }}">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Checklist to tick off while cooking (in this browser only, nothing is saved). --}}
                <div class="mt-3" x-data="{ ticked: 0, count() { this.ticked = this.$refs.checklist.querySelectorAll('input:checked').length }, reset() { this.$refs.checklist.querySelectorAll('input').forEach(box => box.checked = false); this.ticked = 0 } }">
                    <ul x-ref="checklist" class="group-inset" aria-label="{{ __('Ingredient checklist') }}">
                        @foreach ($recipe->ingredients as $ingredient)
                            @php($pivot = $ingredient->pivot)
                            <li class="group-row p-0">
                                <label class="flex min-h-[52px] w-full cursor-pointer items-start gap-3 px-4 py-3">
                                    <input type="checkbox" class="check peer mt-0.5 shrink-0 cursor-pointer" @change="count()">
                                    <span class="flex min-w-0 flex-1 gap-3 text-callout text-ink transition-opacity duration-150 peer-checked:text-ink-tertiary peer-checked:line-through dark:text-ink-dark dark:peer-checked:text-ink-dark-tertiary">
                                        <span class="w-20 shrink-0 font-semibold tabular-nums"
                                              x-text="scaled(@js($pivot->quantity), @js($pivot->unit?->value))">{{ Quantity::format($pivot->quantity, $pivot->unit) }}</span>
                                        <span class="min-w-0">{{ $ingredient->name }}@if ($pivot->note)<span class="text-ink-secondary dark:text-ink-dark-secondary">, {{ $pivot->note }}</span>@endif</span>
                                    </span>
                                </label>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-2 flex items-center justify-between gap-3 px-1" x-show="ticked > 0" x-cloak>
                        <p class="text-footnote text-ink-secondary dark:text-ink-dark-secondary" aria-live="polite">
                            <span x-text="ticked"></span> {{ __('of :total ticked off', ['total' => $recipe->ingredients->count()]) }}
                        </p>
                        <button type="button" class="text-link text-footnote" @click="reset()">{{ __('Clear ticks') }}</button>
                    </div>
                </div>
            </section>

            <section class="min-w-0 lg:col-span-7" aria-labelledby="steps-heading">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 id="steps-heading" class="section-title !mb-0">{{ __('Steps') }}</h2>
                    <span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary">{{ trans_choice(':count step|:count steps', $recipe->steps->count()) }}</span>
                </div>
                <ol class="group-inset">
                    @foreach ($recipe->steps as $step)
                        <li class="group-row items-start gap-3.5 py-4">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-50 text-footnote font-semibold text-brand-700 dark:bg-brand-900 dark:text-brand-400" aria-hidden="true">{{ $step->position }}</span>
                            <p class="min-w-0 pt-0.5 text-body leading-relaxed text-ink dark:text-ink-dark"><span class="sr-only">{{ __('Step :number', ['number' => $step->position]) }}: </span>{{ $step->instruction }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        @include('recipes.partials.reviews')

        @if ($moreRecipes->isNotEmpty())
            <section class="mt-12" aria-labelledby="more-heading">
                <h2 id="more-heading" class="section-title">
                    {{ $recipe->category ? __('More :category recipes', ['category' => Str::lower($recipe->category->name)]) : __('More recipes') }}
                </h2>
                <div class="mt-3 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($moreRecipes as $other)
                        <x-recipe-card :recipe="$other" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
