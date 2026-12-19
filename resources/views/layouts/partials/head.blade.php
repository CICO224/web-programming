{{-- Shared <head> tags for every page layout. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="{{ __('Share recipes, plan your meals for the week and get one shopping list for everything.') }}">
<meta name="theme-color" content="#ea580c">

<title>{{ isset($title) && filled((string) $title) ? $title.' · ' : '' }}{{ config('app.name', 'MealMate') }}</title>

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

{{-- Apply the saved light/dark choice before first paint (no flash). Keep in sync with resources/js/app.js. --}}
<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
    (function () {
        var mode = null;
        try { mode = localStorage.getItem('mealmate-theme'); } catch (e) {}
        var dark = mode === 'dark' || (mode !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', dark);
    })();
</script>

<!-- Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])
