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
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Illuminate\Pagination\Paginator;

class SitemapController extends Controller
{
    public function getStaticUrls(): array
    {
        return [
            ['url' => 'review', 'name' => 'writeReview'],
            ['url' => 'research', 'name' => 'research'],
            ['url' => 'blog', 'name' => 'blog'],
            ['url' => 'tech/blogs', 'name' => 'blog.topic', 'slug' => 'tech'],
            ['url' => 'design/blogs', 'name' => 'blog.topic', 'slug' => 'design'],
            ['url' => 'marketing/blogs', 'name' => 'blog.topic', 'slug' => 'marketing'],
            ['url' => 'business-trends/blogs', 'name' => 'blog.topic', 'slug' => 'business-trends'],
            ['url' => 'products/blogs', 'name' => 'blog.topic', 'slug' => 'products'],
            ['url' => 'privacy', 'name' => 'static.privacy'],
            ['url' => 'terms-of-use', 'name' => 'static.terms'],
            ['url' => 'why-goodfirms', 'name' => 'static.why-goodfirms'],
            ['url' => 'contact-us', 'name' => 'help-center'],
            ['url' => 'glossary', 'name' => 'glossary'],
            ['url' => 'faqs', 'name' => 'static.faq'],
            ['url' => 'research-methodology', 'name' => 'static.research-methodology'],
            ['url' => 'directories', 'name' => 'serviceDirectory'],
            ['url' => 'directories/software', 'name' => 'softwareDirectory'],
            ['url' => 'vendors', 'name' => 'static.vendors'],
            ['url' => 'build-your-profile', 'name' => 'static.build-your-profile'],
            ['url' => 'boost-your-profile', 'name' => 'static.boost-your-profile'],
            ['url' => 'company-recommendation', 'name' => 'companyRecommendation'],
            ['url' => 'press-releases', 'name' => 'pressRelease'],
            ['url' => 'get-listed', 'name' => 'static.get-listed'],
            ['url' => 'sponsors', 'name' => 'static.sponsors'],
            ['url' => 'sponsors/goodfirms-pro', 'name' => 'static.goodfirms-pro']
        ];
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
        $categoryIds = Category::getActive()->where('id', '!=', 4)->pluck('id')->toArray();
        $serviceDirectorySitemaps = (int) ceil(Menu::getActive()->whereIn('category_id', $categoryIds)->whereNotIn('tab', array('review', 'questions'))->count() / config('global.sitemap_limit', 5000));
        $serviceIndustrySitemaps = (int) ceil(IndustryMenu::getActive()->count() / config('global.sitemap_limit', 5000));
        $softwareDirectorySitemaps = (int) ceil(SoftwareMenu::where('is_active', true)->where('slug', '!=', '')->count() / config('global.sitemap_limit', 5000));
        $serviceProfileSitemaps = (int) ceil(CompanyProfile::getActive()->where('slug', '!=', '')->count() / config('global.sitemap_limit', 5000));
        $softwareProfileSitemaps = (int) ceil(Software::where('is_active', true)->where('slug', '!=', '')->count() / config('global.sitemap_limit', 5000));
        $blogSitemaps = (int) ceil(Blog::getActive()->where('is_research', '=', 0)->where('slug', '!=', '')->count() / config('global.sitemap_limit', 5000));
        $resourceSitemaps = (int) ceil(Blog::getActive()->where('is_research', '=', 1)->where('slug', '!=', '')->count() / config('global.sitemap_limit', 5000));

        return response()->view('sitemaps.xml.index', compact('serviceDirectorySitemaps', 'serviceIndustrySitemaps', 'softwareDirectorySitemaps', 'serviceProfileSitemaps', 'softwareProfileSitemaps', 'blogSitemaps', 'resourceSitemaps'))->header('Content-Type', 'text/xml');
    }

    public function serviceDirectory(int $page = 1): Response
    {
        Paginator::currentPageResolver(static function() use ($page) {
            return $page;
        });

        $categoryIds = Category::getActive()->where('id', '!=', 4)->pluck('id')->toArray();
        $serviceMenus = Menu::getActive()
            ->select(['id', 'is_child', 'is_parent', 'focus_id', 'parent_focus_id', 'category_id', 'section_id', 'parent_focus_slug', 'slug', 'url', 'tab', 'category_slug', 'updated'])
            ->whereIn('category_id', $categoryIds)
            ->where('tab', 'directory')
            ->orderBy('created')
            //->whereNotIn('tab', array('review', 'questions'))
            //->orderBy('category_id')
            //->orderByDesc('is_parent')
            ->with('category:id,slug')
            ->with('section:id,slug')
            ->paginate(config('global.sitemap_limit', 5000));

        if($serviceMenus->isEmpty()) {
            return response()->noContent();
        }

        return response()->view('sitemaps.xml.service-directory', compact('serviceMenus'))->header('Content-Type', 'text/xml');
    }

