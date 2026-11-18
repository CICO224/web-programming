<x-admin-layout title="Recipes">
    <x-admin-search :value="$search" placeholder="Recipe name…">
        <label class="sr-only" for="admin-category">Category</label>
        <select id="admin-category" name="category" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->slug }}" @selected($category?->is($c))>{{ $c->name }}</option>
            @endforeach
        </select>
    </x-admin-search>

    <div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Recipe</th>
                    <th scope="col" class="px-4 py-3">Posted by</th>
                    <th scope="col" class="px-4 py-3">Category</th>
                    <th scope="col" class="px-4 py-3 text-right">Rating</th>
                    <th scope="col" class="px-4 py-3 text-right">Saved</th>
                    <th scope="col" class="px-4 py-3">Posted</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($recipes as $recipe)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('recipes.show', $recipe) }}" class="flex items-center gap-3 font-medium text-gray-900 hover:text-brand-700">
                                <x-recipe-image :recipe="$recipe" class="h-10 w-12 shrink-0 rounded" />
                                {{ $recipe->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $recipe->user->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $recipe->category?->name ?? '—' }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right text-gray-900">
                            {{ $recipe->reviews_count ? '★ '.number_format($recipe->reviews_avg_rating, 1) : '—' }}
                            <span class="text-gray-400">({{ $recipe->reviews_count }})</span>
                        </td>
                        <td class="px-4 py-3 text-right text-gray-900">{{ $recipe->favorited_by_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $recipe->created_at->format('j M Y') }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('recipes.edit', $recipe) }}" class="font-medium text-gray-700 hover:text-gray-900">Edit</a>
                            <form method="POST" action="{{ route('admin.recipes.destroy', $recipe) }}" class="ml-3 inline"
                                  @submit="if (!confirm(@js("Delete \"{$recipe->title}\"?"))) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:text-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No recipes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $recipes->links() }}</div>
</x-admin-layout>
