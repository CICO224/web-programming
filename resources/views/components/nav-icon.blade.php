{{-- Tab / nav icon (24x24). name: discover | planner | shopping | me. Active = thicker stroke + tinted first shape. --}}
@props(['name', 'active' => false])

@php $fill = $active ? 'fill="currentColor" fill-opacity=".2"' : ''; @endphp

<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.75' }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => 'h-6 w-6']) }}>
    @switch($name)
        @case('discover')
            <circle cx="11" cy="11" r="6.5" {!! $fill !!}/><path d="M16 16l4.5 4.5"/>
            @break
        @case('planner')
            <rect x="3.5" y="5" width="17" height="15.5" rx="3" {!! $fill !!}/><path d="M3.5 10h17M8 3v4M16 3v4"/>
            @break
        @case('shopping')
            <path d="M4 9.5h16l-1.6 9a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6Z" {!! $fill !!}/><path d="M8.5 9.5L11 4.5M15.5 9.5L13 4.5"/>
            @break
        @default
            <circle cx="12" cy="8.5" r="3.8" {!! $fill !!}/><path d="M4.8 20c.9-3.6 3.8-5.5 7.2-5.5s6.3 1.9 7.2 5.5"/>
    @endswitch
</svg>
