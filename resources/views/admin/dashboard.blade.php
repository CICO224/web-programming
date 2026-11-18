<x-admin-layout title="Dashboard">
    {{-- Totals --}}
    <dl class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($totals as $label => $value)
            <div @class(['p-5', 'panel-dark' => $loop->first, 'card' => ! $loop->first])>
                <div class="flex items-start justify-between gap-3">
                    <dt @class(['text-callout font-medium', 'text-white/70' => $loop->first, 'text-ink-secondary dark:text-ink-dark-secondary' => ! $loop->first])>{{ $label }}</dt>
                    <span @class(['flex h-9 w-9 shrink-0 items-center justify-center rounded-full', 'bg-white text-ink' => $loop->first, 'bg-ink text-white dark:bg-ink-dark dark:text-ink' => ! $loop->first]) aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
                    </span>
                </div>
                <dd @class(['mt-4 text-large-title tracking-tight', 'text-white' => $loop->first, 'text-ink dark:text-ink-dark' => ! $loop->first])>{{ number_format($value) }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Charts --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="card min-w-0 p-5 sm:p-6">
            <h2 class="text-headline text-ink dark:text-ink-dark">Recipes per category</h2>
            <div class="mt-4 h-64">
                <canvas role="img" aria-label="Bar chart of recipes per category" data-chart='@json($charts['categories'])'></canvas>
            </div>
            {{-- The same numbers as text, for screen readers and printing. --}}
            <p class="sr-only">{{ $categories->map(fn ($c) => "{$c->name}: {$c->recipes_count}")->join(', ') }}</p>
        </section>

        <section class="card min-w-0 p-5 sm:p-6">
            <h2 class="text-headline text-ink dark:text-ink-dark">New users and recipes per week</h2>
            <div class="mt-4 h-64">
                <canvas role="img" aria-label="Line chart of new users and recipes over the last 8 weeks" data-chart='@json($charts['activity'])'></canvas>
            </div>
        </section>
    </div>

    {{-- Lists --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="panel-dark min-w-0 p-5 sm:p-6">
            <h2 class="text-headline text-white">Top rated recipes</h2>
            <ol class="mt-3 divide-y divide-white/10">
                @forelse ($topRecipes as $recipe)
                    <li class="flex items-center justify-between gap-4 py-3 text-callout">
                        <a href="{{ route('recipes.show', $recipe) }}" class="focus-ring min-w-0 truncate rounded-control font-medium text-white hover:text-white/70">{{ $loop->iteration }}. {{ $recipe->title }}</a>
                        <span class="shrink-0 text-white/80"><span class="text-brand-400">★</span> {{ number_format($recipe->reviews_avg_rating, 1) }} <span class="text-white/50">({{ $recipe->reviews_count }})</span></span>
                    </li>
                @empty
                    <li class="py-3 text-callout text-white/60">No reviews yet.</li>
                @endforelse
            </ol>
        </section>

        <section class="card min-w-0 p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-headline text-ink dark:text-ink-dark">Latest reviews</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-link text-callout">All reviews →</a>
            </div>
            <ul class="mt-3 divide-y divide-hairline dark:divide-hairline-dark">
                @forelse ($latestReviews as $review)
                    <li class="py-3 text-callout">
                        <div class="flex justify-between gap-4">
                            <span class="min-w-0"><span class="font-medium text-ink dark:text-ink-dark">{{ $review->user->name }}</span> <span class="text-ink-secondary dark:text-ink-dark-secondary">on</span>
                                <a href="{{ route('recipes.show', $review->recipe) }}" class="text-link">{{ $review->recipe->title }}</a></span>
                            <span class="shrink-0 text-brand-600 dark:text-brand-400">{{ str_repeat('★', $review->rating) }}<span class="text-ink-tertiary/40 dark:text-ink-dark-tertiary/60">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                        </div>
                        @if ($review->comment)
                            <p class="mt-0.5 truncate text-ink-secondary dark:text-ink-dark-secondary">{{ $review->comment }}</p>
                        @endif
                    </li>
                @empty
                    <li class="py-3 text-callout text-ink-secondary dark:text-ink-dark-secondary">No reviews yet.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-admin-layout>
