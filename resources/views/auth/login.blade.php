<x-guest-layout>
    <x-slot name="heading">{{ __('Log in') }}</x-slot>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <label for="remember_me" class="inline-flex min-h-[44px] cursor-pointer items-center gap-3">
            <input id="remember_me" type="checkbox" class="check" name="remember">
            <span class="text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Remember me') }}</span>
        </label>

        <x-primary-button class="w-full">
            {{ __('Log in') }}
        </x-primary-button>

        <x-github-button />

        @if (Route::has('password.request'))
            <p class="text-center">
                <a class="text-link inline-flex min-h-[44px] items-center text-callout" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
