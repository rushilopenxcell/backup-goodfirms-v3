<?php

namespace App\Analytics\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @mixin \App\Analytics\Analytics
 */
class Analytics extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'goodfirms-analytics';
    }
}
