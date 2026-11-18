<x-app-layout>
    <x-slot name="title">Edit {{ $recipe->title }}</x-slot>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit recipe</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @include('recipes.partials.form', ['action' => route('recipes.update', $recipe)])

            <section class="rounded-xl border border-red-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-red-700">Delete this recipe</h3>
                <p class="mt-1 text-sm text-gray-600">It will also be removed from everyone's favorites and meal plans. This can't be undone.</p>
                <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" class="mt-4"
                      @submit="if (!confirm('Delete this recipe for good?')) $event.preventDefault()">
                    @csrf
                    @method('DELETE')
                    <x-danger-button>Delete recipe</x-danger-button>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
