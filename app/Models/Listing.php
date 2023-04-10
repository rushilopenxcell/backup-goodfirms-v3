<?php

namespace App\Models;

use App\Support\ArrayUtility;

class Listing extends App
{
    public static function localOrderBYField(): array
    {
        if (request()->query('sort_by', 'any') == 'any') {
            $local['orderBy'] = 'company_sponsor_categories.is_sponsor desc,company_sponsor_categories.rank desc,company_sponsor_categories.global asc,company_custom_ranks.rank desc,company_profiles.is_sponsered desc,CASE WHEN custom_research_score > users_foci.research_score THEN custom_research_score ELSE users_foci.research_score END desc,';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'company_profiles.is_sponsered', 'company_profiles.total_reviews', 'company_profiles.final_average_rating', 'company_profiles.is_active', 'company_profiles.id', 'company_profiles.user_id', 'company_profiles.company_name', 'company_profiles.total_employees', 'company_profiles.hourly_rate', 'company_profiles.company_pic', 'company_profiles.tagline', 'company_profiles.company_summary', 'company_profiles.short_services', 'company_profiles.short_experties', 'company_profiles.updated', 'company_profiles.sponsor_type', 'company_profiles.total_question', 'company_profiles.total_portfolio', 'company_profiles.website', 'company_profiles.slug', 'company_profiles.founded_year', 'users_foci.percentage', 'company_profiles.video_review', 'company_profiles.top_review_id','users_foci.research_score','company_custom_research_scores.research_score AS custom_research_score');
        } else {
            $local['orderBy'] = 'average_review_categories.total desc,average_review_categories.final_average_rating desc,average_review_categories.total_reviews desc,';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'company_profiles.is_sponsered', 'company_profiles.total_reviews', 'company_profiles.final_average_rating', 'company_profiles.is_active', 'company_profiles.id', 'company_profiles.user_id', 'company_profiles.company_name', 'company_profiles.total_employees', 'company_profiles.hourly_rate', 'company_profiles.company_pic', 'company_profiles.tagline', 'company_profiles.company_summary', 'company_profiles.short_services', 'company_profiles.short_experties', 'company_profiles.updated', 'company_profiles.sponsor_type', 'company_profiles.total_question', 'company_profiles.total_portfolio', 'company_profiles.website', 'company_profiles.slug', 'company_profiles.founded_year', 'users_foci.percentage', 'company_profiles.video_review', 'company_profiles.top_review_id', 'average_review_categories.total', 'average_review_categories.final_average_rating', 'average_review_categories.total_reviews', 'average_review_categories.research_score', 'average_review_categories.updated as average_review_categories_updated','users_foci.research_score','company_custom_research_scores.research_score AS custom_research_score');
        }

        return $local;
    }

    public static function industryOrderBYField(): array
    {
        if (request()->query('sort_by', 'any') == 'any') {
            $local['orderBy'] = 'company_sponsor_categories.is_sponsor desc,company_sponsor_categories.rank desc,company_sponsor_categories.global asc,industry_custom_ranks.rank is null,industry_custom_ranks.rank,users_foci.research_score desc,company_industries.percentage desc';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'company_sponsor_categories.rank', 'industry_custom_ranks.rank', 'company_profiles.id', 'company_profiles.is_sponsered', 'company_profiles.total_reviews', 'company_profiles.final_average_rating', 'company_profiles.sendbird_id', 'company_profiles.sendbird_access_token', 'company_profiles.is_active', 'company_profiles.id', 'company_profiles.user_id', 'company_profiles.company_name', 'company_profiles.total_employees', 'company_profiles.hourly_rate', 'company_profiles.company_pic', 'company_profiles.tagline', 'company_profiles.company_summary', 'company_profiles.short_services', 'company_profiles.short_experties', 'company_profiles.updated', 'company_profiles.sponsor_type', 'company_profiles.total_question', 'company_profiles.top_review_id', 'company_profiles.total_portfolio', 'company_profiles.video_review', 'company_profiles.website', 'company_profiles.slug', 'company_profiles.founded_year', 'company_industries.percentage');
        } else {
            $local['orderBy'] = 'average_review_categories.total desc,average_review_categories.final_average_rating desc,average_review_categories.total_reviews desc,company_industries.percentage desc,company_profiles.id asc';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'company_sponsor_categories.rank', 'company_profiles.is_sponsered', 'company_profiles.id', 'company_profiles.total_reviews', 'company_profiles.final_average_rating', 'company_profiles.sendbird_id', 'company_profiles.sendbird_access_token', 'company_profiles.is_active', 'average_review_categories.total', 'average_review_categories.final_average_rating', 'average_review_categories.total_reviews', 'average_review_categories.research_score', 'average_review_categories.updated as average_review_categories_updated', 'company_profiles.id', 'company_profiles.user_id', 'company_profiles.company_name', 'company_profiles.total_employees', 'company_profiles.hourly_rate', 'company_profiles.company_pic', 'company_profiles.tagline', 'company_profiles.company_summary', 'company_profiles.short_services', 'company_profiles.short_experties', 'company_profiles.updated', 'company_profiles.sponsor_type', 'company_profiles.total_question', 'company_profiles.top_review_id', 'company_profiles.total_portfolio', 'company_profiles.website', 'company_profiles.slug', 'company_profiles.video_review', 'company_profiles.founded_year', 'users_foci.percentage');
        }

        return $local;
    }

    public static function regularListSearch($menu, $sectionSlug, $slug): array
    {
        $limit = 54;
        $companiesList = [];
        $focusId = $menu['focus_id'];
        $parentFocusId = $focusId; // for main category, country, state and city it should be 0
        $categoryId = $menu['category_id'];
        $sectionId = $menu['section_id'];
        $locationQuery = ''; //use this variable for country,state and city join condition
        $stateId = $cityId = 0;

        list('fields' => $fields, 'orderBy' => $orderBy) = self::localOrderBYField();

        if (!empty($slug)) {

            $joinParent = 1;
            $locationQuery = $sectionSlug;

            if ($sectionSlug == 'country') {

                $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa', 'in' => 'india');
                $slug = strtolower($slug);

                if (in_array($slug, $specialCountries))
                    $slug = array_search($slug, $specialCountries);
                else if (strlen($slug) > 2) {

                    $slug = trim(str_replace('-', ' ', $slug));
                    $slug = Country::where('short_name', $slug)->value('iso2');
                }

                $orderBy .= 'company_profiles.id asc';
            } else if ($sectionSlug == 'state') {

                $companiesList['state'] = State::getState($slug);
                $stateId = (!empty($companiesList['state']) && (isset($companiesList['state']['id']) && !empty($companiesList['state']['id']))) ? $companiesList['state']['id'] : 0;
                $orderBy .= 'company_profiles.id asc';

            } else if ($sectionSlug == 'city') {

                $cityId = Location::getLocationOfCompanyByCityId($slug);
                $orderBy .= 'company_profiles.id asc';
            } else {

                $orderBy .= 'users_foci.percentage desc,company_profiles.id asc';
                $joinParent = 0;
                $locationQuery = '';
            }
        } else {

            $joinParent = 1;
            $orderBy .= 'company_profiles.id asc';
        }

        if ($joinParent == 1)
            $parentFocusId = 0;

        $companiesList += UsersFocus::select($fields)
            ->where([
                ['users_foci.is_parent', $joinParent],
                ['users_foci.is_active', 1],
                ['users_foci.category_id', $categoryId],
                ['users_foci.focus_id', $parentFocusId],
                ['users_foci.percentage', '>', 0]
            ])
            ->commonParentQuery([
                'categoryId' => $categoryId,
                'sectionId' => $sectionId,
                'focusId' => $focusId,
                'joinParent' => $joinParent,
                'parentFocusId' => $parentFocusId,
                'slug' => $slug,
                'countrySlug' => $slug,
                'stateId' => $stateId,
                'cityId' => $cityId,
                'locationQuery' => $locationQuery
            ])
            ->orderByRaw($orderBy)
            ->groupBy('users_foci.company_profile_id')
            ->simplePaginate($limit)
            ->toArray();

        if (!empty($companiesList['data']) && (sizeof($companiesList['data']) >= $limit)) {

            $count = UsersFocus::selectRaw('count(*)')
                ->where([
                    ['users_foci.is_parent', $joinParent],
                    ['users_foci.is_active', 1],
                    ['users_foci.category_id', $categoryId],
                    ['users_foci.focus_id', $parentFocusId],
                    ['users_foci.percentage', '>', 0]
                ])
                ->commonParentQuery([
                    'categoryId' => $categoryId,
                    'sectionId' => $sectionId,
                    'focusId' => $focusId,
                    'joinParent' => $joinParent,
                    'parentFocusId' => $parentFocusId,
                    'slug' => $slug,
                    'countrySlug' => $slug,
                    'stateId' => $stateId,
                    'cityId' => $cityId,
                    'locationQuery' => $locationQuery
                ])
                ->groupBy('users_foci.company_profile_id')
                ->get();

            $companiesList['total'] = sizeof($count);
        } else {

            $companiesList['total'] = 0;
            if (!empty($companiesList['data'])) {

                $count = UsersFocus::selectRaw('count(*)')
                    ->where([
                        ['users_foci.is_parent', $joinParent],
                        ['users_foci.is_active', 1],
                        ['users_foci.category_id', $categoryId],
                        ['users_foci.focus_id', $parentFocusId],
                        ['users_foci.percentage', '>', 0]
                    ])
                    ->commonParentQuery([
                        'categoryId' => $categoryId,
                        'sectionId' => $sectionId,
                        'focusId' => $focusId,
                        'joinParent' => $joinParent,
                        'parentFocusId' => $parentFocusId,
                        'slug' => $slug,
                        'countrySlug' => $slug,
                        'stateId' => $stateId,
                        'cityId' => $cityId,
                        'locationQuery' => $locationQuery
                    ])
                    ->groupBy('users_foci.company_profile_id')
                    ->get();

                $companiesList['total'] = sizeof($count);
            }
        }

        return $companiesList;
    }

    public static function childListSearch($menu, $sectionSlug, $slug, $childSlug): array
    {
        $limit = 54;
        $companiesList = $condition = [];
        $focusId = $menu['focus_id'];
        $parentFocusId = $menu['parent_focus_id'];
        $categoryId = $menu['category_id'];
        $sectionId = $menu['section_id'];
        $thirdLevelLocation = true;
        $stateId = $cityId = 0;
        $locationQuery = $sectionSlug; //use this variable for country,state and city join condition
        $countrySlug = '';

        list('fields' => $fields, 'orderBy' => $orderBy) = self::localOrderBYField();

        if ($sectionSlug == 'country') {

            $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa', 'in' => 'india');
            $childSlug = strtolower($childSlug);

            if (in_array($childSlug, $specialCountries))
                $countrySlug = array_search($childSlug, $specialCountries);
            else if (strlen($childSlug) > 2) {

                $countrySlug = trim(str_replace('-', ' ', $childSlug));
                $countrySlug = Country::where('short_name', $countrySlug)->value('iso2');
            }

            $orderBy .= 'users_foci.percentage desc,company_profiles.id asc';
        } else if ($sectionSlug == 'state') {

            $companiesList['state'] = State::getState($childSlug);
            $stateId = (!empty($companiesList['state']) && (isset($companiesList['state']['id']) && !empty($companiesList['state']['id']))) ? $companiesList['state']['id'] : 0;
            $orderBy .= 'users_foci.percentage desc,company_profiles.id asc';
        } else if ($sectionSlug == 'city') {

            $cityId = Location::getLocationOfCompanyByCityId($childSlug);
            $orderBy .= 'users_foci.percentage desc,company_profiles.id asc';
        } else {

            $orderBy .= 'users_foci.percentage desc,company_profiles.id asc';
            $thirdLevelLocation = false;
            $locationQuery = '';
        }

        if ($thirdLevelLocation == true) {

            $condition[] = ['users_foci.focus_id', $parentFocusId]; // for location query
            $averageReviewFocusId = $parentFocusId;
        } else {

            $condition[] = ['users_foci.parent_focus_id', $parentFocusId];
            $condition[] = ['users_foci.focus_id', $focusId];
            $averageReviewFocusId = $focusId;
        }

        $condition[] = ['users_foci.is_parent', 0];
        $condition[] = ['users_foci.is_active', 1];
        $condition[] = ['users_foci.category_id', $categoryId];
        $condition[] = ['users_foci.percentage', '>', 0];

        $companiesList += UsersFocus::select($fields)
            ->where($condition)
            ->commonChildQuery([
                'categoryId' => $categoryId,
                'sectionId' => $sectionId,
                'focusId' => $focusId,
                'parentFocusId' => $parentFocusId,
                'slug' => $slug,
                'countrySlug' => $countrySlug,
                'stateId' => $stateId,
                'cityId' => $cityId,
                'averageReviewFocusId' => $averageReviewFocusId,
                'locationQuery' => $locationQuery
            ])
            ->orderByRaw($orderBy)
            ->groupBy('users_foci.company_profile_id')
            ->simplePaginate($limit)
            ->toArray();

        if (!empty($companiesList['data']) && (sizeof($companiesList['data']) >= $limit)) {

            $count = UsersFocus::selectRaw('count(*)')
                ->where($condition)
                ->commonChildQuery([
                    'categoryId' => $categoryId,
                    'sectionId' => $sectionId,
                    'focusId' => $focusId,
                    'parentFocusId' => $parentFocusId,
                    'slug' => $slug,
                    'countrySlug' => $countrySlug,
                    'stateId' => $stateId,
                    'cityId' => $cityId,
                    'averageReviewFocusId' => $averageReviewFocusId,
                    'locationQuery' => $locationQuery
                ])
                ->groupBy('users_foci.company_profile_id')
                ->get();

            $companiesList['total'] = sizeof($count);

            if ($countrySlug)
                $companiesList['countrySlug'] = $countrySlug;
        } else {

            $companiesList['total'] = 0;

            if (!empty($companiesList['data'])) {

                $count = UsersFocus::selectRaw('count(*)')
                    ->where($condition)
                    ->commonChildQuery([
                        'categoryId' => $categoryId,
                        'sectionId' => $sectionId,
                        'focusId' => $focusId,
                        'parentFocusId' => $parentFocusId,
                        'slug' => $slug,
                        'countrySlug' => $countrySlug,
                        'stateId' => $stateId,
                        'cityId' => $cityId,
                        'averageReviewFocusId' => $averageReviewFocusId,
                        'locationQuery' => $locationQuery
                    ])
                    ->groupBy('users_foci.company_profile_id')
                    ->get();

                $companiesList['total'] = sizeof($count);
            }
        }

        return $companiesList;
    }

    public static function industryListSearch($industryMenu)
    {
        $limit = 51;
        $categoryId = $industryMenu['category_id'];
        $industryId = $industryMenu['industry_id'];
        $condition  = [
            ['users_foci.is_parent', 1],
            ['users_foci.is_active', 1],
            ['users_foci.category_id', $categoryId],
            ['users_foci.percentage', '>', 0]
        ];

        list('fields' => $fields, 'orderBy' => $orderBy) = self::industryOrderBYField();

        $companiesList = UsersFocus::select($fields)
            ->industryCommonQuery([
                'categoryId' => $categoryId,
                'industryId' => $industryId,
                'locationQuery' => false
            ])
            ->where($condition)
            ->orderByRaw($orderBy)
            ->groupBy('users_foci.company_profile_id')
            ->simplePaginate($limit)
            ->toArray();

        if (!empty($companiesList['data']) && (sizeof($companiesList['data']) >= $limit)) {

            $count = UsersFocus::selectRaw('count(*)')
                ->industryCommonQuery([
                    'categoryId' => $categoryId,
                    'industryId' => $industryId,
                    'locationQuery' => false
                ])
                ->where($condition)
                ->groupBy('users_foci.company_profile_id')
                ->get()
                ->toArray();

            $companiesList['total'] = sizeof($count);
        } else {

            $companiesList['total'] = 0;
            if (!empty($companiesList['data']))
                $companiesList['total'] = sizeof($companiesList['data']);
        }

        return $companiesList;
    }

    public static function makeSchemaJson($companiesList, $menu): array
    {
        $companyListJson = $serviceJsonList = [];
        $counterNo = 1;

        foreach ($companiesList as $key => $company) {

            $img = $company['company_pic'];
            if ($img == 'service.png' || $img == '')
                $src = env('S3_ASSETS_BASE_URL') . 'services/service.png';
            else
                $src = env('S3_ASSETS_BASE_URL') . 'services/small/' . rawurlencode($img);

            $profileLink = url('/') . '/company/' . $company['slug'];
            $jsonElement = array("@type" => "ListItem", "position" => $counterNo, "name" => $company['company_name'], "disambiguatingDescription" => $company['tagline'], "image" => $src, "url" => $profileLink);
            $jsonElement = array_map('utf8_encode', $jsonElement);

            array_push($companyListJson, $jsonElement);
            $counterNo++;
            # code...
        }

        if (!empty($companyListJson)) {

            if (isset($menu['directory_img']) && !empty($menu['directory_img']))
                $serviceJsonList = [
                    "@context" => "https://schema.org",
                    "@type" => "ItemList",
                    "name" => $menu['heading_text'],
                    "alternateName" => $menu['subtitle_text'],
                    "description" => strip_tags($menu['meta_description']),
                    'image' => env('S3_ASSETS_BASE_URL') . 'directory/' . rawurlencode($menu['directory_img']),
                    "url" => url()->current(),
                    "numberOfItems" => sizeof($companiesList),
                    "itemListElement" => $companyListJson
                ];
            else
                $serviceJsonList = [
                    "@context" => "https://schema.org",
                    "@type" => "ItemList",
                    "name" => $menu['heading_text'],
                    "alternateName" => $menu['subtitle_text'],
                    "description" => strip_tags($menu['meta_description']),
                    "url" => url()->current(),
                    "numberOfItems" => sizeof($companiesList),
                    "itemListElement" => $companyListJson
                ];
        }

        return $serviceJsonList;
    }

    public static function getLatestUpdatedRecord($companiesList): string
    {
        $latestRecordDate = $latestSortRecordDate = '';
        $latestUpdatedRecord = ArrayUtility::extract($companiesList, '{n}.updated');
        rsort($latestUpdatedRecord);
        $latestRecordDate = $latestUpdatedRecord[0];

        if (request()->query('sort_by', 'any') == '1') {

            $latestSortUpdatedRecord = ArrayUtility::extract($companiesList, '{n}.average_review_categories_updated');
            rsort($latestSortUpdatedRecord);
            $latestSortRecordDate = $latestSortUpdatedRecord[0];

            if ($latestRecordDate > $latestSortRecordDate)
                return $latestRecordDate;
            else
                return $latestSortRecordDate;
        }

        return $latestRecordDate;
    }
}
