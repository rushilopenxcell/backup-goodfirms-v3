<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Interview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class InterviewsController extends Controller
{
    public function view($id=null,$companyProfileId=null,$slug=null): RedirectResponse|Redirect
    {
        if (!$id || !$companyProfileId) {
            return redirect(route('home'));
        }
        $interview = Interview::where('company_profile_id', $companyProfileId)->where('id',$id)->first();
        $companyProfile = CompanyProfile::where('id', $companyProfileId)->first();
        if ($interview === null ||  $companyProfile === null) {
            return redirect(route('home'));
        }
        return Redirect::to('/company/' . strtolower($companyProfile->slug), 301);
    }
}
