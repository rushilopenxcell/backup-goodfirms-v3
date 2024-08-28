<?php

namespace App\Location;

use Illuminate\Support\ServiceProvider;

class LocationServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the service provider.
     */
    public function boot(): void
    {
    }

    /**
     * Register bindings in the service container.
     */
    public function register(): void
    {
        $this->app->singleton(LocationManager::class);
    }
}
