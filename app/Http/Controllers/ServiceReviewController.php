<?php

namespace App\Http\Controllers;

use App\Http\Requests\Review\ReviewerDetailForm;
use App\Http\Requests\Review\ServiceProjectForm;
use App\Http\Requests\Review\ServiceRatingForm;
use App\Models\Review;
use App\Models\Country;
use App\Models\Industry;
use App\Models\Software;
use App\Models\UsersFocus;
use App\Services\BrevoService;
use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use App\Models\SoftwareReview;
use Illuminate\Http\JsonResponse;
use App\Http\Middleware\CheckSSO;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use App\Models\CompanyReviewerEmail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Algolia\AlgoliaSearch\SearchClient;
use Illuminate\Contracts\Foundation\Application;
use App\Notifications\User\ReviewSubmitted as UserReviewNotification;
use App\Notifications\Admin\ReviewSubmitted as AdminReviewNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use MongoDB\BSON\ObjectId;

class ServiceReviewController extends Controller
{
    public function index($id = ''): Factory|View|Redirector|RedirectResponse|Application
    {
        $current_userId = 0;
        $company = $software = [];

        $next = \request()->next ?? url()->current();
        if (CheckSSO::user())
            $current_userId = CheckSSO::user()->id;

        if ($id) {
            if (isValidSoftwareId($id)) {
                $software = Software::where('is_active', true)->where('id', $id)->first(['id', 'name', 'slug', 'tagline', 'logo', 'total_reviews', 'average', 'user_id']);
                if ($software && $current_userId) {
                    if ($software->user_id == $current_userId)
                        return redirect()->route('writeReview')->with('error', trans('messages.reviewing_own_software'));
                    $reviewRecord =  SoftwareReview::where('user_id', (string)$current_userId)->where('str_software_id', $software->id)->first(['id','is_active']);
                    if(!is_null($reviewRecord))
                    {
                        if($reviewRecord->is_active == 0)
                            return redirect()->route('software.review.updateForm', ['id' => $reviewRecord->id]);
                        else if($reviewRecord->is_active == 1)
                            return redirect()->route('writeReview')->with('error', trans('messages.software_review_publish'));
                        else
                            return redirect()->route('writeReview')->with('error', trans('messages.software_review_reject'));
                    }
                }
            }
            else if (isPositiveInteger($id)) {
                $company = CompanyProfile::where('is_active', true)->where('id', $id)->first(['id', 'company_name', 'tagline', 'slug', 'company_pic', 'total_reviews', 'final_average_rating', 'user_id']);
                if ($company && $current_userId) {
                    if ($company->user_id == $current_userId)
                        return redirect()->route('writeReview')->with('error', trans('messages.reviewing_own_company'));
                    $reviewRecord = CheckSSO::user()->companyReview($company->id)->first(['id','publish_status']);
                    if(!is_null($reviewRecord))
                    {
                        if($reviewRecord->publish_status == 0)
                            return redirect()->route('company.review.updateForm', ['id' => $reviewRecord->id]);
                        else if($reviewRecord->publish_status == 1)
                            return redirect()->route('writeReview')->with('error', trans('messages.company_review_publish'));
                        else
                            return redirect()->route('writeReview')->with('error', trans('messages.company_review_reject'));
                    }
                }
            }
            else
                return redirect(route('writeReview'))->with('error', 'Profile not found.');

            if (empty($company) && empty($software))
                return redirect(route('writeReview'))->with('error', 'Profile not found.');
        }

        return view('service-review.index', compact('software', 'company', 'next'));
    }

    public function findFirms(Request $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if ($request->ajax()) {
            $filters = 'NOT user_id:' . ( (!is_null(CheckSSO::user()) && isset(CheckSSO::user()->id)) ? CheckSSO::user()->id : 0 );
            $query = $request->query('search', '');

            $client = SearchClient::create(env('ALGOLIA_APP_ID', ''), env('ALGOLIA_SECRET', ''));
            $companyIndex = $client->initIndex('companies');
            $softwareIndex = $client->initIndex('softwares');

            $res_companies = $companyIndex->search($query, ['facets' => '*', 'filters' => $filters, 'hitsPerPage' => 3]);
            $res_software = $softwareIndex->search($query, ['facets' => '*', 'filters' => $filters, 'hitsPerPage' => 3]);

            $curlResponse['companies']['total_records'] = $res_companies['nbHits'];
            $curlResponse['software']['total_records'] = $res_software['nbHits'];
            $curlResponse['companies']['data'] = $res_companies['hits'];
            $curlResponse['software']['data'] = $res_software['hits'];

            return response()->json($curlResponse);
        } else
            return redirect(route('home'));
    }

