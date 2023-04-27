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
        VarDumper::dump(Cache::store('memcached'));
        VarDumper::dump(Cache::store('listingMemcached'));

        if (!Cache::store('listingMemcached')->get('dhaval_test'))
            Cache::store('listingMemcached')->put('dhaval_test', 'dahval-test');

        VarDumper::dump(Cache::store('memcached')->get('dhaval_test'));
        dd(Cache::store('listingMemcached')->get('dhaval_test'));

        return view('home.test');
    }
}
