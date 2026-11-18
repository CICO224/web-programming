<section aria-labelledby="profile-heading">
    <h2 id="profile-heading" class="group-caption">{{ __('Profile Information') }}</h2>

    <div class="card p-5 sm:p-6">
        <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">
            {{ __("Update your account's profile information and email address.") }}
        </p>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-5">
            @csrf
            @method('patch')

            <div x-data="{ preview: null }">
                <x-input-label for="avatar" value="Profile photo" />
                <div class="mt-2 flex items-center gap-4">
                    <template x-if="preview">
                        <img :src="preview" alt="New photo preview" class="h-16 w-16 rounded-full object-cover">
                    </template>
                    <template x-if="!preview">
                        <x-avatar :user="$user" size="h-16 w-16 text-xl" />
                    </template>
                    <div class="min-w-0 space-y-2">
                        <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp"
                               @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                               class="focus-ring block w-full rounded-full text-footnote text-ink-secondary file:mr-3 file:min-h-[36px] file:cursor-pointer file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-footnote file:font-semibold file:text-white hover:file:bg-black dark:text-ink-dark-secondary dark:file:bg-ink-dark dark:file:text-ink dark:hover:file:bg-white">
                        @if ($user->avatar)
                            <label class="inline-flex min-h-[44px] cursor-pointer items-center gap-3 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                                <input type="checkbox" name="remove_avatar" value="1" class="check">
                                Remove photo
                            </label>
                        @endif
                    </div>
                </div>
                <x-input-error :messages="$errors->get('avatar')" />
            </div>

            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div>
                        <p class="mt-2 text-callout text-ink-secondary dark:text-ink-dark-secondary">
                            {{ __('Your email address is unverified.') }}

                            <button form="send-verification" class="text-link">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 text-callout font-medium text-green-600 dark:text-green-400">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <div>
                <x-input-label for="bio" value="About you (shown on your public profile)" />
                <textarea id="bio" name="bio" rows="3" maxlength="500"
                          placeholder="e.g. Home cook who loves spicy food and quick weeknight dinners."
                          class="field">{{ old('bio', $user->bio) }}</textarea>
                <x-input-error :messages="$errors->get('bio')" />
                <a href="{{ route('cooks.show', $user) }}" class="text-link mt-2 inline-flex min-h-[44px] items-center text-callout">View your public profile &rarr;</a>
            </div>

            <div class="flex items-center gap-4">
                <x-primary-button>{{ __('Save') }}</x-primary-button>

                @if (session('status') === 'profile-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-callout text-ink-secondary dark:text-ink-dark-secondary"
                    >{{ __('Saved.') }}</p>
                @endif
            </div>
        </form>
    </div>
</section>
