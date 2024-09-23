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

            if (!is_null(request()?->route()->controller) && $controllerClass = request()?->route()?->getControllerClass()) {
                $controller = implode('.', explode('\\', str_replace("App\\Http\\Controllers\\", "", $controllerClass)));
                $action = request()?->route()?->getActionMethod();
                $menu = Arr::get($view->gatherData(), 'menu', []);

                if (
                    (isset($menu['category_id']) && $menu['category_id'] !== 18) &&
                    in_array($controller, ['ServiceListingController', 'SoftwareListingController']) &&
                    in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'newListing', 'newIndustryListing', 'index']) &&
                    !is_null(request()?->getQueryString())
                ) {
                    $isNoFollow = true;
                }
            }
        }

        $view->with('isNoFollow', $isNoFollow);

        return $view;
    }
}
