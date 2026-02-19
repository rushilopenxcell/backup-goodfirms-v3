<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogType;
use App\Models\Category;
use App\Models\InsightsCompany;
use App\Models\Topic;
use App\Support\Mailgun;
use Illuminate\Http\Request;
use App\Models\ResearchPartner;
use App\Models\SoftwareCategory;
use App\Models\ResearchDownload;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use App\Models\ResearchSubscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Contracts\Foundation\Application;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Http\Requests\ResearchPartner as ResearchPartnerRequest;
use App\Http\Requests\ResearchSubscription as ResearchSubscriptionRequest;

class ResearchesController extends Controller
{
    public function index(Request $request): View|Factory|RedirectResponse|Application
    {
        $type = $request->input('type');
        $type = $type ?? null;

        if (!empty($type)) {

            $types = BlogType::where(['slug' => $type])->firstOrFail();
            $conditions = ['is_active' => 1, 'is_research' => 1, 'blog_type_id' => $types->id];
            $this->set('type', $types);
        } else {
            $conditions = ['is_active' => 1, 'is_research' => 1];
        }

        $popularResearches = Blog::where(['is_active' => 1, 'is_research' => 1])
            ->where(function ($query) {
                $query->where('category_id', '!=', 0)
                    ->orWhereNotNull('software_category_id');
            })
            ->orderBy('viewed', 'desc')
            ->get(['id', 'title',  'slug', 'viewed','banner','modified_blog','category_id','software_category_id'])
            ->take(4);

        $this->set('popularResearches', $popularResearches);

        $researches = Blog::listing($conditions, []);

        if ($researches->currentPage() > $researches->lastPage()) {
            return redirect()->route('research');
        }
        $this->getIndustryInsights($researches);
        return view('researches.index', compact('researches'));
    }

    private function getIndustryInsights(LengthAwarePaginator $researches): void
    {
        if ($researches->currentPage() > $researches->lastPage()) {
            redirect()->route('blog');
            return;
        }

        if ($researches->currentPage() === 1) {

            $blogsInsights = Blog::where(['is_active' => 1, 'is_research' => 0,['blog_type_id', '!=',  4]])
                ->orderBy('id', 'desc')
                ->get(['slug', 'title', 'image','category_id','software_category_id'])
                ->take(2);

            $podcastsInsights = Blog::where(['is_active' => 1, 'is_research' => 0,'blog_type_id' => 4])
                ->orderBy('id', 'desc')
                ->get(['slug', 'title', 'image','category_id','software_category_id'])
                ->take(2);

            $this->set('blogsInsights', $blogsInsights);
            $this->set('podcastsInsights', $podcastsInsights);

        }

        $this->set('topics', Topic::where(['is_active' => 1])->get());

    }

    public function resourceByCategory($categorySlug): View|Factory|RedirectResponse|Application
    {
        if (empty($categorySlug)) {
            return redirect()->route('research');
        }

        $category = Category::where(['is_active' => 1, 'slug4' => $categorySlug])->firstOrFail();

        $researches = Blog::where([
            'is_active' => 1,
            'is_research' => 1,
            'category_id' => $category->id
        ])
            ->with([
                'type' => function ($query) {
                    $query->select(['id', 'name', 'slug'])
                        ->where('is_active', 1);
                },
                'category' => function ($query) {
                    $query->select(['id', 'name', 'slug4'])
                        ->where([
                            'is_active' => 1
                        ]);
                }
            ])
            ->orderBy('id', 'desc')
            ->paginate(12);

        if ($researches->currentPage() > $researches->lastPage()) {
            return redirect()->route('research.service.category', ['categorySlug' => $categorySlug]);
        }

        $metaTitleReplacer = ['category_name' => $category->name];
        $metaDescriptionReplacer = ['category_name' => strtolower($category->name)];
        $this->getIndustryInsights($researches);

        return view('researches.index', compact('researches', 'category', 'metaTitleReplacer', 'metaDescriptionReplacer'));
    }

    public function resourceBySoftwareCategory($categorySlug): View|Factory|RedirectResponse|Application
    {
        if (empty($categorySlug)) {
            return redirect()->route('research');
        }

        $category = SoftwareCategory::where('slug', $categorySlug)->firstOrFail();

        $researches = Blog::where([
            'is_active' => 1,
            'is_research' => 1,
            'software_category_id' => $category->id
        ])
            ->with([
                'type' => function ($query) {
                    $query->select(['id', 'name', 'slug'])
                        ->where('is_active', 1);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name', 'slug']);
                }
            ])
            ->orderBy('id', 'desc')
            ->paginate(12);

        $metaTitleReplacer = ['category_name' => $category->name];
        $metaDescriptionReplacer = ['category_name' => strtolower($category->name)];
        $this->getIndustryInsights($researches);

        return view('researches.index', compact('researches', 'category', 'metaTitleReplacer', 'metaDescriptionReplacer'));
    }

