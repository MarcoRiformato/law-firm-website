<?php

namespace App\Providers;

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
     *
     * Default SEO meta tags are shared in App\Http\Middleware\HandleInertiaRequests (metaDefaults).
     */
    public function boot(): void
    {
        //
    }
}
