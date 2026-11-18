<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Add security headers to every web response, including a per-request
     * CSP nonce for Vite's own <script>/<link> tags.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = app(Vite::class)->useCspNonce();

        $response = $next($request);

        $csp = [
            "default-src 'self'",
            // Alpine evaluates x-data/@click expressions via eval(), so script-src needs
            // 'unsafe-eval'. Everything else loads from Vite (same-origin) under this nonce;
            // @alpinejs/csp would drop the need for 'unsafe-eval' but is a Frontend decision.
            "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval'",
            // A handful of Blade views still render a static inline style="" (progress bar
            // width, modal/dropdown default-hidden state) computed per request, so it can't
            // carry this nonce; 'unsafe-inline' covers only style-src, not script-src.
            // Inter is self-hosted (bundled by Vite), so no external style/font hosts are needed.
            "style-src 'self' 'unsafe-inline'",
            "font-src 'self'",
            "img-src 'self' data:",
            "connect-src 'self'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "object-src 'none'",
        ];

        // Production only: plain-http dev (e.g. http://localhost) would break if assets were upgraded to https.
        if (app()->isProduction()) {
            $csp[] = 'upgrade-insecure-requests';
        }

        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // PHP itself is silenced via expose_php=Off in docker/php.ini. Do NOT call header_remove():
        // it throws "headers already sent" (a 500) if anything has been echoed before this point.
        $response->headers->remove('X-Powered-By');

        if (app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
