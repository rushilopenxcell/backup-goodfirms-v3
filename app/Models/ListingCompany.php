<?php

namespace App\Models;

use App\Support\ArrayUtility;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Symfony\Component\VarDumper\VarDumper;

class ListingCompany extends App
{
    protected $fillable = [
        'total_reviews',
        'final_average_rating',
        'id',
        'company_name',
        'slug',
        'total_employees',
        'hourly_rate',
        'company_pic',
        'tagline',
        'sponsor_type',
        'is_verified',
        'website',
        'founded_year',
        'position',
        'profile_url',
        'sponsor_profile_url',
        'description',
        'review',
        'review_summary',
        'location',
        'service_focus',
        'industries',
        'clients'
    ];

    public static function getNonSponsorCompaniesServiceAndFocusPercentage(array $companiesListIds = [], array|Menu $menu = [], bool $isOnlyParent = false): array
    {
        if ($isOnlyParent) {
            $percentage = UsersFocus::select([
                'users_foci.company_profile_id',
                'categories.name as name',
                'users_foci.percentage'
            ])
                ->leftJoin('categories', function ($join) {
                    $join->on('categories.id', '=', 'users_foci.category_id');
                })
                ->whereIn('users_foci.company_profile_id', $companiesListIds)
                ->where([
                    'users_foci.category_id' => $menu['category_id'],
                    'users_foci.is_parent' => 1
                ])
                ->get();
        } else {
            $percentage = UsersFocus::select([
                    'users_foci.company_profile_id',
                    DB::raw('IF(foci.name IS NULL, categories.name, foci.name) AS name'),
                    'users_foci.percentage'
                ])
                ->leftJoin('categories', function ($join) {
                    $join->on('categories.id', '=', 'users_foci.category_id');
                })
                ->leftJoin('foci', function ($join) {
                    $join->on('foci.id', '=', 'users_foci.focus_id');
                })
                ->whereIn('users_foci.company_profile_id', $companiesListIds)
                ->where(static function ($query) use ($menu) {
                    $query->where([
                            'users_foci.category_id' => $menu['category_id'],
                            'users_foci.is_parent' => 1
                        ])
                        ->orWhere(function ($orQuery) use ($menu) {
                            $orQuery->where([
                                'users_foci.category_id' => $menu['category_id'],
                                'users_foci.focus_id' => ($menu['is_child']) ? $menu['parent_focus_id'] : $menu['focus_id'],
                                'users_foci.is_parent' => 0
                            ]);
                        });
                })
                ->get();
        }
        return $percentage->groupBy('company_profile_id')->toArray();
    }

    public static function getSponsorCompaniesServiceAndFocusPercentage(array $sponsorCompaniesIds = [], array|Menu $menu = [], bool $isOnlyParent = false): array
    {
        $allCompaniesServiceAndFocus = UsersFocus::select([
                'users_foci.company_profile_id',
                'users_foci.category_id',
                'users_foci.is_parent',
                DB::raw('IF(users_foci.is_parent, categories.id, IF(foci.name IS NULL, categories.id, foci.id)) AS current_id'),
                DB::raw('IF(users_foci.is_parent, categories.name, IF(foci.name IS NULL, categories.name, foci.name)) AS name'),
                'users_foci.percentage'
            ])
            ->leftJoin('categories', function ($join) {
                $join->on('categories.id', '=', 'users_foci.category_id');
            })
            ->leftJoin('foci', function ($join) {
                $join->on('foci.id', '=', 'users_foci.focus_id');
            })
            ->whereIn('users_foci.company_profile_id', $sponsorCompaniesIds)
            ->orderByRaw('`users_foci`.`is_parent` DESC, FIELD(`users_foci`.`category_id`,' . $menu['category_id'] . ') DESC, FIELD(`users_foci`.`focus_id`,' . (($menu['is_child']) ? $menu['parent_focus_id'] : $menu['focus_id']) . ') DESC, `users_foci`.`percentage` DESC')
            ->get()
            ->groupBy(['company_profile_id', 'category_id'])
            ->toArray();

        return Arr::map($allCompaniesServiceAndFocus, static function ($companyServiceAndFocus) use ($menu, $isOnlyParent) {
            return Arr::map($companyServiceAndFocus, static function ($serviceOrFocus) use ($menu, $isOnlyParent) {
                return Arr::map($serviceOrFocus, static function ($child) use ($menu, $isOnlyParent) {
                    if($isOnlyParent) {
                        $child['is_show'] = ($child['is_parent'] === 1 && ($child['current_id'] === $menu['category_id']));
                    } else if(($child['is_parent'] === 1 && $child['current_id'] === $menu['category_id']) || ($child['is_parent'] !== 1 && $child['current_id'] === (($menu['is_child']) ? $menu['parent_focus_id'] : $menu['focus_id']))) {
                        $child['is_show'] = true;
                    } else {
                        $child['is_show'] = false;
                    }
                    unset($child['company_profile_id'], $child['category_id'], $child['current_id']);
                    return $child;
                });
            });
        });
    }

    public static function getServiceAndFocusPercentage(array $companiesListIds = [], array $sponsorCompaniesIds = [], array|Menu $menu = [], string $sectionSlug = ''): array
    {
        $isOnlyParent = false;
        if (($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city') && $menu['is_child'] === 0) {
            $isOnlyParent = true;
        }

        $isOnlyParent = ($menu['is_parent'] === 1 || $isOnlyParent);

        if(!in_array($menu['category_id'], config('global.listing_tab_categories', []), true)) {
            return self::getNonSponsorCompaniesServiceAndFocusPercentage($companiesListIds, $menu, $isOnlyParent);
        }

        if(!empty($sponsorCompaniesIds)) {
            $nonSponsorCompaniesIds = array_values(array_diff($companiesListIds,$sponsorCompaniesIds));
            $sponsorCompaniesServiceAndFocus = self::getSponsorCompaniesServiceAndFocusPercentage($sponsorCompaniesIds, $menu, $isOnlyParent);
            $nonSponsorCompaniesServiceAndFocus =  self::getNonSponsorCompaniesServiceAndFocusPercentage($nonSponsorCompaniesIds, $menu, $isOnlyParent);
            return $sponsorCompaniesServiceAndFocus + $nonSponsorCompaniesServiceAndFocus;
        }

        return self::getNonSponsorCompaniesServiceAndFocusPercentage($companiesListIds, $menu, $isOnlyParent);
    }

    public static function getIndustryServiceAndFocusPercentage(array $companiesListIds = [], array|IndustryMenu $menu = []): array
    {
        $percentage = UsersFocus::select([
            'users_foci.company_profile_id',
            'categories.name as name',
            'users_foci.percentage'
        ])
            ->leftJoin('categories', function ($join) {
                $join->on('categories.id', '=', 'users_foci.category_id');
            })
            ->whereIn('users_foci.company_profile_id', $companiesListIds)
            ->where([
                'users_foci.category_id' => $menu['category_id'],
                'users_foci.is_parent' => 1
            ])
            ->get();

        return $percentage->groupBy('company_profile_id')->toArray();
    }
}
