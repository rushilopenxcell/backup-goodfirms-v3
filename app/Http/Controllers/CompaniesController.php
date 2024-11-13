<?php

namespace App\Http\Controllers;

use App\Models\CompanyPro;
use Exception;
use App\Models\Location;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\CompanyProfile;
use App\Models\ResourceDownload;
use App\Http\Middleware\CheckSSO;
use Illuminate\Http\JsonResponse;
use App\Models\CompanyCertificate;
use App\Models\ResourceDownloadLog;
use App\Models\CompanyProfileModal;
use Illuminate\Contracts\View\View;
use App\Models\CompanyReviewerEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Model;
use Algolia\AlgoliaSearch\SearchClient;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CompaniesController extends Controller
{
    public function view($slug, $section = ''): Factory|\Illuminate\Foundation\Application|View|RedirectResponse|Application
    {
        if(!empty($section)) {
            return Redirect::to('/company/' . strtolower($slug), 301);
        }

        if($slug !== strtolower($slug)) {
            return Redirect::to('/company/' . strtolower($slug), 301);
        }

        if (!$slug) {
            abort(404, 'Not Found');
        }

        $company = CompanyProfile::where('slug', $slug)
            ->first(['id', 'user_id', 'sponsor_type', 'company_name', 'tagline', 'company_pic', 'final_average_rating', 'total_reviews', 'website', 'twitter', 'linkedin', 'facebook', 'is_claimed', 'hourly_rate', 'total_employees', 'founded_year', 'key_clients', 'new_key_clients', 'certifications', 'company_summary', 'slug', 'is_active']);

        if(empty($company)) {
            abort(404, 'Not Found');
        }

        if ($company->is_active === 0) {
            if(!is_null($user = CheckSSO::user())) {
                if ($user->id !== $company->user_id && CheckSSO::activeGuard() !== 'admin') {
                    abort(404);
                }
            } else {
                abort(404);
            }
        }

        $isPro = CompanyPro::where('company_profile_id', $company->id)->exists();
        $featuredReview = null;
        if($company->sponsor_type > 0)
            $isPro =  true;

        if($isPro)
        {
            $featuredReview = $company->featured_review() ?? null;
            if ($featuredReview) {
                $featuredReview = $featuredReview->with('categories:id,name')->first();
            }
        }
        $nonFeaturedReviews = $company->reviews()->with('categories:id,name') ?? null;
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
                    $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('id');
                }
                elseif (request('sort_by') === 'rating_desc') {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('overall');
                }
                elseif (request('sort_by') === 'rating_asc') {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderBy('overall');
                }
                else {
                    $nonFeaturedReviews = $nonFeaturedReviews->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('id');
                }
            }
            else {
                $nonFeaturedReviews = $nonFeaturedReviews->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('id');
            }
        }
        else {
            $nonFeaturedReviews = $nonFeaturedReviews->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('id');
        }

        $nonFeaturedReviews = $nonFeaturedReviews->paginate();

        ['locations' => $locations,
            'interview' => $interview,
            'userFoci' => $userFoci,
            'serviceFoci' => $serviceFoci,
            'clientFocus' => $clientFocus,
            'industryFoci' => $industryFoci,
            'keyClients' => $keyClients,
            'certificates' => $certificates,
            'resources' => $resources,
            'companyPortfolio' => $companyPortfolio] = CompanyProfile::getCompanyDetailInformation($company);

        ['metaTitle' => $metaTitle, 'metaDescription' => $metaDescription] = CompanyProfile::getCompanyMetaDetails($company, $featuredReview, $nonFeaturedReviews);

        if (request()?->ajax()) {
            return view('company.reviews', compact('company', 'userFoci', 'nonFeaturedReviews', 'reviewsCategoryIds'));
        }

        return view('company.profile', compact('company', 'locations', 'serviceFoci', 'clientFocus', 'industryFoci', 'userFoci', 'interview', 'featuredReview', 'nonFeaturedReviews', 'reviewsCategoryIds', 'keyClients', 'certificates', 'companyPortfolio', 'resources', 'keyClients', 'metaTitle', 'metaDescription','isPro'));
    }

    public function resourceDownload(string $slug = ''): Response|StreamedResponse|Application|RedirectResponse|ResponseFactory
    {
        if (is_null($slug)) {
            return redirect()->back()->with('error', 'Invalid URL');
        }

        $resource = Resource::where('slug', $slug)->orderByDesc('id')->first();
        if (!$resource) {
            return redirect()->back()->with('error', 'Invalid URL');
        }

        try {
            if (!empty($resource->document) && Storage::disk('s3_private_resource')->exists($resource->document)) {

                $user = CheckSSO::user();
                $resourceDownload = new ResourceDownload();
                $resourceDownload->resource_id = $resource->_id;
                $resourceDownload->email = request()?->has('email') ? request('email') : ($user?->email ?: '');
                $resourceDownload->save();


                    $downloadLog = new ResourceDownloadLog();
                    $downloadLog->resource_id = $resource->_id;

                    if (CheckSSO::checkAnyGuardLogin() && CheckSSO::activeGuard() === 'web') {
                        $downloadLog->user_id = $user?->id;
                    }

                    $downloadLog->save();

                    $resource->increment('total_downloads');
                    $this->syncResourceInAlgolia($resource);

                    return Storage::disk('s3_private_resource')->download($resource->document, null, [
                        'Expires' => 0,
                        'Cache-Control' => 'must-revalidate',
                        'Pragma' => 'public'
                    ]);
            }

            return redirect()->back()->with('error', 'Resource has not been found. Please try again');
        } catch (Exception) {
            return redirect()->back()->with('error', 'Resource has not been found. Please try again');
        }
    }

    public function syncResourceInAlgolia(Resource|Builder|Model $resource)
    {
        $resource = $resource->toArray();
        $resource['objectID'] = (string) $resource['_id'];
        unset( $resource['_id'] );

        $client = SearchClient::create(env('ALGOLIA_APP_ID', ''), env('ALGOLIA_SECRET', ''));
        $resources = $client->initIndex('resources');

        if ($resource['is_published']) {
            return $resources->partialUpdateObject($resource);
        }

        return $resources->deleteObject($resource['_id']);
    }

    public function unsubscribe($email): RedirectResponse
    {
        if (empty($email)) {
            return redirect()->route('home')->with('error', 'Reviewer email not exists. Please try again');
        }

        if (CompanyReviewerEmail::where('email', $email)->count() > 0) {

            if (CompanyReviewerEmail::where('email', $email)->delete()) {
                return redirect()->route('home')->with('success', 'You have been unsubscribed successfully');
            }

            return redirect()->route('home')->with('error', 'Issue in unsubscribe reviewer. Please try again');
        }

        return redirect()->route('home')->with('error', 'You are already unsubscribed.');
    }

    public function visitProfile(Request $request): bool
    {
        if (!empty($request->get('company_id', 0))) {

            if (($company = CompanyProfile::find($request->get('company_id', 0))) !== null) {
                return (bool) $company->increment('visit_profile');
            }

            return false;
        }

        return false;
    }

    public function modalServices(string $slug = ''): JsonResponse
    {
        if(!empty($slug)) {

            $company = CompanyProfileModal::where('slug', $slug)
                ->select([
                    'id',
                    'sponsor_type',
                    'company_name',
                    'company_pic',
                    'final_average_rating',
                    'total_reviews',
                    'website',
                    'slug',
                    'hourly_rate',
                    'total_employees',
                    'founded_year',
                    'total_portfolio'
                ])
                ->where('is_active',1)
                ->first();

            if (empty($company)) {
                abort(404);
            }

            $company = CompanyProfileModal::getCompanyInformationForModal($company);

            return response()->json([
                'services' => view('company.modal.profile', compact('company'))->render(),
                'is_review_tab_enable' => $company->is_review_tab_enable,
                'is_portfolio_tab_enable' => $company->is_portfolio_tab_enable
            ]);

        }

        abort(404);
    }

    public function modalReviews(string $slug = ''): Factory|\Illuminate\Foundation\Application|View|Application
    {
        $company = CompanyProfileModal::where('slug', $slug)
            ->select([
                'id',
                'sponsor_type',
                'company_name',
                'company_pic',
                'final_average_rating',
                'total_reviews',
                'website',
                'slug'
            ])
            ->where('is_active',1)
            ->first();

        if (empty($company)) {
            abort(404);
        }

        $strengthWeaknessReviews = [];
        $ratingBreakdown = [];
        $reviews = $company->reviews()->with('categories:id,name')->orderBy('video')->orderBy('youtube_video_id')->orderByDesc('id')->paginate(5);

        if($reviews->count() >= 3) {
            $strengthWeaknessReviews =  $company->reviews()->orderByDesc('strength')->orderByDesc('weakness')->get(['quality', 'reliability', 'ability','overall','strength','weakness']);
            $basePercentage = ($strengthWeaknessReviews->count() * 5);
            $ratingBreakdown['qualityRating'] = ($strengthWeaknessReviews->sum( 'quality' ) * 100) / $basePercentage;
            $ratingBreakdown['timingRating'] = ($strengthWeaknessReviews->sum( 'reliability' ) * 100) / $basePercentage;
            $ratingBreakdown['communicationRating'] = ($strengthWeaknessReviews->sum( 'ability' ) * 100) / $basePercentage;
            $ratingBreakdown['overallsRating'] = ($strengthWeaknessReviews->sum( 'overall' ) * 100) / $basePercentage;
        }

        return view('company.modal.tab.review', compact('company', 'reviews', 'strengthWeaknessReviews', 'ratingBreakdown'));
    }

    public function modalPortfolio(string $slug = ''): JsonResponse
    {
        $company = CompanyProfileModal::where('slug', $slug)
            ->select([
                'id',
                'sponsor_type',
                'company_name',
                'company_pic',
                'final_average_rating',
                'total_reviews',
                'new_key_clients',
                'website',
                'slug'
            ])
            ->where('is_active',1)
            ->first();

        if (empty($company)) {
            abort(404);
        }

        [
            'keyClients' => $keyClients,
            'companyPortfolio' => $companyPortfolio,
            'projectAnalytics' => $projectAnalytics
        ] = CompanyProfileModal::getCompanyPortfolioAndAnalytics($company);

        return response()->json([
            'projectAnalytics' => view('company.modal.tab.project-analytics', compact('company', 'companyPortfolio', 'projectAnalytics'))->render(),
            'portfolio' => view('company.modal.tab.portfolio', compact('company', 'keyClients', 'companyPortfolio'))->render(),
        ]);
    }

    public function modalOverview(string $slug = ''): View|Application|Factory|\Illuminate\Foundation\Application
    {
        if(!empty($slug)) {

            $company = CompanyProfileModal::where('slug', $slug)
                ->select([
                    'id',
                    'company_name',
                    'company_pic',
                    'slug',
                    'company_summary',
                    'final_average_rating',
                    'total_reviews',
                    'website',
                    'hourly_rate',
                    'total_employees',
                    'founded_year',
                    'linkedin',
                    'facebook',
                    'twitter'
                ])
                ->where('is_active', 1)
                ->first();

            if (empty($company)) {
                abort(404);
            }

            $locations = Location::getCompanyDetailLocations($company);
            $certificates = CompanyCertificate::getCompanyCertificates($company);

            return view('company.modal.tab.overview', compact('company', 'locations', 'certificates'));
        }

        abort(404);
    }
}
