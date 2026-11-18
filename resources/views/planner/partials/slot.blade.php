{{-- One planner slot (a day + a meal): the planned recipes and an "Add" button. --}}
@php
    $entries = $slots[$day->toDateString()][$meal->value] ?? collect();
    $slotLabel = $day->format('l').' '.$meal->value;
@endphp

<div class="flex flex-col gap-2">
    @foreach ($entries as $entry)
        <div class="rounded-control bg-black/[.04] p-2 dark:bg-white/[.06]">
            <div class="flex items-center gap-2.5">
                <span class="block h-11 w-11 shrink-0 overflow-hidden rounded-[10px]" aria-hidden="true">
                    <x-recipe-image :recipe="$entry->recipe" class="h-full w-full" />
                </span>
                <a href="{{ route('recipes.show', $entry->recipe) }}"
                   class="focus-ring line-clamp-2 min-w-0 flex-1 rounded-control text-callout font-semibold leading-snug text-ink hover:underline dark:text-ink-dark">{{ $entry->recipe->title }}</a>
            </div>

            <div class="mt-2 flex items-center justify-between gap-1">
                {{-- Changing the number saves straight away. --}}
                <form method="POST" action="{{ route('planner.update', $entry) }}" class="flex items-center gap-1.5">
                    @csrf
                    @method('PATCH')
                    <label for="servings-{{ $entry->id }}" class="sr-only">Servings for {{ $entry->recipe->title }}, {{ $slotLabel }}</label>
                    <select id="servings-{{ $entry->id }}" name="servings" @change="$el.form.submit()"
                            class="focus-ring min-h-[36px] cursor-pointer rounded-full border-0 bg-white py-0 pl-3 pr-8 text-footnote text-ink ring-1 ring-inset ring-black/10 dark:bg-white/[.08] dark:text-ink-dark dark:ring-white/15">
                        @foreach (range(1, max(12, $entry->servings)) as $n)
                            <option value="{{ $n }}" @selected($n === $entry->servings)>{{ $n }}</option>
                        @endforeach
                    </select>
                    <span class="text-footnote text-ink-secondary dark:text-ink-dark-secondary" aria-hidden="true">serv.</span>
                    <noscript><button type="submit" class="text-link">Save</button></noscript>
                </form>

                <form method="POST" action="{{ route('planner.destroy', $entry) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-btn h-9 w-9 text-ink-secondary hover:bg-black/10 hover:text-ink dark:text-ink-dark-secondary dark:hover:bg-white/10 dark:hover:text-ink-dark"
                            aria-label="Remove {{ $entry->recipe->title }} from {{ $slotLabel }}">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                    </button>
                </form>
            </div>
        </div>
    @endforeach

    <button type="button" @click="show(@js($day->toDateString()), @js($meal->value), @js($slotLabel))"
            class="focus-ring flex min-h-[44px] w-full items-center justify-center rounded-control border border-dashed border-black/20 px-3 text-callout font-medium text-ink-secondary transition duration-250 ease-apple hover:border-black/40 hover:bg-black/[.04] hover:text-ink dark:border-white/25 dark:text-ink-dark-secondary dark:hover:border-white/50 dark:hover:bg-white/[.06] dark:hover:text-ink-dark"
            aria-label="Add a recipe to {{ $slotLabel }}">
        + Add
    </button>
</div>
