<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\City;
use App\Models\Menu;
use App\Models\Review;
use App\Models\Listing;
use App\Models\Location;
use Illuminate\Pagination\Paginator;
use Illuminate\View\View;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\IndustryMenu;
use App\Support\ArrayUtility;
use App\Support\ServiceFilters;
use Illuminate\Routing\Redirector;
use App\Models\CompanyLocationUrl;
use App\Models\IndustryLocationUrl;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use App\Models\CompanyDirectoryContent;
use Illuminate\Contracts\Foundation\Application;
use Symfony\Component\VarDumper\VarDumper;

class ServiceListingController extends Controller
{
    /**
     * Display the list of companies.
     *
     * If no token is present, display the link request form.
     *
     * @param string $sectionSlug
     * @param string $categorySlug
     * @param string $slug
     * @param string $childSlug
     * @return Application|Factory|\Illuminate\Contracts\View\View|Redirector|RedirectResponse
     */
    public function oldListing($sectionSlug = '', $categorySlug = '', $slug = '', $childSlug = ''): \Illuminate\Contracts\View\View|Factory|Application|Redirector|RedirectResponse
    {
        if (str_starts_with($childSlug, 'page:')) {

            if(($page = (int) str_replace('page:', '', $childSlug)) > 1)
                return redirect(substr(url()->current(), 0, strrpos( url()->current(), '/page:')) . '?page=' . $page);

            return redirect(substr(url()->current(), 0, strrpos( url()->current(), '/page:')));
        }

        $menu = Menu::checkPlatform($sectionSlug, $categorySlug, $slug, $childSlug);

        if (!$menu)
            abort(404);

        $this->set('menu', $menu);
        $this->set('type', $sectionSlug);
        $this->set('slug', $slug);
        $this->set('ptype', $categorySlug);
        $this->set('parent_slug', $menu['tab_links']['directory']);
        $this->set('tablinks', $menu['tab_links']);
        $this->set('parent_type', $menu['parent_section_slug']);
        $this->set('secondlevel_parent_section', $menu['second_level_parent_section']);
        $this->set('category_id', $menu['category_id']);
        $this->set('focus_id', $menu['focus_id']);
        $this->set('parent_focus_id', $menu['parent_focus_id']);
        $this->set('google_ads', true);
        $this->set('child_slug', '');
        $this->set('metaTitle', $menu['meta_title']);
        $this->set('metaDescription', $menu['meta_description']);
        $this->set('metaKeywords', $menu['meta_keywords']);

        if ($childSlug)
            $this->set('child_slug', $childSlug);

        if (isset($menu['related_categories']) && !empty($menu['related_categories'])) {

            $relatedCategories = json_encode(Arr::where(json_decode($menu['related_categories']), function ($value) use ($menu) {
                return ($value != $menu['id']);
            }));
            $relatedCategories = Menu::relatedCategories($relatedCategories);
            $this->set('relatedCategories', $relatedCategories);
        }

        if (!empty($childSlug))
            $result = $this->_childDirectoryList($menu, $sectionSlug, $slug, $childSlug);
        else
            $result = $this->_directoryList($menu, $sectionSlug, $slug);

        if ($result instanceof RedirectResponse)
            return $result;

        if (!empty($slug)) {
            if ($sectionSlug == 'country') {

                $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa','in'=>'india');
                $slug = strtolower($slug);

                if (in_array($slug, $specialCountries))
                    $slug = array_search($slug, $specialCountries);

                $this->set('country_slug', strtolower($slug));
            }

        }

        return view('service-listing.index');
    }

    /**
     * Display the list of companies.
     *
     * If no token is present, display the link request form.
     *
     * @param string $slug
     * @param string $childSlug
     * @return Application|Factory|\Illuminate\Contracts\View\View|Redirector|RedirectResponse|null
     */
    public function seoListing(string $slug, $childSlug = ''): Factory|\Illuminate\Contracts\View\View|Application|Redirector|RedirectResponse|null
    {
        $condition = [
            ['slug', $slug],
            ['tab', 'directory'],
            ['is_active', true]
        ];

        if ($childSlug)
            $condition = [
                ['slug', $childSlug],
                ['parent_focus_slug', $slug],
                ['tab', 'directory'],
                ['is_active', true],
                ['is_hide', false]
            ];

        $menu = Menu::with('section:id,slug')
            ->where($condition)
            ->first();

        if (!empty($menu)) {

            $menu = $menu->toArray();
            $sectionSlug = $menu['section']['slug'];
            $categorySlug = $menu['category_slug'];
            $slug = $menu['slug'];

            if ($childSlug) {

                $slug = $menu['parent_focus_slug'];
                $childSlug = $menu['slug'];
            }

            $this->set('listingType', 'seoListing');

            return $this->oldListing($sectionSlug, $categorySlug, $slug, $childSlug);
        } else
            abort(404);

        return null;
    }

