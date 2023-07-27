<?php

namespace App\Models;

use App\Support\ArrayUtility;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\DB;
use Symfony\Component\VarDumper\VarDumper;

class Listing extends App
{
    protected $fillable = ['*'];

    protected $hidden = [
        'is_sponsor',
        'is_sponsered',
        'is_active',
        'user_id',
        'company_summary',
        'short_services',
        'short_experties',
        'updated',
        'total_question',
        'total_portfolio',
        'percentage',
        'video_review',
        'top_review_id',
        'research_score',
        'custom_research_score'
    ];

    protected static $unguarded = true;

    protected function companyPic(): Attribute
    {
        return Attribute::make(
            set: fn ($value, $attributes) => ( $value == 'service.png' || $value == '' ) ? asset_url('services/service.png', true) : ((!isset($attributes['index'])) ? asset_url('services/medium/' . rawurlencode( $value ), true) : (($attributes['index'] <= 2) ? asset_url('services/general/' . rawurlencode( $value ), true) : asset_url('services/medium/' . rawurlencode( $value ), true))),
        );
    }

    protected function finalAverageRating(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => (float) number_format($value, 1, '.', ''),
        );
    }

    protected function hourlyRate(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => ($value != 'NA') ? $value . '/hr' : $value,
        );
    }

    public static function localOrderBYField(): array
    {
        if (request()->query('sort_by', 'any') == 'any') {
            $local['orderBy'] = 'company_sponsor_categories.is_sponsor desc,company_sponsor_categories.rank desc,company_sponsor_categories.global asc,company_feature_categories.featured desc,CASE WHEN custom_research_score > users_foci.research_score THEN custom_research_score ELSE users_foci.research_score END desc,';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'company_profiles.id', 'company_profiles.is_sponsered', 'company_profiles.total_reviews', 'company_profiles.final_average_rating', 'company_profiles.is_active', 'company_profiles.id', 'company_profiles.user_id', 'company_profiles.company_name', 'company_profiles.total_employees', 'company_profiles.hourly_rate', 'company_profiles.company_pic', 'company_profiles.tagline', 'company_profiles.company_summary', 'company_profiles.short_services', 'company_profiles.short_experties', 'company_profiles.updated', 'company_profiles.sponsor_type', 'company_profiles.total_question', 'company_profiles.total_portfolio', 'company_profiles.website', 'company_profiles.slug', 'company_profiles.founded_year', 'users_foci.percentage', 'company_profiles.video_review', 'company_profiles.top_review_id','users_foci.research_score','company_custom_research_scores.research_score AS custom_research_score');
        } else {
            $local['orderBy'] = 'average_review_categories.total desc,average_review_categories.final_average_rating desc,average_review_categories.total_reviews desc,';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'company_profiles.id', 'company_profiles.is_sponsered', 'company_profiles.total_reviews', 'company_profiles.final_average_rating', 'company_profiles.is_active', 'company_profiles.id', 'company_profiles.user_id', 'company_profiles.company_name', 'company_profiles.total_employees', 'company_profiles.hourly_rate', 'company_profiles.company_pic', 'company_profiles.tagline', 'company_profiles.company_summary', 'company_profiles.short_services', 'company_profiles.short_experties', 'company_profiles.updated', 'company_profiles.sponsor_type', 'company_profiles.total_question', 'company_profiles.total_portfolio', 'company_profiles.website', 'company_profiles.slug', 'company_profiles.founded_year', 'users_foci.percentage', 'company_profiles.video_review', 'company_profiles.top_review_id', 'average_review_categories.total', 'average_review_categories.final_average_rating', 'average_review_categories.total_reviews', 'average_review_categories.research_score', 'average_review_categories.updated as average_review_categories_updated','users_foci.research_score','company_custom_research_scores.research_score AS custom_research_score');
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
        $limit = 49;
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

        return Listing::optimizeRegularListCompaniesList($menu, $sectionSlug, $slug, $companiesList);
    }

    public static function childListSearch($menu, $sectionSlug, $slug, $childSlug): array
    {
        $limit = 49;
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

        return self::optimizeChildListCompaniesList($menu, $sectionSlug, $slug, $childSlug, $companiesList);
    }

    public static function industryListSearch($industryMenu): array
    {
        $limit = 49;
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

        return self::optimizeIndustryListCompaniesList($industryMenu, $companiesList);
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

    protected static function getListingCompanyLocation($companiesLocations, $sectionSlug, $cities, $companiesList, $company)
    {
        if (!empty($companiesLocations[$company['id']])) {

            if (($sectionSlug == 'country' || $sectionSlug == 'state' || $sectionSlug == 'city')) {

                $loc = '';

                if (isset($companiesList['state']) && isset($companiesList['state']['state'])) {

                    $loc = $companiesList['state']['state'];
                    if ($companiesList['state']['state'] == 'New Jersey')
                        $loc = 'NJ';
                }

                if ($loc == '') {

                    if ((isset($companiesLocations[$company['id']]) && isset($companiesLocations[$company['id']]['city_id'])) && !empty($companiesLocations[$company['id']]['city_id']) && isset($cities[$companiesLocations[$company['id']]['city_id']])) {
                        if (isset($companiesLocations[$company['id']]['country_name']) && !empty($companiesLocations[$company['id']]['country_name']))
                            return $cities[$companiesLocations[$company['id']]['city_id']] . ", " . country_code_to_country($companiesLocations[$company['id']]['country_name']);
                        else
                            return $cities[$companiesLocations[$company['id']]['city_id']];
                    } elseif (isset($companiesLocations[$company['id']]) && !empty($companiesLocations[$company['id']]['country_name']))
                        return country_code_to_country($companiesLocations[$company['id']]['country_name']);
                } else {
                    if (isset($companiesLocations[$company['id']]) && !empty($companiesLocations[$company['id']]['city_id']) && isset($cities[$companiesLocations[$company['id']]['city_id']]))
                        return $cities[$companiesLocations[$company['id']]['city_id']] . ", " . $loc;
                    else
                        return $loc;
                }

            } else {

                $tmpcountry = 1;
                $location = '';

                foreach ($companiesLocations[$company['id']] as $lkey => $lvalue) {

                    if ($lvalue['country_name'] && $tmpcountry <= 2) {

                        if ($tmpcountry == 2)
                            $location .= ", ";

                        $location .= country_code_to_country($lvalue['country_name']);

                        $tmpcountry++;

                        if ($company['id'] == 816)
                            break;
                    }
                }

                return $location;
            }
        } else
            return '';
    }

    protected static function getIndustryListingCompanyLocation($companiesLocations, $company): string
    {
        $location = '';

        if( !empty( $companiesLocations[ $company['id'] ] ) ) {

            $index = 1;
            foreach( $companiesLocations[ $company['id'] ] as $companiesLocation ) {

                if( $companiesLocation['country_name'] && $index <= 2 ) {

                    if( $index == 2 )
                        $location .= ", ";

                    $location .= country_code_to_country($companiesLocation['country_name']);
                    $index++;
                }
            }
        }

        return $location;
    }

    protected static function optimizeRegularListCompaniesList($menu, $sectionSlug, $slug, array $companiesList = []): array
    {
        if (isset($companiesList['data']) && !empty($companiesList['data'])) {

            $pageNo = (isset($companiesList['current_page'])) ? $companiesList['current_page'] : 0;
            $limitNo = (isset($companiesList['per_page'])) ? $companiesList['per_page'] : 0;
            $position = ($pageNo * $limitNo) - $limitNo + 1;
            $cities = [];

            $sponsorCompaniesIds = ArrayUtility::extract($companiesList['data'], '{n}[sponsor_type>0].id');
            $companiesListIds = ArrayUtility::extract($companiesList['data'], '{n}.id');
            $topReviewId = ArrayUtility::extract($companiesList['data'], '{n}[top_review_id>0].top_review_id');

            $companiesList['last_update'] = Listing::getLatestUpdatedRecord($companiesList['data']);
            $companiesList['isSponsorCompanyExists'] = (!empty($sponsorCompaniesIds));

            $sponsorCompanyUrls         = CompanyLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $menu['category_id'], $menu['focus_id']);
            $directoryContent           = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $menu['category_id'], $slug, $menu['focus_id']);
            $topServices                = TopService::getParentChildTopServices($companiesListIds, $menu['category_id'], $slug, $menu['focus_id']);
            $companiesLocations         = Location::getCompanyLocation($companiesListIds, $sectionSlug, $slug);
            $selectedReviewCategoryWise = CompanyReviewCategory::whereIn('company_profile_id',$companiesListIds)->where('category_id',$menu['category_id'])->get()->toArray();
            $selectedReviewId           = ArrayUtility::extract($selectedReviewCategoryWise, '{n}.review_id');
            $reviewIds                  = array_unique(array_merge($topReviewId,$selectedReviewId));

            if ($sectionSlug == 'country' || $sectionSlug == 'state' || $sectionSlug == 'city') {

                $citiesIds = array_unique(ArrayUtility::extract($companiesLocations, '{n}.city_id'));
                $cities = City::whereIn('id', $citiesIds)->pluck('city', 'id')->toArray();
            }

            $companyReviews = Review::whereIn('id', $reviewIds);

                if(!empty($selectedReviewId))
                    $companyReviews = $companyReviews->orderBy(DB::raw('FIELD(id, ' . implode(', ', $selectedReviewId) . ')'));

            $companyReviews = $companyReviews->get(['id', 'company_profile_id', 'reviewer_id', 'client_img', 'client_name', 'conclusion', 'client_company_name', 'position'])->toArray();

            $companyReviews = ArrayUtility::combine($companyReviews, '{n}.company_profile_id', '{n}');
            $companyReviews = Arr::map($companyReviews, function ($review) {
                return (new ListingReview($review))->toArray();
            });

            $companiesList['data'] = Arr::map($companiesList['data'], function ($company, $index) use($companiesList, $menu, $sectionSlug, $position, $sponsorCompanyUrls, $directoryContent, $topServices, $companyReviews, $companiesLocations, $cities) {

                $position = ($position + $index);
                $profileUrl = route('company.profile', ['slug' => $company['slug']]);

                if ($company['sponsor_type'] > 0)
                    $sponsorProfileUrl = sponsor_company_url($company['id'], $menu['focus_id'], $menu['parent_focus_id'], $sponsorCompanyUrls, $company['website']);
                else
                    $sponsorProfileUrl = $profileUrl;

                $extraParameters = [
                    'position' => $position,
                    'profile_url' => $profileUrl,
                    'sponsor_profile_url' => $sponsorProfileUrl,
                    'description' => listing_company_description($directoryContent, $company),
                    'review' => (isset($companyReviews[$company['id']]) && !empty($companyReviews[$company['id']])) ? $companyReviews[$company['id']] : [],
                    'location' => self::getListingCompanyLocation($companiesLocations, $sectionSlug, $cities, $companiesList, $company),
                    'top_services' => listing_top_services($topServices, $company),
                ];

                $company = Arr::collapse([$company, $extraParameters]);
                return new ListingCompany((new Listing(Arr::prepend($company, ($index + 1), 'index')))->toArray());
            });
        } else
            $companiesList['last_update'] = today();

        return $companiesList;
    }

    protected static function optimizeChildListCompaniesList($menu, $sectionSlug, $slug, $childSlug, array $companiesList = []): array
    {
        if (isset($companiesList['data']) && !empty($companiesList['data'])) {

            $pageNo = (isset($companiesList['current_page'])) ? $companiesList['current_page'] : 0;
            $limitNo = (isset($companiesList['per_page'])) ? $companiesList['per_page'] : 0;
            $position = ($pageNo * $limitNo) - $limitNo + 1;
            $cities = [];
            $countrySlug = '';

            if (isset($companiesList['countrySlug']))
                $countrySlug = $companiesList['countrySlug'];

            $sponsorCompaniesIds = ArrayUtility::extract($companiesList['data'], '{n}[sponsor_type>0].id');
            $companiesListIds = ArrayUtility::extract($companiesList['data'], '{n}.id');
            $topReviewId = ArrayUtility::extract($companiesList['data'], '{n}[top_review_id>0].top_review_id');

            $companiesList['last_update'] = Listing::getLatestUpdatedRecord($companiesList['data']);
            $companiesList['isSponsorCompanyExists'] = (!empty($sponsorCompaniesIds));

            $sponsorCompanyUrls = CompanyLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $menu['category_id'], $menu['focus_id'], $menu['parent_focus_id']);
            $directoryContent = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $menu['category_id'], $slug, $menu['focus_id'], $menu['parent_focus_id']);
            $topServices = TopService::getParentChildTopServices($companiesListIds, $menu['category_id'], $slug, $menu['focus_id'], $menu['parent_focus_id']);
            $companiesLocations = Location::getCompanyLocation($companiesListIds, $sectionSlug, $childSlug, $countrySlug);
            $selectedReviewCategoryWise = CompanyReviewCategory::whereIn('company_profile_id',$companiesListIds)->where('category_id',$menu['category_id'])->get()->toArray();
            $selectedReviewId           = ArrayUtility::extract($selectedReviewCategoryWise, '{n}.review_id');
            $reviewIds                  = array_unique(array_merge($topReviewId,$selectedReviewId));
            $companyReviews = Review::whereIn('id', $reviewIds);

            if(!empty($selectedReviewId))
                $companyReviews = $companyReviews->orderBy(DB::raw('FIELD(id, ' . implode(', ', $selectedReviewId) . ')'));

            $companyReviews = $companyReviews->get(['id', 'company_profile_id', 'reviewer_id', 'client_img', 'client_name', 'conclusion', 'client_company_name', 'position'])->toArray();
            $companyReviews = ArrayUtility::combine($companyReviews, '{n}.company_profile_id', '{n}');

            if ($sectionSlug == 'country' || $sectionSlug == 'state' || $sectionSlug == 'city') {

                $citiesIds = array_unique(ArrayUtility::extract($companiesLocations, '{n}.city_id'));
                $cities = City::whereIn('id', $citiesIds)->pluck('city', 'id')->toArray();
            }

            $companyReviews = Arr::map($companyReviews, function ($review) {
                return (new ListingReview($review))->toArray();
            });

            $companiesList['data'] = Arr::map($companiesList['data'], function ($company, $index) use($companiesList, $menu, $sectionSlug, $position, $sponsorCompanyUrls, $directoryContent, $topServices, $companyReviews, $companiesLocations, $cities) {

                $position = ($position + $index);
                $profileUrl = route('company.profile', ['slug' => $company['slug']]);

                if ($company['sponsor_type'] > 0)
                    $sponsorProfileUrl = sponsor_company_url($company['id'], $menu['focus_id'], $menu['parent_focus_id'], $sponsorCompanyUrls, $company['website']);
                else
                    $sponsorProfileUrl = $profileUrl;

                $extraParameters = [
                    'position' => $position,
                    'profile_url' => $profileUrl,
                    'sponsor_profile_url' => $sponsorProfileUrl,
                    'description' => listing_company_description($directoryContent, $company),
                    'review' => (isset($companyReviews[$company['id']]) && !empty($companyReviews[$company['id']])) ? $companyReviews[$company['id']] : [],
                    'location' => self::getListingCompanyLocation($companiesLocations, $sectionSlug, $cities, $companiesList, $company),
                    'top_services' => listing_top_services($topServices, $company)
                ];

                $company = Arr::collapse([$company, $extraParameters]);
                return new ListingCompany((new Listing(Arr::prepend($company, ($index + 1), 'index')))->toArray());
            });

        } else
            $companiesList['last_update'] = today();

        return $companiesList;
    }

    protected static function optimizeIndustryListCompaniesList($industryMenu, array $companiesList = []): array
    {
        if (isset($companiesList['data']) && !empty($companiesList['data'])) {

            $pageNo = (isset($companiesList['current_page'])) ? $companiesList['current_page'] : 0;
            $limitNo = (isset($companiesList['per_page'])) ? $companiesList['per_page'] : 0;
            $position = ($pageNo * $limitNo) - $limitNo + 1;


            $sponsorCompaniesIds = ArrayUtility::extract($companiesList['data'], '{n}[sponsor_type>0].id');
            $companiesListIds = ArrayUtility::extract($companiesList['data'], '{n}.id');
            $topReviewId = ArrayUtility::extract($companiesList['data'], '{n}[top_review_id>0].top_review_id');

            $companiesList['last_update'] = Listing::getLatestUpdatedRecord($companiesList['data']);
            $companiesList['isSponsorCompanyExists'] = (!empty($sponsorCompaniesIds));

            $sponsorCompanyUrls = IndustryLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $industryMenu['category_id'], $industryMenu['industry_id']);
            $directoryContent = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $industryMenu['category_id'], '', 0);
            $topServices = TopService::getParentChildTopServices($companiesListIds, $industryMenu['category_id'], '', 0);
            $companiesLocations = Location::getIndustryCompanyLocation($companiesListIds);
            $selectedReviewCategoryWise = CompanyReviewCategory::whereIn('company_profile_id',$companiesListIds)->where('category_id',$industryMenu['category_id'])->get()->toArray();
            $selectedReviewId           = ArrayUtility::extract($selectedReviewCategoryWise, '{n}.review_id');
            $reviewIds                  = array_unique(array_merge($topReviewId,$selectedReviewId));
            $companyReviews = Review::whereIn('id', $reviewIds);

            if(!empty($selectedReviewId))
                $companyReviews = $companyReviews->orderBy(DB::raw('FIELD(id, ' . implode(', ', $selectedReviewId) . ')'));

            $companyReviews = $companyReviews->get(['id', 'company_profile_id', 'reviewer_id', 'client_img', 'client_name', 'conclusion', 'client_company_name', 'position'])->toArray();
            $companyReviews = ArrayUtility::combine($companyReviews, '{n}.company_profile_id', '{n}');

            $companyReviews = Arr::map($companyReviews, function ($review) {
                return (new ListingReview($review))->toArray();
            });

            $companiesList['data'] = Arr::map($companiesList['data'], function ($company, $index) use($position, $sponsorCompanyUrls, $directoryContent, $topServices, $companyReviews, $companiesLocations) {

                $position = ($position + $index);
                $profileUrl = route('company.profile', ['slug' => $company['slug']]);

                if ($company['sponsor_type'] > 0) {

                    $sponsorProfileUrl = $company['website'];
                    if(isset($sponsorCompanyUrls[$company['id']]))
                        $sponsorProfileUrl = $sponsorCompanyUrls[$company['id']];
                } else
                    $sponsorProfileUrl = $profileUrl;

                $extraParameters = [
                    'position' => $position,
                    'profile_url' => $profileUrl,
                    'sponsor_profile_url' => $sponsorProfileUrl,
                    'description' => listing_company_description($directoryContent, $company),
                    'review' => (isset($companyReviews[$company['id']]) && !empty($companyReviews[$company['id']])) ? $companyReviews[$company['id']] : [],
                    'location' => self::getIndustryListingCompanyLocation($companiesLocations, $company),
                    'top_services' => listing_top_services($topServices, $company),
                ];

                $company = Arr::collapse([$company, $extraParameters]);
                return new ListingCompany((new Listing(Arr::prepend($company, ($index + 1), 'index')))->toArray());
            });
        } else
            $companiesList['last_update'] = today();

        return $companiesList;
    }
}
