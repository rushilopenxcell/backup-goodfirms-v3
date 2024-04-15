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
        if (CEOInterview::create($request->all())) {

            if ($request->ajax())
                return Response()->json([
                    'success' => true,
                    'message' => 'We’ve added you to our list and will reach out to you soon for an interview article.'
                ]);
            else
                return redirect(route('static.build-your-profile'))->with(['success' => 'We’ve added you to our list and will reach out to you soon for an interview article.']);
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
        if (SuccessStorySubscriptions::create($request->all())) {

            if ($request->ajax())
                return Response()->json([
                    'success' => true,
                    'message' => 'We’ve added you to our list and will reach out to you for a success story article.'
                ]);
            else
                return redirect(route('static.boost-your-profile'))->with(['success' => 'We’ve added you to our list and will reach out to you for a success story article.']);
        } else {

            if ($request->ajax())
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later.'
                ], 500);
            else
                return redirect(route('static.boost-your-profile'))->with(['error' => 'Something went wrong! Please try again later.']);
        }

    }

    /**
     * Insert Podcast Subscribe and send mail
     * @param PodcastSubscriptionsRequest $request
     * @return JsonResponse|Redirector|RedirectResponse|Application
     */
    public function podcastSubscribe(PodcastSubscriptionsRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if (podcastSubscriptions::create($request->all())) {

            if ($request->ajax())
                return Response()->json([
                    'success' => true,
                    'message' => 'We’ve added you to our list and will reach out to you for future podcast opportunities.'
                ]);
            else
                return redirect(route('static.boost-your-profile'))->with(['success' => 'We’ve added you to our list and will reach out to you for future podcast opportunities.']);
        } else {

            if ($request->ajax())
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later.'
                ], 500);
            else
                return redirect(route('static.boost-your-profile'))->with(['error' => 'Something went wrong! Please try again later.']);
        }
    }
}
