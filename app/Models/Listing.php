<?php

namespace App\Models;

use App\Services\HreflangService;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use App\Support\ArrayUtility;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Number;

class Listing extends App
{
    protected $appends = ['is_verified'];

    protected $fillable = ['*'];

    protected $hidden = [
        'is_sponsor',
        'is_sponsered',
        'is_active',
        'user_id',
        'company_summary',
        'updated',
        'percentage',
        'top_review_id',
        'research_score',
        'custom_research_score'
    ];

    protected static $unguarded = true;

    protected function companyPic(): Attribute
    {
        return Attribute::make(
            set: static function ($value, $attributes) {
                if ($value === 'service.png' || $value === '') {
                    $subdirectory = '';
                }
                /*elseif (!isset($attributes['index']) || $attributes['index'] > 2) {
                    $subdirectory = 'medium/';
                }
                else {
                    $subdirectory = 'general/';
                }*/
                else {
                    $subdirectory = 'medium/';
                }

                return asset_url('services/' . $subdirectory . rawurlencode($value), true);
            }
        );
        /*return Attribute::make(
            set: static fn ($value, $attributes) => ( $value === 'service.png' || $value === '' ) ? asset_url('services/service.png', true) : ((!isset($attributes['index'])) ? asset_url('services/medium/' . rawurlencode( $value ), true) : (($attributes['index'] <= 2) ? asset_url('services/general/' . rawurlencode( $value ), true) : asset_url('services/medium/' . rawurlencode( $value ), true))),
        );*/
    }

    protected function finalAverageRating(): Attribute
    {
        return Attribute::make(
           // set: static fn ($value) => (float) number_format($value, 1, '.', '')
            set: static function ($value) {
                $truncated_float = floor($value * pow(10, 1)) / pow(10, 1);
                return (float) Number::format( $truncated_float,1);
            }
        );
    }

    protected function hourlyRate(): Attribute
    {
        return Attribute::make(
            set: static fn ($value) => ($value !== 'NA') ? $value . '/hr' : $value
        );
    }

    protected function isVerified(): Attribute
    {
        return Attribute::make(
            get: static function ($value, $attributes) {
                if($attributes['sponsor_type'] > 0 || $attributes['is_sponsered'] === 1) {
                    return ($attributes['total_reviews'] >= 1);
                }

                return ($attributes['total_reviews'] >= 3);
            }
        );
    }

