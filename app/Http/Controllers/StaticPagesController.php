<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SoftwareCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\View\Factory;
use Symfony\Component\VarDumper\VarDumper;
use Illuminate\Contracts\Foundation\Application;

class StaticPagesController extends Controller
{
    public function whyGoodfirms(): Factory|View|Application
    {
        return view('static-pages.why-goodfirms');
    }

    public function researchMethodology(): Factory|View|Application
    {
       return view('static-pages.research-methodology');
    }

    public function FAQs(): Factory|View|Application
    {
       return view('static-pages.faqs');
    }

    public function pricing(): Factory|View|RedirectResponse|Application
    {
        return redirect()->route('static.sponsors', [], 301);
        return view('static-pages.pricing');
    }

    public function terms(): Factory|View|Application
    {
        return view('static-pages.terms');
    }

    public function privacy(): Factory|View|Application
    {
        return view('static-pages.privacy');
    }

    public function vendors(): Factory|View|Application|RedirectResponse
    {
        return redirect()->route('static.get-listed', [], 301);
        //return view('static-pages.vendors');
    }

    public function buildYourProfile(): Factory|View|Application|RedirectResponse
    {
        return redirect()->route('static.get-listed', [], 301);
        //return view('static-pages.build-your-profile');
    }

    public function boostYourProfile(): Factory|View|Application|RedirectResponse
    {
        return redirect()->route('static.get-listed', [], 301);
        //return view('static-pages.boost-your-profile');
    }

    public function getListed(): Factory|View|Application
    {
        $categories = Category::where('is_hide', 0)->pluck('name', 'id')->toArray();
        $softwareCategories = SoftwareCategory::get(array('id', 'name', 'slug'))->pluck('name', 'id')->toArray();
        return view('static-pages.get-listed',compact('categories', 'softwareCategories'));
    }

    public function goodfirmsPro(): Factory|View|Application|RedirectResponse
    {
        return redirect()->route('static.sponsors', [], 301);
        //return view('static-pages.goodfirms-pro');
    }

    public function sponsors(): Factory|View|Application
    {
        $categories = Category::where('is_hide', 0)->pluck('name', 'id')->toArray();
        $softwareCategories = SoftwareCategory::get(array('id', 'name', 'slug'))->pluck('name', 'id')->toArray();
        return view('static-pages.sponsors',compact('categories', 'softwareCategories'));
    }

    public function menu(): View|Factory|string|Application
    {
        if (app('request')->has('t') && app('request')->query('t', '') === 'software') {
            return view('layouts.partials.software-menu');
        }

        if (app('request')->has('t') && app('request')->query('t', '') === 'service') {
            return view('layouts.partials.service-menu');
        }

        return view('layouts.partials.software-menu');
    }

    public function clearCache() : void
    {
        if (app('request')->has('key') && !empty(app('request')->query('key', ''))) {

            $driver = (app('request')->has('driver') && !empty(app('request')->query('driver', ''))) ? Cache::store(app('request')->query('driver')) : Cache::store(env('CACHE_DRIVER', 'memcached'));
            $isCleared = $driver->forget(app('request')->query('key'));
            VarDumper::dump($isCleared);

        } elseif (app('request')->has('url') && !empty(app('request')->query('url', ''))) {

            $isCleared = Cache::store(env('LISTING_CACHE_DRIVER', 'listingMemcached'))->forget(hash('sha256', app('request')->query('url')));
            VarDumper::dump($isCleared);
        }
    }

    public function proThankYou(): Factory|View|Application
    {
        return view('static-pages.pro-thank-you');
    }

    public function schedulingThankYou(): Factory|View|Application
    {
        return view('static-pages.scheduling-thank-you');
    }

    public function solutions($solutionSlug)
    {
       $views = [
            'neobank-development' => 'static-pages.neobank',
            'igaming-casino-platforms' => 'static-pages.gaming',
            'cryptocurrency-exchange-platform' => 'static-pages.crypto',
        ];

        if (!isset($views[$solutionSlug])) {
            abort(404);
        }

        $meta = __('meta.StaticPagesController.solutions.' . $solutionSlug);
        $this->set('metaTitle',!empty($meta['title']) ? $meta['title']:"");
        $this->set('metaDescription',!empty($meta['description']) ? $meta['description']:"");
        return view($views[$solutionSlug]);
        
    }
}
