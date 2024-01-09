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

        if(!is_null(request()?->route())) {

            $routeNameList = ['blog.service.category', 'blog.software.category', 'software.compare', 'software.compare.search', 'service.filter', 'software.filter', 'research.service.category', 'research.software.category', 'leaderMatrix.researchListing', 'leaderMatrix.research', 'leaderMatrix.oldResearchListing'];
            if(in_array(request()?->route()?->getName(), $routeNameList, true)) {
                $isNoFollow = !Arr::get($view->gatherData(), 'isPopularComparisons', false);
            }
        }

        $view->with('isNoFollow', $isNoFollow);

        return $view;
    }
}
