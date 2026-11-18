{{-- Reviews section of the recipe page: summary, form, and the list. --}}
<section id="reviews" class="mt-16 scroll-mt-6" aria-labelledby="reviews-heading">
    <h2 id="reviews-heading" class="text-xl font-bold text-gray-900">Reviews</h2>

    <div class="mt-4 grid gap-8 lg:grid-cols-3">
        {{-- Summary + form --}}
        <div class="space-y-6">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
                @if ($recipe->reviews_count > 0)
                    <div class="flex items-center gap-4">
                        <span class="text-5xl font-bold text-gray-900">{{ number_format($recipe->reviews_avg_rating, 1) }}</span>
                        <div>
                            <x-star-rating :rating="$recipe->reviews_avg_rating" :count="$recipe->reviews_count" />
                            <p class="mt-1 text-sm text-gray-500">out of 5</p>
                        </div>
                    </div>
                    <dl class="mt-4 space-y-1.5">
                        @foreach ($ratingBreakdown as $stars => $count)
                            <div class="flex items-center gap-2 text-sm">
                                <dt class="w-12 shrink-0 text-gray-600">{{ $stars }} star</dt>
                                <dd class="flex flex-1 items-center gap-2">
                                    <span class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100">
                                        <span class="block h-full rounded-full bg-amber-400"
                                              style="width: {{ round($count / $recipe->reviews_count * 100) }}%"></span>
                                    </span>
                                    <span class="w-6 text-right text-gray-500">{{ $count }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="text-gray-600">No reviews yet. Tried it? Be the first to say how it went.</p>
                @endif
            </div>

            @auth
                @can('review', $recipe)
                    <form method="POST" action="{{ route('reviews.store', $recipe) }}"
                          class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200"
                          x-data="{ rating: {{ (int) old('rating', $myReview?->rating ?? 0) }}, hover: 0 }">
                        @csrf
                        <h3 class="font-semibold text-gray-900">{{ $myReview ? 'Your review' : 'Leave a review' }}</h3>

                        {{-- Star picker: real radio buttons, styled as stars. --}}
                        <fieldset class="mt-3">
                            <legend class="sr-only">Your rating</legend>
                            <div class="flex gap-1" @mouseleave="hover = 0">
                                @for ($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer" @mouseenter="hover = {{ $i }}">
                                        <input type="radio" name="rating" value="{{ $i }}" x-model.number="rating" class="peer sr-only"
                                               @checked((int) old('rating', $myReview?->rating) === $i)>
                                        <svg class="h-8 w-8 rounded transition peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500"
                                             :class="(hover || rating) >= {{ $i }} ? 'text-amber-400' : 'text-gray-300'"
                                             viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 0 0 .95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 0 0-.36 1.12l1.07 3.3c.3.91-.76 1.67-1.54 1.1l-2.8-2.03a1 1 0 0 0-1.18 0l-2.8 2.03c-.78.57-1.84-.19-1.54-1.1l1.07-3.3a1 1 0 0 0-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 0 0 .95-.69l1.07-3.29Z"/>
                                        </svg>
                                        <span class="sr-only">{{ $i }} {{ Str::plural('star', $i) }}</span>
                                    </label>
                                @endfor
                            </div>
                        </fieldset>
                        <x-input-error :messages="$errors->get('rating')" class="mt-2" />

                        <label for="comment" class="mt-4 block text-sm font-medium text-gray-700">Comment (optional)</label>
                        <textarea id="comment" name="comment" rows="3" maxlength="1000"
                                  placeholder="How did it turn out? Any tips?"
                                  class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">{{ old('comment', $myReview?->comment) }}</textarea>
                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />

                        <button type="submit" class="mt-4 rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">
                            {{ $myReview ? 'Update review' : 'Post review' }}
                        </button>
                    </form>
                @else
                    <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-600">This is your recipe, so you can't review it. Reviews from other cooks will appear here.</p>
                @endcan
            @else
                <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-600">
                    <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:text-brand-800">Log in</a> to rate this recipe.
                </p>
            @endauth
        </div>

        {{-- Review list --}}
        <div class="lg:col-span-2">
            @forelse ($recipe->reviews as $review)
                <article @class(['border-t border-gray-200 pt-5 mt-5' => ! $loop->first, 'pb-1'])>
                    <div class="flex items-start gap-3">
                        <a href="{{ route('cooks.show', $review->user) }}"><x-avatar :user="$review->user" /></a>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <a href="{{ route('cooks.show', $review->user) }}" class="font-medium text-gray-900 hover:text-brand-700">{{ $review->user->name }}</a>
                                    @if ($review->user_id === auth()->id())
                                        <span class="ml-1 rounded bg-brand-50 px-1.5 py-0.5 text-xs font-medium text-brand-700">You</span>
                                    @endif
                                    <p class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="flex text-amber-400" aria-label="{{ $review->rating }} out of 5 stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="h-4 w-4 {{ $i <= $review->rating ? '' : 'text-gray-300' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M9.05 2.93c.3-.92 1.6-.92 1.9 0l1.07 3.29a1 1 0 0 0 .95.69h3.46c.97 0 1.37 1.24.59 1.81l-2.8 2.03a1 1 0 0 0-.36 1.12l1.07 3.3c.3.91-.76 1.67-1.54 1.1l-2.8-2.03a1 1 0 0 0-1.18 0l-2.8 2.03c-.78.57-1.84-.19-1.54-1.1l1.07-3.3a1 1 0 0 0-.36-1.12L2.98 8.72c-.78-.57-.38-1.81.59-1.81h3.46a1 1 0 0 0 .95-.69l1.07-3.29Z"/>
                                        </svg>
                                    @endfor
                                </span>
                            </div>
                            @if ($review->comment)
                                <p class="mt-2 text-gray-700">{{ $review->comment }}</p>
                            @endif
                            @can('delete', $review)
                                <form method="POST" action="{{ route('reviews.destroy', $review) }}" class="mt-2"
                                      @submit="if (!confirm('Delete this review?')) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">Delete review</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-gray-500">No reviews yet.</p>
            @endforelse
        </div>
    </div>
</section>
