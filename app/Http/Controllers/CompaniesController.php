<?php

namespace App\Http\Controllers;

use App\Models\CompanyReviewerEmail;
use App\Models\ResourceDownload;
use App\Models\ResourceDownloadLog;
use Aws\S3\S3Client;
use DOMDocument;
use App\Models\Certificate;
use App\Models\Industry;
use App\Models\Resource;
use App\Models\CompanyProfile;
use App\Models\CompanyPortfolio;
use App\Http\Middleware\CheckSSO;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redirect;

class CompaniesController extends Controller
{
    public function view($slug)
    {
        if ($slug !== strtolower($slug))
            return Redirect::to('/company/' . strtolower($slug));

        if (!$slug)
            abort(404, 'Not Found');

        $company = CompanyProfile::where('slug', $slug)
            ->with('locations')
            ->first(['id', 'user_id', 'company_name', 'tagline', 'company_pic', 'final_average_rating', 'total_reviews', 'website', 'twitter', 'linkedin', 'facebook', 'is_claimed', 'hourly_rate', 'total_employees', 'founded_year', 'key_clients', 'new_key_clients', 'certifications', 'company_summary', 'slug', 'is_active']);

        if (empty($company))
            abort(404, 'Not Found');

        if ($company->is_active == 0) {

            if(!is_null($user = CheckSSO::user())) {

                if ($user->id != $company->user_id && CheckSSO::activeGuard() != 'admin')
                    abort(404);
            } else
                abort(404);
        }

        $featuredReview = $company->featured_review() ?? null;
        $nonFeaturedReviews = $company->reviews()
                ->when($featuredReview, function ($query) use ($featuredReview) {
                    $query->where('reviews.id', '!=', $featuredReview->id);
                })
                ->orderBy('video')
                ->orderBy('youtube_video_id') ?? null;

        if ((request()->has('sort_by') && !empty(request('sort_by')) || (request()->has('filter_by_service') && !empty(request('filter_by_service'))))) {

            if (request()->has('filter_by_service')) {
                $nonFeaturedReviews = $nonFeaturedReviews->where('category_id', request('filter_by_service'));
            }

            if (request()->has('sort_by')) {
                if (request('sort_by') == 'relevance')
                    $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('score')->orderBy('id');
                elseif (request('sort_by') == 'most_recent')
                    $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('id');
                elseif (request('sort_by') == 'rating_desc')
                    $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('overall');
                elseif (request('sort_by') == 'rating_asc')
                    $nonFeaturedReviews = $nonFeaturedReviews->orderBy('overall');
                else
                    $nonFeaturedReviews = $nonFeaturedReviews->orderBydesc('score');
            } else
                $nonFeaturedReviews = $nonFeaturedReviews->orderByDesc('score')->orderBy('id');
        }

        $nonFeaturedReviews = $nonFeaturedReviews->paginate();
        $interview = $company->interview ?? null;
        $userFoci = $company->user_foci()->where('is_parent', 1)->with('category:id,name');
        $serviceFoci = $userFoci->orderByDesc('percentage')->get();
        $clientFocus = $company->company_clients()->first();
        $industryFoci = $company->company_industries()->orderByDesc('percentage')->groupBy('industry_id')->with('industry:id,name')->get();
        $userFoci = $userFoci->groupBy('category_id')->get();
        $keyClients = [];

        if (isset($company->new_key_clients) && !empty($company->new_key_clients)) {

            $keyClients = array_map(function ($item) {
                return $item['value'];
            }, array_filter(json_decode($company->new_key_clients, true), function ($item) {
                return (!empty(array_filter($item)) && isset($item['value'])) ? $item['value'] : '';
            }));
        }

        $certificates = Certificate::whereIn('id', $company->company_certificates()->pluck('certificate_id'))->pluck('image');

        /*$dom = new DOMDocument();
        $dom->loadHTML($company['company_summary']);
        $divs = $dom->getElementsByTagName('p');
        $leavePTag = 0;
        foreach ($divs as $div) {
            if ($leavePTag != 0)
                $div->setAttribute('class', 'hide');
            $leavePTag++;
        }
        $divs = $dom->getElementsByTagName('ul');
        foreach ($divs as $div) {
            $div->setAttribute('class', 'hide');
        }
        $company['company_summary'] = $dom->saveHTML();*/

        if (!Cache::get('industries')) {
            $industries = Industry::all('id', 'name')->pluck('name', 'id')->toArray();
            Cache::put('industries', $industries);
        }

        $industries = Cache::get('industries');

        $resources = Resource::where('company_id', $company['id'])->where('platform', 1)->where('is_published', true)->get()->toArray();
        $companyPortfolios = $company->company_portfolios()->where('is_active', true)->orderBy('position', 'asc')->orderBy('id', 'desc')->with('portfolio_images')->get()->toArray();

        if (strlen($company->company_name . ' Reviews & Company Profile') <= 55)
            $metaTitle = $company->company_name . ' Reviews & Company Profile | GoodFirms';
        else
            $metaTitle = $company->company_name . ' Reviews';


        if ((isset($nonFeaturedReviews) && $nonFeaturedReviews->isNotEmpty()) || (isset($featuredReview) && $featuredReview->isNotEmpty()))
        {
            $metaDescription = 'Discover more about the ' . $company->company_name . ' company details with trusted reviews on GoodFirms. Read Reviews: \'' . ($featuredReview ? $featuredReview->conclusion : $nonFeaturedReviews[0]->conclusion) . '\' by ' . ($featuredReview ? $featuredReview->client_name : $nonFeaturedReviews[0]->client_name);
        }
        else
        {
            $metaDescription = 'Discover more about the ' . $company->company_name . ' company details with trusted reviews on GoodFirms.';
        }


        if (request()->ajax())
            return view('company.reviews', compact('company', 'userFoci', 'nonFeaturedReviews'));
        else
            return view('company.profile', compact('company', 'serviceFoci', 'clientFocus', 'industryFoci', 'userFoci', 'interview', 'featuredReview', 'nonFeaturedReviews', 'keyClients', 'certificates', 'companyPortfolios', 'industries', 'resources', 'keyClients', 'metaTitle', 'metaDescription'));
    }

