<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Foundation\Http\Middleware\Concerns\ExcludesPaths;

class AddHeaders
{
    use ExcludesPaths;

    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected array $except = [
        'analytics/stats',
        'analytics/impressions'
    ];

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

        if($this->inExceptArray($request)) {
            return $response;
        }

        if ($request->isMethod('GET') && !$request->isXmlHttpRequest() && method_exists($response,'header')) {

            $preloadAssets = '<https://assets.goodfirms.co>; rel=preconnect, <https://www.googletagmanager.com>; rel=preconnect, <https://www.google-analytics.com>; rel=preconnect, <https://static.cloudflareinsights.com>; rel=preconnect, </static/font/roboto-latin-regular.woff2>; rel=preload; as=font; crossorigin, </static/font/roboto-latin-medium.woff2>; rel=preload; as=font; crossorigin,';

            if ((!is_null(request()?->route()) && !is_null(request()?->route()->controller)) && (!empty($controller = class_basename(request()?->route()?->getControllerClass())) && !empty($action = request()?->route()?->getActionMethod()))) {

                if (in_array($controller, ['ServiceListingController', 'SoftwareListingController']) && in_array($action, ['oldListing', 'seoListing', 'listing', 'industryListing', 'newListing', 'newIndustryListing'])) {

                    $preloadAssets .= '';
                    //dd($request->route()->getController());

                    /*if ($controller != 'SoftwareListingController' && !empty($image = extract_first_image($response)))
                        $preloadAssets .= ' <' . $image . '>; rel=preload; as=image';*/

                } elseif ($controller === 'CompanyProfileController' && $action === 'index') {
                    $preloadAssets .= ' </static/css/profile-new.css?v=' . filemtime('static/css/profile-new.css') . '>; rel=preload; as=style, </static/js/profile.min.js>; rel=preload; as=script';
                } elseif (
                    ($controller === 'ResearchesController' && in_array($action, ['index', 'resourceByCategory', 'resourceBySoftwareCategory', 'view'])) ||
                    ($controller === 'BlogsController' && in_array($action, ['index', 'blogTopic', 'blogCategory', 'blogSoftwareCategory', 'view']))
                ) {
                    if (!is_null($request->route()?->parameter('amp'))) {
                        $preloadAssets = '<https://cdn.ampproject.org>; rel=preconnect, <https://assets.goodfirms.co>; rel=preconnect, </static/font/roboto-latin-medium-italic.woff2>; rel=preload; as=font; crossorigin';
                    }
                    else {
                        $preloadAssets .= ' </static/css/blog.css?v=' . filemtime('static/css/blog.css') . '>; rel=preload; as=style';
                    }
                } elseif ($controller === 'HomeController' && $action === 'index') {
                    $preloadAssets .= ' </static/css/home.css?v=' . filemtime('static/css/home.css') . '>; rel=preload; as=style, </static/js/home.js>; rel=preload; as=script';
                }
                elseif ($controller === 'StaticPagesController' && in_array($action, ['privacy', 'terms', 'whyGoodfirms', 'FAQs', 'researchMethodology', 'vendors', 'buildYourProfile', 'boostYourProfile'])) {
                    $preloadAssets .= ' </static/css/static.css?v='.filemtime('static/css/static.css').'>; rel=preload; as=style';
                    if (in_array($action, ['buildYourProfile', 'boostYourProfile'])) {
                        $preloadAssets .= ', </static/css/boost.css?v=' . filemtime('static/css/boost.css') . '>; rel=preload; as=style';
                    }
                    if (in_array($action, ['whyGoodfirms', 'buildYourProfile'])) {
                        $preloadAssets .= ', </static/js/carousel.js>; rel=preload; as=script';
                    }
                } elseif ($controller === 'GlossariesController'){
                    $preloadAssets .= ', </static/css/glossary.css?v='.filemtime('static/css/glossary.css').'>; rel=preload; as=style';
                } elseif ($controller === 'HelpCenterController') {
                    $preloadAssets .= ', </static/css/contact.css?v=' . filemtime('static/css/contact.css') . '>; rel=preload; as=style';
                }

            }

            $links = rtrim($preloadAssets, ',');
            if(!empty($links)) {
                $links .= ', <https://www.googletagmanager.com/gtag/js?id=G-Y4LXXPPS4N>; rel=preload; as=script';
                $response->header('Link', $links);
            }
        }

        return $response;
    }
}
