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
                <p class="eyebrow">{{ __('Welcome to :app', ['app' => config('app.name')]) }}</p>
                <button type="button" @click="finish()" class="focus-ring inline-flex min-h-[44px] items-center rounded-control px-3 text-callout font-medium text-ink-secondary hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark">
                    {{ __('Skip') }}
                </button>
            </div>

            {{-- Step 1 --}}
            <div x-show="step === 1" class="mt-4 text-center">
                <x-icon-tile name="search" class="mx-auto h-16 w-16 !rounded-[16px]" icon="h-8 w-8" />
                <h2 id="onboarding-title" class="mt-5 text-title font-bold tracking-tight text-ink dark:text-ink-dark">{{ __('1. Find recipes you like') }}</h2>
                <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    {{ __('Search by dish or category, scale servings to fit your table, and tap the heart to save your favorites.') }}
                </p>
            </div>

            {{-- Step 2 --}}
            <div x-show="step === 2" x-cloak class="mt-4 text-center">
                <x-icon-tile name="calendar" class="mx-auto h-16 w-16 !rounded-[16px]" icon="h-8 w-8" />
                <h2 class="mt-5 text-title font-bold tracking-tight text-ink dark:text-ink-dark">{{ __('2. Add them to your week') }}</h2>
                <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    {{ __('Fill lunch and dinner slots across all 7 days so you always know what’s cooking next.') }}
                </p>
            </div>

            {{-- Step 3 --}}
            <div x-show="step === 3" x-cloak class="mt-4 text-center">
                <x-icon-tile name="basket" class="mx-auto h-16 w-16 !rounded-[16px]" icon="h-8 w-8" />
                <h2 class="mt-5 text-title font-bold tracking-tight text-ink dark:text-ink-dark">{{ __('3. Your shopping list builds itself') }}</h2>
                <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    {{ __('Every ingredient from your weekly plan is combined automatically. Just tick items off as you shop.') }}
                </p>
            </div>

            {{-- Step indicator dots --}}
            <div class="mt-6 flex items-center justify-center gap-2" aria-hidden="true">
                <template x-for="n in 3" :key="n">
                    <span class="h-2 rounded-full transition-all duration-150"
                          :class="step === n ? 'w-6 bg-brand-600 dark:bg-brand-400' : 'w-2 bg-black/15 dark:bg-white/20'"></span>
                </template>
            </div>

            <div class="mt-6 flex items-center gap-3">
                <button type="button" x-show="step > 1" @click="step--" class="btn-ghost flex-1">{{ __('Back') }}</button>
                <button type="button" @click="next()" class="btn-primary flex-1" x-text="step < 3 ? @js(__('Next')) : @js(__('Get started'))">{{ __('Next') }}</button>
            </div>
        </div>
    </div>
@endauth
