<x-app-layout>
    <x-slot name="title">{{ __('Shopping list') }}</x-slot>
    <x-slot name="width">max-w-3xl</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="page-title">{{ __('Shopping list') }}</h1>
                <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary print:hidden">{{ __('Combined ingredients from your weekly meal plan.') }}</p>
            </div>
            <x-week-switcher route="shopping-list.index" :week-start="$weekStart" :label="$weekLabel" />
        </div>
    </x-slot>

    <div>
        <div class="mx-auto max-w-3xl px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
            @if ($items->isEmpty())
                <div class="card flex flex-col items-center px-6 py-16 text-center">
                    <x-icon-tile name="basket" class="h-14 w-14" icon="h-7 w-7" />
                    <h2 class="mt-4 text-headline text-ink dark:text-ink-dark">{{ __('No meals planned for this week') }}</h2>
                    <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Add recipes to your meal planner and every ingredient will be combined here automatically.') }}</p>
                    <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}" class="btn-primary mt-6">{{ __('Open meal planner') }}</a>
                </div>
            @else
                <div x-data="shoppingList({
                        week: @js($weekStart->toDateString()),
                        items: @js($items->values()),
                        checked: @js($checked),
                        url: @js(route('shopping-list.toggle')),
                        saveError: @js(__('Could not save that tick. Please try again.')),
                    })">
                    {{-- Summary + progress line --}}
                    <div class="card">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-headline text-ink dark:text-ink-dark" aria-live="polite">
                                    <span x-text="doneCount">{{ count($checked) }}</span> {{ trans_choice('of :count item|of :count items', $items->count()) }}
                                </p>
                                <p class="mt-0.5 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                                    {{ trans_choice('From :count planned meal|From :count planned meals', $mealCount) }}
                                </p>
                            </div>
                            <div class="flex items-center gap-3 print:hidden">
                                <form method="POST" action="{{ route('shopping-list.reset') }}">
                                    @csrf
                                    <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                                    <button type="submit" x-show="doneCount > 0" x-cloak class="btn-ink">{{ __('Reset') }}</button>
                                </form>
                                <button type="button" @click="window.print()" class="text-link text-callout">{{ __('Print') }}</button>
                            </div>
                        </div>

                        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-black/[.08] dark:bg-white/[.12] print:hidden"
                             role="progressbar" aria-label="{{ __('Shopping list progress') }}" aria-valuemin="0" aria-valuemax="{{ $items->count() }}" :aria-valuenow="doneCount">
                            <div class="h-full rounded-full bg-brand-600 transition-all duration-150 dark:bg-brand-400"
                                 :style="`width: ${doneCount / {{ $items->count() }} * 100}%`"></div>
                        </div>
                    </div>

                    {{-- Group 1: To buy --}}
                    <section class="mt-8" x-show="remainingItems.length > 0" aria-labelledby="to-buy-heading">
                        <div class="mb-3 flex items-center justify-between px-1">
                            <h2 id="to-buy-heading" class="section-title !mb-0 !px-0">{{ __('To buy') }}</h2>
                            <span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary" x-text="@js(__(':count left')).replace(':count', remainingItems.length)"></span>
                        </div>
                        <ul class="group-inset">
                            <template x-for="item in remainingItems" :key="item.key">
                                <li>
                                    <label class="group-row cursor-pointer items-start hover:bg-black/[.02] dark:hover:bg-white/[.03]">
                                        <input type="checkbox" class="check mt-0.5 shrink-0 cursor-pointer"
                                               :checked="false" @change="toggle(item.key)">
                                        <span class="min-w-0 flex-1">
                                            <span class="flex items-baseline justify-between gap-4">
                                                <span class="text-body font-medium text-ink dark:text-ink-dark" x-text="item.name"></span>
                                                <span class="shrink-0 text-callout"
                                                      :class="item.quantity !== null ? 'font-semibold text-ink dark:text-ink-dark' : 'italic text-ink-secondary dark:text-ink-dark-secondary'"
                                                      x-text="item.amount"></span>
                                            </span>
                                            <span class="mt-0.5 block text-footnote text-ink-secondary dark:text-ink-dark-secondary"
                                                  x-text="@js(__('For')) + ' ' + item.recipes.join(', ')"></span>
                                        </span>
                                    </label>
                                </li>
                            </template>
                        </ul>
                    </section>

                    {{-- All done celebration banner --}}
                    <div x-show="remainingItems.length === 0" x-cloak class="card mt-8 px-6 py-8 text-center print:hidden">
                        <x-icon-tile name="sparkle" class="mx-auto h-14 w-14" icon="h-7 w-7" />
                        <p class="mt-3 text-headline text-ink dark:text-ink-dark">{{ __('All items in your basket!') }}</p>
                        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('You\'re ready to cook this week\'s meals.') }}</p>
                    </div>

                    {{-- Group 2: In your basket (ticked items struck through and moved to bottom) --}}
                    <section class="mt-8" x-show="checkedItems.length > 0" x-cloak aria-labelledby="done-heading">
                        <div class="mb-3 flex items-center justify-between px-1">
                            <h2 id="done-heading" class="section-title !mb-0 !px-0">{{ __('In your basket') }}</h2>
                            <span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary" x-text="@js(__(':count done')).replace(':count', checkedItems.length)"></span>
                        </div>
                        <ul class="group-inset">
                            <template x-for="item in checkedItems" :key="item.key">
                                <li>
                                    <label class="group-row cursor-pointer items-start hover:bg-black/[.02] dark:hover:bg-white/[.03]">
                                        <input type="checkbox" class="check mt-0.5 shrink-0 cursor-pointer"
                                               :checked="true" @change="toggle(item.key)">
                                        <span class="min-w-0 flex-1 opacity-50">
                                            <span class="flex items-baseline justify-between gap-4">
                                                <span class="text-body font-medium text-ink line-through dark:text-ink-dark" x-text="item.name"></span>
                                                <span class="shrink-0 text-callout line-through"
                                                      :class="item.quantity !== null ? 'font-semibold text-ink dark:text-ink-dark' : 'italic text-ink-secondary dark:text-ink-dark-secondary'"
                                                      x-text="item.amount"></span>
                                            </span>
                                            <span class="mt-0.5 block text-footnote text-ink-secondary dark:text-ink-dark-secondary"
                                                  x-text="@js(__('For')) + ' ' + item.recipes.join(', ')"></span>
                                        </span>
                                    </label>
                                </li>
                            </template>
                        </ul>
                    </section>
                </div>

                <details class="card mt-8 text-callout print:hidden">
                    <summary class="focus-ring cursor-pointer rounded-control font-semibold text-ink dark:text-ink-dark">{{ __('Recipes in this week\'s plan') }} ({{ $recipeTitles->count() }})</summary>
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-ink-secondary dark:text-ink-dark-secondary">
                        @foreach ($recipeTitles as $title)
                            <li>{{ $title }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-ink-secondary dark:text-ink-dark-secondary">
                        {{ __('Amounts are scaled to the servings in your plan and rounded up.') }}
                        <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}" class="text-link">{{ __('Edit the plan') }} &rarr;</a>
                    </p>
                </details>
            @endif
        </div>
    </div>
</x-app-layout>
