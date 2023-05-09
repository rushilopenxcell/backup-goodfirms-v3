<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckSSO;
use App\Models\CompanyProfile;
use App\Models\CompanyShortlist;
use App\Models\Shortlist;
use App\Models\Software;
use App\Models\SoftwareShortlist;
use App\Models\User;
use Illuminate\Http\Request;

class ShortlistController extends Controller
{
    public function shortlistCompany(Request $request, CompanyProfile $companyProfile)
    {
        //$user = CheckSSO::user();
        //$userDetails = [];
        /*if (isset($user->id) && !empty($user->id)){
            $userDetails = User::where(['id' => $user->id])->first();
        }*/
        $shortlist = Shortlist::addOrUpdateShortlist($companyProfile, null,json_decode($request->cookie(Shortlist::COMPANY_SHORTLIST), true) ?? [], auth()->user() ?? null);

        return redirect()->back()->cookie(Shortlist::COMPANY_SHORTLIST, $shortlist, 2628000);
    }

    public function shortlistSoftware(Request $request, Software $software)
    {
        //$user = CheckSSO::user();
        //$userDetails = User::where(['id' => $user->id])->first();
        $shortlist = Shortlist::addOrUpdateShortlist(null, $software, json_decode($request->cookie(Shortlist::SOFTWARE_SHORTLIST), true) ?? [], auth()->user() ?? null);

        return redirect()->back()->cookie(Shortlist::SOFTWARE_SHORTLIST, $shortlist, 2628000);
    }

    public function listSoftwareShortlist(Request $request)
    {
        $shortlist = $request->cookie(SoftwareShortlist::SOFTWARE_SHORTLIST);
        if ($request->user()) {
            $shortlist[] = $request->user()->shortlistedSoftwares()->pluck('software_id');
        }
        return response()->json($shortlist);
    }

    public function listCompanyShortlist(Request $request)
    {
        $shortlist = $request->cookie(CompanyShortlist::COMPANY_SHORTLIST);

        return response()->json($shortlist);
    }


}
