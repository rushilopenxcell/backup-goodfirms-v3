<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\SoftwareCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Algolia\AlgoliaSearch\SearchClient;
use Illuminate\Contracts\Foundation\Application;

class SearchController extends Controller
{
    public function index(Request $request, $searchIn = 'all'): Factory|View|Application
    {
        $query = strip_tags($request->query('query', ''));
        $page = strip_tags($request->query('page', 1));
        $queryForPage = $page - 1;

        $companyResult = $softwareResult = $menuResult = $blogResult = $researchResult = array();
        $allCount = $companyCount = $softwareCount = $menuCount = $blogCount = $researchCount = 0;

        if ($query !== '') {

            [$companyIndex, $softwareIndex, $blogIndex, $researchIndex, $menuIndex, $companyResult, $softwareResult, $blogResult, $researchResult, $menuResult] = self::initAlgolia($query, 5);

            $companyCount = $companyResult['nbHits'];
            $softwareCount = $softwareResult['nbHits'];
            $menuCount = $menuResult['nbHits'];
            $blogCount = $blogResult['nbHits'];
            $researchCount = $researchResult['nbHits'];
            $allCount = $companyCount + $softwareCount + $menuCount + $blogCount + $researchCount;

            if ($searchIn !== 'all') {

                $indexes = array('companies', 'software', 'categories', 'blog', 'research');
                if (in_array($searchIn, $indexes, true)) {

                    $query = truncateToMaxSize($query, 512);
                    $query = mb_convert_encoding($query, 'UTF-8', 'UTF-8');
                    $companyResult = $softwareResult = $menuResult = $blogResult = $researchResult = array();
                    if ($searchIn === 'research') {
                        $researchResult = $researchIndex->search($query, ['facets' => '*', 'page' => $queryForPage, 'hitsPerPage' => 20]);
                        $companyCount = $softwareCount = $menuCount = $blogCount = 0;
                        $allCount = $researchCount;
                    }
                    if ($searchIn === 'companies') {

                        $companyResult = $companyIndex->search($query, ['facets' => '*', 'page' => $queryForPage, 'hitsPerPage' => 20]);
                        $allCount = $companyCount;
                        $softwareCount = $menuCount = $blogCount = $researchCount = 0;
                    }
                    if ($searchIn === 'software') {
                        $softwareResult = $softwareIndex->search($query, ['facets' => '*', 'page' => $queryForPage, 'hitsPerPage' => 20]);
                        $allCount = $softwareCount;
                        $companyCount = $menuCount = $blogCount = $researchCount = 0;
                    }
                    if ($searchIn === 'categories') {
                        $menuResult = $menuIndex->search($query, ['facets' => '*', 'page' => $queryForPage, 'hitsPerPage' => 20]);
                        $companyCount = $softwareCount = $blogCount = $researchCount = 0;
                        $allCount = $menuCount;
                    }
                    if ($searchIn === 'blog') {
                        $blogResult = $blogIndex->search($query, ['facets' => '*', 'page' => $queryForPage, 'hitsPerPage' => 20]);
                        $companyCount = $softwareCount = $menuCount = $researchCount = 0;
                        $allCount = $blogCount;
                    }
                }
            }
        }

        $softwareCategorySlugs = array();
        if ($blogResult) {

            $software_category_id = [];
            foreach ($blogResult['hits'] as $blog) {

                if ($blog['software_category_id']) {
                    $software_category_id[] = $blog['software_category_id'];
                }
            }

            $software_category_id = array_unique($software_category_id);
            $softwareCategorySlugs = SoftwareCategory::whereIn('_id', $software_category_id)->pluck('slug', '_id')->toArray();
        }

        return view('search.index', compact('searchIn', 'companyResult', 'softwareResult', 'blogResult', 'researchResult', 'menuResult', 'companyCount', 'softwareCount', 'menuCount', 'blogCount', 'researchCount', 'allCount', 'query', 'softwareCategorySlugs'));
    }

