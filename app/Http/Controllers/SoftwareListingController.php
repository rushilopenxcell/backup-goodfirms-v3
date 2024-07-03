<?php

namespace App\Http\Controllers;

use App\Models\Software;
use Illuminate\Http\Request;
use App\Models\SoftwareCategory;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class SoftwareListingController extends Controller
{
    public function index(string $categorySlug = '', string $extra = ''): View|Factory|Redirector|RedirectResponse|Application
    {
        if( $extra ) {
            return redirect('/software/' . $extra);
        }

        $softwareCategory = SoftwareCategory::where('slug', $categorySlug)->firstOrFail();
        $software = Software::where([
                'categories.type' => $categorySlug,
                'is_active' => true
            ])
            ->filterQuery($categorySlug)
            ->listingOrderBy($categorySlug)
            ->with('softwareUrl')
            ->paginate(32);

        if ($softwareCategory->related_categories) {
            $relatedCategories = SoftwareCategory::whereIn('slug', $softwareCategory->related_categories)->get();
        }
        else {
            $relatedCategories = null;
        }

        $last_update = Software::getLatestUpdatedRecord($softwareCategory);

        $this->set('softwareCategory', $softwareCategory);
        $this->set('relatedCategories', $relatedCategories);
        $this->set('softwares', $software);
        $this->set('last_update', $last_update);
        $this->set('metaTitle', $softwareCategory['meta_title']);
        $this->set('metaDescription', $softwareCategory['meta_description']);
        $this->set('metaKeywords', $softwareCategory['meta_keywords']);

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
