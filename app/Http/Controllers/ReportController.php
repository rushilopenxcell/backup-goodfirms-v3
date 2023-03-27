<?php

namespace App\Http\Controllers;

use App\Models\Software;
use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    function getIdAddress()
    {
        foreach (array('HTTP_CLIENT_IP',
                     'HTTP_X_FORWARDED_FOR',
                     'HTTP_X_FORWARDED',
                     'HTTP_X_CLUSTER_CLIENT_IP',
                     'HTTP_FORWARDED_FOR',
                     'HTTP_FORWARDED',
                     'REMOTE_ADDR') as $key) {
            if (array_key_exists($key, \request()->server()) === true) {
                foreach (explode(',', \request()->server($key)) as $ip) {
                    $ip = trim($ip); // just to be safe
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
    }

    public function visitWebsite(Request $request)
    {
        if ($request->all()) {

            $data = $request->all();
            if (isset($data['id']) && in_array($data['type'], array('software-profile', 'software-listing', 'service-listing', 'company-profile', 'ppc-service-listing'))) {

                $ip = $this->getIdAddress();
                if (in_array($ip, config('global.LOCAL_IP_ADDRESSES')))
                    die();

                if ($ip) {

                    $countries = DB::connection('mongodb')->collection('visit-website-event')->where('ip', $ip)->first();
                    if (isset($countries['country']))
                        $country = $countries['country'];
                    else
                        $country = GetLocationByIp($ip);

                    if (!$country)
                        $country = 'Unknown';

                    $page = $request->server('HTTP_REFERER');
                    $created = date('Y-m-d H:i:s', $request->server('REQUEST_TIME'));
                    $created = strtotime($created);
                    $insertData = array('ip' => $ip, 'website' => $data['website'], 'company_profile_id' => $data['id'], 'page' => $page, 'type' => $data['type'], 'country' => $country, 'created' => $created);

                    if ($data['type'] == 'software-profile' || $data['type'] == 'software-listing')
                        $insertData = array('ip' => $ip, 'website' => $data['website'], 'software_id' => $data['id'], 'page' => $page, 'type' => $data['type'], 'country' => $country, 'created' => $created);

                    DB::connection('mongodb')->collection('visit-website-event')->insert($insertData);
                    if ($data['type'] == 'software-profile' || $data['type'] == 'software-listing')
                        Software::find($data['id'])->increment('visit_website_counter');
                    else
                        CompanyProfile::find($data['id'])->increment('visit_website_counter');
                }
            }
            echo "true";
        }
        die;
    }

    public function session(Request $request)
    {
        $ip = $this->getIdAddress();
        if (in_array($ip, config('global.LOCAL_IP_ADDRESSES')))
            die();

        if ($ip) {

            if ($request->all()) {

                $data = $request->all();
                if (empty($request->server('HTTP_REFERER')) || !isset($data['type']))
                    die();

                $page = $request->server('HTTP_REFERER');
                $type = $data['type'];
                $reqTime = date('Y-m-d H:i:s', $request->server('REQUEST_TIME'));
                $reqTime = strtotime($reqTime);

                if ($data['type'] == 'company-profile' || $data['type'] == 'software-profile') {

                    // return response()->json(['here']);
                    $insertData = array('ip' => $ip, 'company_profile_id' => $data['id'], 'page' => $page, 'type' => $type, 'request_time' => $reqTime);
                    if ($data['type'] == 'software-profile')
                        $insertData = array('ip' => $ip, 'software_id' => $data['id'], 'page' => $page, 'type' => $type, 'request_time' => $reqTime);

                } else
                    $insertData = array('ip' => $ip, 'page' => $page, 'type' => $type, 'request_time' => $reqTime);

                DB::connection('mongodb')->collection('session')->insert($insertData);
                die();
            }

            die();
        }
    }
}
