{{-- "Add to meal plan" button with a small form: which day, which meal, how many servings. --}}
@props(['recipe'])

@php
    $buttonClass = 'inline-flex items-center gap-2 rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700';
    $today = now()->startOfDay();
@endphp

@auth
    <div x-data="{ open: false }" class="relative" @keydown.escape="open = false" @click.outside="open = false">
        <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-controls="add-to-plan" class="{{ $buttonClass }}">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd"/></svg>
            Add to meal plan
        </button>

        <form id="add-to-plan" method="POST" action="{{ route('planner.store') }}" x-show="open" x-cloak x-transition
              class="absolute left-0 z-20 mt-2 w-72 space-y-3 rounded-xl bg-white p-4 shadow-lg ring-1 ring-gray-200">
            @csrf
            <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">

            <div>
                <label for="plan-date" class="block text-sm font-medium text-gray-700">Day</label>
                <select id="plan-date" name="date" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    @foreach (range(0, 13) as $offset)
                        @php($day = $today->copy()->addDays($offset))
                        <option value="{{ $day->toDateString() }}">
                            {{ match ($offset) { 0 => 'Today', 1 => 'Tomorrow', default => $day->format('l') } }}, {{ $day->format('j M') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="plan-meal" class="block text-sm font-medium text-gray-700">Meal</label>
                <select id="plan-meal" name="meal_type" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    @foreach (\App\Enums\MealType::cases() as $meal)
                        <option value="{{ $meal->value }}" @selected($meal === \App\Enums\MealType::Dinner)>{{ $meal->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="plan-servings" class="block text-sm font-medium text-gray-700">Servings</label>
                <input id="plan-servings" type="number" name="servings" value="{{ $recipe->servings }}" min="1" max="50"
                       class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <button type="submit" class="{{ $buttonClass }} w-full justify-center">Add</button>
        </form>
    </div>
@else
    <a href="{{ route('login') }}" class="{{ $buttonClass }}">Log in to plan this meal</a>
@endauth
