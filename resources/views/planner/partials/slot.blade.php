{{-- One planner slot (a day + a meal) rendered as a grouped row. --}}
@php
    $entries = $slots[$day->toDateString()][$meal->value] ?? collect();
    $slotLabel = $day->translatedFormat('l').' '.Str::lower($meal->label());
@endphp

<div class="group-row flex-col items-stretch gap-2.5 sm:flex-row sm:items-center">
    <span class="w-24 shrink-0 text-footnote font-semibold text-ink-secondary dark:text-ink-dark-secondary">
        {{ $meal->label() }}
    </span>

    <div class="min-w-0 flex-1 space-y-2">
        @foreach ($entries as $entry)
            <div class="flex flex-wrap items-center justify-between gap-2">
                <a href="{{ route('recipes.show', $entry->recipe) }}"
                   class="min-w-0 flex-1 truncate text-callout font-medium text-ink hover:text-brand-600 dark:text-ink-dark dark:hover:text-brand-400">
                    {{ $entry->recipe->title }}
                </a>

                <div class="flex shrink-0 items-center gap-2">
                    {{-- Changing the number saves straight away. --}}
                    <form method="POST" action="{{ route('planner.update', $entry) }}" class="flex items-center gap-1">
                        @csrf
                        @method('PATCH')
                        <label for="servings-{{ $entry->id }}" class="sr-only">{{ __('Servings for :recipe, :slot', ['recipe' => $entry->recipe->title, 'slot' => $slotLabel]) }}</label>
                        <select id="servings-{{ $entry->id }}" name="servings" @change="$el.form.submit()"
                                class="focus-ring min-h-[32px] cursor-pointer rounded-lg border-0 bg-black/[.04] py-0 pl-2.5 pr-7 text-footnote text-ink dark:bg-white/[.08] dark:text-ink-dark">
                            @foreach (range(1, max(12, $entry->servings)) as $n)
                                <option value="{{ $n }}" @selected($n === $entry->servings)>{{ $n }}</option>
                            @endforeach
                        </select>
                        <span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary" aria-hidden="true">{{ __('serv.') }}</span>
                        <noscript><button type="submit" class="text-link">{{ __('Save') }}</button></noscript>
                    </form>

                    <form method="POST" action="{{ route('planner.destroy', $entry) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="icon-btn h-8 w-8 text-ink-tertiary hover:bg-black/5 hover:text-ink dark:text-ink-dark-tertiary dark:hover:bg-white/10 dark:hover:text-ink-dark"
                                aria-label="{{ __('Remove :recipe from :slot', ['recipe' => $entry->recipe->title, 'slot' => $slotLabel]) }}">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach

        @if ($entries->isEmpty())
            <button type="button" @click="show(@js($day->toDateString()), @js($meal->value), @js($slotLabel))"
                    class="text-link text-callout"
                    aria-label="{{ __('Add a recipe to :slot', ['slot' => $slotLabel]) }}">
                + {{ __('Add') }}
            </button>
        @else
            <div>
                <button type="button" @click="show(@js($day->toDateString()), @js($meal->value), @js($slotLabel))"
                        class="text-link text-footnote"
                        aria-label="{{ __('Add a recipe to :slot', ['slot' => $slotLabel]) }}">
                    + {{ __('Add') }}
                </button>
            </div>
        @endif
    </div>
</div>
