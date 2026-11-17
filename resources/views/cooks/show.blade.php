<x-app-layout>
    <x-slot name="title">{{ $user->name }}</x-slot>

    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-10 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                <x-avatar :user="$user" size="h-24 w-24 text-3xl" />
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500">Cooking on MealMate since {{ $user->created_at->format('F Y') }}</p>
                    @if ($user->bio)
                        <p class="mt-3 max-w-2xl text-gray-700">{{ $user->bio }}</p>
                    @endif
                </div>
                @if (auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}"
                       class="self-start rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">Edit profile</a>
                @endif
            </div>

            <dl class="mt-8 grid max-w-md grid-cols-3 gap-4 text-center">
                <div class="rounded-lg bg-gray-50 p-3">
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Recipes</dt>
                    <dd class="mt-1 text-xl font-bold text-gray-900">{{ $stats['recipes'] }}</dd>
                </div>
                <div class="rounded-lg bg-gray-50 p-3">
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Avg rating</dt>
                    <dd class="mt-1 text-xl font-bold text-gray-900">{{ $stats['avgRating'] ? number_format($stats['avgRating'], 1).' ★' : '–' }}</dd>
                </div>
                <div class="rounded-lg bg-gray-50 p-3">
                    <dt class="text-xs uppercase tracking-wide text-gray-500">Reviews written</dt>
                    <dd class="mt-1 text-xl font-bold text-gray-900">{{ $stats['reviews'] }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-gray-900">Recipes by {{ $user->name }}</h2>
            @if ($recipes->isEmpty())
                <p class="mt-4 text-gray-600">No recipes shared yet.</p>
            @else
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
