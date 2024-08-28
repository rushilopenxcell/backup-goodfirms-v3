<?php

namespace App\Location\Drivers;

use App\Location\Position;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;

class IpInfo extends HttpDriver
{
    /**
     * {@inheritdoc}
     */
    public function url(string $ip): string
    {
        $url = "http://ipinfo.io/$ip";

        if ($token = config('location.ipinfo.token')) {
            $url .= '?token='.$token;
        }

        return $url;
    }

    /**
     * {@inheritdoc}
     */
    protected function hydrate(Position $position, Fluent $location): Position
    {
        $position->countryName = config('country.' . Str::lower($location->country), 'Unknown');
        $position->countryCode = $location->country;
        $position->regionName = $location->region;
        $position->cityName = $location->city;
        $position->zipCode = $location->postal;
        $position->location = $location->city . ', ' . $location->region . ', ' . $position->countryName . ' - ' . $location->postal;
        $position->timezone = $location->timezone;
        $position->device = $location->device;
        $position->platform = $location->platform;
        $position->robot = $location->robot;

        if ($location->loc) {
            $coords = explode(',', $location->loc);

            if (array_key_exists(0, $coords)) {
                $position->latitude = $coords[0];
            }

            if (array_key_exists(1, $coords)) {
                $position->longitude = $coords[1];
            }
        }

        return $position;
    }
}
