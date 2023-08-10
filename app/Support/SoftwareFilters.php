<?php

namespace App\Support;

use Illuminate\Support\Arr;
use App\Models\SoftwareCategory;
use Illuminate\Support\Facades\Cache;

class SoftwareFilters
{
    public static function getSoftwareFeatures($categorySlug = null)
    {
        $cacheKey = (!is_null($categorySlug) && !empty($categorySlug)) ?  $categorySlug . '-features' : 'features';
        if (!Cache::get($cacheKey)) {

            $softwareCategory = $softwareFeatures = [];

            if (!is_null($categorySlug) && !empty($categorySlug))
                $softwareCategory = SoftwareCategory::where('slug', $categorySlug)->firstOrFail();

            if (isset($softwareCategory->features) && !empty($softwareCategory->features)) {
                $softwareFeatures = $softwareCategory->features;
                Cache::put($cacheKey, $softwareCategory->features);
            }
        } else
            $softwareFeatures = Cache::get($cacheKey);

        return $softwareFeatures;
    }

    public static function getAllowedSoftwareFilters($specificFilter = null, $categorySlug = null)
    {
        $allowedFilters = config('global.allowed_software_filters', []);

        if ($specificFilter == null || $specificFilter == 'features') {

            foreach ($allowedFilters as $index => $filter) {

                if (!is_array($filter)) {

                    if ($filter == 'features') {

                        $allowedFilters['features'] = self::getSoftwareFeatures($categorySlug);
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

    public static function getSelectedFilters($specificFilter = null, $categorySlug = null)
    {
        $selectedFilters = [];
        $allowedFilters = self::getAllowedSoftwareFilters(null, $categorySlug);
        $allowedSelectedFilters = Arr::only(request()->query(), array_keys($allowedFilters));

        if ($specificFilter != null)
            $allowedSelectedFilters = Arr::only($allowedSelectedFilters, $specificFilter);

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
            }
        }

        if ($specificFilter != null)
            return (isset($selectedFilters[$specificFilter])) ? $selectedFilters[$specificFilter] : [];
        else
            return $selectedFilters;
    }

    public static function getOptimizeSelectedFilters($specificFilter = null, $categorySlug = null, $isKey = false): int|array|string
    {
        $optimizedFilters = [];
        $selectedFilters = self::getSelectedFilters($specificFilter, $categorySlug);

        if($specificFilter != null) {
            foreach ($selectedFilters as $index => $selectedFilter) {
                foreach ($selectedFilter as $key => $filter) {
                    $optimizedFilters[$index] = ($isKey) ? $key : $filter;
                }
            }
        } else {
            foreach ($selectedFilters as $index => $selectedFilter) {
                foreach ($selectedFilter as $key => $filters) {
                    foreach ($filters as $filterKey => $filter) {
                        $optimizedFilters[$index][$key] = ($isKey) ? $filterKey : $filter;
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

        return rtrim( rtrim(url()->current(), '/') . '/?' . http_build_query($queryStrings, null, '&', PHP_QUERY_RFC3986), '?');

    }
}
