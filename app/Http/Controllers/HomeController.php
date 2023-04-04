<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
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

    public function remoteIp()
    {
        VarDumper::dump(request()->ip());
        VarDumper::dump(request()->getClientIp());
        VarDumper::dump(request()->getClientIps());
        VarDumper::dump(request()->server());
        dd(request()->header());
    }
}
