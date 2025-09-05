<?php

namespace App\Http\Controllers;

use App\Models\Software;
use Illuminate\Http\Request;
use App\Models\RequestClaim;
use App\Models\CompanyProfile;
use Illuminate\Http\JsonResponse;
use App\Mail\User\ClaimRequestAdd;
use Illuminate\Support\Facades\Mail;
use App\Mail\User\ClaimRequestSubmitted;

class RequestClaimsController extends Controller
{
    public function claimProfile(Request $request): JsonResponse
    {
        $data = $request->all();
        if ($data) {
            $requestClaim = RequestClaim::where('request_id', $data['request_id'])->where('email', $data['email'])->where('type', $data['type'])->where('status', 0)->exists();

            if (!$requestClaim) {

                $claim = new RequestClaim();
                $claim->request_id = $data['request_id'] ?? "";
                $claim->firstname = $data['firstname'] ?? "";
                $claim->lastname = $data['lastname'] ?? "";
                $claim->email = $data['email'] ?? "";
                $claim->type = $data['type'] ?? "";
                $claim->user_address = $request->ip();

                if ($claim->save()) {

                    if ($claim->type === 'service') {
                        $company = CompanyProfile::where('is_active', 1)->where('id', $claim->request_id)->first();
                        $companyPic = $company->company_pic;
                        $companyName = $company->company_name;
                        $slug = $company->slug;

                        // send mail to Admin
                        Mail::to(config('global.mail_addresses.HelpCenters.LISTING-CLAIM-PROFILE'))->send(new ClaimRequestAdd($claim->firstname, $claim->lastname, $companyName, $claim->type, $slug, $claim->email));

                    } elseif ($claim->type === 'software') {
                        $software = Software::where('is_active', true)->where('id', $claim->request_id)->first();
                        $companyPic = $software->logo;
                        $companyName = $software->name;
                        $slug = $software->slug;

                        // send mail to Admin
                        Mail::to(config('global.mail_addresses.HelpCenters.SOFTWARE-LISTING-CLAIM-PROFILE'))->send(new ClaimRequestAdd($claim->firstname, $claim->lastname, $companyName, $claim->type, $slug, $claim->email));
                    }

                    // send mail to User
                    Mail::to($claim->email)->send(new ClaimRequestSubmitted($claim->firstname, $companyPic, $companyName, $claim->type, $slug));

                    return response()->json(['status' => 200, 'data' => $data, 'message' => 'Request claim has been successfully sent.']);
                } else
                    return response()->json(['status' => 500, 'data' => $data, 'message' => 'Error please try again']);
            } else
                return response()->json(['status' => 500, 'data' => $data, 'message' => 'Provided information already exists!']);
        } else
            return response()->json(['status' => 500, 'message' => 'Error please try again']);
    }
}
