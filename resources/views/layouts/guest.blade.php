<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.partials.head')
    </head>
    <body class="font-sans antialiased">
        <div class="fixed right-4 top-4 z-30"><x-theme-toggle /></div>

        <div class="flex min-h-screen flex-col items-center justify-center px-4 pb-8 pt-20 sm:pt-8">
            <div class="grid w-full max-w-md gap-6 lg:max-w-5xl lg:grid-cols-2 lg:items-stretch">
                {{-- Brand panel (desktop only) --}}
                <div class="panel-dark hidden min-h-[560px] flex-col justify-between p-10 lg:flex">
                    <x-wave-art />
                    <a href="{{ route('home') }}" class="focus-ring flex w-fit items-center gap-3 rounded-full">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20">
                            <x-application-logo class="h-6 w-6 fill-current text-brand-500" />
                        </span>
                        <span class="text-headline tracking-tight text-white">{{ config('app.name') }}</span>
                    </a>
                    <p class="max-w-xs text-title tracking-tight text-white">Recipes, meal plans and shopping lists in one place.</p>
                </div>

                <div class="flex flex-col justify-center">
                    {{-- Logo (phones and tablets) --}}
                    <a href="{{ route('home') }}" class="focus-ring mx-auto mb-5 flex w-fit items-center gap-2 rounded-full lg:hidden">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-ink dark:bg-ink-dark">
                            <x-application-logo class="h-5 w-5 fill-current text-brand-500" />
                        </span>
                        <span class="text-headline tracking-tight text-ink dark:text-ink-dark">{{ config('app.name') }}</span>
                    </a>

                    <div class="card p-6 sm:p-8">
                        @isset($heading)
                            <h1 class="text-title tracking-tight text-ink dark:text-ink-dark">{{ $heading }}</h1>
                        @endisset
                        <div @class(['mt-5' => isset($heading)])>
                            {{ $slot }}
                        </div>
                    </div>

                    <a href="{{ route('home') }}" class="focus-ring mx-auto mt-5 inline-flex min-h-[44px] items-center rounded-full px-4 text-callout text-ink-secondary hover:text-ink dark:text-ink-dark-secondary dark:hover:text-ink-dark">&larr; Back to recipes</a>
                </div>
            </div>
        </div>
    </body>
</html>
