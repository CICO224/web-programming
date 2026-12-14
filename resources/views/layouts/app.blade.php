<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.partials.head')
    </head>
    <body class="font-sans antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-control focus:bg-surface-card focus:px-4 focus:py-2 focus:ring-2 focus:ring-brand-600">Skip to content</a>

        <div class="flex min-h-screen flex-col pb-24 lg:pb-0">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="print:hidden">
                    <div class="max-w-7xl mx-auto px-4 pt-8 pb-2 sm:px-6 lg:px-8 lg:pt-10">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <x-toast />

            <!-- Page Content -->
            <main id="main" class="flex-1">
                {{ $slot }}
            </main>

            @include('layouts.partials.footer')
        </div>

        @include('layouts.partials.bottom-tab-bar')

        <x-onboarding-modal />
    </body>
</html>
