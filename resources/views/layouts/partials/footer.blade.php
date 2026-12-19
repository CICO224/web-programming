<footer class="mt-4 hidden border-t border-hairline dark:border-hairline-dark lg:block print:hidden">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 px-4 py-8 text-footnote text-ink-tertiary sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8 dark:text-ink-dark-tertiary">
        <a href="{{ route('home') }}" class="focus-ring flex items-center gap-2 rounded-control text-callout font-semibold text-ink-secondary dark:text-ink-dark-secondary">
            <x-app-icon class="h-7 w-7 rounded-[8px]" />
            {{ config('app.name') }}
        </a>
        <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="{{ __('Footer') }}">
            <a href="{{ route('recipes.index') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">{{ __('Discover recipes') }}</a>
            @auth
                <a href="{{ route('planner.index') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">{{ __('Meal planner') }}</a>
                <a href="{{ route('shopping-list.index') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">{{ __('Shopping list') }}</a>
            @else
                <a href="{{ route('register') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">{{ __('Create an account') }}</a>
            @endauth
        </nav>
        <p>&copy; {{ now()->year }} {{ config('app.name') }} · {{ __('COMP6821 Web Programming project') }}</p>
    </div>
</footer>
