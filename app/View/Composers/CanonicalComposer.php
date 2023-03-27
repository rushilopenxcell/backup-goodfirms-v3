<?php

namespace App\View\Composers;

use Illuminate\Support\Arr;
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
            if(in_array(request()->route()->getName(), $routeNameList))
                $canonicalUrl = rtrim(url()->current(), '/');
            else {

                $canonicalUrl = url()->current();
                $canonicalUrl = rtrim($canonicalUrl, '/');

                if(request()->route()->getName() == 'software.listing')
                    $canonicalUrl = $canonicalUrl . '/';
            }

            if(request()->route()->getName() == 'blog.detail' || request()->route()->getName() == 'software.blog.detail')
                $ampUrl = rtrim(url()->current(), '/') . '/amp';
        }

        $view->with('canonicalUrl', $canonicalUrl);
        $view->with('ampUrl', $ampUrl);

        return $view;
    }
}
