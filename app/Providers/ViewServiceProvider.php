<?php

namespace App\Providers;

use App\View\Composers\MetaComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\View\Composers\MetaImageComposer;
use App\View\Composers\MobileAgentComposer;
use App\View\Composers\EventComposer;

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
    }
}
