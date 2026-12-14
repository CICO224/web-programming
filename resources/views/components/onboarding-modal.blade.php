{{-- First-run 3-step welcome modal shown once after login (controlled by localStorage.mm_onboarded). --}}
@auth
    <div x-data="onboardingModal()"
         x-show="open"
         x-cloak
         @keydown.escape.window="if (open) finish()"
         class="fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-6"
         role="dialog"
         aria-modal="true"
         aria-labelledby="onboarding-title">
        <div class="sheet-backdrop absolute inset-0" @click="finish()" aria-hidden="true"
             x-show="open" x-transition.opacity></div>

        <div class="sheet relative max-w-md px-6 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-5 sm:p-7"
             x-show="open" x-transition>
            <div class="flex items-center justify-between gap-3">
                <p class="eyebrow">Welcome to {{ config('app.name') }}</p>
                <button type="button" @click="finish()" class="focus-ring inline-flex min-h-[44px] items-center rounded-full px-3 text-callout font-medium text-ink-secondary hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark">
                    Skip
                </button>
            </div>

            {{-- Step 1 --}}
            <div x-show="step === 1" class="mt-4 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-500/10 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400" aria-hidden="true">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                </div>
                <h2 id="onboarding-title" class="mt-5 text-title tracking-tight text-ink dark:text-ink-dark">1. Find recipes you like</h2>
                <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    Search by dish or category, scale servings to fit your table, and tap the heart to save your favorites.
                </p>
            </div>

            {{-- Step 2 --}}
            <div x-show="step === 2" x-cloak class="mt-4 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-500/10 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400" aria-hidden="true">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 5.25h15a.75.75 0 0 1 .75.75v13.5a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V6a.75.75 0 0 1 .75-.75Z"/></svg>
                </div>
                <h2 class="mt-5 text-title tracking-tight text-ink dark:text-ink-dark">2. Add them to your week</h2>
                <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    Fill lunch and dinner slots across all 7 days so you always know what’s cooking next.
                </p>
            </div>

            {{-- Step 3 --}}
            <div x-show="step === 3" x-cloak class="mt-4 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-500/10 text-brand-700 dark:bg-brand-500/15 dark:text-brand-400" aria-hidden="true">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.436M7.5 14.25h9.085c.75 0 1.4-.504 1.598-1.228l1.615-5.922A.75.75 0 0 0 19.085 6H5.106M7.5 14.25 5.106 6M7.5 14.25l-1.144 4.064A1.125 1.125 0 0 0 7.44 19.5h9.86M17.25 19.5a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Zm-9 0a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z"/></svg>
                </div>
                <h2 class="mt-5 text-title tracking-tight text-ink dark:text-ink-dark">3. Your shopping list builds itself</h2>
                <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    Every ingredient from your weekly plan is combined automatically. Just tick items off as you shop.
                </p>
            </div>

            {{-- Step indicator dots --}}
            <div class="mt-6 flex items-center justify-center gap-2" aria-hidden="true">
                <template x-for="n in 3" :key="n">
                    <span class="h-2 rounded-full transition-all duration-250 ease-apple"
                          :class="step === n ? 'w-6 bg-brand-700 dark:bg-brand-400' : 'w-2 bg-black/15 dark:bg-white/20'"></span>
                </template>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="button" x-show="step > 1" @click="step--" class="btn-ghost flex-1">Back</button>
                <button type="button" @click="next()" class="btn-primary flex-1" x-text="step < 3 ? 'Next' : 'Get started'">Next</button>
            </div>
        </div>
    </div>
@endauth
