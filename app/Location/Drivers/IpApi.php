<?php

namespace App\Location\Drivers;

use App\Location\Position;
use App\Location\LocationFluent;

class IpApi extends HttpDriver
{
    /**
     * {@inheritdoc}
     */
    public function url(string $ip): string
    {
        return "http://ip-api.com/json/$ip?fields=status,message,country,countryCode,region,regionName,city,zip,lat,lon,timezone,currency,isp,org,as,query";
    }

    /**
     * {@inheritdoc}
     */
    protected function hydrate(Position $position, LocationFluent $location): Position
    {
        $position->countryName = $location->country;
        $position->countryCode = $location->countryCode;
        $position->regionCode = $location->region;
        $position->regionName = $location->regionName;
        $position->cityName = $location->city;
        $position->zipCode = $location->zip;
        $position->location = $location->city . ', ' . $location->regionName . ', ' . $location->country . ' - ' . $location->zip;
        $position->latitude = (string) $location->lat;
        $position->longitude = (string) $location->lon;
        $position->areaCode = $location->region;
        $position->timezone = $location->timezone;
        $position->currencyCode = $location->currency;
        $position->device = $location->device;
        $position->platform = $location->platform;
        $position->robot = $location->robot;

        return $position;
    }
}
