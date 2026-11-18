{{-- Reviews section of the recipe page: summary, form, and the list. --}}
@php
    $starPath = 'M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 0 0 .95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 0 0-.36 1.12l1.07 3.3c.3.91-.76 1.67-1.54 1.1l-2.8-2.03a1 1 0 0 0-1.18 0l-2.8 2.03c-.78.57-1.84-.19-1.54-1.1l1.07-3.3a1 1 0 0 0-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 0 0 .95-.69l1.07-3.29Z';
@endphp

<section id="reviews" class="mt-16 scroll-mt-28 lg:mt-20" aria-labelledby="reviews-heading">
    <p class="eyebrow">What cooks say</p>
    <h2 id="reviews-heading" class="section-title mt-1">Reviews</h2>

    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start lg:gap-8">
        {{-- Summary + form --}}
        <div class="min-w-0 space-y-4 lg:col-span-5 xl:col-span-4">
            <div class="card p-5 sm:p-6">
                @if ($recipe->reviews_count > 0)
                    <div class="flex items-center gap-4">
                        <span class="text-[3.5rem] font-semibold leading-none tracking-tight text-ink dark:text-ink-dark">{{ number_format($recipe->reviews_avg_rating, 1) }}</span>
                        <div>
                            <x-star-rating :rating="$recipe->reviews_avg_rating" :count="$recipe->reviews_count" />
                            <p class="mt-1 text-footnote text-ink-tertiary dark:text-ink-dark-tertiary">out of 5</p>
                        </div>
                    </div>
                    <dl class="mt-5 space-y-2" x-data>
                        @foreach ($ratingBreakdown as $stars => $count)
                            <div class="flex items-center gap-3 text-footnote">
                                <dt class="w-12 shrink-0 text-ink-secondary dark:text-ink-dark-secondary">{{ $stars }} star</dt>
                                <dd class="flex flex-1 items-center gap-3">
                                    <span class="h-1.5 flex-1 overflow-hidden rounded-full bg-black/[.06] dark:bg-white/10" aria-hidden="true">
                                        <span class="block h-full w-0 rounded-full bg-ink dark:bg-ink-dark"
                                              :style="{ width: '{{ round($count / $recipe->reviews_count * 100) }}%' }"></span>
                                    </span>
                                    <span class="w-6 text-right tabular-nums text-ink-secondary dark:text-ink-dark-secondary">{{ $count }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">No reviews yet. Tried it? Be the first to say how it went.</p>
                @endif
            </div>

            @auth
                @can('review', $recipe)
                    <form method="POST" action="{{ route('reviews.store', $recipe) }}"
                          class="card p-5 sm:p-6"
                          x-data="{ rating: {{ (int) old('rating', $myReview?->rating ?? 0) }}, hover: 0 }">
                        @csrf
                        <h3 class="text-headline text-ink dark:text-ink-dark">{{ $myReview ? 'Your review' : 'Leave a review' }}</h3>

                        {{-- Star picker: real radio buttons, styled as stars. --}}
                        <fieldset class="mt-3 min-w-0">
                            <legend class="sr-only">Your rating</legend>
                            <div class="-ml-1.5 flex" @mouseleave="hover = 0">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer p-1.5" @mouseenter="hover = {{ $i }}">
                                        <input type="radio" name="rating" value="{{ $i }}" x-model.number="rating" class="peer sr-only"
                                               @checked((int) old('rating', $myReview?->rating) === $i)>
                                        <svg class="h-8 w-8 rounded-control transition duration-250 ease-apple peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500"
                                             :class="(hover || rating) >= {{ $i }} ? 'text-brand-500' : 'text-black/15 dark:text-white/20'"
                                             viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="{{ $starPath }}"/>
                                        </svg>
                                        <span class="sr-only">{{ $i }} {{ Str::plural('star', $i) }}</span>
                                    </label>
                                @endfor
                            </div>
                        </fieldset>
                        <x-input-error :messages="$errors->get('rating')" class="mt-2" />

                        <label for="comment" class="field-label mt-4">Comment (optional)</label>
                        <textarea id="comment" name="comment" rows="3" maxlength="1000"
                                  placeholder="How did it turn out? Any tips?"
                                  class="field">{{ old('comment', $myReview?->comment) }}</textarea>
                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />

                        <button type="submit" class="btn-ink mt-4">
                            {{ $myReview ? 'Update review' : 'Post review' }}
                        </button>
                    </form>
                @else
                    <p class="glass rounded-card p-4 text-callout text-ink-secondary dark:text-ink-dark-secondary">This is your recipe, so you can't review it. Reviews from other cooks will appear here.</p>
                @endcan
            @else
                <p class="glass rounded-card p-4 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    <a href="{{ route('login') }}" class="text-link">Log in</a> to rate this recipe.
                </p>
            @endauth
        </div>

        {{-- Review list --}}
        <div class="min-w-0 space-y-4 lg:col-span-7 xl:col-span-8">
            @forelse ($recipe->reviews as $review)
                <article class="card p-5 sm:p-6">
                    <div class="flex items-start gap-3">
                        <a href="{{ route('cooks.show', $review->user) }}" class="focus-ring shrink-0 rounded-full" tabindex="-1" aria-hidden="true"><x-avatar :user="$review->user" size="h-11 w-11 text-callout" /></a>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-1">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('cooks.show', $review->user) }}" class="focus-ring rounded-control text-callout font-semibold text-ink hover:underline dark:text-ink-dark">{{ $review->user->name }}</a>
                                        @if ($review->user_id === auth()->id())
                                            <span class="badge-ink">You</span>
                                        @endif
                                    </div>
                                    <p class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="flex text-brand-500" role="img" aria-label="{{ $review->rating }} out of 5 stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="h-4 w-4 {{ $i <= $review->rating ? '' : 'text-black/15 dark:text-white/20' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="{{ $starPath }}"/>
                                        </svg>
                                    @endfor
                                </span>
                            </div>
                            @if ($review->comment)
                                <p class="mt-3 text-body text-ink dark:text-ink-dark">{{ $review->comment }}</p>
                            @endif
                            @can('delete', $review)
                                <form method="POST" action="{{ route('reviews.destroy', $review) }}" class="mt-2"
                                      @submit="if (!confirm('Delete this review?')) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="focus-ring -ml-3 inline-flex min-h-[44px] items-center rounded-full px-3 text-footnote font-semibold text-red-600 transition duration-250 ease-apple hover:bg-red-500/10 dark:text-red-400">Delete review</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @empty
                <div class="glass flex flex-col items-center rounded-sheet px-6 py-12 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-ink text-white dark:bg-ink-dark dark:text-ink" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="{{ $starPath }}"/></svg>
                    </span>
                    <p class="mt-4 text-callout text-ink-secondary dark:text-ink-dark-secondary">No reviews yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
