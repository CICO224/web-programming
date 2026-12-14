<section aria-labelledby="profile-heading">
    <h2 id="profile-heading" class="section-title mb-2">{{ __('Profile Information') }}</h2>

    <div class="card p-5 sm:p-6">
        <div class="flex items-center gap-4">
            <x-avatar :user="$user" size="h-14 w-14 text-lg" />
            <div class="min-w-0">
                <p class="truncate text-headline text-ink dark:text-ink-dark">{{ $user->name }}</p>
                <p class="truncate text-callout text-ink-secondary dark:text-ink-dark-secondary">
                    {{ __("Update your account's name and email address.") }}
                </p>
            </div>
        </div>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('patch')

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
