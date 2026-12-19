<x-app-layout>
    <x-slot name="title">{{ __('Meal planner') }}</x-slot>
    <x-slot name="width">max-w-3xl</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="page-title">{{ __('Meal planner') }}</h1>
                <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Pick lunch and dinner for the week and your shopping list builds itself.') }}</p>
            </div>
            <x-week-switcher route="planner.index" :week-start="$weekStart" :label="$weekLabel" />
        </div>
    </x-slot>

    @php
        $totalSlots = max(1, count($days) * count($mealTypes));
        $plannedPct = min(100, (int) round(($mealCount / $totalSlots) * 100));
        $defaultDay = collect($days)->first(fn ($d) => $d->isToday()) ?? $days[0];
        $defaultMeal = collect($mealTypes)->last();
    @endphp

    <div x-data="mealPicker(@js($pickerRecipes))" @keydown.escape.window="open = false">
        <div class="mx-auto max-w-3xl px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
            {{-- Progress & actions toolbar --}}
            <div class="card">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="min-w-[12rem] flex-1">
                        <p class="text-headline text-ink dark:text-ink-dark">
                            {{ __(':planned of :total meals planned', ['planned' => $mealCount, 'total' => $totalSlots]) }}
                        </p>
                        <div class="mt-2 h-1.5 max-w-xs overflow-hidden rounded-full bg-black/[.08] dark:bg-white/[.12]"
                             role="progressbar" aria-label="{{ __('Meals planned this week') }}" aria-valuemin="0" aria-valuemax="{{ $totalSlots }}" aria-valuenow="{{ min($mealCount, $totalSlots) }}">
                            <div class="h-full rounded-full bg-brand-600 transition-all duration-150 dark:bg-brand-400"
                                 style="width: {{ $plannedPct }}%"></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @if ($mealCount)
                            {{-- Clear week confirmation sheet --}}
                            <div x-data="{ confirmClear: false, closeClear() { this.confirmClear = false; this.$refs.clearTrigger.focus() } }" @keydown.escape.window="if (confirmClear) closeClear()">
                                <button type="button" class="btn-ghost" x-ref="clearTrigger" @click="confirmClear = true; $nextTick(() => $refs.clearCancel.focus())"
                                        aria-haspopup="dialog">{{ __('Clear week') }}</button>

                                <div x-show="confirmClear" x-cloak class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4"
                                     role="alertdialog" aria-modal="true" aria-labelledby="clear-title" aria-describedby="clear-desc"
                                     @keydown.tab="const f = [$refs.clearCancel, $refs.clearConfirm]; if (! f.includes(document.activeElement)) return; $event.preventDefault(); (document.activeElement === f[0] ? f[1] : f[0]).focus()">
                                    <div class="sheet-backdrop absolute inset-0" @click="closeClear()" x-show="confirmClear" x-transition.opacity></div>

                                    <form method="POST" action="{{ route('planner.clear') }}" x-show="confirmClear" x-transition
                                          class="sheet relative p-6 sm:max-w-sm">
                                        @csrf
                                        <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                                        <h2 id="clear-title" class="text-title tracking-tight text-ink dark:text-ink-dark">{{ __('Clear this week?') }}</h2>
                                        <p id="clear-desc" class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Remove every planned meal from this week?') }}</p>
                                        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                            <button type="button" class="btn-ghost" x-ref="clearCancel" @click="closeClear()">{{ __('Cancel') }}</button>
                                            <button type="submit" class="btn-ink" x-ref="clearConfirm">{{ __('Clear week') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif

                        <a href="{{ route('shopping-list.index', ['week' => $weekStart->toDateString()]) }}"
                           class="{{ $mealCount > 0 ? 'btn-primary' : 'btn-ink' }}">
                            {{ __('Shopping list') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Friendly empty state hint when no meals are planned yet --}}
            @if ($mealCount === 0)
                <div class="card mt-8 flex flex-col items-center px-6 py-10 text-center">
                    <x-icon-tile name="calendar" class="h-14 w-14" icon="h-7 w-7" />
                    <h2 class="mt-4 text-headline text-ink dark:text-ink-dark">{{ __('Nothing planned for this week yet') }}</h2>
                    <p class="mt-1 max-w-md text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Pick a recipe for any lunch or dinner slot below and your shopping list will build itself.') }}</p>
                    <button type="button"
                            @click="show(@js($defaultDay->toDateString()), @js($defaultMeal->value), @js($defaultDay->translatedFormat('l').' '.Str::lower($defaultMeal->label())))"
                            class="btn-primary mt-5">
                        + {{ __('Plan your first meal') }}
                    </button>
                </div>
            @endif

            {{-- 7 days as inset grouped lists --}}
            <div class="mt-8 space-y-8">
                @foreach ($days as $day)
                    <section aria-labelledby="day-{{ $day->toDateString() }}">
                        <div class="mb-3 flex items-center justify-between gap-2 px-1">
                            <h2 id="day-{{ $day->toDateString() }}" class="section-title !mb-0 !px-0">
                                {{ $day->translatedFormat('l') }}
                                <span class="font-normal normal-case tracking-normal text-ink-tertiary dark:text-ink-dark-tertiary">· {{ $day->translatedFormat('j M') }}</span>
                            </h2>
                            @if ($day->isToday())
                                <span class="badge-brand">{{ __('Today') }}</span>
                            @endif
                        </div>

                        <div @class(['group-inset', 'ring-brand-600 dark:ring-brand-400' => $day->isToday()])>
                            @foreach ($mealTypes as $meal)
                                @include('planner.partials.slot')
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>

        {{-- "Add a recipe" picker sheet --}}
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
                            <h2 id="picker-title" class="text-title tracking-tight text-ink dark:text-ink-dark">{{ __('Add a recipe') }}</h2>
                            <p class="text-callout capitalize text-ink-secondary dark:text-ink-dark-secondary" x-text="slotLabel"></p>
                        </div>
                        <button type="button" @click="open = false"
                                class="icon-btn bg-black/[.05] text-ink hover:bg-black/10 dark:bg-white/[.08] dark:text-ink-dark dark:hover:bg-white/15" aria-label="{{ __('Close') }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </button>
                    </div>
                    <label for="picker-search" class="sr-only">{{ __('Search recipes') }}</label>
                    <input id="picker-search" x-ref="search" x-model="search" type="search" placeholder="{{ __('Search recipes…') }}"
                           class="field mt-4">
                </div>

                <ul class="flex-1 divide-y divide-hairline overflow-y-auto dark:divide-hairline-dark" role="listbox" aria-label="{{ __('Recipes') }}">
                    <template x-for="recipe in filtered" :key="recipe.id">
                        <li>
                            <button type="button" @click="choose(recipe)" role="option" :aria-selected="selected?.id === recipe.id"
                                    class="focus-ring flex min-h-[60px] w-full items-center gap-3 px-5 py-3 text-left hover:bg-black/[.03] dark:hover:bg-white/[.05]"
                                    :class="selected?.id === recipe.id && 'bg-brand-50 dark:bg-brand-900'">
                                <template x-if="recipe.image">
                                    <img :src="recipe.image" alt="" class="h-11 w-11 shrink-0 rounded-[10px] object-cover">
                                </template>
                                <template x-if="!recipe.image">
                                    <x-icon-tile name="utensils" class="!h-11 !w-11" />
                                </template>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-callout font-semibold text-ink dark:text-ink-dark" x-text="recipe.title"></span>
                                    <span class="block text-footnote text-ink-secondary dark:text-ink-dark-secondary">
                                        <span x-text="recipe.time + ' min'"></span>
                                        <span x-show="recipe.favorite" class="ml-1 inline-flex items-center gap-1 text-brand-700 dark:text-brand-400"><x-icon name="heart" :solid="true" class="h-3.5 w-3.5" />{{ __('Favorite') }}</span>
                                        <span x-show="recipe.mine" class="ml-1">{{ __('Yours') }}</span>
                                    </span>
                                </span>
                                <span x-show="selected?.id === recipe.id" class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-600 text-white dark:bg-brand-400 dark:text-brand-950" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.58l7.3-7.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                                </span>
                            </button>
                        </li>
                    </template>
                    <li x-show="filtered.length === 0" class="px-5 py-8 text-center text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('No recipes match') }} “<span x-text="search"></span>”.</li>
                </ul>

                <div class="flex items-center justify-between gap-4 border-t border-hairline p-5 dark:border-hairline-dark">
                    <label class="flex items-center gap-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                        {{ __('Servings') }}
                        <input type="number" name="servings" x-model.number="servings" min="1" max="50" class="field w-20 py-2">
                    </label>
                    <button type="submit" :disabled="!selected" class="btn-primary">{{ __('Add to plan') }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
