<x-app-layout>
    <x-slot name="title">My favorites</x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My favorites</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($recipes->isEmpty())
                <div class="rounded-xl border-2 border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <h3 class="text-lg font-semibold text-gray-900">No favorites yet</h3>
                    <p class="mt-2 text-sm text-gray-600">Tap the ♡ on any recipe to save it here.</p>
                    <a href="{{ route('recipes.index') }}"
                       class="mt-6 inline-flex rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Browse recipes</a>
                </div>
            @else
                <p class="text-sm text-gray-600">
                    {{ $recipes->total() }} saved {{ Str::plural('recipe', $recipes->total()) }}.
                    Tap the heart again to remove one. It disappears from this list next time you open it.
                </p>
                <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>

                <div class="mt-8">{{ $recipes->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
