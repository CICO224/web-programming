{{-- People who signed up with GitHub have no password, so they confirm with their email. --}}
@php($hasPassword = filled(auth()->user()->password))

<section aria-labelledby="delete-heading">
    <h2 id="delete-heading" class="section-title mb-2">{{ __('Delete Account') }}</h2>

    <div class="card p-5 sm:p-6">
        <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>

        <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="btn mt-5 text-red-600 ring-1 ring-inset ring-red-600/30 hover:bg-red-50 dark:text-red-400 dark:ring-red-400/40 dark:hover:bg-red-500/10"
        >{{ __('Delete Account') }}</button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-title tracking-tight text-ink dark:text-ink-dark">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                {{ $hasPassword
                    ? __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.')
                    : __('This permanently deletes your account and all its data. Type your email address to confirm.') }}
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="{{ $hasPassword ? __('Password') : __('Email') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="{{ $hasPassword ? 'password' : 'email' }}"
                    placeholder="{{ $hasPassword ? __('Password') : __('Email') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button>
                    {{ __('Delete Account') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
