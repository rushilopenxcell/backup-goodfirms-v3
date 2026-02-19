<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\InsightsCompany;
use App\Models\Topic;
use App\Models\BlogView;
use App\Models\Category;
use App\Models\BlogType;
use App\Support\Mailgun;
use Illuminate\Http\Request;
use App\Models\SoftwareCategory;
use App\Models\BlogSubscription;
use Illuminate\Http\JsonResponse;
use App\Http\Middleware\CheckSSO;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Foundation\Application;
use App\Http\Requests\BlogSubscription as BlogSubscriptionRequest;

class BlogsController extends Controller
{
    public function index(Request $request): View|Factory|RedirectResponse|Application
    {
        $type = $request->input('type');
        $type = $type ?? null;

        if (!empty($type)) {
            if($type === 'podcast')
            {
                $parameters = [];
                $page = $request->query('page');
                if ($page) {
                    $parameters['page'] = $page;
                }
                return redirect()->route('podcast', $parameters, 301);
            }
            $types = BlogType::where(['slug' => $type])->firstOrFail();
            $this->set('type', $types);
            $conditions = ['is_active' => 1, 'is_research' => 0, 'blog_type_id' => $types->id ?? 0,['blog_type_id', '!=', 4]];
        } else {
            $conditions = ['is_active' => 1, 'is_research' => 0,['blog_type_id', '!=', 4]];
        }

        //$popularBlogs = Blog::popularBlogs();
        //$popularBlogsIds = $popularBlogs->pluck('id')->toArray();
        $blogs = Blog::listing($conditions);

        if ($blogs->currentPage() > $blogs->lastPage()) {
            return redirect()->route('blog'); // Redirect to the blog main page
        }

        $this->getIndustryInsights($blogs);

        return view('blogs.index', compact('blogs'));
    }

    public function blogCategory($categorySlug): View|Factory|RedirectResponse|Application
    {
        if (empty($categorySlug)) {
            return redirect()->route('blog', [], 301);
        }

        $category = Category::where(['is_active' => 1, 'slug4' => $categorySlug])->firstOrFail();

        $blogs = Blog::where([
                'is_active' => 1,
                'is_research' => 0,
                'category_id' => $category->id,
                ['blog_type_id', '!=', 4]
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

        if ($blogs->currentPage() > $blogs->lastPage()) {
            return redirect()->route('blog.service.category', ['categorySlug' => $categorySlug]);
        }

        $topics = Topic::where(['is_active' => 1])->get();
        $metaTitleReplacer = ['category_name' => $category->name];
        $metaDescriptionReplacer = ['category_name' => strtolower($category->name)];

        return view('blogs.index', compact('blogs', 'category', 'topics', 'metaTitleReplacer', 'metaDescriptionReplacer'));
    }

    public function blogSoftwareCategory($categorySlug): View|Factory|RedirectResponse|Application
    {
        if (empty($categorySlug)) {
            return redirect()->route('blog', [], 301);
        }

        $category = SoftwareCategory::where('slug', $categorySlug)->firstOrFail();

        $blogs = Blog::where([
                'is_active' => 1,
                'is_research' => 0,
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

        $topics = Topic::where(['is_active' => 1])->get();
        $metaTitleReplacer = ['category_name' => $category->name];
        $metaDescriptionReplacer = ['category_name' => strtolower($category->name)];

        return view('blogs.index', compact('blogs', 'topics', 'category', 'metaTitleReplacer', 'metaDescriptionReplacer'));
    }

    public function blogTopic($slug): View|Factory|RedirectResponse|Application
    {
        if (empty($slug)) {
            abort(404);
        }

        $topic = Topic::where('slug', $slug)->first();

        if (empty($topic)) {
            return redirect()->route('blog', [], 301);
        }

//        $popularBlogs = Blog::popularBlogs(false, $topic->id);
//        $popularBlogsIds = $popularBlogs->pluck('id')->toArray();
        $blogs = Blog::listing(['is_active' => 1, 'is_research' => 0, 'blog_topic_id' => $topic->id,['blog_type_id', '!=', 4]]);
        if ($blogs->currentPage() > $blogs->lastPage()) {
            return redirect()->route('blog.topic',['slug' => $slug]); // Redirect to the blog main page
        }
        $this->getIndustryInsights($blogs);

        return view('blogs.index', compact('blogs', 'topic'));
    }

    public function view(Request $request): View|Factory|RedirectResponse|Application
    {
        $slug = $request->route()?->parameter('slug');
        $amp = $request->route()?->parameter('amp');

        if(empty($slug) || (!empty($amp) && $amp !== 'amp')) {
            abort(404);
        }

        $blog = Blog::where([
                'slug' => $slug,
                'is_research' => 0
            ])
            ->whereRaw('CHAR_LENGTH(slug) = CHAR_LENGTH(?)', [$slug])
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
            ->firstOrFail();

        if($blog->is_active === 0 && CheckSSO::activeGuard() !== 'admin') {
            abort(404);
        }

        if ($slug !== $blog->slug) {
            if(!empty($blog->softwareCategory)) {
                if($request->route()?->parameter('amp', '') === 'amp') {
                    return redirect()->route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug, 'amp' => 'amp'], 301);
                }
                return redirect()->route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug], 301);
            }

            if($request->route()?->parameter('amp', '') === 'amp') {
                return redirect()->route('blog.view', [ 'slug' => $blog->slug, 'amp' => 'amp'], 301);
            }
            return redirect()->route('blog.view', ['slug' => $blog->slug], 301);
        }

        if(!empty($blog->softwareCategory)) {

            if($request->route()?->parameter('categorySlug', '') === '') {

                if($request->route()?->parameter('amp', '') === 'amp') {
                    return redirect()->route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug, 'amp' => 'amp'], 301);
                }

                return redirect()->route('blog.view.software', ['categorySlug' => $blog->softwareCategory->slug, 'slug' => $blog->slug], 301);
            }
            if($request->route()?->parameter('categorySlug') !== '' && $request->route()?->parameter('categorySlug') !== $blog->softwareCategory->slug)
            {
                abort(404);
            }

