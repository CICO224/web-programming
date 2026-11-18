@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'focus-ring rounded-control border-hairline bg-surface-card text-ink shadow-sm dark:border-hairline-dark dark:bg-surface-raised-dark dark:text-ink-dark']) }}>
