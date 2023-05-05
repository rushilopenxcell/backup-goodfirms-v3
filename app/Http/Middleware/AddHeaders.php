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

                if ($controller == 'ServiceListingController' && in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing'])) {

                    if (!empty($image = extract_first_image($response)))
                        $preloadAssets .= ' <' . $image . '>; rel=preload; as=image,';

                    $preloadAssets .= ' </static/css/listing.css>; rel=preload; as=style, </static/js/listing.js>; rel=preload; as=script';

                    //$response->setVary('Cookie, Accept-Encoding', true);
                } elseif ($controller == 'HomeController' && $action == 'index') {

                    $preloadAssets .= ' </static/css/home.css>; rel=preload; as=style, </static/js/home.js>; rel=preload; as=script';
                    //$response->setVary('Cookie, Accept-Encoding', true);
                }
            }

            $response->header('Link', rtrim($preloadAssets, ','));
        }

        return $response;
    }
}
