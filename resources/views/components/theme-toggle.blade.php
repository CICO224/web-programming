{{--
    Light / Dark / Auto (follow the OS) switch. A flat grey segmented pill with a
    sliding solid thumb, in the site's ink/surface tokens. State lives in
    Alpine.store('theme') (resources/js/app.js).
--}}
@php
    $options = [
        'light' => [
            'label' => __('Light'),
            'thumb' => 'translate-x-0',
            'path' => 'M10 2a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 10 2Zm0 13a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5A.75.75 0 0 1 10 15Zm0-8a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm5.657-1.596a.75.75 0 1 0-1.06-1.06l-1.061 1.06a.75.75 0 0 0 1.06 1.061l1.061-1.06ZM6.464 14.596a.75.75 0 1 0-1.06-1.06l-1.06 1.06a.75.75 0 0 0 1.06 1.06l1.06-1.06ZM18 10a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 18 10ZM5 10a.75.75 0 0 1-.75.75h-1.5a.75.75 0 0 1 0-1.5h1.5A.75.75 0 0 1 5 10Zm9.596 4.596a.75.75 0 0 0 1.06-1.06l-1.06-1.061a.75.75 0 1 0-1.061 1.06l1.06 1.061ZM5.404 6.464a.75.75 0 0 0 1.06-1.06l-1.06-1.06a.75.75 0 1 0-1.061 1.06l1.06 1.06Z',
        ],
        'dark' => [
            'label' => __('Dark'),
            'thumb' => 'translate-x-9',
            'path' => 'M7.455 2.004a.75.75 0 0 1 .26.77 7 7 0 0 0 9.958 7.967.75.75 0 0 1 1.067.853A8.5 8.5 0 1 1 6.647 1.921a.75.75 0 0 1 .808.083Z',
        ],
        'system' => [
            'label' => __('Auto (match device)'),
            'thumb' => 'translate-x-[4.5rem]',
            'path' => 'M2 4.25A2.25 2.25 0 0 1 4.25 2h11.5A2.25 2.25 0 0 1 18 4.25v8.5A2.25 2.25 0 0 1 15.75 15h-3.105a3.501 3.501 0 0 0 1.1 1.677A.75.75 0 0 1 13.26 18H6.74a.75.75 0 0 1-.484-1.323A3.501 3.501 0 0 0 7.355 15H4.25A2.25 2.25 0 0 1 2 12.75v-8.5Zm1.5 0a.75.75 0 0 1 .75-.75h11.5a.75.75 0 0 1 .75.75v7.5a.75.75 0 0 1-.75.75H4.25a.75.75 0 0 1-.75-.75v-7.5Z',
        ],
    ];
@endphp

<div x-data
     role="radiogroup"
     aria-label="{{ __('Color theme') }}"
     {{ $attributes->merge(['class' => 'relative inline-flex shrink-0 items-center rounded-full bg-black/[.04] p-1 ring-1 ring-inset ring-hairline dark:bg-white/[.08] dark:ring-hairline-dark print:hidden']) }}>
    {{-- Sliding thumb: solid ink in light mode, inverted in dark mode (like the reference's black pills). --}}
    <span x-cloak
          aria-hidden="true"
          class="absolute left-1 top-1 h-9 w-9 rounded-full bg-surface-card ring-1 ring-hairline transition-transform duration-150 dark:bg-surface-raised-dark dark:ring-hairline-dark"
          :class="{
              @foreach ($options as $mode => $option)
                  '{{ $option['thumb'] }}': $store.theme.mode === '{{ $mode }}',
              @endforeach
          }"></span>

    @foreach ($options as $mode => $option)
        <button type="button"
                role="radio"
                aria-checked="false"
                :aria-checked="($store.theme.mode === '{{ $mode }}').toString()"
                @click="$store.theme.set('{{ $mode }}')"
                title="{{ $option['label'] }}"
                class="focus-ring relative z-10 inline-flex h-9 w-9 items-center justify-center rounded-full transition-colors duration-150"
                :class="$store.theme.mode === '{{ $mode }}'
                    ? 'text-brand-700 dark:text-brand-400'
                    : 'text-ink-secondary hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark'">
            <svg class="h-[18px] w-[18px]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="{{ $option['path'] }}"/></svg>
            <span class="sr-only">{{ $option['label'] }}</span>
        </button>
    @endforeach
</div>
