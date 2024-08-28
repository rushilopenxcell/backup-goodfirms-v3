<?php

namespace App\Location\Drivers;

use App\Location\Position;
use App\Location\LocationFluent;

class Ip2locationio extends HttpDriver
{
    /**
     * {@inheritdoc}
     */
    public function url(string $ip): string
    {
        $url = "https://api.ip2location.io/?ip=$ip";

        if ($token = config('location.ip2locationio.token')) {
            $url .= '&key='.$token;
        }

        return $url;
    }

    /**
     * {@inheritdoc}
     */
    protected function hydrate(Position $position, LocationFluent $location): Position
    {
        $position->countryName = $location->country_name;
        $position->countryCode = $location->country_code;
        $position->regionCode = $location->region['code'] ?? null;
        $position->regionName = $location->region_name;
        $position->cityName = $location->city_name;
        $position->zipCode = $location->zip_code;
        $position->postalCode = $location->zip_code;
        $position->latitude = (string) $location->latitude;
        $position->longitude = (string) $location->longitude;
        $position->timezone = $location->time_zone;
        $position->location = $location->city_name . ', ' . $location->region_name . ', ' . $location->country_name . ' - ' . $location->zip_code;
        $position->currencyCode = $location->country['currency']['code'] ?? null;
        $position->metroCode = $location->geotargeting['metro'] ?? null;
        $position->areaCode = $location->area_code ?? null;
        $position->isp = $location->isp ?? null;
        $position->asn = $location->asn ?? null;
        $position->asName = $location->as ?? null;
        $position->domain = $location->domain ?? null;
        $position->netSpeed = $location->net_speed ?? null;
        $position->iddCode = $location->idd_code ?? null;
        $position->weatherStationCode = $location->weather_station_code ?? null;
        $position->weatherStationName = $location->weather_station_name ?? null;
        $position->mcc = $location->mcc ?? null;
        $position->mnc = $location->mnc ?? null;
        $position->mobileBrand = $location->mobile_brand ?? null;
        $position->elevation = $location->elevation ?? null;
        $position->usageType = $location->usage_type ?? null;
        $position->addressType = $location->address_type ?? null;
        $position->isProxy = $location->is_proxy ?? null;
        $position->device = $location->device;
        $position->platform = $location->platform;
        $position->robot = $location->robot;

        return $position;
    }
}
