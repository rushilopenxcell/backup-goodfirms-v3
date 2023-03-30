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
            array('url' => 'eresource', 'updated' => $date),
            array('url' => 'research-process', 'updated' => $date),
            array('url' => 'why-goodfirms', 'updated' => $date),
            array('url' => 'privacy', 'updated' => $date),
            array('url' => 'write-for-us', 'updated' => $date),
            array('url' => 'directories', 'updated' => $date),
            array('url' => 'directories/software/', 'updated' => $date),
            array('url' => 'faqs/', 'updated' => $date),
            array('url' => 'companies/goodboxes', 'updated' => $date),
            array('url' => 'companies/goodbox-widget', 'updated' => $date),
            array('url' => 'blog', 'updated' => $date),
            array('url' => 'research/', 'updated' => $date),
            array('url' => 'partners/', 'updated' => $date),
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

    public function general(): Response
    {
        $siteSettings = array(
            'changefreq' => 'daily',
            'priority' => '1.0'
        );

        $categoryIds = Category::getActive()->where('id', '!=', 4)->pluck('id')->toArray();
        $fields = array('is_child', 'is_parent', 'focus_id', 'parent_focus_id', 'category_id', 'section_id', 'parent_focus_slug', 'slug', 'tab', 'category_slug', 'updated');
        $menus = Menu::getActive()->whereIn('category_id', $categoryIds)->whereNotIn('tab', array('review', 'questions'))->with('category:id,slug')->with('section:id,slug')->get($fields);

        $blogs = Blog::getActive()->where('is_research', '=', 0)->orderByDesc('id')->get(array('id', 'slug', 'updated', 'software_category_id'));

        $industryMenus = IndustryMenu::getActive()->get(array('name', 'slug', 'category_slug', 'updated'));

        $resources = Blog::getActive()->where('is_research', '=', 1)->orderBy('id')->get(array('title', 'slug', 'updated'));

        $softwareCategories = SoftwareCategory::all(array('name', 'slug', 'number_of_blogs'));
        $softwareCategorySlug = $softwareCategories->pluck('slug', '_id')->toArray();

        $staticUrls = $this->getStaticUrls();

        return response()->view('sitemaps.xml.general', compact('menus', 'blogs', 'industryMenus', 'resources', 'softwareCategorySlug', 'staticUrls', 'siteSettings'))->header('Content-Type', 'text/xml');
    }

    public function service(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->where('id', '<=', 66500)->get(array('id', 'slug', 'updated'));

        return response()->view('sitemaps.xml.service', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }

    public function serviceSitemap2(): Response
    {
        $companyProfiles = CompanyProfile::getActive()->where('id', '>', 66500)->get(array('id', 'slug'));

        return response()->view('sitemaps.xml.service-2', compact('companyProfiles'))->header('Content-Type', 'text/xml');
    }

    public function softwareCategory(): Response
    {
        $softwareMenus = SoftwareMenu::query()->where('is_active', true)->orderByDesc('rank')->orderBy('name')->get(array('name', 'slug', 'updated'));

        return response()->view('sitemaps.xml.software-categories', compact('softwareMenus'))->header('Content-Type', 'text/xml');
    }

    public function software(): Response
    {
        $softwares = Software::query()->where('is_active', true)->orderBy('name')->get(array('_id', 'name', 'slug', 'updated'));

        return response()->view('sitemaps.xml.software', compact('softwares'))->header('Content-Type', 'text/xml');
    }
}
