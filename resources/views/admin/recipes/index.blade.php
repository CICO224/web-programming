<x-admin-layout title="Recipes">
    <x-admin-search :value="$search" placeholder="Recipe name…">
        <label class="sr-only" for="admin-category">Category</label>
        <select id="admin-category" name="category" class="field w-auto cursor-pointer pe-9">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->slug }}" @selected($category?->is($c))>{{ $c->name }}</option>
            @endforeach
        </select>
    </x-admin-search>

    <div class="card relative mt-4 overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th scope="col">Recipe</th>
                    <th scope="col">Posted by</th>
                    <th scope="col">Category</th>
                    <th scope="col" class="!text-right">Rating</th>
                    <th scope="col" class="!text-right">Saved</th>
                    <th scope="col">Posted</th>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recipes as $recipe)
                    <tr>
                        <td>
                            <a href="{{ route('recipes.show', $recipe) }}" class="focus-ring flex items-center gap-3 rounded-control font-medium hover:text-brand-600 dark:hover:text-brand-400">
                                <x-recipe-image :recipe="$recipe" class="h-10 w-12 shrink-0 rounded-control" />
                                {{ $recipe->title }}
                            </a>
                        </td>
                        <td class="!text-ink-secondary dark:!text-ink-dark-secondary">{{ $recipe->user->name }}</td>
                        <td>@if ($recipe->category)<span class="badge">{{ $recipe->category->name }}</span>@else<span class="text-ink-tertiary dark:text-ink-dark-tertiary">—</span>@endif</td>
                        <td class="whitespace-nowrap text-right">
                            @if ($recipe->reviews_count)<span class="inline-flex items-center gap-1"><x-icon name="star" :solid="true" class="h-3.5 w-3.5 text-brand-600 dark:text-brand-400" />{{ number_format($recipe->reviews_avg_rating, 1) }}</span>@else — @endif
                            <span class="text-ink-tertiary dark:text-ink-dark-tertiary">({{ $recipe->reviews_count }})</span>
                        </td>
                        <td class="text-right">{{ $recipe->favorited_by_count }}</td>
                        <td class="whitespace-nowrap !text-ink-secondary dark:!text-ink-dark-secondary">{{ $recipe->created_at->format('j M Y') }}</td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('recipes.edit', $recipe) }}" class="btn-ghost">Edit</a>
                            <form method="POST" action="{{ route('admin.recipes.destroy', $recipe) }}" class="ml-1 inline"
                                  @submit="if (!confirm(@js("Delete \"{$recipe->title}\"?"))) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn text-red-600 ring-1 ring-inset ring-red-600/25 hover:bg-red-600/10 dark:text-red-400 dark:ring-red-400/30">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="!py-10 text-center !text-ink-secondary dark:!text-ink-dark-secondary">No recipes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $recipes->links('partials.pagination') }}</div>
</x-admin-layout>
