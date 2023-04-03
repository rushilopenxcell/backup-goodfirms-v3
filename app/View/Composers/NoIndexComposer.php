<?php

namespace App\View\Composers;

use Illuminate\Support\Arr;
use Illuminate\View\View;

class NoIndexComposer
{
    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return View
     */
    public function compose(View $view): View
    {
        $isNoFollow = false;

        if(!is_null(request()->route())) {

            $routeNameList = ['blog.service.category', 'blog.software.category', 'software.compare', 'software.compare.search', 'service.filter', 'software.filter', 'research.service.category', 'research.software.category'];
            if(in_array(request()->route()->getName(), $routeNameList)) {

                $viewData = $view->gatherData();
                $isPopularComparisons = Arr::get($viewData, 'isPopularComparisons', false);
                $isNoFollow = ($isPopularComparisons) ? false : true;
            }
        }

        $view->with('isNoFollow', $isNoFollow);

        return $view;
    }
}
