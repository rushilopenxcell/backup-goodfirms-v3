<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckSSO;
use App\Models\Country;
use App\Models\Software;
use App\Models\SoftwareReview;
use App\Models\SoftwareScreenshot;
use App\Models\SoftwareCategory;
use App\Models\SoftwareReviewRequest;
use App\Models\SoftwareMenu;
use App\Support\ArrayUtility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use MongoDB\BSON\ObjectId;

class SoftwareController extends Controller
{
    public function view($slug, $details = '')
    {
        if (!$slug) {
            abort(404, 'Software Profile Not Found');
        }

        if ($slug !== strtolower($slug)) {
            return Redirect::to('/software/' . strtolower($slug), 301);
        }

        $trimmedSlug = trim($slug);
        if ($trimmedSlug !== $slug) {
            abort(404, 'Software Profile Not Found');
        }

        if(!request()->ajax() && $details) {
            return redirect()->route('software.profile', ['slug' => $slug], 301);
        }

        if (!empty($details)) {
            return Redirect::to('/software/' . strtolower($slug), 301);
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

        $countries           = Country::getCountryList();
        $softwareCategories  = SoftwareCategory::getSoftwareCategoryList();

        [
            'reviews' => $reviews,
            'reviewsSoftwareIds' => $reviewsSoftwareIds
        ] = $this->getReviews($software);

        $metaTitle = $software['name'] . " Reviews & Pricing " . date("Y")." | Goodfirms";
        $metaDescription = substr(strip_tags($software['summary']), 0, 160);

        if(request()->ajax()) {
            return view('software-profile.partials.sections.review-analytics.reviews', compact('software',  'reviews', 'reviewsSoftwareIds', 'softwareCategories'));
        }
        /*
            Check last visited url is software category or not
            if it software category then return software category slug
            Find description and screenshot based on that software category slug
         */
        ['isActiveSoftwareMenuList' => $isActiveSoftwareMenuList, 'softwareScreenshots' => $softwareScreenshots,'softwareSummary'=>$softwareSummary] = Software::getScreenshotSummary($software);

        return view('software-profile.index', compact('software', 'isActiveSoftwareMenuList', 'reviews', 'softwareSummary', 'softwareScreenshots', 'countries', 'reviewsSoftwareIds', 'softwareCategories', 'metaTitle', 'metaDescription'));
    }

    public function unsubscribe($email): \Illuminate\Http\RedirectResponse
    {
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

            $software = Software::where('id',$request->get('software_id', 0));
            return (bool)$software?->increment('visit_profile');
        }
        return false;
    }

    protected function getReviews(Software $software): array
    {
        $reviews  = SoftwareReview::where('software_id', new ObjectId($software['id']))->where('is_active', 1);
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
        $reviewsSoftwareIds = [];
        if(!empty($normalSoftwareIds)) {

            $normalSoftware = Software::whereIn('id',$normalSoftwareIds)->orderBy('name', 1)->get(['id','name','slug','logo','is_active'])->toArray();
            if (!empty($normalSoftware)) {
                foreach ($normalSoftware as $key => $softwareDetails) {
                    $reviewsSoftwareIds[$softwareDetails['id']] = $softwareDetails;
                }
            }
        }
        return ['reviews' => $reviews,'reviewsSoftwareIds' => $reviewsSoftwareIds];
    }
}
