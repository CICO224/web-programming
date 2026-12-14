{{-- App-icon tile: brand-600 square + white bowl (light); #1C1C1E square + hairline ring + brand-400 bowl (dark). Size via class, e.g. class="h-9 w-9". --}}
<span {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center justify-center rounded-[10px] bg-brand-600 text-white dark:bg-surface-card-dark dark:text-brand-400 dark:ring-1 dark:ring-white/[.14]']) }}>
    <x-application-logo class="h-[62%] w-[62%] fill-current" />
</span>