            $similarBlogs = Blog::similarSoftwareBlog($blog);
        } else {
            $similarBlogs = Blog::similarBlog($blog);
        }

        $metaTitle = $blog->meta_title;
        $metaDescription = $blog->meta_description;
        $metaKeywords = $blog->meta_keywords;

        if($request->route()?->parameter('amp', '') === 'amp') {
            return view('blogs.view-amp', compact('blog', 'metaTitle', 'metaDescription', 'metaKeywords'));
        }

        if(!empty($blog->Category)){
            $insightsCompanies = InsightsCompany::getCompanyList($blog->Category->id,'company');
        }
        else
        {
            $insightsCompanies = InsightsCompany::getCompanyList();
        }

        return view('blogs.view', compact('blog', 'similarBlogs', 'metaTitle', 'metaDescription', 'metaKeywords','insightsCompanies'));
    }

    public function viewLog($slug): JsonResponse
    {
        if (empty($slug)) {
            return response()->json([
                'success' => false,
                'error' => 'Something went wrong! Please try again later'
            ], 422);
        }

        $blog = Blog::where(['slug' => $slug, 'is_active' => 1])->first();

        if (empty($blog)) {
            return response()->json([
                'success' => false,
                'error' => 'Something went wrong! Please try again later'
            ], 422);
        }

        $ipAddress = request()->ip();
        $lastViewByIpAddress = BlogView::getLastViewByIpAddress($ipAddress, $blog->id);

        if ($lastViewByIpAddress === null) {

            if (BlogView::create(['ip_address' => $ipAddress, 'blog_id' => $blog->id])) {

                Blog::find($blog->id)->increment('viewed');
                /*$blog = Blog::find($blog->id);
                Blog::withoutTimestamps(
                    fn () => $blog->increment('viewed')
                );*/

                return response()->json([
                    'success' => true
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Something went wrong! Please try again later'
            ], 422);
        }

        return response()->json([
            'success' => true
        ]);
    }

    public function subscribe(BlogSubscriptionRequest $request): JsonResponse|Redirector|RedirectResponse|Application
    {
        if (Mailgun::validate($request->input('email', ''))) {

            $request->request->add(['ip_address' => $request->ip()]);
            $subscriptionRequest = $request->only(['email', 'ip_address']);

            if (BlogSubscription::create($subscriptionRequest)) {

                if ($request->ajax()) {
                    return Response()->json([
                        'success' => true,
                        'message' => 'You have subscribed successfully!!'
                    ]);
                }

                return redirect(route('blog'))->with(['success' => 'You have subscribed successfully!!']);
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Something went wrong! Please try again later'
                ], 500);
            }

            return redirect(route('blog'))->with(['error' => 'Something went wrong! Please try again later']);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'error' => trans('validation.mailgun_email')
            ], 422);
        }

        return redirect(route('blog'))->with(['error' => trans('validation.mailgun_email')]);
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

            if (BlogSubscription::where('email', $request->get('email'))->delete()) {
                return redirect()->route('home')->with('success', 'You have been successfully unsubscribed from email communications.');
            }

            return redirect()->route('blog.unsubscribe')->with('error', 'Error while unsubscribe user. Please try again');
        }

        return view('blogs.unsubscribe');
    }

    private function getIndustryInsights(LengthAwarePaginator $blogs): void
    {
        if ($blogs->currentPage() > $blogs->lastPage()) {
            redirect()->route('blog');
            return;
        }

        if ($blogs->currentPage() === 1) {

            $industryInsights = Blog::where(['is_active' => 1, 'is_research' => 1])
                ->orderBy('id', 'desc')
                ->get(['slug', 'title', 'banner'])
                ->take(2);

            $podcastsInsights = Blog::where(['is_active' => 1, 'is_research' => 0,'blog_type_id' => 4])
                ->orderBy('id', 'desc')
                ->get(['slug', 'title', 'image','company_profile_id','software_category_id'])
                ->take(2);

            $this->set('industryInsights', $industryInsights);
            $this->set('podcastsInsights', $podcastsInsights);

        }

        $this->set('topics', Topic::where(['is_active' => 1])->get());

    }
}
