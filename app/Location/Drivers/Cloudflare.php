<?php

namespace App\Location\Drivers;

use App\Location\Request;
use App\Location\Position;
use Illuminate\Support\Str;
Use Jenssegers\Agent\Agent;
use App\Location\LocationFluent;

class Cloudflare extends Driver
{

    /**
     * {@inheritDoc}
     */
    protected function process(Request $request): LocationFluent|false
    {
        $countryCode = $request->getHeader('cf-ipcountry');

        if (! $countryCode || in_array($countryCode, ['XX', 'T1'])) {
            return false;
        }

        $agent = new Agent();

        return new LocationFluent([
            'country' => config('country.' . Str::lower($countryCode), 'Unknown'),
            'countryCode' => $countryCode,
            'cityName' => $request->getHeader('cf-ipcity'),
            'longitude' => $request->getHeader('cf-iplongitude'),
            'latitude' => $request->getHeader('cf-iplatitude'),
            'region' => $request->getHeader('cf-region'),
            'regionCode' => $request->getHeader('cf-region-code'),
            'postalCode' => $request->getHeader('cf-postal-code'),
            'timezone' => $request->getHeader('cf-timezone'),
            'device' => $agent->deviceType(),
            'platform' => $agent->platform(),
            'robot' => $agent->robot(),
        ]);
    }

    /**
     * {@inheritDoc}
     */
    protected function hydrate(Position $position, LocationFluent $location): Position
    {
        $position->countryName = $location->country;
        $position->countryCode = $location->countryCode;
        $position->isoCode = $location->countryCode;
        $position->cityName = $location->cityName;
        $position->location = $location->cityName . ', ' . $location->region . ', ' . $location->country . ' - ' . $location->postalCode;
        $position->longitude = $location->longitude;
        $position->latitude = $location->latitude;
        $position->regionName = $location->region;
        $position->regionCode = $location->regionCode;
        $position->postalCode = $location->postalCode;
        $position->timezone = $location->timezone;
        $position->device = $location->device;
        $position->platform = $location->platform;
        $position->robot = $location->robot;

        return $position;
    }
}
