{{-- Shared <head> tags for every page layout. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Share recipes, plan your meals for the week and get one shopping list for everything.">
<meta name="theme-color" content="#ea580c">

<title>{{ isset($title) && filled((string) $title) ? $title.' · ' : '' }}{{ config('app.name', 'MealMate') }}</title>

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

<!-- Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])
