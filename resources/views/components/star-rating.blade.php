{{-- Read-only stars, e.g. <x-star-rating :rating="4.3" :count="12" /> --}}
@props(['rating' => null, 'count' => 0])

<div {{ $attributes->merge(['class' => 'flex items-center gap-1 text-footnote']) }}>
    @if ($count > 0)
        <span class="flex text-brand-600 dark:text-brand-400" aria-hidden="true">
            @for ($i = 1; $i <= 5; $i++)
                <svg class="h-4 w-4 {{ $i <= round($rating) ? '' : 'text-black/15 dark:text-white/20' }}" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 0 0 .95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 0 0-.36 1.12l1.07 3.3c.3.91-.76 1.67-1.54 1.1l-2.8-2.03a1 1 0 0 0-1.18 0l-2.8 2.03c-.78.57-1.84-.19-1.54-1.1l1.07-3.3a1 1 0 0 0-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 0 0 .95-.69l1.07-3.29Z"/>
                </svg>
            @endfor
        </span>
        <span class="font-semibold text-ink dark:text-ink-dark">{{ number_format($rating, 1) }}</span>
        <span class="text-ink-tertiary dark:text-ink-dark-tertiary">({{ $count }})</span>
        <span class="sr-only">{{ __('Rated :rating out of 5 from :count reviews', ['rating' => number_format($rating, 1), 'count' => $count]) }}</span>
    @else
        <span class="text-ink-tertiary dark:text-ink-dark-tertiary">{{ __('No reviews yet') }}</span>
    @endif
</div>
