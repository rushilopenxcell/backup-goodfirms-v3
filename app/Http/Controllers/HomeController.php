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
        VarDumper::dump(Cache::driver('memcached')->get('categoryLists'));
        VarDumper::dump(Cache::driver('listingMemcached')->get('categoryLists'));

        if (!Cache::driver('listingMemcached')->get('dhaval'))
            Cache::store('listingMemcached')->put('dhaval', 'test');

        dd(Cache::driver('listingMemcached')->get('dhaval'));

        return view('home.test');
    }
}
