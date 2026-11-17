<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
    }
}
