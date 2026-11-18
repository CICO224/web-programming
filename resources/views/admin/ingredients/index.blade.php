<x-admin-layout title="Ingredients">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <x-admin-search :value="$search" placeholder="Ingredient name…" />
        <p class="max-w-md text-sm text-gray-600">
            Found two names for the same thing, like “Tomatoes” and “Tomato”? <strong>Merge</strong> one into the other
            so the shopping list adds them up together.
        </p>
    </div>

    <datalist id="all-ingredients">
        @foreach ($allIngredients as $option)
            <option value="{{ $option->name }}"></option>
        @endforeach
    </datalist>

    <div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th scope="col" class="px-4 py-3">Name</th>
                    <th scope="col" class="px-4 py-3 text-right">Used in</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($ingredients as $ingredient)
                    @php($bag = $errors->getBag("ingredient{$ingredient->id}"))
                    <tr x-data="{ mode: {{ $bag->has('target_id') ? "'merge'" : ($bag->any() ? "'rename'" : "null") }} }">
                        <td class="px-4 py-3 align-top">
                            <span x-show="mode !== 'rename'" class="font-medium text-gray-900">{{ $ingredient->name }}</span>

                            <form x-show="mode === 'rename'" x-cloak method="POST" action="{{ route('admin.ingredients.update', $ingredient) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                @method('PUT')
                                <label class="sr-only" for="ing-{{ $ingredient->id }}">New name for {{ $ingredient->name }}</label>
                                <input id="ing-{{ $ingredient->id }}" type="text" name="name" value="{{ $ingredient->name }}" required maxlength="80"
                                       class="rounded-md border-gray-300 py-1 text-sm focus:border-brand-500 focus:ring-brand-500">
                                <button type="submit" class="font-medium text-brand-700">Save</button>
                                <button type="button" @click="mode = null" class="text-gray-500">Cancel</button>
                            </form>

                            <form x-show="mode === 'merge'" x-cloak method="POST" action="{{ route('admin.ingredients.merge', $ingredient) }}" class="mt-2 flex flex-wrap items-center gap-2">
                                @csrf
                                <label for="merge-{{ $ingredient->id }}" class="text-gray-600">Merge into</label>
                                <select id="merge-{{ $ingredient->id }}" name="target_id" required
                                        class="max-w-[14rem] rounded-md border-gray-300 py-1 text-sm focus:border-brand-500 focus:ring-brand-500">
                                    <option value="">Choose…</option>
                                    @foreach ($allIngredients as $option)
                                        @continue($option->id === $ingredient->id)
                                        <option value="{{ $option->id }}">{{ $option->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="font-medium text-brand-700"
                                        @click="if (!confirm(@js("Merge \"{$ingredient->name}\" into the chosen ingredient? \"{$ingredient->name}\" will be removed."))) $event.preventDefault()">Merge</button>
                                <button type="button" @click="mode = null" class="text-gray-500">Cancel</button>
                            </form>

                            <x-input-error :messages="$bag->all()" class="mt-1" />
                        </td>
                        <td class="px-4 py-3 text-right align-top text-gray-900">{{ $ingredient->recipes_count }} {{ Str::plural('recipe', $ingredient->recipes_count) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-right align-top">
                            <span x-show="mode === null">
                                <button type="button" @click="mode = 'rename'" class="font-medium text-gray-700 hover:text-gray-900">Rename</button>
                                <button type="button" @click="mode = 'merge'" class="ml-3 font-medium text-gray-700 hover:text-gray-900">Merge</button>
                                @if ($ingredient->recipes_count === 0)
                                    <form method="POST" action="{{ route('admin.ingredients.destroy', $ingredient) }}" class="ml-3 inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:text-red-700">Delete</button>
                                    </form>
                                @endif
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-gray-500">No ingredients found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $ingredients->links() }}</div>
</x-admin-layout>
