{{-- One planner slot (a day + a meal): the planned recipes and an "Add" button. --}}
@php
    $entries = $slots[$day->toDateString()][$meal->value] ?? collect();
    $slotLabel = $day->format('l').' '.$meal->value;
@endphp

<div class="flex h-full flex-col gap-2">
    @foreach ($entries as $entry)
        <div class="rounded-lg bg-white p-2 text-xs shadow-sm ring-1 ring-gray-200">
            <a href="{{ route('recipes.show', $entry->recipe) }}"
               class="line-clamp-2 font-semibold leading-snug text-gray-900 hover:text-brand-700">{{ $entry->recipe->title }}</a>

            <div class="mt-1.5 flex items-center justify-between gap-1">
                {{-- Changing the number saves straight away. --}}
                <form method="POST" action="{{ route('planner.update', $entry) }}" class="flex items-center gap-1">
                    @csrf
                    @method('PATCH')
                    <label for="servings-{{ $entry->id }}" class="sr-only">Servings for {{ $entry->recipe->title }}, {{ $slotLabel }}</label>
                    <select id="servings-{{ $entry->id }}" name="servings" onchange="this.form.submit()"
                            class="rounded border-gray-200 py-0 pl-1.5 pr-6 text-xs focus:border-brand-500 focus:ring-brand-500">
                        @foreach (range(1, max(12, $entry->servings)) as $n)
                            <option value="{{ $n }}" @selected($n === $entry->servings)>{{ $n }}</option>
                        @endforeach
                    </select>
                    <span class="text-gray-500" aria-hidden="true">serv.</span>
                    <noscript><button type="submit" class="text-brand-700">Save</button></noscript>
                </form>

                <form method="POST" action="{{ route('planner.destroy', $entry) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded p-1 text-gray-400 hover:bg-red-50 hover:text-red-600"
                            aria-label="Remove {{ $entry->recipe->title }} from {{ $slotLabel }}">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                    </button>
                </form>
            </div>
        </div>
    @endforeach

    <button type="button" @click="show(@js($day->toDateString()), @js($meal->value), @js($slotLabel))"
            class="mt-auto rounded-lg border border-dashed border-gray-300 px-2 py-1.5 text-xs font-medium text-gray-500 hover:border-brand-400 hover:bg-brand-50 hover:text-brand-700"
            aria-label="Add a recipe to {{ $slotLabel }}">
        + Add
    </button>
</div>