    public function resourceDownload($slug = ""): Response|Application|RedirectResponse|ResponseFactory
    {
        if (is_null($slug))
            return redirect()->back()->with('error', 'Invalid URL');

        $resource = Resource::where('slug', $slug)->orderByDesc('id')->first();
        if (!$resource)
            return redirect()->back()->with('error', 'Invalid URL');

        if (!empty($resource->document)) {

            //mysql ResourceDownloads logs
            $resourceDownload = new ResourceDownload();
            $resourceDownload->resource_id = $resource->_id;
            $resourceDownload->email = request()->has('email') ? request('email') : (auth()->hasUser() ? auth()->user()->email : "");
            $resourceDownload->save();

            try
            {
                //resource download log
                $downloadLog = new ResourceDownloadLog();
                $downloadLog->resource_id = $resource->_id;
                $downloadLog->user_id = auth()->hasUser() ? auth()->user()->id : "";
                $downloadLog->save();

                $resource->increment('total_downloads');

                //Sync resource to Algolia
                $this->syncResourceInAlgolia($resource);

                //Get object from S3
                $s3 = new S3Client([
                    'profile' => 'staging_default',
                    'region' => 'us-east-1',
                    'version' => 'latest',
                    'credentials' => [
                        'key' => env('AWS_ACCESS_KEY_ID'),
                        'secret' => env('AWS_SECRET_ACCESS_KEY')
                    ]]);

                $result = $s3->getObject([
                    'Bucket' => 'goodfirms-resource-dev',
                    'Key' => $resource->document
                ]);


                return response($result['Body'])->header('Content-Description', 'File Transfer')->header('Content-Type', $result['ContentType'])->header('Content-Disposition', 'attachment; filename="' . $resource->document . '"')->header('Cache-Control', 'must-revalidate')->header('Pragma', 'public');
            }
            catch (Exception $e)
            {
                return redirect()->back()->with('error', 'Resource has not been found. Please try again');
            }
        } else
            return redirect()->back()->with('error', 'Resource has not been found. Please try again');
    }

    public function unsubscribe($email): RedirectResponse
    {

        if (empty($email))
            return redirect()->route('home')->with('error', 'Reviewer email not exists. Please try again');

        $count = CompanyReviewerEmail::where('email', $email)->count();
        if ($count > 0) {
            $isDeleted = CompanyReviewerEmail::where('email', $email)->delete();
            if ( $isDeleted )
                return redirect()->route('home')->with('success', 'You have been unsubscribed successfully');
            else
                return redirect()->route('home')->with('error', 'Issue in unsubscribe reviewer. Please try again');
        } else
            return redirect()->route('home')->with('error', 'You are already unsubscribed.');
    }
}
