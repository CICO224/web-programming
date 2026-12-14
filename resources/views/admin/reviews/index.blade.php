<x-admin-layout title="Reviews">
    <nav class="-mx-4 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" aria-label="Filter by rating">
        <div class="segmented">
            <a href="{{ route('admin.reviews.index') }}" @class(['segment min-h-[44px]', 'segment-active' => ! $rating]) @if (! $rating) aria-current="true" @endif>All</a>
            @foreach ([1, 2, 3, 4, 5] as $stars)
                <a href="{{ route('admin.reviews.index', ['rating' => $stars]) }}" @class(['segment min-h-[44px]', 'segment-active' => $rating === $stars]) @if ($rating === $stars) aria-current="true" @endif><span class="inline-flex items-center gap-1">{{ $stars }} <x-icon name="star" :solid="true" class="h-3.5 w-3.5" /></span></a>
            @endforeach
        </div>
    </nav>

    <div class="card relative mt-4 overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th scope="col">Review</th>
                    <th scope="col">Recipe</th>
                    <th scope="col">By</th>
                    <th scope="col">Date</th>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td class="min-w-[14rem] max-w-md">
                            <span class="inline-flex shrink-0 items-center text-brand-600 dark:text-brand-400" role="img" aria-label="{{ $review->rating }} out of 5 stars">@for ($i = 1; $i <= 5; $i++)<x-icon name="star" :solid="$i <= $review->rating" @class(['h-4 w-4', 'opacity-30' => $i > $review->rating]) />@endfor</span>
                            <p class="mt-0.5 !text-ink-secondary dark:!text-ink-dark-secondary">{{ $review->comment ?: '(no comment)' }}</p>
                        </td>
                        <td><a href="{{ route('recipes.show', $review->recipe) }}#reviews" class="text-link">{{ $review->recipe->title }}</a></td>
                        <td class="!text-ink-secondary dark:!text-ink-dark-secondary">{{ $review->user->name }}</td>
                        <td class="whitespace-nowrap !text-ink-secondary dark:!text-ink-dark-secondary">{{ $review->created_at->format('j M Y') }}</td>
                        <td class="text-right">
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" @submit="if (!confirm('Delete this review?')) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn text-red-600 ring-1 ring-inset ring-red-600/25 hover:bg-red-600/10 dark:text-red-400 dark:ring-red-400/30">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="!py-10 text-center !text-ink-secondary dark:!text-ink-dark-secondary">No reviews found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $reviews->links('partials.pagination') }}</div>
</x-admin-layout>
