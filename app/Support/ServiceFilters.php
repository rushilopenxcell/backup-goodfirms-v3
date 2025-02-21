<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Country;
use App\Models\Industry;
use App\Models\Location;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\VarDumper\VarDumper;

class ServiceFilters
{
    public static function getServiceLocations(): array
    {
        if (!Cache::get('service_locations')) {

            $locations = Location::where('country_name', '!=', '')
                ->distinct()
                ->get(['country_name'])
                ->pluck('country_name')
                ->toArray();

            if (!empty($locations)) {

                $countries = Country::select(['iso2', 'short_name'])
                    ->whereIn('iso2', $locations)
                    ->orderBy('short_name')
                    ->get()
                    ->pluck('short_name', 'iso2')
                    ->toArray();

                $countries = array_change_key_case($countries, CASE_LOWER);
            } else
                $countries = [];

            Cache::put('service_locations', $countries);
        } else
            $countries = Cache::get('service_locations');

        return $countries;
    }

    public static function getServiceCategories()
    {
        if (!Cache::get('service_categories')) {

            $categories = Category::where('is_active', '=', 1)
                ->whereNotIn('id', [38, 15,4])
                ->pluck('name', 'id')
                ->toArray();

            Cache::put('service_categories', $categories);
        } else
            $categories = Cache::get('service_categories');

        return $categories;
    }

    public static function getServiceIndustries(): array
    {
        if (empty(Cache::get('industries', []))) {

            $industriesList = Industry::all('id', 'name')
                ->pluck('name', 'id')
                ->toArray();

            Cache::put('industries', $industriesList);
        } else
            $industriesList = Cache::get('industries', []);

        return $industriesList;
    }

    public static function getAllowedServiceFilters($specificFilter = null)
    {
        $allowedFilters = config('global.allowed_service_filters', []);

        if ($specificFilter == null || ($specificFilter == 'industry' || $specificFilter == 'services' || $specificFilter == 'locations')) {

            foreach ($allowedFilters as $index => $filter) {

                if (!is_array($filter)) {

                    if ($filter == 'locations') {

                        $allowedFilters['locations'] = self::getServiceLocations();
                        unset($allowedFilters[$index]);
                    } else if ($filter == 'industry') {

                        $allowedFilters['industry'] = self::getServiceIndustries();
                        unset($allowedFilters[$index]);
                    } else if ($filter == 'services') {

                        $allowedFilters['services'] = self::getServiceCategories();
                        unset($allowedFilters[$index]);
                    }
                }
            }
        }

        if ($specificFilter != null)
            return (isset($allowedFilters[$specificFilter])) ? $allowedFilters[$specificFilter] : [];
        else
            return $allowedFilters;
    }

    public static function getSelectedFilters($specificFilter = null, $excludeFilters = [])
    {
        $selectedFilters = [];
        $allowedFilters = self::getAllowedServiceFilters();
        $allowedSelectedFilters = Arr::only(request()->query(), array_keys($allowedFilters));

        if ($specificFilter != null)
            $allowedSelectedFilters = Arr::only($allowedSelectedFilters, $specificFilter);

        if(!empty($excludeFilters))
            $allowedSelectedFilters = Arr::except($allowedSelectedFilters, $excludeFilters);

        foreach ($allowedSelectedFilters as $index => $filters) {

            if (is_array($filters)) {

                foreach ($filters as $key => $filter) {

                    switch ($index) {

                        case (isset($allowedFilters[$index])) :

                            if (in_array($filter, $allowedFilters[$index])) {
                                if (isset($allowedFilters[$index][$filter]))
                                    $selectedFilters[$index][$key][$allowedFilters[$index][$filter]] = $allowedFilters[$index][$filter];
                            } elseif (array_key_exists($filter, $allowedFilters[$index])) {
                                if (isset($allowedFilters[$index][$filter]))
                                    $selectedFilters[$index][$key][ array_search($allowedFilters[$index][$filter], $allowedFilters[$index])] = $allowedFilters[$index][$filter];
                            }
                            break;
                    }
                }
            } else {

                switch ($index) {

                    case (isset($allowedFilters[$index]) && array_key_exists($filters, $allowedFilters[$index])) :

                        if ($index == 'reviews' && array_search($allowedFilters[$index][$filters], $allowedFilters[$index]) != 'all')
                            $selectedFilters[$index][0][ array_search($allowedFilters[$index][$filters], $allowedFilters[$index])] = $allowedFilters[$index][$filters];

                        break;
                }
            }
        }

        if ($specificFilter != null)
            return (isset($selectedFilters[$specificFilter])) ? $selectedFilters[$specificFilter] : [];
        else
            return $selectedFilters;
    }

    public static function getOptimizeSelectedFilters($specificFilter = null, $isKey = false): int|array|string
    {
        $optimizedFilters = [];
        $selectedFilters = self::getSelectedFilters($specificFilter);

        if($specificFilter != null) {
            foreach ($selectedFilters as $index => $selectedFilter) {
                foreach ($selectedFilter as $key => $filter) {
                    if( $specificFilter == 'reviews' ) {
                        if ($key != 'all')
                            $optimizedFilters = $key;
                    } else
                        $optimizedFilters[$index] = ($isKey) ? $key : $filter;
                }
            }
        } else {
            foreach ($selectedFilters as $index => $selectedFilter) {
                foreach ($selectedFilter as $key => $filters) {
                    foreach ($filters as $filterKey => $filter) {
                        if( $index == 'reviews' ) {
                            if ($filterKey != 'all')
                                $optimizedFilters[$index] = $filterKey;
                        } else {
                            $optimizedFilters[$index][$key] = ($isKey) ? $filterKey : $filter;
                        }
                    }
                }
            }
        }

        return $optimizedFilters;
    }

    public static function getTotalSelectedFilters($selectedFilters = []): int
    {
        $totalSelectedFilters = 0;
        foreach($selectedFilters as $selectedFilter) {
            $totalSelectedFilters += (is_array($selectedFilter)) ? self::getTotalSelectedFilters($selectedFilter) : 1;
        }

        return $totalSelectedFilters;
    }

    public static function generateFilterUrl($slug = '', $position = null): string
    {
        $queryStrings = request()->query();

        if( array_key_exists( $slug , $queryStrings ) ) {
            if( is_array($queryStrings[$slug]) && ($position != null || $position == 0))
                unset( $queryStrings[$slug][$position] );
            else
                unset( $queryStrings[$slug] );
        }

        return rtrim( url()->current() . '?' . http_build_query($queryStrings, null, '&', PHP_QUERY_RFC3986), '?');

    }
}
