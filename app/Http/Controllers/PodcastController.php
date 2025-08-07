<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Pagination\LengthAwarePaginator;

class PodcastController extends Controller
{
    public function index(Request $request): View|Factory|RedirectResponse|Application
    {
        $conditions = ['is_active' => 1, 'is_research' => 0,'blog_type_id' => 4];

        $podcasts = Blog::listing($conditions, [],true);
        if ($podcasts->currentPage() > $podcasts->lastPage()) {
            return redirect()->route('podcast'); // Redirect to the blog main page
        }
        $this->getBlogsInsights($podcasts);
        return view('podcasts.index', compact('podcasts'));
    }

    private function getBlogsInsights(LengthAwarePaginator $podcasts): void
    {
        if ($podcasts->currentPage() > $podcasts->lastPage()) {
            redirect()->route('podcast');
            return;
        }

        if ($podcasts->currentPage() === 1) {

            $industryInsights = Blog::where(['is_active' => 1, 'is_research' => 1])
                ->orderBy('id', 'desc')
                ->get(['slug', 'title', 'banner'])
                ->take(2);

            $blogsInsights = Blog::where(['is_active' => 1, 'is_research' => 0,['blog_type_id', '!=', 4]])
                ->orderBy('id', 'desc')
                ->get(['slug', 'title', 'image','company_profile_id','software_category_id'])
                ->take(2);

            $this->set('industryInsights', $industryInsights);
            $this->set('blogsInsights', $blogsInsights);

        }

    }
}
