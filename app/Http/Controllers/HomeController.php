<?php

namespace App\Http\Controllers;

use App\Models\HomeCompany;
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
        $this->set('categoryProviderList', Cache::remember('homeCategory', 86400, static function() {
            return HomeCompany::getCompanyListByCategory();
        }));

        return view('home.index');
    }
}
