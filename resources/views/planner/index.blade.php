<x-app-layout>
    <x-slot name="title">Meal planner</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Plan</p>
                <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">Meal planner</h1>
            </div>
            <x-week-switcher route="planner.index" :week-start="$weekStart" :label="$weekLabel" />
        </div>
    </x-slot>

    <div class="py-6" x-data="mealPicker(@js($pickerRecipes))" @keydown.escape.window="open = false">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Toolbar --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    @if ($mealCount)
                        <span class="font-semibold text-ink dark:text-ink-dark">{{ $mealCount }}</span> {{ Str::plural('meal', $mealCount) }} planned this week.
                    @else
                        Nothing planned yet. Click <span class="font-medium text-ink dark:text-ink-dark">+ Add</span> in any slot to start.
                    @endif
                </p>

                <div class="-mx-4 flex max-w-[100vw] items-center gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:max-w-none sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0">
                    <form method="POST" action="{{ route('planner.copy-previous') }}" class="shrink-0">
                        @csrf
                        <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                        <button type="submit" class="btn-ghost">Copy last week</button>
                    </form>
                    @if ($mealCount)
                        {{-- Clear week: asks for confirmation in a sheet. --}}
                        <div class="shrink-0" x-data="{ confirmClear: false, closeClear() { this.confirmClear = false; this.$refs.clearTrigger.focus() } }" @keydown.escape.window="if (confirmClear) closeClear()">
                            <button type="button" class="btn-ghost" x-ref="clearTrigger" @click="confirmClear = true; $nextTick(() => $refs.clearCancel.focus())"
                                    aria-haspopup="dialog">Clear week</button>

                            <div x-show="confirmClear" x-cloak class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4"
                                 role="alertdialog" aria-modal="true" aria-labelledby="clear-title" aria-describedby="clear-desc"
                                 @keydown.tab="const f = [$refs.clearCancel, $refs.clearConfirm]; if (! f.includes(document.activeElement)) return; $event.preventDefault(); (document.activeElement === f[0] ? f[1] : f[0]).focus()">
                                <div class="sheet-backdrop absolute inset-0" @click="closeClear()" x-show="confirmClear" x-transition.opacity></div>

                                <form method="POST" action="{{ route('planner.clear') }}" x-show="confirmClear" x-transition
                                      class="sheet relative p-6 sm:max-w-sm">
                                    @csrf
                                    <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                                    <h2 id="clear-title" class="text-title tracking-tight text-ink dark:text-ink-dark">Clear this week?</h2>
                                    <p id="clear-desc" class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">Remove every meal from this week?</p>
                                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                        <button type="button" class="btn-ghost" x-ref="clearCancel" @click="closeClear()">Cancel</button>
                                        <button type="submit" class="btn-ink" x-ref="clearConfirm">Clear week</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                    <a href="{{ route('shopping-list.index', ['week' => $weekStart->toDateString()]) }}" class="btn-primary shrink-0">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M1 1.75A.75.75 0 0 1 1.75 1h1.63c.7 0 1.3.48 1.46 1.16l.17.7h11.24c.73 0 1.27.68 1.1 1.4l-1.33 5.6a1.75 1.75 0 0 1-1.7 1.35H6.32l.25 1.04c.08.33.38.57.73.57h8.95a.75.75 0 0 1 0 1.5H7.3a2.25 2.25 0 0 1-2.19-1.73L3.38 2.5H1.75A.75.75 0 0 1 1 1.75ZM6 17.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM15.5 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/></svg>
                        Shopping list
                    </a>
                </div>
            </div>

            {{-- One card per day: stacked on phones, a well-spaced grid on tablets, seven columns on wide screens. --}}
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7">
                @foreach ($days as $day)
                    <section @class(['card min-w-0 p-3', 'ring-2 ring-ink dark:ring-ink-dark' => $day->isToday()])
                             aria-labelledby="day-{{ $day->toDateString() }}">
                        <div class="flex items-center justify-between gap-2 px-1 pb-3 pt-1">
                            <div class="min-w-0">
                                <h2 id="day-{{ $day->toDateString() }}" class="truncate text-headline tracking-tight text-ink dark:text-ink-dark">{{ $day->format('l') }}</h2>
                                <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-footnote text-ink-secondary dark:text-ink-dark-secondary">
                                    {{ $day->format('j M') }}
                                    @if ($day->isToday())
                                        <span class="badge-ink py-0 text-[11px]">Today</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            @foreach ($mealTypes as $meal)
                                <div>
                                    <p class="eyebrow mb-1.5 px-1">{{ $meal->label() }}</p>
                                    @include('planner.partials.slot')
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>

        {{-- "Add a recipe" sheet: bottom sheet on phones, centred on larger screens --}}
        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4"
             role="dialog" aria-modal="true" aria-labelledby="picker-title">
            <div class="sheet-backdrop absolute inset-0" @click="open = false" x-show="open" x-transition.opacity></div>

            <form method="POST" action="{{ route('planner.store') }}" x-show="open" x-transition
                  class="sheet relative flex max-h-[90vh] flex-col sm:max-w-lg">
                @csrf
                <input type="hidden" name="date" :value="date">
                <input type="hidden" name="meal_type" :value="meal">
                <input type="hidden" name="recipe_id" :value="selected?.id">

                <div class="border-b border-hairline p-5 dark:border-hairline-dark">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 id="picker-title" class="text-title tracking-tight text-ink dark:text-ink-dark">Add a recipe</h2>
                            <p class="text-callout capitalize text-ink-secondary dark:text-ink-dark-secondary" x-text="slotLabel"></p>
                        </div>
                        <button type="button" @click="open = false"
                                class="icon-btn bg-black/[.05] text-ink hover:bg-black/10 dark:bg-white/[.08] dark:text-ink-dark dark:hover:bg-white/15" aria-label="Close">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </button>
                    </div>
                    <label for="picker-search" class="sr-only">Search recipes</label>
                    <input id="picker-search" x-ref="search" x-model="search" type="search" placeholder="Search recipes…"
                           class="field-pill mt-4">
                </div>

                <ul class="flex-1 divide-y divide-hairline overflow-y-auto dark:divide-hairline-dark" role="listbox" aria-label="Recipes">
                    <template x-for="recipe in filtered" :key="recipe.id">
                        <li>
                            <button type="button" @click="choose(recipe)" role="option" :aria-selected="selected?.id === recipe.id"
                                    class="focus-ring flex min-h-[64px] w-full items-center gap-3 px-5 py-3 text-left hover:bg-black/[.04] dark:hover:bg-white/[.06]"
                                    :class="selected?.id === recipe.id && 'bg-black/[.05] dark:bg-white/[.08]'">
                                <template x-if="recipe.image">
                                    <img :src="recipe.image" alt="" class="h-12 w-12 shrink-0 rounded-[10px] object-cover">
                                </template>
                                <template x-if="!recipe.image">
                                    <span class="h-12 w-12 shrink-0 rounded-[10px] bg-gradient-to-br from-neutral-100 to-neutral-300 dark:from-neutral-800 dark:to-black"></span>
                                </template>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-callout font-semibold text-ink dark:text-ink-dark" x-text="recipe.title"></span>
                                    <span class="block text-footnote text-ink-secondary dark:text-ink-dark-secondary">
                                        <span x-text="recipe.time + ' min'"></span>
                                        <span x-show="recipe.favorite" class="ml-1">♥ Favorite</span>
                                        <span x-show="recipe.mine" class="ml-1">Yours</span>
                                    </span>
                                </span>
                                <span x-show="selected?.id === recipe.id" class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.58l7.3-7.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                                </span>
                            </button>
                        </li>
                    </template>
                    <li x-show="filtered.length === 0" class="px-5 py-8 text-center text-callout text-ink-secondary dark:text-ink-dark-secondary">No recipes match “<span x-text="search"></span>”.</li>
                </ul>

                <div class="flex items-center justify-between gap-4 border-t border-hairline p-5 dark:border-hairline-dark">
                    <label class="flex items-center gap-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                        Servings
                        <input type="number" name="servings" x-model.number="servings" min="1" max="50" class="field w-20 py-2">
                    </label>
                    <button type="submit" :disabled="!selected" class="btn-primary">Add to plan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
