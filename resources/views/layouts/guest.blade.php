<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.partials.head')
    </head>
    <body class="font-sans antialiased">
        <div class="fixed right-4 top-4 z-30 flex items-center gap-2">
            <x-language-switcher />
            <x-theme-toggle />
        </div>

        <div class="flex min-h-screen flex-col items-center justify-center px-4 pb-8 pt-20 sm:pt-8">
            <div class="w-full max-w-md">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="focus-ring mx-auto mb-6 flex w-fit items-center gap-2.5 rounded-control">
                    <x-app-icon class="h-10 w-10" />
                    <span class="text-headline text-ink dark:text-ink-dark">{{ config('app.name') }}</span>
                </a>

                <div class="card p-6 sm:p-8">
                    @isset($heading)
                        <h1 class="text-title font-bold tracking-tight text-ink dark:text-ink-dark">{{ $heading }}</h1>
                    @endisset
                    <div @class(['mt-5' => isset($heading)])>
                        {{ $slot }}
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ route('home') }}" class="text-link inline-flex min-h-[44px] items-center px-4 text-callout">&larr; {{ __('Back to recipes') }}</a>
                </div>
            </div>
        </div>
    </body>
</html>
