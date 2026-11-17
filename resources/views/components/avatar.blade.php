{{-- A user's profile photo, or their initials in a colored circle. --}}
@props(['user', 'size' => 'h-10 w-10 text-sm'])

@if ($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
         {{ $attributes->merge(['class' => "$size shrink-0 rounded-full object-cover"]) }}>
@else
    @php
        $initials = collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->join('');
        $colors = ['bg-brand-100 text-brand-700', 'bg-emerald-100 text-emerald-700', 'bg-sky-100 text-sky-700', 'bg-violet-100 text-violet-700', 'bg-rose-100 text-rose-700'];
        $color = $colors[$user->id % count($colors)];
    @endphp
    <span {{ $attributes->merge(['class' => "$size $color inline-flex shrink-0 items-center justify-center rounded-full font-semibold uppercase"]) }}
          aria-hidden="true">{{ $initials }}</span>
@endif