    public function serviceIndustry(int $page = 1): Response
    {
        Paginator::currentPageResolver(static function() use ($page) {
            return $page;
        });

        $industryMenus = IndustryMenu::getActive()
            ->select(['name', 'slug', 'category_slug', 'updated'])
            ->paginate(config('global.sitemap_limit', 5000));

        if($industryMenus->isEmpty()) {
            return response()->noContent();
        }

        return response()->view('sitemaps.xml.service-industry', compact('industryMenus'))->header('Content-Type', 'text/xml');
    }

    public function softwareDirectory(int $page = 1): Response
    {
        Paginator::currentPageResolver(static function() use ($page) {
            return $page;
        });

        $softwareMenus = SoftwareMenu::select(['id', 'slug', 'updated'])
            ->where('is_active', true)
            ->where('slug', '!=', '')
            //->orderByDesc('rank')
            //->orderBy('name')
            //->options(['allowDiskUse' => true])
            ->paginate(config('global.sitemap_limit', 5000));

        if($softwareMenus->isEmpty()) {
            return response()->noContent();
        }

        return response()->view('sitemaps.xml.software-directory', compact('softwareMenus'))->header('Content-Type', 'text/xml');
    }

    public function serviceProfile(int $page = 1): Response
    {
        Paginator::currentPageResolver(static function() use ($page) {
            return $page;
        });

        $companies = CompanyProfile::getActive()
            ->select(['id', 'slug', 'updated'])
            ->where('slug', '!=', '')
            ->orderByDesc('updated')
            ->paginate(config('global.sitemap_limit', 5000));

        if($companies->isEmpty()) {
            return response()->noContent();
        }

        return response()->view('sitemaps.xml.service', compact('companies'))->header('Content-Type', 'text/xml');
    }

    public function softwareProfile(int $page = 1): Response
    {
        Paginator::currentPageResolver(static function() use ($page) {
            return $page;
        });

        $softwares = Software::select(['id', 'slug', 'updated', 'video'])
            ->where('is_active', true)
            ->where('slug', '!=', '')
            //->orderByDesc('updated')
            ->paginate(config('global.sitemap_limit', 5000));

        if($softwares->isEmpty()) {
            return response()->noContent();
        }

        return response()->view('sitemaps.xml.software', compact('softwares'))->header('Content-Type', 'text/xml');
    }

    public function blog(int $page = 1): Response
    {
        Paginator::currentPageResolver(static function() use ($page) {
            return $page;
        });

        $blogs = Blog::getActive()
            ->select(['id', 'slug', 'updated', 'software_category_id'])
            ->where('is_research', '=', 0)
            ->where('slug', '!=', '')
            ->orderByDesc('updated')
            ->with([
                'softwareCategory' => function ($query) {
                    $query->select(['slug'])
                        ->where('slug', '!=', '');
                }
            ])
            ->paginate(config('global.sitemap_limit', 5000));

        if($blogs->isEmpty()) {
            return response()->noContent();
        }

        return response()->view('sitemaps.xml.blog', compact('blogs'))->header('Content-Type', 'text/xml');
    }

    public function research(int $page = 1): Response
    {
        Paginator::currentPageResolver(static function() use ($page) {
            return $page;
        });

        $resources = Blog::getActive()
            ->select(['slug', 'updated'])
            ->where('is_research', '=', 1)
            ->where('slug', '!=', '')
            ->orderByDesc('updated')
            ->paginate(config('global.sitemap_limit', 5000));

        if($resources->isEmpty()) {
            return response()->noContent();
        }

        return response()->view('sitemaps.xml.research', compact('resources'))->header('Content-Type', 'text/xml');
    }

    public function standalone(): Response
    {
        $staticUrls = $this->getStaticUrls();
        return response()->view('sitemaps.xml.standalone', compact('staticUrls'))->header('Content-Type', 'text/xml');
    }
}