    public static function localOrderBYField($isFeatureCategoryShortEnable = false): array
    {
        if (request()?->query('sort_by') === 'rating') {
            $local['orderBy'] = '`average_reviews`.`final_average_rating` desc, `average_reviews`.`total_reviews` desc, ';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'users_foci.company_profile_id', 'users_foci.percentage',  'average_reviews.final_average_rating', 'average_reviews.total_reviews',  'average_reviews.updated as average_reviews_updated','users_foci.research_score','company_custom_research_scores.research_score AS custom_research_score');
        }
        else if (request()?->query('sort_by') === 'reviews') {
            $local['orderBy'] = '`average_reviews`.`total_reviews` desc, `average_reviews`.`final_average_rating` desc,  ';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'users_foci.company_profile_id', 'users_foci.percentage',  'average_reviews.final_average_rating', 'average_reviews.total_reviews',  'average_reviews.updated as average_reviews_updated','users_foci.research_score','company_custom_research_scores.research_score AS custom_research_score');
        }
        else {

            if ($isFeatureCategoryShortEnable) {
                $local['orderBy'] = '`company_sponsor_categories`.`is_sponsor` desc, `company_sponsor_categories`.`rank` asc, `company_sponsor_categories`.`global` asc, `company_feature_categories`.`featured` desc, case when `custom_research_score` > `users_foci`.`research_score` then `custom_research_score` else `users_foci`.`research_score` end desc, ';
            } else {
                $local['orderBy'] = '`company_sponsor_categories`.`is_sponsor` desc, `company_sponsor_categories`.`rank` asc, `company_sponsor_categories`.`global` asc, case when `custom_research_score` > `users_foci`.`research_score` then `custom_research_score` else `users_foci`.`research_score` end desc, ';
            }

            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'users_foci.company_profile_id', 'users_foci.percentage', 'users_foci.research_score', 'company_custom_research_scores.research_score as custom_research_score');
        }

        return $local;
    }

    public static function industryOrderBYField(): array
    {
        if (request()?->query('sort_by') === 'rating') {
            $local['orderBy'] = '`average_reviews`.`final_average_rating` desc, `average_reviews`.`total_reviews` desc, `company_industries`.`percentage` desc, `users_foci`.`company_profile_id` asc';
            $local['fields'] = array('users_foci.company_profile_id', 'company_sponsor_categories.is_sponsor', 'company_sponsor_categories.rank',  'average_reviews.final_average_rating', 'average_reviews.total_reviews',  'average_reviews.updated as average_reviews_updated', 'users_foci.percentage');
        }
        else if (request()?->query('sort_by') === 'reviews') {
            $local['orderBy'] = '`average_reviews`.`total_reviews` desc, `average_reviews`.`final_average_rating` desc,  `company_industries`.`percentage` desc, `users_foci`.`company_profile_id` asc';
            $local['fields'] = array('users_foci.company_profile_id', 'company_sponsor_categories.is_sponsor', 'company_sponsor_categories.rank',  'average_reviews.final_average_rating', 'average_reviews.total_reviews',  'average_reviews.updated as average_reviews_updated', 'users_foci.percentage');
        }
        else {
            $local['orderBy'] = '`company_sponsor_categories`.`is_sponsor` desc, `company_sponsor_categories`.`rank` asc, `company_sponsor_categories`.`global` asc, `industry_custom_ranks`.`rank` is null, `industry_custom_ranks`.`rank`, case when `custom_research_score` > `users_foci`.`research_score` then `custom_research_score` else `users_foci`.`research_score` end desc, `company_industries`.`percentage` desc';
            $local['fields'] = array('company_sponsor_categories.is_sponsor', 'company_sponsor_categories.rank', 'industry_custom_ranks.rank', 'users_foci.company_profile_id', 'company_industries.percentage', 'company_custom_research_scores.research_score as custom_research_score');
        }

        return $local;
    }

    public static function regularListSearch($menu, $sectionSlug, $slug): array
    {
        $limit = 48;
//        if($menu['category_id'] === 13)
//            $limit = 45;
        $companiesList = [];
        $focusId = $menu['focus_id'];
        $parentFocusId = $focusId; // for main category, country, state and city it should be 0
        $categoryId = $menu['category_id'];
        $sectionId = $menu['section_id'];
        $locationQuery = ''; //use this variable for country,state and city join condition
        $stateId = $cityId = 0;
        $isFeatureCategoryShortEnable = false;

        if (!empty($slug) && ($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city')) {
            $isFeatureCategoryShortEnable = true;
        }

        ['fields' => $fields, 'orderBy' => $orderBy] = self::localOrderBYField($isFeatureCategoryShortEnable);

        $joinParent = 1;
        if (!empty($slug)) {

            $locationQuery = $sectionSlug;

            if ($sectionSlug === 'country') {

                $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa', 'in' => 'india');
                $slug = strtolower($slug);

                if (in_array($slug, $specialCountries)) {
                    $slug = array_search($slug, $specialCountries);
                }
                else if (strlen($slug) > 2) {

                    $slug = trim(str_replace('-', ' ', $slug));
                    $slug = Country::where('short_name', $slug)->value('iso2');
                }

                $orderBy .= '`users_foci`.`company_profile_id` asc';
            }
            else if ($sectionSlug === 'state') {

                $companiesList['state'] = State::getState($slug);
                $stateId = (!empty($companiesList['state']) && (!empty($companiesList['state']['id']))) ? $companiesList['state']['id'] : 0;
                $orderBy .= '`users_foci`.`company_profile_id` asc';

            }
            else if ($sectionSlug === 'city') {

                //$cityId = Location::getLocationOfCompanyByCityId($slug);
                $companiesList['city'] = Location::getCityId($slug);
                $cityId = (!empty($companiesList['city']) && (!empty($companiesList['city']['id']))) ? $companiesList['city']['id'] : 0;
                $orderBy .= '`users_foci`.`company_profile_id` asc';
            }
            else {

                $orderBy .= '`users_foci`.`percentage` desc, `users_foci`.`company_profile_id` asc';
                $joinParent = 0;
                $locationQuery = '';
            }
        }
        else {
            $orderBy .= '`users_foci`.`company_profile_id` asc';
        }

        if ($joinParent === 1) {
            $parentFocusId = 0;
        }

        if(request()?->query('sid', '') !== '' || request()?->query('cid', '') !== '' || request()?->query('location', '') !== '') {
            $companiesList['filterLocation'] = self::getNonLocationMenuDetail();
        }

        $companiesList['total'] = DB::table(UsersFocus::select(['users_foci.company_profile_id'])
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
                'locationQuery' => $locationQuery,
                'featuredEnableQuery'=>false,
            ])
            ->groupBy('users_foci.company_profile_id'), 'aggregate_table')
            ->selectRaw('count(*) as aggregate')
            ->count();

        if($companiesList['total']) {

            $totalPages = ceil($companiesList['total'] / $limit);
            $currentPage = Paginator::resolveCurrentPage();

            if($currentPage <= $totalPages) {

                $companiesList += UsersFocus::select($fields)
                    ->where([
                        ['users_foci.is_parent', $joinParent],
                        ['users_foci.is_active', 1],
                        ['users_foci.category_id', $categoryId],
                        ['users_foci.focus_id', $parentFocusId],
                        ['users_foci.percentage', '>', 0]
                    ])
                    ->parentQuery([
                        'categoryId' => $categoryId,
                        'sectionId' => $sectionId,
                        'focusId' => $focusId,
                        'joinParent' => $joinParent,
                        'parentFocusId' => $parentFocusId,
                        'slug' => $slug,
                        'countrySlug' => $slug,
                        'stateId' => $stateId,
                        'cityId' => $cityId,
                        'locationQuery' => $locationQuery,
                        'featuredEnableQuery'=>true
                    ])
                    ->orderByRaw($orderBy)
                    ->groupBy('users_foci.company_profile_id')
                    ->simplePaginate($limit)
                    ->toArray();

                return self::generateListingResponse('main', $companiesList, $menu, $sectionSlug, $slug);
            }
        }

        return $companiesList;
    }

    public static function childListSearch($menu, $sectionSlug, $slug, $childSlug): array
    {
        $limit = 48;
        $companiesList = $condition = [];
        $focusId = $menu['focus_id'];
        $parentFocusId = $menu['parent_focus_id'];
        $categoryId = $menu['category_id'];
        $sectionId = $menu['section_id'];
        $thirdLevelLocation = true;
        $stateId = $cityId = 0;
        $locationQuery = $sectionSlug; //use this variable for country,state and city join condition
        $countrySlug = '';
        $isFeatureCategoryShortEnable = false;

        if ($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city') {
            $isFeatureCategoryShortEnable = true;
        }

        ['fields' => $fields, 'orderBy' => $orderBy] = self::localOrderBYField($isFeatureCategoryShortEnable);

        if ($sectionSlug === 'country') {

            $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa', 'in' => 'india');
            $childSlug = strtolower($childSlug);

            if (in_array($childSlug, $specialCountries)) {
                $countrySlug = array_search($childSlug, $specialCountries);
            }
            else if (strlen($childSlug) > 2) {
                $countrySlug = trim(str_replace('-', ' ', $childSlug));
                $countrySlug = Country::where('short_name', $countrySlug)->value('iso2');
            }
            else
            {
                $countrySlug =$childSlug;
            }

            $orderBy .= '`users_foci`.`percentage` desc, `users_foci`.`company_profile_id` asc';
        }
        else if ($sectionSlug === 'state') {

            $companiesList['state'] = State::getState($childSlug);
            $stateId = (!empty($companiesList['state']) && !empty($companiesList['state']['id'])) ? $companiesList['state']['id'] : 0;
            $orderBy .= '`users_foci`.`percentage` desc, `users_foci`.`company_profile_id` asc';
        }
        else if ($sectionSlug === 'city') {

            //$cityId = Location::getLocationOfCompanyByCityId($childSlug);
            $companiesList['city'] = Location::getCityId($childSlug);
            $cityId = (!empty($companiesList['city']) && (!empty($companiesList['city']['id']))) ? $companiesList['city']['id'] : 0;
            $orderBy .= '`users_foci`.`percentage` desc, `users_foci`.`company_profile_id` asc';
        }
        else {

            $orderBy .= '`users_foci`.`percentage` desc, `users_foci`.`company_profile_id` asc';
            $thirdLevelLocation = false;
            $locationQuery = '';
        }

        if ($thirdLevelLocation === true) {

            $condition[] = ['users_foci.focus_id', $parentFocusId]; // for location query
            $averageReviewFocusId = $parentFocusId;
        }
        else {

            $condition[] = ['users_foci.parent_focus_id', $parentFocusId];
            $condition[] = ['users_foci.focus_id', $focusId];
            $averageReviewFocusId = $focusId;
        }

        $condition[] = ['users_foci.is_parent', 0];
        $condition[] = ['users_foci.is_active', 1];
        $condition[] = ['users_foci.category_id', $categoryId];
        $condition[] = ['users_foci.percentage', '>', 0];

        if ($countrySlug) {
            $companiesList['countrySlug'] = $countrySlug;
        }

        if(request()?->query('sid', '') !== '' || request()?->query('cid', '') !== '' || request()?->query('location', '') !== '') {
            $companiesList['filterLocation'] = self::getNonLocationMenuDetail();
        }

        $companiesList['total'] = DB::table(UsersFocus::select(['users_foci.company_profile_id'])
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
                'locationQuery' => $locationQuery,
                'featuredEnableQuery'=>false
            ])
            ->groupBy('users_foci.company_profile_id'), 'aggregate_table')
            ->selectRaw('count(*) as aggregate')
            ->count();

        if($companiesList['total']) {

            $totalPages = ceil($companiesList['total'] / $limit);
            $currentPage = Paginator::resolveCurrentPage();

            if($currentPage <= $totalPages) {

                $companiesList += UsersFocus::select($fields)
                    ->where($condition)
                    ->childQuery([
                        'categoryId' => $categoryId,
                        'sectionId' => $sectionId,
                        'focusId' => $focusId,
                        'parentFocusId' => $parentFocusId,
                        'slug' => $slug,
                        'countrySlug' => $countrySlug,
                        'stateId' => $stateId,
                        'cityId' => $cityId,
                        'averageReviewFocusId' => $averageReviewFocusId,
                        'locationQuery' => $locationQuery,
                        'featuredEnableQuery'=>true
                    ])
                    ->orderByRaw($orderBy)
                    ->groupBy('users_foci.company_profile_id')
                    ->simplePaginate($limit)
                    ->toArray();

                return self::generateListingResponse('child', $companiesList, $menu, $sectionSlug, $slug, $childSlug);
            }
        }

        return $companiesList;
    }

    public static function industryListSearch($industryMenu): array
    {
        $limit = 48;
        $categoryId = $industryMenu['category_id'];
        $industryId = $industryMenu['industry_id'];
        $condition  = [
            ['users_foci.is_parent', 1],
            ['users_foci.is_active', 1],
            ['users_foci.category_id', $categoryId],
            ['users_foci.percentage', '>', 0]
        ];

        ['fields' => $fields, 'orderBy' => $orderBy] = self::industryOrderBYField();

        if(request()?->query('sid', '') !== '' || request()?->query('cid', '') !== '' || request()?->query('location', '') !== '') {
            $companiesList['filterLocation'] = self::getNonLocationMenuDetail();
        }

        $companiesList['total'] = DB::table(UsersFocus::select(['users_foci.company_profile_id'])
            ->where($condition)
            ->commonIndustryQuery([
                'categoryId' => $categoryId,
                'industryId' => $industryId,
                'locationQuery' => false
            ])
            ->groupBy('users_foci.company_profile_id'), 'aggregate_table')
            ->selectRaw('count(*) as aggregate')
            ->count();

        if($companiesList['total']) {

            $totalPages = ceil($companiesList['total'] / $limit);
            $currentPage = Paginator::resolveCurrentPage();

            if($currentPage <= $totalPages) {

                $companiesList += UsersFocus::select($fields)
                    ->where($condition)
                    ->industryQuery([
                        'categoryId' => $categoryId,
                        'industryId' => $industryId,
                        'locationQuery' => false
                    ])
                    ->groupBy('users_foci.company_profile_id')
                    ->orderByRaw($orderBy)
                    ->simplePaginate($limit)
                    ->toArray();

                return self::generateListingResponse('industry', $companiesList, $industryMenu);
            }
        }

        return $companiesList;
    }

    public static function getLatestUpdatedRecord($companiesList): string
    {
        $latestUpdatedRecord = ArrayUtility::extract($companiesList, '{n}.modified_date');
        rsort($latestUpdatedRecord);
        $latestRecordDate = $latestUpdatedRecord[0] ?? '';

        //if (request()?->query('sort_by', 'any') === '1') {
        if (request()?->query('sort_by') === 'reviews' || request()?->query('sort_by') === 'rating') {

            $latestSortUpdatedRecord = ArrayUtility::extract($companiesList, '{n}.average_reviews_updated');
            rsort($latestSortUpdatedRecord);
            $latestSortRecordDate = $latestSortUpdatedRecord[0];

            return max($latestRecordDate, $latestSortRecordDate);
        }

        return $latestRecordDate;
    }

    protected static function getListingCompanyLocation($companiesLocations, $sectionSlug, $cities, $companiesList, $company)
    {
        if (!empty($companiesLocations[$company['id']])) {

            if (($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city')) {

                $loc = '';

                if (isset($companiesList['state']['state'])) {

                    $loc = $companiesList['state']['state'];
                    if ($companiesList['state']['state'] === 'New Jersey') {
                        $loc = 'NJ';
                    }
                }

                if ($loc === '') {

                    if (!empty($companiesLocations[$company['id']]['city_id']) && isset($cities[$companiesLocations[$company['id']]['city_id']])) {
                        if (!empty($companiesLocations[$company['id']]['country_name'])) {

                            if(($companiesLocations[$company['id']]['country_name'] === 'us') && !empty($companiesLocations[$company['id']]['state'])) {
                                return $companiesLocations[$company['id']]['city'] . ", " . $companiesLocations[$company['id']]['state'];
                            }

                            return $cities[$companiesLocations[$company['id']]['city_id']] . ", " . country_code_to_country($companiesLocations[$company['id']]['country_name']);
                        }

                        return $cities[$companiesLocations[$company['id']]['city_id']];
                    }

                    if (!empty($companiesLocations[$company['id']]['country_name'])) {
                        return country_code_to_country($companiesLocations[$company['id']]['country_name']);
                    }
                }
                else {
                    if (!empty($companiesLocations[$company['id']]['city_id']) && isset($cities[$companiesLocations[$company['id']]['city_id']])) {
                        return $cities[$companiesLocations[$company['id']]['city_id']] . ", " . $loc;
                    }

                    return $loc;
                }

            }
            else {

                if (!empty($companiesLocations[$company['id']]['city'])) {
                    if (!empty($companiesLocations[$company['id']]['country_name'])) {

                        if(($companiesLocations[$company['id']]['country_name'] === 'us') && !empty($companiesLocations[$company['id']]['state'])) {
                            return $companiesLocations[$company['id']]['city'] . ", " . $companiesLocations[$company['id']]['state'];
                        }

                        return $companiesLocations[$company['id']]['city'] . ", " . country_code_to_country($companiesLocations[$company['id']]['country_name']);
                    }

                    return $companiesLocations[$company['id']]['city'];
                }

                if (!empty($companiesLocations[$company['id']]['country_name'])) {
                    return country_code_to_country($companiesLocations[$company['id']]['country_name']);
                }
            }
        }
        else {
            return '';
        }

        return '';
    }

    protected static function getIndustryListingCompanyLocation($companiesLocations, $company): string
    {
        if (!empty($companiesLocations[$company['id']]['city'])) {
            if (!empty($companiesLocations[$company['id']]['country_name'])) {

                if(($companiesLocations[$company['id']]['country_name'] === 'us') && !empty($companiesLocations[$company['id']]['state'])) {
                    return $companiesLocations[$company['id']]['city'] . ", " . $companiesLocations[$company['id']]['state'];
                }

                return $companiesLocations[$company['id']]['city'] . ", " . country_code_to_country($companiesLocations[$company['id']]['country_name']);
            }

            return $companiesLocations[$company['id']]['city'];
        }

        if (!empty($companiesLocations[$company['id']]['country_name'])) {
            return country_code_to_country($companiesLocations[$company['id']]['country_name']);
        }

        return '';
    }

    protected static function generateListingResponse(string $menuType, $companiesList, $menu, $sectionSlug = '', $slug = '', $childSlug = ''): array
    {
        if (!empty($companiesList['data'])) {

            $totalCount = $companiesList['total'] ?? 0;
            $pageNo = $companiesList['current_page'] ?? 0;
            $limitNo = $companiesList['per_page'] ?? 0;
            /* Next Previous page Logic */
            $totalPages = ceil($totalCount / $limitNo);
           $baseUrl = url()->current();

            // 4. Calculate Previous URL
            if ($pageNo > 1) {
                // Page 2 links back to the clean root URL; Page 3+ links to ?page=X
                $companiesList['prevPageUrl'] = ($pageNo === 2) ? $baseUrl : $baseUrl . "?page=" . ($pageNo - 1);
            }

            // 5. Calculate Next URL
            if ($pageNo < $totalPages) {
                $companiesList['nextPageUrl'] = $baseUrl . "?page=" . ($pageNo + 1);
            }

            /* End Next Previous page Logic */
            $position = ($pageNo * $limitNo) - $limitNo + 1;
            $cities = $tabs = [];

            [
                'companiesList' => $companiesList,
                'sponsorCompaniesIds' => $sponsorCompaniesIds,
                'companiesListIds' => $companiesListIds,
                'topReviewId' => $topReviewId
            ] = self::optimizeAndExtractCompaniesList($menu, $companiesList);


            $serviceAndFocusPercentage  = [];
            //$serviceAndFocusPercentage  = ListingCompany::getServiceAndFocusPercentage($companiesListIds, $sponsorCompaniesIds, $menu, $sectionSlug);
            $selectedReviewCategoryWise = CompanyReviewCategory::whereIn('company_profile_id',$companiesListIds)->where('category_id',$menu['category_id'])->get()->toArray();
            $reviewSummaries            = ReviewSummary::getSummary($companiesListIds, $menu['category_id']);
            $selectedReviewId           = ArrayUtility::extract($selectedReviewCategoryWise, '{n}.review_id');
            $reviewIds                  = array_unique(array_merge($topReviewId,$selectedReviewId));
            $companyReviews             = Review::whereIn('id', $reviewIds);

            if($menuType === 'main') {
                $sponsorCompanyUrls     = CompanyLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $menu['category_id'], $menu['focus_id']);
                $directoryContent       = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $menu['category_id'], $slug, $menu['focus_id']);
                $companiesLocations     = Location::getCompanyLocation($companiesListIds, $sectionSlug, $slug);
            } elseif($menuType === 'child') {
                $countrySlug            = $companiesList['countrySlug'] ?? '';
                $sponsorCompanyUrls     = CompanyLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $menu['category_id'], $menu['focus_id'], $menu['parent_focus_id']);
                $directoryContent       = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $menu['category_id'], $slug, $menu['focus_id'], $menu['parent_focus_id']);
                $companiesLocations     = Location::getCompanyLocation($companiesListIds, $sectionSlug, $childSlug, $countrySlug);
            } elseif($menuType === 'industry') {
                $sponsorCompanyUrls         = IndustryLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $menu['category_id'], $menu['industry_id']);
                $directoryContent           = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $menu['category_id'], '', 0);
                $companiesLocations         = Location::getIndustryCompanyLocation($companiesListIds);

            } else {
                $sponsorCompanyUrls = $directoryContent = $companiesLocations = [];
            }

            if(!empty($selectedReviewId)) {
                $companyReviews = $companyReviews->orderBy(DB::raw('FIELD(id, ' . implode(', ', $selectedReviewId) . ')'));
            }

            $companyReviews = $companyReviews->get(['id', 'user_id', 'company_profile_id', 'client_img', 'client_name', 'conclusion', 'overall', 'hidden_identity', 'client_company_name', 'position', 'new', 'project_summary', 'feedback_summary','publish_date'])->toArray();
            $companyReviews = ArrayUtility::combine($companyReviews, '{n}.company_profile_id', '{n}');
            $companyReviews = self::appendCompanyInfoInReview($companyReviews, $companiesList);

            if($companiesList['isSponsorCompanyExists'] === true && in_array($menu['category_id'], config('global.listing_tab_categories', []), true)) {
                $tabs = [
                    'industries' => CompanyIndustry::getListingCompanyIndustries($sponsorCompaniesIds),
                    'clients' => CompanyClient::getListingCompanyClients($sponsorCompaniesIds),
                    'portfolios' => CompanyPortfolio::getListingCompanyPortfolioAndAnalytics($sponsorCompaniesIds),
                    'reviews' => Review::getListingCompanyReviews($sponsorCompaniesIds),
                ];
            }

            if ($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city') {

                $citiesIds = array_unique(ArrayUtility::extract($companiesLocations, '{n}.city_id'));
                $cities = City::whereIn('id', $citiesIds)->pluck('city', 'id')->toArray();
            }

            $companiesList['data'] = Arr::map($companiesList['data'], static function ($company, $index) use($companiesList, $menuType, $menu, $sectionSlug, $position, $sponsorCompanyUrls, $directoryContent, $companyReviews, $reviewSummaries, $companiesLocations, $cities, $serviceAndFocusPercentage, $tabs) {

                $position += $index;
                $profileUrl = route('company.profile', ['slug' => $company['slug']]);

                if ($company['sponsor_type'] > 0) {
                    if($menuType === 'industry') {
                        $sponsorProfileUrl = $sponsorCompanyUrls[$company['id']] ?? $company['website'];
                    } else {
                        $sponsorProfileUrl = sponsor_company_url($company['id'], $menu['focus_id'], $menu['parent_focus_id'], $sponsorCompanyUrls, $company['website']);
                    }
                }
                else {
                    $sponsorProfileUrl = $profileUrl;
                }

                if($menuType === 'industry') {
                    $location = self::getIndustryListingCompanyLocation($companiesLocations, $company);
                } else {
                    $location = self::getListingCompanyLocation($companiesLocations, $sectionSlug, $cities, $companiesList, $company);
                }

                $extraParameters = [
                    'position' => $position,
                    'profile_url' => $profileUrl,
                    'sponsor_profile_url' => $sponsorProfileUrl,
                    'description' => listing_company_description($directoryContent, $company, $menu),
                    'review' => !empty($companyReviews[$company['id']]) ? $companyReviews[$company['id']] : [],
                    'review_summary' => !empty($reviewSummaries[$company['id']]) ? $reviewSummaries[$company['id']] : '',
                    'location' => $location,
                    'address' => !empty($companiesLocations[$company['id']]) ? $companiesLocations[$company['id']] : [],
                    'service_focus' => !empty($serviceAndFocusPercentage[$company['id']]) ? $serviceAndFocusPercentage[$company['id']] : [],
                    'company_ai_tool' => !empty($company['company_ai_tool']) ? $company['company_ai_tool']:[]
                ];

                if(!empty($tabs) && ($company['sponsor_type'] > 0)) {
                    $tabs = [
                        'tabs' => [
                            'industries' => !empty($tabs['industries'][$company['id']]) ? $tabs['industries'][$company['id']] : [],
                            'clients' => !empty($tabs['clients'][$company['id']]) ? $tabs['clients'][$company['id']] : [],
                            'portfolios' => !empty($tabs['portfolios'][$company['id']]) ? $tabs['portfolios'][$company['id']] : [],
                            'reviews' => !empty($tabs['reviews'][$company['id']]) ? $tabs['reviews'][$company['id']] : []
                        ]
                    ];

                    $extraParameters += $tabs;
                }

                $company = Arr::collapse([$company, $extraParameters]);
                return new ListingCompany((new Listing(Arr::prepend($company, ($index + 1), 'index')))->toArray());
            });

            if(!empty($markupSchema = self::makeSchemaJson($companiesList, $menu, $companiesLocations))) {
                $companiesList['schema'] = $markupSchema;
            }
        } else {
            $companiesList['last_update'] = today();
        }

        return $companiesList;
    }

    protected static function appendCompanyInfoInReview($companyReviews, $companiesList): array
    {
        return Arr::map($companyReviews, static function ($review) use($companiesList) {

            $companyId = $review['company_profile_id'];
            $company = collect(array_filter($companiesList['data'], static function($company) use($companyId) {
                return $company['id'] === $companyId;
            }));

            if($company->isNotEmpty()) {
                $company = $company->first();
                $review['slug'] = $company['slug'];
            }

            return (new ListingReview($review))->toArray();
        });
    }

    protected static function mergedCompanyData($menu, array &$companiesList = []): array
    {
        if(!empty($companiesList['data']) && is_array($companiesList['data'])) {

            $companyIds = ArrayUtility::extract($companiesList['data'], '{n}.company_profile_id');

            if (!empty($companyIds)) {
                $companies = CompanyProfile::with(['companyAiTool','companyAiTool.aitool'])->select([
                    'id',
                    'is_sponsered',
                    'total_reviews',
                    'final_average_rating',
                    'total_portfolio',
                    'is_active',
                    'user_id',
                    'company_name',
                    'total_employees',
                    'hourly_rate',
                    'company_pic',
                    'tagline',
                    'company_summary',
                    'updated',
                    'sponsor_type',
                    'website',
                    'slug',
                    'founded_year',
                    'new_key_clients',
                    'top_review_id',
                    'modified_date',
                    'choice_reason_1',
                    'choice_reason_2',
                    'choice_reason_3'
                ])
                    ->where('is_active', 1)
                    ->whereIn('id', $companyIds)
                    ->get()
                    ->map(function ($model) {
                        return array_merge(
                            $model->getRawOriginal(), // raw DB fields
                            [
                                'company_ai_tool' => $model->companyAiTool->map(function ($item) {
                                    if(!empty($item->ai_tool_id) && $item->ai_tool_id > 0){
                                        return[
                                            'id' => $item->id,
                                            'company_ai_tool_name' => !empty($item->aitool->name) ? $item->aitool->name:null
                                        ];
                                    } else {
                                        return[
                                            'id' => $item->id,
                                            'company_ai_tool_name' => !empty($item->custom_ai) ? $item->custom_ai:null
                                        ];
                                    }
                                })->toArray()
                            ]
                        );
                    })
                    ->toArray();

                if (!empty($companies)) {

                    $companiesList['data'] = Arr::map($companiesList['data'], static function ($company) use ($companies, $menu) {
                        $company = Arr::collapse([$company, Arr::last(ArrayUtility::extract($companies, '{n}[id=' . $company['company_profile_id'] . ']'))]);

                        if(is_listing_tab_enable($menu, $company, true)) {
                            $company['new_key_clients'] = CompanyProfile::getCompanyKeyClients($company);
                        } else {
                            unset($company['new_key_clients']);
                        }

                        unset($company['company_profile_id']);
                        return $company;
                    });
                }
            }
        }

        return $companiesList;
    }

    protected static function optimizeAndExtractCompaniesList($menu, array $companiesList = []): array
    {
        self::mergedCompanyData($menu, $companiesList);

        $sponsorCompaniesIds = ArrayUtility::extract($companiesList['data'], '{n}[sponsor_type>0].id');
        $companiesListIds = ArrayUtility::extract($companiesList['data'], '{n}.id');
        $topReviewId = ArrayUtility::extract($companiesList['data'], '{n}[top_review_id>0].top_review_id');

        $companiesList['last_update'] = self::getLatestUpdatedRecord($companiesList['data']);
        $companiesList['isSponsorCompanyExists'] = (!empty($sponsorCompaniesIds));

        $carbonDate1 = Carbon::parse($menu['updated']);
        $carbonDate2 = Carbon::parse($companiesList['last_update'])->setTimezone('UTC');

        if ($carbonDate1->greaterThanOrEqualTo($carbonDate2)) {
            $companiesList['last_update'] = $menu['updated'];
        }

        return [
            'companiesList' => $companiesList,
            'sponsorCompaniesIds' => $sponsorCompaniesIds,
            'companiesListIds' => $companiesListIds,
            'topReviewId' => $topReviewId
        ];
    }

    public static function makeSchemaJson($companiesList, $menu, $companiesLocations): array
    {
        $companyListJson = $serviceJsonList = [];
        $counterNo = 1;

        if(!empty($companiesList['data'])) {
            foreach ($companiesList['data'] as $company) {

                $jsonElement = [
                    "@type" => "ListItem",
                    "position" => $counterNo,
                    "item" => [
                        "@type" => "LocalBusiness",
                        "name" => $company->company_name,
                        "url" => url('/company/' . $company->slug),
                        "image" => $company->company_pic
                    ]
                ];

                if(!empty($company->hourly_rate))
                {
                    $jsonElement['item']['priceRange'] = str_replace('/hr','', $company->hourly_rate);
                }

//                if(!empty($company->founded_year))
//                {
//                    $jsonElement['item']['foundingDate'] =$company->founded_year;
//                }

                if(!empty($addressJsonElement = self::makeLocationSchemaJson($company, $companiesLocations))) {
                    $jsonElement['item'] = array_merge($jsonElement['item'], $addressJsonElement);
                }

                if(!empty($aggregateRatingJsonElement = self::makeAggregateRatingSchemaJson($company))) {
                    $jsonElement['item'] = array_merge($jsonElement['item'], $aggregateRatingJsonElement);
                }



                if($company->total_reviews > 0 && !empty($company->review['conclusion']))
                {
                    $jsonElement['item']['review'] = [
                        "@type" => "Review",
                        "reviewBody" => $company->review['conclusion'],
                        "datePublished" => date('Y-m-d\TH:i:s\Z', strtotime($company->review['publish_date'])),
                         "author"=> [
                                    "@type"=> "Person",
                                    "name"=> $company->review['hidden_identity']<3?$company->review['client_name']:'Anonymous'
                                ],
                         "reviewRating"=> [
                                    "@type"=> "Rating",
                                    "ratingValue"=>  Number::format($company->review['overall'], 1),
                                    "bestRating"=> 5
                         ]
                    ];
                }

                array_walk_recursive($jsonElement, static fn(&$value) => $value = is_string($value) ? utf8_encode($value) : $value);
                $companyListJson[] = $jsonElement;
                $counterNo++;
            }
        }

        if (!empty($companyListJson)) {

            $serviceJsonList = [
                "@type" => "ItemList",
                "@id"=> url()->current()."#itemlist",
                "name" => (!empty($menu['subtitle_text'])) ? strip_tags($menu['subtitle_text']) : (!empty($menu['h2']) ? strip_tags($menu['h2']) : strip_tags($menu['meta_description'])),
                "description" => (!empty($menu['heading_description'])) ? strip_tags($menu['heading_description']) : (!empty($menu['description']) ? strip_tags($menu['description']) : strip_tags($menu['meta_description'])),
                "numberOfItems" => count($companiesList['data']),
                //"numberOfItems" => !empty($companiesList['total']) ? $companiesList['total'] : 0,
                //"itemListOrder"=> "https://schema.org/ItemListOrderAscending",
                "itemListElement" => $companyListJson
            ];
        }

        return $serviceJsonList;
    }

    public static function makeLocationSchemaJson($company, $companiesLocations): array
    {
        $addressJsonElement = [];
        if (!empty($companiesLocations[$company['id']])) {
            $addressJsonElement = [
                'address' => [
                    "@type" => "PostalAddress",
                ]
            ];

            if (!empty($companiesLocations[$company['id']]['country_name'])) {
                $addressJsonElement['address']['addressCountry'] = strtoupper($companiesLocations[$company['id']]['country_name']);
            }

            if (!empty($companiesLocations[$company['id']]['state'])) {
                $addressJsonElement['address']['addressRegion'] = $companiesLocations[$company['id']]['state'];
            }

            if (!empty($companiesLocations[$company['id']]['city'])) {
                $addressJsonElement['address']['addressLocality'] = $companiesLocations[$company['id']]['city'];
            }

            if (!empty($companiesLocations[$company['id']]['postal_code'])) {
                $addressJsonElement['address']['postalCode'] = $companiesLocations[$company['id']]['postal_code'];
            }
            else
            {
                $addressJsonElement['address']['postalCode'] = '00000';
            }

            if (!empty($companiesLocations[$company['id']]['street'])) {
                $addressJsonElement['address']['streetAddress'] = $companiesLocations[$company['id']]['street'];
            }
            else
            {
                $addressJsonElement['address']['streetAddress'] =$addressJsonElement['address']['addressCountry'];
            }

            if (!empty($companiesLocations[$company['id']]['telephone']))
            {
                $addressJsonElement['address']['telephone'] = $companiesLocations[$company['id']]['telephone'];
            }
            else
            {
                $addressJsonElement['address']['telephone'] = '012345678';
            }
        }

        return $addressJsonElement;
    }

    public static function makeAggregateRatingSchemaJson($company): array
    {
        if($company->total_reviews > 0) {
            return [
                "aggregateRating" => [
                    "@type" => "AggregateRating",
                    "reviewCount" => $company->total_reviews,
                    "bestRating" => 5,
                    "worstRating" => 1,
                    "ratingValue" => $company->final_average_rating
                ]
            ];
        }

        return [];
    }

    public static function getNonLocationMenuDetail()
    {
        if(request()?->query('sid', '') !== '')
        {
            return State::where('id', request()->query('sid'))->first()?->toArray();
        }
        else if(request()?->query('cid', '') !== '')
        {
            return City::where('id', request()->query('cid'))->first()?->toArray();
        }
        else if(request()?->query('location', '') !== '')
        {
            return Country::where('iso2',request()->query('location'))->first()?->toArray();
        }
    }
}
