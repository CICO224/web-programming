<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">
            {{ __('Account settings') }}
        </h1>
        <p class="mt-1 text-callout text-ink-secondary dark:text-ink-dark-secondary">Manage your profile, password, and account.</p>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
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
