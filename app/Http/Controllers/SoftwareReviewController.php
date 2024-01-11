<?php

namespace App\Http\Controllers;

use App\Http\Requests\Review\SoftwareRatingForm;
use App\Http\Requests\Review\SoftwareUsageForm;
use App\Models\Software;
use MongoDB\BSON\ObjectId;
use Illuminate\Http\Request;
use App\Models\SoftwareReview;
use App\Models\SoftwareCategory;
use Illuminate\Http\JsonResponse;
use App\Http\Middleware\CheckSSO;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use App\Models\SoftwareReviewRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class SoftwareReviewController extends Controller
{
    public function softwareReviewForm($softwareId, $id = ''): Factory|View|Redirector|RedirectResponse|Application
    {
        $current_userId = 0;
        $categories = $integrate_software_lists = $used_software_lists = [];
        $review = null;

        if (CheckSSO::user())
            $current_userId = CheckSSO::user()->id;
        else
            return redirect(route('writeReview', ['id' => $softwareId]).'?next=' . urlencode(url()->current()));


        if ($softwareId) {

            $software = Software::where('is_active', true)->where('_id', $softwareId)->first(['id', 'name', 'tagline', 'slug', 'logo', 'total_reviews', 'average', 'categories', 'user_id']);

            if ($software == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found');

            if ($software) {
                if ($software->user_id == $current_userId)
                    return redirect()->route('writeReview')->with('error', trans('messages.reviewing_own_software'));

                $reviewRecord =  SoftwareReview::where('user_id', (string)$current_userId)->where('str_software_id', $software->_id)->first(['_id','is_active']);
                if(!is_null($reviewRecord))
                {
                    if($reviewRecord->is_active == 0)
                        return redirect()->route('software.review.updateForm', ['id' => $reviewRecord->_id]);
                    else if($reviewRecord->is_active == 1)
                        return redirect()->route('writeReview')->with('error', trans('messages.software_review_publish'));
                    else
                        return redirect()->route('writeReview')->with('error', trans('messages.software_review_reject'));
                }
            }
            $changeUrl = true;

            foreach ($software['categories'] as $value) {
                $categories[] = $value['type'];
            }

            $softwareCategory = SoftwareCategory::whereIn('slug', $categories)->pluck('name', '_id')->toArray();
            $categories = [];

            foreach ($softwareCategory as $key => $element) {
                $element = str_replace('Software', '', $element);
                $categories[$key] = $element;
            }

        } else
            return redirect('writeReview')->with('error', 'Please select valid software');

        if ($id){

            if (SoftwareReview::isValidObjectId($id)) {

                $review = SoftwareReview::where('_id', $id)->where('user_id', (string)CheckSSO::user()->id)->where('is_active', 0)->first();
                if (is_null($review))
                    return redirect()->route('software.reviewForm', ['softwareId' => $softwareId])->with('error', 'Invalid review');
                else    {

                    if (isset($review['integrate_software']) && !empty($review['integrate_software']))
                        $integrate_software_lists = Software::whereIn('_id', $review['integrate_software'])->where('is_active', true)->orderBy('name', 'asc')->get(['name', 'slug', 'logo']);

                    if (isset($review['used_software']) && !empty($review['used_software']))
                        $used_software_lists = Software::whereIn('_id', $review['used_software'])->where('is_active', true)->orderBy('name', 'asc')->get(['name', 'slug', 'logo']);

                    return redirect()->route('software.review.updateForm', ['id' => $id]);
                }
            }
            else    {

                if ($token = SoftwareReviewRequest::where('software_review_id', '0')->where('token', (string)base64_decode($id))->first()) {

                    $review = SoftwareReview::where('str_software_id', $softwareId)->where('is_active', 0)->where('user_id', (string)$current_userId)->orderByDesc('updated')->first() ?? null;
                    if (isset($review->id)) {

                        $token = SoftwareReviewRequest::where('software_review_id', '0')->where('token', base64_decode($id))->first();
                        if ($token) {

                            $token->review_id = $review->id;
                            $token->save();
                            return redirect()->route('software.reviewForm', ['softwareId' => $softwareId, 'id' => $review->id]);
                        }
                    }
                }
            }
        }
        else    {

            if ($software) {

                $review = SoftwareReview::where('str_software_id', $softwareId)->where('is_active', 0)->where('user_id', (string)$current_userId)->orderByDesc('updated')->first() ?? null;
                if (isset($review->_id))
                    return redirect()->route('software.review.updateForm', ['id' => $review->_id]);
            }
        }

        $isAddForm = true;
        return view('software-review.usage', compact('software', 'softwareId', 'id', 'changeUrl', 'isAddForm', 'categories', 'review', 'integrate_software_lists', 'used_software_lists'));
    }

    public function softwareUsage(SoftwareUsageForm $request, $softwareId, $id = null): Redirector|RedirectResponse|Application
    {
        $current_userId = 0;
        $data = $request->all();
        $token = null;

        if (CheckSSO::user())
            $current_userId = CheckSSO::user()->id;

        if ($softwareId) {

            $software = SoftwareReview::checkSoftware($softwareId, $current_userId);
            if ($software == null)
                return redirect(route('writeReview'))->with('error', 'Profile not found.');
        } else
            return redirect(route('writeReview'))->with('error', 'Could not find software');

        if ($id) {

            if (SoftwareReview::isValidObjectId($id)) {

                $review = SoftwareReview::where('_id', $id)->where('is_active', 0)->where('user_id', (string)$current_userId)->first();
                if (is_null($review))
                    return redirect()->route('software.reviewForm', ['softwareId', $softwareId])->with('error', 'Invalid Review');
            } else {

                if (SoftwareReviewRequest::where('software_review_id', '0')->where('token', (string)base64_decode($id))->exists()) {
                    $token = SoftwareReviewRequest::where('software_review_id', '0')->where('token', (string)base64_decode($id))->first();
                    $review = new SoftwareReview();
                } else
                    return redirect()->route('software.reviewForm', ['softwareId', $softwareId])->with('error', 'Invalid Token');
            }
        } else
            $review = new SoftwareReview();

        $review->addOrUpdate($data, CheckSSO::user(), $software);

        if ($token) {

            $token->software_review_id = $review->id;
            $token->save();
        }

        return redirect()->route('software.review.ratingForm', ['id' => $review->_id]);
    }

    public function softwareRatingForm($id): Factory|View|Redirector|RedirectResponse|Application
    {
        $current_userId = 0;

        if (CheckSSO::user())
            $current_userId = CheckSSO::user()->id;

        $review = SoftwareReview::where('is_active', 0)->where('_id', $id)->first();
        if ($review == null)
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        if ($review['user_id'] != $current_userId)
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        $softwareId = $review['software_id'];
        if ($softwareId) {

            $software = SoftwareReview::checkSoftware($softwareId, $current_userId);
            if ($software == null)
                return redirect(route('writeReview'))->with('error', 'You can not add review to your own company');

        } else
            return redirect(route('writeReview'))->with('error', 'Please select valid company');

        return view('software-review.rating', compact('software', 'softwareId', 'id', 'review'));
    }

    public function softwareRating(SoftwareRatingForm $request, $id): Redirector|RedirectResponse|Application
    {
        $current_userId = 0;

        if (CheckSSO::user())
            $current_userId = CheckSSO::user()->id;

        $review = SoftwareReview::where('is_active', 0)->where('_id', $id)->first();
        if ($review == null)
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        if ($review['user_id'] != $current_userId)
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        if ($review['software_id']) {

            $software = SoftwareReview::checkSoftware($review['software_id'], $current_userId);
            if ($software == null)
                return redirect(route('writeReview'))->with('error', 'You can not add review to your own company');
        } else
            return redirect(route('writeReview'))->with('error', 'Please select valid company');

        $data = $request->all();
        $review->addOrUpdate($data, CheckSSO::user());

        return redirect()->route('review.reviewer', ['id' => $review->_id]);
    }

    public function updateUsageForm($id): Factory|View|Redirector|RedirectResponse|Application
    {
        $user = CheckSSO::user();
        $categories = $integrate_software_lists = $used_software_lists = [];
        $review = SoftwareReview::where('is_active', 0)->where('_id', new ObjectId($id))->first();

        if (is_null($review))
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        if ($review['user_id'] != $user->id)
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        if (isset($review['integrate_software']) && !empty($review['integrate_software']))
            $integrate_software_lists = Software::whereIn('_id', $review['integrate_software'])->where('is_active', true)->orderBy('name', 'asc')->get(['name', 'slug', 'logo']);

        if (isset($review['used_software']) && !empty($review['used_software']))
            $used_software_lists = Software::whereIn('_id', $review['used_software'])->where('is_active', true)->orderBy('name', 'asc')->get(['name', 'slug', 'logo']);

        $software = SoftwareReview::checkSoftware($review->str_software_id, $user->id);
        if ($software == null)
            return redirect(route('writeReview'))->with('error', 'Profile not found');

        foreach ($software['categories'] as $value) {
            $categories[] = $value['type'];
        }

        $softwareCategory = SoftwareCategory::whereIn('slug', $categories)->pluck('name', '_id')->toArray();
        $categories = [];

        foreach ($softwareCategory as $key => $element) {
            $element = str_replace('Software', '', $element);
            $categories[$key] = $element;
        }

        $softwareId = $software['_id'];
        return view('software-review.usage', compact('software', 'softwareId', 'id', 'categories', 'review', 'integrate_software_lists', 'used_software_lists'));
    }

    public function updateUsage(SoftwareUsageForm $request, $id): RedirectResponse
    {
        $review = SoftwareReview::where('_id', new ObjectId($id))->first();

        if (is_null($review))
            return redirect(route('writeReview'))->with('error', 'Invalid review');

        $review->addOrUpdate($request->all(), CheckSSO::user());

        return redirect()->route('software.review.ratingForm', ['id' => $review->_id]);
    }

    public function findSoftwareFirms(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            $search = $request->query('query', '');
            $search = strip_tags($search);

            $software_lists['items'] = Software::where('name', 'LIKE', $search . '%')->where('is_active', true)->orderBy('name', 'asc')->take(5)->get(['name', 'slug', 'logo'])->toArray();

            foreach ($software_lists['items'] as $key => $item) {
                $software_lists['items'][$key]['id'] = $software_lists['items'][$key]['_id'];
            }
            return response()->json($software_lists);
        } else
            return response()->json([]);
    }

    public function oldSoftwareReviewUrl($softwareSlug,$id='')
    {
        $softwareId = Software::where('slug',$softwareSlug)->value('_id');
        if($softwareId)
        {
            if($id)
                return redirect()->route('software.reviewForm', ['softwareId' => $softwareId, 'id' => $id],301);
            else
                return redirect()->route('software.reviewForm', ['softwareId' => $softwareId],301);
        }
        return redirect()->route('writeReview');
    }
}
