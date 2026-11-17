<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.partials.head')
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 pt-6 sm:pt-0 bg-gradient-to-br from-brand-50 via-amber-50 to-gray-100">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-2">
                <x-application-logo class="w-16 h-16 fill-current text-brand-600" />
                <span class="text-2xl font-bold text-gray-900">{{ config('app.name') }}</span>
            </a>
            <p class="mt-1 text-sm text-gray-600">Recipes, meal plans and shopping lists in one place.</p>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-md overflow-hidden rounded-xl">
                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="mt-6 text-sm text-gray-600 hover:text-gray-900">← Back to recipes</a>
        </div>
    </body>
</html>
