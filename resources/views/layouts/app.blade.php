<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('layouts.partials.head')
    </head>
    <body class="font-sans antialiased">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-control focus:bg-surface-card focus:px-4 focus:py-2 focus:shadow-card">Skip to content</a>

        <div class="flex min-h-screen flex-col bg-surface-page pb-16 dark:bg-surface-page-dark lg:pb-0">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="print:hidden">
                    <div class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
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
    </body>
</html>
