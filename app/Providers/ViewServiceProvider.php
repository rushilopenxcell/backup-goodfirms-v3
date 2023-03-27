<?php

namespace App\Providers;

use App\View\Composers\MetaComposer;
use Illuminate\Support\Facades\View;
use App\View\Composers\EventComposer;
use Illuminate\Support\ServiceProvider;
use App\View\Composers\NoIndexComposer;
use App\View\Composers\MetaImageComposer;
use App\View\Composers\CanonicalComposer;
use App\View\Composers\MobileAgentComposer;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', MetaComposer::class);
        View::composer('*', MetaImageComposer::class);
        View::composer('*', MobileAgentComposer::class);
        View::composer('*', EventComposer::class);
        View::composer('*', CanonicalComposer::class);
        View::composer('*', NoIndexComposer::class);
    }
}
