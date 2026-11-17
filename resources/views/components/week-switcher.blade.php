{{-- "← 16 – 22 Nov 2026 →" week navigation, used by the planner and shopping list. --}}
@props(['route', 'weekStart', 'label'])

@php
    $isThisWeek = $weekStart->isSameDay(now()->startOfWeek());
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}>
    <a href="{{ route($route, ['week' => $weekStart->subWeek()->toDateString()]) }}"
       class="rounded-md border border-gray-300 bg-white p-2 text-gray-600 hover:bg-gray-50 print:hidden" aria-label="Previous week">
        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
    </a>
    <span class="min-w-[10rem] text-center font-semibold text-gray-900">
        {{ $label }}
        @if ($isThisWeek)
            <span class="ml-1 rounded-full bg-brand-100 px-2 py-0.5 text-xs font-medium text-brand-700">This week</span>
        @endif
    </span>
    <a href="{{ route($route, ['week' => $weekStart->addWeek()->toDateString()]) }}"
       class="rounded-md border border-gray-300 bg-white p-2 text-gray-600 hover:bg-gray-50 print:hidden" aria-label="Next week">
        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.2 15.8a.75.75 0 0 1 0-1.06L11.94 10 7.2 5.26a.75.75 0 0 1 1.06-1.06l5.27 5.27a.75.75 0 0 1 0 1.06l-5.27 5.27a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/></svg>
    </a>
    @unless ($isThisWeek)
        <a href="{{ route($route) }}" class="text-sm font-medium text-brand-700 hover:text-brand-800 print:hidden">Back to this week</a>
    @endunless
</div>
