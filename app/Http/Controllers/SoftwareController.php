<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckSSO;
use App\Models\Country;
use App\Models\Resource;
use App\Models\Software;
use App\Models\SoftwareInterview;
use App\Models\SoftwareReview;
use App\Models\SoftwareScreenshot;
use App\Models\SoftwareCategory;
use App\Models\SoftwareReviewRequest;
use App\Models\SoftwareMenu;
use App\Support\ArrayUtility;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

class SoftwareController extends Controller
{
    public function view($slug, $details = '')
    {
        if( !request()->ajax() ) {
            if($details) {
                return redirect()->route('software.profile', ['slug' => $slug], 301);
            }
        }

        $software = Software::where('slug', $slug)->first();
        if(empty($software)) {
         //   abort(404, 'Not Found');
            return redirect(route('home'));
        }

        if ($software['is_active'] === 0 || $software['is_active'] === false) {

            if(!is_null($user = CheckSSO::user())) {

                if ($user->id !== $software['user_id'] && CheckSSO::activeGuard() !== 'admin') {
                    //abort(404);
                    return redirect(route('home'));
                }
            } else {
                //abort(404);
                return redirect(route('home'));
            }
        }

        /* Software Interview */
        $interview = [];
        $resources = Resource::where('software_id',$software['_id'])->where('platform',2)->where('is_published',true)->get()->toArray();
        $softwareInterview = SoftwareInterview::where('software_id',$software['_id'])->where('is_active',1)->first();

        if (!empty($softwareInterview)) {
            $interview = $softwareInterview;
        }

        /* Show screenshot of category wise by last url visited */
        $referer = str_replace(url('/'), '', request()->headers->get('referer'));
        $parse_url_params = str_replace( '/', '', $referer);
        $screenshots_category_slug = '';
        if(!empty($parse_url_params)) {
            $screenshots_category_slug = $parse_url_params;
        }

        $is_last_page_category_list = 0;
        /* End Show screenshot of category wise by last url visited */

        $isActiveSoftwareMenuList = [];
        if (isset($software['categories'])) {
            foreach ($software['categories'] as $sk => $val) {
                $softwareCategory[] = $val['type'];
                if($screenshots_category_slug === $val['type']) {
                    $is_last_page_category_list = 1;
                }
            }
            $isActiveSoftwareMenuList = SoftwareMenu::whereIn('slug', $softwareCategory)->where('is_active',true)->pluck('slug')->toArray();
        }

        /* Show screenshot of category wise by last url visited */
        $screenshot_category_id = 0;
        if($is_last_page_category_list === 1) {

            $fields = SoftwareCategory::select('_id')->where('slug',$screenshots_category_slug)->first();
            $screenshot_category_id = (string)$fields['_id'];
        }

        $softwareScreenshots = SoftwareScreenshot::where('software_id',(string)$software['_id'])->where('type','general')->where('status','live')->orderBy('rank', 1)->orderBy('created', 1)->get()->toArray();
        $softwareSummary     = $software['summary'];

        if($screenshot_category_id !== 0) {

            $soft_screenshots = SoftwareScreenshot::where('software_id',(string)$software['_id'])->where('type','category')->where('status','live')->where('category_id',$screenshot_category_id)->orderBy('rank', 1)->orderBy('created', 1)->get()->toArray();
            if( !empty($soft_screenshots) ) {
                $softwareScreenshots = $soft_screenshots;
            }

            if(!empty($software['category_summary'][$screenshot_category_id])) {
                $softwareSummary = $software['category_summary'][$screenshot_category_id];
            }
        }
        /* End Show screenshot of category wise by last url visited */

        $softwareVideo = '';
        if (isset($software['video']) && $software['video']) {
            $softwareVideo = $software['video'];
        }

        $countries           = Country::get()->pluck('short_name','iso2')->toArray();
        $softwareCategories  = SoftwareCategory::get()->pluck('name','_id')->toArray();

        /* Review Logic Get Reviews By Filter */
        $featuredReview = $software->featuredReview;
        $reviews             = SoftwareReview::where('software_id', new ObjectId($software['_id']))->where('is_active', 1);
        if (request()->has('sort_by')) {
            // 1 ASC -1 DESC
            if( request('sort_by') === 'relevance' ) {
                $reviews = $reviews->orderBy('show_on_front', 'DESC')->orderBy('youtube_video_id', 'ASC')->orderBy('video', 'ASC')->orderBy('publish_date', 'DESC');
            }
            elseif( request('sort_by') === 'most_recent' ) {
                $reviews = $reviews->orderBy('publish_date', 'DESC');
            }
            elseif( request('sort_by') === 'rating_desc' ) {
                $reviews = $reviews->orderBy('overall', 'DESC')->orderBy('publish_date', 'DESC');
            }
            elseif( request('sort_by') === 'rating_asc' ) {
                $reviews = $reviews->orderBy('overall', 'ASC');
            }
            else {
                $reviews = $reviews->orderBy('publish_date', 'DESC')->orderBy('youtube_video_id', 'ASC')->orderBy('video', 'ASC');
            }
        } else {
            $reviews = $reviews->orderBy('publish_date', 'DESC')->orderBy('youtube_video_id', 'ASC')->orderBy('video', 'ASC')->orderBy('publish_date', 'DESC');
        }

        $integrateSoftwareIdsList = ArrayUtility::extract($reviews->get()->toArray(), '{n}.integrate_software');
        $usedSoftwareIdsList      = ArrayUtility::extract($reviews->get()->toArray(), '{n}.used_software');
        $reviews = $reviews->paginate();
        $normalSoftwareIds = array();

        if(!empty($integrateSoftwareIdsList)) {
            foreach ($integrateSoftwareIdsList as $integrateSoftwareIds) {
                if($integrateSoftwareIds) {
                    foreach ($integrateSoftwareIds as $softwareId) {
                        if(empty($softwareId['future'])) {
                            $normalSoftwareIds[] = $softwareId;
                        }
                    }
                }
            }
        }

        if(!empty($usedSoftwareIdsList)) {
            foreach ($usedSoftwareIdsList as $usedSoftwareIds) {
                if($usedSoftwareIds) {
                    foreach ($usedSoftwareIds as $usedSoftwareId) {
                        if(empty($usedSoftwareId['future'])) {
                            $normalSoftwareIds[] = $usedSoftwareId;
                        }
                    }
                }
            }
        }

        $normalSoftwareIds = array_unique($normalSoftwareIds);
        $softwareLists     = array();
        if(!empty($normalSoftwareIds)) {

            $normalSoftwares = Software::whereIn('_id',$normalSoftwareIds)->orderBy('name', 1)->get(['_id','name','slug','logo','is_active'])->toArray();
            if (!empty($normalSoftwares)) {
                foreach ($normalSoftwares as $key => $softwareDetails) {
                    $softwareLists[$softwareDetails['_id']] = $softwareDetails;
                }
            }
        }

        $metaTitle = $software['name'] . " Reviews & Pricing " . date("Y")." | GoodFirms";
        $metaDescription = substr(strip_tags($software['summary']), 0, 160);;

        if(request()->ajax()) {
            return view('software.reviews', compact('software', 'isActiveSoftwareMenuList', 'reviews', 'softwareLists', 'softwareCategories', 'interview'));
        }
        else {
            return view('software.profile', compact('software', 'isActiveSoftwareMenuList', 'resources', 'interview', 'reviews', 'featuredReview', 'softwareVideo', 'softwareSummary', 'softwareScreenshots', 'countries', 'softwareLists', 'softwareCategories', 'metaTitle', 'metaDescription'));
        }
    }

    public function unsubscribe($email) {
        $email = urldecode($email);
        if (empty($email)) {
            return redirect()->route('home')->with('error', 'Reviewer email not exists. Please try again');
        }
        $count = SoftwareReviewRequest::where('email', $email)->count();
        if ($count > 0) {
            $isDeleted = SoftwareReviewRequest::where('email', $email)->delete();
            if ( $isDeleted ){
                return redirect()->route('home')->with('success', 'You have been unsubscribed successfully');
            } else {
                return redirect()->route('home')->with('error', 'Issue in unsubscribe reviewer. Please try again');
            }
        } else {
            return redirect()->route('home')->with('error', 'You are already unsubscribed.');
        }
    }

    public function visitProfile(Request $request): bool
    {
        if (!empty($request->get('software_id', 0))) {

            $software = Software::where('_id',$request->get('software_id', 0));
            if (!empty($software))
                return (bool) $software->increment('visit_profile');
            else
                return false;
        } else
            return false;
    }
}
