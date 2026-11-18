<button {{ $attributes->merge(['type' => 'button', 'class' => 'focus-ring inline-flex items-center rounded-full bg-surface-card px-4 py-2 text-callout font-semibold text-ink ring-1 ring-hairline transition duration-250 ease-apple hover:bg-black/5 active:scale-97 disabled:opacity-40 dark:bg-surface-raised-dark dark:text-ink-dark dark:ring-hairline-dark dark:hover:bg-white/5']) }}>
    {{ $slot }}
</button>
