<x-admin-layout title="Categories">
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Add --}}
        <form method="POST" action="{{ route('admin.categories.store') }}" class="card h-fit min-w-0 p-5 sm:p-6">
            @csrf
            <h2 class="text-headline text-ink dark:text-ink-dark">Add a category</h2>
            <label for="new-category" class="field-label mt-4">Name</label>
            <input id="new-category" type="text" name="name" value="{{ old('name') }}" required maxlength="50" placeholder="e.g. Vegetarian"
                   class="field">
            <x-input-error :messages="$errors->get('name')" />
            <button type="submit" class="btn-primary mt-4">Add category</button>
        </form>

        {{-- List --}}
        <div class="card relative overflow-x-auto lg:col-span-2">
            <table class="table-clean">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col" class="!text-right">Recipes</th>
                        <th scope="col"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        @php($bag = $errors->getBag("category{$category->id}"))
                        <tr x-data="{ editing: {{ $bag->any() ? 'true' : 'false' }} }">
                            <td>
                                <span x-show="!editing" class="font-medium">{{ $category->name }}</span>
                                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <label class="sr-only" for="cat-{{ $category->id }}">New name for {{ $category->name }}</label>
                                    <input id="cat-{{ $category->id }}" type="text" name="name" value="{{ $category->name }}" required maxlength="50"
                                           class="field min-w-[10rem]">
                                    <button type="submit" class="btn-ink">Save</button>
                                    <button type="button" @click="editing = false" class="btn-ghost">Cancel</button>
                                </form>
                                <x-input-error :messages="$bag->get('name')" />
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.recipes.index', ['category' => $category->slug]) }}" class="text-link">{{ $category->recipes_count }}</a>
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <button type="button" x-show="!editing" @click="editing = true" class="btn-ghost">Rename</button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="ml-1 inline"
                                      @submit="if (!confirm(@js("Delete \"{$category->name}\"?".($category->recipes_count ? " Its {$category->recipes_count} recipes will be kept but have no category." : '')))) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-red-600 ring-1 ring-inset ring-red-600/25 hover:bg-red-600/10 dark:text-red-400 dark:ring-red-400/30">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
