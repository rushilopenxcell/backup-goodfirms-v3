<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\FutureSoftware;
use App\Models\Software;
use App\Models\SoftwareReview;
use Illuminate\Http\Request;
use App\Models\SoftwareCategory;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Arr;
use Symfony\Component\VarDumper\VarDumper;

class SoftwareListingController extends Controller
{
    public function index(Request $request,string $categorySlug = '', string $extra = ''): View|Factory|Redirector|RedirectResponse|Application
    {
        if( $extra ) {
            return redirect('/software/' . $extra);
        }

        $softwareCategory = SoftwareCategory::where('slug', $categorySlug)->firstOrFail();
        $softwares = Software::where([
                'categories.type' => $categorySlug,
                'is_active' => true
            ])
            ->filterQuery($categorySlug)
            ->listingOrderBy($categorySlug)
            ->with('softwareUrl')
            ->paginate(35);

        $currentPage = $request->get('page');
        // Get the last available page number
        $lastPage = $softwares->lastPage();

        if ($currentPage > $lastPage) {
            $baseUrl = route('software.listing', ['slug' => $categorySlug]);
            if (!str_ends_with($baseUrl, '/')) {
                $baseUrl .= '/';
            }
            return redirect($baseUrl);
        }

        $softwares = Software::getIntegrateSoftware($softwares);
        $softwareReviews = SoftwareReview::getListingReviews($softwares);

        if ($softwareCategory->related_categories) {
            $relatedCategories = SoftwareCategory::whereIn('slug', $softwareCategory->related_categories)->get();
        }
        else {
            $relatedCategories = null;
        }

        $last_update = Software::getLatestUpdatedRecord($softwareCategory);
        $last_update = strtotime(date("Y-m-d H:i:s"));

        $this->set('softwareCategory', $softwareCategory);
        $this->set('relatedCategories', $relatedCategories);
        $this->set('softwares', $softwares);
        $this->set('softwareReviews', $softwareReviews);
        $this->set('last_update', $last_update);
        $this->set('metaTitle', $softwareCategory['meta_title']);
        $this->set('metaDescription', $softwareCategory['meta_description']);
        $this->set('metaKeywords', $softwareCategory['meta_keywords']);
        $this->set('insights', Blog::listInsights($softwareCategory->id));

        return view('software-listing.index');
    }

    public function filterList(Request $request,$categorySlug): \Illuminate\Foundation\Application|View|Factory|Redirector|Application|RedirectResponse
    {
        if ($request->ajax()) {

            $softwareCategory = SoftwareCategory::where('slug', $categorySlug)->firstOrFail();
            $this->set('softwareCategory', $softwareCategory);
            return view('software-listing.partials.filterList');

        }

        return redirect(route('home'));
    }
}
