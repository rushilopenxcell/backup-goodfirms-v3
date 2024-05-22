<?php

namespace App\View\Composers;

use Illuminate\Support\Arr;
use Illuminate\View\View;

class MetaImageComposer
{
    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return View
     */
    public function compose(View $view): View
    {
        $isEnableCategoryMenu = $isEnableSoftwareCategoryMenu = false;
        $isEnableServiceCategoryMenu = true;
        $ogImage = asset_url('static/img/goodfirms-social-share.jpg', true);
        $ogImageWidth = '650';
        $ogImageHeight = '350';

        if ((!is_null(request()->route()) && !is_null(request()->route()->controller)) && $controllerClass = request()->route()->getControllerClass()) {

            $controller = implode('.', explode('\\', str_replace("App\\Http\\Controllers\\", "", $controllerClass)));
            $action = request()->route()->getActionMethod();

            if ($controller == 'BlogsController' && $action == 'view') {

                $blog = Arr::get($view->gatherData(), 'blog', collect());
                if (isset($blog->image) && !empty($blog->image)) {

                    $ogImage = asset_url('blog/' . rawurlencode($blog->image), true);
                    $ogImageWidth = '700';
                    $ogImageHeight = '390';
                }
            } else if ($controller == 'ResearchesController' && $action == 'view') {

                $research = Arr::get($view->gatherData(), 'research', collect());
                if (isset($research->banner) && !empty($research->banner)) {

                    $ogImage = asset_url('blog/' . rawurlencode($research->banner), true);
                    $ogImageWidth = '700';
                    $ogImageHeight = '390';
                }
            } else if ($controller == 'ServiceListingController' && in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'newListing', 'newIndustryListing'])) {

                $isEnableCategoryMenu = true;
                $menu = Arr::get($view->gatherData(), 'menu', []);
                if (isset($menu['directory_img']) && !empty($menu['directory_img'])) {

                    $ogImage = asset_url('directory/' . rawurlencode($menu['directory_img']), true);
                    $ogImageWidth = '183';
                    $ogImageHeight = '146';
                }
            } else if ($controller == 'SoftwareListingController' && $action == 'index') {

                $isEnableServiceCategoryMenu = false;
                $isEnableSoftwareCategoryMenu = true;
                $menu = Arr::get($view->gatherData(), 'softwareCategory', collect());
                if (isset($menu->directory_img) && !empty($menu->directory_img)) {

                    $ogImage = asset_url('directory/' . rawurlencode($menu->directory_img), true);
                    $ogImageWidth = '183';
                    $ogImageHeight = '146';
                }
            }
        }

        $view->with([
            'isEnableCategoryMenu' => $isEnableCategoryMenu,
            'isEnableServiceCategoryMenu' => $isEnableServiceCategoryMenu,
            'isEnableSoftwareCategoryMenu' => $isEnableSoftwareCategoryMenu,
            'ogImage' => $ogImage,
            'ogImageWidth' => $ogImageWidth,
            'ogImageHeight' => $ogImageHeight
        ]);

        return $view;
    }
}
