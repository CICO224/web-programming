<x-admin-layout title="Categories">
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Add --}}
        <form method="POST" action="{{ route('admin.categories.store') }}" class="h-fit rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
            @csrf
            <h3 class="font-semibold text-gray-900">Add a category</h3>
            <label for="new-category" class="mt-3 block text-sm font-medium text-gray-700">Name</label>
            <input id="new-category" type="text" name="name" value="{{ old('name') }}" required maxlength="50" placeholder="e.g. Vegetarian"
                   class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
            <button type="submit" class="mt-4 rounded-md bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Add category</button>
        </form>

        {{-- List --}}
        <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200 lg:col-span-2">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3 text-right">Recipes</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($categories as $category)
                        @php($bag = $errors->getBag("category{$category->id}"))
                        <tr x-data="{ editing: {{ $bag->any() ? 'true' : 'false' }} }">
                            <td class="px-4 py-3">
                                <span x-show="!editing" class="font-medium text-gray-900">{{ $category->name }}</span>
                                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <label class="sr-only" for="cat-{{ $category->id }}">New name for {{ $category->name }}</label>
                                    <input id="cat-{{ $category->id }}" type="text" name="name" value="{{ $category->name }}" required maxlength="50"
                                           class="rounded-md border-gray-300 py-1 text-sm focus:border-brand-500 focus:ring-brand-500">
                                    <button type="submit" class="font-medium text-brand-700">Save</button>
                                    <button type="button" @click="editing = false" class="text-gray-500">Cancel</button>
                                </form>
                                <x-input-error :messages="$bag->get('name')" class="mt-1" />
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.recipes.index', ['category' => $category->slug]) }}" class="text-gray-900 hover:text-brand-700">{{ $category->recipes_count }}</a>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <button type="button" x-show="!editing" @click="editing = true" class="font-medium text-gray-700 hover:text-gray-900">Rename</button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="ml-3 inline"
                                      @submit="if (!confirm(@js("Delete \"{$category->name}\"?".($category->recipes_count ? " Its {$category->recipes_count} recipes will be kept but have no category." : '')))) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
