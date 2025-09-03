<?php

namespace App\View\Composers;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CanonicalComposer
{
    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return View
     */
    public function compose(View $view): View
    {
        $canonicalUrl = '';
        $ampUrl = '';
        if(!is_null(request()->route())) {

            $routeNameList = ['software.profile', 'company.profile', 'blog'];
            if(in_array(request()->route()?->getName(), $routeNameList, true)) {
                $canonicalUrl = rtrim(url()->current(), '/');
            } else {

                if (!is_null(request()?->route()->controller) && $controllerClass = request()?->route()?->getControllerClass()) {
                    $controller = Str::of($controllerClass)->classBasename();
                    $action = request()?->route()?->getActionMethod();

                    if (
                        in_array($controller, ['ServiceListingController', 'SoftwareListingController']) &&
                        in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'newListing', 'newIndustryListing', 'index']) /*&&
                        !is_null(request()?->getQueryString())*/
                    ) {
//                        $category_id = Arr::get($view->gatherData(), 'category_id', 0);
//                        $focus_id = Arr::get($view->gatherData(), 'focus_id', 0);
//
//                        if($category_id === 18 || ($category_id === 23 && $focus_id === 830) || request()->route()?->getName() === 'software.listing') {
//                            $canonicalUrl = url()->current();
//                        } else {
//                            $canonicalUrl = url()->full();
//                        }
                        $canonicalUrl = url()->current();
                        if( in_array($action, ['seoListing', 'listing', 'newListing'])){
                            $canonicalUrl = strtolower($canonicalUrl);
                        }

                    } else {
                        $canonicalUrl = url()->current();
                    }
                } else {
                    $canonicalUrl = url()->current();
                }

                $canonicalUrl = rtrim($canonicalUrl, '/');
                if(request()->route()?->getName() === 'software.listing') {
                    $canonicalUrl .= '/';
                }
            }

            if(request()->route()?->getName() === 'blog.view' || request()->route()?->getName() === 'blog.view.software') {
                $canonicalUrl = strtolower(url()->current());
                $ampUrl = strtolower(rtrim(url()->current(), '/') . '/amp');
            }
            if(request()->route()?->getName() === 'research.view' ) {
                $canonicalUrl = strtolower(url()->current());
            }
        }

        $view->with('canonicalUrl', $canonicalUrl);
        $view->with('ampUrl', $ampUrl);

        return $view;
    }
}
