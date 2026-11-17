<x-app-layout>
    <x-slot name="title">What can I cook?</x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">What can I cook?</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Ingredient box --}}
            <form method="GET" action="{{ route('what-can-i-cook') }}" x-data="ingredientTags(@js($have))"
                  @submit.prevent="add(); $nextTick(() => $el.submit())" class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <label for="have-input" class="block font-semibold text-gray-900">What's in your fridge?</label>
                <p class="mt-1 text-sm text-gray-600">
                    Type an ingredient and press <kbd class="rounded border border-gray-300 px-1 text-xs">Enter</kbd>.
                    We'll find recipes you can make, with the fewest things to buy first.
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-2 rounded-lg border border-gray-300 p-2 focus-within:border-brand-500 focus-within:ring-1 focus-within:ring-brand-500">
                    <template x-for="(tag, index) in tags" :key="tag">
                        <span class="inline-flex items-center gap-1 rounded-full bg-brand-100 py-1 pl-3 pr-1 text-sm font-medium text-brand-800">
                            <span x-text="tag"></span>
                            <input type="hidden" name="have[]" :value="tag">
                            <button type="button" @click="remove(index)" class="rounded-full p-0.5 hover:bg-brand-200" :aria-label="'Remove ' + tag">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                            </button>
                        </span>
                    </template>
                    {{-- name="have[]" so one ingredient still works without JavaScript --}}
                    <input id="have-input" type="text" name="have[]" x-model="draft" list="ingredient-names" autocomplete="off"
                           @keydown.enter.prevent="draft.trim() ? add() : $el.form.requestSubmit()"
                           @keydown.comma.prevent="add()" @keydown.backspace="removeLastIfEmpty()"
                           :placeholder="tags.length ? 'Add another…' : 'e.g. chicken, egg, rice'"
                           class="min-w-[10rem] flex-1 border-0 p-1 text-sm focus:ring-0">
                </div>
                <datalist id="ingredient-names">
                    @foreach ($ingredientNames as $name)
                        <option value="{{ $name }}"></option>
                    @endforeach
                </datalist>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-gray-500">Always counted as in your kitchen: {{ implode(', ', $pantryBasics) }}.</p>
                    <div class="flex gap-2">
                        @if ($have)
                            <a href="{{ route('what-can-i-cook') }}" class="rounded-md px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Start over</a>
                        @endif
                        <button type="submit" class="rounded-md bg-brand-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">Find recipes</button>
                    </div>
                </div>
            </form>

            {{-- Results --}}
            @if ($have)
                <h3 class="mt-8 text-lg font-semibold text-gray-900">
                    @if ($results->isEmpty())
                        No recipes use those ingredients yet.
                    @else
                        {{ $results->count() }} {{ Str::plural('recipe', $results->count()) }} you can make
                    @endif
                </h3>
                @if ($results->isEmpty())
                    <p class="mt-1 text-sm text-gray-600">Check the spelling, or try a more general word like “chicken” instead of “chicken wings”.</p>
                @endif

                <ul class="mt-4 space-y-4">
                    @foreach ($results as $result)
                        @php($recipe = $result['recipe'])
                        <li class="flex flex-col overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200 sm:flex-row">
                            <a href="{{ route('recipes.show', $recipe) }}" class="block aspect-[4/3] shrink-0 sm:aspect-auto sm:w-48" tabindex="-1" aria-hidden="true">
                                <x-recipe-image :recipe="$recipe" class="h-full w-full" />
                            </a>
                            <div class="flex flex-1 flex-col gap-3 p-4">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <a href="{{ route('recipes.show', $recipe) }}" class="text-lg font-semibold text-gray-900 hover:text-brand-700">{{ $recipe->title }}</a>
                                        <p class="text-sm text-gray-500">{{ $recipe->category?->name }} · {{ $recipe->total_time }} min · {{ $recipe->difficulty->label() }}</p>
                                    </div>
                                    <span @class([
                                        'shrink-0 rounded-full px-3 py-1 text-sm font-semibold',
                                        'bg-green-100 text-green-800' => $result['percent'] === 100,
                                        'bg-amber-100 text-amber-800' => $result['percent'] >= 50 && $result['percent'] < 100,
                                        'bg-gray-100 text-gray-700' => $result['percent'] < 50,
                                    ])>
                                        {{ $result['percent'] === 100 ? 'You have everything!' : $result['percent'].'% match' }}
                                    </span>
                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-gray-100" aria-hidden="true">
                                    <div class="h-full rounded-full {{ $result['percent'] === 100 ? 'bg-green-500' : 'bg-amber-400' }}" style="width: {{ $result['percent'] }}%"></div>
                                </div>

                                <div class="grid gap-2 text-sm sm:grid-cols-2">
                                    <p><span class="font-medium text-green-700">You have:</span> <span class="text-gray-700">{{ implode(', ', $result['matched']) }}</span></p>
                                    @if ($result['missing'])
                                        <p><span class="font-medium text-gray-900">To buy ({{ count($result['missing']) }}):</span> <span class="text-gray-600">{{ implode(', ', $result['missing']) }}</span></p>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
