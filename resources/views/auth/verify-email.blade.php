<x-guest-layout>
    <x-slot name="heading">{{ __('Verify your email') }}</x-slot>

    <p class="text-callout text-ink-secondary dark:text-ink-dark-secondary">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-4 text-callout font-medium text-green-600 dark:text-green-400">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-5 space-y-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button class="w-full">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf

            <button type="submit" class="text-link inline-flex min-h-[44px] items-center text-callout">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
