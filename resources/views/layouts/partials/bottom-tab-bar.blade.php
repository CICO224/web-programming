{{-- Mobile-only fixed bottom tab bar: 4 tabs (Discover, Planner, Shopping, Me). --}}
@php
    $discoverActive = request()->routeIs('recipes.index', 'recipes.show');
    $plannerActive = request()->routeIs('planner.*');
    $shoppingActive = request()->routeIs('shopping-list.*');
    $meActive = request()->routeIs('profile.*', 'recipes.mine', 'recipes.create', 'recipes.edit', 'favorites.*', 'admin.*');

    $tabBase = 'focus-ring flex min-h-[48px] min-w-[44px] flex-1 flex-col items-center justify-center gap-0.5 rounded-full py-1 text-[11px] font-medium transition duration-250 ease-apple';
    $tabOn = 'bg-ink text-white dark:bg-ink-dark dark:text-ink';
    $tabOff = 'text-ink-secondary hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark';
@endphp

<div x-data="{ meOpen: false }" @keydown.escape.window="meOpen = false" class="print:hidden lg:hidden">
    <nav aria-label="Primary" class="fixed inset-x-0 bottom-0 z-30 px-3 pb-[max(.75rem,env(safe-area-inset-bottom))]">
        <div class="glass mx-auto flex max-w-md justify-between gap-1 rounded-full p-1.5 shadow-float">
            <a href="{{ route('recipes.index') }}"
               @if ($discoverActive) aria-current="page" @endif
               class="{{ $tabBase }} {{ $discoverActive ? $tabOn : $tabOff }}">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" /></svg>
                Discover
            </a>

            <a href="{{ route('planner.index') }}"
               @if ($plannerActive) aria-current="page" @endif
               class="{{ $tabBase }} {{ $plannerActive ? $tabOn : $tabOff }}">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 5.25h15a.75.75 0 0 1 .75.75v13.5a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V6a.75.75 0 0 1 .75-.75Z" /></svg>
                Planner
            </a>

            <a href="{{ route('shopping-list.index') }}"
               @if ($shoppingActive) aria-current="page" @endif
               class="{{ $tabBase }} {{ $shoppingActive ? $tabOn : $tabOff }}">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.436M7.5 14.25h9.085c.75 0 1.4-.504 1.598-1.228l1.615-5.922A.75.75 0 0 0 19.085 6H5.106M7.5 14.25 5.106 6M7.5 14.25l-1.144 4.064A1.125 1.125 0 0 0 7.44 19.5h9.86M17.25 19.5a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Zm-9 0a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z" /></svg>
                Shopping
            </a>

            @auth
                <button type="button"
                        @click="meOpen = ! meOpen"
                        :aria-expanded="meOpen.toString()"
                        aria-haspopup="dialog"
                        aria-controls="me-sheet"
                        class="{{ $tabBase }} {{ ($meActive || false) ? $tabOn : $tabOff }}"
                        :class="meOpen && '{{ $tabOn }}'">
                    <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    Me
                </button>
            @else
                <a href="{{ route('login') }}"
                   @if (request()->routeIs('login', 'register')) aria-current="page" @endif
                   class="{{ $tabBase }} {{ request()->routeIs('login', 'register') ? $tabOn : $tabOff }}">
                    <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    Me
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
                    <button type="button" @click="meOpen = false" class="icon-btn bg-black/[.05] text-ink hover:bg-black/10 dark:bg-white/[.08] dark:text-ink-dark" aria-label="Close">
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
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="focus-ring flex min-h-[44px] w-full items-center rounded-control px-4 text-left text-callout font-semibold text-red-600 transition duration-250 ease-apple hover:bg-red-500/10 dark:text-red-400">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endauth
</div>