    public function live(Request $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if ($request->ajax()) {

            $curlResponse = [];
            $query = strip_tags($request->query('query', ''));

            if ($query !== '') {

                [$companyIndex, $softwareIndex, $blogIndex, $researchIndex, $menuIndex, $companyResult, $softwareResult, $blogResult, $researchResult, $menuResult] = self::initAlgolia($query);

                if ($blogResult) {
                    $software_category_id = [];
                    foreach ($blogResult['hits'] as $blog) {
                        if ($blog['software_category_id']) {
                            $software_category_id[] = $blog['software_category_id'];
                        }
                    }
                    $software_category_id = array_unique($software_category_id);
                    $softwareCategorySlugs = SoftwareCategory::whereIn('_id', $software_category_id)->pluck('slug', '_id')->toArray();
                    foreach ($blogResult['hits'] as $key => $blog) {
                        if ($blog['software_category_id']) {
                            $blogResult['hits'][$key]['software_category_slug'] = $softwareCategorySlugs[$blog['software_category_id']];
                        }
                    }
                }

                $curlResponse['companies']['total_records'] = $companyResult['nbHits'];
                $curlResponse['softwares']['total_records'] = $softwareResult['nbHits'];
                $curlResponse['menu']['total_records'] = $menuResult['nbHits'];
                $curlResponse['blog']['total_records'] = $blogResult['nbHits'];
                $curlResponse['research']['total_records'] = $researchResult['nbHits'];
                $curlResponse['companies']['data'] = $companyResult['hits'];
                $curlResponse['softwares']['data'] = $softwareResult['hits'];
                $curlResponse['menu']['data'] = $menuResult['hits'];
                $curlResponse['blog']['data'] = $blogResult['hits'];
                $curlResponse['research']['data'] = $researchResult['hits'];
            }
            return response()->json($curlResponse);
        }

        return redirect(route('home'));
    }

    public function category(Request $request): JsonResponse
    {
        if ($request->ajax()) {

            $curlResponse = [];
            $query = strip_tags($request->query('query', ''));

            if ($query !== '') {

                $client = SearchClient::create(env('ALGOLIA_APP_ID', ''), env('ALGOLIA_SECRET', ''));
                $categoryIndex = $client->initIndex('menu');
                $filters = 'type:company AND location:false';

                $query = truncateToMaxSize($query, 512);
                $query = mb_convert_encoding($query, 'UTF-8', 'UTF-8');
                $categoryResult = $categoryIndex->search($query, ['facets' => '*', 'filters' => $filters, 'hitsPerPage' => 6]);
                $curlResponse['category']['total_records'] = $categoryResult['nbHits'];
                $curlResponse['category']['data'] = $categoryResult['hits'];
            }
            return response()->json($curlResponse);
        }

        return response()->json();
    }

    public function location(Request $request): JsonResponse
    {
        if ($request->ajax()) {

            $curlResponse = [];
            $query = strip_tags($request->query('query', ''));
            $menuId = $request->query('id', 0);
            $menu = Menu::where('id', $menuId)->first(['category_id', 'focus_id'])?->toArray();

            if ($query !== '' && !empty($menu)) {

                $category_id = $menu['category_id'];
                $focus_id = $menu['focus_id'];
                $client = SearchClient::create(env('ALGOLIA_APP_ID', ''), env('ALGOLIA_SECRET', ''));
                $categoryIndex = $client->initIndex('menu');

                $filters = 'type:company AND location:true AND category_id:' . $category_id . ' AND parent_focus_id:' . $focus_id;

                $query = truncateToMaxSize($query, 512);
                $query = mb_convert_encoding($query, 'UTF-8', 'UTF-8');
                $categoryResult = $categoryIndex->search($query, ['facets' => '*', 'filters' => $filters, 'hitsPerPage' => 8]);
                $curlResponse['category']['total_records'] = $categoryResult['nbHits'];
                $curlResponse['category']['data'] = $categoryResult['hits'];
            }

            return response()->json($curlResponse);
        }

        return response()->json();
    }

    private static function initAlgolia($query, $perPage = 2): array
    {
        $query = truncateToMaxSize($query, 512);
        $query = mb_convert_encoding($query, 'UTF-8', 'UTF-8');

        $client = SearchClient::create(env('ALGOLIA_APP_ID', ''), env('ALGOLIA_SECRET', ''));

        $companyIndex = $client->initIndex('companies');
        $softwareIndex = $client->initIndex('softwares');
        $blogIndex = $client->initIndex('blog');
        $researchIndex = $client->initIndex('research');
        $menuIndex = $client->initIndex('menu');

        $companyResult = $companyIndex->search($query, ['facets' => '*', 'hitsPerPage' => $perPage]);
        $softwareResult = $softwareIndex->search($query, ['facets' => '*', 'hitsPerPage' => $perPage]);
        $blogResult = $blogIndex->search($query, ['facets' => '*', 'hitsPerPage' => $perPage]);
        $researchResult = $researchIndex->search($query, ['facets' => '*', 'hitsPerPage' => $perPage]);
        $menuResult = $menuIndex->search($query, ['facets' => '*', 'hitsPerPage' => $perPage]);

        return [$companyIndex, $softwareIndex, $blogIndex, $researchIndex, $menuIndex, $companyResult, $softwareResult, $blogResult, $researchResult, $menuResult];
    }
}
