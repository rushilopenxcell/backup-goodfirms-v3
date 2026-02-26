<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CompanyLocationUrl;
use App\Models\CompanyProfile;
use App\Models\HomeCompany;
use App\Models\Review;
use App\Models\Software;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Support\Renderable;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index(): Renderable
    {
        $this->set('homeList', Cache::store(config('global.listing_cache_driver', 'memcached'))->remember('homeCategory', 86400, static function() {
            return [
                'categoryProviderList' => HomeCompany::getCompanyListByCategory(),
                'companyLocationUrl' => CompanyLocationUrl::getCompanyLocationsUrls(),
                'categoryHomeSoftwareList'=>Software::getSoftwareListByCategory(),
                'serviceLatestReview'=>Review::getLatestCompanyReviews(),
                'insights'=>Blog::latestBlogs(true),
                'podcasts'=>Blog::latestPodcast()
            ];
        }));
        return view('home.index');
    }
}
