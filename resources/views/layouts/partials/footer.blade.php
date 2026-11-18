<footer class="mt-16 border-t border-hairline dark:border-hairline-dark print:hidden">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 px-4 py-8 text-footnote text-ink-tertiary sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8 dark:text-ink-dark-tertiary">
        <a href="{{ route('home') }}" class="focus-ring flex items-center gap-2 rounded-control text-callout font-semibold text-ink-secondary dark:text-ink-dark-secondary">
            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-ink dark:bg-ink-dark"><x-application-logo class="h-4 w-4 fill-current text-brand-500" /></span>
            {{ config('app.name') }}
        </a>
        <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="Footer">
            <a href="{{ route('recipes.index') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">Browse recipes</a>
            <a href="{{ route('what-can-i-cook') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">What can I cook?</a>
            @auth
                <a href="{{ route('planner.index') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">Meal planner</a>
                <a href="{{ route('shopping-list.index') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">Shopping list</a>
            @else
                <a href="{{ route('register') }}" class="focus-ring rounded-control hover:text-ink dark:hover:text-ink-dark">Create an account</a>
            @endauth
        </nav>
        <p>&copy; {{ now()->year }} {{ config('app.name') }} · COMP6821 Web Programming project</p>
    </div>
</footer>
