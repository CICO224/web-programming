<x-app-layout>
    <x-slot name="width">max-w-3xl</x-slot>

    <x-slot name="header">
        <h1 class="page-title">
            {{ __('Account settings') }}
        </h1>
        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">{{ __('Manage your profile, password, and account.') }}</p>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-8 px-4 pb-28 pt-6 sm:px-6 lg:pb-12">
        <div>
            @include('profile.partials.update-profile-information-form')
        </div>

        <div>
            @include('profile.partials.update-password-form')
        </div>

        <div>
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
