<?php

namespace App\View\Composers;

use Illuminate\Support\Arr;
use Illuminate\View\View;

class MetaComposer
{
    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return View
     */
    public function compose(View $view): View
    {
        if ((!is_null(request()->route()) && !is_null(request()->route()->controller)) && $controllerClass = request()->route()->getControllerClass()) {

            $controller = explode('\\', str_replace("App\\Http\\Controllers\\", "", $controllerClass));
            $action = request()->route()->getActionMethod();
            $key = implode('.', $controller) . '.' . $action;

            if (trans()->has('meta.' . $key)) {

                if (is_array(trans('meta.' . $key))) {

                    $slug = request()->route()->parameter('contactSlug');
                    if (!empty($slug))
                        $key .= '.' . $slug;
                }

                $viewData = $view->gatherData();
                $metaTitleReplacer = Arr::get($viewData, 'metaTitleReplacer', []);
                $metaDescriptionReplacer = Arr::get($viewData, 'metaDescriptionReplacer', []);

                $metaTitle = trans()->has('meta.' . $key . '.title') ? trans('meta.' . $key . '.title', $metaTitleReplacer) : null;
                $metaDescription = trans()->has('meta.' . $key . '.description') ? trans('meta.' . $key . '.description', $metaDescriptionReplacer) : null;
                $metaKeywords = trans()->has('meta.' . $key . '.keywords') ? trans('meta.' . $key . '.keywords') : null;

                if (!is_null($metaTitle))
                    $view->with('metaTitle', $metaTitle);

                if (!is_null($metaKeywords))
                    $view->with('metaKeywords', $metaKeywords);

                if (!is_null($metaDescription))
                    $view->with('metaDescription', $metaDescription);
            }
        }

        return $view;
    }
}
