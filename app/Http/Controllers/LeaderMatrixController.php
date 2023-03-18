<?php

namespace App\Http\Controllers;

use App\Models\Ability;
use App\Models\Menu;
use App\Models\Country;
use App\Models\Location;
use App\Models\LeadersMatrix;
use App\Support\ArrayUtility;
use Illuminate\Support\Facades\DB;
use App\Models\CompanyResearchRank;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class LeaderMatrixController extends Controller
{
    //new research
    public function research($serviceSlug, $menuSlug = '', $childSlug = ''): View|Factory|Application|null
    {
        $conditions = [];
        $menu = Menu::getActive()
                    ->where([
                        'is_hide' => false,
                        'tab' => 'research'
                    ]);

        if ($serviceSlug) {

            $conditions = [
                'slug' => $serviceSlug
            ];

            if ($childSlug)
                $conditions = [
                    'slug' => $childSlug,
                    'category_slug' => $serviceSlug,
                    'parent_focus_slug' => $menuSlug
                ];
            else if ($menuSlug)
                $conditions = [
                    'slug' => $menuSlug,
                    'category_slug' => $serviceSlug
                ];
        }

        $menu = $menu->where($conditions)->first();

        if ($menu) {

            $sectionSlug = $menu->section->slug;
            $categorySlug = $menu->category_slug;

            $this->set('listingType', 'research');

            if ($menuSlug && $childSlug) {

                $slug = $menu->parent_focus_slug;
                $subSlug = $menu->slug;
                return $this->_mobileFocusResearch($sectionSlug, $categorySlug, $slug, $subSlug);
            } else {

                $slug = '';
                if ($menuSlug)
                    $slug = $menu->slug;

                return $this->_mobileFocusResearch($sectionSlug, $categorySlug, $slug);
            }
        } else
            abort(404);

        return null;
    }

    //for seo urls
    public function researchListing($categorySlug, $childSlug = ''): View|Factory|Application|RedirectResponse
    {
        $menu = Menu::getActive()
                    ->where([
                        'is_hide' => false,
                        'tab' => 'research'
                    ]);

        if ($categorySlug) {

            $conditions = [
                'slug' => $categorySlug
            ];

            if ($childSlug)
                $conditions = [
                    'slug' => $childSlug,
                    'parent_focus_slug' => $categorySlug
                ];

            $menu = $menu->where($conditions)->first();

            if (!empty($menu)) {

                $sectionSlug = $menu->section->slug;
                $categorySlug = $menu->category_slug;
                $slug = $menu->slug;
                $subSlug = '';

                if ($childSlug) {
                    $slug = $menu->parent_focus_slug;
                    $subSlug = $menu->slug;
                }

                $this->set('listingType', 'researchListing');

                return $this->_mobileFocusResearch($sectionSlug, $categorySlug, $slug, $subSlug);
            } else
                return redirect()->back();
        } else
            return redirect()->back();
    }

    public function oldResearchListing($sectionSlug = '', $categorySlug = '', $slug = '', $childSlug = ''): Factory|View|Application|null
    {
        if ($categorySlug && $sectionSlug) {

            if ($sectionSlug == 'country' && empty($slug))
                abort(404);

            return $this->_mobileFocusResearch($sectionSlug, $categorySlug, $slug, $childSlug);
        } else
            abort(404);

        return null;
    }

    protected function _mobileFocusResearch($sectionSlug = '', $categorySlug = '', $slug = '', $childSlug = ''): Factory|View|Application
    {
        $menu = Menu::checkPlatform($sectionSlug, $categorySlug, $slug, $childSlug, 'research');

        if (!$menu)
            abort(404);

        $this->set('slug', $slug);
        $this->set('type', $sectionSlug);
        $this->set('ptype', $categorySlug);
        $this->set('tablinks', $menu['tab_links']);
        $this->set('parent_type', $menu['parent_section_slug']);
        $this->set('child_slug', '');
        $this->set('metaTitle', $menu['meta_title']);
        $this->set('metaDescription', $menu['meta_description']);
        $this->set('metaKeywords', $menu['meta_keywords']);

        if ($childSlug)
            $this->set('child_slug', $childSlug);

        if ($sectionSlug == 'country') {
            if ($childSlug)
                $slug = $childSlug;

            $countrySlug = $slug;
            $specialCountries = array('ae' => 'uae', 'gb' => 'uk', 'us' => 'usa');
            $slug = strtolower($slug);
            if (in_array($slug, $specialCountries)) {
                $slug = array_search($slug, $specialCountries);
                $countrySlug = $slug;
            } else if (strlen($slug) > 2) {
                $slug = trim(str_replace('-', ' ', $slug));
                $slug = Country::where('short_name', $slug)->first(['iso2']);
                $slug = $slug->iso2;
                $countrySlug = $slug;
            }

            $this->set('countrySlug', strtolower($countrySlug));
        }

        if (isset($menu['is_leader_matrix']) && $menu['is_leader_matrix'] == 1)
            return $this->leaderMatrixList($menu);
        else
            return $this->researchList($menu);
    }

    protected function leaderMatrixList($menu = []): Factory|View|Application
    {
        $companyList = LeadersMatrix::where([
                'is_parent' => $menu['is_parent'],
                'category_id' => $menu['category_id'],
                'focus_id' => $menu['focus_id'],
                'is_child' => $menu['is_child'],
                'parent_focus_id' => $menu['parent_focus_id']
            ])
            ->whereHas('company_profile', function ($query) {
                $query->where('is_active', 1);
            })
            ->with('company_profile', function ($query) {
                $query->select(['id', 'company_name', 'slug', 'company_pic', 'tagline', 'total_employees', 'hourly_rate', 'website']);
            })
            ->orderByDesc(DB::raw('xaxis + yaxis'))
            ->orderByDesc('xaxis')
            ->get();

        $companiesIds = ArrayUtility::extract($companyList, '{n}.company_profile.id');
        $companiesLocations = $this->getCompanyLocations($companiesIds);

        $chartData = $industryLeaders = $industryContenders = [];
        foreach ($companyList as $index => $company) :

            if ($company['is_leaders'] == 1) {
                $chartData[] = [
                    'name' => $company['company_profile']['company_name'],
                    'pointId' => (int)$company['company_profile']['id'],
                    'colorIndex' => (count($chartData) + 1),
                    'x' => (int)$company['xaxis'],
                    'y' => (int)$company['yaxis']
                ];
                array_push($industryLeaders, $company);
            } else
                array_push($industryContenders, $company);
        endforeach;

        return view('leaders-matrix.index', compact('chartData', 'industryLeaders', 'industryContenders', 'companiesLocations', 'menu'));
    }

    protected function researchList($menu = []): Factory|View|Application
    {
        $companyList = CompanyResearchRank::where([
                'is_parent' => $menu['is_parent'],
                'category_id' => $menu['category_id'],
                'focus_id' => $menu['focus_id'],
                'is_child' => $menu['is_child'],
                'parent_focus_id' => $menu['parent_focus_id']
            ])
            ->whereHas('company_profile', function ($query) {
                $query->where('is_active', 1);
            })
            ->with('company_profile', function ($query) {
                $query->select(['id', 'company_name', 'slug', 'company_pic', 'tagline', 'total_employees', 'hourly_rate', 'website', 'final_average_rating', 'total_reviews']);
            })
            ->orderByDesc('rank')
            ->get();

        $serviceTypes = Ability::where('category_id', $menu['category_id'])
            ->limit(2)
            ->get();
        $companiesIds = ArrayUtility::extract($companyList, '{n}.company_profile.id');
        $companiesLocations = $this->getCompanyLocations($companiesIds);

        return view('leaders-matrix.index', compact('companyList', 'menu', 'serviceTypes', 'companiesLocations'));
    }

    protected function getCompanyLocations($companiesIds = []): array
    {
        $finalLocations = [];
        $companiesLocations = Location::select([
                'country_name',
                'company_profile_id'
            ])
            ->distinct()
            ->whereIn('company_profile_id', $companiesIds)
            ->where('is_primary', 1)
            ->where('city_id', '>', 0)
            ->whereNotNull('street')
            ->get()
            ->toArray();

        foreach ($companiesLocations as $cmpProId => $value) {
            $tempArray = $value;
            $finalLocations[$tempArray['company_profile_id']][] = $tempArray;
        }

        return $finalLocations;
    }
}
