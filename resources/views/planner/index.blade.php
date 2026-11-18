<x-app-layout>
    <x-slot name="title">Meal planner</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Meal planner</h2>
            <x-week-switcher route="planner.index" :week-start="$weekStart" :label="$weekLabel" />
        </div>
    </x-slot>

    <div class="py-8" x-data="mealPicker(@js($pickerRecipes))" @keydown.escape.window="open = false">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Toolbar --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-gray-600">
                    @if ($mealCount)
                        <span class="font-semibold text-gray-900">{{ $mealCount }}</span> {{ Str::plural('meal', $mealCount) }} planned this week.
                    @else
                        Nothing planned yet. Click <span class="font-medium">+ Add</span> in any slot to start.
                    @endif
                </p>

                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('planner.copy-previous') }}">
                        @csrf
                        <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                        <button type="submit" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Copy last week
                        </button>
                    </form>
                    @if ($mealCount)
                        <form method="POST" action="{{ route('planner.clear') }}" @submit="if (!confirm('Remove every meal from this week?')) $event.preventDefault()">
                            @csrf
                            <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                            <button type="submit" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                                Clear week
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('shopping-list.index', ['week' => $weekStart->toDateString()]) }}"
                       class="inline-flex items-center gap-1.5 rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M1 1.75A.75.75 0 0 1 1.75 1h1.63c.7 0 1.3.48 1.46 1.16l.17.7h11.24c.73 0 1.27.68 1.1 1.4l-1.33 5.6a1.75 1.75 0 0 1-1.7 1.35H6.32l.25 1.04c.08.33.38.57.73.57h8.95a.75.75 0 0 1 0 1.5H7.3a2.25 2.25 0 0 1-2.19-1.73L3.38 2.5H1.75A.75.75 0 0 1 1 1.75ZM6 17.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM15.5 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/></svg>
                        Shopping list
                    </a>
                </div>
            </div>

            {{-- Desktop: a table with meals down the side and days across the top --}}
            <div class="mt-6 hidden overflow-hidden rounded-xl bg-gray-50 ring-1 ring-gray-200 lg:block">
                <div class="grid grid-cols-[6.5rem_repeat(7,minmax(0,1fr))]">
                    <div class="border-b border-gray-200 bg-white"></div>
                    @foreach ($days as $day)
                        <div @class([
                            'border-b border-l border-gray-200 px-2 py-3 text-center',
                            'bg-brand-50' => $day->isToday(),
                            'bg-white' => ! $day->isToday(),
                        ])>
                            <div class="text-xs font-semibold uppercase tracking-wide {{ $day->isToday() ? 'text-brand-700' : 'text-gray-500' }}">{{ $day->format('D') }}</div>
                            <div class="text-lg font-bold {{ $day->isToday() ? 'text-brand-700' : 'text-gray-900' }}">{{ $day->format('j') }}</div>
                        </div>
                    @endforeach

                    @foreach ($mealTypes as $meal)
                        <div class="flex items-start border-b border-gray-200 bg-white px-3 py-3 text-sm font-semibold text-gray-700 {{ $loop->last ? 'border-b-0' : '' }}">
                            {{ $meal->label() }}
                        </div>
                        @foreach ($days as $day)
                            <div @class([
                                'min-h-[7rem] border-b border-l border-gray-200 p-2',
                                'border-b-0' => $loop->parent->last,
                                'bg-brand-50/40' => $day->isToday(),
                            ])>
                                @include('planner.partials.slot')
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>

            {{-- Phone / tablet: one card per day --}}
            <div class="mt-6 space-y-4 lg:hidden">
                @foreach ($days as $day)
                    <section @class(['rounded-xl bg-white p-4 shadow-sm ring-1', 'ring-brand-300' => $day->isToday(), 'ring-gray-200' => ! $day->isToday()])>
                        <h3 class="font-semibold text-gray-900">
                            {{ $day->format('l, j M') }}
                            @if ($day->isToday())
                                <span class="ml-1 rounded-full bg-brand-100 px-2 py-0.5 text-xs font-medium text-brand-700">Today</span>
                            @endif
                        </h3>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach ($mealTypes as $meal)
                                <div>
                                    <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $meal->label() }}</p>
                                    @include('planner.partials.slot')
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>

        {{-- "Add a recipe" pop-up --}}
        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-end justify-center p-0 sm:items-center sm:p-4"
             role="dialog" aria-modal="true" aria-labelledby="picker-title">
            <div class="absolute inset-0 bg-gray-900/50" @click="open = false" x-show="open" x-transition.opacity></div>

            <form method="POST" action="{{ route('planner.store') }}" x-show="open" x-transition
                  class="relative flex max-h-[90vh] w-full flex-col rounded-t-2xl bg-white shadow-xl sm:max-w-lg sm:rounded-2xl">
                @csrf
                <input type="hidden" name="date" :value="date">
                <input type="hidden" name="meal_type" :value="meal">
                <input type="hidden" name="recipe_id" :value="selected?.id">

                <div class="border-b border-gray-200 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 id="picker-title" class="text-lg font-semibold text-gray-900">Add a recipe</h3>
                            <p class="text-sm capitalize text-gray-500" x-text="slotLabel"></p>
                        </div>
                        <button type="button" @click="open = false" class="rounded p-1 text-gray-400 hover:text-gray-600" aria-label="Close">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </button>
                    </div>
                    <label for="picker-search" class="sr-only">Search recipes</label>
                    <input id="picker-search" x-ref="search" x-model="search" type="search" placeholder="Search recipes…"
                           class="mt-4 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                </div>

                <ul class="flex-1 divide-y divide-gray-100 overflow-y-auto" role="listbox" aria-label="Recipes">
                    <template x-for="recipe in filtered" :key="recipe.id">
                        <li>
                            <button type="button" @click="choose(recipe)" role="option" :aria-selected="selected?.id === recipe.id"
                                    class="flex w-full items-center gap-3 px-5 py-3 text-left hover:bg-gray-50"
                                    :class="selected?.id === recipe.id && 'bg-brand-50 hover:bg-brand-50'">
                                <template x-if="recipe.image">
                                    <img :src="recipe.image" alt="" class="h-12 w-12 shrink-0 rounded-md object-cover">
                                </template>
                                <template x-if="!recipe.image">
                                    <span class="h-12 w-12 shrink-0 rounded-md bg-gradient-to-br from-brand-100 to-amber-50"></span>
                                </template>
                                <span class="flex-1">
                                    <span class="block text-sm font-medium text-gray-900" x-text="recipe.title"></span>
                                    <span class="block text-xs text-gray-500">
                                        <span x-text="recipe.time + ' min'"></span>
                                        <span x-show="recipe.favorite" class="ml-1 text-red-500">♥ Favorite</span>
                                        <span x-show="recipe.mine" class="ml-1 text-brand-600">Yours</span>
                                    </span>
                                </span>
                                <svg x-show="selected?.id === recipe.id" class="h-5 w-5 text-brand-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.58l7.3-7.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg>
                            </button>
                        </li>
                    </template>
                    <li x-show="filtered.length === 0" class="px-5 py-8 text-center text-sm text-gray-500">No recipes match “<span x-text="search"></span>”.</li>
                </ul>

                <div class="flex items-center justify-between gap-4 border-t border-gray-200 p-5">
                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        Servings
                        <input type="number" name="servings" x-model.number="servings" min="1" max="50"
                               class="w-20 rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    </label>
                    <button type="submit" :disabled="!selected"
                            class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50">
                        Add to plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
