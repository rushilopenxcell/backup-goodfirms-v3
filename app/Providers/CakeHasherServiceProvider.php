<?php

namespace App\Providers;

use App\Hashing\CakeHasher;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;

class CakeHasherServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Hash::extend( 'cake', static function () {
            return new CakeHasher( config('hashing.cake') );
        });
    }
}
