<?php

namespace App\Models;

use App\Support\ArrayUtility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends App
{
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_name', 'iso2')
            ->withDefault(function (Country $country) {
                $country->iso2 = '';
                $country->short_name = '';
            });
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id')
            ->withDefault(function (State $state, Location $location) {
                $state->state = $location->state;
            });
    }

    public function town(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id')
            ->withDefault(function (City $city, Location $location) {
                $city->city = $location->city;
            });
    }

    public static function getCityId($slug): array
    {
        if ($slug !== 'portland-maine' && $slug !== 'st-louis' && $slug !== 'cluj-napoca' && $slug !== 'winston-salem' && $slug !== 'columbia-south-carolina' && $slug !== 'birmingham-usa' && $slug !== 'santa-clara') {
            $slug = trim(str_replace('-', ' ', $slug));
        }

        if ($slug === 'kiev') {
            $slug = 'Kyiv';
        }

        if ($slug === 'san francisco') {
            $city = City::where([['city', $slug], ['state', 'California']])->first()?->toArray();
        }
        else if ($slug === 'austin') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'rochester') {
            $city = City::where([['city', $slug], ['state', 'New York']])->first()?->toArray();
        }
        else if ($slug === 'providence') {
            $city = City::where([['city', $slug], ['state', 'Rhode Island']])->first()?->toArray();
        }
        else if ($slug === 'houston') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'kansas city') {
            $city = City::where([['city', $slug], ['state', 'Missouri']])->first()?->toArray();
        }
        else if ($slug === 'dallas') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'miami') {
            $city = City::where([['city', $slug], ['state', 'Florida']])->first()?->toArray();
        }
        else if ($slug === 'portland') {
            $city = City::where([['city', $slug], ['state', 'Oregon']])->first()?->toArray();
        }
        else if ($slug === 'san antonio') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'richmond') {
            $city = City::where([['city', $slug], ['state', 'Virginia']])->first()?->toArray();
        }
        else if ($slug === 'boston') {
            $city = City::where([['city', $slug], ['state', 'Massachusetts']])->first()?->toArray();
        }
        else if ($slug === 'bellevue') {
            $city = City::where([['city', $slug], ['state', 'Washington']])->first()?->toArray();
        }
        else if ($slug === 'charlotte') {
            $city = City::where([['city', $slug], ['state', 'North Carolina']])->first()?->toArray();
        }
        else if ($slug === 'cleveland') {
            $city = City::where([['city', $slug], ['state', 'Ohio']])->first()?->toArray();
        }
        else if ($slug === 'san jose') {
            $city = City::where([['city', $slug], ['state', 'California']])->first()?->toArray();
        }
        else if ($slug === 'buffalo') {
            $city = City::where([['city', $slug], ['state', 'New York']])->first()?->toArray();
        }
        else if ($slug === 'columbus') {
            $city = City::where([['city', $slug], ['state', 'Ohio']])->first()?->toArray();
        }
        else if ($slug === 'jacksonville') {
            $city = City::where([['city', $slug], ['state', 'Florida']])->first()?->toArray();
        }
        else if ($slug === 'nashville') {
            $city = City::where([['city', $slug], ['state', 'Tennessee']])->first()?->toArray();
        }
        else if ($slug === 'louisville') {
            $city = City::where([['city', $slug], ['state', 'Kentucky']])->first()?->toArray();
        }
        else if ($slug === 'minneapolis') {
            $city = City::where([['city', $slug], ['state', 'Minnesota']])->first()?->toArray();
        }
        else if ($slug === 'el paso') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'bridgeport') {
            $city = City::where([['city', $slug], ['state', 'Connecticut']])->first()?->toArray();
        }
        else if ($slug === 'santa rosa') {
            $city = City::where([['city', $slug], ['state', 'California']])->first()?->toArray();
        }
        else if ($slug === 'fresno') {
            $city = City::where([['city', $slug], ['state', 'California']])->first()?->toArray();
        }
        else if ($slug === 'charleston') {
            $city = City::where([['city', $slug], ['state', 'South Carolina']])->first()?->toArray();
        }
        else if ($slug === 'vancouver') {
            $city = City::where([['city', $slug], ['state', 'British Columbia']])->first()?->toArray();
        }
        else if ($slug === 'lyon') {
            $city = City::where([['city', $slug], ['state', 'Auvergne Rhone Alpes']])->first()?->toArray();
        }
        else if ($slug === 'lille') {
            $city = City::where([['city', $slug], ['state', 'Hauts-de-France']])->first()?->toArray();
        }
        else if ($slug === 'frankfurt') {
            $city = City::where([['city', $slug], ['state', 'Hessen']])->first()?->toArray();
        }
        else if ($slug === 'berlin') {
            $city = City::where([['city', $slug], ['state', 'Berlin']])->first()?->toArray();
        }
        else if ($slug === 'madrid') {
            $city = City::where([['city', $slug], ['state', 'Madrid']])->first()?->toArray();
        }
        else if ($slug === 'london') {
            $city = City::where([['city', $slug], ['state', 'London']])->first()?->toArray();
        }
        else if ($slug === 'manchester') {
            $city = City::where([['city', $slug], ['state', 'England']])->first()?->toArray();
        }
        else if ($slug === 'leeds') {
            $city = City::where([['city', $slug], ['state', 'West Yorkshire']])->first()?->toArray();
        }
        else if ($slug === 'athens') {
            $city = City::where([['city', $slug], ['state', 'Attica']])->first()?->toArray();
        }
        else if ($slug === 'milan') {
            $city = City::where([['city', $slug], ['state', 'Lombardy']])->first()?->toArray();
        }
        else if ($slug === 'paris') {
            $city = City::where([['city', $slug], ['state', 'Paris']])->first()?->toArray();
        }
        else if ($slug === 'birmingham') {
            $city = City::where([['city', $slug], ['state', 'West Midlands']])->first()?->toArray();
        }
        else if ($slug === 'buenos aires') {
            $city = City::where([['city', $slug], ['state', 'Buenos Aires']])->first()?->toArray();
        }
        else if ($slug === 'san diego') {
            $city = City::where([['city', $slug], ['state', 'California']])->first()?->toArray();
        }
        else if ($slug === 'victoria') {
            $city = City::where([['city', $slug], ['state', 'British Columbia']])->first()?->toArray();
        }
        else if ($slug === 'jackson') {
            $city = City::where([['city', $slug], ['state', 'Mississippi']])->first()?->toArray();
        }
        else if ($slug === 'greenville') {
            $city = City::where([['city', $slug], ['state', 'South Carolina']])->first()?->toArray();
        }
        else if ($slug === 'madison') {
            $city = City::where([['city', $slug], ['state', 'Wisconsin']])->first()?->toArray();
        }
        else if ($slug === 'palo alto') {
            $city = City::where([['city', $slug], ['state', 'California']])->first()?->toArray();
        }
        else if ($slug === 'wilmington') {
            $city = City::where([['city', $slug], ['state', 'North Carolina']])->first()?->toArray();
        }
        else if ($slug === 'albany') {
            $city = City::where([['city', $slug], ['state', 'New York']])->first()?->toArray();
        }
        else if ($slug === 'huntsville') {
            $city = City::where([['city', $slug], ['state', 'Alabama']])->first()?->toArray();
        }
        else if ($slug === 'santa barbara') {
            $city = City::where([['city', $slug], ['state', 'California']])->first()?->toArray();
        }
        else if ($slug === 'lancaster') {
            $city = City::where([['city', $slug], ['state', 'Pennsylvania']])->first()?->toArray();
        }
        else if ($slug === 'morristown') {
            $city = City::where([['city', $slug], ['state', 'New Jersey']])->first()?->toArray();
        }
        else if ($slug === 'naples') {
            $city = City::where([['city', $slug], ['state', 'Florida']])->first()?->toArray();
        }
        else if ($slug === 'princeton') {
            $city = City::where([['city', $slug], ['state', 'New Jersey']])->first()?->toArray();
        }
        else if ($slug === 'springfield') {
            $city = City::where([['city', $slug], ['state', 'Missouri']])->first()?->toArray();
        }
        else if ($slug === 'concord') {
            $city = City::where([['city', $slug], ['state', 'New Hampshire']])->first()?->toArray();
        }
        else if ($slug === 'fayetteville') {
            $city = City::where([['city', $slug], ['state', 'North Carolina']])->first()?->toArray();
        }
        else if ($slug === 'norfolk') {
            $city = City::where([['city', $slug], ['state', 'Virginia']])->first()?->toArray();
        }
        else if ($slug === 'peoria') {
            $city = City::where([['city', $slug], ['state', 'Illinois']])->first()?->toArray();
        }
        else if ($slug === 'stamford') {
            $city = City::where([['city', $slug], ['state', 'Connecticut']])->first()?->toArray();
        }
        else if ($slug === 'augusta') {
            $city = City::where([['city', $slug], ['state', 'Georgia']])->first()?->toArray();
        }
        else if ($slug === 'macon') {
            $city = City::where([['city', $slug], ['state', 'Georgia']])->first()?->toArray();
        }
        else if ($slug === 'roseland') {
            $city = City::where([['city', $slug], ['state', 'New Jersey']])->first()?->toArray();
        }
        else if ($slug === 'manila') {
            $city = City::where([['city', $slug], ['state', 'Metro Manila']])->first()?->toArray();
        }
        else if ($slug === 'sheffield') {
            $city = City::where([['city', $slug], ['state', 'England']])->first()?->toArray();
        }
        else if ($slug === 'glasgow') {
            $city = City::where([['city', $slug], ['state', 'Scotland']])->first()?->toArray();
        }
        else if ($slug === 'bradford') {
            $city = City::where([['city', $slug], ['state', 'West Yorkshire']])->first()?->toArray();
        }
        else if ($slug === 'hamilton') {
            $city = City::where([['city', $slug], ['state', 'Ontario']])->first()?->toArray();
        }
        else if ($slug === 'halifax') {
            $city = City::where([['city', $slug], ['state', 'Nova Scotia']])->first()?->toArray();
        }
        else if ($slug === 'norwich') {
            $city = City::where([['city', $slug], ['state', 'England']])->first()?->toArray();
        }
        else if ($slug === 'lincoln') {
            $city = City::where([['city', $slug], ['state', 'Nebraska']])->first()?->toArray();
        }
        else if ($slug === 'perth') {
            $city = City::where([['city', $slug], ['state', 'Western Australia']])->first()?->toArray();
        }
        else if ($slug === 'toledo') {
            $city = City::where([['city', $slug], ['state', 'Ohio']])->first()?->toArray();
        }
        else if ($slug === 'dhaka') {
            $city = City::where([['city', $slug], ['state', 'Dhaka']])->first()?->toArray();
        }
        else if ($slug === 'surrey') {
            $city = City::where([['city', $slug], ['state', 'British Columbia']])->first()?->toArray();
        }
        else if ($slug === 'laredo') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'midland') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'lansing') {
            $city = City::where([['city', $slug], ['state', 'Michigan']])->first()?->toArray();
        }
        else if ($slug === 'newcastle') {
            $city = City::where([['city', $slug], ['state', 'New South Wales']])->first()?->toArray();
        }
        else if ($slug === 'helena') {
            $city = City::where([['city', $slug], ['state', 'Montana']])->first()?->toArray();
        }
        else if ($slug === 'arlington') {
            $city = City::where([['city', $slug], ['state', 'Texas']])->first()?->toArray();
        }
        else if ($slug === 'birmingham-usa') {
            $city = City::where([['city', 'Birmingham'], ['state', 'Alabama']])->first()?->toArray();
        }
        else if ($slug === 'columbia-south-carolina') {
            $city = City::where([['city', 'Columbia'], ['state', 'South Carolina']])->first()?->toArray();
        }
        else if ($slug === 'bangalore') {
            $city = City::where([['city', 'bengaluru'], ['state', 'Karnataka']])->first()?->toArray();
        }
        else if ($slug === 'portland-maine') {
            $city = City::where([['city', 'Portland'], ['state', 'Maine']])->first()?->toArray();
        }
        else if ($slug === 'st-louis') {
            $city = City::where([['city', 'St. Louis'], ['state', 'Missouri']])->first()?->toArray();
        }
        else if ($slug === 'santa-clara') {
            $city = City::where([['city', 'Santa Clara'], ['state', 'California']])->first()?->toArray();
        }
        else {
            $city = City::where('city', $slug)->first()?->toArray();
        }

        return $city;
    }

    public static function getLocationOfCompanyByCityId($slug)
    {
        $city = static::getCityId($slug);

        return $city['id'] ?? false;
    }

    public static function getCompanyLocation($companiesListIds, $sectionSlug, $slug, $countrySlug = ''): array
    {
        if ($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city') {

            $companiesLocations = [];

            if ($sectionSlug === 'country') {

                $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa');
                $slug = strtolower($slug);
                if (in_array($slug, $specialCountries)) {
                    $slug = array_search($slug, $specialCountries);
                }
                else if (strlen($slug) > 2) {
                    $slug = Country::select(['iso2'])->where('short_name', trim(str_replace('-', ' ', $slug)))->pluck('iso2')->first();
                }

                $countryName = $slug;
                if ($countrySlug) {
                    $countryName = $countrySlug;
                }

                $companiesLocations = self::whereIn('locations.company_profile_id', $companiesListIds)
                    ->where([
                        ['locations.country_name', strtolower($countryName)],
                        ['locations.is_primary', 1],
                        ['locations.city_id', '>', 0]
                    ])
                    ->leftJoin('cities', function($join) {
                        return $join->on('cities.id', '=', 'locations.city_id');
                    })
                    ->orderBy('postal_code')
                    ->get(['locations.state_id', 'locations.city_id', 'locations.country_name', 'locations.postal_code', 'locations.street', 'company_profile_id', 'cities.city', 'cities.state'])
                    ->toArray();
            } else if ($sectionSlug === 'state') {

                $state = State::getState($slug);
                $stateId = (!empty($state) && !empty($state['id'])) ? $state['id'] : 0;

                $companiesLocations = self::whereIn('locations.company_profile_id', $companiesListIds)
                    ->where([
                        ['locations.state_id', $stateId],
                        ['locations.is_primary', 1],
                        ['locations.city_id', '>', 0]
                    ])
                    ->leftJoin('cities', function($join) {
                        return $join->on('cities.id', '=', 'locations.city_id');
                    })
                    ->orderBy('postal_code')
                    ->get(['locations.state_id', 'locations.city_id', 'locations.country_name', 'locations.company_profile_id', 'locations.postal_code', 'locations.street', 'cities.city', 'cities.state'])
                    ->toArray();

            } else if ($sectionSlug === 'city') {

                if ($slug === 'portland-maine') {
                    $cityId = static::getCityId('portland-maine');
                }
                else if ($slug === 'st-louis') {
                    $cityId = static::getCityId('st-louis');
                }
                else if ($slug === 'cluj-napoca') {
                    $cityId = static::getCityId('cluj-napoca');
                }
                else if ($slug === 'winston-salem') {
                    $cityId = static::getCityId('winston-salem');
                }
                else if ($slug === 'columbia-south-carolina') {
                    $cityId = static::getCityId('columbia-south-carolina');
                }
                else if ($slug === 'birmingham-usa') {
                    $cityId = static::getCityId('birmingham-usa');
                }
                else if ($slug === 'kiev') {
                    $cityId = static::getCityId('kyiv');
                }
                else if ($slug === 'santa-clara') {
                    $cityId = static::getCityId('santa-clara');
                }
                else {

                    $newSlug = trim(str_replace('-', ' ', $slug));
                    $cityId = static::getCityId($newSlug);
                }

                $companiesLocations = self::whereIn('locations.company_profile_id', $companiesListIds)
                    ->where([
                        ['locations.is_primary', 1],
                        ['locations.city_id', $cityId['id']]
                    ])
                    ->leftJoin('cities', function($join) {
                        return $join->on('cities.id', '=', 'locations.city_id');
                    })
                    ->get(['locations.state_id', 'locations.city_id', 'locations.country_name', 'locations.company_profile_id', 'locations.postal_code', 'locations.street', 'cities.city', 'cities.state'])
                    ->toArray();
            }

            $companiesLocations = ArrayUtility::combine($companiesLocations, '{n}.company_profile_id', '{n}');
        } else {

            $finalLocations = [];
            $companiesLocations = self::whereIn('company_profile_id', $companiesListIds)
                ->where([
                    ['is_primary', 1],
                    ['city_id', '>', 0]
                ])
                ->leftJoin('cities', function($join) {
                    return $join->on('cities.id', '=', 'locations.city_id');
                })
                ->orderByRaw('FIELD(position,1,2,3,4,0)')
                ->orderByDesc('postal_code')
                ->get(['locations.company_profile_id', 'locations.country_name', 'locations.postal_code', 'locations.street', 'cities.city', 'cities.state'])
                ->toArray();

            foreach($companiesLocations as $location) {
                if(empty($finalLocations[$location['company_profile_id']])) {
                    $finalLocations[$location['company_profile_id']] = $location;
                } else if(($finalLocations[$location['company_profile_id']]['country_name'] !== 'us' && $location['country_name'] === 'us') && !in_array($location['company_profile_id'], config('global.display_primary_location', []), true)) {
                    $finalLocations[$location['company_profile_id']] = $location;
                }
            }

            $companiesLocations = $finalLocations;
        }

        return $companiesLocations;
    }

    public static function getCompanyDetailLocations(CompanyProfile|CompanyProfileModal|Builder|Model $companyProfile): Collection
    {
        return $companyProfile
            ->locations()
            ->where('country_name', '!=', '')
            ->where('street', '!=', '')
            ->with(['province', 'town'])
            ->get();
    }

    public static function getIndustryCompanyLocation($companiesId = []): array
    {
        $finalLocations = [];
        $companiesLocations = self::whereIn('locations.company_profile_id', $companiesId)
            ->where([
                ['locations.is_primary', 1],
                ['locations.city_id', '>', 0]
            ])
            ->leftJoin('cities', function($join) {
                return $join->on('cities.id', '=', 'locations.city_id');
            })
            ->orderByRaw('FIELD(locations.position,1,2,3,4,0)')
            ->orderByDesc('locations.postal_code')
            ->get(['locations.company_profile_id', 'locations.country_name', 'cities.city', 'cities.state'])
            ->toArray();

        foreach($companiesLocations as $location) {
            if(empty($finalLocations[$location['company_profile_id']])) {
                $finalLocations[$location['company_profile_id']] = $location;
            } else if(($finalLocations[$location['company_profile_id']]['country_name'] !== 'us' && $location['country_name'] === 'us') && !in_array($location['company_profile_id'], config('global.display_primary_location', []), true)) {
                $finalLocations[$location['company_profile_id']] = $location;
            }
        }

        return $finalLocations;
    }

    public function getCityAndState(): Model|Builder|null
    {
        return City::where('id', $this->city_id)
            ->orWhere('city', $this->city)
            ->Where('state_id', $this->state_id)
            ->orWhere('state', $this->state)
            ->first(['city', 'state']);
    }
}
