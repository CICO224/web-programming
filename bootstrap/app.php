<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Hosting (e.g. Railway) puts the app behind a proxy that handles HTTPS.
        // Trusting '*' let any client spoof their own IP via X-Forwarded-For, which
        // would let them dodge the per-IP rate limits (SEC-04). Trust only the specific
        // proxy IPs/CIDRs set in TRUSTED_PROXIES (see DEPLOYMENT.md); with none set,
        // trust nothing, so $request->ip() is just the real TCP peer.
        $middleware->trustProxies(at: array_filter(explode(',', (string) env('TRUSTED_PROXIES', ''))));

        // Lets routes use ->middleware('admin').
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);

        $middleware->web(append: [
            SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
