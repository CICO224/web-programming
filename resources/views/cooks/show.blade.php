<x-app-layout>
    <x-slot name="title">{{ $user->name }}</x-slot>

    <div class="max-w-7xl mx-auto px-4 pt-6 sm:px-6 lg:px-8">
        {{-- Profile: black wave panel, stays dark in both themes. --}}
        <section class="panel-dark px-6 py-10 sm:px-12 sm:py-14" aria-labelledby="cook-heading">
            <x-wave-art :sphere="false" class="opacity-70" />

            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                <x-avatar :user="$user" size="h-20 w-20 text-2xl" class="ring-2 ring-white/20" />

                <div class="min-w-0 flex-1">
                    <p class="text-footnote font-semibold uppercase tracking-[.18em] text-white/60">Cook</p>
                    <h1 id="cook-heading" class="mt-2 text-large-title tracking-tight text-white">{{ $user->name }}</h1>
                    <p class="mt-1 text-callout text-white/60">Cooking on MealMate since {{ $user->created_at->format('F Y') }}</p>
                    @if ($user->bio)
                        <p class="mt-3 max-w-2xl text-body text-white/70">{{ $user->bio }}</p>
                    @endif

                    <dl class="mt-6 flex flex-wrap gap-2">
                        <div class="inline-flex items-baseline gap-2 rounded-full bg-white/10 px-4 py-2 ring-1 ring-inset ring-white/10">
                            <dt class="text-footnote text-white/60">Recipes</dt>
                            <dd class="text-callout font-semibold text-white">{{ $stats['recipes'] }}</dd>
                        </div>
                        <div class="inline-flex items-baseline gap-2 rounded-full bg-white/10 px-4 py-2 ring-1 ring-inset ring-white/10">
                            <dt class="text-footnote text-white/60">Avg rating</dt>
                            <dd class="text-callout font-semibold text-white">{{ $stats['avgRating'] ? number_format($stats['avgRating'], 1).' ★' : '–' }}</dd>
                        </div>
                        <div class="inline-flex items-baseline gap-2 rounded-full bg-white/10 px-4 py-2 ring-1 ring-inset ring-white/10">
                            <dt class="text-footnote text-white/60">Reviews written</dt>
                            <dd class="text-callout font-semibold text-white">{{ $stats['reviews'] }}</dd>
                        </div>
                    </dl>
                </div>

                @if (auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}" class="btn-ghost-light self-start">Edit profile</a>
                @endif
            </div>
        </section>

        {{-- Their recipes --}}
        <section class="mt-12" aria-labelledby="cook-recipes-heading">
            <p class="eyebrow">Recipes</p>
            <h2 id="cook-recipes-heading" class="section-title mt-1">Recipes by {{ $user->name }}</h2>

            @if ($recipes->isEmpty())
                <div class="glass mt-6 rounded-sheet px-6 py-12 text-center">
                    <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">No recipes shared yet.</p>
                </div>
            @else
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($recipes as $recipe)
                        <x-recipe-card :recipe="$recipe" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $recipes->links('partials.pagination') }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
