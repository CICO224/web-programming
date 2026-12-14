{{-- Inline line icon (24x24, currentColor). Usage: <x-icon name="search" class="h-5 w-5" />. Add :solid="true" to fill (stars, hearts). --}}
@props(['name', 'solid' => false])

<svg viewBox="0 0 24 24" fill="{{ $solid ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes->merge(['class' => 'h-5 w-5 shrink-0']) }}>
    @switch($name)
        @case('search')
            <circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>
            @break
        @case('calendar')
            <rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 3v4M16 3v4"/>
            @break
        @case('basket')
            <path d="M4 9.5h16l-1.6 9a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6Z"/><path d="M8.5 9.5L11 4.5M15.5 9.5L13 4.5"/>
            @break
        @case('person')
            <circle cx="12" cy="8.5" r="3.8"/><path d="M4.8 20c.9-3.6 3.8-5.5 7.2-5.5s6.3 1.9 7.2 5.5"/>
            @break
        @case('check')
            <path d="M5 12.5l4.5 4.5L19 7.5"/>
            @break
        @case('heart')
            <path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.4a4.3 4.3 0 0 1 7.5 2.4C19.5 15.4 12 20 12 20Z"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>
            @break
        @case('users')
            <circle cx="9" cy="8.5" r="3.5"/><path d="M2.8 19.5c.8-3.3 3.2-5 6.2-5s5.4 1.7 6.2 5"/><path d="M16 5.3a3.5 3.5 0 0 1 0 6.4M18 14.8c1.7.6 2.8 2.2 3.2 4.7"/>
            @break
        @case('chef-hat')
            <path d="M7 14.5a3.8 3.8 0 0 1-.5-7.5 4.5 4.5 0 0 1 8.6-.8A3.8 3.8 0 0 1 17 14.5V19a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1Z"/><path d="M7 17h10"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('star')
            <path d="M12 3.8l2.5 5.2 5.7.8-4.1 4 1 5.7-5.1-2.7-5.1 2.7 1-5.7-4.1-4 5.7-.8Z"/>
            @break
        @case('sparkle')
            <path d="M12 3.5c.6 4.6 2.4 6.4 7 7-4.6.6-6.4 2.4-7 7-.6-4.6-2.4-6.4-7-7 4.6-.6 6.4-2.4 7-7Z"/><path d="M19 3.5v3M17.5 5h3"/>
            @break
        @case('leaf')
            <path d="M5 19c-1-8 3-14 14-14 .5 9-4 14-12 14"/><path d="M5 19c2.5-4.5 5.5-7 9-8.5"/>
            @break
        @case('soup-bowl')
            <path d="M3.5 12h17a1 1 0 0 1 1 1.1c-.5 4-4 7-9.5 7s-9-3-9.5-7a1 1 0 0 1 1-1.1Z"/><path d="M9 4.5c-1 1 1 2 0 3.5M14 4.5c-1 1 1 2 0 3.5"/>
            @break
        @case('coffee')
            <path d="M5 9h11v5.5a4.5 4.5 0 0 1-4.5 4.5h-2A4.5 4.5 0 0 1 5 14.5Z"/><path d="M16 10.5h1.5a2.5 2.5 0 0 1 0 5H16M8.5 3.5v2.5M12 3.5v2.5"/>
            @break
        @case('cake')
            <path d="M4 20h16v-6.5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2Z"/><path d="M4 16c2 1.5 3.500 1.500 5.300 0s3.400-1.500 5.400 0 3.500 1.500 5.300 0M12 11.500V8M12 3.500c1 1 1 2.500 0 3.500-1-1-1-2.500 0-3.500Z"/>
            @break
        @case('sun')
            <circle cx="12" cy="12" r="3.8"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6L7 7M17 17l1.4 1.4M5.600 18.400L7 17M17 7l1.400-1.400"/>
            @break
        @case('cookie')
            <path d="M20.5 12.500A8.500 8.500 0 1 1 11.500 3.500a3.500 3.500 0 0 0 4 4 3.500 3.500 0 0 0 5 5Z"/><path d="M9 10v.01M8.500 15v.01M13.500 14v.01M15.500 17v.01"/>
            @break
        @case('utensils')
            <path d="M7 3.500v6a2 2 0 0 0 2 2M11 3.500v6a2 2 0 0 1-2 2M9 3.500v17M17.500 20.500V3.500c-2.200 1.500-3 4-3 7v2.500h3"/>
            @break
        @case('list')
            <path d="M9 6.500h11M9 12h11M9 17.500h11M4.500 6.500h.01M4.500 12h.01M4.500 17.500h.01"/>
            @break
        @case('trash')
            <path d="M4.500 7h15M9.500 7V4.500h5V7M6.500 7l.8 12a1.500 1.500 0 0 0 1.500 1.400h6.400a1.500 1.500 0 0 0 1.500-1.400L17.500 7"/>
            @break
        @case('x')
            <path d="M6 6l12 12M18 6L6 18"/>
            @break
        @case('camera')
            <path d="M4 8.500a2 2 0 0 1 2-2h1.500l1.200-2h6.600l1.200 2H18a2 2 0 0 1 2 2V17a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z"/><circle cx="12" cy="12.500" r="3.200"/>
            @break
        @default
            <circle cx="12" cy="12" r="8.500"/>
    @endswitch
</svg>
