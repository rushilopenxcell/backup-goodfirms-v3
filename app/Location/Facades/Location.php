<?php

namespace App\Location\Facades;

use App\Location\Position;
use App\Location\Drivers\Driver;
use App\Location\LocationManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Driver[] drivers()
 * @method static Position|bool get(string $ip = null)
 * @method static Position|bool info(string $ip = null)
 * @method static void resolveRequestUsing(callable $callback)
 * @method static void setDriver(Driver $driver)
 */
class Location extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return LocationManager::class;
    }
}
