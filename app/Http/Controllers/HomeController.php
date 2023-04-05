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
        VarDumper::dump(Cache::getPrefix());

        $cache = new \Memcached();
        $cache->addServer(env('MEMCACHED_HOST'), env('MEMCACHED_PORT'));
        $keys = $cache->getAllKeys();

        foreach ($keys as $key) {
            VarDumper::dump([
                'key' => $key,
                'value' => Cache::get($key)
            ]);
        }
    }
}
