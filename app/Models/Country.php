<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property string $iso2
 * @property string $short_name
 */

class Country extends App
{
    /**
     * Get the user's profile picture.
     *
     * @return Attribute
     */
    protected function fullName(): Attribute
    {
        return Attribute::make(
            get: static fn($value) => @(config('country', []))[$value],
        );
    }

    public static function getCountryNameByISO2($iso2)
    {
        return self::query()->where('iso2', $iso2)->first()->short_name;

    }

    /**
     * Get a key-value array of countries with iso2 as key and short_name as value.
     *
     * @return array
     */
    public static function getCountryList(): array
    {
        return self::pluck('short_name', 'iso2')->toArray();
    }
}
