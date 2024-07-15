<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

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
        'service_focus'
    ];

    public static function getServiceAndFocusPercentage(array $companiesListIds = [], array|Menu $menu = [], string $sectionSlug = ''): array
    {
        $isOnlyParent = false;
        if (($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city') && $menu['is_child'] === 0) {
            $isOnlyParent = true;
        }

        if($menu['is_parent'] === 1 || $isOnlyParent) {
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
        }
        else {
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
