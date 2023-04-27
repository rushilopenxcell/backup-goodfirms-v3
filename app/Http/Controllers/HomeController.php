<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\VarDumper\VarDumper;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index(): Renderable
    {
        return view('home.index');
    }

    public function test()
    {
        VarDumper::dump(Cache::store('memcached')->get('categoryLists'));
        VarDumper::dump(Cache::store('listingMemcached')->get('categoryLists'));

        if (!Cache::store('listingMemcached')->get('rendom_dhaval'))
            Cache::store('listingMemcached')->put('rendom_dhaval', 'test');

        VarDumper::dump(Cache::store('memcached')->get('rendom_dhaval'));
        dd(Cache::store('listingMemcached')->get('rendom_dhaval'));

        return view('home.test');
    }
}
