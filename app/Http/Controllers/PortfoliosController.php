<?php

namespace App\Http\Controllers;

use App\Models\CompanyPortfolio;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class PortfoliosController extends Controller
{
    public function view($id=null): RedirectResponse|Redirect
    {
        if (!$id) {
            return redirect(route('home'));
        }
        $portfolio = CompanyPortfolio::where('id', $id)->first();
        if ($portfolio === null) {
            return redirect(route('home'));
        }
        $companyProfileId = $portfolio->company_profile_id;
        $companyProfile = CompanyProfile::where('id', $companyProfileId)->first();
        if ($companyProfile === null) {
            return redirect(route('home'));
        }
        return Redirect::to('/company/' . strtolower($companyProfile->slug), 301);
    }

    public function details($id=null,$companyProfileId=null,$slug=null): RedirectResponse|Redirect
    {
        if (!$id || !$companyProfileId) {
            return redirect(route('home'));
        }
        $portfolio = CompanyPortfolio::where('company_profile_id', $companyProfileId)->where('id',$id)->first();
        $companyProfile = CompanyProfile::where('id', $companyProfileId)->first();
        if ($portfolio === null ||  $companyProfile === null) {
            return redirect(route('home'));
        }
        return Redirect::to('/company/' . strtolower($companyProfile->slug), 301);
    }
}