    /**
     * Display the list of companies.
     *
     * If no token is present, display the link request form.
     *
     * @param string $categorySlug
     * @param string $slug
     * @param string $childSlug
     * @return Factory|\Illuminate\Contracts\View\View|View|Application|Redirector|RedirectResponse|null
     */
    public function listing(string $categorySlug, $slug = '', $childSlug = ''): Factory|\Illuminate\Contracts\View\View|View|Application|Redirector|RedirectResponse|null
    {
        $condition = [['slug', $categorySlug], ['tab', 'directory'], ['is_active', true], ['is_hide', false]];

        if ($childSlug)
            $condition = [['slug', $childSlug], ['category_slug', $categorySlug], ['parent_focus_slug', $slug], ['tab', 'directory'], ['is_active', true], ['is_hide', false]];
        elseif ($slug)
            $condition = [['slug', $slug], ['category_slug', $categorySlug], ['tab', 'directory'], ['is_active', true], ['is_hide', false]];

        $menu = Menu::with('section:id,slug')->where($condition)->first();

        if (!empty($menu)) {

            $menu = $menu->toArray();
            $sectionSlug = $menu['section']['slug'];
            $categorySlug = $menu['category_slug'];

            $this->set('listingType', 'listing');

            if ($slug && $childSlug) {

                $slug = $menu['parent_focus_slug'];
                $childSlug = $menu['slug'];
                return $this->oldListing($sectionSlug, $categorySlug, $slug, $childSlug);
            } else {

                if ($slug)
                    $slug = $menu['slug'];
                return $this->oldListing($sectionSlug, $categorySlug, $slug);
            }

        } else {

            $menu = IndustryMenu::where([
                ['category_slug', $categorySlug],
                ['slug', $slug]
            ])->first();

            if (!$menu)
                return redirect()->intended();
            else {

                $menu = $menu->toArray();
                $categorySlug = $menu['category_slug'];
                $industrySlug = $menu['slug'];
                return $this->industryListing($categorySlug, $industrySlug);
            }
        }
    }

    /**
     * Display the list of companies.
     *
     * @param string $categorySlug
     * @param string $industrySlug
     * @return Application|Factory|\Illuminate\Contracts\View\View|RedirectResponse|Redirector|null
     */
    public function industryListing(string $categorySlug, $industrySlug = ''): Application|Factory|\Illuminate\Contracts\View\View|RedirectResponse|Redirector|null
    {
        $companiesList = $relatedCategories = $serviceJsonList = $sponsorCompaniesIds = $sponsorCompanyUrls = $companyPercentage = $directoryContent = $companiesLocations = $companyReviews = [];
        $latestRecordDate = today();

        $industryMenu = IndustryMenu::where([
            ['category_slug', $categorySlug],
            ['slug', $industrySlug]
        ])
            ->first();

        if (is_null($industryMenu) || empty($industryMenu))
            abort(404);
        else {

            $industryMenu = $industryMenu->toArray();
            $categoryId = $industryMenu['category_id'];
            $industryId = $industryMenu['industry_id'];

            $this->set('listingType', 'industryListing');
            $this->set('category_id', $categoryId);
            $this->set('type', 'industry');

            try {

                if( is_cacheable_url() ) {
                    $companiesList = Cache::store(config('global.listing_cache_driver', 'memcached'))->remember(get_cache_key(), 3600, function () use($industryMenu) {
                        return Listing::industryListSearch($industryMenu);
                    });
                } else
                    $companiesList = Listing::industryListSearch($industryMenu);

                if (!empty($companiesList['data'])) {

                    $sponsorCompaniesIds = ArrayUtility::extract($companiesList['data'], '{n}[sponsor_type>0].id');
                    $sponsorCompanyUrls = IndustryLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $categoryId, $industryId);
                    $companiesListIds = ArrayUtility::extract($companiesList['data'], '{n}.id');
                    $directoryContent = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $categoryId, [], 0);
                    $companiesLocations = Location::getIndustryCompanyLocation($companiesListIds);
                    $topReviewId = ArrayUtility::extract($companiesList['data'], '{n}[top_review_id>0].top_review_id');
                    $companyReviews = Review::whereIn('id', $topReviewId)->get(['id', 'company_profile_id', 'reviewer_id', 'project_name', 'client_img', 'client_name', 'overall', 'publish_date', 'conclusion', 'position', 'client_company_name', 'short_feedback_summary'])->toArray();
                    $companyReviews = ArrayUtility::combine($companyReviews, '{n}.company_profile_id', '{n}');
                    $latestRecordDate = Listing::getLatestUpdatedRecord($companiesList['data']);

                } else {

                    $isRedirect = $this->_emptyPageRedirect(true);
                    if ($isRedirect instanceof RedirectResponse)
                        return $isRedirect;
                }
            } catch (Exception) {
            }

