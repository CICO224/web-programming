<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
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
        // Trusted proxies come from TRUSTED_PROXIES via config/trustedproxy.php, which
        // Laravel's TrustProxies middleware reads on every request (see DEPLOYMENT.md).

        // Lets routes use ->middleware('admin').
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);

        $middleware->web(append: [SetLocale::class]);

        // Changing your password logs out every other device.
        $middleware->authenticateSessions();

        // Global (not just the web group) so it also covers 404s, /up, auth redirects and 429s,
        // which short-circuit before the web group's middleware ever runs.
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
