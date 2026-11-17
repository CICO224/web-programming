<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 print:hidden">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="shrink-0 flex items-center gap-2">
                    <x-application-logo class="block h-9 w-auto fill-current text-brand-600" />
                    <span class="text-lg font-bold text-gray-900">{{ config('app.name') }}</span>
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

            <div class="hidden lg:flex lg:items-center lg:gap-4 lg:ms-6">
                @auth
                    <a href="{{ route('recipes.create') }}"
                       class="inline-flex items-center gap-1 rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/></svg>
                        {{ __('New Recipe') }}
                    </a>

                    <!-- Settings Dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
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
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-brand-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">{{ __('Sign up') }}</a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" aria-label="Menu" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden">
        @auth
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('recipes.index')" :active="request()->routeIs('recipes.index')">
                    {{ __('Browse') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('planner.index')" :active="request()->routeIs('planner.*')">
                    {{ __('Meal Planner') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('shopping-list.index')" :active="request()->routeIs('shopping-list.*')">
                    {{ __('Shopping List') }}
                </x-responsive-nav-link>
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
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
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
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('recipes.index')" :active="request()->routeIs('recipes.index')">{{ __('Browse') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('login')">{{ __('Log in') }}</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')">{{ __('Sign up') }}</x-responsive-nav-link>
            </div>
        @endauth
    </div>
</nav>
