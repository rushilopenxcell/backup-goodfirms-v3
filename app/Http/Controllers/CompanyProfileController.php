<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckSSO;
use Illuminate\Contracts\View\View;
use App\Models\CompanyDetailProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Contracts\Foundation\Application;

class CompanyProfileController extends Controller
{
    public function index($slug, $section = ''): Factory|\Illuminate\Foundation\Application|View|RedirectResponse|Application
    {
        if (!empty($section)) {
            return Redirect::to('/company/' . strtolower($slug), 301);
        }

        if ($slug !== strtolower($slug)) {
            return Redirect::to('/company/' . strtolower($slug), 301);
        }

        if (!$slug) {
            abort(404, 'Company Profile Not Found');
        }

        $company = CompanyDetailProfile::where('slug', $slug)->first();

        if(empty($company)) {
            abort(404, 'Company Profile Not Found');
        }

        $isPro = true;
        $locations = collect();

        if ($company->is_active === 0) {
            if(!is_null($user = CheckSSO::user())) {
                if ($user->id !== $company->user_id && CheckSSO::activeGuard() !== 'admin') {
                    abort(404, 'Company Profile Not Found');
                }
            } else {
                abort(404, 'Company Profile Not Found');
            }
        }

        return view('company-profile.index', compact('company', 'isPro', 'locations'));
    }
}
