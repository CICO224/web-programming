<x-admin-layout title="Users">
    <x-admin-search :value="$search" placeholder="Name or email…" />

    <div class="card relative mt-4 overflow-x-auto">
        <table class="table-clean">
            <thead>
                <tr>
                    <th scope="col">User</th>
                    <th scope="col">Joined</th>
                    <th scope="col" class="!text-right">Recipes</th>
                    <th scope="col" class="!text-right">Reviews</th>
                    <th scope="col">Role</th>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    @php($isMe = $user->is(auth()->user()))
                    <tr>
                        <td>
                            <a href="{{ route('cooks.show', $user) }}" class="focus-ring flex items-center gap-3 rounded-control">
                                <x-avatar :user="$user" size="h-8 w-8 text-xs" />
                                <span>
                                    <span class="block font-medium">{{ $user->name }} @if ($isMe)<span class="text-footnote text-ink-tertiary dark:text-ink-dark-tertiary">(you)</span>@endif</span>
                                    <span class="block text-ink-secondary dark:text-ink-dark-secondary">{{ $user->email }}</span>
                                </span>
                            </a>
                        </td>
                        <td class="whitespace-nowrap !text-ink-secondary dark:!text-ink-dark-secondary">{{ $user->created_at->format('j M Y') }}</td>
                        <td class="text-right">{{ $user->recipes_count }}</td>
                        <td class="text-right">{{ $user->reviews_count }}</td>
                        <td>
                            @if ($isMe)
                                <span class="badge-ink">Admin</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="role-{{ $user->id }}">Role for {{ $user->name }}</label>
                                    <select id="role-{{ $user->id }}" name="role" @change="$el.form.submit()"
                                            class="field-pill w-auto cursor-pointer pe-9">
                                        @foreach (\App\Enums\Role::cases() as $role)
                                            <option value="{{ $role->value }}" @selected($user->role === $role)>{{ $role->label() }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @endif
                        </td>
                        <td class="text-right">
                            @unless ($isMe)
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                      @submit="if (!confirm(@js("Delete {$user->name}? Their {$user->recipes_count} recipes, reviews and meal plans will be deleted too."))) $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn text-red-600 ring-1 ring-inset ring-red-600/25 hover:bg-red-600/10 dark:text-red-400 dark:ring-red-400/30">Delete</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="!py-10 text-center !text-ink-secondary dark:!text-ink-dark-secondary">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links('partials.pagination') }}</div>
</x-admin-layout>
