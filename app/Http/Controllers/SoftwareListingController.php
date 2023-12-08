<?php

namespace App\Http\Controllers;

use App\Models\Software;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\SoftwareCategory;
use Illuminate\Routing\Redirector;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
            ->paginate(34);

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

    public function exportFeatureSoftware(): StreamedResponse
    {
        $categories = [];
        $softwares = Software::select([
            'name',
            'categories',
            'is_featured',
            'features'
        ])->where([
            'is_featured' => 1,
            'is_active' => true
        ])->get();

        foreach ($softwares as $software) {

            if (isset($software['categories'])) {

                foreach ($software['categories'] as $category) {

                    if(!isset($categories[$category['category_name']])) {
                        $categories[$category['category_name']] = 0;
                    }

                    if(isset($software['features']) && (count($software['categories']) > 1)) {

                        foreach ($software['features'] as $featureIndex => $feature) {

                            if($category['type'] == $featureIndex) {
                                ++$categories[$category['category_name']];
                                //$categories[$category['category_name']]['softwares'][] = $software['name'];
                                break;
                            }
                        }
                    }
                }
            }
        }

        return $this->arrayToCsv($categories, 'category-wise-feature-software-count.csv');
    }

    public function exportCustomRankSoftware(): StreamedResponse
    {
        $exportList = [];
        $categories = SoftwareCategory::select(['name','slug'])->get();
        $list = array();

        foreach ($categories as $category) {
            $a_key = (string)$category['slug'];
            $a_val = $category['name'];
            $list[$a_key] = $a_val;
        }

        foreach ($list as $categorySlug => $category) {
            $software = Software::select([
                'name',
                'slug'
            ])->where([
                'is_active' => true,
            ])->where('custom.' . $categorySlug, '>', 0)
            ->count();

            $exportList[$category] = $software;
        }

        return $this->arrayToCsv($exportList, 'category-wise-custom-rank-software-count.csv');
    }

    protected function arrayToCsv($exportList = [], $name = 'export-list.csv'): StreamedResponse
    {
        $filtered = Arr::sortDesc(Arr::where($exportList, static function (string|int $value) {
            return ($value >= 1);
        }));

        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=" . $name,
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );

        $callback = static function() use ($filtered) {
            $file = fopen('php://output', 'wb');
            fputcsv($file, array('Category', 'Total'));

            foreach($filtered as $name => $total) {
                fputcsv($file, array($name, $total));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