    public function companyReview($companyId, $id = ''): Factory|View|Redirector|RedirectResponse|Application
    {
        $metaTitle = 'Submit review about services of company';
        $user = CheckSSO::user();
        if(is_null($user))
        {
           //return redirect(env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'reviewers/systemauth' . '?next=' . urlencode(url()->current()));
            return redirect(route('writeReview', ['id' => $companyId]).'?next=' . urlencode(url()->current()));
        }
        $current_userId = CheckSSO::user()->id;
        $review = NULL;

        if (isPositiveInteger($companyId)) {

            $company = CompanyProfile::where('is_active', true)->where('id', $companyId)->first(['id', 'company_name', 'tagline', 'slug', 'company_pic', 'total_reviews', 'final_average_rating', 'user_id']);
            if ($company == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found');

            if ($company->user_id == $current_userId)
                return redirect()->route('writeReview')->with('error', trans('messages.reviewing_own_company'));

            $reviewRecord = $user->companyReview($companyId)->first(['id','publish_status']);
            if(!is_null($reviewRecord))
            {
                if($reviewRecord->publish_status == 0)
                    return redirect()->route('company.review.updateForm', ['id' => $reviewRecord->id]);
                else if($reviewRecord->publish_status == 1)
                    return redirect()->route('writeReview')->with('error', trans('messages.company_review_publish'));
                else
                    return redirect()->route('writeReview')->with('error', trans('messages.company_review_reject'));
            }

            if (!Cache::get('industries')) {

                $industries = Industry::all('id', 'name')->pluck('name', 'id')->toArray();
                Cache::put('industries', $industries);
            }

            $industries = Cache::get('industries');
            $changeUrl = true;
        } else
            return redirect(route('writeReview'))->with('error', 'Please select valid company');

        if ($id) {

            $review = Review::where('id', $id)->where('user_id', CheckSSO::user()->id)->where('publish_status', 0)->first();
            if (is_null($review)) {

                if (!isPositiveInteger($id) && CompanyReviewerEmail::where('review_id', 0)->where('token', base64_decode($id))->doesntExist())
                    return redirect()->route('company.review.add', ['companyId' => $company->id])->with('error', 'Invalid token');
                else if (isPositiveInteger($id))
                    return redirect()->route('company.review.add', ['companyId' => $company->id])->with('error', 'Invalid ID');
                else {

                    $review = Review::where('company_profile_id', $companyId)->where('user_id', CheckSSO::user()->id)->where('publish_status', 0)->orderByDesc('updated')->first() ?? null;
                    if (isset($review->id)) {

                        $token = CompanyReviewerEmail::where('review_id', 0)->where('token', base64_decode($id))->first();
                        if ($token) {

                            $token->review_id = $review->id;
                            $token->save();
                            return redirect()->route('company.review.add', ['companyId' => $company->id, 'id' => $review->id]);
                        }
                    }
                }
            }   else  {

                return redirect()->route('company.review.updateForm', ['id' => $review->id]);
            }
        } else {

            if ($company) {

                $review = Review::where('company_profile_id', $companyId)->where('user_id', CheckSSO::user()->id)->where('publish_status', 0)->orderByDesc('updated')->first() ?? null;
                if (isset($review->id))
                    return redirect()->route('company.review.updateForm', ['id' => $review->id]);
            }
        }

        $isAddForm = true;

        return view('service-review.company.index', compact('metaTitle', 'company', 'companyId', 'industries', 'id', 'changeUrl', 'isAddForm', 'review'));
    }

    public function companyRatingForm($reviewId): Factory|View|Redirector|RedirectResponse|Application
    {
        $user = CheckSSO::user();
        $review = Review::where('id', $reviewId)->where('user_id', $user->id)->where('publish_status', 0)->with('categories:id')->first();

        if ($review == null)
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        $companyId = $review['company_profile_id'];
        if (isPositiveInteger($companyId)) {

            $company = Review::checkCompany($companyId, $user->id);
            if ($company == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found');

            $categories = $company->categories()->where('is_hide', 0)->get(['categories.name', 'categories.id'])->toArray();

        } else
            return redirect(route('writeReview'))->with('error', 'Please select valid company');

        return view('service-review.company.rating', compact('company', 'companyId', 'reviewId', 'categories', 'review'));
    }

    public function companyRating(ServiceRatingForm $request, $reviewId): RedirectResponse
    {
        $review = Review::where('id', $reviewId)->where('user_id', CheckSSO::user()->id)->first();
        if(empty($review))
            return redirect()->route('writeReview')->with('error', 'Invalid review');
        else {

            if ($review->publish_status == 1)
                return redirect()->route('writeReview')->with('error', trans('messages.company_review_publish'));
            elseif ($review->publish_status == 2)
                return redirect()->route('writeReview')->with('error', trans('messages.company_review_reject'));
        }

        $usersFocus = UsersFocus::select(['category_id','focus_id',DB::raw("'$review->id' as review_id")])->whereIn('category_id',$request->get('category_id'))->where('company_profile_id', $review->company_profile_id)->where('is_parent',0)->get()->toArray();

        DB::table('review_foci')->where('review_id', $review->id)->delete();
        DB::table('review_foci')->insert($usersFocus);


        $review->addOrUpdate($request->all(), CheckSSO::user());

        return redirect()->route('review.reviewer', ['id' => $review->id]);
    }

    public function reviewer($id): Factory|View|Redirector|RedirectResponse|Application
    {
        $reviewer = CheckSSO::user();

        $current_userId = $reviewer->id;
        $company = $software = [];
        $softwareId = $companyId = '';

        if (isValidSoftwareId($id)){
            $review = SoftwareReview::where('is_active', 0)->where('id', $id)->first();
            if ($review == null)
                return redirect(route('writeReview'))->with('error', 'Invalid review');

            if ($review['user_id'] != $current_userId)
                return redirect(route('writeReview'))->with('error', 'Invalid review');

            $softwareId = $review->software_id;
            $software = SoftwareReview::checkSoftware($softwareId, $current_userId);

            if ($software == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found');
        }
        else if (isPositiveInteger($id)) {
            $review = Review::where('id', $id)->where('user_id', $current_userId)->where('publish_status', 0)->first();
            if ($review == null)
                return redirect(route('writeReview'))->with('error', 'Invalid review');

            $companyId = $review['company_profile_id'];
            $company = Review::checkCompany($companyId, $current_userId);

            if ($company == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found');
        }
        else
            return redirect(route('writeReview'))->with('error', 'Profile not found.');

        if (empty($company) && empty($software))
            return redirect(route('writeReview'))->with('error', 'Profile not found');

        $countries = Country::all('iso2', 'short_name')->pluck('short_name', 'iso2')->toArray();
        $country_list = [];

        foreach ($countries as $key => $value) {
            $key = strtolower($key);
            $country_list[$key] = $value;
        }

        return view('service-review.reviewer', compact('company', 'companyId', 'software', 'softwareId', 'id', 'country_list', 'reviewer', 'review'));
    }

    public function reviewSubmit(ReviewerDetailForm $request, $id): Factory|View|Redirector|RedirectResponse|Application
    {
        $data = $request->all();
        $user = CheckSSO::user();
        $current_userId = $user->id;
        $company = $software = [];
        $softwareId = $companyId = '';
        $review = null;

        if ($user)
        {
            $user->company_name = $user->company_name ?? $data['client_company_name'];
            $user->position = $user->position ?? $data['position'];
            $user->location = $user->country ?? $data['location'];
            $user->save();
        }

        if (isValidSoftwareId($id)) {
            $review = SoftwareReview::where('is_active', 0)->where('id', $id)->first();
            if ($review == null)
                return redirect(route('writeReview'))->with('error', 'Invalid review');

            if ($review['user_id'] != $current_userId)
                return redirect(route('writeReview'))->with('error', 'Invalid review');

            $softwareId = $review->software_id;
            $software = SoftwareReview::checkSoftware($softwareId, $current_userId);

            if ($software == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found');
        }
        else if (isPositiveInteger($id)) {
            $review = Review::where('id', $id)->where('user_id', $current_userId)->where('publish_status', 0)->first();
            if ($review == null)
                return redirect(route('writeReview'))->with('error', 'Invalid review');

            $companyId = $review['company_profile_id'];
            $company = Review::checkCompany($companyId, $current_userId);

            if ($company == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found');
        }
        else
            return redirect(route('writeReview'))->with('error', 'Profile not found.');


        if (empty($company) && empty($software))
            return redirect(route('writeReview'))->with('error', 'Profile not found/software');

        $review->addOrUpdate($data, $user);

        if ($review->step <= 2) {
            $slug = '';
            $adminEmail = 'info@goodfirms.co';
            if (isset($company->slug)) {
                $slug = url('/company/' . $company->slug);
                $adminEmail = config('global.mail_addresses.ReviewSubmission.service', 'reviews@goodfirms.com'); //eric@goodfirms.com
            } elseif ($software->slug) {
                $adminEmail = config('global.mail_addresses.ReviewSubmission.software', 'pooja@goodfirms.com');
            }

            $user->notify(new UserReviewNotification($review));
            Notification::route('mail', $adminEmail)
                ->notify(new AdminReviewNotification($review));
        }

        $review->step = 3;
        $review->save();

        return $this->reviewSubmitted($id, $company, $companyId, $software, $softwareId);

    }

    public function reviewSubmitted($id = null, $company = null, $companyId = null, $software = null, $softwareId = null): Factory|View|Application
    {
        return view('service-review.review-submit', compact('company', 'companyId', 'software', 'softwareId', 'id'));
    }
    public function companyReviewManage(ServiceProjectForm $request,BrevoService $brevo, $companyId, $id = ''): RedirectResponse
    {
        $companyProfile = CompanyProfile::find($companyId);
        $token = null;
        $data = $request->all();

        if (isPositiveInteger($id)) {

            $review = Review::where('id', $id)->where('user_id', CheckSSO::user()->id)->where('publish_status', 0)->first();
            if (is_null($review))
                return redirect()->route('company.review.add', ['companyId' => $companyProfile->id]);

        } else if ($id) {

            if (CompanyReviewerEmail::where('review_id', 0)->where('token', base64_decode($id))->doesntExist())
                return redirect()->route('company.review.add', ['companyId' => $companyProfile->id]);
            else {
                $token = CompanyReviewerEmail::where('token', base64_decode($id))->where('review_id', 0)->first();
                $review = new Review();
            }

        } else
            $review = new Review();

        $user = CheckSSO::user();

        $review->addOrUpdate($data, $user, $companyProfile);
        if(!$id)
        {
            $attributes = ["REVIEWER" => true];
            $brevo->updateContact($user->email,$attributes);
        }

        if ($token) {
            $token->review_id = $review->id;
            $token->save();
        }

        return redirect()->route('companyRatingForm', ['id' => $review->id]);
    }

    public function updateProjectForm($id): Factory|View|Application|RedirectResponse
    {
        $review = Review::where('id', $id)->where('user_id', CheckSSO::user()->id)->where('publish_status', 0)->first();
        if (is_null($review))
            return redirect(route('writeReview'))->with('error', 'Invalid review Id');

        $company = $review->company;
        $companyId = $company->id;

        if (!Cache::get('industries')) {
            $industries = Industry::all('id', 'name')->pluck('name', 'id')->toArray();
            Cache::put('industries', $industries);
        }

        $industries = Cache::get('industries');

        return view('service-review.company.index', compact('company', 'companyId', 'industries', 'id', 'review'));
    }

    public function updateProject(ServiceProjectForm $request, $id): RedirectResponse
    {
        $review = Review::where('id', $id)->where('publish_status', 0)->first();
        if (is_null($review))
            return redirect()->back()->with('error', "Invalid Review Id");

        $review->addOrUpdate($request->all(), CheckSSO::user(), $review->company);

        return redirect()->route('companyRatingForm', ['id' => $review->id]);
    }

}
