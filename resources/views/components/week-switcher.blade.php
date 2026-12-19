{{-- "‹ 16 – 22 Nov 2026 ›" week navigation, used by the planner and shopping list. --}}
@props(['route', 'weekStart', 'label'])

@php
    $isThisWeek = $weekStart->isSameDay(now()->startOfWeek());
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}>
    <div class="segmented max-w-full">
        <a href="{{ route($route, ['week' => $weekStart->subWeek()->toDateString()]) }}"
           class="icon-btn h-9 w-9 text-ink hover:bg-black/5 dark:text-ink-dark dark:hover:bg-white/10 print:hidden" aria-label="{{ __('Previous week') }}">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.8 4.2a.75.75 0 0 1 0 1.06L8.06 10l4.74 4.74a.75.75 0 1 1-1.06 1.06l-5.27-5.27a.75.75 0 0 1 0-1.06l5.27-5.27a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
        </a>
        <span class="segment segment-active min-w-[9.5rem] cursor-default justify-center text-center font-semibold" @if ($isThisWeek) aria-current="date" @endif>
            {{ $label }}
        </span>
        <a href="{{ route($route, ['week' => $weekStart->addWeek()->toDateString()]) }}"
           class="icon-btn h-9 w-9 text-ink hover:bg-black/5 dark:text-ink-dark dark:hover:bg-white/10 print:hidden" aria-label="{{ __('Next week') }}">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.2 15.8a.75.75 0 0 1 0-1.06L11.94 10 7.2 5.26a.75.75 0 0 1 1.06-1.06l5.27 5.27a.75.75 0 0 1 0 1.06l-5.27 5.27a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/></svg>
        </a>
    </div>
    @if ($isThisWeek)
        <span class="badge-ink min-h-[28px] px-3">{{ __('This week') }}</span>
    @else
        <a href="{{ route($route) }}" class="btn-ghost min-h-[36px] px-4 print:hidden">{{ __('Back to this week') }}</a>
    @endif
</div>
