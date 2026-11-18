{{--
    Friendly error page. It doesn't use the database, the menu or the
    built CSS, so it still works when the error came from one of those.
--}}
@php
    // Previous page, unless it is this very page (reload loop) - then go home.
    $backUrl = url()->previous();
    if ($backUrl === url()->current() || $backUrl === request()->fullUrl()) {
        $backUrl = url('/');
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · {{ config('app.name', 'MealMate') }}</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <style nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px;
               font-family: Figtree, ui-sans-serif, system-ui, sans-serif; color: #111827;
               background: linear-gradient(135deg, #fff7ed, #fffbeb 50%, #f3f4f6); box-sizing: border-box; }
        main { max-width: 28rem; text-align: center; }
        .logo { width: 56px; height: 56px; color: #ea580c; fill: #ea580c; }
        .code { margin: 16px 0 0; font-size: 14px; font-weight: 700; letter-spacing: .08em; color: #ea580c; }
        h1 { margin: 8px 0 0; font-size: 28px; }
        p { margin: 12px 0 0; color: #4b5563; line-height: 1.5; }
        .actions { margin-top: 28px; display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        a { display: inline-block; padding: 10px 18px; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; }
        .primary { background: #ea580c; color: #fff; }
        .primary:hover { background: #c2410c; }
        .secondary { color: #374151; border: 1px solid #d1d5db; background: #fff; }
    </style>
</head>
<body>
    <main>
        <x-application-logo class="logo" />
        <p class="code">ERROR {{ $code }}</p>
        <h1>{{ $heading }}</h1>
        <p>{{ $message }}</p>
        <div class="actions">
            <a href="/" class="primary">Go to the home page</a>
            <a href="{{ $backUrl }}" class="secondary">Go back</a>
        </div>
    </main>
</body>
</html>
