<?php

namespace App\Http\Controllers;

use App\Models\CEOInterview;
use App\Http\Requests\CEOInterview as CEOInterviewRequest;
use App\Models\PodcastSubscriptions;
use App\Http\Requests\PodcastSubscriptions as PodcastSubscriptionsRequest;
use App\Models\SuccessStorySubscriptions;
use App\Http\Requests\SuccessStorySubscriptions as SuccessStorySubscriptionsRequest;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;


class CommonController extends Controller
{
    /**
     * Insert CEO Interview and send mail
     * @param CEOInterviewRequest $request
     * @return JsonResponse|Redirector|RedirectResponse|Application
     */
    public function ceoInterviews(CEOInterviewRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if (CEOInterview::create($request->only(['email']))) {

            if ($request->ajax())
                return Response()->json([
                    'success' => true,
                    'message' => 'Your interview request has been successfully submitted!'
                ]);
            else
                return redirect(route('static.build-your-profile'))->with(['success' => 'Your interview request has been successfully submitted!']);
        } else {

            if ($request->ajax())
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later.'
                ], 500);
            else
                return redirect(route('static.build-your-profile'))->with(['error' => 'Something went wrong! Please try again later.']);
        }

    }

    /**
     * Insert Success Story Subscribe and send mail
     * @param SuccessStorySubscriptionsRequest $request
     * @return JsonResponse|Redirector|RedirectResponse|Application
     */
    public function successStorySubscribe(SuccessStorySubscriptionsRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if (SuccessStorySubscriptions::create($request->only(['email']))) {

            if ($request->ajax())
                return Response()->json([
                    'success' => true,
                    'message' => 'You have been added to our Success Story partners!'
                ]);
            else
                return redirect(route('research'))->with(['success' => 'You have been added to our Success Story partners!']);
        } else {

            if ($request->ajax())
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later.'
                ], 500);
            else
                return redirect(route('research'))->with(['error' => 'Something went wrong! Please try again later.']);
        }

    }

    /**
     * Insert Podcast Subscribe and send mail
     * @param PodcastSubscriptionsRequest $request
     * @return JsonResponse|Redirector|RedirectResponse|Application
     */
    public function podcastSubscribe(PodcastSubscriptionsRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if (podcastSubscriptions::create($request->only(['email']))) {

            if ($request->ajax())
                return Response()->json([
                    'success' => true,
                    'message' => 'You have been added to our Podcast partners!'
                ]);
            else
                return redirect(route('research'))->with(['success' => 'You have been added to our Podcast partners!']);
        } else {

            if ($request->ajax())
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later.'
                ], 500);
            else
                return redirect(route('research'))->with(['error' => 'Something went wrong! Please try again later.']);
        }
    }
}
