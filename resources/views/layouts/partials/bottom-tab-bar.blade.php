{{-- Mobile-only bottom tab bar: the primary nav links already shown on
     desktop (lg:) collapse into this on small screens instead of a menu. --}}
@php
    $tabs = [
        ['route' => 'home', 'active' => request()->routeIs('home'), 'label' => 'Home', 'icon' => 'home'],
        ['route' => 'recipes.index', 'active' => request()->routeIs('recipes.*') && ! request()->routeIs('recipes.mine'), 'label' => 'Browse', 'icon' => 'browse'],
    ];

    // Planner and Shopping need an account; guests would just bounce to login.
    if (auth()->check()) {
        $tabs[] = ['route' => 'planner.index', 'active' => request()->routeIs('planner.*'), 'label' => 'Planner', 'icon' => 'planner'];
        $tabs[] = ['route' => 'shopping-list.index', 'active' => request()->routeIs('shopping-list.*'), 'label' => 'Shopping', 'icon' => 'shopping'];
        $tabs[] = ['route' => 'profile.edit', 'active' => request()->routeIs('profile.edit'), 'label' => 'Profile', 'icon' => 'profile'];
    } else {
        $tabs[] = ['route' => 'login', 'active' => request()->routeIs('login'), 'label' => 'Log in', 'icon' => 'profile'];
    }
@endphp

<nav aria-label="Primary" class="fixed inset-x-0 bottom-0 z-30 px-3 pb-[max(.75rem,env(safe-area-inset-bottom))] print:hidden lg:hidden">
    <div class="glass mx-auto flex max-w-md justify-between gap-1 rounded-full p-1.5 shadow-float">
        @foreach ($tabs as $tab)
            <a href="{{ route($tab['route']) }}"
               @if ($tab['active']) aria-current="page" @endif
               class="focus-ring flex min-h-[48px] min-w-[44px] flex-1 flex-col items-center justify-center gap-0.5 rounded-full py-1 text-[11px] font-medium transition duration-250 ease-apple {{ $tab['active'] ? 'bg-ink text-white dark:bg-ink-dark dark:text-ink' : 'text-ink-secondary hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark' }}">
                @switch($tab['icon'])
                    @case('home')
                        <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V20a.75.75 0 0 0 .75.75H9.5a.75.75 0 0 0 .75-.75v-4.25a.75.75 0 0 1 .75-.75h2a.75.75 0 0 1 .75.75V20a.75.75 0 0 0 .75.75h3.5a.75.75 0 0 0 .75-.75V9.75" /></svg>
                        @break
                    @case('browse')
                        <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" /></svg>
                        @break
                    @case('planner')
                        <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M4.5 5.25h15a.75.75 0 0 1 .75.75v13.5a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V6a.75.75 0 0 1 .75-.75Z" /></svg>
                        @break
                    @case('shopping')
                        <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.436M7.5 14.25h9.085c.75 0 1.4-.504 1.598-1.228l1.615-5.922A.75.75 0 0 0 19.085 6H5.106M7.5 14.25 5.106 6M7.5 14.25l-1.144 4.064A1.125 1.125 0 0 0 7.44 19.5h9.86M17.25 19.5a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Zm-9 0a.75.75 0 1 0 0 1.5.75.75 0 0 0 0-1.5Z" /></svg>
                        @break
                    @case('profile')
                        <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                        @break
                @endswitch
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</nav>
