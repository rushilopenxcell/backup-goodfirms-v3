<?php

namespace App\Http\Controllers;

use App\Models\HomeCompany;
use App\Support\ArrayUtility;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Cache;
use mysql_xdevapi\Exception;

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
        //if( is_cacheable_url() ) {
        try {
            $categoryProviderList = Cache::remember('homeCategory', 86400, function () {
                return HomeCompany::getCompanyListByCategory();
            });
        }
        catch (Exception $e)
        {
            dd($e);
        }
//        } else
//            $categoryProviderList = HomeCompany::getCompanyListByCategory();

        $this->set('categoryProviderList',$categoryProviderList);
        return view('home.index');
    }

    public function test()
    {
        return view('home.test');
    }

    public function test1()
    {
        return view('home.test1');
    }
}
