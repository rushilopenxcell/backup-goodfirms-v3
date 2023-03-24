<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResearchPartner as ResearchPartnerRequest;
use App\Models\ResearchPartner;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class CommonController extends Controller
{
    public function ceoInterviews()
    {
        public function partner(ResearchPartnerRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if (ResearchPartner::create($request->only(['email']))) {

            if ($request->ajax())
                return Response()->json([
                    'success' => true,
                    'message' => 'You have been added to our research partners!'
                ]);
            else
                return redirect(route('research'))->with(['success' => 'You have been added to our research partners!']);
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
}
