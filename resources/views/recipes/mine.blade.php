<x-app-layout>
    <x-slot name="title">My recipes</x-slot>

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My recipes</h2>
            <a href="{{ route('recipes.create') }}"
               class="rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">+ New recipe</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($recipes->isEmpty())
                <div class="rounded-xl border-2 border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <h3 class="text-lg font-semibold text-gray-900">You haven't shared any recipes yet</h3>
                    <p class="mt-2 text-sm text-gray-600">Post your first one and other cooks can rate it and add it to their meal plans.</p>
                    <a href="{{ route('recipes.create') }}"
                       class="mt-6 inline-flex rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Share a recipe</a>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe">
                            <a href="{{ route('recipes.edit', $recipe) }}"
                               class="rounded-md px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}"
                                  @submit="if (!confirm(@js('Delete "'.$recipe->title.'" for good?'))) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                            </form>
                        </x-recipe-card>
                    @endforeach
                </div>

                <div class="mt-8">{{ $recipes->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
