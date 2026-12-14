<x-app-layout>
    <x-slot name="title">Shopping list</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow print:hidden">Step 3 · Shop</p>
                <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">Shopping list</h1>
            </div>
            <x-week-switcher route="shopping-list.index" :week-start="$weekStart" :label="$weekLabel" />
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @if ($items->isEmpty())
                <div class="glass flex flex-col items-center rounded-sheet px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M1 1.75A.75.75 0 0 1 1.75 1h1.63c.7 0 1.3.48 1.46 1.16l.17.7h11.24c.73 0 1.27.68 1.1 1.4l-1.33 5.6a1.75 1.75 0 0 1-1.7 1.35H6.32l.25 1.04c.08.33.38.57.73.57h8.95a.75.75 0 0 1 0 1.5H7.3a2.25 2.25 0 0 1-2.19-1.73L3.38 2.5H1.75A.75.75 0 0 1 1 1.75ZM6 17.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM15.5 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/></svg>
                    </span>
                    <h2 class="mt-5 text-headline text-ink dark:text-ink-dark">No meals planned for this week</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Add recipes to your meal planner and every ingredient will be combined here automatically.</p>
                    <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}" class="btn-primary mt-6">Open meal planner</a>
                </div>
            @else
                <div x-data="shoppingList({
                        week: @js($weekStart->toDateString()),
                        items: @js($items->values()),
                        checked: @js($checked),
                        url: @js(route('shopping-list.toggle')),
                    })">
                    {{-- Summary + progress bar --}}
                    <div class="card p-5 print:shadow-none">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <p class="text-headline text-ink dark:text-ink-dark" aria-live="polite">
                                    <span x-text="doneCount">{{ count($checked) }}</span> of {{ $items->count() }} {{ Str::plural('item', $items->count()) }}
                                </p>
                                <p class="mt-0.5 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                                    From {{ $mealCount }} planned {{ Str::plural('meal', $mealCount) }}
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-2 print:hidden">
                                <form method="POST" action="{{ route('shopping-list.reset') }}">
                                    @csrf
                                    <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                                    <button type="submit" x-show="doneCount > 0" x-cloak class="btn-ghost">Reset</button>
                                </form>
                                <button type="button" @click="window.print()" class="btn-ghost">Print</button>
                            </div>
                        </div>

                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-black/[.08] dark:bg-white/[.12] print:hidden"
                             role="progressbar" aria-label="Shopping list progress" aria-valuemin="0" aria-valuemax="{{ $items->count() }}" :aria-valuenow="doneCount">
                            <div class="h-full rounded-full bg-brand-700 transition-all duration-250 ease-apple dark:bg-brand-400"
                                 :style="`width: ${doneCount / {{ $items->count() }} * 100}%`"></div>
                        </div>
                    </div>

                    {{-- Group 1: To buy --}}
                    <section class="mt-6" x-show="remainingItems.length > 0" aria-labelledby="to-buy-heading">
                        <div class="mb-2 flex items-center justify-between px-1">
                            <h2 id="to-buy-heading" class="group-caption mb-0">To buy</h2>
                            <span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary" x-text="remainingItems.length + ' left'"></span>
                        </div>
                        <ul class="group-inset print:shadow-none">
                            <template x-for="item in remainingItems" :key="item.key">
                                <li>
                                    <label class="group-row cursor-pointer items-start hover:bg-black/[.03] dark:hover:bg-white/[.04]">
                                        <input type="checkbox" class="check mt-0.5 h-6 w-6 shrink-0 cursor-pointer"
                                               :checked="false" @change="toggle(item.key)">
                                        <span class="min-w-0 flex-1">
                                            <span class="flex items-baseline justify-between gap-4">
                                                <span class="text-body font-medium text-ink dark:text-ink-dark" x-text="item.name"></span>
                                                <span class="shrink-0 text-callout"
                                                      :class="item.quantity !== null ? 'font-semibold text-ink dark:text-ink-dark' : 'italic text-ink-secondary dark:text-ink-dark-secondary'"
                                                      x-text="item.amount"></span>
                                            </span>
                                            <span class="mt-0.5 block text-footnote text-ink-secondary dark:text-ink-dark-secondary"
                                                  x-text="'For ' + item.recipes.join(', ')"></span>
                                        </span>
                                    </label>
                                </li>
                            </template>
                        </ul>
                    </section>

                    {{-- All done celebration banner --}}
                    <div x-show="remainingItems.length === 0" x-cloak class="glass mt-6 rounded-sheet px-6 py-8 text-center print:hidden">
                        <p class="text-headline text-ink dark:text-ink-dark">All items in your basket!</p>
                        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">You're ready to cook this week's meals.</p>
                    </div>

                    {{-- Group 2: In your basket (ticked items struck through and moved to bottom) --}}
                    <section class="mt-6" x-show="checkedItems.length > 0" x-cloak aria-labelledby="done-heading">
                        <div class="mb-2 flex items-center justify-between px-1">
                            <h2 id="done-heading" class="group-caption mb-0">In your basket</h2>
                            <span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary" x-text="checkedItems.length + ' done'"></span>
                        </div>
                        <ul class="group-inset print:shadow-none">
                            <template x-for="item in checkedItems" :key="item.key">
                                <li>
                                    <label class="group-row cursor-pointer items-start hover:bg-black/[.03] dark:hover:bg-white/[.04]">
                                        <input type="checkbox" class="check mt-0.5 h-6 w-6 shrink-0 cursor-pointer"
                                               :checked="true" @change="toggle(item.key)">
                                        <span class="min-w-0 flex-1 opacity-50">
                                            <span class="flex items-baseline justify-between gap-4">
                                                <span class="text-body font-medium text-ink line-through dark:text-ink-dark" x-text="item.name"></span>
                                                <span class="shrink-0 text-callout line-through"
                                                      :class="item.quantity !== null ? 'font-semibold text-ink dark:text-ink-dark' : 'italic text-ink-secondary dark:text-ink-dark-secondary'"
                                                      x-text="item.amount"></span>
                                            </span>
                                            <span class="mt-0.5 block text-footnote text-ink-secondary dark:text-ink-dark-secondary"
                                                  x-text="'For ' + item.recipes.join(', ')"></span>
                                        </span>
                                    </label>
                                </li>
                            </template>
                        </ul>
                    </section>
                </div>

                <details class="card mt-6 p-5 text-callout print:hidden">
                    <summary class="focus-ring cursor-pointer rounded-control font-semibold text-ink dark:text-ink-dark">Recipes in this week's plan ({{ $recipeTitles->count() }})</summary>
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-ink-secondary dark:text-ink-dark-secondary">
                        @foreach ($recipeTitles as $title)
                            <li>{{ $title }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-ink-secondary dark:text-ink-dark-secondary">
                        Amounts are scaled to the servings in your plan and rounded up.
                        <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}" class="text-link">Edit the plan &rarr;</a>
                    </p>
                </details>
            @endif
        </div>
    </div>
</x-app-layout>
