<x-app-layout>
    <x-slot name="title">What can I cook?</x-slot>

    <div class="max-w-5xl mx-auto space-y-10 px-4 pt-6 pb-12 sm:px-6 lg:px-8">
        {{-- Hero: black wave panel holding the ingredient chip input. --}}
        <section class="panel-dark px-6 py-10 sm:px-12 sm:py-14" aria-labelledby="cook-heading">
            <x-wave-art :sphere="false" class="opacity-70 max-sm:opacity-40" />

            <form method="GET" action="{{ route('what-can-i-cook') }}" x-data="ingredientTags(@js($have))"
                  @submit.prevent="add(); $nextTick(() => $el.submit())" class="max-w-2xl">
                <p class="text-footnote font-semibold uppercase tracking-[.18em] text-white/60">Ingredients · Fewest things to buy first</p>
                <h1 id="cook-heading" class="mt-3 text-large-title tracking-tight">What can I cook?</h1>
                <label for="have-input" class="mt-4 block text-headline text-white">What's in your fridge?</label>
                <p class="mt-1 max-w-lg text-callout text-white/70">
                    Type an ingredient and press <kbd class="rounded-md bg-white/15 px-1.5 py-0.5 text-footnote text-white">Enter</kbd>.
                    We'll find recipes you can make, with the fewest things to buy first.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-2 rounded-[28px] bg-white/10 p-2 ring-1 ring-inset ring-white/20 backdrop-blur-xl focus-within:ring-2 focus-within:ring-brand-500">
                    <template x-for="(tag, index) in tags" :key="tag">
                        <span class="inline-flex min-h-[36px] items-center gap-1 rounded-full bg-white py-1 pl-3.5 pr-1 text-callout font-medium text-ink">
                            <span x-text="tag"></span>
                            <input type="hidden" name="have[]" :value="tag">
                            <button type="button" @click="remove(index)" :aria-label="'Remove ' + tag"
                                    class="focus-ring flex h-8 w-8 items-center justify-center rounded-full text-ink/60 transition hover:bg-black/10 hover:text-ink">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                            </button>
                        </span>
                    </template>
                    {{-- name="have[]" so one ingredient still works without JavaScript --}}
                    <input id="have-input" type="text" name="have[]" x-model="draft" list="ingredient-names" autocomplete="off"
                           @keydown.enter.prevent="draft.trim() ? add() : $el.form.requestSubmit()"
                           @keydown.comma.prevent="add()" @keydown.backspace="removeLastIfEmpty()"
                           :placeholder="tags.length ? 'Add another…' : 'e.g. chicken, egg, rice'"
                           class="min-h-[44px] min-w-[10rem] flex-1 border-0 bg-transparent px-3 text-callout text-white placeholder:text-white/50 focus:ring-0">
                </div>
                <datalist id="ingredient-names">
                    @foreach ($ingredientNames as $name)
                        <option value="{{ $name }}"></option>
                    @endforeach
                </datalist>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                    <p class="max-w-sm text-footnote text-white/60">Always counted as in your kitchen: {{ implode(', ', $pantryBasics) }}.</p>
                    <div class="flex flex-wrap gap-2">
                        @if ($have)
                            <a href="{{ route('what-can-i-cook') }}" class="btn-ghost-light">Start over</a>
                        @endif
                        <button type="submit" class="btn-primary">Find recipes</button>
                    </div>
                </div>
            </form>
        </section>

        {{-- Results --}}
        @if ($have)
            <section aria-labelledby="results-heading">
                <h2 id="results-heading" class="section-title">
                    @if ($results->isEmpty())
                        No recipes use those ingredients yet.
                    @else
                        {{ $results->count() }} {{ Str::plural('recipe', $results->count()) }} you can make
                    @endif
                </h2>

                @if ($results->isEmpty())
                    <div class="glass mt-5 rounded-sheet px-6 py-12 text-center">
                        <p class="mx-auto max-w-md text-body text-ink-secondary dark:text-ink-dark-secondary">Check the spelling, or try a more general word like “chicken” instead of “chicken wings”.</p>
                        <a href="{{ route('recipes.index') }}" class="btn-ink mt-6">Browse all recipes</a>
                    </div>
                @else
                    <ul class="mt-5 space-y-4">
                        @foreach ($results as $result)
                            @php
                                $recipe = $result['recipe'];
                                $percent = (int) $result['percent'];
                                $circumference = 2 * M_PI * 18;
                                $dash = round($circumference * $percent / 100, 2);
                                $gap = round($circumference, 2);
                            @endphp
                            <li class="card relative flex flex-col gap-4 p-2 sm:flex-row">
                                <a href="{{ route('recipes.show', $recipe) }}" class="block aspect-[4/3] shrink-0 overflow-hidden rounded-[12px] sm:aspect-auto sm:w-48" tabindex="-1" aria-hidden="true">
                                    <x-recipe-image :recipe="$recipe" class="h-full w-full" />
                                </a>
                                <div class="flex min-w-0 flex-1 flex-col gap-4 px-2 pb-2 sm:py-2 sm:pl-0">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <h3 class="text-headline tracking-tight text-ink dark:text-ink-dark">
                                                <a href="{{ route('recipes.show', $recipe) }}" class="focus-ring rounded-control after:absolute after:inset-0 after:content-[''] hover:underline">{{ $recipe->title }}</a>
                                            </h3>
                                            <p class="mt-0.5 text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ $recipe->category?->name }} · {{ $recipe->total_time }} min · {{ $recipe->difficulty->label() }}</p>
                                            <p class="mt-2 text-callout font-semibold text-ink dark:text-ink-dark">
                                                {{ $percent === 100 ? 'You have everything!' : $percent.'% match' }}
                                            </p>
                                        </div>
                                        <div class="relative h-14 w-14 shrink-0" aria-hidden="true">
                                            <svg class="h-14 w-14 -rotate-90" viewBox="0 0 40 40" fill="none">
                                                <circle cx="20" cy="20" r="18" stroke-width="3" class="stroke-black/10 dark:stroke-white/15"/>
                                                <circle cx="20" cy="20" r="18" stroke-width="3" stroke-linecap="round" stroke-dasharray="{{ $dash }} {{ $gap }}" class="stroke-ink dark:stroke-ink-dark"/>
                                            </svg>
                                            <span class="absolute inset-0 flex items-center justify-center text-footnote font-semibold text-ink dark:text-ink-dark">{{ $percent }}%</span>
                                        </div>
                                    </div>

                                    <div class="space-y-3">
                                        <div>
                                            <p class="eyebrow">You have</p>
                                            <ul class="mt-1.5 flex flex-wrap gap-1.5">
                                                @foreach ($result['matched'] as $name)
                                                    <li class="badge-ink">{{ $name }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @if ($result['missing'])
                                            <div>
                                                <p class="eyebrow">You need ({{ count($result['missing']) }})</p>
                                                <ul class="mt-1.5 flex flex-wrap gap-1.5">
                                                    @foreach ($result['missing'] as $name)
                                                        <li class="badge bg-transparent ring-1 ring-inset ring-black/20 text-ink dark:bg-transparent dark:text-ink-dark dark:ring-white/30">{{ $name }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @else
            <div class="glass rounded-sheet px-6 py-12 text-center">
                <p class="mx-auto max-w-md text-body text-ink-secondary dark:text-ink-dark-secondary">Add a few ingredients above and we'll show what you can cook tonight. Not sure yet?</p>
                <a href="{{ route('recipes.index') }}" class="btn-ink mt-6">Browse all recipes</a>
            </div>
        @endif
    </div>
</x-app-layout>
