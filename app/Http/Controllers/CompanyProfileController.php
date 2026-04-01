<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckSSO;
use App\Models\CompanyAiTool;
use App\Models\Menu;
use App\Models\ProfileFeaturedCompany;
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

        $trimmedSlug = trim($slug);
        if ($trimmedSlug !== $slug) {
            abort(404, 'Company Profile Not Found');
        }

        if (!$slug) {
            abort(404, 'Company Profile Not Found');
        }

        $company = CompanyDetailProfile::where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        
        if(empty($company)) {
            if(!is_null($user = CheckSSO::user())) {
                $company = CompanyDetailProfile::where('slug', $slug)->first();
                if(empty($company) || (($company->is_active === 0 && $user->id !== $company->user_id) && CheckSSO::activeGuard() !== 'admin')) {
                    //abort(404, 'Company Profile Not Found');
                    return redirect(route('home'));
                }
            } else {
                //abort(404, 'Company Profile Not Found');
                return redirect(route('home'));
            }
        }
        $companyAiTools = CompanyAiTool::with(['aitool:id,name'])->where('company_profile_id',$company->id)->get()->toArray();

        $featuredReview = $mainCategoryMenuURL = $featuredCompany = null;
        if(!request()?->ajax()) {
            $mainCategoryMenuURL = Menu::mainCategoryMenuURL();
            if ($company->is_pro_member) {
                $featuredReview = $company->featured_review();
                if ($featuredReview) {
                    $featuredReview = $featuredReview->with('categories:id,name')->first();
                }

            }
            if (!$company->is_pro_member && $company->sponsor_type === 0) {
                $normalSoftwareIds = data_get($company->service_focus, '*.id');
                $featuredCompany = ProfileFeaturedCompany::getCompanyList($normalSoftwareIds);
            }
        }

        [
            'nonFeaturedReviews' => $nonFeaturedReviews,
            'reviewsCategoryIds' => $reviewsCategoryIds
        ] = $this->getReviews($company);

        if(request()?->ajax()) {
            return view('company-profile.partials.sections.review-analytics.reviews', compact('company', 'nonFeaturedReviews', 'reviewsCategoryIds'));
        }

        ['metaTitle' => $metaTitle, 'metaDescription' => $metaDescription] = $this->getCompanyMetaDetails($company);
        return view('company-profile.index', compact('companyAiTools', 'company', 'featuredReview', 'nonFeaturedReviews', 'reviewsCategoryIds', 'metaTitle', 'metaDescription','mainCategoryMenuURL','featuredCompany'));
    }

    protected function getReviews(CompanyDetailProfile $company): array
    {
        $nonFeaturedReviews = $company->reviews()->with('categories:id,name');
        $reviewsCategoryIds = array_unique($nonFeaturedReviews->pluck('category_id')->toArray()) ?? [];

        if ((request()?->has('sort_by') && !empty(request('sort_by'))) || (request()?->has('filter_by_service') && !empty(request('filter_by_service')))) {

            if (request()?->has('filter_by_service')) {
                $nonFeaturedReviews = $nonFeaturedReviews->where('category_id', request('filter_by_service'));
            }

            if (request()?->has('sort_by')) {
                if (request('sort_by') === 'relevance') {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('score')->orderBy('id');
                }
                elseif (request('sort_by') === 'most_recent') {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('publish_date');
                }
                elseif (request('sort_by') === 'rating_desc') {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('overall');
                }
                elseif (request('sort_by') === 'rating_asc') {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderBy('overall');
                }
                else {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('publish_date');
                }
            }
            else {
                $nonFeaturedReviews = $nonFeaturedReviews->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('publish_date');
            }
        }
        else {
            $nonFeaturedReviews = $nonFeaturedReviews->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('publish_date');
        }

        $nonFeaturedReviews = $nonFeaturedReviews->paginate();

        return [
            'nonFeaturedReviews' => $nonFeaturedReviews,
            'reviewsCategoryIds' => $reviewsCategoryIds
        ];
    }

    protected function getCompanyMetaDetails(CompanyDetailProfile $company): array
    {
        if (strlen($company->company_name . ' Reviews & Ratings') <= 55) {
            $metaTitle = $company->company_name . ' Reviews & Ratings | Goodfirms';
        }
        else {
            $metaTitle = $company->company_name . ' Reviews & Ratings | Goodfirms';
        }

        $metaDescription = "Find trusted ".$company->company_name . " reviews & rankings on Goodfirms. Explore the company profile, top-notch services, and client testimonials to evaluate for your next project.";

        return [
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription
        ];
    }
}
