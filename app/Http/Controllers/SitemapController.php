<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\IndustryMenu;
use App\Models\Menu;
use App\Models\Software;
use App\Models\SoftwareCategory;
use App\Models\SoftwareMenu;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class SitemapController extends Controller
{

    public function getStaticUrls(): array
    {
        $date = Carbon::now();
        return array(
            array('url' => 'research-process', 'updated' => $date),
            array('url' => 'why-goodfirms', 'updated' => $date),
            array('url' => 'privacy', 'updated' => $date),
            array('url' => 'directories', 'updated' => $date),
            array('url' => 'directories/software/', 'updated' => $date),
            array('url' => 'faqs/', 'updated' => $date),
            array('url' => 'blog', 'updated' => $date),
            array('url' => 'research/', 'updated' => $date),
            array('url' => 'tech/blogs', 'updated' => $date),
            array('url' => 'design/blogs', 'updated' => $date),
            array('url' => 'marketing/blogs', 'updated' => $date),
            array('url' => 'business-trends/blogs', 'updated' => $date),
            array('url' => 'products/blogs', 'updated' => $date),
            array('url' => 'company-recommendation', 'updated' => $date),
            array('url' => 'boost-your-profile', 'updated' => $date),
            array('url' => 'build-your-profile', 'updated' => $date),
            array('url' => 'vendors', 'updated' => $date),
            array('url' => 'review', 'updated' => $date),
            array('url' => 'research-methodology', 'updated' => $date),
            array('url' => 'contact-us', 'updated' => $date),
            array('url' => 'glossary', 'updated' => $date),
            array('url' => 'sponsors/pricing', 'updated' => $date),
            array('url' => 'terms-of-use', 'updated' => $date),
        );
    }

    public function index(): Factory|View|Application
    {
        $companyProfiles = CompanyProfile::getActive()->get(array('id', 'slug'));

        $categoryIds = Category::getActive()->pluck('id')->toArray();
        $fields = array('is_child', 'is_parent', 'focus_id', 'parent_focus_id', 'category_id', 'section_id', 'parent_focus_slug', 'slug', 'tab', 'category_slug', 'updated');
        $menus = Menu::getActive()->whereIn('category_id', $categoryIds)->whereNotIn('tab', array('review', 'questions'))->with('category:id,slug')->with('section:id,slug')->get($fields);

        $blogs = Blog::getActive()->where('is_research', '=', 0)->orderByDesc('id')->get(array('id', 'slug', 'updated', 'software_category_id'));

        $industryMenus = IndustryMenu::getActive()->get(array('name', 'slug', 'category_slug', 'updated'));

        $resources = Blog::getActive()->where('is_research', '=', 1)->orderBy('id')->get(array('title', 'slug', 'updated'));

        $softwareCategories = SoftwareCategory::all(array('name', 'slug', 'number_of_blogs'));
        $softwareCategorySlug = $softwareCategories->pluck('slug', '_id')->toArray();

        $softwares = Software::where('is_active', true)->orderBy('name')->get(array('_id', 'name', 'slug', 'updated'));

        $softwareMenus = SoftwareMenu::where('is_active', true)->orderByDesc('rank')->orderBy('name')->get(array('name', 'slug', 'updated'));

        $staticUrls = $this->getStaticUrls();

        return view('sitemaps.index', compact('companyProfiles', 'menus', 'blogs', 'industryMenus', 'resources', 'staticUrls', 'softwareCategorySlug', 'softwares', 'softwareMenus'));
    }
    public function sitemap(): Response
    {
        return response()->view('sitemaps.xml.index')->header('Content-Type', 'text/xml');
    }
    public function standalone(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );
        $staticUrls = $this->getStaticUrls();
        return response()->view('sitemaps.xml.standalone', compact('staticUrls', 'siteSettings'))->header('Content-Type', 'text/xml');
    }
    public function blog1(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );
        $softwareCategories = SoftwareCategory::all(array('name', 'slug', 'number_of_blogs'));
        $softwareCategorySlug = $softwareCategories->pluck('slug', '_id')->toArray();
        $staticUrls = $this->getStaticUrls();
        $blogs = Blog::getActive()->where('is_research', '=', 0)->orderByDesc('id')->get(array('id', 'slug', 'updated', 'software_category_id'));
        return response()->view('sitemaps.xml.blog', compact('staticUrls','softwareCategorySlug', 'blogs', 'siteSettings'))->header('Content-Type', 'text/xml');
    }
    public function research1(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );

        $resources = Blog::getActive()->where('is_research', '=', 1)->orderBy('id')->get(array('title', 'slug', 'updated'));
        return response()->view('sitemaps.xml.research', compact('resources', 'siteSettings'))->header('Content-Type', 'text/xml');
    }


    public function serviceDirectory1(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );

        $categoryIds = Category::getActive()->where('id', '!=', 4)->pluck('id')->toArray();
        $fields      = array('id','is_child', 'is_parent', 'focus_id', 'parent_focus_id', 'category_id', 'section_id', 'parent_focus_slug', 'slug', 'tab', 'category_slug', 'updated');
        $menus       = Menu::getActive()->whereBetween('id', [1, 5000])->whereIn('category_id', $categoryIds)->whereNotIn('tab', array('review', 'questions'))->with('category:id,slug')->with('section:id,slug')->orderBy('category_id')->orderByDesc('is_parent')->get($fields);
        return response()->view('sitemaps.xml.service-directory', compact('menus', 'siteSettings'))->header('Content-Type', 'text/xml');
    }
    public function serviceDirectory2(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );

        $categoryIds = Category::getActive()->where('id', '!=', 4)->pluck('id')->toArray();
        $fields      = array('id','is_child', 'is_parent', 'focus_id', 'parent_focus_id', 'category_id', 'section_id', 'parent_focus_slug', 'slug', 'tab', 'category_slug', 'updated');
        $menus       = Menu::getActive()->whereBetween('id', [5000, 10000])->whereIn('category_id', $categoryIds)->whereNotIn('tab', array('review', 'questions'))->with('category:id,slug')->with('section:id,slug')->orderBy('category_id')->orderByDesc('is_parent')->get($fields);
        return response()->view('sitemaps.xml.service-directory', compact('menus', 'siteSettings'))->header('Content-Type', 'text/xml');
    }
    public function serviceDirectory3(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );

        $categoryIds = Category::getActive()->where('id', '!=', 4)->pluck('id')->toArray();
        $fields      = array('id','is_child', 'is_parent', 'focus_id', 'parent_focus_id', 'category_id', 'section_id', 'parent_focus_slug', 'slug', 'tab', 'category_slug', 'updated');
        $menus       = Menu::getActive()->whereBetween('id', [10001, 15000])->whereIn('category_id', $categoryIds)->whereNotIn('tab', array('review', 'questions'))->with('category:id,slug')->with('section:id,slug')->orderBy('category_id')->orderByDesc('is_parent')->get($fields);
        return response()->view('sitemaps.xml.service-directory', compact('menus', 'siteSettings'))->header('Content-Type', 'text/xml');
    }
    public function serviceDirectory4(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );

        $industryMenus = IndustryMenu::getActive()->get(array('name', 'slug', 'category_slug', 'updated'));
        return response()->view('sitemaps.xml.service-directory-2', compact('industryMenus', 'siteSettings'))->header('Content-Type', 'text/xml');
    }


    public function serviceProfile1(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [1, 5000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile2(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [5001, 10000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile3(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [10001, 15000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile4(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [15001, 20000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile5(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [20001, 25000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile6(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [25001, 30000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile7(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [30001, 35000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile8(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [35001, 40000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile9(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [40001, 45000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile10(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [45001, 50000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile11(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [50001, 55000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile12(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [55001, 60000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile13(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [60001, 65000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile14(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [65001, 70000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile15(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [70001, 75000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile16(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [75001, 80000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile17(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [80001, 85000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile18(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [85001, 90000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile19(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [90001, 95000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile20(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [95001, 100000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile21(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [100001, 105000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile22(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [105001, 110000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile23(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [110001, 115000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile24(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [115001, 120000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile25(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [120001, 125000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile26(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [125001, 130000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile27(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->whereBetween('id', [130001, 135000])->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }
    public function serviceProfile28(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->where('id', '>', 135001)->get(array('id', 'slug'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }


    public function softwareProfile1(): Response
    {
        $softwares = Software::query()->where('is_active', true)->limit(5000)->orderBy('name')->get(array('_id', 'name', 'slug', 'updated'));
        return response()->view('sitemaps.xml.software', compact('softwares'))->header('Content-Type', 'text/xml');
    }
    public function softwareProfile2(): Response
    {

        $softwares = Software::query()->where('is_active', true)->offset(5000)->limit(5000)->orderBy('name')->get(array('_id', 'name', 'slug', 'updated'));
        return response()->view('sitemaps.xml.software', compact('softwares'))->header('Content-Type', 'text/xml');
    }
    public function softwareProfile3(): Response
    {
        $softwares = Software::query()->where('is_active', true)->offset(10000)->limit(5000)->orderBy('name')->get(array('_id', 'name', 'slug', 'updated'));
        return response()->view('sitemaps.xml.software', compact('softwares'))->header('Content-Type', 'text/xml');
    }
    public function softwareProfile4(): Response
    {
        $softwares = Software::query()->where('is_active', true)->offset(15000)->limit(5000)->orderBy('name')->get(array('_id', 'name', 'slug', 'updated'));
        return response()->view('sitemaps.xml.software', compact('softwares'))->header('Content-Type', 'text/xml');
    }
    public function softwareProfile5(): Response
    {
        $softwares = Software::query()->where('is_active', true)->offset(20000)->limit(5000)->orderBy('name')->get(array('_id', 'name', 'slug', 'updated'));
        return response()->view('sitemaps.xml.software', compact('softwares'))->header('Content-Type', 'text/xml');
    }

    public function softwareDirectory1(): Response
    {
        $softwareMenus = SoftwareMenu::query()->where('is_active', true)->orderByDesc('rank')->orderBy('name')->get(array('name', 'slug', 'updated'));

        return response()->view('sitemaps.xml.software-categories', compact('softwareMenus'))->header('Content-Type', 'text/xml');
    }
}
