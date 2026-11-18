<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        RateLimiter::for('auth-actions', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        RateLimiter::for('recipes-store', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('reviews', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('favorites', fn (Request $request) => Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('shopping-list-toggle', fn (Request $request) => Limit::perMinute(120)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('shopping-list-pdf', fn (Request $request) => Limit::perMinute(10)->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('what-can-i-cook', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        // Not yet wired to a route: ingredients.suggest (see API-Contract.md "Planned contract changes")
        // doesn't exist yet. Defined now so that route can apply it without touching this file.
        RateLimiter::for('ingredients-suggest', fn (Request $request) => Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()));
    }
}
