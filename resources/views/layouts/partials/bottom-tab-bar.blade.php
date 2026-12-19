{{-- Mobile-only fixed bottom tab bar: 4 tabs (Discover, Planner, Shopping, Me). --}}
@php
    $discoverActive = request()->routeIs('recipes.index', 'recipes.show');
    $plannerActive = request()->routeIs('planner.*');
    $shoppingActive = request()->routeIs('shopping-list.*');
    $meActive = request()->routeIs('profile.*', 'recipes.mine', 'recipes.create', 'recipes.edit', 'favorites.*', 'admin.*');

    $tabBase = 'focus-ring flex min-h-[49px] min-w-[44px] flex-1 flex-col items-center justify-center gap-0.5 rounded-control py-1.5 text-[11px] transition duration-150';
    $tabOn = 'font-semibold text-brand-700 dark:text-brand-400';
    $tabOff = 'font-medium text-ink-tertiary hover:text-ink dark:text-ink-dark-tertiary dark:hover:text-ink-dark';
    $loginActive = request()->routeIs('login', 'register');
@endphp

<div x-data="{ meOpen: false }" @keydown.escape.window="meOpen = false" class="print:hidden lg:hidden">
    <nav aria-label="{{ __('Primary') }}" class="fixed inset-x-0 bottom-0 z-30 border-t border-hairline bg-surface-card pb-[env(safe-area-inset-bottom)] dark:border-hairline-dark dark:bg-surface-card-dark">
        <div class="mx-auto flex max-w-md justify-between px-2 pt-1">
            <a href="{{ route('recipes.index') }}"
               @if ($discoverActive) aria-current="page" @endif
               class="{{ $tabBase }} {{ $discoverActive ? $tabOn : $tabOff }}">
                <x-nav-icon name="discover" :active="$discoverActive" />
                {{ __('Discover') }}
            </a>

            <a href="{{ route('planner.index') }}"
               @if ($plannerActive) aria-current="page" @endif
               class="{{ $tabBase }} {{ $plannerActive ? $tabOn : $tabOff }}">
                <x-nav-icon name="planner" :active="$plannerActive" />
                {{ __('Planner') }}
            </a>

            <a href="{{ route('shopping-list.index') }}"
               @if ($shoppingActive) aria-current="page" @endif
               class="{{ $tabBase }} {{ $shoppingActive ? $tabOn : $tabOff }}">
                <x-nav-icon name="shopping" :active="$shoppingActive" />
                {{ __('Shopping') }}
            </a>

            @auth
                <button type="button"
                        @click="meOpen = ! meOpen"
                        :aria-expanded="meOpen.toString()"
                        aria-haspopup="dialog"
                        aria-controls="me-sheet"
                        class="{{ $tabBase }} {{ $meActive ? $tabOn : $tabOff }}"
                        :class="meOpen && '{{ $tabOn }}'">
                    <x-nav-icon name="me" :active="$meActive" />
                    {{ __('Me') }}
                </button>
            @else
                <a href="{{ route('login') }}"
                   @if ($loginActive) aria-current="page" @endif
                   class="{{ $tabBase }} {{ $loginActive ? $tabOn : $tabOff }}">
                    <x-nav-icon name="me" :active="$loginActive" />
                    {{ __('Me') }}
                </a>
            @endauth
        </div>
    </nav>
    {{-- "Me" bottom sheet on mobile: profile, my recipes, favorites, admin, logout. --}}
    @auth
        <div id="me-sheet" x-show="meOpen" x-cloak class="fixed inset-0 z-50 flex items-end justify-center" role="dialog" aria-modal="true" aria-labelledby="me-sheet-title">
            <div class="sheet-backdrop absolute inset-0" @click="meOpen = false" x-show="meOpen" x-transition.opacity aria-hidden="true"></div>

            <div class="sheet relative max-h-[85vh] overflow-y-auto px-5 pb-[max(1.5rem,env(safe-area-inset-bottom))] pt-3"
                 x-show="meOpen" x-transition>
                <span class="mx-auto mb-3 block h-1.5 w-10 rounded-full bg-black/15 dark:bg-white/20" aria-hidden="true"></span>

                <div class="flex items-center justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <x-avatar :user="Auth::user()" size="h-11 w-11 text-callout" />
                        <div class="min-w-0">
                            <h2 id="me-sheet-title" class="truncate text-headline text-ink dark:text-ink-dark">{{ Auth::user()->name }}</h2>
                            <p class="truncate text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <button type="button" @click="meOpen = false" class="icon-btn bg-black/[.05] text-ink hover:bg-black/10 dark:bg-white/[.1] dark:text-ink-dark" aria-label="{{ __('Close') }}">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                    </button>
                </div>

                <div class="mt-4 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                        {{ __('Profile & settings') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('recipes.mine')" :active="request()->routeIs('recipes.mine')">
                        {{ __('My recipes') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('recipes.create')" :active="request()->routeIs('recipes.create')">
                        {{ __('New recipe') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('favorites.index')" :active="request()->routeIs('favorites.*')">
                        {{ __('Favorites') }}
                    </x-responsive-nav-link>
                    @if (Auth::user()->isAdmin())
                        <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            {{ __('Admin panel') }}
                        </x-responsive-nav-link>
                    @endif
                </div>

                <div class="mt-3 border-t border-hairline pt-3 dark:border-hairline-dark">
                    <div class="flex items-center justify-between gap-3 px-4 pb-2">
                        <span class="text-callout text-ink dark:text-ink-dark">{{ __('Language') }}</span>
                        <x-language-switcher />
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="focus-ring flex min-h-[44px] w-full items-center rounded-control px-4 text-left text-callout font-semibold text-red-600 transition duration-150 hover:bg-red-500/10 dark:text-red-400">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endauth
</div>
