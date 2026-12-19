{{--
    Friendly error page. It doesn't use the database, the menu or the
    built CSS, so it still works when the error came from one of those.
    Same flat iOS-style look and Mint teal accent as the app, in plain CSS.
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
    <meta name="theme-color" content="#F2F2F7">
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
        :root {
            --page: #F2F2F7;
            --card: #FFFFFF;
            --ink: #1D1D1F;
            --ink-2: #6E6E73;
            --line: rgba(0, 0, 0, .09);
            --accent: #00788F;
            --accent-hover: #006578;
            --accent-fg: #FFFFFF;
            --tint: #EAF7F9;
            --tint-fg: #006578;
            --tile-bg: #00788F;
            --tile-fg: #FFFFFF;
            --tile-ring: transparent;
            color-scheme: light;
        }
        html.dark {
            --page: #000000;
            --card: #1C1C1E;
            --ink: #F5F5F7;
            --ink-2: #98989D;
            --line: rgba(255, 255, 255, .14);
            --accent: #63D7E8;
            --accent-hover: #86DCE8;
            --accent-fg: #03232A;
            --tint: #0F2E34;
            --tint-fg: #63D7E8;
            --tile-bg: #1C1C1E;
            --tile-fg: #63D7E8;
            --tile-ring: rgba(255, 255, 255, .14);
            color-scheme: dark;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI Variable Text", "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: var(--ink); background: var(--page); -webkit-font-smoothing: antialiased;
        }
        main { width: 100%; max-width: 28rem; text-align: center; }
        .card {
            border-radius: 16px; background: var(--card); border: 1px solid var(--line);
            padding: 36px 24px 32px;
        }
        .logo {
            display: inline-flex; width: 48px; height: 48px; align-items: center; justify-content: center;
            border-radius: 12px; background: var(--tile-bg); color: var(--tile-fg);
            border: 1px solid var(--tile-ring);
        }
        .logo svg { width: 28px; height: 28px; }
        .code { margin: 16px 0 0; font-size: 56px; line-height: 1; font-weight: 700; letter-spacing: -.03em; color: var(--accent); }
        h1 { margin: 16px 0 0; font-size: 24px; line-height: 30px; font-weight: 700; letter-spacing: -.01em; }
        p.message { margin: 8px auto 0; max-width: 24rem; font-size: 16px; line-height: 1.45; color: var(--ink-2); }
        .actions { margin-top: 24px; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
        a.btn {
            display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 20px; border-radius: 10px;
            font-size: 16px; font-weight: 600; text-decoration: none; transition: opacity .15s, transform .15s;
        }
        a.btn:active { transform: scale(.98); }
        a.btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .primary { background: var(--accent); color: var(--accent-fg); }
        .primary:hover { background: var(--accent-hover); }
        .secondary { background: var(--tint); color: var(--tint-fg); }
        .secondary:hover { opacity: .88; }
        @media (prefers-reduced-motion: reduce) { a.btn { transition: none; } }
    </style>
</head>
<body>
    <main>
        <div class="card">
            <span class="logo"><x-application-logo /></span>
            <p class="code">{{ $code }}</p>
            <h1>{{ __($heading) }}</h1>
            <p class="message">{{ __($message) }}</p>
            <div class="actions">
                <a href="/" class="btn primary">{{ __('Go to the home page') }}</a>
                <a href="{{ $backUrl }}" class="btn secondary">{{ __('Go back') }}</a>
            </div>
        </div>
    </main>
</body>
</html>
