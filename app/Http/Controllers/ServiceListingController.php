<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Exception;
use JsonException;
use App\Models\Menu;
use App\Models\Listing;
use Illuminate\View\View;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\IndustryMenu;
use App\Support\ServiceFilters;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Foundation\Application;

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
    public function oldListing(string $sectionSlug = '', string $categorySlug = '', string $slug = '', string $childSlug = ''): \Illuminate\Contracts\View\View|Factory|Application|Redirector|RedirectResponse
    {
        if (str_starts_with($childSlug, 'page:') || str_starts_with($slug, 'page:')) {

            if(($page = (int) str_replace('page:', '', $childSlug)) > 1) {
                return redirect(substr(urldecode(url()->current()), 0, strrpos(urldecode(url()->current()), '/page:')) . '?page=' . $page, 301);
            }

            if(($page = (int) str_replace('page:', '', $slug)) > 1) {
                return redirect(substr(urldecode(url()->current()), 0, strrpos(urldecode(url()->current()), '/page:')) . '?page=' . $page, 301);
            }

            return redirect(substr(url()->current(), 0, strrpos( url()->current(), '/page:')), 301);
        }

        $menu = Menu::checkPlatform($sectionSlug, $categorySlug, $slug, $childSlug);

        if (!$menu) {
            $this->sendSlackNotification('Service Listing', [
                'message' => 'Menu Not Found'
            ]);
            abort(404);
        }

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
        $this->set('categoryList', Category::getActiveCategoriesList());

        if ($childSlug) {
            $this->set('child_slug', $childSlug);
        }

        $this->_setRelatedPages($menu);

        if (!empty($childSlug)) {
            $result = $this->_childDirectoryList($menu, $sectionSlug, $slug, $childSlug);
        }
        else {
            $result = $this->_directoryList($menu, $sectionSlug, $slug);
        }

        if ($result instanceof RedirectResponse) {
            return $result;
        }

        if (!empty($slug) && $sectionSlug === 'country') {

            $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa','in'=>'india');
            $slug = strtolower($slug);

            if (in_array($slug, $specialCountries)) {
                $slug = (string) array_search($slug, $specialCountries);
            }

            $this->set('country_slug', strtolower($slug));
        }

        if (in_array($menu['category_id'], config('global.listing_old_design_categories', []), true))
        {
            return view('service-old-design-listing.index');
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
    public function seoListing(string $slug, string $childSlug = ''): Factory|\Illuminate\Contracts\View\View|Application|Redirector|RedirectResponse|null
    {
        if(($page = (int) str_replace('page:', '', $childSlug)) > 1) {
            return redirect(substr(urldecode(url()->current()), 0, strrpos(urldecode(url()->current()), '/page:')) . '?page=' . $page, 301);
        }

        $condition = [
            ['slug', $slug],
            ['tab', 'directory'],
            ['is_active', true]
        ];

        if ($childSlug) {
            $condition = [
                ['slug', $childSlug],
                ['parent_focus_slug', $slug],
                ['tab', 'directory'],
                ['is_active', true],
                ['is_hide', false]
            ];
        }

        $menu = Menu::with('section:id,slug')
            ->where($condition)
            ->first();

        if ($menu !== null) {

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
        }

        $this->sendSlackNotification('Service Listing', [
            'message' => 'Menu Not Found'
        ]);
        abort(404);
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
    public function listing(string $categorySlug, string $slug = '', string $childSlug = ''): Factory|\Illuminate\Contracts\View\View|View|Application|Redirector|RedirectResponse|null
    {
        if ($slug === '0' || $childSlug === '0') {
            abort(404); // Return a 404
        }
        $menu = Menu::with('section:id,slug');
        $condition = [['slug', $categorySlug], ['tab', 'directory'], ['is_active', true], ['is_hide', false]];

        if ($childSlug) {
            $menu->whereRaw('CHAR_LENGTH(slug) = CHAR_LENGTH(?)', [$childSlug]);
            $condition = [['slug', $childSlug], ['category_slug', $categorySlug], ['parent_focus_slug', $slug], ['tab', 'directory'], ['is_active', true], ['is_hide', false]];
        }
        elseif ($slug) {
            $menu->whereRaw('CHAR_LENGTH(slug) = CHAR_LENGTH(?)', [$slug]);
            $condition = [['slug', $slug], ['category_slug', $categorySlug], ['tab', 'directory'], ['is_active', true], ['is_hide', false]];
        }

        $menu = $menu->where($condition)->first();

        if ($menu !== null) {

            $menu = $menu->toArray();
            $sectionSlug = $menu['section']['slug'];
            $categorySlug = $menu['category_slug'];

            $this->set('listingType', 'listing');

            if ($slug && $childSlug) {

                $slug = $menu['parent_focus_slug'];
                $childSlug = $menu['slug'];
                return $this->oldListing($sectionSlug, $categorySlug, $slug, $childSlug);
            }

            if ($slug) {
                $slug = $menu['slug'];
            }
            return $this->oldListing($sectionSlug, $categorySlug, $slug);

        }

        if(!empty($childSlug)) {
            abort(404);
        }

        $menu = IndustryMenu::where([
                ['category_slug', $categorySlug],
                ['slug', $slug]
            ])
            ->whereRaw('CHAR_LENGTH(slug) = CHAR_LENGTH(?)', [$slug])
            ->first();

        if (!$menu) {
            abort(404);
        }

        $menu = $menu->toArray();
        $categorySlug = $menu['category_slug'];
        $industrySlug = $menu['slug'];
        return $this->industryListing($categorySlug, $industrySlug);
    }

    public function newListing(Request $request): Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|Redirector|RedirectResponse|Application|null
    {
        $url = trim($request->getPathInfo(), '/');
        $sectionSlug = $slug = $childSlug = '';
        $menu = Menu::where('url', $url)
            ->where([['tab', 'directory'], ['is_active', true], ['is_hide', false]])
            ->with('section:id,slug')
            ->first();

        if (!$menu) {
            return $this->newIndustryListing($url);
        }

        if(!empty($menu->section)) {
            $sectionSlug = $menu->section->slug;
        }

        if($menu->is_parent === 0) {
            $slug = $menu->slug;
        }

        if(!is_null($menu->parent_focus_slug) && $menu->is_child === 1) {
            $slug = $menu->parent_focus_slug;
            $childSlug = $menu->slug;
        }

        $this->_setRelatedPages($menu);

        if (!empty($childSlug)) {
            $result = $this->_childDirectoryList($menu, $sectionSlug, $slug, $childSlug);
        }
        else {
            $result = $this->_directoryList($menu, $sectionSlug, $slug);
        }

        if ($result instanceof RedirectResponse) {
            return $result;
        }

        $this->set('metaTitle', $menu->meta_title);
        $this->set('metaDescription', $menu->meta_description);
        if (in_array($menu->category_id, config('global.listing_old_design_categories', []), true))
        {
            return view('service-old-design-listing.index', ['menu' => $menu, 'type' => $sectionSlug, 'category_id' => $menu->category_id,'categoryList'=> Category::getActiveCategoriesList()]);
        }
        return view('service-listing.index', ['menu' => $menu, 'type' => $sectionSlug, 'category_id' => $menu->category_id,'categoryList'=> Category::getActiveCategoriesList()]);
    }

    protected function _childDirectoryList($menu, $sectionSlug, $slug, $childSlug): Redirector|RedirectResponse|Application|null
    {
        $companiesList = [];

        try {
            if( is_cacheable_url() ) {
                $companiesList = Cache::store(config('global.listing_cache_driver', 'memcached'))->remember(get_cache_key(), 3600, function () use($menu, $sectionSlug, $slug, $childSlug) {
                    return Listing::childListSearch($menu, $sectionSlug, $slug, $childSlug);
                });
            } else {
                $companiesList = Listing::childListSearch($menu, $sectionSlug, $slug, $childSlug);
            }
            
            if (empty($companiesList['data'])) {

                $isRedirect = $this->_emptyPageRedirect(!($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city'));
                if ($isRedirect instanceof RedirectResponse) {
                    return $isRedirect;
                }
            }
        } catch (Exception $e) {
            $this->sendSlackNotification('Service Listing', [
                'message' => $e->getMessage(),
                'code' => 200,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }

        $this->set('companiesList', $companiesList);

        return null;
    }

    protected function _directoryList($menu, $sectionSlug, $slug): Redirector|RedirectResponse|Application|null
    {
        $companiesList = [];

        try {

            // if( is_cacheable_url() ) {
            //     $companiesList = Cache::store(config('global.listing_cache_driver', 'memcached'))->remember(get_cache_key(), 3600, function () use($menu, $sectionSlug, $slug) {
            //         return Listing::regularListSearch($menu, $sectionSlug, $slug);
            //     });
            // } else {
                $companiesList = Listing::regularListSearch($menu, $sectionSlug, $slug);
            // }

            if (empty($companiesList['data'])) {

                $isRedirect = $this->_emptyPageRedirect(!($sectionSlug === 'country' || $sectionSlug === 'state' || $sectionSlug === 'city'));
                if ($isRedirect instanceof RedirectResponse) {
                    return $isRedirect;
                }
            }
        } catch (Exception $e) {
            $this->sendSlackNotification('Service Listing', [
                'message' => $e->getMessage(),
                'code' => 200,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }

        $this->set('companiesList', $companiesList);

        return null;
    }

    /**
     * Display the list of companies.
     *
     * @param string $categorySlug
     * @param string $industrySlug
     * @return Application|Factory|\Illuminate\Contracts\View\View|RedirectResponse|Redirector|null
     */
    public function industryListing(string $categorySlug, string $industrySlug = ''): Application|Factory|\Illuminate\Contracts\View\View|RedirectResponse|Redirector|null
    {
        $industryMenu = IndustryMenu::where([
                ['category_slug', $categorySlug],
                ['slug', $industrySlug]
            ])
            ->whereRaw('CHAR_LENGTH(slug) = CHAR_LENGTH(?)', [$industrySlug])
            ->first();
        return $this->_industryListing($industryMenu);
    }

    public function newIndustryListing(string $url = ''): Application|Factory|\Illuminate\Contracts\View\View|RedirectResponse|Redirector|null
    {
        $industryMenu = IndustryMenu::where('url', $url)->first();
        return $this->_industryListing($industryMenu);
    }

    private function _industryListing(IndustryMenu|Builder|Model|null $industryMenu): Application|Factory|\Illuminate\Contracts\View\View|RedirectResponse|Redirector|null
    {
        $companiesList = $relatedCategories = [];

        if ($industryMenu === null) {
            $this->sendSlackNotification('Service Listing', [
                'message' => 'Menu Not Found'
            ]);
            abort(404);
        }
        else {
            $this->set('listingType', 'industryListing');
            $this->set('category_id', $industryMenu->category_id);
            $this->set('type', 'industry');

            try {

                if (is_cacheable_url()) {
                    $companiesList = Cache::store(config('global.listing_cache_driver', 'memcached'))->remember(get_cache_key(), 3600, function () use ($industryMenu) {
                        return Listing::industryListSearch($industryMenu);
                    });
                } else {
                    $companiesList = Listing::industryListSearch($industryMenu);
                }

                if (empty($companiesList['data'])) {

                    $isRedirect = $this->_emptyPageRedirect(true);
                    if ($isRedirect instanceof RedirectResponse) {
                        return $isRedirect;
                    }
                }
            } catch (Exception $e) {
                $this->sendSlackNotification('Service Listing', [
                    'message' => $e->getMessage(),
                    'code' => 200
                ]);
            }

            if (!empty($industryMenu->related_menus)) {

                try {
                    $relatedCategories = json_encode(Arr::where(json_decode($industryMenu->related_menus, false, 512, JSON_THROW_ON_ERROR), static function ($value) use ($industryMenu) {
                        return ($value !== $industryMenu['id']);
                    }), JSON_THROW_ON_ERROR);
                } catch (JsonException $e) {
                    $this->sendSlackNotification('Service Listing', [
                        'message' => $e->getMessage(),
                        'line' => $e->getLine(),
                        'code' => 200
                    ]);
                }

                $relatedCategories = IndustryMenu::relatedCategories($relatedCategories);
            }

            $menuItems = Menu::menuList();

            $this->set('menu', $industryMenu);
            $this->set('companiesList', $companiesList);
            $this->set('relatedCategories', $relatedCategories);
            $this->set('childMenuList', $menuItems['child']);
            $this->set('parentMenuList', $menuItems['parent']);
            $this->set('sectionMenuList', $menuItems['section']);
            $this->set('metaTitle', $industryMenu['meta_title']);
            $this->set('metaDescription', $industryMenu['meta_description']);
            $this->set('metaKeywords', $industryMenu['meta_keywords']);
            $this->set('categoryList', Category::getActiveCategoriesList());
            $this->set('insights',Blog::listServiceInsights($industryMenu['category_id']));

            if (in_array($industryMenu['category_id'], config('global.listing_old_design_categories', []), true))
            {
                return view('service-old-design-listing.index');
            }
            return view('service-listing.index');
        }
    }

    protected function _emptyPageRedirect($isLocationPage = false): Redirector|Application|RedirectResponse|null
    {
        if($isLocationPage) {
            $selectedFilters = ServiceFilters::getSelectedFilters();
        }
        else {
            $selectedFilters = ServiceFilters::getSelectedFilters(null, ['locations']);
        }

        $totalSelectedFilters = ServiceFilters::getTotalSelectedFilters($selectedFilters);

        if (!$totalSelectedFilters && request()?->query('page')) {
            return redirect(url()->current());
        }

        if ($totalSelectedFilters && ((int) request()?->query('page')  > 1)) {

            if((int) request()?->query('sort_by') === 1) {
                $selectedFilters['sort_by'] = 1;
            }

            $queryStrings = http_build_query(Arr::only(request()?->query(), array_keys($selectedFilters)));
            if (!empty($queryStrings)) {
                return redirect(url()->current() . '?' . $queryStrings);
            }

            return redirect(url()->current());
        }

        return null;
    }

    private function _setRelatedPages($menu): void
    {
        $relatedCategories = $relatedLocations = $relatedIndustries = [];
        if (!empty($menu['related_categories'])) {

            try {
                $relatedCategories = json_encode(Arr::where(json_decode($menu['related_categories'], false, 512, JSON_THROW_ON_ERROR), static function ($value) use ($menu) {
                    return ($value !== $menu['id']);
                }), JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                $this->sendSlackNotification('Service Listing', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'code' => 200
                ]);
            }

            $relatedCategories = Menu::relatedCategories($relatedCategories);
        }

        if (!empty($menu['related_locations'])) {

            try {
                $relatedLocations = json_encode(Arr::where(json_decode($menu['related_locations'], false, 512, JSON_THROW_ON_ERROR), static function ($value) use ($menu) {
                    return ($value !== $menu['id']);
                }), JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                $this->sendSlackNotification('Service Listing', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'code' => 200
                ]);
            }

            $relatedLocations = Menu::relatedCategories($relatedLocations);
        }

        if (!empty($menu['related_industries'])) {

            try {
                $relatedIndustries = json_encode(Arr::where(json_decode($menu['related_industries'], false, 512, JSON_THROW_ON_ERROR), static function ($value) use ($menu) {
                    return ($value !== $menu['id']);
                }), JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                $this->sendSlackNotification('Service Listing', [
                    'message' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'code' => 200
                ]);
            }

            $relatedIndustries = IndustryMenu::relatedCategories($relatedIndustries);
        }
        $this->set('insights',Blog::listServiceInsights($menu['category_id']));
        $this->set('relatedCategories', $relatedCategories);
        $this->set('relatedLocations', $relatedLocations);
        $this->set('relatedIndustries', $relatedIndustries);
    }

    public function filterList(Request $request): Factory|\Illuminate\Contracts\View\View|Application
    {
        if ($request->ajax()) {

            $this->set('category_id', $request->query('category_id', ''));
            $this->set('type', $request->query('type', ''));
            if (in_array($request->query('category_id', ''), config('global.listing_old_design_categories', []), true))
            {
                return view('service-old-design-listing.partials.filterList');
            }
            return view('service-listing.partials.filterList');

        }

        abort(404);
    }
}
