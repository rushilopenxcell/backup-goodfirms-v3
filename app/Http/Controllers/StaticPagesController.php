<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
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

    public function pricing(): Factory|View|Application
    {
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
}
