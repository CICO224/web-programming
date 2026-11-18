{{--
    Friendly error page. It doesn't use the database, the menu or the
    built CSS, so it still works when the error came from one of those.
    Same monochrome look as the app (Design-System.md), written as plain CSS.
--}}
@php
    // Previous page, unless it is this very page (reload loop) - then go home.
    $backUrl = url()->previous();
    if ($backUrl === url()->current() || $backUrl === request()->fullUrl()) {
        $backUrl = url('/');
    }
    $nonce = \Illuminate\Support\Facades\Vite::cspNonce();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0A0A0B">
    <title>{{ $code }} · {{ config('app.name', 'MealMate') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    {{-- Same saved light/dark choice as the app (see layouts/partials/head). --}}
    <script nonce="{{ $nonce }}">
        (function () {
            var mode = null;
            try { mode = localStorage.getItem('mealmate-theme'); } catch (e) {}
            var dark = mode === 'dark' || (mode !== 'light' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    <style nonce="{{ $nonce }}">
        :root { --page: #F5F5F7; --ink: #1D1D1F; --ink-2: #6E6E73; --line: rgba(0, 0, 0, .15); --hover: rgba(0, 0, 0, .05); color-scheme: light; }
        html.dark { --page: #000; --ink: #F5F5F7; --ink-2: #98989D; --line: rgba(255, 255, 255, .2); --hover: rgba(255, 255, 255, .1); color-scheme: dark; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px;
               font-family: -apple-system, BlinkMacSystemFont, "Segoe UI Variable Text", "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
               color: var(--ink); background: var(--page); -webkit-font-smoothing: antialiased; }
        main { width: 100%; max-width: 34rem; text-align: center; }
        .panel { position: relative; isolation: isolate; overflow: hidden; border-radius: 28px; background: #0A0A0B; color: #fff;
                 padding: 56px 24px 48px; box-shadow: 0 2px 8px rgba(0, 0, 0, .06), 0 24px 48px rgba(0, 0, 0, .16); }
        html.dark .panel { box-shadow: 0 0 0 1px rgba(255, 255, 255, .1); }
        .panel > svg { position: absolute; inset: 0; z-index: -1; width: 100%; height: 100%; opacity: .6; }
        .logo { display: inline-flex; width: 48px; height: 48px; align-items: center; justify-content: center; border-radius: 999px; background: #fff; }
        .logo svg { width: 28px; height: 28px; color: #EA580C; fill: #EA580C; }
        .code { margin: 20px 0 0; font-size: 72px; line-height: 1; font-weight: 600; letter-spacing: -.03em; }
        .eyebrow { margin: 12px 0 0; font-size: 13px; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; color: rgba(255, 255, 255, .6); }
        h1 { margin: 28px 0 0; font-size: 28px; line-height: 34px; font-weight: 600; letter-spacing: -.01em; }
        p.message { margin: 10px auto 0; max-width: 26rem; font-size: 17px; line-height: 1.45; color: var(--ink-2); }
        .actions { margin-top: 28px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        a.btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 20px; border-radius: 999px;
                font-size: 16px; font-weight: 600; text-decoration: none; transition: background-color .25s cubic-bezier(.25, .1, .25, 1), transform .25s; }
        a.btn:active { transform: scale(.97); }
        a.btn:focus-visible { outline: 2px solid #F97316; outline-offset: 2px; }
        .primary { background: #C2410C; color: #fff; } /* 4.5:1+ with white, like .btn-primary */
        .primary:hover { background: #9A3412; }
        .ghost { color: var(--ink); box-shadow: inset 0 0 0 1px var(--line); }
        .ghost:hover { background: var(--hover); }
        @media (prefers-reduced-motion: reduce) { a.btn { transition: none; } }
    </style>
</head>
<body>
    <main>
        <div class="panel">
            <x-wave-art :sphere="false" />
            <span class="logo"><x-application-logo /></span>
            <p class="code">{{ $code }}</p>
            <p class="eyebrow">Error</p>
        </div>
        <h1>{{ $heading }}</h1>
        <p class="message">{{ $message }}</p>
        <div class="actions">
            <a href="/" class="btn primary">Go to the home page</a>
            <a href="{{ $backUrl }}" class="btn ghost">Go back</a>
        </div>
    </main>
</body>
</html>
