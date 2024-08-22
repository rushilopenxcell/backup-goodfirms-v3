<?php

namespace App\Models;

/**
 * @property string $state
 */

class State extends App
{
    public static function getCompanyStateId($slug)
    {
        $state = static::getState($slug);

        return $state['id'] ?? false;
    }

    public static function getState($slug): ?array
    {
        $slug = trim(str_replace('-', ' ', $slug));

        if ($slug === 'ontario') {
            $state = self::where([['state', $slug], ['iso2', 'CA']])->first()?->toArray();
        }
        else if ($slug === 'montana') {
            $state = self::where([['state', $slug], ['iso2', 'US']])->first()?->toArray();
        }
        else {
            $state = self::where('state', $slug)->first()?->toArray();
        }

        return $state;
    }
}
