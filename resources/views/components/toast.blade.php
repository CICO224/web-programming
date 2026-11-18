@php
    $flashes = collect(['success' => 'success', 'error' => 'error'])
        ->filter(fn ($type) => filled(session($type)))
        ->map(fn ($type) => ['type' => $type, 'message' => session($type)])
        ->values();
@endphp

<div x-data="toastCenter(@js($flashes))"
     x-init="init()"
     class="pointer-events-none fixed inset-x-0 top-4 z-50 flex flex-col items-center gap-2 px-4 print:hidden"
     aria-live="polite" role="status">
    <template x-for="toast in toasts" :key="toast.key">
        <div x-show="true"
             x-transition:enter="transition ease-apple duration-250"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-apple duration-250"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             :class="toast.type === 'error' ? 'bg-surface-card dark:bg-surface-card-dark text-ink dark:text-ink-dark ring-1 ring-red-500/40' : 'bg-surface-card dark:bg-surface-card-dark text-ink dark:text-ink-dark ring-1 ring-black/5 dark:ring-white/10'"
             class="pointer-events-auto flex max-w-sm items-center gap-3 rounded-sheet px-4 py-3 shadow-sheet">
            <span x-text="toast.message" class="text-callout"></span>
            <button type="button" @click="dismiss(toast.key)" class="focus-ring shrink-0 rounded-full p-1 text-ink-tertiary hover:text-ink dark:text-ink-dark-tertiary dark:hover:text-ink-dark" aria-label="Dismiss">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
            </button>
        </div>
    </template>
</div>
