<footer class="mt-12 border-t border-gray-200 bg-white print:hidden">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 px-4 py-8 text-sm text-gray-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-gray-700">
            <x-application-logo class="h-6 w-6 fill-current text-brand-600" />
            {{ config('app.name') }}
        </a>
        <nav class="flex flex-wrap gap-x-6 gap-y-2" aria-label="Footer">
            <a href="{{ route('recipes.index') }}" class="hover:text-gray-900">Browse recipes</a>
            <a href="{{ route('what-can-i-cook') }}" class="hover:text-gray-900">What can I cook?</a>
            @auth
                <a href="{{ route('planner.index') }}" class="hover:text-gray-900">Meal planner</a>
                <a href="{{ route('shopping-list.index') }}" class="hover:text-gray-900">Shopping list</a>
            @else
                <a href="{{ route('register') }}" class="hover:text-gray-900">Create an account</a>
            @endauth
        </nav>
        <p>&copy; {{ now()->year }} {{ config('app.name') }} · COMP6821 Web Programming project</p>
    </div>
</footer>
