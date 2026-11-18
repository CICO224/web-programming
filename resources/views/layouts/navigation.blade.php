<nav x-data="{ open: false }" class="sticky top-0 z-30 border-b border-hairline bg-surface-card/70 backdrop-blur-xl dark:border-hairline-dark dark:bg-surface-page-dark/70 print:hidden">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="focus-ring shrink-0 flex items-center gap-2 rounded-control">
                    <x-application-logo class="block h-9 w-auto fill-current text-brand-600" />
                    <span class="text-headline text-ink dark:text-ink-dark">{{ config('app.name') }}</span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 lg:-my-px lg:ms-10 lg:flex">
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

            <div class="flex items-center gap-3 lg:ms-6">
                <!-- Light / dark switch: always visible, on phones too -->
                <x-theme-toggle />

            <div class="hidden lg:flex lg:items-center lg:gap-4">
                @auth
                    <a href="{{ route('recipes.create') }}"
                       class="focus-ring inline-flex items-center gap-1 rounded-full bg-brand-600 px-4 py-2 text-callout font-semibold text-white shadow-card transition duration-250 ease-apple hover:bg-brand-700 active:scale-97">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                        {{ __('New Recipe') }}
                    </a>

                    <!-- Settings Dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="focus-ring inline-flex items-center rounded-control px-3 py-2 text-callout font-medium text-ink-secondary transition duration-250 ease-apple hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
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
                    <a href="{{ route('login') }}" class="focus-ring rounded-control px-2 py-1 text-callout font-medium text-ink-secondary hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="focus-ring rounded-full bg-brand-600 px-4 py-2 text-callout font-semibold text-white shadow-card transition duration-250 ease-apple hover:bg-brand-700 active:scale-97">{{ __('Sign up') }}</a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" :aria-expanded="open" aria-label="Menu" class="focus-ring inline-flex items-center justify-center rounded-control p-2 text-ink-tertiary transition duration-250 ease-apple hover:bg-black/5 hover:text-ink-secondary dark:text-ink-dark-tertiary dark:hover:bg-white/10">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu: items already reachable from the bottom tab
         bar (Home, Browse, Planner, Shopping, Profile) aren't repeated here. -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-hairline dark:border-hairline-dark lg:hidden">
        @auth
            <div class="pt-2 pb-3 space-y-1">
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
            <div class="pt-4 pb-1 border-t border-hairline dark:border-hairline-dark">
                <div class="px-4">
                    <div class="text-body font-medium text-ink dark:text-ink-dark">{{ Auth::user()->name }}</div>
                    <div class="text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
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
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('login')">{{ __('Log in') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">{{ __('Sign up') }}</x-responsive-nav-link>
            </div>
        @endauth
    </div>
</nav>
