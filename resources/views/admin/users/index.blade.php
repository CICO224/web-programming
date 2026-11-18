<x-admin-layout title="Users">
    <x-admin-search :value="$search" placeholder="Name or email…" />

    <div class="mt-4 overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                <tr>
                    <th scope="col" class="px-4 py-3">User</th>
                    <th scope="col" class="px-4 py-3">Joined</th>
                    <th scope="col" class="px-4 py-3 text-right">Recipes</th>
                    <th scope="col" class="px-4 py-3 text-right">Reviews</th>
                    <th scope="col" class="px-4 py-3">Role</th>
                    <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($users as $user)
                    @php($isMe = $user->is(auth()->user()))
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('cooks.show', $user) }}" class="flex items-center gap-3">
                                <x-avatar :user="$user" size="h-8 w-8 text-xs" />
                                <span>
                                    <span class="block font-medium text-gray-900">{{ $user->name }} @if ($isMe)<span class="text-xs text-gray-500">(you)</span>@endif</span>
                                    <span class="block text-gray-500">{{ $user->email }}</span>
                                </span>
                            </a>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $user->created_at->format('j M Y') }}</td>
                        <td class="px-4 py-3 text-right text-gray-900">{{ $user->recipes_count }}</td>
                        <td class="px-4 py-3 text-right text-gray-900">{{ $user->reviews_count }}</td>
                        <td class="px-4 py-3">
                            @if ($isMe)
                                <span class="rounded-full bg-gray-900 px-2 py-0.5 text-xs font-medium text-white">Admin</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="role-{{ $user->id }}">Role for {{ $user->name }}</label>
                                    <select id="role-{{ $user->id }}" name="role" @change="$el.form.submit()"
                                            class="rounded-md border-gray-300 py-1 text-sm focus:border-brand-500 focus:ring-brand-500">
                                        @foreach (\App\Enums\Role::cases() as $role)
                                            <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            @unless ($isMe)
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      @submit="if (!confirm(@js("Delete {$user->name}? Their {$user->recipes_count} recipes, reviews and meal plans will be deleted too."))) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:text-red-700">Delete</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</x-admin-layout>
