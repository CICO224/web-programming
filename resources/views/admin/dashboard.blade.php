<x-admin-layout title="Dashboard">
    {{-- Stat cards --}}
    <dl class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($stats as $label => $value)
            @php
                $heading = Str::contains($label, ['_', '-']) || $label === strtolower($label)
                    ? Str::headline($label)
                    : $label;
            @endphp
            <div @class(['p-5', 'panel-dark' => $loop->first, 'card' => ! $loop->first])>
                <dt @class(['flex items-start justify-between gap-3 text-callout font-medium', 'text-white/70' => $loop->first, 'text-ink-secondary dark:text-ink-dark-secondary' => ! $loop->first])>
                    {{ $heading }}
                    <span @class(['flex h-9 w-9 shrink-0 items-center justify-center rounded-full', 'bg-white text-ink' => $loop->first, 'bg-ink text-white dark:bg-ink-dark dark:text-ink' => ! $loop->first]) aria-hidden="true">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
                    </span>
                </dt>
                <dd @class(['mt-4 text-large-title tracking-tight', 'text-white' => $loop->first, 'text-ink dark:text-ink-dark' => ! $loop->first])>{{ number_format($value) }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Latest lists --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="card min-w-0 p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-headline text-ink dark:text-ink-dark">Latest recipes</h2>
                <a href="{{ route('admin.recipes.index') }}" class="text-link text-callout">All recipes &rarr;</a>
            </div>
            <ul class="mt-3 divide-y divide-hairline dark:divide-hairline-dark">
                @forelse ($latestRecipes as $recipe)
                    <li class="flex items-center justify-between gap-4 py-3 text-callout">
                        <div class="min-w-0">
                            <a href="{{ route('recipes.show', $recipe) }}" class="focus-ring block truncate rounded-control font-medium text-ink hover:text-brand-700 dark:text-ink-dark dark:hover:text-brand-400">
                                {{ $recipe->title }}
                            </a>
                            <p class="truncate text-footnote text-ink-secondary dark:text-ink-dark-secondary">
                                @if ($recipe->user) by {{ $recipe->user->name }} · @endif{{ $recipe->created_at->diffForHumans() }}
                            </p>
                        </div>
                        @if ($recipe->category)
                            <span class="badge shrink-0">{{ $recipe->category->name }}</span>
                        @endif
                    </li>
                @empty
                    <li class="py-3 text-callout text-ink-secondary dark:text-ink-dark-secondary">No recipes yet.</li>
                @endforelse
            </ul>
        </section>

        <section class="card min-w-0 p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-headline text-ink dark:text-ink-dark">Latest reviews</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-link text-callout">All reviews &rarr;</a>
            </div>
            <ul class="mt-3 divide-y divide-hairline dark:divide-hairline-dark">
                @forelse ($latestReviews as $review)
                    <li class="py-3 text-callout">
                        <div class="flex justify-between gap-4">
                            <span class="min-w-0">
                                <span class="font-medium text-ink dark:text-ink-dark">{{ $review->user->name }}</span>
                                <span class="text-ink-secondary dark:text-ink-dark-secondary">on</span>
                                <a href="{{ route('recipes.show', $review->recipe) }}" class="text-link">{{ $review->recipe->title }}</a>
                            </span>
                            <span class="shrink-0 text-brand-700 dark:text-brand-400" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}<span class="text-ink-tertiary/40 dark:text-ink-dark-tertiary/60">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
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
