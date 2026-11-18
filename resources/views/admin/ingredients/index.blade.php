<x-admin-layout title="Ingredients">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <x-admin-search :value="$search" placeholder="Ingredient name…" />
        <p class="max-w-md text-callout text-ink-secondary dark:text-ink-dark-secondary">
            Found two names for the same thing, like “Tomatoes” and “Tomato”? <strong class="text-ink dark:text-ink-dark">Merge</strong> one into the other
            so the shopping list adds them up together.
        </p>
    </div>

    <datalist id="all-ingredients">
        @foreach ($allIngredients as $option)
            <option value="{{ $option->name }}"></option>
        @endforeach
    </datalist>

    <div class="card relative mt-4 overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col" class="!text-right">Used in</th>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ingredients as $ingredient)
                    @php($bag = $errors->getBag("ingredient{$ingredient->id}"))
                    <tr x-data="{ mode: {{ $bag->has('target_id') ? "'merge'" : ($bag->any() ? "'rename'" : "null") }} }">
                        <td class="align-top">
                            <span x-show="mode !== 'rename'" class="font-medium">{{ $ingredient->name }}</span>

                            <form x-show="mode === 'rename'" x-cloak method="POST" action="{{ route('admin.ingredients.update', $ingredient) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PUT')
                                <label class="sr-only" for="ing-{{ $ingredient->id }}">New name for {{ $ingredient->name }}</label>
                                <input id="ing-{{ $ingredient->id }}" type="text" name="name" value="{{ $ingredient->name }}" required maxlength="80"
                                       class="field min-w-[10rem] flex-1">
                                <button type="submit" class="btn-ink">Save</button>
                                <button type="button" @click="mode = null" class="btn-ghost">Cancel</button>
                            </form>

                            <form x-show="mode === 'merge'" x-cloak method="POST" action="{{ route('admin.ingredients.merge', $ingredient) }}" class="mt-2 flex flex-wrap items-center gap-2">
                                @csrf
                                <label for="merge-{{ $ingredient->id }}" class="text-ink-secondary dark:text-ink-dark-secondary">Merge into</label>
                                <select id="merge-{{ $ingredient->id }}" name="target_id" required
                                        class="field w-auto max-w-[14rem]">
                                    <option value="">Choose…</option>
                                    @foreach ($allIngredients as $option)
                                        @continue($option->id === $ingredient->id)
                                        <option value="{{ $option->id }}">{{ $option->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-ink"
                                        @click="if (!confirm(@js("Merge \"{$ingredient->name}\" into the chosen ingredient? \"{$ingredient->name}\" will be removed."))) $event.preventDefault()">Merge</button>
                                <button type="button" @click="mode = null" class="btn-ghost">Cancel</button>
                            </form>

                            <x-input-error :messages="$bag->all()" />
                        </td>
                        <td class="whitespace-nowrap text-right align-top">{{ $ingredient->recipes_count }} {{ Str::plural('recipe', $ingredient->recipes_count) }}</td>
                        <td class="whitespace-nowrap text-right align-top">
                            <span x-show="mode === null">
                                <button type="button" @click="mode = 'rename'" class="btn-ghost">Rename</button>
                                <button type="button" @click="mode = 'merge'" class="btn-ghost ml-1">Merge</button>
                                @if ($ingredient->recipes_count === 0)
                                    <form method="POST" action="{{ route('admin.ingredients.destroy', $ingredient) }}" class="ml-1 inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn text-red-600 ring-1 ring-inset ring-red-600/25 hover:bg-red-600/10 dark:text-red-400 dark:ring-red-400/30">Delete</button>
                                    </form>
                                @endif
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="!py-10 text-center !text-ink-secondary dark:!text-ink-dark-secondary">No ingredients found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $ingredients->links('partials.pagination') }}</div>
</x-admin-layout>
