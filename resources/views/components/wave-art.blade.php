{{--
    Decorative background for .panel-dark: flowing hairline waves and a softly lit
    sphere (reads as a plate), after the monochrome references. Purely visual.
      <x-wave-art />                 sphere on the right (hero)
      <x-wave-art :sphere="false" /> waves only (smaller panels)
--}}
@props(['sphere' => true])

@php
    $id = 'wave-'.\Illuminate\Support\Str::random(6);
    $lines = [];
    for ($i = 0; $i < 26; $i++) {
        $y = 330 + $i * 10;
        $lines[] = [
            'd' => sprintf(
                'M -60 %d C 240 %d, 500 %d, 760 %d S 1080 %d, 1280 %d',
                $y, $y - 170 + $i * 5, $y + 140 - $i * 3, $y - 30, $y - 230 + $i * 7, $y - 110
            ),
            'opacity' => round(0.05 + ($i / 26) * 0.3, 3),
        ];
    }
@endphp

<svg {{ $attributes->merge(['class' => 'pointer-events-none absolute inset-0 -z-10 h-full w-full']) }}
     viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    <defs>
        <radialGradient id="{{ $id }}-glow" cx="72%" cy="38%" r="55%">
            <stop offset="0" stop-color="#ffffff" stop-opacity=".18"/>
            <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="{{ $id }}-sphere" cx="38%" cy="30%" r="75%">
            <stop offset="0" stop-color="#ffffff"/>
            <stop offset=".45" stop-color="#d9d9de"/>
            <stop offset=".85" stop-color="#6e6e73"/>
            <stop offset="1" stop-color="#2c2c2e"/>
        </radialGradient>
    </defs>

    <rect width="1200" height="600" fill="url(#{{ $id }}-glow)"/>

    <g fill="none" stroke="#ffffff" stroke-width="1.1">
        @foreach ($lines as $line)
            <path d="{{ $line['d'] }}" stroke-opacity="{{ $line['opacity'] }}"/>
        @endforeach
    </g>

    @if ($sphere)
        <g class="max-sm:hidden">
        <circle cx="880" cy="250" r="138" fill="url(#{{ $id }}-sphere)"/>
        {{-- A soft rim, like the lip of a plate. --}}
        <circle cx="880" cy="250" r="96" fill="none" stroke="#ffffff" stroke-opacity=".35" stroke-width="1.2"/>
        </g>
    @endif
</svg>
