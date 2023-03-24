<?php

namespace App\Http\Controllers;

use App\Models\CEOInterview;
use App\Http\Requests\CEOInterview as CEOInterviewRequest;
use App\Models\ResearchPartner;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;


class CommonController extends Controller
{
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
}
