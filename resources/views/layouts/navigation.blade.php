{{-- Floating glass top bar: simple on desktop (Discover, Planner, Shopping, Me), minimal on mobile (bottom tab bar carries navigation). --}}
@php
    $discoverActive = request()->routeIs('recipes.index', 'recipes.show');
    $plannerActive = request()->routeIs('planner.*');
    $shoppingActive = request()->routeIs('shopping-list.*');
    $meActive = request()->routeIs('profile.*', 'recipes.mine', 'recipes.create', 'recipes.edit', 'favorites.*', 'admin.*');
@endphp

<nav id="top-bar" aria-label="Main" class="sticky top-0 z-30 px-3 pt-3 sm:px-4 print:hidden">
    <div class="glass mx-auto max-w-7xl rounded-full shadow-float">
        <div class="flex h-16 items-center justify-between gap-3 ps-3 pe-2 sm:ps-4">
            <div class="flex min-w-0 items-center gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="focus-ring flex min-h-[44px] shrink-0 items-center gap-2 rounded-full pe-1" aria-label="{{ config('app.name') }} home">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-ink dark:bg-ink-dark">
                        <x-application-logo class="h-5 w-5 fill-current text-brand-500" />
                    </span>
                    <span class="text-headline tracking-tight text-ink dark:text-ink-dark">{{ config('app.name') }}</span>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="hidden items-center gap-1 lg:flex">
                    <x-nav-link :href="route('recipes.index')" :active="$discoverActive">
                        {{ __('Discover') }}
                    </x-nav-link>
                    <x-nav-link :href="route('planner.index')" :active="$plannerActive">
                        {{ __('Planner') }}
                    </x-nav-link>
                    <x-nav-link :href="route('shopping-list.index')" :active="$shoppingActive">
                        {{ __('Shopping') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <!-- Light / dark switch -->
                <x-theme-toggle />

                {{-- Mobile quick action --}}
                <div class="flex items-center lg:hidden">
                    @auth
                        <a href="{{ route('recipes.create') }}" class="icon-btn bg-brand-700 text-white hover:bg-brand-800" aria-label="{{ __('New recipe') }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ink min-h-[44px] px-4">{{ __('Log in') }}</a>
                    @endauth
                </div>

                {{-- Desktop account / Me dropdown --}}
                <div class="hidden items-center gap-2 lg:flex">
                    @auth
                        <a href="{{ route('recipes.create') }}" class="btn-primary">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                            {{ __('New Recipe') }}
                        </a>

                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button @class([
                                            'focus-ring inline-flex min-h-[44px] items-center gap-2 rounded-full py-1 ps-1 pe-3 text-callout font-medium transition duration-250 ease-apple',
                                            'bg-ink text-white dark:bg-ink-dark dark:text-ink' => $meActive,
                                            'text-ink hover:bg-black/5 dark:text-ink-dark dark:hover:bg-white/10' => ! $meActive,
                                        ])
                                        aria-label="{{ __('Me menu for :name', ['name' => Auth::user()->name]) }}">
                                    <x-avatar :user="Auth::user()" size="h-9 w-9 text-xs" />
                                    <span class="max-w-[7rem] truncate">{{ __('Me') }}</span>
                                    <svg class="h-4 w-4 opacity-70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="border-b border-hairline px-3 py-2 dark:border-hairline-dark">
                                    <p class="truncate text-callout font-semibold text-ink dark:text-ink-dark">{{ Auth::user()->name }}</p>
                                    <p class="truncate text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ Auth::user()->email }}</p>
                                </div>
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile & settings') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('recipes.mine')">
                                    {{ __('My recipes') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('favorites.index')">
                                    {{ __('Favorites') }}
                                </x-dropdown-link>
                                @if (Auth::user()->isAdmin())
                                    <x-dropdown-link :href="route('admin.dashboard')">
                                        {{ __('Admin panel') }}
                                    </x-dropdown-link>
                                @endif

                                <div class="my-1 border-t border-hairline dark:border-hairline-dark"></div>

                                <form method="POST" action="{{ route('logout') }}" x-data>
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            @click.prevent="$el.closest('form').submit()">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    @else
                        <a href="{{ route('login') }}" class="btn text-ink hover:bg-black/5 dark:text-ink-dark dark:hover:bg-white/10">{{ __('Log in') }}</a>
                        <a href="{{ route('register') }}" class="btn-ink">{{ __('Sign up') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>