            if (isset($industryMenu['related_categories']) && !empty($industryMenu['related_categories'])) {

                $relatedCategories = json_encode(Arr::where(json_decode($industryMenu['related_categories']), function ($value) use ($industryMenu) {
                    return ($value != $industryMenu['id']);
                }));
                $relatedCategories = IndustryMenu::relatedCategories($relatedCategories);
            }

            $menuItems = Menu::menuList();

            $this->set('menu', $industryMenu);
            $this->set('companiesList', $companiesList);
            $this->set('isSponsorCompanyExists', (!empty($sponsorCompaniesIds)));
            $this->set('sponsorCompanyUrls', $sponsorCompanyUrls);
            $this->set('directoryContent', $directoryContent);
            $this->set('companiesLocations', $companiesLocations);
            $this->set('companyReviews', $companyReviews);
            $this->set('last_update', $latestRecordDate);
            $this->set('relatedCategories', $relatedCategories);
            $this->set('childMenuList', $menuItems['child']);
            $this->set('parentMenuList', $menuItems['parent']);
            $this->set('sectionMenuList', $menuItems['section']);
            $this->set('metaTitle', $industryMenu['meta_title']);
            $this->set('metaDescription', $industryMenu['meta_description']);
            $this->set('metaKeywords', $industryMenu['meta_keywords']);

