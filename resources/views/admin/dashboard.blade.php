<x-admin-layout title="Dashboard">
    {{-- Totals --}}
    <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($totals as $label => $value)
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <dt class="text-sm font-medium text-gray-500">{{ $label }}</dt>
                <dd class="mt-1 text-3xl font-bold text-gray-900">{{ number_format($value) }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Charts --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            <h3 class="font-semibold text-gray-900">Recipes per category</h3>
            <div class="mt-4 h-64">
                <canvas role="img" aria-label="Bar chart of recipes per category" data-chart='@json($charts['categories'])'></canvas>
            </div>
            {{-- The same numbers as text, for screen readers and printing. --}}
            <p class="sr-only">{{ $categories->map(fn ($c) => "{$c->name}: {$c->recipes_count}")->join(', ') }}</p>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            <h3 class="font-semibold text-gray-900">New users and recipes per week</h3>
            <div class="mt-4 h-64">
                <canvas role="img" aria-label="Line chart of new users and recipes over the last 8 weeks" data-chart='@json($charts['activity'])'></canvas>
            </div>
        </section>
    </div>

    {{-- Lists --}}
    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            <h3 class="font-semibold text-gray-900">Top rated recipes</h3>
            <ol class="mt-3 divide-y divide-gray-100">
                @forelse ($topRecipes as $recipe)
                    <li class="flex items-center justify-between gap-4 py-2.5 text-sm">
                        <a href="{{ route('recipes.show', $recipe) }}" class="font-medium text-gray-900 hover:text-brand-700">{{ $loop->iteration }}. {{ $recipe->title }}</a>
                        <span class="shrink-0 text-gray-600">★ {{ number_format($recipe->reviews_avg_rating, 1) }} <span class="text-gray-400">({{ $recipe->reviews_count }})</span></span>
                    </li>
                @empty
                    <li class="py-2.5 text-sm text-gray-500">No reviews yet.</li>
                @endforelse
            </ol>
        </section>

        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">Latest reviews</h3>
                <a href="{{ route('admin.reviews.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-800">All reviews →</a>
            </div>
            <ul class="mt-3 divide-y divide-gray-100">
                @forelse ($latestReviews as $review)
                    <li class="py-2.5 text-sm">
                        <div class="flex justify-between gap-4">
                            <span><span class="font-medium text-gray-900">{{ $review->user->name }}</span> on
                                <a href="{{ route('recipes.show', $review->recipe) }}" class="text-brand-700 hover:text-brand-800">{{ $review->recipe->title }}</a></span>
                            <span class="shrink-0 text-amber-500">{{ str_repeat('★', $review->rating) }}<span class="text-gray-300">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                        </div>
                        @if ($review->comment)
                            <p class="mt-0.5 truncate text-gray-600">{{ $review->comment }}</p>
                        @endif
                    </li>
                @empty
                    <li class="py-2.5 text-sm text-gray-500">No reviews yet.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-admin-layout>