    public function view($slug): Factory|View|RedirectResponse|Application
    {
        if (empty($slug)) {
            abort(404);
        }

        $research = Blog::where(['slug' => $slug, 'is_research' => 1])->whereRaw('CHAR_LENGTH(slug) = CHAR_LENGTH(?)', [$slug])->first();

        if (empty($research)) {
            abort(404);
        }

        /* Read more recent research */
        $recentResearches = Blog::where([
            'is_active' => 1,
            'is_research' => 1
        ])
            ->where('slug', '!=', $slug)
            ->with([
                'type' => function ($query) {
                    $query->select(['id', 'name', 'slug'])
                        ->where('is_active', 1);
                },
                'category' => function ($query) {
                    $query->select(['id', 'name', 'slug4'])
                        ->where([
                            'is_active' => 1
                        ]);
                },
                'softwareCategory' => function ($query) {
                    $query->select(['name', 'slug']);
                }
            ])
            ->orderBy('id', 'desc')
            ->take(4)
            ->get();

        if (in_array($slug, config('global.static_researches', []), true)) {
            $view = 'researches.partials.static.' . $slug;
        }
        else {

            if ($slug === 'mobile-app-development-cost') {
                return redirect()->route('research.view', ['slug' => 'how-to-build-app-like-whatsapp-instagram-uber-guidelines'])->setStatusCode(301);
            }

            $view = 'researches.view';
        }

        $metaTitle = $research->meta_title;
        $metaDescription = $research->meta_description;
        //$insightsCompanies = InsightsCompany::getCompanyList();

        if(!empty($research->Category)){
            $insightsCompanies = InsightsCompany::getCompanyList($research->Category->id,'company');
        }
        else
        {
            $insightsCompanies = InsightsCompany::getCompanyList();
        }

        return view($view, compact('research', 'recentResearches', 'metaTitle', 'metaDescription','insightsCompanies'));
    }

    public function subscribe(ResearchSubscriptionRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if (Mailgun::validate($request->input('email', ''))) {

            $request->request->add(['ip_address' => $request->ip()]);
            $subscriptionRequest = $request->only(['email', 'ip_address']);

            if (ResearchSubscription::create($subscriptionRequest)) {

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'You have subscribed successfully!'
                    ]);
                }

                return redirect(route('research'))->with(['success' => 'You have subscribed successfully!']);
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later.'
                ], 500);
            }

            return redirect(route('research'))->with(['error' => 'Something went wrong! Please try again later.']);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'error' => trans('validation.mailgun_email')
            ], 422);
        }

        return redirect(route('research'))->with(['error' => trans('validation.mailgun_email')]);
    }

    public function unsubscribe(Request $request): View|Factory|Application|RedirectResponse
    {
        if (!empty($request->get('email', ''))) {

            $validator = Validator::make(
                $request->all(),
                ['email' => 'required|email']
            );

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput($request->input());
            }

            if (ResearchSubscription::where('email', $request->get('email'))->delete()) {
                return redirect()->route('home')->with('success', 'You have been successfully unsubscribed from our research newsletter.');
            }

            return redirect()->route('blog.unsubscribe')->with('error', 'Error while unsubscribing. Please try again');
        }

        return view('researches.unsubscribe');
    }

    public function download(Request $request): StreamedResponse|JsonResponse|RedirectResponse
    {
        if (Mailgun::validate($request->input('email', ''))) {

            $downloadRequest = $request->only(['research_id', 'file', 'email']);

            if (ResearchDownload::create($downloadRequest)) {
                if ($request->ajax()) {
                    return Response()->json([
                        'success' => true,
                        'file' => asset_url('blog/' . $downloadRequest['file'], true),
                        'fileName' => $downloadRequest['file']
                    ]);
                }

                return Storage::download('blog/' . $downloadRequest['file'], $downloadRequest['file']);
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later'
                ], 500);
            }

            return redirect()->back()->with(['error' => 'Something went wrong! Please try again later']);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'error' => trans('validation.mailgun_email')
            ], 422);
        }

        return redirect()->back()->with(['error' => trans('validation.mailgun_email')]);
    }

    public function becomePartner(): View|Factory|\Illuminate\Foundation\Application
    {
        $redirect = 0;
        $referer = request()->header('referer');

        if ($referer === route('static.boost-your-profile')) {
            $redirect = 1;
        }
        elseif ($referer === route('research')) {
            $redirect = 2;
        }

        return view('help-center.form.research-partner')->with('slug', 'become-research-partner')->with('redirect', $redirect);

    }

    public function partner(ResearchPartnerRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        $data = $request->all();
        $route = 'research.become.partner';

        if ($data['redirect'] === 1) {
            $route = 'static.boost-your-profile';
        }
        elseif ($data['redirect'] === 2) {
            $route = 'research';
        }


        if (ResearchPartner::create($data)) {

            if ($request->ajax()) {
                return Response()->json([
                    'success' => true,
                    'message' => 'Thank you for signing up! We\'ll reach out to you soon with more details about our research program.'
                ]);
            }

            return redirect(route($route))->with(['success' => 'Thank you for signing up! We\'ll reach out to you soon with more details about our research program.']);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'error' => 'Something went wrong! Please try again later.'
            ], 500);
        }

        return redirect(route($route))->with(['error' => 'Something went wrong! Please try again later.']);
    }
}