            return view('service-listing.index');
        }

        return null;
    }

    protected function _childDirectoryList($menu, $sectionSlug, $slug, $childSlug): Redirector|RedirectResponse|Application|null
    {
        $cities = [];
        $focusId = $menu['focus_id'];
        $categoryId = $menu['category_id'];
        $parentFocusId = $menu['parent_focus_id'];
        $companiesList = $serviceJsonList = $sponsorCompaniesIds = $sponsorCompanyUrls = $companyPercentage = $directoryContent = $companiesLocations = $companyReviews = [];
        $latestRecordDate = today();

        try {
            if( is_cacheable_url() ) {
                $companiesList = Cache::store(config('global.listing_cache_driver', 'memcached'))->remember(get_cache_key(), 3600, function () use($menu, $sectionSlug, $slug, $childSlug) {
                    return Listing::childListSearch($menu, $sectionSlug, $slug, $childSlug);
                });
            } else
                $companiesList = Listing::childListSearch($menu, $sectionSlug, $slug, $childSlug);

            if (!empty($companiesList['data'])) {

                Listing::makeSchemaJson($companiesList['data'], $menu);
                $sponsorCompaniesIds = ArrayUtility::extract($companiesList['data'], '{n}[sponsor_type>0].id');
                $sponsorCompanyUrls = CompanyLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $categoryId, $focusId, $parentFocusId);
                $companiesListIds = ArrayUtility::extract($companiesList['data'], '{n}.id');
                $directoryContent = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $categoryId, $slug, $focusId, $parentFocusId);
                $topReviewId = ArrayUtility::extract($companiesList['data'], '{n}[top_review_id>0].top_review_id');
                $companyReviews = Review::whereIn('id', $topReviewId)->get(['id', 'company_profile_id', 'reviewer_id', 'project_name', 'client_img', 'client_name', 'overall', 'publish_date', 'conclusion', 'position', 'client_company_name', 'short_feedback_summary'])->toArray();
                $companyReviews = ArrayUtility::combine($companyReviews, '{n}.company_profile_id', '{n}');
                $latestRecordDate = Listing::getLatestUpdatedRecord($companiesList['data']);
                $countrySlug = '';

                if (isset($companiesList['countrySlug']))
                    $countrySlug = $companiesList['countrySlug'];

                $companiesLocations = Location::getCompanyLocation($companiesListIds, $sectionSlug, $childSlug, $countrySlug);

                if ($sectionSlug == 'country' || $sectionSlug == 'state' || $sectionSlug == 'city') {

                    $citiesIds = array_unique(ArrayUtility::extract($companiesLocations, '{n}.city_id'));
                    $cities = City::whereIn('id', $citiesIds)
                        ->pluck('city', 'id')
                        ->toArray();
                }

            } else {

                $isRedirect = $this->_emptyPageRedirect(!($sectionSlug == 'country' || $sectionSlug == 'state' || $sectionSlug == 'city'));
                if ($isRedirect instanceof RedirectResponse)
                    return $isRedirect;
            }
        } catch (Exception) {
        }

        $this->set('companiesList', $companiesList);
        $this->set('isSponsorCompanyExists', (!empty($sponsorCompaniesIds)));
        $this->set('sponsorCompanyUrls', $sponsorCompanyUrls);
        $this->set('directoryContent', $directoryContent);
        $this->set('companyReviews', $companyReviews);
        $this->set('companiesLocations', $companiesLocations);
        $this->set('last_update', $latestRecordDate);
        $this->set('cities', $cities);

        return null;
    }

    protected function _directoryList($menu, $sectionSlug, $slug): Redirector|RedirectResponse|Application|null
    {
        $cities = [];
        $focusId = $menu['focus_id'];
        $categoryId = $menu['category_id'];
        $companiesList = $serviceJsonList = $sponsorCompaniesIds = $sponsorCompanyUrls = $companyPercentage = $directoryContent = $companiesLocations = $companyReviews = [];
        $latestRecordDate = today();

        try {

            if( is_cacheable_url() ) {
                $companiesList = Cache::store(config('global.listing_cache_driver', 'memcached'))->remember(get_cache_key(), 3600, function () use($menu, $sectionSlug, $slug) {
                    return Listing::regularListSearch($menu, $sectionSlug, $slug);
                });
            } else
                $companiesList = Listing::regularListSearch($menu, $sectionSlug, $slug);

            if (!empty($companiesList['data'])) {

                $serviceJsonList = Listing::makeSchemaJson($companiesList['data'], $menu);
                $sponsorCompaniesIds = ArrayUtility::extract($companiesList['data'], '{n}[sponsor_type>0].id');
                $sponsorCompanyUrls = CompanyLocationUrl::getSponsorCompanyUrls($sponsorCompaniesIds, $categoryId, $focusId);
                $companiesListIds = ArrayUtility::extract($companiesList['data'], '{n}.id');
                $directoryContent = CompanyDirectoryContent::getParentChildDirectoryContent($companiesListIds, $categoryId, $slug, $focusId);
                $companiesLocations = Location::getCompanyLocation($companiesListIds, $sectionSlug, $slug);
                $topReviewId = ArrayUtility::extract($companiesList['data'], '{n}[top_review_id>0].top_review_id');
                $companyReviews = Review::whereIn('id', $topReviewId)->get(['id', 'company_profile_id', 'reviewer_id', 'project_name', 'client_img', 'client_name', 'overall', 'publish_date', 'conclusion', 'position', 'client_company_name', 'short_feedback_summary'])->toArray();
                $companyReviews = ArrayUtility::combine($companyReviews, '{n}.company_profile_id', '{n}');
                $latestRecordDate = Listing::getLatestUpdatedRecord($companiesList['data']);

                if ($sectionSlug == 'country' || $sectionSlug == 'state' || $sectionSlug == 'city') {

                    $citiesIds = array_unique(ArrayUtility::extract($companiesLocations, '{n}.city_id'));
                    $cities = City::whereIn('id', $citiesIds)->pluck('city', 'id')->toArray();
                }

            } else {

                $isRedirect = $this->_emptyPageRedirect(!($sectionSlug == 'country' || $sectionSlug == 'state' || $sectionSlug == 'city'));
                if ($isRedirect instanceof RedirectResponse)
                    return $isRedirect;
            }
        } catch (Exception) {
        }

        $this->set('serviceJsonList', $serviceJsonList);
        $this->set('companiesList', $companiesList);
        $this->set('isSponsorCompanyExists', (!empty($sponsorCompaniesIds)));
        $this->set('sponsorCompanyUrls', $sponsorCompanyUrls);
        $this->set('directoryContent', $directoryContent);
        $this->set('companyReviews', $companyReviews);
        $this->set('companiesLocations', $companiesLocations);
        $this->set('last_update', $latestRecordDate);
        $this->set('cities', $cities);

        return null;
    }

    protected function _emptyPageRedirect($isLocationPage = false): Redirector|Application|RedirectResponse|null
    {
        if($isLocationPage)
            $selectedFilters = ServiceFilters::getSelectedFilters();
        else
            $selectedFilters = ServiceFilters::getSelectedFilters(null, ['locations']);

        $totalSelectedFilters = ServiceFilters::getTotalSelectedFilters($selectedFilters);

        if ( !$totalSelectedFilters && request()->query('page'))
            return redirect(url()->current());
        elseif ($totalSelectedFilters && ((int) request()->query('page')  > 1)) {

            if((int) request()->query('sort_by') == 1)
                $selectedFilters['sort_by'] = 1;

            $queryStrings = http_build_query(Arr::only(request()->query(), array_keys($selectedFilters)));
            if (!empty($queryStrings))
                return redirect(url()->current() . '?' . $queryStrings);
            else
                return redirect(url()->current());
        }

        return null;
    }

    public function filterList(Request $request): Factory|\Illuminate\Contracts\View\View|Application
    {
        if ($request->ajax()) {

            $this->set('category_id', $request->query('category_id', ''));
            $this->set('type', $request->query('type', ''));
            return view('service-listing.partials.filterList');

        } else
            abort(404);
    }
}
