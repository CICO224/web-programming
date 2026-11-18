<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // While developing, throw an error when a page loads relationships
        // one by one in a loop (the "N+1 query" problem) instead of with ->with().
        Model::preventLazyLoading(! $this->app->isProduction());

        // The hosted site runs on HTTPS, so make every generated link https://.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        $this->configureRateLimiters();
    }

    /**
     * Named rate limiters applied to routes per API-Contract.md's "Planned limit" column.
     */
    private function configureRateLimiters(): void
    {
        // Guest-facing auth endpoints each get their own bucket (API-Contract: 5/min per IP each),
        // so requesting a password reset no longer blocks registration from the same address.
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by($this->clientKey($request)));

        RateLimiter::for('password-email', function (Request $request) {
            $limits = [Limit::perMinute(5)->by($this->clientKey($request))];

            // Also cap per target address, so many IPs cannot mail-bomb one inbox.
            $email = Str::lower(trim((string) $request->input('email')));
            if ($email !== '') {
                $limits[] = Limit::perHour(5)->by('email:'.$email);
            }

            return $limits;
        });

        RateLimiter::for('password-reset', fn (Request $request) => Limit::perMinute(5)->by($this->clientKey($request)));

        RateLimiter::for('recipes-store', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $this->clientKey($request)));

        RateLimiter::for('reviews', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $this->clientKey($request)));

        RateLimiter::for('favorites', fn (Request $request) => Limit::perMinute(60)->by($request->user()?->id ?: $this->clientKey($request)));

        RateLimiter::for('shopping-list-toggle', fn (Request $request) => Limit::perMinute(120)->by($request->user()?->id ?: $this->clientKey($request)));

        RateLimiter::for('shopping-list-pdf', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $this->clientKey($request)));

        RateLimiter::for('what-can-i-cook', fn (Request $request) => Limit::perMinute(30)->by($this->clientKey($request)));

        // Not yet wired to a route: ingredients.suggest (see API-Contract.md "Planned contract changes")
        // doesn't exist yet. Defined now so that route can apply it without touching this file.
        RateLimiter::for('ingredients-suggest', fn (Request $request) => Limit::perMinute(60)->by($request->user()?->id ?: $this->clientKey($request)));
    }

    /**
     * The key identifying a client for per-IP limits. IPv6 addresses are collapsed to their /64,
     * because a single subscriber normally owns a whole /64 and could otherwise rotate through
     * billions of addresses to dodge every limit. IPv4 (and IPv4-mapped IPv6) is used as is.
     */
    private function clientKey(Request $request): string
    {
        $ip = (string) $request->ip();
        $packed = @inet_pton($ip);

        if ($packed === false || strlen($packed) !== 16) {
            return $ip;
        }

        // IPv4-mapped address (::ffff:a.b.c.d): really an IPv4 client.
        if (str_starts_with($packed, str_repeat("\0", 10)."\xff\xff")) {
            return (string) inet_ntop(substr($packed, 12));
        }

        return inet_ntop(substr($packed, 0, 8).str_repeat("\0", 8)).'/64';
    }
}
