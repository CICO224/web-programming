{{-- "Add to meal plan" pill that opens a sheet (bottom sheet on phones, centred card from sm up): which day, which meal, how many servings. --}}
@props(['recipe'])

@php
    $today = now()->startOfDay();
@endphp

@auth
    <div x-data="{
            open: false,
            show() {
                this.open = true;
                document.body.classList.add('overflow-y-hidden');
                this.$nextTick(() => this.$refs.date.focus());
            },
            hide() {
                if (! this.open) return;
                this.open = false;
                document.body.classList.remove('overflow-y-hidden');
                this.$nextTick(() => this.$refs.trigger.focus());
            },
            trap(event) {
                const items = [...this.$refs.panel.querySelectorAll('button, select, input:not([type=hidden])')];
                const first = items[0], last = items[items.length - 1];
                if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
                else if (! event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
            },
         }"
         @keydown.escape.window="hide()">
        <button type="button" x-ref="trigger" @click="show()" aria-expanded="false" :aria-expanded="open.toString()" aria-haspopup="dialog" aria-controls="add-to-plan" class="btn-primary">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd"/></svg>
            Add to meal plan
        </button>

        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-6">
            <div class="sheet-backdrop absolute inset-0" @click="hide()" aria-hidden="true"
                 x-show="open" x-transition:enter="transition duration-250 ease-apple" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition duration-200 ease-apple" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

            <div x-ref="panel" role="dialog" aria-modal="true" aria-labelledby="add-to-plan-title" @keydown.tab="trap($event)"
                 class="sheet relative max-h-[90vh] overflow-y-auto px-5 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-3 sm:max-w-md sm:p-6"
                 x-show="open" x-transition:enter="transition duration-250 ease-apple" x-transition:enter-start="translate-y-8 opacity-0 sm:translate-y-0 sm:scale-95" x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                 x-transition:leave="transition duration-200 ease-apple" x-transition:leave-start="translate-y-0 opacity-100 sm:scale-100" x-transition:leave-end="translate-y-8 opacity-0 sm:translate-y-0 sm:scale-95">
                <span class="mx-auto mb-3 block h-1.5 w-10 rounded-full bg-black/15 dark:bg-white/20 sm:hidden" aria-hidden="true"></span>

                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="eyebrow">Meal planner</p>
                        <h2 id="add-to-plan-title" class="mt-1 text-headline text-ink dark:text-ink-dark">Add to meal plan</h2>
                        <p class="mt-0.5 truncate text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ $recipe->title }}</p>
                    </div>
                    <button type="button" @click="hide()" class="icon-btn -mr-1 -mt-1 bg-black/[.05] text-ink hover:bg-black/10 dark:bg-white/[.08] dark:text-ink-dark dark:hover:bg-white/15" aria-label="Close">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                    </button>
                </div>

                <form id="add-to-plan" method="POST" action="{{ route('planner.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="recipe_id" value="{{ $recipe->id }}">

                    <div>
                        <label for="plan-date" class="field-label">Day</label>
                        <select id="plan-date" name="date" x-ref="date" class="field cursor-pointer pe-10">
                            @foreach (range(0, 13) as $offset)
                                @php($day = $today->copy()->addDays($offset))
                                <option value="{{ $day->toDateString() }}">
                                    {{ match ($offset) { 0 => 'Today', 1 => 'Tomorrow', default => $day->format('l') } }}, {{ $day->format('j M') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="min-w-0">
                            <label for="plan-meal" class="field-label">Meal</label>
                            <select id="plan-meal" name="meal_type" class="field cursor-pointer pe-10">
                                @foreach (\App\Enums\MealType::cases() as $meal)
                                    <option value="{{ $meal->value }}" @selected($meal === \App\Enums\MealType::Dinner)>{{ $meal->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="min-w-0">
                            <label for="plan-servings" class="field-label">Servings</label>
                            <input id="plan-servings" type="number" name="servings" value="{{ $recipe->servings }}" min="1" max="50" inputmode="numeric"
                                   class="field">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full">Add</button>
                </form>
            </div>
        </div>
    </div>
@else
    <a href="{{ route('login') }}" class="btn-primary">
        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd"/></svg>
        Log in to plan this meal
    </a>
@endauth
