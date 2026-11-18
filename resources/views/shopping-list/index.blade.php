<x-app-layout>
    <x-slot name="title">Shopping list</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow print:hidden">Groceries</p>
                <h1 class="mt-1 text-large-title tracking-tight text-ink dark:text-ink-dark">Shopping list</h1>
            </div>
            <x-week-switcher route="shopping-list.index" :week-start="$weekStart" :label="$weekLabel" />
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($items->isEmpty())
                <div class="glass flex flex-col items-center rounded-sheet px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">
                        <svg class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M1 1.75A.75.75 0 0 1 1.75 1h1.63c.7 0 1.3.48 1.46 1.16l.17.7h11.24c.73 0 1.27.68 1.1 1.4l-1.33 5.6a1.75 1.75 0 0 1-1.7 1.35H6.32l.25 1.04c.08.33.38.57.73.57h8.95a.75.75 0 0 1 0 1.5H7.3a2.25 2.25 0 0 1-2.19-1.73L3.38 2.5H1.75A.75.75 0 0 1 1 1.75ZM6 17.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM15.5 19a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/></svg>
                    </span>
                    <h2 class="mt-5 text-headline text-ink dark:text-ink-dark">No meals planned for this week</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Add recipes to your meal planner and their ingredients will be added up here.</p>
                    <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}" class="btn-primary mt-6">Open meal planner</a>
                </div>
            @else
                <div x-data="shoppingList({ week: @js($weekStart->toDateString()), checked: @js($checked), url: @js(route('shopping-list.toggle')) })">
                    {{-- Summary + progress --}}
                    <div class="card p-5 print:shadow-none">
                        <div class="flex flex-wrap items-end justify-between gap-4">
                            <div>
                                <p class="text-headline text-ink dark:text-ink-dark">
                                    {{ $items->count() }} {{ Str::plural('item', $items->count()) }}
                                    from {{ $mealCount }} planned {{ Str::plural('meal', $mealCount) }}
                                </p>
                                <p class="mt-0.5 text-callout text-ink-secondary dark:text-ink-dark-secondary print:hidden">
                                    <span class="font-semibold text-ink dark:text-ink-dark" x-text="doneCount">{{ count($checked) }}</span> of {{ $items->count() }} in your basket
                                </p>
                            </div>
                            <div class="-mx-1 flex flex-wrap gap-2 px-1 print:hidden">
                                <form method="POST" action="{{ route('shopping-list.reset') }}">
                                    @csrf
                                    <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                                    <button type="submit" x-show="doneCount > 0" class="btn-ghost">Untick all</button>
                                </form>
                                <button type="button" @click="window.print()" class="btn-ghost">Print</button>
                                <a href="{{ route('shopping-list.pdf', ['week' => $weekStart->toDateString()]) }}" class="btn-primary">Download PDF</a>
                            </div>
                        </div>

                        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-black/[.08] dark:bg-white/[.12] print:hidden"
                             role="progressbar" aria-label="Items in your basket" aria-valuemin="0" aria-valuemax="{{ $items->count() }}" :aria-valuenow="doneCount">
                            <div class="h-full rounded-full bg-ink transition-all duration-250 ease-apple dark:bg-ink-dark"
                                 :style="`width: ${doneCount / {{ $items->count() }} * 100}%`"></div>
                        </div>
                    </div>

                    {{-- Items --}}
                    <ul class="group-inset mt-4 print:shadow-none">
                        @foreach ($items as $item)
                            <li>
                                <label class="group-row cursor-pointer items-start hover:bg-black/[.03] dark:hover:bg-white/[.04]">
                                    <input type="checkbox" class="check mt-0.5 h-6 w-6 shrink-0 cursor-pointer"
                                           :checked="checked[@js($item['key'])]" @change="toggle(@js($item['key']))"
                                           @checked(in_array($item['key'], $checked, true))>
                                    <span class="min-w-0 flex-1 transition duration-250 ease-apple" :class="checked[@js($item['key'])] && 'opacity-40'">
                                        <span class="flex items-baseline justify-between gap-4">
                                            <span class="text-body font-medium text-ink dark:text-ink-dark" :class="checked[@js($item['key'])] && 'line-through'">{{ $item['name'] }}</span>
                                            <span @class(['shrink-0 text-callout', 'font-semibold text-ink dark:text-ink-dark' => $item['quantity'] !== null, 'italic text-ink-secondary dark:text-ink-dark-secondary' => $item['quantity'] === null])>
                                                {{ $item['amount'] }}
                                            </span>
                                        </span>
                                        <span class="mt-0.5 block text-footnote text-ink-secondary dark:text-ink-dark-secondary">For {{ implode(', ', $item['recipes']) }}</span>
                                    </span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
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
                        <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}" class="text-link">Edit the plan →</a>
                    </p>
                </details>
            @endif
        </div>
    </div>
</x-app-layout>
