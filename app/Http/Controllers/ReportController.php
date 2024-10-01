<?php

namespace App\Http\Controllers;

use App\Models\Software;
use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function visitWebsite(Request $request): bool
    {
        /*self::visitWebsiteLogs($request);*/
        return self::oldVisitWebsiteLogs($request);
    }

    public function session(Request $request): bool
    {
        $ip = $request->ip();
        if(in_array($ip, config('global.LOCAL_IP_ADDRESSES'), true)) {
            return false;
        }

        if($ip && $request->all()) {

            $data = $request->all();
            if(!isset($data['type']) || empty($request->server('HTTP_REFERER', ''))) {
                return false;
            }

            $page = $request->server('HTTP_REFERER');
            $type = $data['type'];
            $reqTime = date('Y-m-d H:i:s', $request->server('REQUEST_TIME'));
            $reqTime = strtotime($reqTime);

            if($data['type'] === 'company-profile' || $data['type'] === 'software-profile') {

                $insertData = array('ip' => $ip, 'company_profile_id' => $data['id'], 'page' => $page, 'type' => $type, 'request_time' => $reqTime);
                if($data['type'] === 'software-profile') {
                    $insertData = array('ip' => $ip, 'software_id' => $data['id'], 'page' => $page, 'type' => $type, 'request_time' => $reqTime);
                }

            } else {
                $insertData = array('ip' => $ip, 'page' => $page, 'type' => $type, 'request_time' => $reqTime);
            }

            DB::connection('mongodb')->collection('sessions')->insert($insertData);
            return true;
        }

        return false;
    }

    protected static function oldVisitWebsiteLogs(Request $request): bool
    {
        if ($request->all()) {

            $data = $request->all();
            if (isset($data['id']) && in_array($data['type'], array('software-profile', 'software-listing', 'service-listing', 'company-profile', 'ppc-service-listing'))) {

                $ip = $request->ip();
                if (in_array($ip, config('global.LOCAL_IP_ADDRESSES'), true)) {
                    return false;
                }

                if ($ip) {

                    $countries = DB::connection('mongodb')->collection('visit-website-event')->where('ip', $ip)->first();
                    $country = $countries['country'] ?? GetLocationByIp($ip);

                    if (!$country) {
                        $country = 'Unknown';
                    }

                    $page = $request->server('HTTP_REFERER');
                    $created = date('Y-m-d H:i:s', $request->server('REQUEST_TIME'));
                    $created = strtotime($created);
                    $insertData = array('ip' => $ip, 'website' => $data['website'], 'company_profile_id' => $data['id'], 'page' => $page, 'type' => $data['type'], 'country' => $country, 'created' => $created);

                    if ($data['type'] === 'software-profile' || $data['type'] === 'software-listing') {
                        $insertData = array('ip' => $ip, 'website' => $data['website'], 'software_id' => $data['id'], 'page' => $page, 'type' => $data['type'], 'country' => $country, 'created' => $created);
                    }

                    DB::connection('mongodb')->collection('visit-website-event')->insert($insertData);
                    if ($data['type'] === 'software-profile' || $data['type'] === 'software-listing') {
                        Software::find($data['id'])->increment('visit_website_counter');
                    } else {
                        CompanyProfile::find($data['id'])->increment('visit_website_counter');
                    }

                    return true;
                }
            }
        }

        return false;
    }

    protected static function visitWebsiteLogs(Request $request): bool
    {
        if($request->all()) {
            if (!empty($request->input('id', '')) && in_array($request->input('type', ''), array('software-profile', 'software-listing', 'service-listing', 'company-profile', 'ppc-service-listing'))) {
                $countries = DB::connection('mongodb')->collection('visit-website-event')->where('ip', $request->ip())->first();
            }
        }
        return false;
    }
}
