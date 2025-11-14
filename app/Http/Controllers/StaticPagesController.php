<?php

namespace App\Http\Controllers;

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

    public function vendors(): Factory|View|Application
    {
        return view('static-pages.vendors');
    }

    public function buildYourProfile(): Factory|View|Application
    {
        return view('static-pages.build-your-profile');
    }

    public function boostYourProfile(): Factory|View|Application
    {
        return view('static-pages.boost-your-profile');
    }

    public function getListed(): Factory|View|Application
    {
        return view('static-pages.get-listed');
    }

    public function goodfirmsPro(): Factory|View|Application
    {
        return view('static-pages.goodfirms-pro');
    }

    public function sponsors(): Factory|View|Application
    {
        return view('static-pages.sponsors');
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
}
