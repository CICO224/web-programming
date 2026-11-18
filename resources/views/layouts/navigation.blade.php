{{-- Floating glass navigation bar. Active page = solid black pill; orange only for "New Recipe". --}}
<nav id="top-bar" aria-label="Main" x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-30 px-3 pt-3 sm:px-4 print:hidden">
    <div class="glass mx-auto max-w-7xl rounded-full shadow-float">
        <div class="flex h-16 items-center justify-between gap-3 ps-3 pe-2 sm:ps-4">
            <div class="flex min-w-0 items-center gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="focus-ring flex shrink-0 items-center gap-2 rounded-full" aria-label="{{ config('app.name') }} home">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-ink dark:bg-ink-dark">
                        <x-application-logo class="h-5 w-5 fill-current text-brand-500" />
                    </span>
                    <span class="hidden text-headline tracking-tight text-ink dark:text-ink-dark sm:inline">{{ config('app.name') }}</span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden items-center gap-1 lg:flex">
                    <x-nav-link :href="route('recipes.index')" :active="request()->routeIs('recipes.index')">
                        {{ __('Browse') }}
                    </x-nav-link>
                    @auth
                        <x-nav-link :href="route('planner.index')" :active="request()->routeIs('planner.*')">
                            {{ __('Meal Planner') }}
                        </x-nav-link>
                        <x-nav-link :href="route('shopping-list.index')" :active="request()->routeIs('shopping-list.*')">
                            {{ __('Shopping List') }}
                        </x-nav-link>
                        <x-nav-link :href="route('favorites.index')" :active="request()->routeIs('favorites.index')">
                            {{ __('Favorites') }}
                        </x-nav-link>
                        <x-nav-link :href="route('recipes.mine')" :active="request()->routeIs('recipes.mine')">
                            {{ __('My Recipes') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <div class="flex items-center gap-2">
                <!-- Light / dark switch: always visible, on phones too -->
                <x-theme-toggle />

                <div class="hidden items-center gap-2 lg:flex">
                    @auth
                        <a href="{{ route('recipes.create') }}" class="btn-primary">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                            {{ __('New Recipe') }}
                        </a>

                        <!-- Settings Dropdown -->
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="focus-ring inline-flex items-center gap-2 rounded-full py-1 ps-1 pe-3 text-callout font-medium text-ink transition duration-250 ease-apple hover:bg-black/5 dark:text-ink-dark dark:hover:bg-white/10"
                                        aria-label="{{ __('Account menu for :name', ['name' => Auth::user()->name]) }}">
                                    <x-avatar :user="Auth::user()" size="h-9 w-9 text-xs" />
                                    <span class="max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                                    <svg class="h-4 w-4 text-ink-tertiary dark:text-ink-dark-tertiary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('cooks.show', Auth::user())">
                                    {{ __('My public profile') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Account settings') }}
                                </x-dropdown-link>
                                @if (Auth::user()->isAdmin())
                                    <x-dropdown-link :href="route('admin.dashboard')">
                                        {{ __('Admin panel') }}
                                    </x-dropdown-link>
                                @endif

                                <!-- Authentication -->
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

                <!-- Hamburger -->
                <button @click="open = ! open" :aria-expanded="open.toString()" aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('Menu') }}"
                        class="icon-btn bg-ink text-white dark:bg-ink-dark dark:text-ink lg:hidden">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu: items already reachable from the bottom tab
         bar (Home, Browse, Planner, Shopping, Profile) aren't repeated here. -->
    <div id="mobile-menu" x-cloak x-show="open"
         x-transition:enter="transition ease-apple duration-250" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-apple duration-250" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="glass mx-auto mt-2 max-w-7xl overflow-hidden rounded-sheet shadow-float lg:hidden">
        @auth
            <div class="space-y-1 p-2">
                <x-responsive-nav-link :href="route('favorites.index')" :active="request()->routeIs('favorites.index')">
                    {{ __('Favorites') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('recipes.mine')" :active="request()->routeIs('recipes.mine')">
                    {{ __('My Recipes') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('recipes.create')" :active="request()->routeIs('recipes.create')">
                    {{ __('New Recipe') }}
                </x-responsive-nav-link>
            </div>

            <!-- Responsive Settings Options -->
            <div class="border-t border-hairline p-2 dark:border-hairline-dark">
                <div class="flex items-center gap-3 px-3 py-2">
                    <x-avatar :user="Auth::user()" />
                    <div class="min-w-0">
                        <div class="truncate text-body font-medium text-ink dark:text-ink-dark">{{ Auth::user()->name }}</div>
                        <div class="truncate text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('cooks.show', Auth::user())">
                        {{ __('My public profile') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Account settings') }}
                    </x-responsive-nav-link>
                    @if (Auth::user()->isAdmin())
                        <x-responsive-nav-link :href="route('admin.dashboard')">
                            {{ __('Admin panel') }}
                        </x-responsive-nav-link>
                    @endif

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                @click.prevent="$el.closest('form').submit()">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="space-y-1 p-2">
                <x-responsive-nav-link :href="route('login')">{{ __('Log in') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">{{ __('Sign up') }}</x-responsive-nav-link>
            </div>
        @endauth
    </div>
</nav>
