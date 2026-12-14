<x-admin-layout title="Dashboard">
    {{-- Stat cards --}}
    <dl class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($stats as $label => $value)
            @php
                $heading = Str::contains($label, ['_', '-']) || $label === strtolower($label)
                    ? Str::headline($label)
                    : $label;
            @endphp
            <div class="card p-5">
                <dt class="text-footnote font-medium text-ink-secondary dark:text-ink-dark-secondary">
                    {{ $heading }}
                </dt>
                <dd class="mt-2 text-large-title font-semibold tracking-tight text-ink dark:text-ink-dark">
                    {{ number_format($value) }}
                </dd>
            </div>
        @endforeach
    </dl>

    {{-- Latest lists --}}
    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="min-w-0">
            <div class="mb-2 flex items-center justify-between gap-3 px-1">
                <h2 class="section-title">Latest recipes</h2>
                <a href="{{ route('admin.recipes.index') }}" class="text-link text-footnote">All recipes &rarr;</a>
            </div>
            <ul class="group-inset">
                @forelse ($latestRecipes as $recipe)
                    <li class="group-row justify-between gap-4">
                        <div class="min-w-0">
                            <a href="{{ route('recipes.show', $recipe) }}" class="focus-ring block truncate rounded-control text-callout font-medium text-ink hover:text-brand-600 dark:text-ink-dark dark:hover:text-brand-400">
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
                    <li class="group-row text-callout text-ink-secondary dark:text-ink-dark-secondary">No recipes yet.</li>
                @endforelse
            </ul>
        </section>

        <section class="min-w-0">
            <div class="mb-2 flex items-center justify-between gap-3 px-1">
                <h2 class="section-title">Latest reviews</h2>
                <a href="{{ route('admin.reviews.index') }}" class="text-link text-footnote">All reviews &rarr;</a>
            </div>
            <ul class="group-inset">
                @forelse ($latestReviews as $review)
                    <li class="group-row flex-col items-stretch gap-1">
                        <div class="flex justify-between gap-4 text-callout">
                            <span class="min-w-0">
                                <span class="font-medium text-ink dark:text-ink-dark">{{ $review->user->name }}</span>
                                <span class="text-ink-secondary dark:text-ink-dark-secondary">on</span>
                                <a href="{{ route('recipes.show', $review->recipe) }}" class="text-link">{{ $review->recipe->title }}</a>
                            </span>
                            <span class="inline-flex shrink-0 items-center text-brand-600 dark:text-brand-400" role="img" aria-label="{{ $review->rating }} out of 5 stars">@for ($i = 1; $i <= 5; $i++)<x-icon name="star" :solid="$i <= $review->rating" @class(['h-4 w-4', 'opacity-30' => $i > $review->rating]) />@endfor</span>
                        </div>
                        @if ($review->comment)
                            <p class="truncate text-footnote text-ink-secondary dark:text-ink-dark-secondary">{{ $review->comment }}</p>
                        @endif
                    </li>
                @empty
                    <li class="group-row text-callout text-ink-secondary dark:text-ink-dark-secondary">No reviews yet.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-admin-layout>
