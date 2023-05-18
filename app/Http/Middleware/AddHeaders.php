<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AddHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $response = $next($request);

        if ($request->isMethod('GET') && !$request->isXmlHttpRequest() && method_exists($response,'header')) {

            $preloadAssets = '<https://assets.goodfirms.co>; rel=preconnect, <https://www.googletagmanager.com>; rel=preconnect, <https://www.google-analytics.com>; rel=preconnect, <https://static.cloudflareinsights.com>; rel=preconnect, </static/font/Roboto-Medium.woff2>; rel=preload; as=font; crossorigin, </static/font/Roboto-Regular.woff2>; rel=preload; as=font; crossorigin, </static/font/Roboto-Medium-Italic.woff2>; rel=preload; as=font; crossorigin, </static/css/common.min.css>; rel=preload; as=style,';

            if ((!is_null(request()->route()) && !is_null(request()->route()->controller)) && (!empty($controller = class_basename(request()->route()->getControllerClass())) && !empty($action = request()->route()->getActionMethod()))) {

                if (in_array($controller, ['ServiceListingController', 'SoftwareListingController']) && in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'oldListingTest'])) {

                    $preloadAssets .= ' </static/css/listing.css>; rel=preload; as=style, </static/js/listing.js>; rel=preload; as=script';

                    if($action == 'oldListingTest')
                        $preloadAssets = '<https://assets.goodfirms.co>; rel=preconnect, <https://www.googletagmanager.com>; rel=preconnect, <https://www.google-analytics.com>; rel=preconnect, <https://static.cloudflareinsights.com>; rel=preconnect, </static/font/Roboto-Medium.woff2>; rel=preload; as=font; crossorigin, </static/font/Roboto-Regular.woff2>; rel=preload; as=font; crossorigin, </static/font/Roboto-Medium-Italic.woff2>; rel=preload; as=font; crossorigin, </static/css/common.min.css>; rel=preload; as=style, </static/css/listing.css>; rel=preload; as=style, </static/js/common-test.js>; rel=preload; as=script, </static/js/listing-test.js>; rel=preload; as=script';

                    /*if ($controller != 'SoftwareListingController' && !empty($image = extract_first_image($response)))
                        $preloadAssets .= ' <' . $image . '>; rel=preload; as=image';*/

                } elseif (
                    ($controller == 'ResearchesController' && in_array($action, ['index', 'resourceByCategory', 'resourceBySoftwareCategory', 'view'])) ||
                    ($controller == 'BlogsController' && in_array($action, ['index', 'blogTopic', 'blogCategory', 'blogSoftwareCategory', 'view']))
                ) {
                    if (!is_null($request->route()->parameter('amp')))
                        $preloadAssets = '<https://cdn.ampproject.org>; rel=preconnect, <https://assets.goodfirms.co>; rel=preconnect, </static/font/Roboto-Medium.woff2>; rel=preload; as=font; crossorigin, </static/font/Roboto-Regular.woff2>; rel=preload; as=font; crossorigin, </static/font/Roboto-Medium-Italic.woff2>; rel=preload; as=font; crossorigin';
                    else
                        $preloadAssets .= ' </static/css/blog.css>; rel=preload; as=style';
                } elseif ($controller == 'HomeController' && $action == 'index')
                    $preloadAssets .= ' </static/css/home.css>; rel=preload; as=style, </static/js/home.js>; rel=preload; as=script';
                elseif ($controller == 'StaticPagesController' && in_array($action, ['privacy', 'terms', 'whyGoodfirms', 'FAQs', 'researchMethodology', 'vendors', 'buildYourProfile', 'boostYourProfile'])) {
                    $preloadAssets .= ' </static/css/static.css>; rel=preload; as=style';
                    if (in_array($action, ['buildYourProfile', 'boostYourProfile']))
                        $preloadAssets .= ', </static/css/boost.css>; rel=preload; as=style';
                    if (in_array($action, ['whyGoodfirms', 'buildYourProfile']))
                        $preloadAssets .= ', </static/js/carousel.js>; rel=preload; as=script';
                }
            }

            $links = rtrim($preloadAssets, ',');
            if(!empty($links))
                $response->header('Link', $links);
        }

        return $response;
    }
}
