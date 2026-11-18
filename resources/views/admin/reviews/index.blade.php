<x-admin-layout title="Reviews">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <span class="text-sm text-gray-600">Show:</span>
        <a href="{{ route('admin.reviews.index') }}"
           @class(['rounded-full px-3 py-1 text-sm font-medium', 'bg-gray-900 text-white' => ! $rating, 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' => $rating])>All</a>
        @foreach ([1, 2, 3, 4, 5] as $stars)
            <a href="{{ route('admin.reviews.index', ['rating' => $stars]) }}"
               @class(['rounded-full px-3 py-1 text-sm font-medium', 'bg-gray-900 text-white' => $rating === $stars, 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' => $rating !== $stars])>{{ $stars }} ★</a>
        @endforeach
    </form>

    <div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Review</th>
                    <th scope="col" class="px-4 py-3">Recipe</th>
                    <th scope="col" class="px-4 py-3">By</th>
                    <th scope="col" class="px-4 py-3">Date</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($reviews as $review)
                    <tr>
                        <td class="max-w-md px-4 py-3">
                            <span class="text-amber-500" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}<span class="text-gray-300">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                            <p class="mt-0.5 text-gray-700">{{ $review->comment ?: '(no comment)' }}</p>
                        </td>
                        <td class="px-4 py-3"><a href="{{ route('recipes.show', $review->recipe) }}#reviews" class="text-brand-700 hover:text-brand-800">{{ $review->recipe->title }}</a></td>
                        <td class="px-4 py-3 text-gray-600">{{ $review->user->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $review->created_at->format('j M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" @submit="if (!confirm('Delete this review?')) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No reviews found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $reviews->links() }}</div>
</x-admin-layout>
