<x-app-layout>
    <x-slot name="title">Shopping list</x-slot>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Shopping list</h2>
            <x-week-switcher route="shopping-list.index" :week-start="$weekStart" :label="$weekLabel" />
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($items->isEmpty())
                <div class="rounded-xl border-2 border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <h3 class="text-lg font-semibold text-gray-900">No meals planned for this week</h3>
                    <p class="mt-2 text-sm text-gray-600">Add recipes to your meal planner and their ingredients will be added up here.</p>
                    <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}"
                       class="mt-6 inline-flex rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Open meal planner</a>
                </div>
            @else
                <div x-data="shoppingList({ week: @js($weekStart->toDateString()), checked: @js($checked), url: @js(route('shopping-list.toggle')) })"
                     class="rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                    {{-- Summary + actions --}}
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 p-5">
                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $items->count() }} {{ Str::plural('item', $items->count()) }}
                                from {{ $mealCount }} planned {{ Str::plural('meal', $mealCount) }}
                            </p>
                            <p class="text-sm text-gray-500 print:hidden">
                                <span x-text="doneCount">{{ count($checked) }}</span> of {{ $items->count() }} in your basket
                            </p>
                        </div>
                        <div class="flex gap-2 print:hidden">
                            <form method="POST" action="{{ route('shopping-list.reset') }}">
                                @csrf
                                <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                                <button type="submit" x-show="doneCount > 0"
                                        class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Untick all</button>
                            </form>
                            <button type="button" onclick="window.print()"
                                    class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Print</button>
                            <a href="{{ route('shopping-list.pdf', ['week' => $weekStart->toDateString()]) }}"
                               class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">Download PDF</a>
                        </div>
                    </div>

                    {{-- Progress bar --}}
                    <div class="h-1.5 bg-gray-100 print:hidden" aria-hidden="true">
                        <div class="h-full bg-green-500 transition-all" :style="`width: ${doneCount / {{ $items->count() }} * 100}%`"
                             style="width: {{ round(count($checked) / $items->count() * 100) }}%"></div>
                    </div>

                    {{-- Items --}}
                    <ul class="divide-y divide-gray-100">
                        @foreach ($items as $item)
                            <li>
                                <label class="flex cursor-pointer items-start gap-3 px-5 py-3 hover:bg-gray-50">
                                    <input type="checkbox" class="mt-0.5 h-5 w-5 rounded border-gray-300 text-green-600 focus:ring-green-500"
                                           :checked="checked[@js($item['key'])]" @change="toggle(@js($item['key']))"
                                           @checked(in_array($item['key'], $checked, true))>
                                    <span class="flex-1" :class="checked[@js($item['key'])] && 'opacity-50'">
                                        <span class="flex items-baseline justify-between gap-4">
                                            <span class="font-medium text-gray-900" :class="checked[@js($item['key'])] && 'line-through'">{{ $item['name'] }}</span>
                                            <span @class(['shrink-0 text-sm font-semibold', 'text-gray-900' => $item['quantity'] !== null, 'italic text-gray-500' => $item['quantity'] === null])>
                                                {{ $item['amount'] }}
                                            </span>
                                        </span>
                                        <span class="mt-0.5 block text-xs text-gray-500">For {{ implode(', ', $item['recipes']) }}</span>
                                    </span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <details class="mt-6 rounded-xl bg-white p-5 text-sm shadow-sm ring-1 ring-gray-200 print:hidden">
                    <summary class="cursor-pointer font-medium text-gray-900">Recipes in this week's plan ({{ $recipeTitles->count() }})</summary>
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-gray-600">
                        @foreach ($recipeTitles as $title)
                            <li>{{ $title }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-gray-500">
                        Amounts are scaled to the servings in your plan and rounded up.
                        <a href="{{ route('planner.index', ['week' => $weekStart->toDateString()]) }}" class="font-medium text-brand-700 hover:text-brand-800">Edit the plan →</a>
                    </p>
                </details>
            @endif
        </div>
    </div>
</x-app-layout>
